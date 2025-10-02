<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <title>新規登録</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    /* 画面中央にカードを配置（ログイン画面と統一） */
    html, body {
      height: 100%;
      margin: 0;
      font-family: system-ui, -apple-system, Segoe UI, Roboto, "Hiragino Kaku Gothic ProN", Meiryo, sans-serif;
      background: #f5f5f7;
    }
    .center {
      min-height: 100%;
      display: flex;
      align-items: center;
      justify-content: center;
      padding: 24px;
    }
    .card {
      width: 100%;
      max-width: 400px;
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,.06);
      padding: 24px 24px 20px;
    }
    h1 {
      margin: 0 0 12px;
      font-size: 20px;
      text-align: center;
    }
    .desc {
      margin: 0 0 16px;
      color: #6b7280;
      font-size: 13px;
      text-align: center;
    }

    /* ラベル・入力 */
    label {
      display: block;
      margin: 12px 0 6px;
      font-size: 13px;
      color: #374151;
    }
    .req { color:#ef4444; margin-left:4px; }
    input[type="text"], input[type="password"] {
      width: 100%;
      box-sizing: border-box;
      padding: 10px 12px;
      border: 1px solid #d1d5db;
      border-radius: 8px;
      font-size: 14px;
      outline: none;
      transition: border-color .15s ease, box-shadow .15s ease;
      background: #fff;
    }
    input[type="text"]:focus, input[type="password"]:focus {
      border-color: #3b82f6;
      box-shadow: 0 0 0 3px rgba(59,130,246,.15);
    }

    /* ボタン（a と button を完全統一） */
    button.btn, a.btn {
      display: block;
      width: 100%;
      box-sizing: border-box;
      margin-top: 16px;
      padding: 10px 14px;
      font-size: 14px;
      border: 1px solid #2563eb;
      background: #2563eb;
      color: #fff;
      border-radius: 6px;
      cursor: pointer;
      transition: background .15s ease;
      text-align: center;
      text-decoration: none;
    }
    button.btn {
      -webkit-appearance: none;
      appearance: none;
    }
    button.btn:hover, a.btn:hover { background:#1d4ed8; }

    /* 補助リンク */
    .links {
      margin-top: 14px;
      text-align: center;
      font-size: 13px;
    }
    .links a {
      color: #2563eb;
      text-decoration: none;
    }
    .links a:hover { text-decoration: underline; }

    /* フラッシュ/エラー */
    .flash {
      margin: 0 0 8px;
      padding: 10px 12px;
      border-radius: 8px;
      font-size: 13px;
    }
    .flash.error  { background:#fee2e2; color:#991b1b; border:1px solid #fecaca; }
    .flash.success{ background:#dcfce7; color:#166534; border:1px solid #bbf7d0; }
    .help {
      font-size:12px;
      color:#6b7280;
      margin-top:6px;
    }
  </style>
</head>
<body>
  <div class="center">
    <div class="card">
      <h1>新規登録</h1>
      <p class="desc">必要事項を入力してアカウントを作成します。</p>

      <?php if ($msg = Session::get_flash('error')): ?>
        <div class="flash error"><?= e($msg) ?></div>
      <?php endif; ?>
      <?php if ($msg = Session::get_flash('success')): ?>
        <div class="flash success"><?= e($msg) ?></div>
      <?php endif; ?>

      <form method="post" action="">
        <label for="username">ユーザー名<span class="req">*</span></label>
        <input id="username" type="text" name="username" value="<?= e(Input::post('username','')) ?>" required>
        <div class="help">英数字推奨（例: study_user）</div>

        <label for="password">パスワード<span class="req">*</span></label>
        <input id="password" type="password" name="password" required>
        <div class="help">英数字6文字以上</div>

        <label for="password2">パスワード（確認）<span class="req">*</span></label>
        <input id="password2" type="password" name="password_confirm" required>

        <?php if (class_exists('Form')): ?>
          <?= \Form::csrf() ?>
        <?php else: ?>
          <?php
            $key = \Config::get('security.csrf_token_key', 'fuel_csrf_token');
            $val = \Security::fetch_token();
          ?>
          <input type="hidden" name="<?= e($key) ?>" value="<?= e($val) ?>">
        <?php endif; ?>

        <!-- 登録実行 -->
        <button class="btn" type="submit">アカウントを作成</button>

        <!-- ログインへ戻るのみ残す -->
        <a class="btn" href="<?= \Uri::create('auth/login') ?>">ログインへ戻る</a>
      </form>

      <!-- フォーム外の公開メモリンクは残す（CSSなし） -->
      <div class="links">
        <a href="<?= \Uri::create('public') ?>">まずは公開メモを試し読み</a>
      </div>
    </div>
  </div>
</body>
</html>
