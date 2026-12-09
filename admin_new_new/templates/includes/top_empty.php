<!DOCTYPE html>
<html lang="en-gb">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<link rel="icon" href="<?=$pathslash;?>favicon.ico" type="image/x-icon">
<link rel="stylesheet" type="text/css" href="<?=$pathslash.$adminSetPath;?>css/siteadmin.css">
<?php 
include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/headjs.php');
?>
<link rel="preload" href="<?=$pathslash;?>css/montserrat-v18-latin-regular.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?=$pathslash;?>css/fredericka-the-great-v10-latin-regular.woff2" as="font" type="font/woff2" crossorigin>
<?php
if (array_key_exists('title', $metaDat)){?><title><?=$metaDat["title"];?></title><?php }
if (array_key_exists('description', $metaDat)){?><meta name="description" content="<?=$metaDat["description"];?>"><?php }
?>
<?php
if(count($includeJS)>0)
{
	foreach($includeJS as $m=>$t)
	{?>
	<script src="<?=$pathslash;?><?=$t;?>"></script>
	<?php
	}
}
?>
</head>
<body>
<div class="admino_content_container">