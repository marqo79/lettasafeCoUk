<?php
$fileSystem_ITEM="websites";

$prefix="WebPage";

$returnURL=$pathAdminSlash.$fileSystem_ITEM."/abcview.php";
$sql="SELECT id_item,fileName,metaTitle,metaDescription,aliasHTACCESS,pageHeader,content,linkText,showFooterMenu,showSitemap,userModified,lastModified,canDelete,canModify,pageSnippet from wwwPages order by fileName,id_item";

$allItems=getAllRecords($sql);
?>
<div class="view_canvas">
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header">ABC <?=$prefix;?>s' List</div><a class="bbtnTop" href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php"><div class="addtxt">New <?=$prefix;?></div></a></div>
	<div class="mainStructureView">
  <?php if(count($allItems)>0)
  {
  ?>   
		<table class="w100pcent">
			<tr class="th_bckgcol">
				<th>File Name</th>
				<th>Link Name</th>
				<th>Meta Title</th>
				<th>Meta Description</th>
				<th>Update Date</th>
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
				<td class="p5px  <?=$actionMode;?>  w250px font14"><div class="fl_l"></div><?=$t["fileName"];?></td>
				<td class="p5px  <?=$actionMode;?>  font14"><div class="fl_l"></div><?=$t["linkText"];?></td>
				<td class="p5px  <?=$actionMode;?>  font11"><?=$t["metaTitle"];?></td>
				<td class="p5px  <?=$actionMode;?>  font11"><?=$t["metaDescription"];?></td>
				<td class="txA_c  <?=$actionMode;?>  font11"><?=$t["lastModified"];?></td>
				<td class="txA_c">
					<a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php?id_item=<?=$t["id_item"];?>" class="sbtn"><div class="edit" data-tooltiptop="Edit"></div></a>
					<?php
					if($t["canDelete"]=="Y"){?><div class="sbtn"><div id="deleteItem<?=$t["id_item"];?>" data-checksum="<?=encrypt_id(intval($t["id_item"]));?>" data-returnsid="" class="delete" data-tooltiptop="Delete"></div></div><?php } ?>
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
 </form>		
</div>