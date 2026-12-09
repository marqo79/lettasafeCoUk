<?php
$prefix="Customer";
$fileSystem_ITEM="customers";	
$countries=getCountries();
$requestList=["id_item"];
foreach($requestList as $m => $t){$$t=@$_REQUEST[$t];}
$checkSum=decodeInt(intval(@$_REQUEST['id_item']));
$id_item=intval(@$_REQUEST['id_item']);
if($id_item==0){$cmdVar='insertItem';$headT="Insert";}
else{$cmdVar='saveItem';$headT="Edit";}
$dataItem = new Customer($id_item);
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/abcview.php";

$btedit=true;
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/abcview.php";
if(!empty($_REQUEST["cmd2"]))
{
 $returnURL=$pathAdminSlash.'o/'.$fileSystem_ITEM."/abcview.php";
 //$returnURL=$pathAdminSlash.$fileSystem_ITEM."/createorder.php";
 $btedit=false;
// $fileSystem_ITEM="o/customers";	
}

$dataRes['company']=[$dataItem->getCustomerCompany(),"Company Name:"];
$dataRes['title']=[$dataItem->getCustomerTitle(),"Title:"];
$dataRes['forename']=[$dataItem->getCustomerFName(),"First Name:"];
$dataRes['surname']=[$dataItem->getCustomerSName(),"Last Name:"];
$dataRes['telephone']=[$dataItem->getCustomerPhone(),"Telephone:"];
$dataRes['email']=[$dataItem->getCustomerEmail(),"Email:"];

$dataRes['accType']=[$dataItem->getCustomerAccType(),"Account Type:"];
$dataRes['discountPCent']=[$dataItem->getCustomerDiscount(),"Discount %:"];
$dataRes['accNrKevin']=[$dataItem->getCustomerKevinID(),"Account Kevin ID:"];

$dataRes['address1']=[$dataItem->getCustomerAddr1(),"Address Line 1:"];
$dataRes['address2']=[$dataItem->getCustomerAddr2(),"Address Line 2:"];
$dataRes['town']=[$dataItem->getCustomerTown(),"Town/City:"];
$dataRes['county']=[$dataItem->getCustomerCounty(),"County/Area:"];
$dataRes['postcode']=[$dataItem->getCustomerPCode(),"PostCode:"];
$dataRes['country']=[$dataItem->getCustomerCountry(),"Country:"];

$dataRes['d_address1']=[$dataItem->getCustomerDAddr1(),"Address Line 1:"];
$dataRes['d_address2']=[$dataItem->getCustomerDAddr2(),"Address Line 2:"];
$dataRes['d_town']=[$dataItem->getCustomerDTown(),"Town/City:"];
$dataRes['d_county']=[$dataItem->getCustomerDCounty(),"County/Area:"];
$dataRes['d_postcode']=[$dataItem->getCustomerDPCode(),"PostCode:"];
$dataRes['d_country']=[$dataItem->getCustomerDCountry(),"Country:"];
?>
<form class="hWFA" id="actionForm" method="POST">
	<div class="view_canvas">
		<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?>'s Details</div></div>
		<div class="notabsDataCanvas">
			<div class="itemBox flexbasis50proc">
				<div class="itemBoxHeadDiv"><?=$prefix;?>'s Details</div>
				<div class="itemBoxInputDiv">
					<div class="formInputDiv">
						<label for="company" class="label txA_l"><?=$dataRes['company'][1];?></label>
						<input name="company" class="formInput font12" type="text" value="<?=$dataRes['company'][0];?>">
					</div>
					<div class="formInputDiv w74">
						<label for="title" class="label txA_l"><?=$dataRes['title'][1];?></label>
						<select class="formInput font12 w74" name="title">
							<?php 
							foreach($custTitlesAr as $m => $t)
							{
								$sel="";
								if($t["tVal"]==$dataRes['title'][0]){$sel="selected";}
								?>
								<option <?=$sel;?> value="<?=$t["tVal"];?>"><?=$t["tName"];?></option>
							<?php
							}
							?>
						</select>				
					</div>
					<div class="formInputDiv flexbasis40proc">
						<label for="firstname" class="label txA_l"><?=$dataRes['forename'][1];?></label>
						<input name="forename" class="formInput font12" type="text" value="<?=$dataRes['forename'][0];?>">
					</div>
					<div class="formInputDiv flexbasis40proc">
						<label for="surname" class="label txA_l"><?=$dataRes['surname'][1];?></label>
						<input name="surname" class="formInput font12" type="text" value="<?=$dataRes['surname'][0];?>">
					</div>

					<div class="formInputDiv flexbasis47proc">
						<label for="telephone" class="label txA_l"><?=$dataRes['telephone'][1];?></label>
						<input name="telephone" class="formInput font12" type="text" value="<?=$dataRes['telephone'][0];?>">
					</div>
					<div class="formInputDiv flexbasis47proc">
						<label for="email" class="label txA_l"><?=$dataRes['email'][1];?></label>
						<input name="email" class="formInput font12" type="text" value="<?=$dataRes['email'][0];?>">
					</div>
				</div>
			</div>
			<div class="itemBox flexbasis50proc">
				<div class="itemBoxHeadDiv"><?=$prefix;?>'s Account</div>
				<div class="itemBoxInputDiv">
					<div class="formInputDiv flexbasis47proc">
						<label for="password" class="label txA_l">Password</label>
						<input name="password" class="formInput font12" type="password">
					</div>
					<div class="formInputDiv flexbasis47proc">
						<label for="password2" class="label txA_l">Password Repeat</label>
						<input name="password2" class="formInput font12" type="password">
					</div>
					
					<div class="formInputDiv flexbasis100proc txA_c diflex pc_c">
						<div class="label txA_r ac_c"><?=$dataRes['accType'][1];?></div>
						<label><input class="chbradio" type="radio" name="accType" value="RETAIL" data-set="<?=$dataRes['accType'][0];?>">RETAIL</label>
						<label><input class="chbradio" type="radio" name="accType" value="TRADE" data-set="<?=$dataRes['accType'][0];?>">TRADE</label>
					</div>					

					<div class="formInputDiv flexbasis47proc">
						<label for="discountPCent" class="label txA_l"><?=$dataRes['discountPCent'][1];?></label>
						<input name="discountPCent" class="formInput font12" type="text" value="<?=$dataRes['discountPCent'][0];?>">
					</div>
					<div class="formInputDiv flexbasis47proc">
						<label for="accNrKevin" class="label txA_l"><?=$dataRes['accNrKevin'][1];?></label>
						<input name="accNrKevin" class="formInput font12" type="text" value="<?=$dataRes['accNrKevin'][0];?>">
					</div>
				</div>
			</div>			
			<div class="itemBox flexbasis50proc">
				<div class="itemBoxHeadDiv"><?=$prefix;?>'s Billing Address</div>
				<div class="itemBoxInputDiv">
					<div class="formInputDiv">
						<label for="address1" class="label txA_l"><?=$dataRes['address1'][1];?></label>
						<input id="address1" name="address1" class="cust_addr formInput font12" type="text" value="<?=$dataRes['address1'][0];?>">
					</div>
					<div class="formInputDiv">
						<label for="address2" class="label txA_l"><?=$dataRes['address2'][1];?></label>
						<input id="address2" name="address2" class="cust_addr formInput font12" type="text" value="<?=$dataRes['address2'][0];?>">
					</div>
					<div class="formInputDiv flexbasis47proc">
						<label for="town" class="label txA_l"><?=$dataRes['town'][1];?></label>
						<input id="town" name="town" class="cust_addr formInput font12" type="text" value="<?=$dataRes['town'][0];?>">
					</div>
					<div class="formInputDiv flexbasis47proc">
						<label for="county" class="label txA_l"><?=$dataRes['county'][1];?></label>
						<input id="county" name="county" class="cust_addr formInput font12" type="text" value="<?=$dataRes['county'][0];?>">
					</div>
					<div class="formInputDiv flexbasis28proc">
						<label for="postcode" class="label txA_l"><?=$dataRes['postcode'][1];?></label>
						<input id="postcode" name="postcode" class="cust_addr formInput font12" type="text" value="<?=$dataRes['postcode'][0];?>">
					</div>
					<div class="formInputDiv flexbasis47proc">
						<label for="country" class="label txA_l"><?=$dataRes['country'][1];?></label>
						<select id="country" class="cust_addr formInput font12" name="country">
							<?php 
							foreach($countries as $val)
							{
								$sel="";
								if($val["cname"]==$dataRes['country'][0]){$sel="selected";}
								?>
								<option <?=$sel;?> value="<?=$val["cname"];?>"><?=$val["cname"];?></option>
							<?php
							}
							?>
						</select>
					</div>
				</div>				
			</div>
			<div class="itemBox flexbasis50proc">
				<div class="itemBoxHeadDiv"><?=$prefix;?>'s Delivery Address</div>
				<div class="itemBoxInputDiv">
					<div class="formInputDiv">
						<label for="d_address1" class="label txA_l"><?=$dataRes['d_address1'][1];?></label>
						<input id="d_address1" name="d_address1" class="formInput font12" type="text" value="<?=$dataRes['d_address1'][0];?>">
					</div>
					<div class="formInputDiv">
						<label for="d_address2" class="label txA_l"><?=$dataRes['d_address2'][1];?></label>
						<input id="d_address2" name="d_address2" class="formInput font12" type="text" value="<?=$dataRes['d_address2'][0];?>">
					</div>
					<div class="formInputDiv flexbasis47proc">
						<label for="d_town" class="label txA_l"><?=$dataRes['d_town'][1];?></label>
						<input id="d_town"name="d_town" class="formInput font12" type="text" value="<?=$dataRes['d_town'][0];?>">
					</div>
					<div class="formInputDiv flexbasis47proc">
						<label for="d_county" class="label txA_l"><?=$dataRes['d_county'][1];?></label>
						<input id="d_county" name="d_county" class="formInput font12" type="text" value="<?=$dataRes['d_county'][0];?>">
					</div>
					<div class="formInputDiv flexbasis28proc">
						<label for="d_postcode" class="label txA_l"><?=$dataRes['d_postcode'][1];?></label>
						<input id="d_postcode" name="d_postcode" class="formInput font12" type="text" value="<?=$dataRes['d_postcode'][0];?>">
					</div>
					<div class="formInputDiv flexbasis47proc">
						<label for="d_country" class="label txA_l"><?=$dataRes['d_country'][1];?></label>
						<select id="d_country" class="formInput font12" name="d_country">
							<?php 
							foreach($countries as $val)
							{
								$sel="";
								if($val["cname"]==$dataRes['d_country'][0]){$sel="selected";}
								?>
								<option <?=$sel;?> value="<?=$val["cname"];?>"><?=$val["cname"];?></option>
							<?php
							}
							?>
						</select>
					</div>
				</div>
			</div>
   <label class="checkcontainer">Delivery Address same as Billing Address<input type="checkbox" name="sameAddresses" id="sameAddresses"><span class="checkmark"></span></label>
		</div>

	</div>
	<div class="mainCanvasBottom">
		<input type="hidden" name="uniqueID" value="<?=$id_item;?>">
		<input type="hidden" name="cmd" value="<?=$cmdVar;?>">
		<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
		<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
 	<input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
		<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
  <?php if(!empty($_REQUEST["cmd2"])){?><input type="hidden" name="modalClose" value="1"><?php }?>
		<input id="saveData" type="button" value="Save" class="btn btnGreen dn">				
	</div>
</form>
