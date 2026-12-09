<?php
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	//print_r($_REQUEST);exit;	
	switch($cmd){
		case "saveItem":{
   if($randkey==decrypt_id($checkSum))
   {
    $recordArray=[];
    $recordArray[] = array("field"=>"company_name","value"=>$company_name,"type"=>"S");
    $recordArray[] = array("field"=>"firstname","value"=>$firstname,"type"=>"S");
    $recordArray[] = array("field"=>"surname","value"=>$surname,"type"=>"S");
    $recordArray[] = array("field"=>"address_line_1","value"=>$address_line_1,"type"=>"C");
    $recordArray[] = array("field"=>"address_line_2","value"=>$address_line_2,"type"=>"C");
    $recordArray[] = array("field"=>"town_city","value"=>$town_city,"type"=>"S");
    $recordArray[] = array("field"=>"county_state","value"=>$county_state,"type"=>"S");
    $recordArray[] = array("field"=>"postcode_zip","value"=>$postcode_zip,"type"=>"C");
    $recordArray[] = array("field"=>"country","value"=>$country,"type"=>"S");
    $recordArray[] = array("field"=>"telephone","value"=>$telephone,"type"=>"C");
    $recordArray[] = array("field"=>"phoneInt","value"=>$phoneInt,"type"=>"C");
    $recordArray[] = array("field"=>"email","value"=>$email,"type"=>"C");

    $recordArray[] = array("field"=>"e_senderEmail","value"=>$e_senderEmail,"type"=>"M");
    $recordArray[] = array("field"=>"e_senderName","value"=>$e_senderName,"type"=>"C");
    $recordArray[] = array("field"=>"e_Host","value"=>$e_Host,"type"=>"C");
    $recordArray[] = array("field"=>"e_SMTPAuth","value"=>$e_SMTPAuth,"type"=>"N");
    $recordArray[] = array("field"=>"e_Username","value"=>$e_Username,"type"=>"C");
    if(!empty($e_Password))
    {
     $secretKey = bin2hex(openssl_random_pseudo_bytes(32));
     $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length('aes-256-cbc'));

     $encrypted = openssl_encrypt($e_Password, 'aes-256-cbc', $secretKey, 0, $iv);
     $encoded = base64_encode($encrypted . '::' . base64_encode($iv));
     $recordArray[] = array("field"=>"e_Password","value"=>$encoded,"type"=>"C");
     $recordArray[] = array("field"=>"secretKey","value"=>$secretKey,"type"=>"C");
     $recordArray[] = array("field"=>"iv","value"=>$iv,"type"=>"C");
    }

    $recordArray[] = array("field"=>"e_SMTPSecure","value"=>$e_SMTPSecure,"type"=>"C");
    $recordArray[] = array("field"=>"e_Port","value"=>$e_Port,"type"=>"N");
    $recordArray[] = array("field"=>"e_isHTML","value"=>$e_isHTML,"type"=>"N");   

    $recordArray[] = array("field"=>"url","value"=>$url,"type"=>"C");
    $recordArray[] = array("field"=>"workHours","value"=>$workHours,"type"=>"C");
    $recordArray[] = array("field"=>"facebook","value"=>$facebook,"type"=>"C");
    $recordArray[] = array("field"=>"instagram","value"=>$instagram,"type"=>"C");
    $recordArray[] = array("field"=>"twitter","value"=>$twitter,"type"=>"C");
    $recordArray[] = array("field"=>"pintrest","value"=>$pintrest,"type"=>"C");
    $theTable="general";
    $whereClause="id_item=1";
    updateRecord($theTable,$whereClause,$recordArray,0);
    $msgArr=["reload"=>"Y","reloadafter"=>"N","returnURL"=>$returnURL,"notifHeader"=>"","notifMessage"=>"","firldsRed"=>"","closeStatus"=>"show"];
   }
   else
   {//!chsum
    $msgArr=["reload"=>"N","reloadafter"=>"Y","returnURL"=>$returnURL,"notifHeader"=>"Form Error","notifMessage"=>"Please refresh the page.","firldsRed"=>"","closeStatus"=>"show"];
   }
   echo json_encode($msgArr);	
   break;    
		}
	}
}
