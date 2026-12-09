<?php 
include("static/settings.php");
$includeJS=["product.js"];
$token=$_REQUEST['token'];
$orderData=rettieveOrderNewInfo(0,$token);
printR($orderData);
$returnOrderURL=$pathslash."orderPayment.php?id=".$orderData['id_invoice']."&secure=".encrypt_id(intval($orderData['id_invoice']));
header("Location: ".$returnOrderURL);
exit;           