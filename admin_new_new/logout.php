<?php
//$pathinclude='/home/u384056229/domains/lettasafe.com/public_html/m.lettasafe.com/';
include("static/settings.php");
$metaDat["title"]='Administration';
$metaDat["description"]='Administration for Lettasafe';
session_destroy();
header("Location: ".$pathslash.$adminSetPath."index.php");
exit;