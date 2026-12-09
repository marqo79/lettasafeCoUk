</div>
</div>
<div class="cb"></div>
<?php
/*
<!-- TrustBox widget - Mini -->
<div class="trustpilot-widget" data-locale="en-GB" data-template-id="53aa8807dec7e10d38f59f32" data-businessunit-id="5e2af452bb58a2000173c15c" data-style-height="150px" data-style-width="100%" data-theme="light" data-tags="SelectedReview">
 <a href="https://uk.trustpilot.com/review/lettasafe.co.uk" target="_blank" rel="noopener">Trustpilot</a>
</div>
<!-- End TrustBox widget -->
<br>
 */
?>

 <?php
 $clearedGenDataStr=implode(", ",$clearedGenData);
 ?>
<div class="bottomlinkM footerWhite">

 <?=$clearedGenDataStr;?>
</div>
	
<div class="menubottom">
 <?php
 //menu_visible
 $pQuery = "SELECT id_item,linkText,fileName from wwwPages WHERE showFooterMenu='Y'";
 $pRes = mysqli_query($pDB,$pQuery);
 $pNumRows = mysqli_num_rows($pRes);
 $i=0;
 while($pRow= mysqli_fetch_array($pRes)){
  echo '<a href="'.$pathslash.$pRow[2].'" class="footerWhite">'.$pRow[1].'</a>';
  if($i+1<$pNumRows){echo "&nbsp;|&nbsp;";}
  $i++;
 }//while
 ?>
</div>
<hr>
<?php
$szerokosc = 192; // 192
$hori = getArticlesOptions("SHOWHC");//15
$vert = getArticlesOptions("SHOWVC");//4
$vert_vir = 0;

$articlesSecArt = carouselArticlesSec($hori,$vert);
//printR($articlesSecArt);
$maxszer = $szerokosc * count($articlesSecArt);     
if($maxszer < 960){$maxszer = 960;}
?>
 <div class="artwrap" id="artwrap">        
  <div id="subsec" style="width:<?=$maxszer;?>px">
  <?php
  if(count($articlesSecArt)>0)
  {
   foreach($articlesSecArt as $m=>$t)
   {
    ?>
    <div class="link">
     <ul class="link">
      <li class="left">
       <div class="cattob"><h2><a class="h2" href="<?=$t['link'];?>" title="<?=$t["metaTitle"];?>"><?=$t["name"];?></a></h2></div>  

      <?php
      if(count($t["articles"])>0){
       ?>
       <ul>
       <?php
       foreach($t["articles"] as $ma=>$ta)
       {
        ?>
        <li class="none"><a class="art" href="<?=$ta["link"];?>" title="<?=$ta["name"];?>">&bull;&nbsp;<?=shortText($ta["name"],30);?></a><br></li>
        <?php
       }
       ?>
       </ul>
       <?php
      }
      ?>
      </li>
     </ul>
    </div>
    <?php
   }
  }
  ?>


   <div class="hrwhite"></div><br>
   <br>
  </div>
 </div> 
 <div class="bot_scroll">
  <input type="image" style="width:auto;" src="<?=$pathslash.$imagesPath;?>scrl_l_arr.png" alt="Scroll left" onmouseover="Scroll('artwrap',-5);" onmouseout="clearTimeout(zxcTO);" >&nbsp;&nbsp;
  <input type="image" style="width:auto;" src="<?=$pathslash.$imagesPath;?>scrl_r_arr.png" alt="Scroll right" onmouseover="Scroll('artwrap',5);" onmouseout="clearTimeout(zxcTO);" >
 </div>
 <div id="gototop"><img src="<?=$pathslash.$imagesPath;?>arr_uptop.png" alt="Go to Top"></div>
</div>
<?php mysqli_close($pDB);?>
<div class="dn" id="message">
	<div class="closeX"><img src="<?=$pathslash.$imagesPath;?>iClose.jpg" alt="Close"></div>
	<div class="notifHeader"></div>
	<div class="notifMessage"></div>
 <div class="notifButtons"><div id="bttnY" class="bttnYN bttnY cp">YES</div><div id="bttnN" class="bttnYN bttnN cp">NO</div></div>
</div>
<div id="saveProgress"><img src="<?=$pathslash.$imagesPath;?>progress.gif"></div>

</body>
</html>
