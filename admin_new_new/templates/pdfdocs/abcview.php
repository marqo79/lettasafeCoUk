<?php
$fileSystem_ITEM="pdfdocs";
$prefix="PDF File";
$sql=$sqlQuery["pdfs"]." order by id_item";
$allItems=getAllRecords($sql);
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/abcview.php";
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
				<th>Description</th>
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
				<td class="w250px  <?=$actionMode;?>  font14 iconPDFSmall"><div class="fl_l "></div><?=$t["pdf_file"];?></td>
				<td class="p5px  <?=$actionMode;?>  font11"><?=$t["pdf_desc"];?></td>
				<td class="txA_c">
					<a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php?id_item=<?=$t["id_item"];?>" class="sbtn"><div class="edit" data-tooltiptop="Edit"></div></a>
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
<?php
/*  
<form id="actionForm" method="POST">
	<input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
</form>		
*/
?>
</div>