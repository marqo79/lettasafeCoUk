<?php
$fileSystem_ITEM="snippets";
$prefix="Snippet";
$oneItems=["id_item"=>"","title"=>"","content"=>"","note"=>"","assigned"=>""];

//$fileNamePrefix=$fileUploadSetting["snippets"]["fileNamePrefix"];
$requestList=["id_item"];

$sql="SELECT id_item,title,content,note,null as assigned FROM snippets where id_item=$id_item";
$oneItems=get1Record($sql);

$checkSum=decodeInt(intval(@$_REQUEST['id_item']));

$cmdVar='insertItem';
if($id_item==0){$cmdVar='insertItem';$headT="Insert";}
else{$cmdVar='saveItem';$headT="Edit";}


$dataRes['title']=@$oneItems["title"];
$dataRes['content']=@$oneItems["content"];
$refferalURL=$returnURL=$pathAdminSlash.$fileSystem_ITEM.'/abcview.php';
?>


<div class="view_canvas">
<form id="mainForm"> 
 <div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?></div></div>

 <div class="formInputDiv"><label for="title" class="label dib txA_l"><?=$prefix;?>'s Title:</label><input name="title" class="formInput font15 w350" type="text" value="<?=$dataRes['title'];?>"></div>
 <div class="artViewsWrapper">
   <input type="text" id="pdfinsert" name="pdfinsert" value="">
   <textarea id="content" name="content" style="width:800px;" rows="50" style="width:75%;height:200px;" mce_editable="true"><?=$dataRes['content'];?></textarea>  

 </div>
</form> 
</div>
	
<div class="mainCanvasBottom">
<form id="actionForm" method="POST">
 <input type="hidden" name="checkSum" value="<?=$checkSum;?>">
	<input type="hidden" name="cmd" value="<?=$cmdVar;?>">
	<input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="uniqueID" id="uniqueID" value="<?=$id_item;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="button" value="Back" class="btn" data-onclick="<?=$refferalURL;?>">
	<input type="hidden" name="refferalURL" value="<?=$refferalURL;?>">	
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>	
</div>

<script>
var imagepather = '<?=$pathAdminSlash;?>image_uploader.php';		
var editor1=CKEDITOR.replace( 'content',{
	filebrowserImageBrowseUrl : imagepather,
	filebrowserWindowWidth : '1080',
	filebrowserWindowHeight : '800',
	filebrowserBrowseUrl:''
});

editor1.addCommand("addPDF", {exec: function() {aPDF(editor1,'<?=$pathAdminSlash;?>');}});
editor1.ui.addButton('SuperButton', {label: "Add PDF",command: 'addPDF',toolbar: 'insert',icon: '<?=$pathAdminSlash;?>images/pdf.png'});

function aPDF(edno){//editor1
	var modwin= window.open('<?=$pathAdminSlash;?>pdf_uploader.php','Pdf_Browser','width=1080,height=800');
}	
$('#pdfinsert').focus(
	function(){
		var valtoCh=$('#pdfinsert').val();
		editor1.insertHtml(valtoCh);
		$('#pdfinsert').val('');
	}
);
</script>
