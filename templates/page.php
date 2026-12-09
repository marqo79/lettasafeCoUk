<div class="content">
 <?php
 if(!empty($wwwData->getPageHeader())){
 ?>
 <span class="titleBody"><?=$wwwData->getPageHeader();?></span> 
 <?php
 }
 if(!empty($wwwData->getPageSnippet())){
 ?> 
 <div class="pageContent">
  <?=$wwwData->getPageSnippet();?>
 </div>
 <?php
 }
 ?>
</div>

