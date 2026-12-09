<?php
foreach($_REQUEST as $m => $t){$$m=$t;}
printR($_REQUEST);
if($id==decrypt_id($secure))
{//ok
 $sql  = "SELECT id_oe, date, inv_data, additional_info, price, vat, name, address, city, country, postcode, dname, daddress, dcity, dcountry, dpostcode, productID, companyname, dcompanyname, address2, daddress2, 
phone, dphone, email, pay, productprice, productinfo,process,note,delivered FROM ordersNEW where id_invoice=".$id;
 $orderData=get1Record($sql);
 echo $gatewayVendor;
 $amount = round(floatval($orderData["price"]), 2) * 100;
 $transactionUnique=$id;
 include($document_root."gateways/".$gatewayVendor."/gatewaySettings.php");   
 $gatewayData=$gateway[$gatewayVendor][$gatewayMode];
 $req=$gatewayData["const"];
 foreach($gatewayData["vars"] as $t)
 {
  $req[$t]=$$t;
 }
 $req[$gatewayData["hash"]]=createSignature($req, $gatewayData["key"]); 
printR($req);
exit;
}
else
{//checksum failed
 
}


