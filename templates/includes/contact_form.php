<FORM METHOD="POST" id="actionForm" name="actionForm" ACTION="<?=$pathslash;?>sendData.php" >
<div class="c_form">
 <div class="c_form_row"> 
  <div class="qf_lab">Email:</div>
  <div class="f_field">
   <input class="qf_text" type="text" name="cEmail" value="">   
  </div>
 </div> 
 <div class="c_form_row" id="xzname"> 
  <div class="qf_lab">Name:</div>
  <div class="f_field">
   <input class="qf_text" type="text" name="fnames" value="">   
  </div>
 </div>
 <?php
 $pQuery = "SELECT fieldname,titletext,size,maxlength,cols,'rows',fieldtype,contentvalues,validation,validationmessage from customer_fields WHERE visible=1 AND type='F' order by position ASC";
 $pRes = mysqli_query($pDB,$pQuery);
 while($pRow = mysqli_fetch_array($pRes)){
 ?>
 <div class="c_form_row"> 
  <div class="qf_lab"><?=$pRow["titletext"];?></div>
  <div class="f_field">
  <?php
  $pRow["cols"] = 40;
  switch($pRow["fieldtype"]){
   case "TEXT":
   {
    $email = "";
    if($pRow["fieldname"]=='EmailAddress'){$email = userEmailFromSession();}
    echo "<input class=\"qf_text\" type=\"text\" name=\"".$pRow["fieldname"]."\" value=\"".$email."\" size=\"".$pRow["size"]."\" maxlength=\"".$pRow["maxlength"]."\">";
    break;
   }
   case "TEXTAREA":
   {
    echo "<textarea class=\"qf_textarea\" name=\"".$pRow["fieldname"]."\" cols=\"".$pRow["cols"]."\" rows=\"".$pRow["rows"]."\"></textarea>";
    break;
   }
   case "SELECT":
   {
    echo "<SELECT class=\"qf_text\" name=\"".$pRow["fieldname"]."\" >";
    $pValuesArray = explode(";",$pRow["contentvalues"]);
    foreach($pValuesArray as $p){
     if ($p!='')
     {echo "<option value=\"".$p."\">".$p."</option>";}
    }
    echo "</SELECT>";
    break;
   }
   case "CHECKBOX":
   {
    echo "<INPUT class=\"qf_text\" type=\"CHECKBOX\" name=\"".$pRow["fieldname"]."\">";
    break;
   }
  }//switch
  ?>
  </div>
 </div>
  <?php
  }
  ?>
 <div class="c_form_row">
  <div class="qf_lab"></div>
  <div class="f_field"><button type="button" id="contactSend" data-returnurl="<?=$returnURL;?>"><img src="<?=$pathslash.$imagesPath;?>bt_sendmessage.png" alt="Click me"></button></div>
 </div>
 <input type="hidden" id="robots" name="robots" value="">
 <input type="hidden" id="cmd" name="cmd" value="sendContactForm">
</div>
</FORM>

