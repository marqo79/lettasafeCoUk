<?php
///UPLOAD FORM
$uploadForm=false;
$uploadForm = $uploadFormOverride ? true : $uploadForm;
///END UPLOAD

$fileSystem_ITEM="faq";
$fileSystem_SECTION="faqsections";
$prefix="FAQ";
$fileNamePrefix=$fileUploadSetting["faq"]["fileNamePrefix"];

///CHECKSUM copy to all
$requestList=["id_item"=>0,"sid"=>1];
foreach($requestList as $m => $t){$$m=$_REQUEST[$m] ?? $t;}

$start = random_int(1000000, 9999999); // Losowy punkt startowy ponad 1 milion
$randKey = random_int($start, $start + 1000); 
$checkSum = encrypt_id(!empty($id_item) ? (int)$id_item : (int)$randKey);
///END CHECKSUM

$id_item=intval($id_item);
$sid=intval($sid);

$returnURL=$pathAdminSlash.$fileSystem_SECTION.'/view.php';

if($id_item==0){$cmdVar='insertItem';$headT="Insert";}
else{$cmdVar='saveItem';$headT="Edit";$returnid=$sid;}
$cmdVar="saveOrInsert";
$dataItem = new Faq($id_item,$sid);
$dataRes['question']=$dataItem->getFAQQuestion();
$dataRes['answer']=$dataItem->getFAQAnswer();
$dataRes['visibility']=$dataItem->getFAQVisibility();
$dataRes['image']=$dataItem->getFAQImage();
$dataRes['sectionsArray']=$dataItem->getAllSections4FAQ();
$dataRes['sectionsString']=implode(";",array_column($dataRes['sectionsArray'],'id_sec'));
$dataRes['sectionsIDs']=explode(";",$dataRes['sectionsString']);
$allSections=getAllRecords($sqlQuery["faq_sections"]." WHERE id_parent>=0 and visible='Y' ORDER BY id_parent,position ASC;");
$sectionsTree=buildTreeSections($allSections,0,0,true);
$returnURL=$pathAdminSlash.$fileSystem_SECTION.'/view.php';
?>
<div class="view_canvas">
<form id="mainForm"> 
 <div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?></div></div>

 <div class="notabsDataCanvas">
  <div class="itemBox flexbasis70proc">
   <div class="itemBoxHeadDiv">Question:</div>
   <div class="itemBoxInputDiv">
    <div class="formInputDiv">
     <input name="question" class="formInput font12" type="text" value="<?=$dataRes['question'];?>">
    </div>
   </div>
  </div>		
  <div class="itemBox flexbasis28proc">
   <div class="itemBoxHeadDiv"><?=$prefix;?> Visible:</div>
   <div class="itemBoxInputDiv">
    <div class="formInputDiv txA_c">
					<label><input class="chbradio" type="radio" name="visible" value="Y" data-set="<?=$dataRes['visibility'];?>">YES</label>
					<label><input class="chbradio" type="radio" name="visible" value="N" data-set="<?=$dataRes['visibility'];?>">NO</label>
    </div>
				
   </div>
  </div>			
  <div class="itemBox flexbasis100proc">
   <div class="itemBoxHeadDiv">Answer</div>
   <div class="itemBoxInputDiv">
    <input type="text" id="pdfinsert" name="pdfinsert" value="">
    <div class="formInputDiv">
     <textarea id="answer" name="answer" style="width:800px;" rows="50" style="width:75%;height:200px;" mce_editable="true"><?=$dataRes['answer'];?></textarea>
    </div>
   </div>
  </div>
  <div class="itemBox flexbasis50proc">
   <div class="itemBoxHeadDiv"><?=$prefix;?> Posted to</div>
   <div class="itemBoxInputDiv">
    <div class="selectedSectionsArticlesWrap wWFA" id="selectedSectionsArticles">
     <div class="selectedItemSectionList">
      <?=toULItemSections($sectionsTree,$dataRes['sectionsIDs'],"","checkbox");?>
      <input type="hidden" id="selectedSectionsItemsIds" name="selectedSectionsItemsIds" value="<?=$dataRes['sectionsString'];?>">
     </div>
    </div>
   </div>
  </div>
  <?php if($uploadForm){ ?>
  <div class="itemBox flexbasis50proc">
   <div class="itemBoxHeadDiv"><?=$prefix;?> Image</div>
   <div class="itemBoxInputDiv">
   <?=uploadImageForm($pathToShopimages.$fileUploadSetting["faq"]["subfolders"]["normal"]["path"],$dataRes['image'],true,"upload","img");?>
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
	<input name="fileUploadSettingId[img]" id="fileUploadSettingId_img" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="sid" id="sid" value="<?=$sid;?>" type="hidden">
	<input name="uniqueID" id="uniqueID" value="<?=(int)$id_item;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>	
</div>
<script>
var imagepather = '<?=$pathAdminSlash;?>image_uploader.php';		
var editor1=CKEDITOR.replace( 'answer',{
	height: "100px",
	filebrowserImageBrowseUrl : imagepather,
	filebrowserWindowWidth : '1080',
	filebrowserWindowHeight : '800',
	filebrowserBrowseUrl:''
} );
editor1.addCommand("addPDF", {exec: function() {aPDF(editor1,'<?=$pathAdminSlash;?>');}});
editor1.ui.addButton('SuperButton', {label: "Add PDF",command: 'addPDF',toolbar: 'insert',icon: '<?=$pathAdminSlash;?>images/pdf.png'});		
editor1.removeButtons = 'Image'; 
		
function aPDF(edno){	 //editor1
	var modwin= window.open('<?=$pathAdminSlash;?>pdf_uploader.php','Pdf_Browser','width=1080,height=800');
}
$('#pdfinsert').focus(
	function(){
		var valtoCh=$('#pdfinsert').val();
		editor1.insertHtml(valtoCh);
		$('#pdfinsert').val('');
});
</script>
