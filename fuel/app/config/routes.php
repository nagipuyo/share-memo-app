<?php
return array(
	'_root_'  => 'notes/index',  // notes/indexに変更
	'_404_'   => 'welcome/404',    // The main 404 route
	
	'hello(/:name)?' => array('welcome/hello', 'name' => 'hello'),

	  // SPA を既定に
	  'notes'               => 'notes/spa',

	  // 公開メモ（ログイン不要）
	  'public'              => 'public/index',      // 一覧
	  'public/n/(:num)'     => 'public/view/$1',    // 個別

	// KO（SPA）画面
'notes/spa'         => 'notes/spa',

// JSON API（Knockout が叩く）
'api/notes'         => 'api/notes/index',   // GET:一覧 / POST:作成
'api/notes/(:num)'  => 'api/notes/item/$1', // GET:詳細 / PUT:更新 / DELETE:削除


);
