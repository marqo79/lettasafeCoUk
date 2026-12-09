<?php
///UPLOAD FORM
$uploadForm=false;
$uploadForm = $uploadFormOverride ? true : $uploadForm;
///END UPLOAD

$fileSystem_SECTION="sections";
$prefix="Product";

///CHECKSUM copy to all
$requestList=["sid"=>0,"parentid"=>0];
foreach($requestList as $m => $t){$$m=$_REQUEST[$m] ?? $t;}

$start = random_int(1000000, 9999999); // Losowy punkt startowy ponad 1 milion
$randKey = random_int($start, $start + 1000); 
$checkSum = encrypt_id(!empty($sid) ? (int)$sid : (int)$randKey);
///END CHECKSUM

$sid=intval($sid);

if($sid==0){$headT="Insert";}
else{$headT="Edit";}
$cmdVar='saveOrInsertItemSection';
$dataSection = new Section($sid,$parentid);
$dataRes['name']=$dataSection->getSectionName();
$dataRes['image']=$dataSection->getSectionImage();
$dataRes['box_image']=$dataSection->getSectionBoxImage();
$dataRes['visibility']=$dataSection->getSectionVisibility();
$dataRes['metaTitle']=$dataSection->getSectionMetaTitle();
$dataRes['metaDescription']=$dataSection->getSectionMetaDescription();
$dataRes['id_parent']=$dataSection->getSectionParent();
//$dataRes['topSnippet']=$dataSection->getSectionTopSnippet();
//$dataRes['bottomSnippet']=$dataSection->getSectionBottomSnippet();
$dataRes['boxSnippet']=$dataSection->getBoxSnippet();
$dataRes['shortDescription']=$dataSection->getSectionShortDescription();
$dataRes['sectionsArray']=[$dataSection->getSectionParent()];

$dataRes['topSnippetSrc_1']='EDITOR';
$dataRes['topSnippetSnippet_1']="";
$dataRes['topSnippetEditor_1']=$dataSection->getSectionTopSnippet();

$dataRes['bottomSnippetSrc_1']='EDITOR';
$dataRes['bottomSnippetSnippet_1']="";
$dataRes['bottomSnippetEditor_1']=$dataSection->getSectionBottomSnippet();

$allSections=getAllRecords("SELECT id_sec,name,position,id_parent FROM sections WHERE id_parent>=0 and visible='Y' ORDER BY id_parent,position ASC;");
$sectionsTree=buildTreeSections($allSections,0,$sid,true);

if(($sid==0) && !empty($dataRes['id_parent'])){$urlTail='?sid='.$dataRes['id_parent'];}else{$urlTail='?sid='.$sid;}
$returnURL=$pathAdminSlash.$fileSystem_SECTION.'/view.php'.$urlTail;

$tabs=[
 ["label"=>"General","checked"=>"checked","editor"=>"","pdf"=>"","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."sections/incs/general.php","selectlink"=>"N"],
 //["label"=>"Box Text Content","checked"=>"","editor"=>"BoxSnippet","pdf"=>"N","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."sections/incs/boxTxt.php","selectlink"=>"N"],
 ["label"=>"Top Text Content","checked"=>"","editor"=>"TopSnippet","pdf"=>"Y","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."sections/incs/topTxt.php","selectlink"=>"N"],
 ["label"=>"Bottom Text Content","checked"=>"","editor"=>"BottomSnippet","pdf"=>"Y","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."sections/incs/bottomText.php","selectlink"=>"N"],
];

include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/loadTabs.php');
?>
<div class="view_canvas">
<form id="mainForm">
 <?=$radioTabs;?>
 <div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?>s' Section</div></div>
 <div class="formInputDiv"><div  class="label txA_l">Name:</div><input name="name" class="formInput font15 w350" type="text" value="<?=$dataRes['name'];?>" autocomplete="off"></div>
 <div class="artTabs">
		<?=$menuTabs;?>
		<div class="artTabRest"></div>
 </div>	
 <div class="artViewsWrapper">
		<?=$contentTabs;?>
 </div>
</form> 
</div>				

<div class="mainCanvasBottom">
<form id="actionForm">
 <input type="hidden" name="randkey" value="<?=$randKey;?>"> 
 <input type="hidden" name="checkSum" value="<?=$checkSum;?>">
	<input type="hidden" name="cmd" value="<?=$cmdVar;?>">
	<input name="fileUploadSettingId[img]" id="fileUploadSettingId_img" value="<?=$fileSystem_SECTION;?>" type="hidden">
	<input name="fileUploadSettingId[boximg]" id="fileUploadSettingId_boximg" value="box" type="hidden"> 
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_SECTION;?>" type="hidden">	
	<input name="uniqueID" id="uniqueID" value="<?=(int)$sid;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>			
</div>
<?php /*=$scriptTabs;*/ ?>
<script>
saveBtnEnable();


/*----*/
function aPDF(edno){//editor1
	var modwin= window.open('<?=$pathAdminSlash;?>pdf_uploader.php?id='+edno,'Pdf_Browser','width=1080,height=800');
}	

</script>
