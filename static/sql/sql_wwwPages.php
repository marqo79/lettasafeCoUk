<?php
$sqlQuery["wwwPages"] =
"SELECT 
  id_item,fileName,metaTitle,metaDescription,aliasHTACCESS,pageHeader,content,linkText,showFooterMenu,showSitemap,userModified,lastModified,canDelete,canModify,pageSnippet
FROM wwwPages";

$defaultSet["wwwPages"]=
[
  "id_sec" => "",
  "name" => "",
  "content" => "",
  "image" => "",
  "position" => "",
  "id_parent" => "",
  "visible" => "Y",
  "metaTitle" => "",
  "metaDescription" => "",
  "prefixlink" => ""
];