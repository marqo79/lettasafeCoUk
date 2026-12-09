<?php
$sqlQuery["extrafields"]=
"SELECT 
  id_item,codeSKU,name_ef,price_ef,retailNetPrice_ef,tradeNetPrice_ef,colour_code,targetplace,hintimage,captiontxt,user_entry,canbuy,functionName,typeEntry,mask,limitFromChar,limitToChar,validateNFrom,validateNTo,promptText,validationError,admin_note
FROM extrafields";

$sqlQuery["extrafield_groups"]=
"SELECT 
  id_sec,selector_efg,groupInfo,addNoneOption,selectionmode_efg,standalone_efg,selecetxt_efg,name_efg,efg_xtrainfo,imageMaxSize,imageResizeRatio,efield,howManyShow
FROM extrafield_groups";

$defaultSet["faq_sections"]=
[
	"id_item"=>"",
	"codeSKU"=>"",
	"name_ef"=>"",
	"price_ef"=>"",
	"retailNetPrice_ef"=>"0",
	"tradeNetPrice_ef"=>"0",
	"colour_code"=>"",
	"targetplace"=>"",
	"hintimage"=>"",
	"captiontxt"=>"",
	"user_entry"=>"N",
	"canbuy"=>"Y",
	"functionName"=>"",
	"typeEntry"=>"",
	"mask"=>"",
	"limitFromChar"=>"",
	"limitToChar"=>"",
	"validateNFrom"=>"",
	"validateNTo"=>"",
	"promptText"=>"",
	"validationError"=>"",
	"admin_note"=>""
];
