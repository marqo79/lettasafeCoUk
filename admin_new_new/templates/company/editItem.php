<?php
$prefix="Company";
$fileSystem_ITEM="company";
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/editItem.php";

///CHECKSUM copy to all
$start = random_int(1000000, 9999999); // Losowy punkt startowy ponad 1 milion
$randKey = random_int($start, $start + 1000); 
$checkSum = encrypt_id((int)$randKey);
///END CHECKSUM

$allData=getGeneralDataAll();
//printR($allData);
$cmdVar='saveItem';
$id_item=$allData["id_item"];

$headT="Edit";

$dataRes['company_name']=[$allData["company_name"],"Company Name:"];
$dataRes['brand']=[$allData["brand"],"Brand:"];
$dataRes['firstname']=[$allData["firstname"],"First Name:"];
$dataRes['surname']=[$allData["surname"],"Last Name:"];
$dataRes['address_line_1']=[$allData["address_line_1"],"Address Line 1:"];
$dataRes['address_line_2']=[$allData["address_line_2"],"Address Line 2:"];
$dataRes['town_city']=[$allData["town_city"],"Town/City:"];
$dataRes['county_state']=[$allData["county_state"],"County:"];
$dataRes['postcode_zip']=[$allData["postcode_zip"],"PostCode:"];
$dataRes['country']=[$allData["country"],"Country:"];
$dataRes['email']=[$allData["email"],"Email:"];
$dataRes['telephone']=[$allData["telephone"],"Telephone:"];
$dataRes['phoneInt']=[$allData["phoneInt"],"phoneInt:"];
$dataRes['url']=[$allData["url"],"URL:"];
$dataRes['workHours']=[$allData["workHours"],"Work Hours:"];
$dataRes['facebook']=[$allData["facebook"],"Facebook Link:"];
$dataRes['instagram']=[$allData["instagram"],"Instagram Link:"];
$dataRes['twitter']=[$allData["twitter"],"Twitter Link:"];
$dataRes['pintrest']=[$allData["pintrest"],"Pintrest Link:"];
$dataRes['adminEmail']=[$allData["adminEmail"],"Admin Email:"];

$dataRes['e_senderEmail']=[$allData["e_senderEmail"],"Sender Email:"];
$dataRes['e_senderName']=[$allData["e_senderName"],"Sender Name:"];
$dataRes['e_Host']=[$allData["e_Host"],"SMTP Host:"];
$dataRes['e_SMTPAuth']=[$allData["e_SMTPAuth"],"SMTPAuth:"];
$dataRes['e_Username']=[$allData["e_Username"],"SMTP Username:"];
$dataRes['e_Password']=[$allData["e_Password"],"SMTP Password:"];
$dataRes['e_SMTPSecure']=[$allData["e_SMTPSecure"],"SMTPSecure:"];
$dataRes['e_Port']=[$allData["e_Port"],"SMTP Port:"];
$dataRes['e_isHTML']=[$allData["e_isHTML"],"SMTP isHTML:"];
?>
<div class="view_canvas">
<form id="mainForm">
 <div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?> Details</div></div>
 <div class="notabsDataCanvas">
  <div class="itemBox flexbasis50proc">
   <div class="itemBoxHeadDiv"><?=$prefix;?> Basic Info</div>
   <div class="itemBoxInputDiv">
    <div class="formInputDiv flexbasis47proc">
     <label for="company_name" class="label txA_l"><?=$dataRes['company_name'][1];?></label>
     <input name="company_name" class="formInput font12" type="text" value="<?=$dataRes['company_name'][0];?>">
    </div>
    <div class="formInputDiv flexbasis47proc">
     <label for="brand" class="label txA_l"><?=$dataRes['brand'][1];?></label>
     <input name="brand" class="formInput font12" type="text" value="<?=$dataRes['brand'][0];?>">
    </div>
    <div class="formInputDiv flexbasis47proc">
     <label for="firstname" class="label txA_l"><?=$dataRes['firstname'][1];?></label>
     <input name="firstname" class="formInput font12" type="text" value="<?=$dataRes['firstname'][0];?>">
    </div>
    <div class="formInputDiv flexbasis47proc flexgrow1">
     <label for="surname" class="label txA_l"><?=$dataRes['surname'][1];?></label>
     <input name="surname" class="formInput font12" type="text" value="<?=$dataRes['surname'][0];?>">
    </div>
    <div class="formInputDiv flexbasis47proc">
     <label for="address_line_1" class="label txA_l"><?=$dataRes['address_line_1'][1];?></label>
     <input name="address_line_1" class="formInput font12" type="text" value="<?=$dataRes['address_line_1'][0];?>">
    </div>
    <div class="formInputDiv flexbasis47proc">
     <label for="address_line_2" class="label txA_l"><?=$dataRes['address_line_2'][1];?></label>
     <input name="address_line_2" class="formInput font12" type="text" value="<?=$dataRes['address_line_2'][0];?>">
    </div>
    <div class="formInputDiv flexbasis47proc">
     <label for="town_city" class="label txA_l"><?=$dataRes['town_city'][1];?></label>
     <input name="town_city" class="formInput font12" type="text" value="<?=$dataRes['town_city'][0];?>">
    </div>
    <div class="formInputDiv flexbasis47proc flexgrow1">
     <label for="county_state" class="label txA_l"><?=$dataRes['county_state'][1];?></label>
     <input name="county_state" class="formInput font12" type="text" value="<?=$dataRes['county_state'][0];?>">
    </div>
    <div class="formInputDiv flexbasis47proc">
     <label for="postcode_zip" class="label txA_l"><?=$dataRes['postcode_zip'][1];?></label>
     <input name="postcode_zip" class="formInput font12" type="text" value="<?=$dataRes['postcode_zip'][0];?>">
    </div>
    <div class="formInputDiv flexbasis47proc">
     <label for="country" class="label txA_l"><?=$dataRes['country'][1];?></label>
     <input name="country" class="formInput font12" type="text" value="<?=$dataRes['country'][0];?>">
    </div>
   </div>
  </div>														
  <div class="itemBox flexbasis50proc">
   <div class="itemBoxHeadDiv"><?=$prefix;?> Social Media</div>
   <div class="itemBoxInputDiv">
    <div class="formInputDiv">
     <label for="facebook" class="label txA_l"><?=$dataRes['facebook'][1];?></label>
     <input name="facebook" class="formInput font12" type="text" value="<?=$dataRes['facebook'][0];?>">
    </div>
    <div class="formInputDiv">
     <label for="instagram" class="label txA_l"><?=$dataRes['instagram'][1];?></label>
     <input name="instagram" class="formInput font12" type="text" value="<?=$dataRes['instagram'][0];?>">
    </div>
    <div class="formInputDiv">
     <label for="twitter" class="label txA_l"><?=$dataRes['twitter'][1];?></label>
     <input name="twitter" class="formInput font12" type="text" value="<?=$dataRes['twitter'][0];?>">
    </div>
    <div class="formInputDiv">
     <label for="pintrest" class="label txA_l"><?=$dataRes['pintrest'][1];?></label>
     <input name="pintrest" class="formInput font12" type="text" value="<?=$dataRes['pintrest'][0];?>">
    </div>
   </div>
  </div>
  <div class="itemBox flexbasis50proc">
   <div class="itemBoxHeadDiv"><?=$prefix;?> Contact Details</div>
   <div class="itemBoxInputDiv">
    <div class="formInputDiv">
     <label for="email" class="label txA_l"><?=$dataRes['email'][1];?></label>
     <input name="email" class="formInput font12" type="text" value="<?=$dataRes['email'][0];?>">
    </div>
    <div class="formInputDiv">
     <label for="url" class="label txA_l"><?=$dataRes['url'][1];?></label>
     <input name="url" class="formInput font12" type="text" value="<?=$dataRes['url'][0];?>">
    </div>
    <div class="formInputDiv flexbasis47proc">
     <label for="telephone" class="label txA_l"><?=$dataRes['telephone'][1];?></label>
     <input name="telephone" class="formInput font12" type="text" value="<?=$dataRes['telephone'][0];?>">
    </div>
    <div class="formInputDiv flexbasis47proc">
     <label for="phoneInt" class="label txA_l"><?=$dataRes['phoneInt'][1];?></label>
     <input name="phoneInt" class="formInput font12" type="text" value="<?=$dataRes['phoneInt'][0];?>">
    </div>
   </div>
  </div>
  <div class="itemBox flexbasis50proc">
   <div class="itemBoxHeadDiv"><?=$prefix;?> Working Hours</div>
   <div class="itemBoxInputDiv">
    <div class="formInputDiv">
     <textarea name="workHours"  rows="5"><?=$dataRes['workHours'][0];?></textarea>
    </div>	
   </div>	
  </div>
  <div class="itemBox flexbasis100proc">
   <div class="itemBoxHeadDiv">Email SMTP settings</div>
   <div class="itemBoxInputDiv">
    <div class="formInputDiv flexbasis47proc">
     <label for="e_senderEmail" class="label txA_l"><?=$dataRes['e_senderEmail'][1];?></label>
     <input name="e_senderEmail" class="formInput font12" type="text" value="<?=$dataRes['e_senderEmail'][0];?>">
    </div>
    <div class="formInputDiv flexbasis47proc">
     <label for="e_senderName" class="label txA_l"><?=$dataRes['e_senderName'][1];?></label>
     <input name="e_senderName" class="formInput font12" type="text" value="<?=$dataRes['e_senderName'][0];?>">
    </div>
    <div class="formInputDiv flexbasis47proc">
     <label for="e_Username" class="label txA_l"><?=$dataRes['e_Username'][1];?></label>
     <input name="e_Username" class="formInput font12" type="text" value="<?=$dataRes['e_Username'][0];?>">
    </div>
    <div class="formInputDiv flexbasis47proc">
     <label for="e_Password" class="label txA_l"><?=$dataRes['e_Password'][1];?></label>
     <input name="e_Password" class="formInput font12" type="password" value="">
    </div>
    <div class="formInputDiv flexbasis47proc">
     <label for="e_Host" class="label txA_l"><?=$dataRes['e_Host'][1];?></label>
     <input name="e_Host" class="formInput font12" type="text" value="<?=$dataRes['e_Host'][0];?>">
    </div>   
    <div class="dflex flexgrow1 flexgap10 flexbasis47proc">
     <div class="formInputDiv flexbasis28proc">
      <label for="e_SMTPAuth" class="label txA_l"><?=$dataRes['e_SMTPAuth'][1];?></label>
      <select class="cust_addr formInput font12" name="e_SMTPAuth">
       <option <?php echo $dataRes['e_SMTPAuth'][0]==1 ? 'selected':'';?> value="1">true</option>
       <option <?php echo $dataRes['e_SMTPAuth'][0]==0 ? 'selected':'';?> value="0">false</option>
      </select>       
     </div>
     <?php
     /*
     <div class="formInputDiv flexbasis28proc">
      <label for="e_SMTPSecure" class="label txA_l"><?=$dataRes['e_SMTPSecure'][1];?></label>
     */
     ?>
      <input name="e_SMTPSecure" class="formInput font12" type="hidden" value="<?=$dataRes['e_SMTPSecure'][0];?>">
      <?php
      /*
     </div>
     */
     ?>
     <div class="formInputDiv flexbasis28proc">
      <label for="e_Port" class="label txA_l"><?=$dataRes['e_Port'][1];?></label>
      <input name="e_Port" class="formInput font12" type="text" value="<?=$dataRes['e_Port'][0];?>">
     </div>
     <div class="formInputDiv flexbasis28proc">
      <label for="e_isHTML" class="label txA_l"><?=$dataRes['e_isHTML'][1];?></label>
      <select class="cust_addr formInput font12" name="e_isHTML">
       <option <?php echo $dataRes['e_isHTML'][0]==1 ? 'selected':'';?> value="1">true</option>
       <option <?php echo $dataRes['e_isHTML'][0]==0 ? 'selected':'';?> value="0">false</option>
      </select>     
     </div>
    </div>
   </div>
  </div>  
  <div class="itemBox flexbasis50proc">
   <div class="itemBoxHeadDiv">Other Details</div>
   <div class="itemBoxInputDiv">
    <div class="formInputDiv">
     <div class="hinttip">This email will be used to receive instructions on how to unblock Admin Users after 3 unsuccessful attempts to login</div>
     <label for="adminEmail" class="label txA_l"><?=$dataRes['adminEmail'][1];?></label>
     <input name="adminEmail" class="formInput font12" type="text" value="<?=$dataRes['adminEmail'][0];?>">
    </div>
   </div>
  </div>  
 </div>
</form>  
</div>
<div class="mainCanvasBottom">
<form id="actionForm">  
 <input type="hidden" name="randkey" value="<?=$randKey;?>">  
 <input type="hidden" name="checkSum" value="<?=$checkSum;?>">  
 <input type="hidden" name="cmd" value="<?=$cmdVar;?>">
 <input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
 <input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
 <input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
 <input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
 <input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>
</div>