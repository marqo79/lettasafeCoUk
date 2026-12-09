<?php
///UPLOAD FORM
$uploadForm=true;
$uploadForm = $uploadFormOverride ? true : $uploadForm;
///END UPLOAD

$fileSystem_ITEM="pdfdocs";
$prefix="PDF File";
$fileNamePrefix=$fileUploadSetting["pdfdocs"]["fileNamePrefix"];

///CHECKSUM copy to all
$requestList=["id_item"=>0];
foreach($requestList as $m => $t){$$m=$_REQUEST[$m] ?? $t;}

$start = random_int(1000000, 9999999); // Losowy punkt startowy ponad 1 milion
$randKey = random_int($start, $start + 1000); 
$checkSum = encrypt_id(!empty($id_item) ? (int)$id_item : (int)$randKey);
///END CHECKSUM

$id_item=intval($id_item);

$returnURL=$pathAdminSlash.$fileSystem_ITEM.'/abcview.php';

if($id_item==0){$cmdVar='insertItem';$headT="Insert";}
else{$cmdVar='saveItem';$headT="Edit";}
$cmdVar="saveOrInsert";
$dataItem = new FPDF($id_item);
$dataRes['pdf_file']=$dataItem->getPDFFileName();
$dataRes['pdf_desc']=$dataItem->getPDFDesc();
?>

<div class="view_canvas">
<form id="mainForm"> 
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?></div></div>
	<div class="notabsDataCanvas">
		<div class="itemBox flexbasis50proc">
			<div class="itemBoxHeadDiv"><?=$prefix;?> Description</div>
			<div class="itemBoxInputDiv">
				<div class="formInputDiv">
					<textarea name="pdf_desc" id="pdf_desc" class="wWFA" rows="5"><?=$dataRes['pdf_desc'];?></textarea>
				</div>
			</div>
		</div>
  <?php if($uploadForm){ ?>
		<div class="itemBox flexbasis50proc">
			<div class="itemBoxHeadDiv"><?=$prefix;?></div>
			<div class="itemBoxInputDiv">
			<?=uploadImageForm($pathToShopimages.$fileUploadSetting["pdfdocs"]["subfolders"]["normal"]["path"],$dataRes['pdf_file'],false,'upload',"pdf",true);?>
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
	<input type="hidden" id="imagesSave" name="imagesSave" value="<?=$dataRes['pdf_file'];?>">
	<input name="fileUploadSettingId[pdf]" id="fileUploadSettingId_pdf" value="<?=$fileSystem_ITEM;?>" type="hidden">
 <input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="uniqueID" id="uniqueID" value="<?=(int)$id_item;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>	
</div>
