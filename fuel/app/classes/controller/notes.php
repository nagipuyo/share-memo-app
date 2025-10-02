<?php

/**
 * 学習メモ（自分用）コントローラ
 * - ログイン必須（Controller_Base を継承）
 * - 一覧 / 作成 / 編集 / 削除
 * - タグ機能（カンマ区切り入力 → tags / note_tags の更新は Model に委譲）
 *
 * ※ 重要：DB とのやり取りは Model に集約（Controller から直接 DB::... を呼ばない）
 *   - 使用想定 Model：
 *       - Model_Note
 *           ::find_list($uid, $q = '', $order = 'updated', $tag = '')
 *           ::find_one($uid, $id)
 *           ::create($uid, $title, $body, $is_public)
 *           ::update($uid, $id, $title, $body, $is_public)
 *           ::delete($uid, $id)
 *       - Model_Tag
 *           ::normalize($raw_csv)
 *           ::map_for_note_ids(array $note_ids)          // [note_id => ['tagA','tagB',...]]
 *           ::csv_for_note($note_id)                     // "A, B, C"
 *           ::save_for_note($note_id, array $tag_names)  // upsert + note_tags 貼り直し
 */
class Controller_Notes extends Controller_Base
{
    /**
     * メモ一覧
     * GET /notes?q=...&order=created|updated&tag=タグ名
     */
    public function action_index()
    {
        $uid   = (int) \Session::get('user_id');
        $q     = trim((string) \Input::get('q', ''));
        $order = \Input::get('order', 'updated'); // created|updated
        $tag   = trim((string) \Input::get('tag', ''));

        // 一覧は Model に委譲
        $notes = \Model_Note::find_list($uid, $q, $order, $tag);

        // 表示用のタグ一覧マップを Model で取得
        $ids = array_column($notes, 'id');
        $tags_map = !empty($ids) ? \Model_Tag::map_for_note_ids($ids) : array();

        return \Response::forge(\View::forge('notes/index', array(
            'notes'     => $notes,
            'q'         => $q,
            'order'     => $order,
            'tag'       => $tag,
            'tags_map'  => $tags_map,
        )));
    }

    /**
     * SPA 画面（Knockout.js）
     * GET /notes/spa
     */
    public function action_spa()
    {
        $token_key   = \Config::get('security.csrf_token_key', 'fuel_csrf_token');
        $token_value = \Security::fetch_token();

        return \Response::forge(\View::forge('notes/spa', array(
            'csrf_token_key'   => $token_key,
            'csrf_token_value' => $token_value,
        )));
    }

    /**
     * メモ作成
     * GET /notes/create
     * POST /notes/create
     */
    public function action_create()
    {
        if (\Input::method() === 'POST')
        {
            if (!\Security::check_token())
            {
                \Session::set_flash('error', '不正なリクエストです。');
                return \Response::redirect('notes/create');
            }

            $uid = (int) \Session::get('user_id');

            $val = \Validation::forge();
            $val->add_field('title', 'タイトル', 'required|max_length[255]');
            $val->add_field('body',  '本文',     'required');

            if (!$val->run())
            {
                \Session::set_flash('error', $val->show_errors());
                return \Response::redirect('notes/create');
            }

            $title     = (string) \Input::post('title');
            $body      = (string) \Input::post('body');
            $is_public = (int) (\Input::post('is_public', 0) ? 1 : 0);
            $tags      = \Model_Tag::normalize((string) \Input::post('tags', ''));

            // 作成は Model に委譲
            $note_id = \Model_Note::create($uid, $title, $body, $is_public);

            // タグ保存は Model に委譲
            \Model_Tag::save_for_note($note_id, $tags);

            \Session::set_flash('success', 'メモを作成しました。');
            return \Response::redirect('notes');
        }

        return \Response::forge(\View::forge('notes/form', array(
            'mode' => 'create',
        )));
    }

    /**
     * メモ編集
     * GET /notes/edit/:id
     * POST /notes/edit/:id
     */
    public function action_edit($id = null)
    {
        $uid = (int) \Session::get('user_id');
        $id  = (int) $id;

        // 単一取得は Model に委譲
        $note = \Model_Note::find_one($uid, $id);
        if (!$note)
        {
            return \Response::forge('Not Found', 404);
        }

        if (\Input::method() === 'POST')
        {
            if (!\Security::check_token())
            {
                \Session::set_flash('error', '不正なリクエストです。');
                return \Response::redirect("notes/edit/{$id}");
            }

            $val = \Validation::forge();
            $val->add_field('title', 'タイトル', 'required|max_length[255]');
            $val->add_field('body',  '本文',     'required');

            if (!$val->run())
            {
                \Session::set_flash('error', $val->show_errors());
                return \Response::redirect("notes/edit/{$id}");
            }

            $title     = (string) \Input::post('title');
            $body      = (string) \Input::post('body');
            $is_public = (int) (\Input::post('is_public', 0) ? 1 : 0);
            $tags      = \Model_Tag::normalize((string) \Input::post('tags', ''));

            // 更新は Model に委譲
            \Model_Note::update($uid, $id, $title, $body, $is_public);

            // タグ貼り直しは Model に委譲
            \Model_Tag::save_for_note($id, $tags);

            \Session::set_flash('success', 'メモを更新しました。');
            return \Response::redirect('notes');
        }

        // 編集フォームの初期値としてタグCSV（Model で生成）
        $note['tags_csv'] = \Model_Tag::csv_for_note($id);

        return \Response::forge(\View::forge('notes/form', array(
            'mode' => 'edit',
            'note' => $note,
        )));
    }

    /**
     * メモ削除
     * POST /notes/delete/:id
     */
    public function action_delete($id = null)
    {
        if (!\Security::check_token())
        {
            \Session::set_flash('error', '不正なリクエストです。');
            return \Response::redirect('notes');
        }

        $uid = (int) \Session::get('user_id');
        $id  = (int) $id;

        // 削除は Model に委譲（note_tags は FK の ON DELETE CASCADE を想定）
        \Model_Note::delete($uid, $id);

        \Session::set_flash('success', 'メモを削除しました。');
        return \Response::redirect('notes');
    }
}
