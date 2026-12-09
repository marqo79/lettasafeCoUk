<?php
include($_SERVER['DOCUMENT_ROOT'] ."/static/settings.php");
include($document_root.$adminSetPath."static/admin_settings.php");
include($document_root."static/sql/sql_pdfs.php");
$pdfPath=$pathToShopimages.$fileUploadSetting["pdfdocs"]["subfolders"]["normal"]["path"];
$pathDirRoot = $document_root.$pdfPath;
$pathDir=$pathslash.$pdfPath;
$uploadForm=true;
$editorID=$_REQUEST["id"];
//if(!isset($_REQUEST['ffilter'])){$filter = 'image';}else{$filter = $_REQUEST['ffilter'];}
if(!isset($_REQUEST['callbacknumber'])){$callbacknumber = '0';}else{$callbacknumber = $_REQUEST['callbacknumber'];}
if(isset($_POST['fileIDToDelete']) && isset($_POST['fileNameToDelete']))
{
	$pathDirRootToDelete = $pathDirRoot.$_POST['fileNameToDelete'];
	$theQuery="delete from pdfs where id_item='".$_POST['fileIDToDelete']."'";
	mysqli_query($pDB,$theQuery);
 //echo $pathDirRootToDelete;
 @unlink($pathDirRootToDelete);
}
$allPDFS=getAllPDFs();

?>
<html>
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width,initial-scale=1.0">
 <link rel="icon" href="<?=$pathslash;?>favicon.ico" type="image/x-icon">
 <title>Pdfs Uploader</title>
 <link rel="stylesheet" type="text/css" href="<?=$pathAdminSlash;?>css/siteadmin.css">
 <link rel="preload" href="<?=$pathslash;?>css/fredericka-the-great-v10-latin-regular" as="font" type="font/woff2" crossorigin>
 <link rel="preload" href="<?=$pathslash;?>css/Montserrat-Regular.woff2" as="font" type="font/woff2" crossorigin>
 <script src="<?=$pathslash;?>resources/Sortable.min.js"></script>
 <script src="<?=$pathslash;?>resources/jquery.min.js"></script>
 <script src="<?=$pathslash.$adminSetPath;?>resources/jquery-ui.js"></script>
 <script src="<?=$pathslash.$adminSetPath;?>resources/js.js"></script>
 <script src="<?=$pathslash.$adminSetPath;?>resources/actions.js"></script>
</head>
<body  onload="window.focus()">
<div class="fileUplWrap">
	<div class="admin_topcontainer">
		<div class="tabImgUploaderFiltrpdf">
   <div class="standard_txt">Filter:</div>
 		<div class="filterinput"><input id="filtrname" type="text" value="" name="filtrname" class="filterpdf"></div>
		</div>				
		<div class="cp bt_uplPdf"><img src="<?=$pathAdminSlash;?>images/wpdfico.png"><div class="bt_upltxt">Upload PDF</div></div>
  <div class="tabImgUploader">
   <form id="actionForm" method="POST">
    <div class="pdfdesctxt">
     <div class="prompttxt">Type PDF description</div>
     <textarea name="pdf_desc" class="pdf_desc_uploader" rows="5"></textarea>
    </div> 
    <?php if($uploadForm){ ?>
    <div class="uplImageWrapper">
     <div class="closeUPL cp"><img src="<?=$pathslash;?>images/iClose.jpg"></div>
     <?=uploadImageForm($pathToShopimages.$fileUploadSetting["pdfdocs"]["subfolders"]["normal"]["path"],'',true,'upload','img',true);?>
    </div>
    <?php } ?>
    <input type="hidden" name="cmd" value="insertItem">
    <input type="hidden" id="imagesSave" name="imagesSave" value="">
    <input name="fileUploadSettingId" id="fileUploadSettingId" value="pdfdocs" type="hidden">
    <input name="fileUploadSettingId_img" id="fileUploadSettingId_img" value="pdfdocs" type="hidden">
    <input name="fileSystem" id="fileSystem" value="pdfdocs" type="hidden">
    <input name="uniqueID" id="uniqueID" value="0" type="hidden">
    <input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
    <input type="hidden" name="returnURL" value="">	
    <input id="saveData" type="button" value="Save" class="btn btnGreen dn">
   </form>	   
   <div id="progress"><img src="<?=$pathAdminSlash;?>images/64x64.gif"></div>				
  </div>   
	</div>

	<div class="fileUplMain">
  <div class="fileUplDet">
  <?php
  //printR($allPDFS);
  if(count($allPDFS)>0)
  {
   foreach($allPDFS as $m => $tFile)
   {
    $file_parts = pathinfo($pathDirRoot.$tFile['pdf_file']);
    $fsize=filesize($pathDirRoot.$tFile['pdf_file']);
    $infoFile='File Size: '.formatSizeUnits($fsize);
    ?>
    <div class="fileItemFullInfo">
     <div class="fileItempdf">
      <img src="<?=$pathAdminSlash;?>images/wpdfico.png" id="setPDFImg_<?=$tFile['id_item'];?>" data-filename="<?=$tFile['pdf_file'];?>" data-pdfdesc="<?=$tFile['pdf_desc'];?>">
     </div>
     <div class="fileinfopdf">
      <div><strong><?=$tFile['pdf_file'];?></strong></div>
      <div><?=$tFile['pdf_desc'];?></div>
      <div><?=$infoFile;?></div>
     </div>
     <div class="btnsimgmanager"><div class="cp btnimg" id="setPDF_<?=$tFile['id_item'];?>" data-filename="<?=$tFile['pdf_file'];?>" data-pdfdesc="<?=$tFile['pdf_desc'];?>">SELECT</div>&nbsp;&nbsp;<div class="cp btnimg" id="delpdf_<?=$tFile['id_item'];?>" data-filename="<?=$tFile['pdf_file'];?>">DELETE</div></div>
    </div>
    <?php
   }
  }				
  ?>
  </div>
	</div>
</div>				
<form id="delImage" name="delImage" method="post" action="<?=$pathAdminSlash;?>pdf_uploader.php">
	<input type="hidden" id="fileIDToDelete" name="fileIDToDelete" value="">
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

 $('#pdffile').change(function(){
  $('#pdffileN').val($(this).get(0).files.item(0).name);
  $('.fileChosen').css("display","flex");
  $('.fileFCustom').css("display","none");
 });

 $('[id^=delpdf_]').click(function(){
  var idel=$(this).get(0).id;
  var restparts = idel.split('delpdf_').filter(Boolean);
  var fname=$(this).attr('data-filename');
  $('#fileIDToDelete').val(restparts[0]);
  $('#fileNameToDelete').val(fname);
  $('#delImage').submit();
 });
 
 $('[id^=setPDF_],[id^=setPDFImg_]').click(function(){
  var fname=$(this).attr('data-filename');
  var fdesc=$(this).attr('data-pdfdesc');

  var params = new URLSearchParams(window.location.search);
  var edid = params.get('id');

  var dta='<table border="0" cellspacing="0" cellpadding="0" class="pdfset">';
  dta+='<tr><td><a href="<?=$pathDir;?>'+fname+'" target="_blank"><img class="pdficon" src="<?=$pathslash;?>images/pdfico.png" border="0" width="50" height="50" alt="Download PDF"/></a></td>\n\<td><a href="<?=$pathDir;?>'+fname+'" target="_blank">'+fdesc+'</a></td></tr>';
  dta+='</table><br>';

  if(window.opener && window.opener.CKEDITOR && edid && window.opener.CKEDITOR.instances && window.opener.CKEDITOR.instances[edid]) {
   window.opener.CKEDITOR.instances[edid].insertHtml(dta);
   window.opener.CKEDITOR.instances[edid].focus();
   window.close();
   return;
  }

  if(window.opener && edid) {
   var el = window.opener.document.getElementById(edid);
   if(el) { el.value = (el.value||'') + dta; el.focus(); window.close(); }
  }
 });
  
 
 
 $('.bt_uplPdf').click(function(){
  $('.tabImgUploader').toggle();
 });
 
 $('.closeUPL').click(function(){
  $('.tabImgUploader').hide();
 });
 
});/*end document.ready*/ 

</script>
</body>
</html>

