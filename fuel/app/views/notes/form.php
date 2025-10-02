<!doctype html>
<html>
<head>
  <meta charset="utf-8">
  <title>メモ<?= $mode === 'edit' ? '編集' : '作成' ?></title>
</head>
<body>
  <h1>メモ<?= $mode === 'edit' ? '編集' : '作成' ?></h1>

  <?php if ($m = Session::get_flash('error')): ?>
    <p style="color:red"><?= $m ?></p>
  <?php endif; ?>

  <form method="post">
    <?= \Form::csrf(); ?>

    <p>
      <label>タイトル</label><br>
      <input type="text" name="title" value="<?= e($note['title'] ?? '') ?>" required>
    </p>

    <p>
      <label>本文</label><br>
      <textarea name="body" rows="10" cols="60" required><?= e($note['body'] ?? '') ?></textarea>
    </p>

    <p>
      <label><input type="checkbox" name="is_public" value="1" <?= !empty($note['is_public']) ? 'checked' : '' ?>> 公開する</label>
    </p>

    <p>
      <label>タグ（カンマ区切り）</label><br>
      <input type="text" name="tags" value="<?= e($note['tags_csv'] ?? '') ?>" placeholder="例: PHP, FuelPHP, 学習">
    </p>

    <p>
      <button type="submit"><?= $mode === 'edit' ? '更新' : '作成' ?></button>
      <a href="<?= Uri::create('notes') ?>">一覧に戻る</a>
    </p>
  </form>
</body>
</html>
