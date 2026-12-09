<div class="centerme full_content">
 <form name="actionForm" class="border2" id="actionForm"  ACTION="<?=$pathslash;?>sendData.php" method="POST">
 <div class="formBuyProd">
  <div class="bullet-container bull_next padBttm">
   <div class="bullimg"><img src="<?=$pathslash.$imagesPath;?>arrow_step4.png"></div>
   <div class="bulltxtWrap">
    <div class="bulltxt">&nbsp;Show my saved selection: </div>
   </div>
  </div>    

  <div class="dflex">
   <div class="qf_lab tAlignR fnt14 fntBold">Please enter your Email:</div>
   <div class="qf_textd"><input type="text" maxlength="55" value="" name="email" class="qf_text buy_f_fields"></div>
   <div class="qf_star">*</div>
  </div>
  <div class="dflex">
   <div class="qf_lab"></div>
   <button type="button" id="designToken"><img src="<?=$pathslash.$imagesPath;?>bt_submit.png" alt="Click me"></button>
  </div>
  <input type="hidden" name="tokenLong" value="<?=htmlspecialchars($tokenLong);?>">
 </div>   
 </form>
</div> 