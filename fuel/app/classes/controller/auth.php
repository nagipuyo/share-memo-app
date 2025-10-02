
<?php

class Controller_Auth extends Controller
{
    public function action_login()
    {
        if (Input::method() === 'POST') {
            $username = trim(Input::post('username'));
            $password = (string) Input::post('password');

            // バリデーション（最小）
            if ($username === '' || $password === '') {
                Session::set_flash('error', 'ユーザー名とパスワードを入力してください。');
                return Response::redirect('auth/login');
            }

            // 認証（Model に委譲）
            $user = Model_User::verify_login($username, $password);

            if ($user) {
                Session::set('user_id', (int)$user['id']);
                Session::set_flash('success', 'ログインしました。');
                return Response::redirect('notes');
            }

            Session::set_flash('error', 'ユーザー名またはパスワードが違います。');
            return Response::redirect('auth/login');
        }

        // すでにログイン済みならノーツへ
        if (Session::get('user_id')) {
            return Response::redirect('notes');
        }

        return Response::forge(View::forge('auth/login'));
    }

    public function action_register()
    {
        if (Input::method() === 'POST') {
            $username          = trim(Input::post('username'));
            $password          = (string) Input::post('password');
            $password_confirm  = (string) Input::post('password_confirm');

            // バリデーション
            $val = Validation::forge();
            $val->add_field('username', 'ユーザー名', 'required|max_length[255]');
            $val->add_field('password', 'パスワード', 'required|min_length[6]|max_length[255]');
            $val->add_field('password_confirm', 'パスワード（確認）', 'required|match_field[password]');

            $val->set_message('required', ':label を入力してください。');
            $val->set_message('min_length', ':label は :param:1 文字以上で入力してください。');
            $val->set_message('match_field', ':label がパスワードと一致しません。');

            if (!$val->run()) {
                Session::set_flash('error', $val->show_errors());
                return Response::redirect('auth/register');
            }

            // ユーザー名の重複チェック（Model に委譲）
            if (Model_User::exists_username($username)) {
                Session::set_flash('error', 'そのユーザー名は既に使われています。');
                return Response::redirect('auth/register');
            }

            // 作成（Model に委譲）→ 自動ログイン
            $insert_id = Model_User::create_user($username, $password);
            Session::set('user_id', (int)$insert_id);
            Session::set_flash('success', 'ユーザー登録が完了しました。');
            return Response::redirect('notes');
        }

        // ログイン済みならノーツへ
        if (Session::get('user_id')) {
            return Response::redirect('notes');
        }

        return Response::forge(View::forge('auth/register'));
    }

    public function action_logout()
    {
        Session::delete('user_id');
        Session::set_flash('success', 'ログアウトしました。');
        return Response::redirect('auth/login');
    }
}
