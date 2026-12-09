<?php
$prefix="Database Backup";
$fileSystem_ITEM="DBbackup";

$returnURL=$pathAdminSlash.$fileSystem_ITEM."/view.php";


$sql=$sqlQuery["db_backup"]." order by id_item desc";
$allItems=getAllRecords($sql);
?>
<form id="dDB" method="POST" action="<?=$pathAdminSlash.$fileSystem_ITEM;?>/process.php" target="sendDataFrame">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">
	<input type="hidden" name="id_item" id="id_itemDB" value="">
	<input type="hidden" name="cmd" id="cmdDB" value="downloadBackup">
 <input type="hidden" name="checkSum" id="checkSumDB" value="">
</form>

<div class="view_canvas">
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$prefix;?></div></div>
	<div class="mainStructureView">
	<?php if(count($allItems)>0)
 {
 ?>  
		<table class="w80pcent">
			<tr class="th_bckgcol">
				<th>Backup Date</th>
				<th>Folder</th>
				<th>Action</th>
			</tr>
			<?php
   foreach($allItems as $m => $t)
   {
   ?>
   <tr class="rec">
    <td class="p5px w250px font14"><div class="fl_l "></div><?=$t["db_date"];?></td>
    <td class="p5px w250px font14"><div class="fl_l "></div><?=$t["db_folder"];?></td>
    <td class="txA_c">
     <div class="sbtn"><div id="downloadBackup<?=$t["id_item"];?>" data-checksum="<?=encrypt_id(intval($t["id_item"]));?>" data-returnsid="0" class="download" data-tooltiptop="Download"></div></div>
     <?php
     if($m>0){?><div class="sbtn"><div id="deleteItem<?=$t["id_item"];?>" data-checksum="<?=encrypt_id(intval($t["id_item"]));?>" data-returnsid="0" class="delete" data-tooltiptop="Delete"></div></div>
      <?php } ?>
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
  <div class="norec">No BackUps to display</div>
  <?php
 }
	?>  
	</div>
</div>
<div class="mainCanvasBottom">
 <form id="dDB" method="POST" action="<?=$pathAdminSlash.$fileSystem_ITEM;?>/process.php" target="sendDataFrame"><input type="hidden" name="returnURL" value="<?=$returnURL;?>"></form> 
 <form id="actionForm" method="POST">
  <input type="hidden" id="cmd" name="cmd" value="createDBBackup">
  <input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
  <input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
  <input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
  <input id="createDBBackup" type="button" value="Create Backup" class="btn">
  <input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
 </form>
</div>
<iframe title="sendDataFrame" name="sendDataFrame" style="display:none;"></iframe>