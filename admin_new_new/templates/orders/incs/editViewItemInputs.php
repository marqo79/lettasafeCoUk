<?php
$prefix="Order";
$fileSystem_ITEM="orders";
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/view.php";
$countries=getCountries();
$orderLines=[];
$orderedProduct=[];
///CHECKSUM copy to all
$requestList=["id_invoice"=>0,"ref"=>"P"];
foreach($requestList as $m => $t){$$m=$_REQUEST[$m] ?? $t;}
//echo $ref;
$start = random_int(1000000, 9999999); // Losowy punkt startowy ponad 1 milion
$randKey = random_int($start, $start + 1000); 
$checkSum = encrypt_id(!empty($id_invoice) ? (int)$id_invoice : (int)$randKey);
///END CHECKSUM

$id_invoice=intval($id_invoice);
$dataItem = new Order($id_invoice,0,0);

if($id_invoice==0){$cmdVar='insertItem';$headT="Insert";}
else{$cmdVar='saveItem';$headT="Edit";/*$orderLines=retrieveOrderLines($id_invoice);*/}
if(!$orderEdit){$cmdVar='saveItemFromView';$headT="Edit";/*$orderLines=retrieveOrderLines($id_item);*/}

//$dataCust = new Customer($dataItem->getOrderCustID());
//printR($orderLines);
//var_dump($dataItem);
if($dataItem->isEmpty())
{echo 'EMPTY';}
else
{
 $product=getBasketBasicData($dataItem->getOrderProductID());
 //echo '36';
 $productXFGroup=json_decode($product["templateComponents"],true);
 //printR($productXFGroup);<--this is for order creationm and saved ask question orders
 $orderedProduct=$dataItem->getOrderInvData();
}
$dataRes['orderno']=[$dataItem->getOrderID(),"Order No:"];
$dataRes['order_date']=[$dataItem->getOrderOrderDate(),"Order Date:"];
//$dataRes['customerID']=[$dataItem->getOrderCustID(),"Customer ID:"];
//$dataRes['accType']=[$dataCust->getCustomerAccType(),"Account Type:"];
$dataRes['price']=[$dataItem->getOrderPrice(),"Price Total:"];
//$dataRes['delivery']=[$dataItem->getOrderShipping(),"Shipping:"];
$dataRes['vat']=[$dataItem->getOrderVat(),"Vat:"];

$dataRes['companyname']=[$dataItem->getOrderCompanyname(),"Company Name:"];
$dataRes['name']=[$dataItem->getOrderName(),"Name:"];
$dataRes['phone']=[$dataItem->getOrderPhone(),"Telephone:"];
$dataRes['email']=[$dataItem->getOrderEmail(),"Email:"];

$dataRes['address1']=[$dataItem->getOrderAddress(),"Address Line 1:"];
$dataRes['address2']=[$dataItem->getOrderAddress2(),"Address Line 2:"];
$dataRes['town']=[$dataItem->getOrderCity(),"Town/City:"];
//$dataRes['county']=[$dataItem->getOrderCounty(),"County/Area:"];
$dataRes['postcode']=[$dataItem->getOrderPostcode(),"PostCode:"];
$dataRes['country']=[$dataItem->getOrderCountry(),"Country:"];

$dataRes['d_address1']=[$dataItem->getOrderDaddress(),"Address Line 1:"];
$dataRes['d_address2']=[$dataItem->getOrderDaddress2(),"Address Line 2:"];
$dataRes['d_town']=[$dataItem->getOrderDcity(),"Town/City:"];
//$dataRes['d_county']=[$dataItem->getOrderDcountry(),"County/Area:"];
$dataRes['d_postcode']=[$dataItem->getOrderDpostcode(),"PostCode:"];
$dataRes['d_country']=[$dataItem->getOrderDcountry(),"Country:"];

$dataRes['pay']=[$dataItem->getOrderPay(),"Paid:"];
$dataRes['delivered']=[$dataItem->getOrderDelivered(),"Delivered:"];
$dataRes['deliveryDate']=[$dataItem->getOrderDeliveryDate(),"Delivery Date:"];
$dataRes['process']=[$dataItem->getOrderProcess(),"Processed:"];
$dataRes['processDate']=[$dataItem->getOrderProcessDate(),"Processed Date:"];
$dataRes['noteAdmin']=[$dataItem->getOrderNoteAdmin(),"Admin Note:"];


$dataRes['orderStatus']=[$dataItem->getOrderStatus(),"Mode:"];
$orderStatus=$dataRes['orderStatus'][0];
$dataRes['contacted']=[$dataItem->getOrderContacted(),"Contact Customer:"];
$dataRes['typecontact']=[$dataItem->getOrderTypecontact(),"via:"];
$dataRes['question']=[$dataItem->getOrderQuestion(),"Enquiry:"];
$dataRes['answer']=[$dataItem->getOrderAnswer(),"Answer:"];

//$dataRes['tokenSentDate']=[$dataItem->getOrderTokenDate(),"Pay Link sent:"];
//printR($dataRes);
?>
<form class="hWFA" id="actionForm" method="POST">
	<div class="view_canvas">
		<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?>'s Details.</div></div>
		<div class="notabsDataCanvas">
   <div class="itemBox flexbasis24proc">
    <div class="itemBoxHeadDiv"><?=$prefix;?>'s Info</div>
    <div class="formInputDiv font13 divflinl"><div class="w120 txA_r p5px"><?=$dataRes['orderno'][1];?></div><div class="txA_l p5px fntb"><?=$dataRes['orderno'][0];?></div></div>
    <div class="formInputDiv font12 divflinl"><div class="w120 txA_r p5px""><?=$dataRes['order_date'][1];?></div><div class="txA_l p5px fntb"><?=$dataRes['order_date'][0];?> </div></div>
    <div class="formInputDiv font12 divflinl"><div class="w120 txA_r p5px""><?=$dataRes['price'][1];?></div><div class="txA_l p5px fntb"><?=$currSymbol;?><span id="priceTotal2"><?=$dataRes['price'][0];?></span></div></div>   
    <div class="formInputDiv font12 divflinl"><div class="w120 txA_r p5px""><?=$dataRes['orderStatus'][1];?></div><div class="txA_l p5px fntb"><?=$dataRes['orderStatus'][0];?></div><input type="hidden" name="orderStatus" value="<?=$dataRes['orderStatus'][0];?>"></div>   
    <?php
    if($dataRes['orderStatus'][0]=='QUESTION'){
    ?>
    <div class="formInputDiv font12 divflinl"><div class="w120 txA_r p5px""></div><div class="txA_l p5px fntb"><input id="convertAnswered<?=$dataRes['orderno'][0];?>" type="button" value="Make Answered" class="btOrdEdit cp"></div></div>   
    <?php
    }
    ?>
    
   </div>
			<div class="itemBox flexbasis24proc">
				<div class="itemBoxHeadDiv"><?=$prefix;?>'s Settings</div>
				<div class="itemBoxInputDiv">
					<div class="formInputDiv flexbasis100proc txA_c diflex">
						<div class="label txA_r ac_c w120"><?=$dataRes['process'][1];?></div>
						<label><input class="chbradio" type="radio" name="process" value="Y" data-set="<?=$dataRes['process'][0];?>">YES</label>
						<label><input class="chbradio" type="radio" name="process" value="N" data-set="<?=$dataRes['process'][0];?>">NO</label>
					</div>						
					
     <div class="formInputDiv" id="procDateDiv">
      <div for="process" class="label dib txA_r w120"><?=$dataRes['processDate'][1];?></div>
      <input class="formInput font13 w120" type="text" name="procDate" value="<?=$dataRes['processDate'][0];?>">
     </div>
     
					<div class="formInputDiv flexbasis100proc txA_c diflex">
						<div class="label txA_r ac_c w120"><?=$dataRes['pay'][1];?></div>
						<label><input class="chbradio" type="radio" name="pay" value="Y" data-set="<?=$dataRes['pay'][0];?>">YES</label>
						<label><input class="chbradio" type="radio" name="pay" value="N" data-set="<?=$dataRes['pay'][0];?>">NO</label>
					</div>							
			
					
     <?php if(!empty($dataRes['tokenSentDate'][0])){?>
     <div class="formInputDiv">
      <div class="formInputDiv font12 divflinl">
       <div for="process" class="label dib txA_r w120"><?=$dataRes['tokenSentDate'][1];?></div>
       <div class="txA_l"><?=$dataRes['tokenSentDate'][0];?> </div></div>
     </div>
     <?php }?>
					
					<div class="formInputDiv flexbasis100proc txA_c diflex">
						<div class="label txA_r ac_c w120"><?=$dataRes['delivered'][1];?></div>
						<label><input class="chbradio" type="radio" name="delivered" value="Y" data-set="<?=$dataRes['delivered'][0];?>">YES</label>
						<label><input class="chbradio" type="radio" name="delivered" value="N" data-set="<?=$dataRes['delivered'][0];?>">NO</label>
					</div>			
     
     <div class="formInputDiv" id="delDateDiv">
      <div for="process" class="label dib txA_r w120"><?=$dataRes['deliveryDate'][1];?></div>
      <input class="formInput font13 w120" type="text" name="delDate" value="<?=$dataRes['deliveryDate'][0];?>">
     </div>
     
				</div>
			</div>
			<div class="itemBox flexbasis50proc">
				<div class="itemBoxHeadDiv"><?=$prefix;?>'s <?=$dataRes['noteAdmin'][1];?></div>
				<div class="itemBoxInputDiv">
					<div class="formInputDiv"><textarea name="noteAdmin"  rows="5" class="formInput font12 db"><?=$dataRes['noteAdmin'][0];?></textarea></div>
				</div>
			</div>
   <?php
   if($dataRes['orderStatus'][0]=='QUESTION' || $dataRes['orderStatus'][0]=='ANSWERED')
   {
   ?>
			<div class="itemBox flexbasis50proc">
				<div class="itemBoxHeadDiv">Customer's <?=$dataRes['question'][1];?></div>
				<div class="itemBoxInputDiv">
     <div class="flexbasis100proc">Question: <?=$dataRes['question'][0];?></div>
     <?php
     if($dataRes['orderStatus'][0]=='ANSWERED')
     {
     ?>
     <div class="flexbasis100proc">Answer: <?=$dataRes['answer'][0];?></div>
     <?php
     }
     elseif($dataRes['orderStatus'][0]=='QUESTION')
     {
     ?>
      <div class="formInputDiv"><textarea name="answer" id="answer" rows="5" class="formInput font12 db"><?=$dataRes['answer'][0];?></textarea></div>
      <input id="sendQReply<?=$dataRes['orderno'][0];?>" type="button" value="Send Email with Reply" class="btOrdEdit cp">    
     <?php
     }
     ?>
				</div>
			</div>  
   <?php
   }
   ?>
			<div class="itemBox flexbasis100proc">
				<div class="itemBoxHeadDiv">Ordered Products</div>
    <div class="diflex flexbasis100proc">
     <div class="flexbasis50proc"><img class="border1" src="<?=$pathslash.$pathToShopimages.$fileUploadSetting["products"]["subfolders"]["normal"]["path"].$product["prodImage"];?>" alt="<?=$product["prodName"].'-'.$product["prodCode"];?>"></div>
					<div class="flflexbasis50procex">
      <div class="selected_xfprod">
       <div class="h2 c_orange">Selected Options:</div>
       <div class="sel_prod_name"><?=$product["prodCode"];?> - <?=$product["prodName"];?> (<?=$currSymbol.$product["price"];?>)</div> 
       <input type="hidden" name="productPrice" id="productPrice" value="<?=$product["price"];?>">
      </div>
      <?php
      //printR($orderedProduct);
      if(count($orderedProduct)>0)
      {
       //printR($orderedProduct);
      ?>
      <div>
      <?php
       $updateMsg="";
       foreach ($orderedProduct as $category => $options) {
        $id = 'txt' . strtoupper($category);
        echo '<div class="c_orange sopts fntb">' . htmlspecialchars($category) . ':<span>';
        $cat=htmlspecialchars($category);
        foreach ($options as $label => $details) {
         foreach ($details as $idKey => $values) {

          $price    = (float)($values[0] ?? 0);
          $clientVal = $values[1] ?? '';          // wartość klienta
          $mode     = ($values[2] ?? '') === 'N' ? 'N' : 'Y';

          // pokaz [wartość] zawsze, jeśli jest
          $ueVal = ($clientVal !== '') ? ' [' . htmlspecialchars($clientVal, ENT_QUOTES, 'UTF-8') . ']' : '';

          // edycja tylko gdy $orderEdit=true
          $ueValType = ($orderEdit && $clientVal !== '') ? 'text' : 'hidden';
          $priceType = ($orderEdit && $mode === 'N') ? 'text' : 'hidden';

          echo '<div>';

          echo htmlspecialchars($label, ENT_QUOTES, 'UTF-8');

          // CENA
          if ($mode === 'N') {
           echo ' (' . $currSymbol .
            '<input class="formInput font13 w60 borderGreen"
                   type="'.$priceType.'"
                   name="orderxf['.$cat.']['.$label.']['.$idKey.'][0]"
                   value="'.htmlspecialchars((string)$price, ENT_QUOTES, 'UTF-8').'"
                   size="3">)';
          } else {
           echo ' (' . $currSymbol . number_format($price, 2) . ')';
           echo '<input type="hidden"
                  name="orderxf['.$cat.']['.$label.']['.$idKey.'][0]"
                  value="'.htmlspecialchars((string)$price, ENT_QUOTES, 'UTF-8').'">';
          }

          echo '<br>';

          // pokaz klienta w []
          echo $ueVal;

          // pole do edycji tej samej wartości (gdy $orderEdit=true), inaczej hidden (żeby poszło w POST)
          echo '<input class="formInput font13 w60"
                 type="'.$ueValType.'"
                 name="orderxf['.$cat.']['.$label.']['.$idKey.'][1]"
                 value="'.htmlspecialchars((string)$clientVal, ENT_QUOTES, 'UTF-8').'"
                 size="6">';

          // FLAG
          echo '<input type="hidden"
                 name="orderxf['.$cat.']['.$label.']['.$idKey.'][2]"
                 value="Y">';

          echo '</div>';
         }
        }


        echo '</span></div>' . PHP_EOL;
       }
       ?>
       <input id="priceOrderTotalInit" type="hidden" name="priceOrderTotalInit" value="<?=$dataRes['price'][0];?>">
       <div class="orderTotalPrice">Order Total: <span>&#163;</span><input name="priceTotal" id="priceTotal" class="priceTotalInput" value="<?=$dataRes['price'][0];?>"></div>
      </div>
      <?php
      }
      ?>
					</div>     
    </div>
			</div>	
			<?php 
			if($orderEdit){
			?>
			<div class="itemBox flexbasis100proc ">
				<div class="itemBoxHeadDiv">Customer Details</div>
				<div class="itemBoxInputDiv">
					<div class="formInputDiv flexbasis40proc">
						<div class="label txA_l"><?=$dataRes['name'][1];?></div>
						<input name="name" class="formInput font12 wWFA" type="text" value="<?=$dataRes['name'][0];?>">
					</div>
					<div class="formInputDiv flexbasis28proc">
						<div class="label txA_l"><?=$dataRes['companyname'][1];?></div>
						<input name="companyname" class="formInput font12 w97pcent db" type="text" value="<?=$dataRes['companyname'][0];?>">
					</div>
					<div class="formInputDiv flexbasis28proc">
						<div for="phone" class="label txA_l"><?=$dataRes['phone'][1];?></div>
						<input name="phone" class="formInput font12 wWFA" type="text" value="<?=$dataRes['phone'][0];?>" autocomplete="off">
					</div>
					<div class="formInputDiv flexbasis28proc">
						<div class="label dib txA_l w100"><?=$dataRes['email'][1];?></div>
						<input name="email" class="formInput font12 wWFA db" type="text" value="<?=$dataRes['email'][0];?>" autocomplete="off">
					</div>
				</div>
			</div>
			<div class="itemBox flexbasis50proc">
				<div class="itemBoxHeadDiv"><?=$prefix;?>'s Billing Address</div>
				<div class="itemBoxInputDiv">
					<div class="formInputDiv">
						<div for="address1" class="label txA_l"><?=$dataRes['address1'][1];?></div>
						<input name="address1" class="formInput font12" type="text" value="<?=$dataRes['address1'][0];?>">
					</div>
					<div class="formInputDiv">
						<div class="label txA_l"><?=$dataRes['address2'][1];?></div>
						<input name="address2" class="formInput font12" type="text" value="<?=$dataRes['address2'][0];?>">
					</div>
					<div class="formInputDiv flexbasis47proc">
						<div class="label dib txA_l"><?=$dataRes['town'][1];?></div>
						<input name="town" class="formInput font12" type="text" value="<?=$dataRes['town'][0];?>">
					</div>
					<div class="formInputDiv flexbasis28proc">
						<div class="label txA_l"><?=$dataRes['postcode'][1];?></div>
						<input name="postcode" class="formInput font12" type="text" value="<?=$dataRes['postcode'][0];?>">
					</div>
					<div class="formInputDiv flexbasis47proc">
						<div class="label txA_l"><?=$dataRes['country'][1];?></div>
						<select class="formInput font12 wWFA" name="country" autocomplete="off">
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
						<div class="label txA_l"><?=$dataRes['d_address1'][1];?></div>
						<input name="d_address1" class="formInput font12" type="text" value="<?=$dataRes['d_address1'][0];?>">
					</div>
					<div class="formInputDiv">
						<div class="label txA_l"><?=$dataRes['d_address2'][1];?></div>
						<input name="d_address2" class="formInput font12" type="text" value="<?=$dataRes['d_address2'][0];?>">
					</div>
					<div class="formInputDiv flexbasis47proc">
						<div class="label dib txA_l"><?=$dataRes['d_town'][1];?></div>
						<input name="d_town" class="formInput font12" type="text" value="<?=$dataRes['d_town'][0];?>">
					</div>
					<div class="formInputDiv flexbasis28proc">
						<div class="label txA_l"><?=$dataRes['d_postcode'][1];?></div>
						<input name="d_postcode" class="formInput font12 w97pcent db" type="text" value="<?=$dataRes['d_postcode'][0];?>">
					</div>
					<div class="formInputDiv flexbasis47proc">
						<div class="label txA_l"><?=$dataRes['d_country'][1];?></div>
						<select class="formInput font12 wWFA" name="d_country">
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
			<?php
			}
			else
			{
			?>
			<div class="itemBox flexbasis32proc ">
				<div class="itemBoxHeadDiv">Customer Details</div>
				<div class="itemBoxInputDiv">
					<?php
     echo $dataRes['name'][0]."<br>";
					if(!empty($dataRes['companyname'][0])){echo $dataRes['companyname'][0]."<br>";}
					echo $dataRes['email'][0]."<br>";
					echo $dataRes['phone'][0];
					?>
				</div>
			</div>
			<div class="itemBox flexbasis32proc ">
				<div class="itemBoxHeadDiv">Order Contact Details</div>
				<div class="itemBoxInputDiv">
					<?php
					if(!empty($dataRes['address1'][0])){echo $dataRes['address1'][0]."<br>";}
					if(!empty($dataRes['address2'][0])){echo $dataRes['address2'][0]."<br>";}
					if(!empty($dataRes['town'][0])){echo $dataRes['town'][0]."<br>";}
					if(!empty($dataRes['county'][0])){echo $dataRes['county'][0]."<br>";}
					if(!empty($dataRes['country'][0])){echo $dataRes['country'][0]."<br>";}
					if(!empty($dataRes['postcode'][0])){echo $dataRes['postcode'][0]."<br>";}
					?>
				</div>
			</div>		
			<div class="itemBox flexbasis32proc">
				<div class="itemBoxHeadDiv">Billing Details</div>
				<div class="itemBoxInputDiv">
					<?php
					if(!empty($dataRes['d_address1'][0])){echo $dataRes['d_address1'][0]."<br>";}
					if(!empty($dataRes['d_address2'][0])){echo $dataRes['d_address2'][0]."<br>";}
					if(!empty($dataRes['d_town'][0])){echo $dataRes['d_town'][0]."<br>";}
					if(!empty($dataRes['d_county'][0])){echo $dataRes['d_county'][0]."<br>";}
					if(!empty($dataRes['d_country'][0])){echo $dataRes['d_country'][0]."<br>";}
					if(!empty($dataRes['d_postcode'][0])){echo $dataRes['d_postcode'][0]."<br>";}
					?>		
				</div>
			</div>					
			<?php
			}
			?>

			
	</div>
 </div>
	<div class="mainCanvasBottom">
  <input type="hidden" name="randkey" value="<?=$randKey;?>">  
  <input type="hidden" name="checkSum" value="<?=$checkSum;?>">  
		<input type="hidden" name="uniqueID" value="<?=$id_item;?>">
		<input type="hidden" id="cmd" name="cmd" value="<?=$cmdVar;?>">
		<input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
		<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
		<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
  <input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
		<input id="returnURL" type="hidden" name="returnURL" value="<?=$ref;?>">	
  <input id="saveData" type="button" value="Save" class="btn btnGreen dn">
  <?php 
  if($orderStatus=='QUOTE'){?><input id="saveDataEmail" type="button" value="Save & Email Quote" class="btn btnGreen dn"><?php } 
  else { ?>
		<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
  <?php } ?>
  <?php if(!$orderEdit){?><a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php?id_invoice=<?=$dataRes['orderno'][0];?>&ref=<?=$ref;?>"><input type="button" value="Edit Order" class="btOrdEdit cp"></a><?php }?>
  <?php if($dataRes['pay'][0]=="N" && 1==32){?><input id="sendLinkPay<?=$dataRes['orderno'][0];?>" type="button" value="Send Link to Pay" class="btOrdPay cp"><?php }?>
		<?php /*<input id="duplicateOrder<?=$dataRes['orderno'][0];?>" type="button" value="Duplicate Order" class="btOrdDuplicate cp">				*/?>
	</div>
</form>