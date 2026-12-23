<?php
$f=$_SERVER['DOCUMENT_ROOT'].parse_url($_SERVER['REQUEST_URI'],PHP_URL_PATH);
if (is_file($f) && !str_ends_with($f,'.php')) return false;
if (is_file($f) && str_ends_with($f,'index.php')===false) { http_response_code(403); exit; }
$_SERVER['SCRIPT_NAME']='/index.php'; require $_SERVER['DOCUMENT_ROOT'].'/index.php';
