<!DOCTYPE html>
<html lang="en-gb">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<link rel="icon" href="<?=$pathslash;?>favicon.ico" type="image/x-icon">
<link rel="stylesheet" type="text/css" href="<?=$pathslash.$adminSetPath;?>css/siteadmin.css">
<?php 
include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/headjs.php');
if (array_key_exists('title', $metaDat)){?><title><?=$metaDat["title"];?></title><?php }
if (array_key_exists('description', $metaDat)){?><meta name="description" content="<?=$metaDat["description"];?>"><?php }
?>
<?php
if(count($includeJS)>0)
{
	foreach($includeJS as $m=>$t)
	{?>
	<script src="<?=$pathslash.$adminSetPath;?>resources/<?=$t;?>"></script>
	<?php
	}
}
?>
</head>
<body>
 <div class="admin_topcontainer">
  <div class="logoimgtop"><div class="adminDomain"><?=$logoDomain;?></div></div>
  <?php /*<div class="logoimgtop"><img src="<?=$pathslash;?>images/logolight.png" alt="Lettasafe logo"></div> */?>
  <div class="admin_top_menu">
   <div class="atmenu_item">Welcome <?=$_SESSION['adminuser']['userName'];?></div>
   <div class="atmenu_item"><a href="<?=$pathslash.$adminSetPath;?>logout.php">Logout</a></div>
  </div>
 </div>
		
 <div class="admin_menu_left_container">

  <?php 
  $revOrders=getOrderCounters();
  //printR($revOrders);
  $menuItems=getMenuItems(0);
  //printR($menuItems);
  ?>
  <div class="menusleftc">
   <?=renderMenu($menuItems);?>
  </div>  
 </div>				
 <div class="admin_content_container">