<?php
$id = filter_input(INPUT_GET, 'id', FILTER_VALIDATE_INT);

$secureRaw = filter_input(INPUT_GET, 'secure', FILTER_UNSAFE_RAW); // get raw input
$secure = htmlspecialchars(strip_tags($secureRaw), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');

include($document_root."static/sql/sql_orders.php"); 
include($document_root."routines/classOrder.php"); 

if(!empty($id) && !empty($secure))
{//both not empty
 if($id==decrypt_id($secure))
 {//all ok
     //echo $id;
  $safeOrderID = mysqli_real_escape_string($pDB, $id);
  //echo $safeOrderID;
  $orderData=new Order($safeOrderID,0,0);
  $priceToPay=$orderData->getOrderPrice();
  $amount = round(floatval($orderData->getOrderPrice()), 2) * 100;
//  /echo $amount;
  if($gatewayMode==="TEST"){$amount=200;}
  $transactionUnique=$id;
  include($document_root."templates/gateways/".$gatewayVendor."/gatewaySettings.php");   
  $gatewayData=$gateway[$gatewayVendor][$gatewayMode];
  $req=$gatewayData["const"];
  foreach($gatewayData["vars"] as $t){$req[$t]=$$t;}
  $req[$gatewayData["hash"]]=createSignature($req, $gatewayData["key"]); 
  echo '<form id="automaticForm" name="automaticForm" method="POST" action="'.$gatewayData["postURL"].'">';
  foreach ($req as $field => $value) {
   echo '<input type="hidden" name="' . htmlspecialchars($field) . '" value="' . htmlspecialchars($value) . '">' . PHP_EOL;
  }
  /*
   * to enable change button to submit and submit33333
   */
  $html = <<<HTML
  <div class="valignb h500">
   <div class="dflexcol alitemsC">
    <div class="buyPrice">Total Price: <span>£</span><span class="priceTotal22">{$priceToPay}</span></div><br>
    <button type="button" id="erroraction">
     <img src="{$pathslash}{$imagesPath}bt_pay.png" alt="Pay Now" style="display: block;">
    </button>   
   </div>
  </div>
  HTML;
  echo $html; 
  echo '</form>';
  echo '<div id="errorpaymsg" class="errorpay">We are currently experiencing a technical issue with our card provider.<br>We will contact you shortly.<br><br>Sorry for the inconvenience.</div>'
  ?>
  <script>document.automaticForm.submiteeeeee();</script> 
  <?php
 }
 else
 {//not matching
  $payStatus="Incorrect Order ID.";
  echo <<<HTML
  <div class="valignb h500">
   <div class="dflexcol alitemsC">
    <div class="fnt15 fntBold">{$payStatus}</div>  
   </div>
  </div>
  HTML;   
 }
}
else
{//empty id or secure
 $payStatus="Invalid or missing order ID.";
 echo <<<HTML
 <div class="valignb h500">
  <div class="dflexcol alitemsC">
   <div class="fnt15 fntBold">{$payStatus}</div>  
  </div>
 </div>
 HTML;  
}