<?php

/**
 * Model_User
 * - users テーブルを操作する Model
 */
class Model_User extends \Model
{
    /**
     * ユーザー名で1件取得
     */
    public static function find_by_username($username)
    {
        return \DB::select()
            ->from('users')
            ->where('username', '=', $username)
            ->execute()
            ->current();
    }

    /**
     * ユーザー名の存在チェック
     */
    public static function exists_username($username)
    {
        $row = \DB::select('id')
            ->from('users')
            ->where('username', '=', $username)
            ->execute()
            ->current();

        return (bool) $row;
    }

    /**
     * ユーザー作成（パスワードはハッシュ前提で渡す or 平文→ハッシュ化）
     */
    public static function create_user($username, $password_plain)
    {
        $hash = password_hash($password_plain, PASSWORD_DEFAULT);

        list($insert_id,) = \DB::insert('users')->set(array(
            'username'   => $username,
            'password'   => $hash,
            'created_at' => \DB::expr('CURRENT_TIMESTAMP'),
            'updated_at' => \DB::expr('CURRENT_TIMESTAMP'),
        ))->execute();

        return (int) $insert_id;
    }

    /**
     * 認証（成功時はユーザー配列、失敗時は null）
     */
    public static function verify_login($username, $password_plain)
    {
        $user = self::find_by_username($username);
        if ($user && password_verify($password_plain, $user['password'])) {
            return $user;
        }
        return null;
    }
}
