<?php

return [
	'default' => env('BROADCAST_CONNECTION', 'log'),

	'connections' => [
		'log' => [
			'driver' => 'log',
		],

		'pusher' => [
			'driver' => 'pusher',
			'key' => env('PUSHER_APP_KEY'),
			'secret' => env('PUSHER_APP_SECRET'),
			'app_id' => env('PUSHER_APP_ID'),
			'options' => [
				'host' => env('WEBSOCKETS_HOST', '127.0.0.1'),
				'port' => env('WEBSOCKETS_PORT', 6001),
				'scheme' => env('WEBSOCKETS_SCHEME', 'http'),
				'useTLS' => false,
				'encrypted' => false,
			],
		],
	],
]; 