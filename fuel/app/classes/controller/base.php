<?php

class Controller_Base extends Controller
{
    public function before()
    {
        parent::before();

        // ログイン必須のコントローラは Controller_Base を継承させる
        $user_id = Session::get('user_id');

        // ログインが不要なアクション（ログイン/登録/ログアウト）は除外
        $whitelist = array(
            'auth/login',
            'auth/register',
            'auth/logout',   // ログアウト自体はどちらでも可
        );

        $current = strtolower(Request::active()->controller . '/' . Request::active()->action);

        if (!$user_id && !in_array($current, $whitelist)) {
            // 未ログイン → ログインへ
            return Response::redirect('auth/login');
        }
    }
}
