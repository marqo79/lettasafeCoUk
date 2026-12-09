<?php
$pcode = filter_input(INPUT_GET, 'code', FILTER_SANITIZE_STRING);
if(empty($pcode)){
 //redirect
 header("Location: " . ((isset($_SERVER['HTTPS']) ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . "/"));
 exit;
}
else
{
 //print_r($_REQUEST);exit;
 include("static/settings.php");
 include($document_root."static/sql/sql_homeRotator.php");
 include($document_root."static/sql/sql_products.php");
 include($document_root."routines/classProduct.php");
 include($document_root."routines/functionsProduct.php");
 $includeJS=[]; 
 $fileName= "similar.php";
 $thisTemplate = "similar.php";
 $product= new Product("",$pcode);
 $idwww=$product->getProductId()+5000;
 
 $metaDat["title"]=$product->getProductMetaTitle();
 $metaDat["description"]=$product->getProductMetaDescription();
 include(__DIR__.'/templates/includes/render-page.php');
}