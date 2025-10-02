<?php
return array(
    'driver'        => 'cookie',           // 開発はcookieでOK（本番はdb/fileでも）
    'cookie_name'   => 'memoapp_session',
    'expiration_time' => 7200,             // 2時間
    'secure_cookie' => false,              // HTTPSのみならtrue
    'http_only'     => true,
);
