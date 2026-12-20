<?php
declare(strict_types=1);

$page = $argv[1] ?? 'index';
$lang = $argv[2] ?? 'bn';
putenv('TVEC_STATIC_EXPORT=1');
putenv('TVEC_EXPORT_LANG=' . $lang);
$_GET = [];
$_POST = [];
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SERVER['SCRIPT_NAME'] = '/' . $page . '.php';
chdir(dirname(__DIR__));
require dirname(__DIR__) . DIRECTORY_SEPARATOR . $page . '.php';
