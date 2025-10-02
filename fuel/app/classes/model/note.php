<?php

/**
 * Model_Note
 * - notes テーブルを操作する Model
 */
class Model_Note extends \Model
{
    /**
     * ユーザーごとのノート一覧を取得
     */
    public static function find_list($uid, $q = '', $order = 'updated', $tag = '')
    {
        $orderCol = ($order === 'created') ? 'n.created_at' : 'n.updated_at';

        $query = \DB::select(
                    array('n.id','id'),
                    array('n.title','title'),
                    array('n.body','body'),
                    array('n.is_public','is_public'),
                    array('n.created_at','created_at'),
                    array('n.updated_at','updated_at')
                )
                ->from(array('notes','n'))
                ->where('n.user_id','=',$uid);

        if ($q !== '') {
            $query->and_where_open()
                  ->where('n.title','like',"%$q%")
                  ->or_where('n.body','like',"%$q%")
                  ->and_where_close();
        }

        if ($tag !== '') {
            $query->join(array('note_tags','nt'),'INNER')->on('nt.note_id','=','n.id')
                  ->join(array('tags','t'),'INNER')->on('t.id','=','nt.tag_id')
                  ->where('t.name','=',$tag);
        }

        return $query->order_by($orderCol,'DESC')->execute()->as_array();
    }

    /**
     * 単一ノート取得（自分のノート）
     */
    public static function find_one($uid, $id)
    {
        return \DB::select()
            ->from('notes')
            ->where('id', $id)
            ->and_where('user_id', $uid)
            ->execute()
            ->current();
    }

    /**
     * ノート作成
     */
    public static function create($uid, $title, $body, $is_public = 0)
    {
        list($note_id,) = \DB::insert('notes')->set(array(
            'user_id'    => $uid,
            'title'      => $title,
            'body'       => $body,
            'is_public'  => (int) $is_public,
            'created_at' => \DB::expr('CURRENT_TIMESTAMP'),
            'updated_at' => \DB::expr('CURRENT_TIMESTAMP'),
        ))->execute();

        return $note_id;
    }

    /**
     * ノート更新
     */
    public static function update($uid, $id, $title, $body, $is_public = 0)
    {
        return \DB::update('notes')->set(array(
                'title'      => $title,
                'body'       => $body,
                'is_public'  => (int) $is_public,
                'updated_at' => \DB::expr('CURRENT_TIMESTAMP'),
            ))
            ->where('id', $id)
            ->and_where('user_id', $uid)
            ->execute();
    }

    /**
     * ノート削除
     */
    public static function delete($uid, $id)
    {
        return \DB::delete('notes')
            ->where('id', $id)
            ->and_where('user_id', $uid)
            ->execute();
    }

    /* ===========================
       ここから公開参照用の追記
       =========================== */

    /**
     * 公開ノート一覧を取得（ユーザー名付き）
     * - 検索 q: タイトル/本文 like
     * - order: created|updated
     */
    public static function find_public_list($q = '', $order = 'updated')
    {
        $orderCol = ($order === 'created') ? 'n.created_at' : 'n.updated_at';

        $query = \DB::select(
                    array('n.id', 'id'),
                    array('n.title', 'title'),
                    array('n.created_at', 'created_at'),
                    array('n.updated_at', 'updated_at'),
                    array('u.username', 'username'),
                    array('n.is_public', 'is_public')
                )
                ->from(array('notes', 'n'))
                ->join(array('users', 'u'), 'LEFT')->on('u.id', '=', 'n.user_id')
                ->where('n.is_public', '=', 1);

        if ($q !== '') {
            $query->and_where_open()
                  ->where('n.title', 'like', "%$q%")
                  ->or_where('n.body',  'like', "%$q%")
                  ->and_where_close();
        }

        return $query->order_by($orderCol, 'DESC')->execute()->as_array();
    }

    /**
     * 公開ノート詳細を取得（ユーザー名付き）
     * - 非公開 or 存在しない場合は null を返す
     */
    public static function find_public_one($id)
    {
        $row = \DB::select(
                    array('n.id', 'id'),
                    array('n.title', 'title'),
                    array('n.body', 'body'),
                    array('n.created_at', 'created_at'),
                    array('n.updated_at', 'updated_at'),
                    array('u.username', 'username'),
                    array('n.is_public', 'is_public')
                )
                ->from(array('notes', 'n'))
                ->join(array('users', 'u'), 'LEFT')->on('u.id', '=', 'n.user_id')
                ->where('n.id', '=', (int) $id)
                ->execute()
                ->current();

        if (!$row || (int) $row['is_public'] !== 1) {
            return null;
        }
        return $row;
    }
}
