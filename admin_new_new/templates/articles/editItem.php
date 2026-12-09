<?php
///UPLOAD FORM
$uploadForm=false;
$uploadForm = $uploadFormOverride ? true : $uploadForm;
///END UPLOAD

$fileSystem_ITEM="articles";
$fileSystem_SECTION="articlessections";
$prefix="Article";
$fileNamePrefix=$fileUploadSetting["articles"]["fileNamePrefix"];

///CHECKSUM copy to all
$requestList=["id_item"=>0,"sid"=>1];
foreach($requestList as $m => $t){$$m=$_REQUEST[$m] ?? $t;}

$start = random_int(1000000, 9999999); // Losowy punkt startowy ponad 1 milion
$randKey = random_int($start, $start + 1000); 
$checkSum = encrypt_id(!empty($id_item) ? (int)$id_item : (int)$randKey);
///END CHECKSUM

$id_item=intval($id_item);

if($id_item==0)
{
 $cmdVar='insertItem';
 $headT="Insert";
}
else
{
 $cmdVar='saveItem';
 $headT="Edit";
}
$cmdVar='saveOrInsert';
$dataItem = new Article($id_item,$sid);
$dataRes['name']=$dataItem->getArticleTitle();
$dataRes['date']=$dataItem->getArticleDate();
$dataRes['prefixlink']=$dataItem->getArticlePrefixLink();
$dataRes['visibility']=$dataItem->getArticleVisibility();
$dataRes['metaTitle']=$dataItem->getArticleMetaTitle();
$dataRes['metaDescription']=$dataItem->getArticleMetaDescription();
$dataRes['image']=$dataItem->getArticleImage();
$dataRes['content']=$dataItem->getArticleContent();
$dataRes['sectionsArray']=$dataItem->getAllSections4Article();
$dataRes['sectionsString']=implode(";",array_column($dataRes['sectionsArray'],'id_sec'));
$dataRes['sectionsIDs']=explode(";",$dataRes['sectionsString']);
$dataRes['contentSrc_1']='EDITOR';
$dataRes['contentSnippet_1']="";
$dataRes['contentEditor_1']="";
$allSections=getAllRecords($sqlQuery["articles_sections"]." WHERE id_parent>=0 and visible='Y' ORDER BY id_parent,position ASC;");
$sectionsTree=buildTreeSections($allSections,0,0,true);

$refferalURL=@$_SERVER['HTTP_REFERER'];
if(str_contains($refferalURL, 'abcview')){$returnURL=$refferalURL;}
else{$returnURL=$pathAdminSlash.$fileSystem_SECTION.'/view.php';}

$tabs=[
 ["label"=>"General","checked"=>"checked","editor"=>"","pdf"=>"","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."articles/incs/general.php","selectlink"=>"N"],
 ["label"=>"Content","checked"=>"","editor"=>"content[1]","pdf"=>"Y","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."articles/incs/content.php","selectlink"=>"N"],
 //["label"=>"AI","checked"=>"","editor"=>"aicontent","pdf"=>"Y","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."articles/incs/aicontent.php","selectlink"=>"N"],
];

include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/loadTabs.php');
?>


<div class="view_canvas">
<form id="mainForm"> 
	<?=$radioTabs;?>
 <div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?></div></div>
 <div class="formInputDiv">
		<div class="label dib txA_l"><?=$prefix;?>'s Title:</div>
		<input name="name_1" autocomplete="off" class="formInput font15 w350" type="text" value="<?=$dataRes['name'];?>">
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
 <input name="fileUploadSettingId[img]" id="fileUploadSettingId_img" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="uniqueID" id="uniqueID" value="<?=$id_item;?>" type="hidden">
	<input name="sid" id="sid" value="<?=$sid;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="button" value="Back" class="btn" data-onclick="<?=$refferalURL;?>">
	<input type="hidden" name="refferalURL" value="<?=$refferalURL;?>">	
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>	
</div>
<?php /*=$scriptTabs;*/?>