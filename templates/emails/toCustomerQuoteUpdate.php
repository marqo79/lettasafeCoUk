<?php
include($_SERVER['DOCUMENT_ROOT'] . '/static/settings.php');
$orderID = (int) ($_REQUEST['orderID'] ?? 0);
$tokenLong = $_REQUEST['token'] ?? '';
$tokenLong = is_string($tokenLong) && strlen($tokenLong) === 64 ? $tokenLong : '';
$tokenlink=$pathslash."paymentlink.php?token=".$tokenLong;
if(!empty($tokenLong)) {
 $token=substr($tokenLong, 0, 32);
 $emailHash=substr($tokenLong, 32, 32);
 include($document_root."static/sql/sql_orders.php");
 include($document_root."static/sql/sql_products.php");
 include($document_root."templates/emails/includes/emailTop.php");
 include($document_root."routines/classProduct.php"); 
 include($document_root."routines/classOrder.php"); 
 //echo $token;//exit;
 $orderDataClass=new Order("",0,$tokenLong);

 if(!$orderDataClass->isEmpty())
 {
  $orderData = [];
  $orderData['id_invoice']       = $orderDataClass->getOrderID();
  $orderData['date']             = $orderDataClass->getOrderDate();
  $orderData['order_date']       = $orderDataClass->getOrderOrderDate();
  $orderData['inv_data']         = $orderDataClass->getOrderInvData();
  $orderData['additional_info']  = $orderDataClass->getOrderAdditionalInfo();
  $orderData['price']            = $orderDataClass->getOrderPrice();
  $orderData['vat']              = $orderDataClass->getOrderVat();
  $orderData['email']            = $orderDataClass->getOrderEmail();
  $orderData['name']             = $orderDataClass->getOrderName();
  $orderData['companyname']      = $orderDataClass->getOrderCompanyname();
  $orderData['phone']            = $orderDataClass->getOrderPhone();
  $orderData['address']          = $orderDataClass->getOrderAddress();
  $orderData['address2']         = $orderDataClass->getOrderAddress2();
  $orderData['city']             = $orderDataClass->getOrderCity();
  $orderData['country']          = $orderDataClass->getOrderCountry();
  $orderData['postcode']         = $orderDataClass->getOrderPostcode();
  $orderData['dname']            = $orderDataClass->getOrderDname();
  $orderData['dcompanyname']     = $orderDataClass->getOrderDcompanyname();
  $orderData['dphone']           = $orderDataClass->getOrderDphone();
  $orderData['daddress']         = $orderDataClass->getOrderDaddress();
  $orderData['daddress2']        = $orderDataClass->getOrderDaddress2();
  $orderData['dcity']            = $orderDataClass->getOrderDcity();
  $orderData['dcountry']         = $orderDataClass->getOrderDcountry();
  $orderData['dpostcode']        = $orderDataClass->getOrderDpostcode();
  $orderData['productID']        = $orderDataClass->getOrderProductID();
  $orderData['pay']              = $orderDataClass->getOrderPay();
  $orderData['productprice']     = $orderDataClass->getOrderProductprice();
  $orderData['productinfo']      = $orderDataClass->getOrderProductinfo();
  $orderData['delivered']        = $orderDataClass->getOrderDelivered();
  $orderData['post_raport']      = $orderDataClass->getOrderPostRaport();
  $orderData['noteAdmin']        = $orderDataClass->getOrderNoteAdmin();
  $orderData['process']          = $orderDataClass->getOrderProcess();
  //$orderData['oe_status']        = $orderDataClass->getOrderOeStatus();
  //$orderData['order_option']     = $orderDataClass->getOrderOrderOption();
  $orderData['contacted']        = $orderDataClass->getOrderContacted();
  $orderData['typecontact']      = $orderDataClass->getOrderTypecontact();
  $orderData['question']         = $orderDataClass->getOrderQuestion();
  //$orderData['order_orygin']     = $orderDataClass->getOrderOrderOrygin();
  $orderData['optCanDelete']     = $orderDataClass->getOrderOptCanDelete();
  $orderData['token']            = $orderDataClass->getOrderToken();
  $orderData['validToken']       = $orderDataClass->getOrderValidToken();  
  $customerDetails=array_values(array_filter([$orderData['name'],$orderData['email'],!empty($orderData['phone']) ? 'tel:' . $orderData['phone'] : '']));
  $billingDetails=array_values(array_filter([$orderData['companyname'],!empty($orderData['phone']) ? 'tel:' . $orderData['phone'] : '',$orderData['address'],$orderData['address2'],$orderData['city'],$orderData['postcode'],$orderData['country']]));
  $deliveryDetails=array_values(array_filter([$orderData['dcompanyname'],!empty($orderData['dphone']) ? 'tel:' . $orderData['phone'] : '',$orderData['daddress'],$orderData['daddress2'],$orderData['dcity'],$orderData['dpostcode'],$orderData['dcountry']]));
  $xfOptions=[];
  $xfOptions=$orderData['inv_data'];
  $safeOrderID = mysqli_real_escape_string($pDB, $orderData['id_invoice']);
  $paymentStatus = ($orderData['pay'] === 'Y') ? 'PAID' : 'NOT PAID';
  if($orderData['pay'] !== 'Y'){$payStatus = "Order ID: ".$orderData['id_invoice']."$safeOrderID is NOT PAID<br>Please try again or contact us for more details or to pay with another method.";$showFormToPay=true;}
  else{$payStatus="Order ID: $safeOrderID is PAID<br>Thank you.";$showFormToPay=false;}
  $product= new Product($orderData['productID'],""); 
  
  $priceTxt="";
  $sellerDetailsTxt=implode("<br>",$clearedGenData);
  $customerDetailsTxt=implode("<br>",$customerDetails);
  $billingDetailsTxt=implode("<br>",$billingDetails);
  $deliveryDetailsTxt=implode("<br>",$deliveryDetails);
  $orderDatePlaced=date('Y-m-d H:i', $orderData['date']);
  $orderTotalTxt=$currSymbol.$orderData['price'];
  $prodImg=$pathslash.$pathToShopimages.$fileUploadSetting["products"]["subfolders"]["normal"]["path"].$product->getProductImages();
  $productName=$product->getProductName();
  $productCode=$product->getProductCode();
  $selectedOptions = "";  

  if(!empty($xfOptions)){
   foreach ($xfOptions as $category => $options) {
    $selectedOptions.='<tr><td style="padding: 5px 0px 0px 40px;">' . htmlspecialchars($category) . ':</td></tr>';
    foreach ($options as $label => $details) {
     foreach ($details as $idKey => $values) {
      $ueVal = !empty($values[1]) ? '[' . $values[1] . ']' : '';
      $price = (float)($values[0] ?? 0);
      $priceTxt=' (' .$currSymbol. number_format($price, 2) . ')';
      $selectedOptions.='<tr><td style="padding: 5px 0px 0px 60px;">' . htmlspecialchars($label) .' '.$ueVal. $priceTxt.'</td></tr>';
     }
     $selectedOptions.='</span></td></tr>' . PHP_EOL;
    }
   }   
   $selectedOptions.='<tr><td style="border-top: 1px solid #ccc;padding: 6px;font-weight: bold;text-align: right;margin: 10px;">Order Total: <span style="font-size:15px;">'.$orderTotalTxt.'</span></td><tr>';
  }
  echo <<<HTML
  <table cellpadding="0" cellspacing="0" border="0" width="100%">
   <tr>
    <td align="center" style="width:100%">
     <h1 style="padding: 10px 0 0 0; font-size: 24px;">Your Order No: {$safeOrderID}</h1>
     <h2>Thank you for your business.</h2>
     <table cellspacing="0" cellpadding="10" class="ptop10px">
      <tr>
       <td align="center"><a class="btEmail" href="{$tokenlink}">Click to Pay</a></td>
      </tr>
      <tr>
       <td><a href="{$tokenlink}">{$tokenlink}</a></td>
      </tr>					
      <tr>
       <td>
     Alternatively, copy and paste the link text into your browser's address bar.<br><br>
     This token will expire after 20 minutes.
     <br><br>			
     If you experience any problems or you haven't requested any link to pay, please call us immediately on {$generalData['telephone']}.
       </td>
     </table> 
    </td>
   </tr>
   <tr>
    <td align="center" style="width:100%">
     <h2>Find link to make a payment<br></h2>

    </td>
   </tr>      
   <tr>
    <td>
     <table width="100%">
      <tr>
       <td width="50%">{$sellerDetailsTxt}</td>
       <td width="50%" style="text-align:right;">
        <p>
        <strong style="border:1px solid #000; padding:2px 6px; display:inline-block;">{$paymentStatus}</strong><br>
        <strong>Order Number:</strong> {$safeOrderID}<br>
        <strong>Date:</strong> {$orderDatePlaced}<br>
        <strong>Order Total:</strong> {$orderTotalTxt}</p>
       </td>
      </tr>
     </table>
    </td>
   </tr>
   <tr>
    <td>
     <table>
      <tr>
       <td><img src="{$prodImg}" alt="{$productName}" width="100%" style="max-width:500px; border:1px solid #ccc;"></td>
       <td style="padding-left:10px">
        <table>
         <tr>
          <td style="font-size: 16px;"><strong>You have Selected:</strong></td>
         </tr>     
         <tr>
          <td style="padding-left: 20px;font-size: 14px;"><strong>{$productName} ({$orderData['productprice']})</strong></td>
         </tr>
         {$selectedOptions}
        </table>
       </td> 
      </tr>
     </table>
    </td>
   </tr>
   <tr>
    <td>
     <table style="width:100%;padding-top:10px;">
      <tr>
       <td style="width:30%" valign="top">
        <table><tr><td style="font-weight: bold;text-decoration: underline;">Customer Details</td></tr><tr><td>{$customerDetailsTxt}</td></tr></table>
       </td>
       <td style="width:30%" valign="top">
        <table><tr><td style="font-weight: bold;text-decoration: underline;">Invoice Details</td></tr><tr><td>{$billingDetailsTxt}</td></tr></table>
       </td>
       <td style="width:30%" valign="top">
        <table><tr><td style="font-weight: bold;text-decoration: underline;">Delivery Details</td></tr><tr><td>{$deliveryDetailsTxt}</td></tr></table>
       </td>
      </tr>
     </table>
    </td>
   </tr>         
  </table>
  HTML;
  include($document_root."templates/emails/includes/emailFooter.php");     
 }
 else
 {
  echo "Order not found or empty.";
 }
}