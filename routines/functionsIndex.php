<?php
/* function scrollServicesSmall2()
 * 
 */



function scrollServicesSmall2(){
 global $pathslash,$imagesPath,$pathToShopimages;
 $lista = getHomeRotator();
 $width_div = count($lista)*(114);
 ?>
<div class="inxwrcar">
 <div class="indexcon">
   <?php
   foreach($lista as $m => $rotatorPrData){
    $showAlways="";
    $rotatorProdLink=create_product_link($rotatorPrData["name"],$rotatorPrData['code']);
    if($rotatorPrData["name"] == ''){$rotatorPrData["name"] = '&nbsp;';}
    if($m==0){$showAlways=" active";}
   ?>
   <div class="prods<?=$showAlways;?>" id="hdesc<?=$rotatorPrData['id_item'];?>">
    <div class="inxScrollImg"><img width="300" src="<?=$pathslash.$pathToShopimages."products/thumbnails/".$rotatorPrData["image"];?>"></div>
    <div class="inxScrollProd">
     <div class="prodContent">
      <h1><?=$rotatorPrData["name"];?></h1>
      <?=$rotatorPrData["productIndexDescriptionEditor"];?>
     </div>
     <a href="<?=$rotatorProdLink;?>" class="morebt">
      <div class="button-wrapper">
       <button class="more-button">
        <img src="<?=$pathslash.$pathToShopimages."products/thumbnails/".$rotatorPrData["image"];?>" alt="GO TO <?=$rotatorPrData['code'];?>" />
        <span>MORE</span>
        <img src="<?=$pathslash.$imagesPath."arrowOrange.png";?>" alt="GO TO <?=$rotatorPrData['code'];?>" />
       </button>
      </div>      
       <?php /* <img class="morebt" src="<?=$pathslash.$imagesPath;?>bt_home_more.png" border="0" alt="Go to <?=$rotatorPrData["name"];?>"> */?>
     </a>
    </div>
   </div>
   <?php
   }
   ?>
 </div>
 <div class="scroll_wrap">
  <div class="bt_scroll" id="scrollL"><img src="<?=$pathslash.$imagesPath;?>arrow_left2.png" border="0"></div>
  <div id="scroll" class="scrollsmall2">
   <div style="display:flex;width:<?=$width_div;?>px;">
    <?php
    foreach($lista as $rotatorThumbData){
     $rotatorThumbProdLink=create_product_link($rotatorThumbData['code'],$rotatorThumbData["name"]);
     ?>
     <img id="tar<?=$rotatorThumbData['id_item'];?>" data-href="<?=$rotatorThumbProdLink;?>" width="100" src="<?=$pathslash.$pathToShopimages."products/thumbnails/".$rotatorThumbData["image"];?>" title="<?=stripslashes($rotatorThumbData["name"]);?>" alt="<?=stripslashes($rotatorThumbData["name"]);?>">
     <?php
    }//foreach
    ?>
   </div>
  </div>
  <div class="bt_scroll" id="scrollR"><img src="<?=$pathslash.$imagesPath;?>arrow_right2.png" border="0"></div>
 </div>
</div>    
<?php
}
