<?php
$sqlQuery["pdfs"]=
"SELECT 
  id_item,pdf_file,pdf_desc
FROM pdfs";

$defaultSet["pdfs"]=["id_item" => "", "pdf_file" => "", "pdf_desc" => ""];