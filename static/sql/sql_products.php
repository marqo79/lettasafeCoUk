<?php
$sqlQuery["products"] =
"SELECT 
  id_item,code,codeSKU,name,image,thumbnail,mainimage,metaTitle,metaDescription,showprice,price1,retailNetPrice,tradeNetPrice,shortdescriptionSrc,shortdescriptionEditor,shortdescriptionSnippet,description,rrp1,visible,oldPrice,keywords,productDetailsSrc,productDetailsSnippet,productDetailsEditor,productFixingKitsSrc,productFixingKitsSnippet,productFixingKitsEditor,productLetteringSrc,productLetteringSnippet,productLetteringEditor,productTechnicalSrc,productTechnicalSnippet,productTechnicalEditor,productDimensionsSrc,productDimensionsEditor,productDimensionsSnippet,productAssemblyInstructionsSrc,productAssemblyInstructionsSnippet,productAssemblyInstructionsEditor,productIndexDescriptionSrc,productIndexDescriptionSnippet,productIndexDescriptionEditor,templateComponents,onlyUpsell,parcelType,admin_note
FROM products";

$sqlQuery["productsSmall"] =
"SELECT 
  id_item,code,codeSKU,name,image,thumbnail,mainimage,metaTitle,metaDescription,showprice,price1,visible
FROM products";


$defaultSet["products"]=
[
  "id_item" => "",
  "code" => "",
  "codeSKU" => "",
  "name" => "",
  "image" => "",
  "thumbnail" => "",
  "mainimage" => "",
  "metaTitle" => "",
  "metaDescription" => "",
  "showprice" => "Y",
  "price1" => 0,
  "retailNetPrice" => 0,
  "tradeNetPrice" => 0,
  "shortdescriptionSrc" => "EDITOR",
  "shortdescriptionEditor" => "",
  "shortdescriptionSnippet" => "",
  "description" => "",
  "rrp1" => "",
  "visible" => "N",
  "oldPrice" => "",
  "keywords" => "",
  "productDetailsSrc" => "EDITOR",
  "productDetailsSnippet" => "",
  "productDetailsEditor" => "",
  "productFixingKitsSrc" => "EDITOR",
  "productFixingKitsSnippet" => "",
  "productFixingKitsEditor" => "",
  "productLetteringSrc" => "EDITOR",
  "productLetteringSnippet" => "",
  "productLetteringEditor" => "",
  "productTechnicalSrc" => "EDITOR",
  "productTechnicalSnippet" => "",
  "productTechnicalEditor" => "",
  "productDimensionsSrc" => "EDITOR",
  "productDimensionsEditor" => "",
  "productDimensionsSnippet" => "",
  "productAssemblyInstructionsSrc" => "EDITOR",
  "productAssemblyInstructionsSnippet" => "",
  "productAssemblyInstructionsEditor" => "",
  "productIndexDescriptionSrc" => "EDITOR",
  "productIndexDescriptionSnippet" => "",
  "productIndexDescriptionEditor" => "",
  "templateComponents" => "",
  "onlyUpsell" => "N",
  "parcelType" => "",
  "admin_note" => ""
];


$sqlQuery["products_extrafields"] =
"SELECT 
  id_item,id_prod,position,xfselected,hintimage,hintimage_show,captiontxt,captiontxt_show,howManyShow
FROM products_extrafields";

$sqlQuery["products_gallery"] =
"SELECT 
  id_item,id_prod,image,image_info,position,altImg
FROM products_gallery";

$sqlQuery["products_misc"] =
"SELECT 
  id_item,id_prod,image,image_info,position,altImg
FROM products_misc";

$sqlQuery["products_similar"] =
"SELECT 
  pid,pidsim,pos
FROM products_similar";

$sqlQuery["products_tree"] =
"SELECT 
  id_item,id_sec,position
FROM products_tree";

$sqlQuery["products_upsell"] =
"SELECT 
  pid
FROM products_upsell";

$sqlQuery["sections"] = 
"SELECT 
  id_sec,name,thumbnail,image,box_image,metaTitle,metaDescription,shortDescription,
  bottomSnippet,boxSnippet,topSnippet,id_parent,visible,position,carouselVisible,carouselPosition
FROM sections";

$defaultSet["sections"]=
[
  "id_sec" => "",
  "name" => "",
  "thumbnail" => "",
  "image" => "",
  "box_image" => "",
  "metaTitle" => "",
  "metaDescription" => "",
  "shortDescription" => "",
  "bottomSnippet" => "",
  "boxSnippet" => "",
  "topSnippet" => "",
  "id_parent" => "",
  "visible" => "N",
  "position" => "",
  "carouselVisible" => "",
  "carouselPosition" => ""
];