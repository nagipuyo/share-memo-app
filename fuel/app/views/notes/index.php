<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>メモ一覧</title>
</head>
<body>
  <h1>メモ一覧</h1>

  <?php if ($m = Session::get_flash('success')): ?>
    <p style="color:green"><?= e($m) ?></p>
  <?php endif; ?>
  <?php if ($m = Session::get_flash('error')): ?>
    <p style="color:red"><?= $m ?></p>
  <?php endif; ?>

  <!-- 検索・絞り込みフォーム -->
  <form method="get" action="<?= Uri::create('notes') ?>">
    <input type="text" name="q" value="<?= e($q) ?>" placeholder="検索（タイトル/本文）">
    <select name="order">
      <option value="updated" <?= $order==='updated'?'selected':'' ?>>更新日降順</option>
      <option value="created" <?= $order==='created'?'selected':'' ?>>作成日降順</option>
    </select>
    <?php if ($tag): ?>
      <input type="hidden" name="tag" value="<?= e($tag) ?>">
    <?php endif; ?>
    <button type="submit">絞り込み</button>
    <?php if ($tag): ?>
      <a href="<?= Uri::create('notes') ?>">タグ絞り込み解除：<?= e($tag) ?></a>
    <?php endif; ?>
  </form>

  <p>
    <a href="<?= Uri::create('notes/create') ?>">＋ メモを作成</a> /
    <a href="<?= Uri::create('auth/logout') ?>">ログアウト</a> /
    <a href="<?= Uri::create('public') ?>">公開メモを見る</a>
  </p>

  <table border="1" cellpadding="6">
    <tr>
      <th>ID</th>
      <th>タイトル</th>
      <th>タグ</th>
      <th>公開</th>
      <th>作成</th>
      <th>更新</th>
      <th>操作</th>
    </tr>
    <?php foreach ($notes as $n): ?>
      <?php $tid = (int)$n['id']; $tlist = $tags_map[$tid] ?? []; ?>
      <tr>
        <td><?= $tid ?></td>
        <td><?= e($n['title']) ?></td>
        <td>
          <?php foreach ($tlist as $t): ?>
            <a href="<?= Uri::create('notes', [], ['tag'=>$t]) ?>" style="margin-right:6px">#<?= e($t) ?></a>
          <?php endforeach; ?>
        </td>
        <td><?= $n['is_public'] ? '公開' : '非公開' ?></td>
        <td><?= e($n['created_at']) ?></td>
        <td><?= e($n['updated_at']) ?></td>
        <td>
          <a href="<?= Uri::create('notes/edit/'.$tid) ?>">編集</a>
          <form method="post" action="<?= Uri::create('notes/delete/'.$tid) ?>" style="display:inline" onsubmit="return confirm('削除しますか？')">
            <?= \Form::csrf(); ?>
            <button type="submit">削除</button>
          </form>
        </td>
      </tr>
    <?php endforeach; ?>
  </table>
</body>
</html>
