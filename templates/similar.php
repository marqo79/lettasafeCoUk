<div class="bar_01art">
 <div class="ballwrap">
  <div class="ballimg"><img src="<?=$pathslash.$imagesPath;?>blt1.png"></div>
  <div class="balltext">&nbsp;Select your design by either <span class="c_orange">SHAPE</span> or <span class="c_orange">FUNCTIONALITY</span></div>
 </div>
</div>
<div class="scrollServices">
 <div class="scrollAcor">
  <?=scrollServicesSmall();?>
 </div>
 <div class="scrollOptions">
  <div class="bar_03art">  
   <div class="ballwrap">
    <div class="ballimg"><img src="<?=$pathslash.$imagesPath;?>blt2.png"></div>
    <div class="balltext">&nbsp;Select your desired <span class="c_orange">COLOUR</span></div>
   </div>
  </div>
  <div class="bar_03art">  
   <div class="ballwrap">
    <div class="ballimg"><img src="<?=$pathslash.$imagesPath;?>blt3.png"></div>
    <div class="balltext">&nbsp;Choose <span class="c_orange">SIZE</span></div>
   </div>
  </div>
  <div class="bar_04art">  
   <div class="ballwrap">
    <div class="ballimg"><img src="<?=$pathslash.$imagesPath;?>blt4.png"></div>
    <div class="balltext">&nbsp;Add extra <span class="c_orange">FEATURES</span></div>
   </div>
  </div>
 </div>
</div> 
<?php
$pid=$product->getProductId();
$code=$product->getProductCode();
$pname=$product->getProductName();
$prodLink=create_product_link($pname,$code);
$similar=getSimilarForProdID($pid);
//printR($similar["USED"]);
?>
<div class="sectionwrap">
 <div class="crumb">
   <a href="<?=$path;?>" class="titlemenuleft_products2">Home</a>&nbsp;&raquo;&nbsp;
   <a href="<?=$prodLink;?>" class="titlemenuleft_products2"><?=$code;?> - <?=$pname;?></a>
   <font style="padding:5px 0 0 0px;" class="titlemenuleft_products2">&nbsp;&raquo;&nbsp;Products similar to <?=$code;?> - <?=$pname;?></font>
 </div> 

 <?php
 if (count($similar)>0)
 {
   foreach($similar["USED"] as $m => $row)
   { 
    //printR($row);
    sectionBoxProduct($row);
   }
 }
 else
 {
 ?>
 <div><p>No Similar Products Found!</p></div>
 <?php
 }
 ?>
</div>
<?=gallerySection(); ?>