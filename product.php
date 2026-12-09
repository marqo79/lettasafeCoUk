<?php
include("static/settings.php");
$pcode=$_REQUEST['pcode'];
$pcode=replacechar($pcode);
$pname=$_REQUEST['prname'];
$pname=replacechar($pname);
$secid=2;

if(empty($pcode) || empty($pname)){
 //redirect
 header("Location: " . ((isset($_SERVER['HTTPS']) ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . "/"));
 exit;
}
else
{
 //print_r($_REQUEST);exit;

 include($document_root."static/sql/sql_wwwPages.php");
 include($document_root."static/sql/sql_products.php");
 include($document_root."static/sql/sql_country.php");
 include($document_root."static/sql/sql_extrafields.php");
 include($document_root."static/sql/sql_orders.php");
 include($document_root."routines/functionsProduct.php");
 include($document_root."routines/classOrder.php"); 
 include($document_root."routines/classProduct.php");

 $includeJS=["product.js"]; 
 
 $fileName= "product.php";
 $thisTemplate = "product.php";
 $product = Product::findByCode($pcode) ?? Product::createEmpty();
 $idwww=$product->getProductId()+5000;
 
 
 $metaDat["title"]=$product->getProductMetaTitle();
 $metaDat["description"]=$product->getProductMetaDescription();
 include(__DIR__.'/templates/includes/render-page.php');
}
