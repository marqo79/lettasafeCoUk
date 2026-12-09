<?php
require_once __DIR__ . '/../../../static/local-config.php';
function createSignature(array $dataS, $key) 
{
 ksort($dataS);
 $ret = http_build_query($dataS, '', '&');

 $ret = str_replace(array('%0D%0A', '%0A%0D', '%0D'), '%0A', $ret);
 return hash('SHA512', $ret . $key);
}

$gateway["handepay"]["LIVE"]=
 [ 
   "const"=>
   [
    "merchantID"=>lettaSafeConfig('LETTASAFE_HANDEPAY_LIVE_MERCHANT_ID'),
    "action"=>"SALE",
    "type"=>1,
    "countryCode"=>826,
    "currencyCode" => 826,
    "orderRef"=>"Lettasafe Order",
    "callbackURL"=>$pathslash."templates/gateways/handepay/callbackProcessResult.php",
    "redirectURL"=>$pathslash."order-status.php",    
   ],
   "vars"=>["amount","transactionUnique",],
   "key"=>lettaSafeConfig('LETTASAFE_HANDEPAY_LIVE_KEY'),
   "hash"=>lettaSafeConfig('LETTASAFE_HANDEPAY_LIVE_HASH'),
   "lettasafeNotes"=>"", 
   "postURL"=>"https://payments.handepay.co.uk/paymentform/",  
 ];
$gateway["handepay"]["TEST"]=
 [ 
   "const"=>
   [
    "merchantID"=>lettaSafeConfig('LETTASAFE_HANDEPAY_TEST_MERCHANT_ID'),
    "action"=>"SALE",
    "type"=>1,
    "countryCode"=>826,
    "currencyCode" => 826,
    "orderRef"=>"Lettasafe Order",
    "callbackURL"=>$pathslash."gateways/handepay/callbackProcessResult.php",
    "redirectURL"=>$pathslash."order-status.php",  
   ],
   "vars"=>["amount","transactionUnique",],
   "key"=>lettaSafeConfig('LETTASAFE_HANDEPAY_TEST_KEY'),
   "hash"=>lettaSafeConfig('LETTASAFE_HANDEPAY_TEST_HASH'),
   "lettasafeNotes"=>"
      - card 4543059999999990<br> 
      - cvv 689<br>
      - expiry 12/22 <--december of current year<br>
      - 23 Rogerham<br>
      - Mansions<br>
      - 4578 Ermine Street<br>
      - Borehamwood<br>
      - WD54 8TH
      - price = 2",
   "postURL"=>"https://payments.handepay.co.uk/paymentform/",
 ];