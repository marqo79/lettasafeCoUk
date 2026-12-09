<?php
$prefix="Parcel Type";
$fileSystem_ITEM="shippingparcel";
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/view.php";

$sql="SELECT id_item,parcelType FROM shipping_parcelTypes order by id_item";
$allItems=getAllRecords($sql);
?>
<div class="view_canvas">
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$prefix;?>s' List</div>
		<div class="bbtnTop"><div class="addtxt" id="newParcelType">New <?=$prefix;?></div></div>
 </div>
	<div class="mainStructureView">
  <?php if(count($allItems)>0)
  {
  ?>  
		<table class="w50pcent">
			<tr class="th_bckgcol">
				<th>Parcel Type</th>
				<th>Action</th>
			</tr>
			<?php
			foreach($allItems as $m => $t)
			{
				$data_link = '';
				$editItem = '';
				if (empty($_REQUEST['cmd2'])) {
					$data_link = 'data-link="' . $pathAdminSlash . $fileSystem_ITEM . '/editItem.php?id_item=' . $t['id_item'] . '"';
					$editItem = "editItem";
				}					
			?>
			<tr class="cp rec" id="rec_<?=$t["id_item"];?>" <?=$data_link;?>>
				<td class="p5px font14">
					<div id="parcelTDiv_<?=$t["id_item"];?>" class="height32px posRel">
						<?php /*<div class="labelQEdit"><?=$t["parcelType"];?></div>*/?>
						<input id="old_parcelT_<?=$t["id_item"];?>" name="old_parcelType_<?=$t["id_item"];?>" class="formInput font14" type="text" value="<?=$t["parcelType"];?>" disabled>
						<input id="parcelT_<?=$t["id_item"];?>" name="parcelType_<?=$t["id_item"];?>" class="fieldQEdit formInput font14" type="text" value="<?=$t["parcelType"];?>">
					</div>
				</td>
				<td class="txA_c">
					<div id="editparcelT_<?=$t["id_item"];?>" class="sbtn"><div class="edit" data-tooltiptop="Edit"></div></div>
					<div id="saveparcelT_<?=$t["id_item"];?>" class="txtbtn save btnGreen">SAVE</div>
					<?php
					$sqlUsedParcel="select id_item from products where parcelType=".$t["id_item"];
					$UsedParcel=getAllRecords($sqlUsedParcel);
					if(count($UsedParcel)==0){?><div class="sbtn"><div id="deleteItem<?=$t["id_item"];?>" data-checksum="<?=encrypt_id(intval($t["id_item"]));?>" data-returnsid="0" class="delete" data-tooltiptop="Delete"></div></div><?php } ?>					
				</td>
			</tr>
			<?php
			}
			?>
			<tr id="newEntry">
				<td colspan="2" class="p5px">
					<div class="itemBox w250 m0a">
						<div class="itemBoxHeadDiv">New <?=$prefix;?></div>
						<div class="itemBoxInputDiv">
							<div class="formInputDiv">
								<input id="parcelType0" name="parcelType0" class="formInput font12" type="text" value="">
								<div id="addparcelT_0" class="txtbtn save btnGreen">ADD</div>
							</div>
						</div>
					</div>
				</td>
			</tr>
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
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">	
</form>	
</div>

<script>
	$('[id^=saveparcelT_]').hide();
	
	$('#newEntry').hide();

	
	$('#newParcelType').click(function(){
		$('#newEntry').show();
		$('#parcelType0').css("width","auto");
	});
	

	

</script>