<?php
require_once __DIR__ . '/local-config.php';
$databaseHost=lettaSafeConfig('LETTASAFE_DB_HOST');
$databaseUsername=lettaSafeConfig('LETTASAFE_DB_USER');
$databasePassword=lettaSafeConfig('LETTASAFE_DB_PASSWORD');
$databaseName=lettaSafeConfig('LETTASAFE_DB_NAME');  

$pDB = mysqli_connect($databaseHost,$databaseUsername,$databasePassword);
mysqli_select_db($pDB,$databaseName) or die ('db error');
mysqli_report(MYSQLI_REPORT_STRICT);

$mysqli = new mysqli($databaseHost,$databaseUsername,$databasePassword,$databaseName);