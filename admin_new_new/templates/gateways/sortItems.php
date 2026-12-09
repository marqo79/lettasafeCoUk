<?php
$fileSystem_ITEM="gateways";
$prefix="Payment Options";
$sql="SELECT id_item,name,enabled,description_admin,description_cust,folder,position,defaultpay from gateways order by position asc,id_item asc";
$allItems=getAllRecords($sql);
$returnURL=$pathAdminSlash.$fileSystem_ITEM.'/view.php';
?>
<div class="view_canvas">
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$prefix;?> - Sort/Reorder</div></div>
	<div class="mainStructureView">
		<?php
  if(count($allItems)>0)
  {
		showGateways4Sorting($allItems);		
  }
  else
  {
   ?>
   <div class="norec">No records to display</div>
   <?php
  }
  ?>	  
	</div>
</div>						
<div class="mainCanvasBottom">
<form id="actionForm" method="POST">
	<input type="hidden" id="saveSortArticles" name="sOrder" value="">
	<input type="hidden" name="cmd" value="saveSortedItems">
	<input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">		
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">		
	<input name="uniqueID" id="uniqueID" value="<?=(int)$id_item;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>			
</div>