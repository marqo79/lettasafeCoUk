<?php
//session_start();
//$pathinclude='/home/u384056229/domains/lettasafe.com/public_html/m.lettasafe.com/';
include($_SERVER['DOCUMENT_ROOT'] ."/static/settings.php");
include($document_root.$adminSetPath."static/admin_settings.php");

include($document_root."routines/functionsSitemap.php");

$productsTree = listProductTree(2);
$articlesTree = listArticleTree(1);
$pages = listStaticPages();
?>
<html>
<head>
 <meta charset="utf-8">
 <meta name="viewport" content="width=device-width,initial-scale=1.0">
 <link rel="icon" href="<?=$pathslash;?>favicon.ico" type="image/x-icon">
 <title>Link Finder</title>
 <link rel="stylesheet" type="text/css" href="<?=$pathAdminSlash;?>css/siteadmin.css">
 <script src="<?=$pathslash;?>resources/Sortable.min.js"></script>
 <script src="<?=$pathslash;?>resources/jquery.min.js"></script>
 <script src="<?=$pathslash.$adminSetPath;?>resources/jquery-ui.js"></script>
 <script src="<?=$pathslash.$adminSetPath;?>resources/actions.js"></script>
</head>

<body  onload="window.focus()">
 <div class="view_canvas">
  <input type="radio" id="tab0" name="tabgroup" class="radiotab" checked="checked">
  <input type="radio" id="tab1" name="tabgroup" class="radiotab" checked="">
  <input type="radio" id="tab2" name="tabgroup" class="radiotab" checked="">
  <div class="artTabs">
   <label class="artTabLinks tb_active" for="tab0">Products' Links</label>
   <label class="artTabLinks" for="tab1">Articles' Links</label>
   <label class="artTabLinks" for="tab2">WWW Pages' Links</label>
   <div class="artTabRest"></div>
  </div> 
  <div class="artViewsWrapper">
   <div id="ctab0" class="cont art_contentEditor db"> 
    <div class="contenerLinks">
     <div class="generalDataCanvas listAI">
      <?=renderProductsTreeAIGenerator($productsTree);?>
     </div>
    </div>
   </div>  
   <div id="ctab1" class="cont art_contentEditor">  
    <div class="contenerLinks">
     <div class="generalDataCanvas listAI">
      <?=renderArtTreeAIGenerator($articlesTree);?>
     </div>
    </div>
   </div>  
   <div id="ctab2" class="cont art_contentEditor">  
    <div class="generalDataCanvas">
     <div class="itemBox flexbasis24proc">
      ctab2
     </div>
    </div>
   </div>  
  </div>
 </div>  
<div class="fileUplWrap">

	<div class="fileUplMain">
  <div class="fileUplDet">
   <?php
   printR($articlesTree);
 			printR($productsTree);
   ?>		
  </div>
 </div>
</div>				

<script>
$(document).ready(function() {

 $('.closeUPL').click(function(){
  $('.tabImgUploader').hide();
 });

 function setLink4(el){
   var link = el.getAttribute('data-link');
   if(window.opener && typeof window.opener.__receivePickedLink==='function'){
     window.opener.__receivePickedLink(link);
   }
   try{ window.close(); }catch(e){}
 }

 function setLink2()
 {
  $(document).on('click','.bt_adminAILinkselect',function(){
    var link=$(this).data('link')||$(this).attr('data-link');
    if(window.opener && typeof window.opener.__receivePickedLink==='function'){
      window.opener.__receivePickedLink(link);
    }
    try{ window.close(); }catch(e){}
  });
 }

 function setLink3(el){
   var link = (typeof el === 'string') ? el
            : (el && el.dataset && el.dataset.link) ? el.dataset.link
            : (window.jQuery ? jQuery(el).data('link') : '');

   if(!link){ try{ alert('Brak linku do wstawienia.'); }catch(_){ } return false; }

   if(window.opener && typeof window.opener.__receivePickedLink === 'function'){
     try{ window.opener.__receivePickedLink(link); }catch(_){}
   }
   try{ window.close(); }catch(_){}
   return false;
 } 



$(document).on('click','.bt_adminAILinkselect',function(){
  var link=$(this).data('link')||$(this).attr('data-link')||'';
  try{
    if(window.opener && typeof window.opener.__receivePickedLink==='function'){
      window.opener.__receivePickedLink(link); // kanał 1
    }else if(window.opener){
      window.opener.postMessage({type:'LINK_PICKED',url:link},'*'); // kanał 2 (fallback)
    }
  }catch(_){}
  try{ window.close(); }catch(_){}
});


});/*end document.ready*/ 


</script>

</body>
</html>

