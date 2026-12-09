<?php
 $idrand=random_int(1, 500);
 $checkSum=encrypt_id(intval($idrand));
 $returnURL=$pathAdminSlash.'index.php';
?>
<div class="loginformcanvas">
 <form method="post" name="iprequest" id="actionForm" action="<?=$pathslash.$adminSetPath;?>iprequestprocess.php">
  <div class="logoimg"><img src="<?=$pathslash;?>images/logo.png" alt="Lettasafe logo"></div>
  <div id="ipformcontainer" class="ipformcontainer">
   <div class="headerLogin header">Administration Login</div>
   <div class="loginformcontainer">
    <div class="wrap-input100"><label class="fieldlabel" for="uLoginName">Login:</label> <input class="fieldform" type="text" id="uLoginName" name="uLoginName"></div>
    <div class="wrap-input100"><label class="fieldlabel" for="uPassword">Password:</label> <input class="fieldform" type="password" id="uPassword" name="uPassword"></div>
   </div>   
   <input type="button" id="login" value="Login" class="btn">
  </div>
  <input type="hidden" name="checkSum" value="<?=$checkSum;?>">
  <input name="uniqueID" id="uniqueID" value="<?=$idrand;?>" type="hidden">
  <input type="hidden" name="returnURL" value="<?=$returnURL;?>">
 </form>
</div>