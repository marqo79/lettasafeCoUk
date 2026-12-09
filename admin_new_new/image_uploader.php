<?php
//session_start();
//$pathinclude='/home/u384056229/domains/lettasafe.com/public_html/m.lettasafe.com/';
include($_SERVER['DOCUMENT_ROOT'] ."/static/settings.php");
include($document_root.$adminSetPath."static/admin_settings.php");
$pdfimgPath=$pathToShopimages.$fileUploadSetting["editor"]["subfolders"]["normal"]["path"];
$pathDirRoot = $document_root.$pdfimgPath;
$pathDir=$pathslash.$pdfimgPath;
$uploadForm=true;
if(!isset($_REQUEST['ffilter'])){$filter = 'image';}else{$filter = $_REQUEST['ffilter'];}
if(!isset($_REQUEST['callbacknumber'])){$callbacknumber = '0';}else{$callbacknumber = $_REQUEST['callbacknumber'];}


if(isset($_POST['fileNameToDelete']))
{
	$pathDirRootToDelete = $pathDirRoot.$_POST['fileNameToDelete'];
 @unlink($pathDirRootToDelete);
}
?>
<html>
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width,initial-scale=1.0">
 <link rel="icon" href="<?=$pathslash;?>favicon.ico" type="image/x-icon">
 <title>Image Uploader</title>
 <link rel="stylesheet" type="text/css" href="<?=$pathAdminSlash;?>css/siteadmin.css">
 <script src="<?=$pathslash;?>resources/Sortable.min.js"></script>
 <script src="<?=$pathslash;?>resources/jquery.min.js"></script>
 <script src="<?=$pathslash.$adminSetPath;?>resources/jquery-ui.js"></script>
 <script src="<?=$pathslash.$adminSetPath;?>resources/actions.js"></script>
</head>

<body  onload="window.focus()">
<?php
$list_files=[];
$list_dir=[];
$pHandle = opendir($pathDirRoot);
while (false !== ($pFile = readdir($pHandle))) {
	if(is_dir($pathDirRoot.$pFile)){$list_dir[] = $pFile;}
	else{$list_files[] =$pFile;}
}
asort($list_dir);
asort($list_files);
$list_filesw = preg_grep('~\.(jpeg|jpg|png|gif)$~', $list_files);
//printR($list_filesw);
?>
<div class="fileUplWrap">
	<div class="admin_topcontainer">
		<div class="tabImgUploaderFiltr">
   <div class="standard_txt">Filter:</div>
 		<div class="filterinput"><input id="filtrname" type="text" value="" name="filtrname" class="filterpdf"></div>
		</div>
		<div class="cp bt_uplImg"><img src="<?=$pathAdminSlash;?>images/addImg.png"><div class="bt_upltxt">Upload IMAGE</div></div>
  <?php if($uploadForm){ ?>
		<div class="tabImgUploader">
   <form id="actionForm" method="POST">
    <div class="uplImageWrapper">
     <div class="closeUPL cp"><img src="<?=$pathslash;?>images/iClose.jpg"></div>
     <?=uploadImageForm($pathToShopimages.$fileUploadSetting["editor"]["subfolders"]["normal"]["path"],'',true,'uploadRefresh','img');?>
    </div>   
    <input type="hidden" name="cmd" value="insertItem">
    <input type="hidden" id="imagesSave" name="imagesSave" value="">
    <input name="fileUploadSettingId" id="fileUploadSettingId" value="editor" type="hidden">
    <input name="fileUploadSettingId_img" id="fileUploadSettingId_img" value="editor" type="hidden">
    <input name="fileSystem" id="fileSystem" value="editor" type="hidden">
    <input name="uniqueID" id="uniqueID" value="" type="hidden">
    <input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
    <input type="hidden" name="returnURL" value="<?=$_SERVER['PHP_SELF'];?>">	
   </form>
			<div id="saveProgress"><img src="<?=$pathAdminSlash;?>images/64x64.gif"></div>				
		</div>
  <?php } ?>
	</div>
	<div class="fileUplMain">
  <div class="fileUplDet">
   <?php
   if(count($list_filesw)>0)
   {
    foreach($list_filesw as $m => $tFile)
    {
     if(is_file($pathDirRoot.$tFile) && file_exists($pathDirRoot.$tFile)){
      $file_parts = pathinfo($pathDirRoot.$tFile);
      $imgPathFull=$pathDir.$tFile;
      $size = getimagesize($pathDirRoot.$tFile);
      //echo ($size);
      if(!$size){echo 'f';}
      else{$infoFile='size: '.$size[0].' x '.$size[1].'px';}
      ?>
      <div class="fileItemFullInfo">
       <div class="fileItem">
        <img src="<?=$imgPathFull;?>" onclick="javascript:setImage('<?=$pathDir.$tFile;?>')">
       </div>
       <div class="fileinfo">
        <div><strong><?=$tFile;?></strong></div>
        <div><?=$infoFile;?></div>
       </div>
       <div class="btnsimgmanager"><div class="cp btnimg" id="setImage_<?=$m;?>" data-filename="<?=$tFile;?>" onclick="javascript:setImage('<?='/'.$pdfimgPath.$tFile;?>','<?=$pathslash.$pdfimgPath.$tFile;?>')">SELECT</div>&nbsp;&nbsp;<div class="cp sbtn" id="delImage_<?=$m;?>" data-filename="<?=$tFile;?>"><div class="delete"></div></div></div>
       <?php
       /*
       <div class="btnsimgmanager"><div class="cp btnimg" id="setImage_<?=$m;?>" data-filename="<?=$tFile;?>" onclick="javascript:setImage2('<?='/'.$pdfimgPath.$tFile;?>','<?=$pathslash.$pdfimgPath.$tFile;?>')">SELECT</div>&nbsp;&nbsp;<div class="cp btnimg" id="delImage_<?=$m;?>" data-filename="<?=$tFile;?>">DELETE</div></div>
       */
       ?>
      </div>
      <?php
     }
    }
   }				
   ?>		
  </div>
 </div>
</div>				

<form id="delImage" name="delImage" method="post" action="<?=$pathAdminSlash;?>image_uploader.php">
	<input type="hidden" id="fileNameToDelete" name="fileNameToDelete" value="">
</form> 
<script>
$(document).ready(function() {
 
 var search = document.getElementById("filtrname");
 var els = document.querySelectorAll(".fileItemFullInfo"); 

 search.addEventListener("keyup", function() {
  Array.prototype.forEach.call(els, function(el) {
   if (el.textContent.toLowerCase().trim().indexOf(search.value.toLowerCase()) > -1)
    {el.style.display = 'block';}
   else {el.style.display = 'none';}
  });
 });	
 
 


 $('.bt_uplImg').click(function(){
  $('.tabImgUploader').toggle();
 });

 $('.closeUPL').click(function(){
  $('.tabImgUploader').hide();
 });

 $('[id^=delImage_]').click(function(){
  var fname=$(this).attr('data-filename');
  $('#fileNameToDelete').val(fname);
  $('#delImage').submit();
 });
 

});/*end document.ready*/ 



 function setImage(pathToaFile,fullpathToaFile){
  /* === DODANE: tryb 'mode=pick' (picker do modala) === */
  var isPick = false;
  try {
   var qs = new URLSearchParams(window.location.search);
   if (qs.get('mode') === 'pick') isPick = true;
  } catch(e) {}
  // albo jeśli opener wystawił funkcję callback:
  if (window.opener && typeof window.opener.__receivePickedImage === 'function') {
   isPick = true;
  }

  if (isPick) {

   try {
    if (window.opener && typeof window.opener.__receivePickedImage === 'function') {
     window.opener.__receivePickedImage(pathToaFile);
    }
   } catch(e) {}
   try { window.close(); } catch(e) {}
   return; // NIE idź dalej do logiki CKEditora
  }  
  //pathToaFile=fullpathToaFile;
  fullpathToaFile=pathToaFile;
  winHandle = window.opener;
  $(winHandle.document).find('[id^=cke_][id$=_previewImage]').attr("src",pathToaFile).css("display","block");
  var txt = $(winHandle.document).find('label.cke_dialog_ui_labeled_label.cke_required').html();
  var dest=$(winHandle.document).find('.cke_dialog_image_url').find('input.cke_dialog_ui_input_text').get(0).id;
  console.log('dest:'+dest);
  $(winHandle.document).find('#'+dest).val(pathToaFile);
  window.close();
}//setImage
</script>
</body>
</html>

