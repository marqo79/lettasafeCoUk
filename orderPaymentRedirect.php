<?php
require_once __DIR__ . '/static/local-config.php';
include("static/settings.php");
$safeOrderID=(int)($_GET['id'] ?? 0);
$mode='TEST';
$orderData=new Order($safeOrderID,0,0);
$priceToPay=$orderData->getOrderPrice();
if($priceToPay<=0){exit('No order id');}
// tu pobierasz order z bazy:
$orderAmountMinor=$priceToPay*100; // np. 10.00 GBP = "1000"
$orderCurrency='GBP';
$orderReference='Lettasafe-Order:'.$safeOrderID;

$appId=lettaSafeConfig('LETTASAFE_GP_LEGACY_APP_ID');
$appKey=lettaSafeConfig('LETTASAFE_GP_LEGACY_APP_KEY');
$accountName=lettaSafeConfig('LETTASAFE_GP_LEGACY_ACCOUNT');

$nonce=bin2hex(random_bytes(16));
$secret=hash('sha512',$nonce.'.'.$appKey);

// 1. token
$tokenPayload=[
	'app_id'=>$appId,
	'nonce'=>$nonce,
	'secret'=>$secret,
	'grant_type'=>'client_credentials',
];
if($mode=='TEST'){$ch=curl_init('https://apis.sandbox.globalpay.com/ucp/accesstoken');}
if($mode=='LIVE'){$ch=curl_init('https://apis.globalpay.com/ucp/accesstoken');}
curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
curl_setopt($ch,CURLOPT_POST,true);
curl_setopt($ch,CURLOPT_HTTPHEADER,[
	'Accept: application/json',
	'Content-Type: application/json',
	'X-GP-Version: 2020-12-22',
]);
curl_setopt($ch,CURLOPT_POSTFIELDS,json_encode($tokenPayload,JSON_UNESCAPED_SLASHES));
$tokenRaw=curl_exec($ch);
$tokenHttp=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);
if(curl_errno($ch)){exit('Token cURL error: '.curl_error($ch));}
curl_close($ch);

$tokenData=json_decode($tokenRaw,true);
$accessToken=$tokenData['token'] ?? $tokenData['access_token'] ?? '';
if($tokenHttp<200 || $tokenHttp>=300 || $accessToken===''){
	exit('Token error: '.$tokenRaw);
}

// 2. hpp link
$returnUrl='https://twojadomena.pl/gp_return.php?order_id='.$orderId;
$statusUrl='https://twojadomena.pl/gp_status.php?order_id='.$orderId;

$linkPayload=[
	'account_name'=>$accountName,
	'type'=>'HOSTED_PAYMENT_PAGE',
	'name'=>'Order payment',
	'description'=>'Order '.$orderReference,
	'reference'=>'link-'.$orderReference.'-'.time(),
	'order'=>[
		'amount'=>$orderAmountMinor,
		'currency'=>$orderCurrency,
		'reference'=>$orderReference,
		'transaction_configuration'=>[
			'channel'=>'CNP',
			'country'=>'GB',
			'capture_mode'=>'AUTO',
			'allowed_payment_methods'=>['CARD'],
		],
		'payment_method_configuration'=>[
			'authentications'=>[
				'preference'=>'CHALLENGE_PREFERRED',
			],
		],
	],
	'notifications'=>[
		'return_url'=>$returnUrl,
		'status_url'=>$statusUrl,
	],
];

if($mode=='TEST'){$ch=curl_init('https://apis.sandbox.globalpay.com/ucp/links');}
if($mode=='LIVE'){$ch=curl_init('https://apis.globalpay.com/ucp/links');}
curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
curl_setopt($ch,CURLOPT_POST,true);
curl_setopt($ch,CURLOPT_HTTPHEADER,[
	'Accept: application/json',
	'Content-Type: application/json',
	'x-gp-version: 2021-03-22',
	'Authorization: Bearer '.$accessToken,
]);
curl_setopt($ch,CURLOPT_POSTFIELDS,json_encode($linkPayload,JSON_UNESCAPED_SLASHES));
$linkRaw=curl_exec($ch);
$linkHttp=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);
if(curl_errno($ch)){exit('Link cURL error: '.curl_error($ch));}
curl_close($ch);

$linkData=json_decode($linkRaw,true);
$hppUrl=$linkData['url'] ?? '';
if($linkHttp<200 || $linkHttp>=300 || $hppUrl===''){
	exit('HPP link error: '.$linkRaw);
}

// 3. redirect klienta
header('Location: '.$hppUrl,true,302);
exit;