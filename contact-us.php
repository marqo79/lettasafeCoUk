<?php 
include("static/settings.php");
include($document_root."static/sql/sql_wwwPages.php");
include($document_root."routines/classWWWPage.php"); 
$includeJS=["product.js"];


$file_name= "contact-us.php";
$thisTemplate = "contact_us.php";

$wwwData = new wwwPage(0,$file_name);
$idwww=$wwwData->getPageId();
$metaDat["title"]=$wwwData->getPageMetaTitle();
$metaDat["description"]=$wwwData->getPageMetaDescription();
include(__DIR__.'/templates/includes/render-page.php');