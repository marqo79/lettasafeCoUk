<?php
$sqlQuery["homeRotator"]=
"SELECT 
  pid,position
FROM homeRotator";

$sqlQuery["homeRotatorIndex"]=
"SELECT p.id_item,p.code, p.name, p.thumbnail, p.mainimage,p.image, p.price1, p.showprice, 
  p.shortdescriptionSnippet, p.description, p.metaDescription, p.keywords, 
  p.prod_index_description, p.templateComponents
  FROM homeRotator as pf 
  JOIN products as p ON p.id_item = pf.pid and p.visible = \"Y\"
  ORDER BY pf.position ASC";