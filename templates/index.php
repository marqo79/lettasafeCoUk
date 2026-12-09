<div class="contentflc">
 <?php
 if(!empty($wwwData->getPageHeader())){
 ?>
 <h1 class="titleBody tBodyOrd"><?=$wwwData->getPageHeader();?></h1> 
 <?php
 }
 if(!empty($wwwData->getPageSnippet())){
 ?> 
 <div class="pageContent pagecOrd">
  <?=$wwwData->getPageSnippet();?>
 </div>
 <?php
 }
 if(!empty($wwwData->getPageContent())){
 ?> 
 <div class="cntentH contentOrd">
  <?=$wwwData->getPageContent();?>
 </div>
 <?php
 } 
 ?>

 <?php scrollServicesSmall2(); ?>
 <br>
 <br>
 <?=gallerySection(); ?>
 <br>

 <div class="moreindex">[more...]</div>
</div>
