<?php 
include("static/settings.php");
include($document_root."static/sql/sql_orders.php"); 
include($document_root."static/sql/sql_products.php"); 
include($document_root."static/sql/sql_wwwPages.php"); 
include($document_root."routines/classWWWPage.php"); 
include($document_root."routines/functionsProduct.php");
include($document_root."routines/classProduct.php");
include($document_root."routines/classOrder.php");
$includeJS=["print.js"];

$file_name= "index.php";
$thisTemplate = "gateways/".$gatewayVendor."/order-status.php";

$wwwData = new wwwPage(0,$file_name);
$idwww=$wwwData->getPageId();
$metaDat["title"]=$wwwData->getPageMetaTitle();
$metaDat["description"]=$wwwData->getPageMetaDescription();
include(__DIR__.'/templates/includes/render-page.php');