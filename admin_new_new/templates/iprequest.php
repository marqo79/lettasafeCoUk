<?php
 $idrand=random_int(1, 500);
 $checkSum=encrypt_id(intval($idrand));
 $returnURL=$pathAdminSlash.'index.php';
?>
<div class="loginformcanvas">
 <form method="post" name="iprequest" id="actionForm" action="<?=$pathslash.$adminSetPath;?>iprequestprocess.php">
  <div class="logoimg"><img src="<?=$pathslash;?>images/logo.png" alt="Lettasafe logo"></div>
  <div id="ipformcontainer" class="ipformcontainer">
   <div class="headerLogin header">Request to Enable IP</div>
   <div class="wrap-input100 pbot10">Your IP Address: <?=$ipVal;?></div>
   <div class="wrap-input100"><label class="fieldlabel" for="uLoginName">Type your Login:</label> <input class="fieldform" type="text" id="uLoginName" name="uLoginName"></div>
   <input type="button" id="requestIP" value="Send Request" class="btn">
  </div>
  <div id="codeformcontainer" class="codeformcontainer dn">
   <hr>
   <div class="headerLogin header">Enter Code from email</div>  
    <div class="wrap-input100"><label class="fieldlabel" for="iprefcode">Verification Code:</label> <input class="fieldform" type="text" id="iprefcode" name="iprefcode"></div>
    <input type="button" id="verifyIP" value="Verify" class="btn">
  </div>
  <input type="hidden" name="checkSum" value="<?=$checkSum;?>">
  <input name="uniqueID" id="uniqueID" value="<?=$idrand;?>" type="hidden">
  <input type="hidden" name="returnURL" value="<?=$returnURL;?>">
 </form>
</div>