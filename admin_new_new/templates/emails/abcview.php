<?php
$prefix="Email Template";
$fileSystem_ITEM="emails";
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/abcview.php";

$sql="SELECT id_item,emailTmplName,emailTmplFile,emailTmplDescription FROM emailTmpl where visible='Y' order by id_item";
$allItems=getAllRecords($sql);

?>
<div class="view_canvas">
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$prefix;?>s' List</div></div>
	<div class="mainStructureView">
	<?php if(count($allItems)>0)
 {
 ?>  
		<table class="w100pcent">
			<tr class="th_bckgcol">
				<th>Email Template</th>
				<th>Description</th>
				<th>Action</th>
			</tr>
			<?php
			foreach($allItems as $m => $t)
			{
			?>
			<tr class="rec">
				<td class="p5px font15"><?=$t["emailTmplName"];?></td>
				<td class="p5px font15"><?=$t["emailTmplDescription"];?></td>
				<td class="txA_c">
     <div class="sbtn"><div id="preview_<?=$t["id_item"];?>" class="bt_preview" data-tooltiptop="Preview Email" data-url="<?=$pathAdminSlash;?>e/emails/preview.php"></div></div>
     <div class="sbtn"><div id="sendemail_<?=$t["id_item"];?>" class="bt_sendEmail" data-tooltiptop="Send to Admin's Email" data-url="<?=$pathAdminSlash;?>e/emails/preview.php"></div></div>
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