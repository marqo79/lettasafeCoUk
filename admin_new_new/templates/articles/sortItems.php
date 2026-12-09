<?php
$fileSystem_ITEM="articles";
$fileSystem_SECTION="articlessections";
$prefix="Article";

///CHECKSUM copy to all
$requestList=["sid"=>1];
foreach($requestList as $m => $t){$$m=$_REQUEST[$m] ?? $t;}

$start = random_int(1000000, 9999999); // Losowy punkt startowy ponad 1 milion
$randKey = random_int($start, $start + 1000); 
$checkSum = encrypt_id(!empty($sid) ? (int)$sid : (int)$randKey);
///END CHECKSUM

$sid=intval($sid);

$dataSection = new ArticleSection($sid);

if(!empty($sid)){$urlTail='?sid='.$sid;}
$returnURL=$pathAdminSlash.$fileSystem_SECTION.'/view.php'.$urlTail;
?>
<div class="view_canvas">
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$prefix;?>s Sort/Reorder</div></div>
	<div class="mainStructureView">
		<?php
		showArticles4Sorting($dataSection->getArticles(),$pathToShopimages.$fileUploadSetting["articles"]["subfolders"]["thumbnails"]["path"]);			
		?>
	</div>
</div>						
<div class="mainCanvasBottom">
<form id="actionForm" method="POST">
 <input type="hidden" name="randkey" value="<?=$randKey;?>"> 
 <input type="hidden" name="checkSum" value="<?=$checkSum;?>">
	<input type="hidden" id="saveSortArticles" name="sOrder" value="">
	<input type="hidden" name="cmd" value="saveSortedItems">
	<input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">		
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">	
	<input name="uniqueID" id="uniqueID" value="<?=(int)$sid;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>			
</div>