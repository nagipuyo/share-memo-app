<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <title>ログイン</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    /* 画面中央にカードを配置 */
    html, body {
      height: 100%;
      margin: 0;
      font-family: system-ui, -apple-system, Segoe UI, Roboto, "Hiragino Kaku Gothic ProN", Meiryo, sans-serif;
      background: #f5f5f7;
    }
    .center {
      min-height: 100%;
      display: flex;
      flex-direction: column;   /* ← 見出し→カードの縦並び */
      align-items: center;      /* 横中央 */
      justify-content: center;  /* 縦中央 */
      padding: 24px;
      text-align: center;
      gap: 12px;                /* 見出しとカードの間隔 */
    }

    /* 追加：大きなウェルカム見出し */
    .app-title {
      margin: 0;
      font-size: 28px;          /* 大きめ */
      font-weight: 800;
      color: #111827;
      letter-spacing: .02em;
    }
    .app-subtitle {
      margin: 4px 0 8px;
      color: #6b7280;
      font-size: 14px;
    }

    .login-card {
      width: 100%;
      max-width: 360px;
      background: #fff;
      border: 1px solid #e5e7eb;
      border-radius: 12px;
      box-shadow: 0 10px 25px rgba(0,0,0,.06);
      padding: 24px 24px 20px;
      text-align: left;         /* フォーム内は左寄せ維持 */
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
    label {
      display: block;
      margin: 12px 0 6px;
      font-size: 13px;
      color: #374151;
    }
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

    /* ログインボタン / 公開メモボタン 共通 */
    button.btn, a.btn {
      display: block;
      width: 100%;
      box-sizing: border-box;   /* ← ここで幅揃え */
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
      text-decoration: none;    /* aタグの下線を消す */
    }
    button.btn { 
      -webkit-appearance: none;
      appearance: none; 
    }
    button.btn:hover, a.btn:hover { background: #1d4ed8; }

    .flash {
      margin: 0 0 8px;
      padding: 10px 12px;
      border-radius: 8px;
      font-size: 13px;
    }
    .flash.error  { background: #fee2e2; color: #991b1b; border: 1px solid #fecaca; }
    .flash.success{ background: #dcfce7; color: #166534; border: 1px solid #bbf7d0; }

    .links {
      margin-top: 14px;
      text-align: center;
      font-size: 13px;
    }
    .links a {
      color: #2563eb;
      text-decoration: none;
    }
    .links a:hover {
      text-decoration: underline;
    }

    /* 小さめ画面での見出し縮小 */
    @media (max-width: 420px) {
      .app-title { font-size: 22px; }
      .app-subtitle { font-size: 13px; }
    }
  </style>
</head>
<body>
  <div class="center">
    <!-- 追加：大きく表示するウェルカム文言 -->
    <div>
      <div class="app-title">学習メモ共有アプリにようこそ</div>
      <div class="app-subtitle">ログインして学習メモを管理・共有できます</div>
    </div>

    <div class="login-card">
      <h1>ログイン</h1>
      <p class="desc">アカウント情報を入力してください。</p>

      <?php if ($msg = Session::get_flash('error')): ?>
        <div class="flash error"><?= e($msg) ?></div>
      <?php endif; ?>
      <?php if ($msg = Session::get_flash('success')): ?>
        <div class="flash success"><?= e($msg) ?></div>
      <?php endif; ?>

      <form method="post" action="">
        <label for="username">ユーザー名</label>
        <input id="username" type="text" name="username" value="<?= e(Input::post('username', '')) ?>" required>

        <label for="password">パスワード</label>
        <input id="password" type="password" name="password" required>

        <?php if (class_exists('Form')): /* FuelPHPのCSRFヘルパを使える場合 */ ?>
          <?= \Form::csrf() ?>
        <?php else: /* 念のためのフォールバック */ ?>
          <?php
            $key = \Config::get('security.csrf_token_key', 'fuel_csrf_token');
            $val = \Security::fetch_token();
          ?>
          <input type="hidden" name="<?= e($key) ?>" value="<?= e($val) ?>">
        <?php endif; ?>

        <!-- ログイン実行 -->
        <button class="btn" type="submit">ログイン</button>

        <!-- 公開メモへ移動 -->
        <a class="btn" href="<?= \Uri::create('public') ?>">公開メモを見る</a>
      </form>

      <div class="links">
        <a href="<?= \Uri::create('auth/register') ?>">新規登録はこちら</a>
      </div>
    </div>
  </div>
</body>
</html>
