<!DOCTYPE html>
<html lang="en-gb">
<head>
<meta charset="utf-8">
<meta name="format-detection" content="telephone=no">
<meta name="viewport" content="width=device-width,initial-scale=1.0">
<meta name="referrer" content="origin-when-crossorigin">
<link rel="preload" href="<?=$pathslash;?>css/montserrat-v18-latin-regular.woff2" as="font" type="font/woff2" crossorigin>
<link rel="preload" href="<?=$pathslash;?>css/fredericka-the-great-v10-latin-regular.woff2" as="font" type="font/woff2" crossorigin>
<link rel="icon" href="<?=$pathslash;?>favicon.ico" type="image/x-icon">

<link rel="preload" as="style" href="<?=$pathslash;?>css/site.css">
<link rel="stylesheet" type="text/css" href="<?=$pathslash;?>css/site.css"> 
<script src="<?=$pathslash;?>resources/Sortable.min.js"></script>
<script src="<?=$pathslash;?>resources/jquery.min.js" defer></script>
<script src="<?=$pathslash;?>resources/common.js" defer></script>
<script src="<?=$pathslash;?>resources/menu.js" defer></script>
<!-- <script src="<?=$pathslash;?>resources/Scroll.js" defer></script> -->
<script src="<?=$pathslash;?>resources/search.js" defer></script>
<?php
if(count($includeJS)>0)
{
	foreach($includeJS as $m=>$t)
	{?>
	<script src="<?=$pathslash;?>resources/<?=$t;?>" defer></script>
	<?php
	}
}
?>
<?php
if (array_key_exists('title', $metaDat)){?><title><?=$metaDat["title"];?></title><?php	echo "\n";}
if (array_key_exists('description', $metaDat)){?><meta name="description" content="<?=$metaDat["description"];?>"><?php	echo "\n";}
if (array_key_exists('keywords', $metaDat)){?><meta name="keywords" content="<?=$metaDat["keywords"];?>"><?php	echo "\n";}
if (array_key_exists('author', $metaDat)){?><meta name="author" content="Lettasafe"><?php	echo "\n";}
if (array_key_exists('copyright', $metaDat)){?><meta name="copyright" content="Lettasafe - Suppliers of letterboxes and postboxes"><?php	echo "\n";}
if (array_key_exists('social_type', $metaDat)){?><meta property="og:type" content="<?=$metaDat["social_type"];?>"><?php	echo "\n";}
if (array_key_exists('social_pid', $metaDat)){?><meta property="product:retailer_part_no" content="<?=$metaDat["social_pid"];?>"><?php	echo "\n";}
if (array_key_exists('social_image', $metaDat)){?><meta property="og:image" content="<?=$metaDat["social_image"];?>"><?php	echo "\n";}
if (array_key_exists('social_url', $metaDat)){?><meta property="og:url" content="<?=$metaDat["social_url"];?>"><?php	echo "\n";}
if (array_key_exists('social_title', $metaDat)){?><meta property="og:title" content="<?=$metaDat["social_title"];?>"><?php	echo "\n";}
if (array_key_exists('canonical', $metaDat)) {?><link rel="canonical" href="<?=$metaDat["canonical"];?>"><?php	echo "\n";} ?>
</head>
<body class="bgbody body">
<?php
//$telefonf=str_replace($gendata->telephone[0],'+44',$gendata->telephone);
//$telefonf= str_replace(' ', '', $telefonf);
//printR($_REQUEST);
?>
<div class="outline1">
	<div class="bd_top">
	 <div class="wcs">
   <?php $testimonials=getTestimonoials(0);?>
	   "<?=$testimonials["description"];?>"<br>
	   <span><i><?=$testimonials["author"];?></i></span>
	 </div>
  <img class="logo" src="<?=$pathslash.$imagesPath;?>logo.png" alt="Logo">
	 <div class="telnum"><a href="tel:<?=$generalData["telephone"];?>"><?=$generalData["telephone"];?></a></div>
	 <div class="menu_top">
	   <a href="<?=$pathslash;?>" onclick="return showSearch();"><div class="m3"></div><span>Search</span></a>
	   <a href="<?=$pathslash;?>"><div class="m1"></div><span>Home</span></a>
	   <a href="<?=$pathslash;?>contact-us.php"><div class="m2"></div><span>Contact</span></a>
	 </div>
	 <div class="searchbox">
   <form action="<?=$pathslash;?>search.php" method="GET">
    <div class="divflex">
     <div><input class="txt" name="q" type="text"></div>
     <div><input class="btn" type="image" src="<?=$pathslash.$imagesPath;?>empty.gif" alt="Search"></div>
    </div>
   </form>
   <a><img src="<?=$pathslash.$imagesPath;?>bt_close_search.png" alt="Close Search Pannel"></a>
  </div>
	 
	</div> 
	<div class="allcontent">
	 <?php MenuGen();?>
  <div class="full_content">
