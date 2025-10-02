<?php
/**
 * The development database settings. These get merged with the global settings.
 */

 return array(
	'default' => array(
	  'type'       => 'mysqli',
	  'connection' => array(
		'hostname'   => 'db',
		'database'   => 'fuelphp',
		'username'   => 'root',
		'password'   => 'root',
		'persistent' => false,
	  ),
	  'charset'    => 'utf8mb4',
	  'collation'  => 'utf8mb4_unicode_ci', // ★ これを追加
	  'profiling'  => true,
	),
  );
  
