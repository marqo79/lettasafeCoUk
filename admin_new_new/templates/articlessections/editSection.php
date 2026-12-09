<?php
///UPLOAD FORM
$uploadForm=true;
$uploadForm = $uploadFormOverride ? true : $uploadForm;
///END UPLOAD

$fileSystem_SECTION="articlessections";
$prefix="Article";
//$fileNamePrefix=$fileUploadSetting["articlessections"]["fileNamePrefix"];

///CHECKSUM copy to all
$requestList=["sid"=>0,"parentid"=>0];
foreach($requestList as $m => $t){$$m=$_REQUEST[$m] ?? $t;}

$start = random_int(1000000, 9999999); // Losowy punkt startowy ponad 1 milion
$randKey = random_int($start, $start + 1000); 
$checkSum = encrypt_id(!empty($sid) ? (int)$sid : (int)$randKey);
///END CHECKSUM

$sid=intval($sid);

$dataSection = new ArticleSection($sid);
$dataRes['name']=$dataSection->getArticleSectionTitle();
$dataRes['image']=$dataSection->getArticleSectionImage();
$dataRes['prefixlink']=$dataSection->getArticleSectionPrefixLink();
$dataRes['visibility']=$dataSection->getArticleSectionVisibility();
$dataRes['metaTitle']=$dataSection->getArticleSectionMetaTitle();
$dataRes['metaDescription']=$dataSection->getArticleSectionMetaDescription();
$dataRes['content']=$dataSection->getArticleSectionContent();
$dataRes['id_parent']=$dataSection->getArticleSectionParent();
$dataRes['position']=$dataSection->getArticleSectionPosition();
$dataRes['contentSrc_1']='EDITOR';
$dataRes['contentSnippet_1']="";
$dataRes['contentEditor_1']="";
if($sid==0)
{
 $headT="Insert";
 $dataRes['sectionsArray']=[$parentid];
 $urlTail='?sid='.$dataRes['id_parent'];
 //if(!empty($dataRes['id_parent'])){$urlTail='?sid='.$dataRes['id_parent'];}else{$urlTail='?sid='.$sid;}
}
else
{
 $headT="Edit";
 $dataRes['sectionsArray']=[$dataSection->getArticleSectionParent()];
 $urlTail='?sid='.$sid;
 //if(!empty($dataRes['id_parent'])){$urlTail='?sid='.$dataRes['id_parent'];}else{$urlTail='?sid='.$sid;}
}
$cmdVar='saveOrInsertItemSection';
$allSections=getAllRecords($sqlQuery["articles_sections"]." WHERE id_parent>=0 and visible='Y' ORDER BY id_parent,position ASC;");
$sectionsTree=buildTreeSections($allSections,0,$sid,true);


$returnURL=$pathAdminSlash.$fileSystem_SECTION.'/view.php'.$urlTail;

$tabs=[
 ["label"=>"General","checked"=>"checked","editor"=>"","pdf"=>"","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."articlessections/incs/general.php","selectlink"=>"N"],
 ["label"=>"Content","checked"=>"","editor"=>"content[1]","pdf"=>"Y","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."articlessections/incs/content.php","selectlink"=>"N"],
];

include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/loadTabs.php');
?>


<div class="view_canvas">
<form id="mainForm">
	<?=$radioTabs;?>
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?>'s Section</div></div>
	<div class="formInputDiv">
		<div for="name" class="label txA_l">Section's Title:</div>
		<input name="name" autocomplete="off" class="formInput font15 w350" type="text" value="<?=$dataRes['name'];?>">
	</div>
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
<form id="actionForm" method="POST">
 <input type="hidden" name="randkey" value="<?=$randKey;?>"> 
 <input type="hidden" name="checkSum" value="<?=$checkSum;?>">
	<input type="hidden" name="cmd" value="<?=$cmdVar;?>">
 <input name="fileUploadSettingId[img]" id="fileUploadSettingId_img" value="<?=$fileSystem_SECTION;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_SECTION;?>" type="hidden">	
	<input name="uniqueID" id="uniqueID" value="<?=(int)$sid;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>			
</div>
<?=$scriptTabs;?>