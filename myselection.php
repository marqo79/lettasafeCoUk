<?php
include("static/settings.php");
$tokenLong = $_REQUEST['token'] ?? '';
$tokenLong = preg_replace('/[^a-zA-Z0-9_-]/', '', $tokenLong);

$metaDat["title"]="My Selection";
$metaDat["description"]="My Selection";
$includeJS=["product.js"]; 

if(isset($_COOKIE['tokendesign[token]']))
{//load design
 $linkToProdDesign=create_product_link($product->getProductName(), $product->getProductCode())."?token=".$tokenLong;
 $thisTemplate="product.php?token=".$_COOKIE['tokendesign[token]'];
}
else
{//load form
 $thisTemplate="myselection.php";
}

include(__DIR__.'/templates/includes/render-page.php');