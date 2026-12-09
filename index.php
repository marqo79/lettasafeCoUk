<?php
include("static/settings.php");
include($document_root."static/sql/sql_wwwPages.php");
include($document_root."static/sql/sql_articles.php");
include($document_root."static/sql/sql_homeRotator.php");

include($document_root."routines/classWWWPage.php"); 
include($document_root."routines/classProduct.php"); 
include($document_root."routines/functionsIndex.php"); 
$includeJS=["index.js","scroll2.js"];

$fileName= "index.php";
$thisTemplate = "index.php";

$wwwData = new WWWPage(0,$fileName);
$idwww=$wwwData->getPageId();
$metaDat["title"]=$wwwData->getPageMetaTitle();
$metaDat["description"]=$wwwData->getPageMetaDescription();
include(__DIR__.'/templates/includes/render-page.php');