<?php
$uploadForm=true;
$uploadForm = $uploadFormOverride ? true : $uploadForm;

$prefix="Product Highlight";
$fileSystem_ITEM="producthighlights";
$returnURL=$pathAdminSlash.$fileSystem_ITEM.'/abcview.php';
$requestList=["id_item"];
foreach($requestList as $m => $t){$$t=@$_REQUEST[$t];}
$checkSum=decodeInt(intval(@$_REQUEST['id_item']));
$id_item=intval(@$_REQUEST['id_item']);
if($id_item==0)
{
	$cmdVar='insertItem';$headT="Insert";
	$dataRes=["id_item"=>"","name_ef"=>"","hintimage"=>"","captiontxt"=>"", "targetplace"=>"HIGHLIGHT"];
}
else
{
	$cmdVar='saveItem';$headT="Edit";
	$sql="SELECT id_item,name_ef,targetplace,hintimage,captiontxt FROM extrafields WHERE targetplace='HIGHLIGHT' and id_item =".$id_item;
	$dataRes=get1Record($sql);
}
$sqlg="SELECT id_sec,selector_efg,imageMaxSize,imageResizeRatio FROM extrafield_groups where selector_efg ='HIGHLIGHT' order by id_sec";
$allEFGroups=get1Record($sqlg);
?>

<div class="view_canvas">
<form id="mainForm"> 
 <div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?></div></div>
 <div class="notabsDataCanvas">
   <div class="itemBox flexbasis50proc">
    <div class="itemBoxHeadDiv">Caption Text:</div>
    <div class="itemBoxInputDiv">
     <div class="formInputDiv">
      <input name="name_ef" class="formInput font12" type="text" value="<?=$dataRes['captiontxt'];?>">
     </div>
    </div>
   </div>
   <?php if($uploadForm){ ?>
   <div class="itemBox flexbasis50proc">
    <div class="itemBoxHeadDiv"><?=$prefix;?> Image</div>
    <div class="itemBoxInputDiv">
    <?=uploadImageForm($pathToShopimages.$fileUploadSetting["xf".$dataRes['targetplace']]["subfolders"]["normal"]["path"],$dataRes['hintimage'],true,"upload","img");?>
    </div>					
   </div>
   <?php } ?>
 </div>
</form>	 
</div>
<div class="mainCanvasBottom">
<form id="actionForm">
 <input type="hidden" name="checkSum" value="<?=$checkSum;?>">
	<input type="hidden" name="cmd" value="<?=$cmdVar;?>">
	<input name="fileUploadSettingId[img]" id="fileUploadSettingId_img" value="xfHIGHLIGHT" type="hidden">
 <input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="uniqueID" id="uniqueID" value="<?=(int)$id_item;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
	<input type="hidden" name="returnURL" id="returnURL" value="<?=$returnURL;?>">	
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>	
</div>

