<?php
$radioTabs="";
$menuTabs="";
$contentTabs="";
$contentFields="";
//$scriptTabs="<script>var imagepather = '".$pathAdminSlash."image_uploader.php';	";
foreach($tabs as $mTab=>$tTab)
{
	$tb_active="";
	$enableTab="";
	if(!empty($tTab["checked"])){$tb_active=' tb_active';$enableTab=" db";}
	
 $radioTabs.='<input type="radio" id="tab'.$mTab.'" name="tabgroup" class="radiotab" '.$tTab["checked"].'>';
 $menuTabs.='<label class="artTabLinks'.$tb_active.'" for="tab'.$mTab.'">'.$tTab["label"].'</label>';
 

 $contentTabs.='<div id="ctab'.$mTab.'" class="cont art_contentEditor'.$enableTab.'">';
 if($tTab["pdf"]=='Y'){$contentTabs.='<input type="text" id="pdfinsert'.$mTab.'" name="pdfinsert'.$mTab.'" class="pdfinter">';}
 //$contentTabs.=include($tTab["include"]);
 //$contentTabs.=requireToVar($tTab["include"]);
 ob_start();
 include($tTab["include"]);
 $contentTabs.=ob_get_clean();
 $contentTabs.='</div>';
 /*
 if(!empty($tTab["editor"]))
 {
  $scriptTabs.="var editor".$mTab."=CKEDITOR.replace( '".$tTab["editor"]."',{filebrowserImageBrowseUrl : imagepather,filebrowserWindowWidth : '1080',filebrowserWindowHeight : '800',	filebrowserBrowseUrl:''});";
  if($tTab["pdf"]=='Y'){
   $scriptTabs.="editor".$mTab.".addCommand('addPDF', {exec: function() {aPDF(".$mTab.");}});";
   $scriptTabs.="editor".$mTab.".ui.addButton('SuperButton', {label: 'Add PDF',command: 'addPDF',toolbar: 'insert',icon: '".$pathAdminSlash."images/pdf.png'});";
  }
  $scriptTabs.="CKEDITOR.instances.".$tTab["editor"].".on('change', function() {datachange=true;saveBtnEnable();});";
 }
 */
}
//$scriptTabs.="</script>";