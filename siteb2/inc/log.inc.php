<?php
$dt = time();
$page = $_SERVER['REQUEST_URI'] ?? '';
$ref = $_SERVER['HTTP_REFERER'] ?? '';
$path = "$dt|$page|$ref\r\n";

$logFile = 'log/' . (defined('PATH_LOG') ? PATH_LOG : 'path.log');
file_put_contents($logFile, $path, FILE_APPEND);
