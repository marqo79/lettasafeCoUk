<?php
$fileSystem_ITEM="gateways";
$prefix="Payment Options";
$returnURL=$pathAdminSlash.$fileSystem_ITEM.'/view.php';
$sql="SELECT id_item,name,enabled,description_admin,description_cust,folder,position,defaultpay from gateways order by position asc,id_item asc";
$allItems=getAllRecords($sql);
?>
<div class="view_canvas">
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$prefix;?>' List</div>
  <a class="bbtn fl_r" href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/sortItems.php"><div class="reorder">Sort/Reorder</div></a>
 </div>
	<div class="mainStructureView">
	<?php if(count($allItems)>0)
 {
 ?>  
		<table class="w100pcent cb mainStructureTb">
			<tr class="th_bckgcol">
				<th>Default</th>
				<th>Name</th>
				<th>Admin Info</th>
				<th>Enabled</th>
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
    $selected="";
    if($t['defaultpay']=='Y'){$selected='checked';}
   ?>
			<tr class="cp rec" id="rec_<?=$t["id_item"];?>" <?=$data_link;?> data-tooltipFlat="Click on record to Edit">
    <td class="txA_c">
					<label for="defaultpay_<?=$t["id_item"];?>" class="db">
						<input class="chbradio" type="radio" id="defaultpay_<?=$t["id_item"];?>" name="defaultpay" value="<?=$t["id_item"];?>" <?=$selected;?>>
					</label></td>
				<td class="p5px  <?=$actionMode;?>  w250 font14"><?=$t["name"];?></td>
				<td class="p5px  <?=$actionMode;?>  w50pcent font13"><?=$t["description_admin"];?></td>
				<td class="txA_c  <?=$actionMode;?>  w60 font11"><?=$t["enabled"];?></td>
				<td class="txA_c">
					<a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php?id_item=<?=$t["id_item"];?>" class="sbtn"><div class="edit" data-tooltiptop="Edit"></div></a>
				</td>
			</tr>
			<?php } ?>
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

</form>	
</div>
	