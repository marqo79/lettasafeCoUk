<?php
///UPLOAD FORM
$uploadForm=false;
$uploadForm = $uploadFormOverride ? true : $uploadForm;
///END UPLOAD

$fileSystem_SECTION="faqsections";
$prefix="FAQ";

///CHECKSUM copy to all
$requestList=["sid"=>0,"parentid"=>0];
foreach($requestList as $m => $t){$$m=$_REQUEST[$m] ?? $t;}

$start = random_int(1000000, 9999999); // Losowy punkt startowy ponad 1 milion
$randKey = random_int($start, $start + 1000); 
$checkSum = encrypt_id(!empty($sid) ? (int)$sid : (int)$randKey);
///END CHECKSUM

$sid=intval($sid);

$dataSection = new FAQSection($sid);
$dataRes['name']=$dataSection->getFAQSectionTitle();
$dataRes['description']=$dataSection->getFAQSectionDescription();
$dataRes['visibility']=$dataSection->getFAQSectionVisibility();
$dataRes['id_parent']=$dataSection->getFAQSectionParent();
$dataRes['position']=$dataSection->getFAQSectionPosition();
$dataRes['image']=$dataSection->getFAQSectionImage();

if($sid==0)
{
 $cmdVar='insertItemSection';$headT="Insert";
 $dataRes['sectionsArray']=[$parentid];
 $urlTail='?sid='.$dataRes['id_parent'];
 //if(!empty($dataRes['id_parent'])){$urlTail='?sid='.$dataRes['id_parent'];}else{$urlTail='?sid='.$sid;} 
}
else
{
 $cmdVar='saveItemSection';$headT="Edit";
 $dataRes['sectionsArray']=[$dataSection->getFAQSectionParent()];
 $urlTail='?sid='.$sid;
 //if(!empty($dataRes['id_parent'])){$urlTail='?sid='.$dataRes['id_parent'];}else{$urlTail='?sid='.$sid;} 
}
$cmdVar='saveOrInsertItemSection';
$allSections=getAllRecords("SELECT id_sec,name,position,id_parent FROM faq_sections WHERE id_parent>=0 and visible='Y' ORDER BY id_parent,position ASC;");
$sectionsTree=buildTreeSections($allSections,0,$sid,true);

$returnURL=$pathAdminSlash.$fileSystem_SECTION.'/view.php'.$urlTail;

?>

<div class="view_canvas">
<form id="mainForm"> 
 <div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?> Section</div></div>
 <div class="notabsDataCanvas">
  <div class="itemBox flexbasis50proc">
   <div class="itemBoxHeadDiv"><?=$prefix;?> Section Basic Info</div>
   <div class="itemBoxInputDiv">
    <div class="formInputDiv flexbasis47proc">
     <label for="name" class="label txA_r">Title</label>
     <input id="faqName" name="name" class="formInput font12" type="text" value="<?=$dataRes['name'];?>">
    </div>

				<div class="formInputDiv flexbasis100proc txA_c diflex pc_c">
					<div class="label txA_r ac_c"><?=$prefix;?> Visible:</div>
					<label><input class="chbradio" type="radio" name="visible" value="Y" data-set="<?=$dataRes['visibility'];?>">YES</label>
					<label><input class="chbradio" type="radio" name="visible" value="N" data-set="<?=$dataRes['visibility'];?>">NO</label>
				</div>					
   </div>
  </div>														
  <div class="itemBox flexbasis50proc">
   <div class="itemBoxHeadDiv"><?=$prefix;?> Section's Description</div>
   <div class="itemBoxInputDiv">
    <div class="formInputDiv">
     <textarea class="w95pcent" name="description" cols="61" rows="6"><?=$dataRes['description'];?></textarea>
    </div>
   </div>
  </div>
  <div class="itemBox flexbasis50proc">
   <div class="itemBoxHeadDiv"><?=$prefix;?> Section's Parent</div>
   <div class="itemBoxInputDiv">
    <div class="selectedSectionsArticlesWrap wWFA" id="selectedSectionsArticles">
     <div class="selectedItemSectionList">
      <?=toULItemSections($sectionsTree,$dataRes['sectionsArray'],"","radio");?>
     </div>
     <input type="hidden" id="parentid" name="parentid" value="<?=$dataRes['id_parent'];?>">
    </div>
   </div>
  </div>
  <?php if($uploadForm){ ?>
  <div class="itemBox flexbasis50proc">
   <div class="itemBoxHeadDiv"><?=$prefix;?> Section Image</div>
   <div class="itemBoxInputDiv">
   <?=uploadImageForm($pathToShopimages.$fileUploadSetting["faqsections"]["subfolders"]["normal"]["path"],$dataRes['image'],true,"upload","img");?>
   </div>
  </div>
  <?php } ?>
 </div>
</form>	 
</div>
<div class="mainCanvasBottom">
<form id="actionForm">
 <input type="hidden" name="randkey" value="<?=$randKey;?>">  
 <input type="hidden" name="checkSum" value="<?=$checkSum;?>">
	<input type="hidden" name="cmd" value="<?=$cmdVar;?>">
 <input name="fileUploadSettingId[img]" id="fileUploadSettingId_img" value="<?=$fileSystem_SECTION;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_SECTION;?>" type="hidden">
	<input name="urlTail" id="urlTail" value="<?=$urlTail;?>" type="hidden">
	<input name="uniqueID" id="uniqueID" value="<?=(int)$sid;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>			
</div>
