<?php
use PHPMailer\PHPMailer\PHPMailer;

include("static/settings.php");
require_once __DIR__.'/static/admin_session.php';
requireAdminSession(
    $pathAdminSlash.'index.php',
    strcasecmp($_SERVER['HTTP_X_REQUESTED_WITH'] ?? '', 'XMLHttpRequest') === 0
);

$folder = $_GET['folder'];
include($document_root."routines/classWWWPage.php"); 
include($document_root.$adminSetPath."static/admin_settings.php");
require($document_root_to_public_html.'vendor/autoload.php');
$metaDat["title"]='Administration';
$metaDat["description"]='Administration for Lettasafe';
$uID = $_SESSION['adminuser']['userID'];
$uLStatus = $_SESSION['adminuser']['logged'];
$uType = $_SESSION['adminuser']['userType'];
$thisTemplate = $folder."/process.php";
include($document_root.$adminSetPath.$adminTemplateSetPath.$thisTemplate);
