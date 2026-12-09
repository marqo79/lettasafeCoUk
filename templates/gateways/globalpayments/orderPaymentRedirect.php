<?php
require_once __DIR__ . '/../../../static/local-config.php';
$endpointtoken='https://apis.globalpay.com/ucp/accesstoken';   
$endpointpay='https://apis.globalpay.com/ucp/links';   
$appId=lettaSafeConfig('LETTASAFE_GP_APP_ID');
$appKey=lettaSafeConfig('LETTASAFE_GP_APP_KEY');
$accountName=lettaSafeConfig('LETTASAFE_GP_ACCOUNT');
/*----------------*/
include($_SERVER['DOCUMENT_ROOT']."/static/dbconnect.php");
include($_SERVER['DOCUMENT_ROOT']."/static/sql/sql_orders.php");
include($_SERVER['DOCUMENT_ROOT']."/routines/classOrder.php");

$safeOrderID=(int)($_GET['id'] ?? 0);

$orderData=new Order($safeOrderID,0,0);
$priceToPay=$orderData->getOrderPrice();
$custEmail=$orderData->getOrderEmail();
if($custEmail=='kevin@lettasafe.co.uk'){$priceToPay=1;}
if($safeOrderID<=0 || $priceToPay<=0){exit('No order id');}

$orderAmountMinor=(string)round($priceToPay*100);
$orderCurrency='GBP';
$orderReference=(string)$safeOrderID;

$nonce=bin2hex(random_bytes(16));
$secret=hash('sha512',$nonce.$appKey);

$tokenPayload=[
    'app_id'=>$appId,
    'nonce'=>$nonce,
    'secret'=>$secret,
    'grant_type'=>'client_credentials',
];

$ch=curl_init($endpointtoken);
curl_setopt($ch,CURLOPT_RETURNTRANSFER,true);
curl_setopt($ch,CURLOPT_POST,true);
curl_setopt($ch,CURLOPT_HTTPHEADER,[
    'Accept: application/json',
    'Content-Type: application/json',
    'Accept-Encoding: identity',
    'X-GP-Version: 2021-03-22',
]);
curl_setopt($ch,CURLOPT_POSTFIELDS,json_encode($tokenPayload,JSON_UNESCAPED_SLASHES));

$tokenRaw=curl_exec($ch);
$tokenHttp=(int)curl_getinfo($ch,CURLINFO_HTTP_CODE);

if(curl_errno($ch)){exit('Token cURL error: '.curl_error($ch));}

curl_close($ch);

$tokenData=json_decode($tokenRaw,true);
$accessToken=$tokenData['token'] ?? '';
//echo $accessToken;

if($tokenHttp<200 || $tokenHttp>=300 || $accessToken===''){
    header('Content-Type: text/plain; charset=utf-8');
    echo "Token HTTP: ".$tokenHttp."\n\n";
    echo "Token raw:\n".$tokenRaw;
    exit;
}

$returnUrl='https://www.lettasafe.co.uk/payment-complete.php?order_id='.$safeOrderID;
$statusUrl='https://www.lettasafe.co.uk/templates/gateways/globalpayments/paymentstatus.php?order_id='.$safeOrderID;

$linkPayload=[
    'account_name'=>$accountName,
    'type'=>'HOSTED_PAYMENT_PAGE',
    'name'=>'Lettasafe Order',
    'description'=>'Lettasafe Order '.$orderReference,
    'reference'=>'ORDER'.$orderReference,
    'payer'=>[
        'language'=> 'en',
        'email'=> $custEmail,
    ],    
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

$chp=curl_init($endpointpay);
curl_setopt($chp,CURLOPT_RETURNTRANSFER,true);
curl_setopt($chp,CURLOPT_POST,true);
curl_setopt($chp,CURLOPT_HTTPHEADER,[
    'Accept: application/json',
    'Content-Type: application/json',
    'Accept-Encoding: identity',
    'x-gp-version: 2021-03-22',
    'Authorization: Bearer '.$accessToken,
]);
curl_setopt($chp,CURLOPT_POSTFIELDS,json_encode($linkPayload,JSON_UNESCAPED_SLASHES));
$linkRaw=curl_exec($chp);
$linkHttp=(int)curl_getinfo($chp,CURLINFO_HTTP_CODE);

if(curl_errno($chp)){exit('Link cURL error: '.curl_error($chp));}

curl_close($chp);
$linkData=json_decode($linkRaw,true);
$hppUrl=$linkData['url'] ?? '';

if($linkHttp<200 || $linkHttp>=300 || $hppUrl===''){
    header('Content-Type: text/plain; charset=utf-8');
    echo "HPP link HTTP: ".$linkHttp."\n\n";
    echo "HPP raw:\n".$linkRaw;
    exit;
}

header('Location: '.$hppUrl,true,302);
exit;

