<?php

/**
 * Knockout.js 用 Notes API（JSON）
 * 仕様:
 *  - GET  /api/notes            一覧（q, order=created|updated, tag）
 *  - POST /api/notes            作成（title, body, is_public=0|1, tags="a,b,c"）
 *  - GET  /api/notes/{id}       参照
 *  - PUT  /api/notes/{id}       更新（title, body, is_public, tags）
 *  - DELETE /api/notes/{id}     削除
 *
 * CSRF:
 *  - GET 以外は CSRF 必須。キーは fuel の設定値（デフォ: fuel_csrf_token）
 */
class Controller_Api_Notes extends \Controller_Rest
{
    protected $format = 'json';

    public function before()
    {
        parent::before();

        // 認証必須（Controller_Base を継承しないのでここでチェック）
        $uid = \Session::get('user_id');
        if (!$uid) {
            return $this->response(['error' => 'Unauthorized'], 401);
        }

        // 書き込み系は CSRF チェック
        if (\Input::method() !== 'GET') {
            $token_key = \Config::get('security.csrf_token_key', 'fuel_csrf_token');
            $ok = false;

            if (\Input::method() === 'POST') {
                $ok = \Security::check_token();
            } else {
                // PUT / DELETE は php://input を parse
                $raw = file_get_contents('php://input');
                parse_str($raw, $params);
                if (isset($params[$token_key])) {
                    $ok = \Security::check_token($params[$token_key]);
                }
            }
            if (!$ok) {
                return $this->response(['error' => 'Invalid CSRF token'], 400);
            }
        }
    }

    /* ---------- /api/notes ---------- */

    public function get_index()
    {
        $uid     = (int) \Session::get('user_id');
        $q       = trim((string) \Input::get('q', ''));
        $order   = \Input::get('order', 'updated'); // created|updated
        $tag     = trim((string) \Input::get('tag', ''));
        $orderCol = $order === 'created' ? 'n.created_at' : 'n.updated_at';

        $query = \DB::select(
                    ['n.id','id'],
                    ['n.title','title'],
                    ['n.body','body'],
                    ['n.is_public','is_public'],
                    ['n.created_at','created_at'],
                    ['n.updated_at','updated_at']
                )
                ->from(['notes','n'])
                ->where('n.user_id','=',$uid);

        if ($q !== '') {
            $query->and_where_open()
                  ->where('n.title','like',"%$q%")
                  ->or_where('n.body','like',"%$q%")
                  ->and_where_close();
        }

        if ($tag !== '') {
            $query->join(['note_tags','nt'],'INNER')->on('nt.note_id','=','n.id')
                  ->join(['tags','t'],'INNER')->on('t.id','=','nt.tag_id')
                  ->where('t.name','=',$tag);
        }

        $rows = $query->order_by($orderCol,'DESC')->execute()->as_array();

        // タグ一覧をマージ
        $ids = array_column($rows, 'id');
        $tags_map = $this->fetch_tags_map($ids);
        foreach ($rows as &$r) {
            $r['tags'] = isset($tags_map[$r['id']]) ? $tags_map[$r['id']] : [];
        }

        return $this->response($rows, 200);
    }

    public function post_index()
    {
        $uid = (int) \Session::get('user_id');

        $title     = trim((string)\Input::post('title', ''));
        $body      = trim((string)\Input::post('body', ''));
        $is_public = (int) (\Input::post('is_public', 0) ? 1 : 0);
        $tags_raw  = (string) \Input::post('tags','');

        if ($title === '' || $body === '') {
            return $this->response(['error' => 'title and body are required'], 422);
        }

        list($note_id,) = \DB::insert('notes')->set([
            'user_id'    => $uid,
            'title'      => $title,
            'body'       => $body,
            'is_public'  => $is_public,
            'created_at' => \DB::expr('CURRENT_TIMESTAMP'),
            'updated_at' => \DB::expr('CURRENT_TIMESTAMP'),
        ])->execute();

        $tags = $this->normalize_tags($tags_raw);
        $this->save_tags_for_note($note_id, $tags);

        $note = $this->fetch_note($uid, $note_id, true);
        return $this->response($note, 201);
    }

    /* ---------- /api/notes/{id} ---------- */

    public function get_item($id = null)
    {
        $uid = (int) \Session::get('user_id');
        $id  = (int) $id;

        $note = $this->fetch_note($uid, $id, true);
        if (!$note) {
            return $this->response(['error' => 'Not found'], 404);
        }
        return $this->response($note, 200);
    }

    public function put_item($id = null)
    {
        $uid = (int) \Session::get('user_id');
        $id  = (int) $id;

        $exists = $this->fetch_note($uid, $id);
        if (!$exists) {
            return $this->response(['error' => 'Not found'], 404);
        }

        $raw = file_get_contents('php://input');
        parse_str($raw, $params);

        $title     = array_key_exists('title', $params) ? trim((string)$params['title']) : $exists['title'];
        $body      = array_key_exists('body', $params) ? trim((string)$params['body']) : $exists['body'];
        $is_public = array_key_exists('is_public', $params) ? (int) ($params['is_public'] ? 1 : 0) : $exists['is_public'];
        $tags_raw  = array_key_exists('tags', $params) ? (string)$params['tags'] : null;

        if ($title === '' || $body === '') {
            return $this->response(['error' => 'title and body are required'], 422);
        }

        \DB::update('notes')->set([
            'title'      => $title,
            'body'       => $body,
            'is_public'  => $is_public,
            'updated_at' => \DB::expr('CURRENT_TIMESTAMP'),
        ])->where('id', $id)->and_where('user_id', $uid)->execute();

        if ($tags_raw !== null) {
            $tags = $this->normalize_tags($tags_raw);
            $this->save_tags_for_note($id, $tags);
        }

        $note = $this->fetch_note($uid, $id, true);
        return $this->response($note, 200);
    }

    public function delete_item($id = null)
    {
        $uid = (int) \Session::get('user_id');
        $id  = (int) $id;

        $exists = $this->fetch_note($uid, $id);
        if (!$exists) {
            return $this->response(['error' => 'Not found'], 404);
        }

        \DB::delete('notes')->where('id', $id)->and_where('user_id', $uid)->execute();
        // note_tags は FK の ON DELETE CASCADE 想定
        return $this->response(['ok' => true], 200);
    }

    /* ---------- ヘルパ ---------- */

    private function fetch_note($uid, $id, $with_tags = false)
    {
        $row = \DB::select(
                    ['n.id','id'],
                    ['n.title','title'],
                    ['n.body','body'],
                    ['n.is_public','is_public'],
                    ['n.created_at','created_at'],
                    ['n.updated_at','updated_at']
                )
                ->from(['notes','n'])
                ->where('n.id','=',$id)
                ->and_where('n.user_id','=',$uid)
                ->execute()
                ->current();

        if (!$row) return null;

        if ($with_tags) {
            $map = $this->fetch_tags_map([$row['id']]);
            $row['tags'] = isset($map[$row['id']]) ? $map[$row['id']] : [];
        }

        return $row;
    }

    private function fetch_tags_map(array $note_ids)
    {
        $out = [];
        if (empty($note_ids)) return $out;

        $rows = \DB::select('nt.note_id','t.name')
            ->from(['note_tags','nt'])
            ->join(['tags','t'],'INNER')->on('t.id','=','nt.tag_id')
            ->where('nt.note_id','in',$note_ids)
            ->order_by('t.name','ASC')
            ->execute()->as_array();

        foreach ($rows as $r) {
            $out[$r['note_id']][] = $r['name'];
        }
        return $out;
    }

    private function normalize_tags($raw)
    {
        $raw = (string) $raw;
        if ($raw === '') return [];

        $parts = explode(',', $raw);
        $tags = [];
        foreach ($parts as $p) {
            $p = trim(mb_convert_kana($p, 's')); // 全角スペース→半角
            if ($p !== '') $tags[] = $p;
        }
        return array_values(array_unique($tags));
    }

    private function save_tags_for_note($note_id, array $tag_names)
    {
        // 既存の紐付けを一旦削除
        \DB::delete('note_tags')->where('note_id', $note_id)->execute();

        if (empty($tag_names)) return;

        // 既存タグをまとめて取得（name => id）
        $existing = \DB::select()
            ->from('tags')
            ->where('name', 'in', $tag_names)
            ->execute()
            ->as_array('name', 'id');

        foreach ($tag_names as $name) {
            if (isset($existing[$name])) {
                $tag_id = (int) $existing[$name];
            } else {
                list($tag_id,) = \DB::insert('tags')->set(['name' => $name])->execute();
                $existing[$name] = $tag_id;
            }

            \DB::insert('note_tags')->set([
                'note_id' => (int) $note_id,
                'tag_id'  => (int) $tag_id,
            ])->execute();
        }
    }
}
