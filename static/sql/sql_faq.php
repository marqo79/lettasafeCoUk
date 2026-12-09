<?php
$sqlQuery["faq"]=
"SELECT 
  id_item,question,answer,visible,image
FROM faq";

$sqlQuery["faq_relations"]=
"SELECT 
  id_sec,id_item,position
FROM faq_relations";
 
$sqlQuery["faq_sections"]= 
"SELECT 
  id_sec,name,alias,visible,position,id_parent,image,description
FROM faq_sections";

$defaultSet["faq_sections"]=
[
  "id_sec" => "",
  "name" => "",
  "alias" => "",
  "visible" => "N",
  "position" => "9999",
  "id_parent" => "1",
  "image" => "",
  "description" => ""
];
