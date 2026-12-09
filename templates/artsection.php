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
<div class="articlewrap">

 <hr>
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
 echo '<ol class="breadcrumb fnt13 olBreadC">'.$bcTxt.'</ol>';
 $articlesForSec=$articleSection->getArticles();
 if(count($articlesForSec)>0)
 {
 ?>
 <div>
  <?php
  foreach ($articlesForSec as $m => $t){
  ?>
   <div class="art"><br />
    <a class="art" href="<?=createLinkForArt($t["name"],$t["id_item"],$sid,$t["prefixlink"]);?>" title="<?=$t["name"];?>"><h2 class="art"><?=$t["name"];?></h2></a>
    <span class="art"><?=showShortText($t["content"],500,true);?><br /></span>
   </div>
  <?php
  }
  ?>
 </div> 
 <?php
 }
 $subSectionsArt=$articleSection->getSubSections();
 if(count($subSectionsArt)>0)
 {
 ?>
 <div class="our-r-1 ul sec">
  <?php echo '<h2>More Categories</h2>'; ?>
  <ul class="section">
  <?php
  foreach ($subSectionsArt as $m => $t){
  ?>
   <li class="section"><a class="sec" href="<?=createLinkForArticleSection($t["name"],$t["id_sec"],$t["prefixlink"]);?>" title="<?=$t["name"];?>"><h2 class="sec"><?=$t["name"];?></h2></a></li>
  <?php
  }
  ?>
  </ul>
 </div>
 <?php 
 } 
 ?>
</div>
 