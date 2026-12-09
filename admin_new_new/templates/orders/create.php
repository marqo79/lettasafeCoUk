<?php
//email enter
////check if exists
//new customer
//search for customer
//select product
//select options
//send order
//send link to payment
$fileSystem_ITEM="customers";	
$countries=getCountries();
?>
	<div class="view_canvas"> 
		<div class="viev_canvasTopDiv"><div class="viev_canvas_Header">Create New Order</div></div>
		<div class="generalDataCanvas">
		<form id="actionForm" method="POST">
			<div class="searchBox">
				<input name="skey" class="skey formInput font14 w250" type="text" value="<?=@$skey;?>">
				<div class="ic_removesearchkey" data-tooltiptop="Clear search term"></div><div class="ic_search" data-tooltiptop="Search"></div>
				<input name="page" type="hidden" value="">
				<input id="cmd" name="cmd" type="hidden" value="search">
			</div>	
			<input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
			<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
			<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
			<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
		</form>   
  </div>
 </div>
<div class="mainCanvasBottom">
	<div class="naviBottom">

	</div>
</div>