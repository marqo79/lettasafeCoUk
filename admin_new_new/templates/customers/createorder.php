<?php
foreach($_REQUEST as $m => $t){$$t=@$_REQUEST[$t];echo $$t;}
$prefix="Customer";
$countries=getCountries();
$fileSystem_ITEM="customers";	
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/createorder.php";
?>
<div class="view_canvas">
 <div class="viev_canvasTopDiv"><div class="viev_canvas_Header">Create New Order</div></div>
 <div class="mainStructureView">
  
  <form id="actionForm" method="POST">
   <input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
   <input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
   <input id="returnURL" type="hidden" name="returnURL" value="<?=$returnURL;?>">	
   <input id="cid" name="cid" type="hidden" value="">
  </form>
  <?php if(!empty($_SESSION['adminorder']['cid'])){
  $cid=$_SESSION['adminorder']['cid'];
  $custData = new Customer($cid);
  $aDetails=['Account Type: '.$custData->getCustomerAccType(),'Discount%: '.$custData->getCustomerDiscount(),'Internal ID: '.$custData->getCustomerKevinID()];
  $aDetails=array_filter($aDetails);
  $custName=[$custData->getCustomerTitle(),$custData->getCustomerFName(),$custData->getCustomerSName()];
  $custName=array_filter($custName);
  $custContact=[$custData->getCustomerCompany(),$custData->getCustomerEmail(),$custData->getCustomerPhone()];
  $custContact= array_filter($custContact);
  $billingAddress=[$custData->getCustomerAddr1(),$custData->getCustomerAddr2(),$custData->getCustomerTown(),$custData->getCustomerCounty(),$custData->getCustomerCountry(),$custData->getCustomerPCode()];
  $billingAddress= array_filter($billingAddress);
  $deliveryAddress=[$custData->getCustomerDAddr1(),$custData->getCustomerDAddr2(),$custData->getCustomerDTown(),$custData->getCustomerDCounty(),$custData->getCustomerDCountry(),$custData->getCustomerDPCode()];
  $deliveryAddress= array_filter($deliveryAddress);
  ?>
  <div class="bt_adminCustomer cp" id="addCustomer" data-url="<?=$pathAdminSlash;?>o/customers/abcview.php">Change Customer</div>
  <div class="notabsDataCanvas">
   <div class="itemBox flexbasis24proc">
    <div class="itemBoxHeadDiv">Account Details</div>
    <div id="a_details" class="font13 p5px"><?=implode("<br>", $aDetails);?></div>
   </div>   
   <div class="itemBox flexbasis24proc">
    <div class="itemBoxHeadDiv">Customer Details</div>
    <div id="c_details" class="font13 p5px"><?=implode(" ",$custName).'<br>'.implode("<br>",$custContact);?></div>
   </div>
   <div class="itemBox flexbasis24proc">
    <div class="itemBoxHeadDiv">Billing Address</div>
    <div id="b_address" class="font13 p5px"><?=implode("<br>", $billingAddress);?></div>
   </div>
   <div class="itemBox flexbasis24proc">
    <div class="itemBoxHeadDiv">Delivery Address</div>
    <div id="d_address" class="font13 p5px"><?=implode("<br>", $deliveryAddress);?></div>
   </div>
  </div>
  <?php }
  else{ ?>
   <div class="bt_adminCustomer cp" id="addCustomer" data-url="<?=$pathAdminSlash;?>o/customers/abcview.php">Add Customer</div>
  <?php
  }
  ?>
  <div class="bt_adminAddProd cp" id="addProduct" data-url="<?=$pathAdminSlash;?>o/products/abcview.php">Add Product</div>
  <?php
  if(!empty($_SESSION['adminorder']['cart'])){
   $cartID=$_SESSION['adminorder']['cart'];
   if($cartID>0)
   {
    ?>
    <form method="post" id="orderData" action="<?=$pathslash;?>sendData.php">
    <?php
    $cartItems=retrieveBasketWithUpSell($cartID);
    if($cartItems["lines"]!="" && count($cartItems["lines"])>0)
    {
     $editBasket="Y";
     include($document_root.$templateSetPath."includes/basketContent.php");			
     ?>
     <input type="hidden" name="cmd" value="paymentProcessAdmin">
     <input type="hidden" name="returnURL" value="<?=$pathAdminSlash;?>orders/view.php">
     <input type="hidden" id="robots" name="robots" value="">
     <div class="formFieldsButton"><input id="bt_createAdminOrder" type="button" value="Create Order" class="btn m10px"></div>
     <?php
    }
    ?>
    </form>
    <?php    
   }
  }
  ?>
 </div>
 
</div>
<div class="mainCanvasBottom">
	<div class="naviBottom">

	</div>
</div>
