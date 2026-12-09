<?php
$fileSystem_ITEM="articles";
$prefix="Article";
$allItems=getAllArticlesABC();
$returnURL=$pathAdminSlash.$fileSystem_ITEM.'/abcview.php';
?>
<div class="view_canvas">
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header">ABC <?=$prefix;?>s' List</div><a class="bbtnTop" href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php"><div class="addtxt">New <?=$prefix;?></div></a></div>
	
	<div class="mainStructureView">
	<?php if(count($allItems)>0)
 {
 ?>  
		<table class="w100pcent">
			<tr class="th_bckgcol">
				<th colspan="2">Title</th>
				<th>Meta Title</th>
				<th>Meta Description</th>
				<th>Date</th>
				<th>Visible</th>
				<th>Posted to No of Sections</th>
				<th>Action</th>
			</tr>
			<?php
			foreach($allItems as $m => $t)
			{
				$img=checkIfFileExists($pathToShopimages.$fileUploadSetting["articles"]["subfolders"]["thumbnails"]["path"],$t["image"],"placeholder.jpg");
				$data_link = '';
				$editItem = '';
				if (empty($_REQUEST['cmd2'])) {
					$data_link = 'data-link="' . $pathAdminSlash . $fileSystem_ITEM . '/editItem.php?id_item=' . $t['id_item'] . '"';
					$actionMode = "editItem";
				} 						
			?>
			<tr class="cp rec" id="rec_<?=$t["id_item"];?>" <?=$data_link;?> data-tooltipFlat="Click on record to Edit">
				<td class="p5px  <?=$actionMode;?> "><img class="img50" src="<?=$img["fullPath"];?>"></td>
				<td class="p5px  <?=$actionMode;?>  w400px font14"><div class="iconArticle fl_l"></div><?=$t["name"];?></td>
				<td class="p5px  <?=$actionMode;?>  font11"><?=$t["metaTitle"];?></td>
				<td class="p5px  <?=$actionMode;?>  font11"><?=$t["metaDescription"];?></td>
				<td class="txA_c  <?=$actionMode;?>  font11"><?=$t["date"];?></td>
				<td class="txA_c  <?=$actionMode;?>  w60 font11"><?=$t["visible"];?></td>
				<td class="txA_c  <?=$actionMode;?>  w60 font11"><?=$t["assigned"];?></td>
				<td class="txA_c">
					<a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php?id_item=<?=$t["id_item"];?>&returnURL=<?=$returnURL;?>" class="sbtn"><div class="edit" data-tooltiptop="Edit"></div></a>
     <div id="action_<?=$t["id_item"];?>" class="stogglearrowProdOn arrowListS">
      <div class="actionbox txA_l">
       <div class="aBtWrapp cp" id="deleteItem<?=$t["id_item"];?>" data-checksum="<?=encrypt_id(intval($t["id_item"]));?>" data-returnsid="0" data-fileSystem="<?=$fileSystem_ITEM;?>">
        <div class="acbtn"><div class="delete" data-tooltiptop="Delete"></div></div><div class="acbtHead">Delete</div>
       </div>
      </div>
     </div>     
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
	<input name="fileUploadSettingId[img]" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>	
</div>