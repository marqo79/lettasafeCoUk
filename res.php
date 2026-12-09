<?php

$canonical='';
$checkedR='';$checkedC='';$enterVal='';
error_reporting(E_ALL);
echo strlen('2½ Brick Pier or Wall');




function printR($arr) {
 echo sprintf('<pre>%s</pre>', print_r($arr, true));
}