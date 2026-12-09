<?php
$prefix="Reviews";
$fileSystem_ITEM="reviews";
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/settings.php";

$cmdVar='saveItem';
$id_item=1;
$checkSum=decodeInt(intval($id_item));
$headT="Edit";
$allData=getReviewSettings();

?>
<div class="view_canvas">
<form id="mainForm">
 <div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?> Settings</div></div>
 <div class="mainStructureView">
  <div class="itemBox flexbasis100proc">
   <div class="itemBoxHeadDiv"><?=$prefix;?> Settings</div>
   <div class="itemBoxInputDiv">
    <div class="formInputDiv flexbasis100proc flexgrow1">
     <label for="reviewsGapPromptDays" class="label txA_l">FIRST Review Request after at least</label>
     <input id="reviewsGapPromptDays" name="reviewsGapPromptDays" class="formInput font15 w60" type="text" value="<?=$allData['reviewsGapPromptDays'];?>">
     <label for="reviewsGapPromptDays" class="label txA_l">days from Delivery Date</label>
    </div>
    <div class="formInputDiv flexbasis100proc flexgrow1">
     <label for="reviewsGapPokeDays" class="label txA_l">NEXT Review Request after at least</label>
     <input id="reviewsGapPokeDays" name="reviewsGapPokeDays" class="formInput font15 w60" type="text" value="<?=$allData['reviewsGapPokeDays'];?>">
     <label for="reviewsGapPromptDays" class="label txA_l">days from FIRST Request Date</label>
    </div>
    <div class="formInputDiv flexbasis100proc flexgrow1">
     <label for="reviewsGapLeaveDays" class="label txA_l">Never request after more than</label>
     <input id="reviewsGapLeaveDays" name="reviewsGapLeaveDays" class="formInput font15 w60" type="text" value="<?=$allData['reviewsGapLeaveDays'];?>">
     <label for="reviewsGapLeaveDays" class="label txA_l">days from Delivery Date</label>
    </div>
    <div class="formInputDiv flexbasis100proc flexgrow1">
     <label for="reviewRejectIfNoReply" class="label txA_l">Reject review if no reply for more than</label>
     <input id="reviewRejectIfNoReply" name="reviewRejectIfNoReply" class="formInput font15 w60" type="text" value="<?=$allData['reviewRejectIfNoReply'];?>">
     <label for="reviewRejectIfNoReply" class="label txA_l">days from Admin reaction</label>
    </div>    
   </div>
  </div>														
  
  
  
 </div>
</form>  
</div>
<div class="mainCanvasBottom">
<form id="actionForm">  
 <input type="hidden" name="checkSum" value="<?=$checkSum;?>">  
 <input type="hidden" name="cmd" value="<?=$cmdVar;?>">
 <input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
 <input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
 <input name="uniqueID" id="uniqueID" value="<?=(int)$id_item;?>" type="hidden">
 <input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
 <input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
 <input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>
</div>
