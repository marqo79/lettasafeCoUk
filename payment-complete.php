<?php
include("static/settings.php");
include($document_root."static/dbconnect.php");
include($document_root."static/sql/sql_orders.php");
include($document_root."static/sql/sql_products.php");
include($document_root."routines/classProduct.php");
include($document_root."routines/classOrder.php");
$thisTemplate="payment-complete.php";

$orderID=(int)($_GET['order_id'] ?? 0);
//$gateway=$_GET['gateway'] ?? '';

if($orderID>0){
    $orderData=new Order($orderID,0,0);
    $gateway=$orderData->getOrderGateway();
    switch($gateway)
    {
        case 'globalpayments':
        {
            include($document_root."templates/gateways/globalpayments/paymentstatus.php");
            break;
        }
    }
}

$includeJS=["print.js"];

include(__DIR__.'/templates/includes/render-page.php');