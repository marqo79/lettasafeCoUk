<?php
$prefix="Shipping Zone";
$fileSystem_ITEM="shippingzones";

$sql="SELECT id_item,zone_name,countryIDs,countries_List,countyList,visible,freeAboveTotalOrder,highestShippingCap FROM shipping_zones order by id_item";
$allItems=getAllRecords($sql);
$returnURL=$pathAdminSlash.$fileSystem_ITEM.'/view.php';
?>
<div class="view_canvas">
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$prefix;?>s' List</div><a class="bbtnTop" href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php"><div class="addtxt">New <?=$prefix;?></div></a></div>
	<div class="mainStructureView">
  <?php if(count($allItems)>0)
  {
  ?>    
		<table class="w50pcent">
			<tr class="th_bckgcol">
				<th>Zone Name</th>
				<th>Action</th>
			</tr>
			<?php
			foreach($allItems as $m => $t)
			{
				$data_link = '';
				$actionMode = '';
				if (empty($_REQUEST['cmd2'])) {
					$data_link = 'data-link="' . $pathAdminSlash . $fileSystem_ITEM . '/editItem.php?id_item=' . $t['id_item'] . '"';
					$actionMode = "editItem";
				}				
			?>
			<tr class="cp rec" id="rec_<?=$t["id_item"];?>" <?=$data_link;?> data-tooltipFlat="Click on record to Edit">
				<td class="p5px  <?=$actionMode;?>  w250px font14"><div class="fl_l "></div><?=$t["zone_name"];?></td>
				<td class="txA_c">
					<a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php?id_item=<?=$t["id_item"];?>" class="sbtn"><div class="edit" data-tooltiptop="Edit"></div></a>
					<?php if($t["countries_List"]==""){?><div class="sbtn"><div id="deleteItem<?=$t["id_item"];?>" data-checksum="<?=encrypt_id(intval($t["id_item"]));?>" data-returnsid="0" class="delete" data-checksum="<?=encrypt_id(intval($t["id_item"]));?>" data-returnsid="0" data-tooltiptop="Delete"></div></div><?php } ?>
				</td>
			</tr>
			<?php
			}
			?>				
		</table>
  <?php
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
	<input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>	
</div>