<!doctype html>
<html lang="ja">
<head>
  <meta charset="utf-8">
  <title>公開メモ一覧</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    /* 基本カラーを白ベースに統一 */
    :root{
      --bg:#ffffff;
      --panel:#ffffff;
      --text:#1f2937;
      --muted:#6b7280;
      --primary:#3b82f6;
      --primary-weak:#e0ecff;
      --border:#e5e7eb;
      --ring:#93c5fd;
      --table-stripe:#fafafa;
      --link:#2563eb;
      --link-hover:#1d4ed8;
    }

    /* Base */
    html,body{
      margin:0;
      padding:0;
      background:var(--bg);
      color:var(--text);
      font:16px/1.6 system-ui,-apple-system,"Segoe UI",Roboto,"Helvetica Neue","Hiragino Kaku Gothic ProN","Noto Sans JP","Yu Gothic",Meiryo,sans-serif;
    }
    a{color:var(--link);text-decoration:none}
    a:hover{text-decoration:underline;color:var(--link-hover)}
    .container{max-width:1100px;margin-inline:auto;padding:28px 16px}
    h1{font-size:clamp(20px,3vw,28px);margin:0 0 16px 0;letter-spacing:.02em}
    .muted{color:var(--muted)}

    /* Card / Panel */
    .panel{background:var(--panel);border:1px solid var(--border);border-radius:10px;box-shadow:0 2px 8px rgba(0,0,0,.05)}
    .panel-header{display:flex;gap:12px;align-items:center;justify-content:space-between;padding:18px 18px 0 18px}
    .panel-body{padding:18px}
    .toolbar{display:flex;flex-wrap:wrap;gap:10px;align-items:center}

    /* Form Controls */
    .input,.select{
      appearance:none;
      outline:none;
      background:#fff;
      color:#111;
      border:1px solid var(--border);
      border-radius:6px;
      padding:8px 10px;
      font-size:14px;
      transition:border .15s, box-shadow .15s;
    }
    .input:focus,.select:focus{
      border-color:var(--ring);
      box-shadow:0 0 0 2px var(--primary-weak);
    }
    .btn{
      appearance:none;
      border:1px solid var(--primary);
      background:var(--primary);
      color:white;
      border-radius:6px;
      padding:8px 14px;
      font-weight:600;
      cursor:pointer;
      transition:filter .2s;
    }
    .btn:hover{filter:brightness(1.05)}

    /* Links row */
    .links{display:flex;flex-wrap:wrap;gap:10px;margin:8px 0 0 0}
    .chip{display:inline-flex;align-items:center;gap:6px;border:1px solid var(--border);border-radius:999px;padding:6px 12px;background:var(--panel)}
    .chip a{color:inherit}

    /* Table */
    .table-wrap{overflow-x:auto;border:1px solid var(--border);border-radius:8px}
    table{width:100%;border-collapse:collapse;min-width:720px;background:var(--panel)}
    thead th{background:#f9fafb;text-align:left;padding:10px 12px;border-bottom:1px solid var(--border);font-size:13px;color:var(--muted)}
    tbody td{padding:10px 12px;border-bottom:1px solid var(--border)}
    tbody tr:nth-child(even){background:var(--table-stripe)}
    tbody tr:hover{background:var(--primary-weak)}

    .title{font-weight:600}
    .username{color:var(--muted)}
    .date{color:var(--muted)}
    .badge{display:inline-block;padding:.25em .55em;border-radius:999px;background:var(--primary-weak);color:var(--primary);font-size:12px;font-weight:700}
  </style>
</head>
<body>
  <div class="container">
    <h1>公開メモ一覧</h1>

    <div class="panel">
      <div class="panel-header">
        <form class="toolbar" method="get" action="<?= Uri::create('public') ?>">
          <input class="input" type="text" name="q" value="<?= e($q) ?>" placeholder="検索（タイトル / 本文）">
          <select class="select" name="order">
            <option value="updated" <?= $order==='updated'?'selected':'' ?>>更新日 降順</option>
            <option value="created" <?= $order==='created'?'selected':'' ?>>作成日 降順</option>
          </select>
          <button class="btn" type="submit">絞り込み</button>
        </form>
      </div>

      <div class="panel-body">
        <div class="links">
          <span class="chip"><a href="<?= Uri::create('auth/login') ?>">ログイン</a></span>
          <span class="chip"><a href="<?= Uri::create('auth/register') ?>">新規登録</a></span>
          <span class="chip"><a href="<?= Uri::create('notes') ?>">自分のメモへ</a></span>
        </div>

        <div class="table-wrap" role="region" aria-label="公開メモ一覧">
          <table>
            <thead>
              <tr>
                <th>ID</th>
                <th>タイトル</th>
                <th>作成者</th>
                <th>作成</th>
                <th>更新</th>
                <th>詳細</th>
              </tr>
            </thead>
            <tbody>
            <?php foreach ($notes as $n): ?>
              <tr>
                <td><?= (int)$n['id'] ?></td>
                <td class="title">
                  <?= e($n['title']) ?>
                </td>
                <td class="username"><?= e($n['username']) ?></td>
                <td class="date"><?= e($n['created_at']) ?></td>
                <td class="date"><?= e($n['updated_at']) ?></td>
                <td><a class="btn" href="<?= Uri::create('public/view/'.$n['id']) ?>">見る</a></td>
              </tr>
            <?php endforeach; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</body>
</html>
