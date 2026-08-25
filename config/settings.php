<?php
return array(
	// which type of store to use.
	// valid options: 'json', 'database'
	'store' => 'database',

	// if the json store is used, give the full path to the .json file
	// that the store writes to.
	'path' => storage_path().'/settings.json',

	// if the database store is used, set the name of the table used..
	'table' => 'settings',

	// If the database store is used, you can set which connection to use. if
	// set to null, the default connection will be used.
	'connection' => null,

	// profile picture path
	'profile_picture_folder' => '/uploads/images/',
	'chat_picture_folder' => '/uploads/user_chat_img/',

	// occupation picture path
	'occupation_picture_folder' => '/uploads/images/occupation/',

	// ad video path
	'ad_folder' => '/uploads/ad/',

	// site logo path
	'site_logo_folder' => '/uploads/images/logo/',
);
