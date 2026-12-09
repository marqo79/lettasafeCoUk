<?php
 $bcTxt="";
 if(count($breadCrumb)>0)
 {
  foreach($breadCrumb as $m => $t) 
  {
   if($t["linkA"]=='Y'){$bcTxt.='<li><a href="'.$t["link"].'" title="'.$t["alt"].'">'.$t["name"].'</a></li>';}
   else{$bcTxt.='<li>'.$t["name"].'</li>';}
  }
 }
 ?>
<div class="sectionwrap">
 <ol class="breadcrumb crumb fnt13 olBreadC"><?=$bcTxt;?></ol>
 <div class="description"><?=stripslashes($section->getSectionTopSnippet());?></div>
 <?php
 $secProducts=$section->getSectionProducts('VISIBLE', false);
 if(count($secProducts)>0){
  foreach($secProducts as $m=>$t)
  {
   sectionBoxProduct($t);
  }
 }
 else
 {
 ?>
  <div><p>No Products Found in this category!</p></div>
 <?php
 }
 ?>
  <div class="description"><?=stripslashes($section->getSectionBottomSnippet());?></div>
</div>
<br>

<br>
<?=gallerySection(); ?>
<br>
