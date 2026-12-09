<?php
$fileSystem_ITEM="websites";
$prefix="WebPage";

///CHECKSUM copy to all
$requestList=["id_item"=>0];
foreach($requestList as $m => $t){$$m=$_REQUEST[$m] ?? $t;}

$start = random_int(1000000, 9999999); // Losowy punkt startowy ponad 1 milion
$randKey = random_int($start, $start + 1000); 
$checkSum = encrypt_id(!empty($id_item) ? (int)$id_item : (int)$randKey);
///END CHECKSUM

$id_item=intval($id_item);

$returnURL=$pathAdminSlash.$fileSystem_ITEM."/abcview.php";

if($id_item==0){$cmdVar='insertItem';$headT="Insert";$disableInput="";}
else{$cmdVar='saveItem';$headT="Edit";$disableInput="disabled";}

$dataItem = new wwwPage($id_item,"");
$dataRes['fileName']=$dataItem->getPageFileName();
$dataRes['metaTitle']=$dataItem->getPageMetaTitle();
$dataRes['metaDescription']=$dataItem->getPageMetaDescription();
$dataRes['content']=$dataItem->getPageContent();
$dataRes['lastModified']=$dataItem->getPageLastModified();
$dataRes['linkText']=$dataItem->getPageLinkText();
$dataRes['pageHeader']=$dataItem->getPageHeader();
$dataRes['pageSnippet']=$dataItem->getPageSnippet();
$dataRes['showFooterMenu']=$dataItem->getPageShowFooterMenu();
$dataRes['showSitemap']=$dataItem->getPageShowSitemap();
$dataRes['canDelete']=$dataItem->getPageCanDelete();
$dataRes['canModify']=$dataItem->getPageCanModify();
//var_dump($dataItem);
$tabs=[
 ["label"=>"General","checked"=>"checked","editor"=>"","pdf"=>"","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."websites/incs/general.php","selectlink"=>"N"],
 ["label"=>"Content","checked"=>"","editor"=>"content","pdf"=>"Y","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."websites/incs/content.php","selectlink"=>"N"],
];

include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/loadTabs.php');
?>
<div class="view_canvas">
<form id="mainForm">    
	<?=$radioTabs;?>
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?></div></div>
	<div class="formInputDiv">
		<label for="name" class="label txA_l">File Name:</label>
		<input id="webfile_name" name="fileName" <?=$disableInput;?> class="formInput font15 w350" type="text" value="<?=$dataRes['fileName'];?>"><span id="error"></span>
  <span class="hinttip">like e.g. <strong>info.php</strong></span>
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
<form id="actionForm">  
 <input type="hidden" name="randkey" value="<?=$randKey;?>">  
 <input type="hidden" name="checkSum" value="<?=$checkSum;?>">
	<input type="hidden" name="uniqueID" value="<?=$id_item;?>">
	<input type="hidden" name="cmd" value="<?=$cmdVar;?>">
	<input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">	
</form> 
</div>
<?=$scriptTabs;?>

