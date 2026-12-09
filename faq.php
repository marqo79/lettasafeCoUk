<?php
include("static/settings.php");
include($document_root."static/sql/sql_wwwPages.php");
include($document_root."static/sql/sql_faq.php");
include($document_root."routines/classWWWPage.php"); 
$includeJS=[];
$fileName= "faq.php";
$thisTemplate = "faq.php";


$idwww=3000;
$wwwData = new WWWPage(0,$fileName);
$idwww=$wwwData->getPageId();
$metaDat["title"]=$wwwData->getPageMetaTitle();
$metaDat["description"]=$wwwData->getPageMetaDescription();
include(__DIR__.'/templates/includes/render-page.php');