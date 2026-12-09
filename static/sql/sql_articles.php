<?php
$sqlQuery["articles"]=
"SELECT 
  id_item,name,content,date,visible,metaTitle,metaDescription,prefixlink,image 
FROM articles";

$defaultSet["articles"]=
["id_item"=>"","name"=>"","content"=>"","date"=>"","visible"=>"N","metaTitle"=>"","metaDescription"=>"","prefixlink"=>"letterbox","image"=>""];

$sqlQuery["articles_options"]= 
"SELECT
  id_option,value,code,title 
FROM articles_options";

$sqlQuery["articles_relations"]= 
"SELECT 
  id_sec,id_item,position,sort_type_art
FROM articles_relations";

$sqlQuery["articles_sections"]= 
"SELECT 
  id_sec,name,content,image,position,id_parent,visible,metaTitle,metaDescription,prefixlink
FROM articles_sections";

$defaultSet["articles_sections"]=
[
  "id_sec" => "",
  "name" => "",
  "content" => "",
  "image" => "",
  "position" => "9999",
  "id_parent" => "1",
  "visible" => "Y",
  "metaTitle" => "",
  "metaDescription" => "",
  "prefixlink" => "postbox"
];

