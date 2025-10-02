<?php

/**
 * 公開メモ閲覧（ログイン不要）
 * /public           -> 公開メモ一覧
 * /public/view/:id  -> 公開メモ詳細
 */
class Controller_Public extends Controller
{
    public function action_index()
    {
        $q     = trim((string) \Input::get('q', ''));
        $order = \Input::get('order', 'updated'); // created|updated

        // Model に委譲
        $notes = Model_Note::find_public_list($q, $order);

        return \Response::forge(\View::forge('public/index', [
            'notes' => $notes,
            'q'     => $q,
            'order' => $order,
        ]));
    }

    public function action_view($id = null)
    {
        $id = (int) $id;
        if (!$id) {
            return \Response::forge('Bad Request', 400);
        }

        // Model に委譲（非公開/不存在は null）
        $note = Model_Note::find_public_one($id);
        if (!$note) {
            return \Response::forge('Not Found', 404);
        }

        return \Response::forge(\View::forge('public/view', ['note' => $note]));
    }
}
