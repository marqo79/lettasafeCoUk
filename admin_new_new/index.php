<?php
include("static/settings.php");
require_once __DIR__.'/static/admin_session.php';
include($document_root."static/sql/sql_ipAllowed.php");
include($document_root."static/sql/sql_user.php");
include($document_root.$adminSetPath."static/admin_settings.php");
//printR(get_included_files());
$ip = $_SERVER['REMOTE_ADDR'];
$ipVal=filter_var($ip, FILTER_VALIDATE_IP);
$isLogged = isAdminLoggedIn();
$expectedToken = hash("sha256", $adminCookieMasterKey);
$hasAccessCookie = (isset($_COOKIE[$adminCookieName]) && $_COOKIE[$adminCookieName] === $expectedToken) || $cookieJustSet;
//printR($_COOKIE);
// 🟢 CASE 1: IP OK or Cookie, and Logged In
if ((checkIP($ipVal) || $hasAccessCookie) && $isLogged) {
	$thisTopTemplate = "top.php";
	$thisTemplate = "overview.php";
	$thisBottomTemplate = "bottom.php";
}
// 🟡 CASE 2: IP OK or Cookie, but NOT logged in
elseif ((checkIP($ipVal) || $hasAccessCookie) && !$isLogged) {
	$thisTopTemplate = "top_login.php";
	$thisTemplate = "login.php";
	$thisBottomTemplate = "bottom_login.php";
}
// 🔴 CASE 3: IP not OK, Cookie not set
elseif (!checkIP($ipVal) && !$hasAccessCookie) {
	$thisTopTemplate = "top_login.php";
	$thisTemplate = "iprequest.php";
	$thisBottomTemplate = "bottom_login.php";
}
// 🟣 CASE 4: WTF fallback
else {
	$thisTopTemplate = "top_login.php";
	$thisTemplate = "error.php";
	$thisBottomTemplate = "bottom_login.php";
}

$metaDat["title"]='Administration';
$metaDat["description"]='Administration for Lettasafe'; 
//$uID=$_SESSION['adminuser']['userID'];
//$uLStatus=$_SESSION['adminuser']['logged'];
//$uType=$_SESSION['adminuser']['userType'];
$includeJS=[];
include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/'.$thisTopTemplate);
include($document_root.$adminSetPath.$adminTemplateSetPath.$thisTemplate);
include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/'.$thisBottomTemplate);
