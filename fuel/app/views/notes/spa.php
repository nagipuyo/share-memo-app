<!doctype html>
<html lang="ja">
<head>
  <meta charset="UTF-8">
  <title>学習メモ（KO SPA）</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">

  <!-- CSRF -->
  <meta name="csrf-token-key"   content="<?= e($csrf_token_key) ?>">
  <meta name="csrf-token-value" content="<?= e($csrf_token_value) ?>">

  <!-- ライブラリ -->
  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="https://unpkg.com/knockout@3.5.1/build/output/knockout-latest.js"></script>

  <style>
    body { font-family: system-ui, -apple-system, Segoe UI, Roboto, 'Hiragino Kaku Gothic ProN', Meiryo, sans-serif; margin: 18px; }
    h1 { margin-bottom: 10px; }
    .wrap { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
    .card { border: 1px solid #ddd; border-radius: 10px; padding: 12px; background: #fff; box-shadow: 0 2px 6px rgba(0,0,0,0.05); }
    .row { display: flex; gap: 8px; align-items: center; }
    .row > * { flex: 1; }
    .muted { color: #666; font-size: 12px; }
    .note-item { border-bottom: 1px dashed #ddd; padding: 8px 0; }
    .note-item:last-child { border-bottom: none; }
    label { display:block; margin:6px 0 4px; }
    input[type=text], textarea, select { width: 100%; padding: 8px; border-radius: 6px; border: 1px solid #ccc; }
    textarea { min-height: 140px; }
    .error { color: #b00020; margin: 6px 0; }
    .tag { display:inline-block; padding: 2px 6px; margin: 2px 4px 0 0; border-radius: 999px; border: 1px solid #ddd; font-size: 12px; }
    .actions button { margin-right: 6px; }
    
    /* 編集フォームのボタン配置を改善 */
    .form-actions { 
      display: flex; 
      gap: 12px; 
      margin-top: 16px; 
      flex-wrap: wrap; 
    }
    .form-actions button { 
      flex: 1; 
      min-width: 120px; 
      padding: 10px 16px; 
      border-radius: 6px; 
      border: 1px solid #007cba; 
      background: #007cba; 
      color: white; 
      cursor: pointer; 
      font-size: 14px; 
    }
    .form-actions button:hover { 
      background: #005a87; 
    }
    .form-actions button:last-child { 
      background: #6c757d; 
      border-color: #6c757d; 
    }
    .form-actions button:last-child:hover { 
      background: #545b62; 
    }
    
    /* 公開メモボタンのスタイリング */
    .toolbar {
      margin-top: 20px;
      text-align: center;
    }
    
    .public-btn {
      background: #28a745;
      color: white;
      border: 1px solid #28a745;
      padding: 12px 24px;
      border-radius: 6px;
      font-size: 16px;
      cursor: pointer;
      transition: background-color 0.2s ease;
    }
    
    .public-btn:hover {
      background: #218838;
      border-color: #1e7e34;
    }

      /* 追加：ログアウトボタン */
  .logout-btn {
    background: #dc3545; color: #fff; border: 1px solid #dc3545;
    padding: 12px 24px; border-radius: 6px; font-size: 16px; cursor: pointer;
    transition: background-color .2s ease; margin-left: 12px;
  }
  .logout-btn:hover { background: #c82333; border-color: #bd2130; }

  </style>
</head>
<body>
  <h1>学習メモ</h1>

  <div class="wrap" data-bind="with: vm">
    <!-- 左：一覧 -->
    <div class="card">
      <div class="row" style="margin-bottom:8px;">
        <input type="text" placeholder="検索（タイトル・本文）" data-bind="value: q, valueUpdate: 'afterkeydown'">
        <select data-bind="value: order">
          <option value="updated">更新日時↓</option>
          <option value="created">作成日時↓</option>
        </select>
        <input type="text" placeholder="タグで絞り込む（完全一致）" data-bind="value: tag, valueUpdate: 'afterkeydown'">
        <button data-bind="click: reload">検索/再読込</button>
      </div>

      <div data-bind="foreach: notes">
        <div class="note-item">
          <div class="row">
            <strong data-bind="text: title"></strong>
            <span class="muted" data-bind="text: updated_at"></span>
          </div>
          <div class="muted">公開: <span data-bind="text: is_public ? 'はい' : 'いいえ'"></span></div>
          <div data-bind="text: body"></div>
          <div data-bind="foreach: tags">
            <span class="tag" data-bind="text: $data"></span>
          </div>
          <div class="actions" style="margin-top:6px;">
            <button data-bind="click: $parent.edit.bind($parent, $data)">編集</button>
            <button data-bind="click: $parent.remove.bind($parent, $data)">削除</button>
          </div>
        </div>
      </div>

      <div class="muted" data-bind="visible: notes().length === 0">該当するメモがありません。</div>
      <div class="muted" data-bind="visible: notes().length > 0">合計 <span data-bind="text: notes().length"></span> 件</div>
    </div>

    <!-- 右：編集フォーム -->
    <div class="card">
      <h3 data-bind="text: isEditing() ? 'メモを編集' : 'メモを追加'"></h3>
      <div class="error" data-bind="text: error"></div>

      <label>タイトル</label>
      <input type="text" data-bind="value: form.title">

      <label>本文</label>
      <textarea data-bind="value: form.body"></textarea>

      <label>タグ（カンマ区切り）</label>
      <input type="text" placeholder="例）アルゴリズム, 線形代数" data-bind="value: form.tags">

      <div class="row">
        <label><input type="checkbox" data-bind="checked: form.is_public"> 公開する</label>
      </div>

      <div class="form-actions">
        <button data-bind="click: save, text: isEditing() ? '更新' : '追加'"></button>
        <button data-bind="click: reset">クリア</button>
      </div>
    </div>
  </div>

  <!-- 追加：公開メモボタンとログアウトボタン（一覧と追加ページの下） -->
  <div class="toolbar">
  <button type="button" onclick="location.href='/public'" class="public-btn">公開メモを閲覧</button>
  <button type="button" onclick="doLogout()" class="logout-btn">ログアウト</button>
</div>


<script>
// ライブラリの読み込み確認
function waitForLibraries() {
  if (typeof ko !== 'undefined' && typeof $ !== 'undefined') {
    initApp();
  } else {
    setTimeout(waitForLibraries, 100);
  }
}

function initApp() {
  const CSRF_KEY   = document.querySelector('meta[name="csrf-token-key"]').getAttribute('content');
  const CSRF_VALUE = document.querySelector('meta[name="csrf-token-value"]').getAttribute('content');

  function ajax(method, url, data) {
    const opts = { method, url, dataType: 'json', headers: {} };
    if (method === 'GET') {
      opts.data = data || {};
    } else if (method === 'POST') {
      opts.data = Object.assign({}, data || {}, { [CSRF_KEY]: CSRF_VALUE });
    } else {
      // PUT/DELETE: x-www-form-urlencoded で php://input へ
      opts.data = $.param(Object.assign({}, data || {}, { [CSRF_KEY]: CSRF_VALUE }));
      opts.contentType = 'application/x-www-form-urlencoded; charset=UTF-8';
      opts.processData = false;
    }
    return $.ajax(opts);
  }

  function ViewModel() {
    const self = this;

    // 検索条件
    self.q     = ko.observable('');
    self.order = ko.observable('updated');
    self.tag   = ko.observable('');

    // データ
    self.notes = ko.observableArray([]);
    self.error = ko.observable('');

    // フォーム
    self.form = {
      id:        ko.observable(null),
      title:     ko.observable(''),
      body:      ko.observable(''),
      tags:      ko.observable(''),
      is_public: ko.observable(false),
    };
    self.isEditing = ko.pureComputed(() => self.form.id() !== null);

    self.reload = function() {
      self.error('');
      ajax('GET', '/api/notes', { q: self.q(), order: self.order(), tag: self.tag() })
        .done(function(list) {
          list.forEach(n => {
            if (n.updated_at) n.updated_at = n.updated_at.replace('T',' ').replace('Z','');

            n.is_public = (n.is_public === 1 || n.is_public === '1') ? 1 : 0;
          });
     
          self.notes(list);
        })
        .fail(function(xhr) {
          self.error('読み込み失敗: ' + (xhr.responseJSON && xhr.responseJSON.error ? xhr.responseJSON.error : xhr.status));
        });
    };

    self.reset = function() {
      self.error('');
      self.form.id(null);
      self.form.title('');
      self.form.body('');
      self.form.tags('');
      self.form.is_public(false);
    };

    self.edit = function(note) {
      self.error('');
      self.form.id(note.id);
      self.form.title(note.title || '');
      self.form.body(note.body || '');
      self.form.tags((note.tags || []).join(', '));
      self.form.is_public(note.is_public === 1 || note.is_public === '1');

    };

    self.save = function() {
      self.error('');
      const id  = self.form.id();
      const dto = {
        title:     self.form.title(),
        body:      self.form.body(),
        tags:      self.form.tags(),
        is_public: self.form.is_public() ? 1 : 0,
      };
      if (!dto.title || !dto.body) {
        self.error('タイトルと本文は必須です');
        return;
      }
      if (id === null) {
        ajax('POST', '/api/notes', dto)
          .done(function(created) {
            if (created.updated_at) created.updated_at = created.updated_at.replace('T',' ').replace('Z','');
            created.is_public = (created.is_public === 1 || created.is_public === '1') ? 1 : 0; // ★追加
            self.notes.unshift(created);
            self.reset();
          })
          .fail(function(xhr) {
            self.error('追加に失敗: ' + (xhr.responseJSON && xhr.responseJSON.error ? xhr.responseJSON.error : xhr.status));
          });
      } else {
        ajax('PUT', '/api/notes/' + id, dto)
          .done(function(updated) {
            if (updated.updated_at) updated.updated_at = updated.updated_at.replace('T',' ').replace('Z','');
            updated.is_public = (updated.is_public === 1 || updated.is_public === '1') ? 1 : 0; // ★追加
            const idx = self.notes().findIndex(n => n.id === id);
            if (idx >= 0) {
              const arr = self.notes().slice(0);
              arr[idx] = updated;
              self.notes(arr);
            }
            self.reset();
          })
          .fail(function(xhr) {
            self.error('更新に失敗: ' + (xhr.responseJSON && xhr.responseJSON.error ? xhr.responseJSON.error : xhr.status));
          });
      }
    };

    self.remove = function(note) {
      if (!confirm('削除しますか？')) return;
      self.error('');
      ajax('DELETE', '/api/notes/' + note.id, {})
        .done(function() {
          self.notes.remove(n => n.id === note.id);
          if (self.form.id() === note.id) self.reset();
        })
        .fail(function(xhr) {
          self.error('削除に失敗: ' + (xhr.responseJSON && xhr.responseJSON.error ? xhr.responseJSON.error : xhr.status));
        });
    };
  }

  window.vm = new ViewModel();
  ko.applyBindings({ vm: window.vm });
  vm.reload();
}

// ライブラリの読み込みを待ってから初期化開始
waitForLibraries();
</script>
</body>
</html>

<script>
/* 追加：ログアウト処理（POST優先→失敗時GETにフォールバック） */
function doLogout() {
  try {
    const keyMeta   = document.querySelector('meta[name="csrf-token-key"]');
    const valueMeta = document.querySelector('meta[name="csrf-token-value"]');
    const CSRF_KEY  = keyMeta ? keyMeta.getAttribute('content') : 'fuel_csrf_token';
    const CSRF_VAL  = valueMeta ? valueMeta.getAttribute('content') : '';

    // jQuery が既に読み込まれている前提（上部で読み込み済み）
    $.ajax({
      method: 'POST',
      url: '/auth/logout',
      data: { [CSRF_KEY]: CSRF_VAL },
      success: function() { window.location.href = '/auth/login'; },
      error: function() { window.location.href = '/auth/logout'; } // GET にフォールバック
    });
  } catch (e) {
    // 何かあっても最終的に GET へ
    window.location.href = '/auth/logout';
  }
}
</script>
