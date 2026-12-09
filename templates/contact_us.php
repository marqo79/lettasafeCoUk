<?php
$compInfo=implode("<br>",$clearedGenData);
$cleanPhoneInt = preg_replace('/[^\d+]/', '', $generalData["phoneInt"]);
?>
<div class="contactwrap">
 <div class="contactleft">
  <div class="wincontent">
   <div class="wintop">Contact Form</div>
   <?php include($document_root.$templateSetPath."includes/contact_form.php");?>
  </div>
  <div class="winfl">
   <div class="wintop">Contact Details</div>
   <div class="phoneInfo">
    <div class="contactimg"><img src="<?=$pathslash.$imagesPath;?>ic_contact_phone.png"></div>
    <div class="lineCo"><a href="tel:<?=$cleanPhoneInt;?>"><?=$generalData["telephone"];?></a></div>
   </div>
   <div class="phoneInfo">
    <div class="contactimg"><img src="<?=$pathslash.$imagesPath;?>ic_contact_mail.png"></div>
    <div class="lineCo"><?=$generalData["email"];?></div>
   </div>            
  </div>
 </div>
 <div class="contactright dflexcol">
  <div class="wincontent flex1">
   <div class="wintop">Come and visit us</div>
   <a href="https://www.google.co.uk/maps/place/S+Burlingham+Rd,+Norwich+NR13,+UK" target="_blank"><img class="mapimg" src="/images/location.jpg" width="380" height="280" /></a>
   <div class="qf_lab"><?=$compInfo;?></div>
  </div> 
 </div>  
</div>
