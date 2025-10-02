<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title><?= e($note['title']) ?>｜公開メモ</title>
  <style>
    body {
      font-family: "Segoe UI", "Noto Sans JP", sans-serif;
      background: #f8fafc;
      color: #1f2937;
      margin: 0;
      padding: 20px;
      line-height: 1.7;
    }
    a {
      color: #2563eb;
      text-decoration: none;
    }
    a:hover { text-decoration: underline; }

    h1 {
      font-size: 1.6rem;
      font-weight: bold;
      margin: 0.5em 0;
      color: #111827;
    }
    p.meta {
      color: #64748b;
      font-size: 0.9rem;
    }

    .content {
      background: #fff;
      padding: 1em;
      border: 1px solid #e5e7eb;
      border-radius: 8px;
      margin: 1em 0;
      box-shadow: 0 4px 10px rgba(0,0,0,0.05);
      white-space: pre-wrap;
      word-wrap: break-word;
    }
    hr {
      border: none;
      border-top: 1px solid #e5e7eb;
      margin: 1.5em 0;
    }

    /* ボタン共通スタイル */
    .btn {
      display: inline-block;
      border: 1px solid #4f46e5;
      background: #4f46e5;
      color: #fff;
      font-weight: 600;
      padding: 8px 14px;
      border-radius: 10px;
      cursor: pointer;
      transition: transform .05s ease, box-shadow .2s ease, background .2s ease;
      box-shadow: 0 2px 8px rgba(79,70,229,.25);
      text-decoration: none;
      margin: 0 4px;
    }
    .btn:hover { background: #4338ca; }
    .btn:active { transform: translateY(1px); }
  </style>
</head>
<body>
  <p><a href="<?= Uri::create('public') ?>">&laquo; 公開メモ一覧へ</a></p>

  <h1><?= e($note['title']) ?></h1>
  <p class="meta">作成者：<?= e($note['username']) ?></p>
  <p class="meta">作成：<?= e($note['created_at']) ?> ／ 更新：<?= e($note['updated_at']) ?></p>

  <hr>

  <div class="content"><?= nl2br(e($note['body'])) ?></div>

  <hr>

  <p>
    <a class="btn" href="<?= Uri::create('auth/login') ?>">ログイン</a>
    <a class="btn" href="<?= Uri::create('notes') ?>">自分のメモへ</a>
  </p>
</body>
</html>
