<?php
//printR($_REQUEST);
$prefix="Email Template";
$fileSystem_ITEM="emails";
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/abcview.php";
$dataRes=[];
$requestList=["file"];
foreach($requestList as $m => $t){$$t=@$_REQUEST[$t];}
?>
<div class="view_canvas">
 <?php 
 echo file_get_contents($pathslash.$templateSetPath.'emails/'.$file);
/// echo file_get_contents($document_root.$templateSetPath.'emails/'.$file);
 
 ?>
</div>
<div class="mainCanvasBottom">
 <?php
 /*
	<input id="uniqueID" type="hidden" name="uniqueID" value="<?=$id_item;?>">
	<input type="hidden" name="cmd" value="<?=$cmdVar;?>">
	<input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
 */?>
</div>


