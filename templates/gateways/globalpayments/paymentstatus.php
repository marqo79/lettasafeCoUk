<?php
$raw=file_get_contents('php://input');
$logLine= "==== ".
        date('Y-m-d H:i:s').
        " ====\n". 
        "IP: ".($_SERVER['REMOTE_ADDR'] ?? '')."\n". 
        "GET: ".json_encode($_GET)."\n". 
        "RAW:\n".$raw."\n\n"; 
file_put_contents(__DIR__.'/gp_log.txt',$logLine,FILE_APPEND); 

$data=json_decode($raw,true);


if(!is_array($data)){
	return;
}

$transactionId=$data['id'] ?? '';
$status=$data['status'] ?? '';
$reference=$data['reference'] ?? '';
$amount=$data['amount'] ?? '';
$currency=$data['currency'] ?? '';
$paymentResult=$data['payment_method']['result'] ?? '';
$paymentMessage=$data['payment_method']['message'] ?? '';
$threeDSResult=$data['payment_method']['authentication']['three_ds']['value_result'] ?? '';
$linkId=$data['link_data']['id'] ?? '';
$actionType=$data['action']['type'] ?? '';
$actionResult=$data['action']['result_code'] ?? '';

if($transactionId===''){
	return;
}

//$orderId=$orderID;
$orderId=(int)($orderID ?? 0);

if($orderId<=0 && $reference!==''){
	preg_match('/(\d+)/',$reference,$m);
	$orderId=(int)($m[1] ?? 0);
}

if($orderId<=0){
	return;
}

$postReport=mysqli_real_escape_string($pDB,$raw);

$gatewayResponse=trim(
	($status!=='' ? $status : '')
	.($paymentResult!=='' ? ' | '.$paymentResult : '')
	.($paymentMessage!=='' ? ' | '.$paymentMessage : '')
	.($transactionId!=='' ? ' | '.$transactionId : '')
);
$gatewayResponse=mysqli_real_escape_string($pDB,$gatewayResponse);

if($status==='CAPTURED'){
	$sql="UPDATE ordersNEW SET pay='Y', post_raport='".$postReport."',gateway_response='".$gatewayResponse."', token='',validToken='' WHERE id_invoice='".$orderId."'";
}else{
	$sql="UPDATE ordersNEW SET post_raport='".$postReport."',gateway_response='".$gatewayResponse."', token='',validToken='' WHERE id_invoice='".$orderId."'";
}

mysqli_query($pDB,$sql);