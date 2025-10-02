<?php
/**
 * FuelPHP Security Configuration
 * app/config/security.php
 */
return array(

    // 出力の自動エスケープ（View 変数に自動適用）
    'auto_filter_output' => true,

    // Uri::create() などで URI を生成する際のフィルタ
    'auto_filter_uri' => true,

    // 追加の出力フィルタ（完成品と合わせて htmlentities を適用）
    'output_filter' => array('Security::htmlentities'),

    // 入力値フィルタ（必要に応じて追加）
    'input_filter' => array(),

    // 追加の URI フィルタ
    'uri_filter' => array('htmlentities'),

    // CSRF 保護：全 POST/PUT/DELETE に自動適用
    'csrf_autoload'   => true,
    'csrf_token_key'  => 'fuel_csrf_token',
    'csrf_expiration' => 0,

    // 必要に応じてトークン強度を上げる（本番では十分に長いランダム文字列を設定）
    // 'token_salt' => 'put-your-long-random-secret-string-here',
);
