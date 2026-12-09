<?php
include("static/settings.php");
foreach($_REQUEST as $m => $t){$$m=$t;}
//$robots=$_REQUEST['robots'];
$payment='GP';
//$payment='';
switch	($cmd)
{
 case "designToken":
 {
  $validate=[];
  $allFields=[];
  $checkEmail=filter_var(@$email, FILTER_VALIDATE_EMAIL);
  if($checkEmail)
  {
   $validate[]=["field"=>"email","value"=>$email];
  }
  else
  {
   $validate[]=["field"=>"email","value"=>""];
  }  
  $error_msg=validateForm($validate);
  if(count($error_msg)==0)
  {//all correct
   //$tokenLong=$token;
   if(strlen($tokenLong)=== 64)
   {//length ok
    $emailHash = substr($tokenLong, 32, 32);
    $emailToCheck=md5($email);
    if($emailHash===$emailToCheck)
    {//match
    //find order
     include($document_root."static/sql/sql_products.php");
     include($document_root."static/sql/sql_orders.php");
     include($document_root."routines/classProduct.php");
     include($document_root."routines/classOrder.php");
     $orderDataClass = new Order(0, $tokenLong, 0);
     //get prid
     $pid=$orderDataClass->getOrderProductID();
     
     $product= new Product($pid,"");
     $pcode=$product->getProductCode();
          

     $linkToProdDesign=create_product_link($product->getProductName(), $product->getProductCode());
     //echo $linkToProdDesign;
     $ctime=60*60*24;
     if(!isset($_COOKIE['tokendesign[token]'])){setcookie('tokendesign[token]', $tokenLong, time() + ($ctime), "/");}
     if(!isset($_COOKIE['tokendesign[pid]'])){setcookie('tokendesign[pid]', $pid, time() + ($ctime), "/");}
     if(!isset($_COOKIE['tokendesign[pcode]'])){setcookie('tokendesign[pcode]', $pcode, time() + ($ctime), "/");}     
     $msgArr=
     [
      "reload"=>"Y",
      "dataReload"=>"",
      "removerecordsIDs"=>[],
      "returnURL"=>$linkToProdDesign,
      "notifHeader"=>"",
      "notifMessage"=>"",
      "firldsRed"=>"",
      "closeStatus"=>"",
     ];	

    }
    else
    {//no match
     unsetCookie(['tokendesign[token]','tokendesign[pid]','tokendesign[pcode]']);
     $msgArr=
     [
      "reload"=>"N",
      "dataReload"=>"",
      "removerecordsIDs"=>[],
      "returnURL"=>"",
      "notifHeader"=>"Oooops. Something went wrong.",
      "notifMessage"=>"We cannot locate your order.",
      "firldsRed"=>"",
      "closeStatus"=>"show",
     ]; 
    }
   }   
   else
   {//too short
    unsetCookie(['tokendesign[token]','tokendesign[pid]','tokendesign[pcode]']);
    $msgArr=["reload"=>"N","dataReload"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];				
   }
  }
  else
  {
   unsetCookie(['tokendesign[token]','tokendesign[pid]','tokendesign[pcode]']);
   $msgArr=
   [
    "reload"=>"N",
    "dataReload"=>"",
    "removerecordsIDs"=>[],
    "returnURL"=>"",
    "notifHeader"=>"Form Error",
    "notifMessage"=>"Please enter required values.",
    "firldsRed"=>$error_msg,
    "closeStatus"=>"show",
   ];     
  }
  echo json_encode($msgArr);
  break;
 }
 case "submitQuote":
 case "submitBuy":
 {
  if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
  {
   $validate=[];
   $checkEmail=filter_var(@$email, FILTER_VALIDATE_EMAIL);
   if($tacAccept!='Y'){$validate[]=["field"=>"tacAccept","value"=>""];}
   if($checkEmail)
   {$validate[]=["field"=>"email","value"=>@$email];}
   else
   {
    $validate[]=["field"=>"email","value"=>""];
   }
   $validate[]=["field"=>"name","value"=>@$name];
   $validate[]=["field"=>"phone","value"=>@$phone];
   $validate[]=["field"=>"address","value"=>@$address];
   $validate[]=["field"=>"city","value"=>@$town];
   $validate[]=["field"=>"postcode","value"=>@$postcode];
   $validate[]=["field"=>"country","value"=>@$country];
   if($diffDelivery=='Y'){
    $validate[]=["field"=>"dname","value"=>@$dname];
    $validate[]=["field"=>"dphone","value"=>@$dphone];
    $validate[]=["field"=>"daddress","value"=>@$daddress];
    $validate[]=["field"=>"dcity","value"=>@$dtown];
    $validate[]=["field"=>"dpostcode","value"=>@$dpostcode];
    $validate[]=["field"=>"dcountry","value"=>@$dcountry];    
   }
   $error_msg=validateForm($validate);
   if(count($error_msg)==0 && empty($qstitle) && array_key_exists('qstitle', $_REQUEST) && isset($_REQUEST['qstitle']) && $_REQUEST['qstitle'] === '')
   {//allcorrect
    if($cmd==="submitQuote"){
     //$oe_status="ORDER";
     //$order_option="QUOTE PRICE";
     //$order_orygin="ONLINE"; 
     $orderStatus="QUOTE";
    }
    elseif($cmd==="submitBuy"){
     //$oe_status="ORDER";
     //$order_option="PURCHASE";
     //$order_orygin="ONLINE";     
     $orderStatus="PURCHASE";
    }
  
    $dane_serialize_res="";
    $divXFAr=[];
    $divXFAr = getSerialisedDataProd($prID);
    foreach($divXFAr as $m=>$t)
    {
     if(isset($xfname[$t["selector_efg"]]))
     {
      foreach($xfname[$t["selector_efg"]] as $mxf => $txf)
      {
       //printR($txf);
       $xfData = getAllXFforID($txf);
       $ue_value = $ue[$txf] ?? "";
       $dane_serialize[$t["name_efg"]][$xfData["name_ef"]][$txf] = array($xfData["price_ef"],$ue_value,$xfData["canbuy"]);
      }
     }
    }
    //printR($dane_serialize);
    $dane_serialize_res=addslashes(serialize($dane_serialize));
    
    $recordArray[] = array("field"=>"id_oe","value"=>0,"type"=>"N");
    $recordArray[] = array("field"=>"date","value"=>time(),"type"=>"N");
    $recordArray[] = array("field"=>"order_date","value"=>date('Y-m-d H:i:s', time()),"type"=>"C");
    $recordArray[] = array("field"=>"inv_data","value"=>$dane_serialize_res,"type"=>"S");
    if($cmd==="submitQuote"){
     $token = bin2hex(openssl_random_pseudo_bytes(16));
     $designToken=$token.md5($email_qs);
     $recordArray[] = array("field"=>"designToken","value"=>$designToken,"type"=>"C");    
    }
    //$recordArray[] = array("field"=>"additional_info","value"=>"","type"=>"S");
////Kevin IP    
 /*$targetIp = '86.168.219.37';
 $requestIp = $_SERVER['REMOTE_ADDR'] ?? '';
 if ($requestIp === $targetIp){$total_price=1;}*/
    $recordArray[] = array("field"=>"price","value"=>$total_price,"type"=>"D");
    $recordArray[] = array("field"=>"vat","value"=>0,"type"=>"D");

    $recordArray[] = array("field"=>"email","value"=>$email,"type"=>"M");
    $recordArray[] = array("field"=>"name","value"=>$name,"type"=>"S");

    $recordArray[] = array("field"=>"phone","value"=>$phone,"type"=>"S"); 
    $recordArray[] = array("field"=>"companyname","value"=>$companyname,"type"=>"S");   
    $recordArray[] = array("field"=>"address","value"=>$address,"type"=>"S");
    $recordArray[] = array("field"=>"address2","value"=>$address2,"type"=>"S");
    $recordArray[] = array("field"=>"city","value"=>$town,"type"=>"S");
    $recordArray[] = array("field"=>"country","value"=>$country,"type"=>"S");
    $recordArray[] = array("field"=>"postcode","value"=>strtoupper($postcode),"type"=>"S");

 //daddress
    if($diffDelivery=='Y'){
        $recordArray[] = array("field"=>"dname","value"=>$dname,"type"=>"S");
        $recordArray[] = array("field"=>"dphone","value"=>$dphone,"type"=>"S");   
        $recordArray[] = array("field"=>"dcompanyname","value"=>$dcompanyname,"type"=>"S");   
        $recordArray[] = array("field"=>"daddress","value"=>$daddress,"type"=>"S");
        $recordArray[] = array("field"=>"daddress2","value"=>$daddress2,"type"=>"S");
        $recordArray[] = array("field"=>"dcity","value"=>$dtown,"type"=>"S");
        $recordArray[] = array("field"=>"dcountry","value"=>$dcountry,"type"=>"S");
        $recordArray[] = array("field"=>"dpostcode","value"=>strtoupper($dpostcode),"type"=>"S");
    }
    else
    {
        //same if different delivery address
        $recordArray[] = array("field"=>"dname","value"=>$name,"type"=>"S");
        $recordArray[] = array("field"=>"dphone","value"=>$phone,"type"=>"S");   
        $recordArray[] = array("field"=>"dcompanyname","value"=>$companyname,"type"=>"S");   
        $recordArray[] = array("field"=>"daddress","value"=>$address,"type"=>"S");
        $recordArray[] = array("field"=>"daddress2","value"=>$address2,"type"=>"S");
        $recordArray[] = array("field"=>"dcity","value"=>$town,"type"=>"S");
        $recordArray[] = array("field"=>"dcountry","value"=>$country,"type"=>"S");
        $recordArray[] = array("field"=>"dpostcode","value"=>strtoupper($postcode),"type"=>"S");            
    }
    $recordArray[] = array("field"=>"productID","value"=>$prID,"type"=>"S");
    $recordArray[] = array("field"=>"productprice","value"=>$base_prod_price,"type"=>"S");

    //$recordArray[] = array("field"=>"oe_status","value"=>$oe_status,"type"=>"S");
    //$recordArray[] = array("field"=>"order_option","value"=>$order_option,"type"=>"S");
    //$recordArray[] = array("field"=>"order_orygin","value"=>$order_orygin,"type"=>"S");
    $recordArray[] = array("field"=>"orderStatus","value"=>$orderStatus,"type"=>"S");
    //$recordArray[] = array("field"=>"pay","value"=>"","type"=>"YN");
    //$recordArray[] = array("field"=>"delivered","value"=>"","type"=>"YN");
    //$recordArray[] = array("field"=>"process","value"=>"","type"=>"YN");
    //$recordArray[] = array("field"=>"contacted","value"=>"","type"=>"YN");

    $recordArray[] = array("field"=>"typecontact","value"=>$typecontact,"type"=>"S");
    //$recordArray[] = array("field"=>"noteAdmin","value"=>"","type"=>"S");
			    
    if(!empty($idOrder))
    {
     updateRecord("ordersNEW", "id_invoice=" . intval($idOrder),$recordArray,0);
    }
    else
    {
     $recordArray[] = array("field"=>"id_invoice","value"=>"","type"=>"E");
     $idrecOrder = insertRecord("ordersNEW", $recordArray, 0);
    }    
    if($cmd==="submitQuote"){
    $returnOrderURL=$pathslash."orderPayment.php?id=".$idrecOrder."&secure=".encrypt_id(intval($idrecOrder));
    if($payment=='GP'){$returnOrderURL=$pathslash."templates/gateways/globalpayments/orderPaymentRedirect.php?id=".$idrecOrder;}
    
     if(/*sendMailSMTPFromTemplate($email,$name,[],[],[],"toCustomerNewOrder",$idrecOrder,$idrecOrder,"") && */
        sendMailSMTPFromTemplate($generalData['e_senderEmail'],$generalData['e_senderName'],[],[],[],"toAdminNewQuoteOrder",$idrecOrder,$idrecOrder,""))
     {
      $msgArr=
      [
       "reload"=>"Y",
       "dataReload"=>"",
       "removerecordsIDs"=>[],
       "returnURL"=>$returnOrderURL,
       "notifHeader"=>"",
       "notifMessage"=>"",
       "firldsRed"=>"",
       "closeStatus"=>"",
      ];	   
     }
     else
     {
      $msgArr=
      [
       "reload"=>"N",
       "dataReload"=>"",
       "removerecordsIDs"=>[],
       "returnURL"=>$returnURL,
       "notifHeader"=>"Form Error",
       "notifMessage"=>"Email has not been sent.",
       "firldsRed"=>"",
       "closeStatus"=>"",
      ];    
     }
     //redirect to payment

     $msgArr=
     [
      "reload"=>"N",
      "dataReload"=>"",
      "removerecordsIDs"=>[],
      "returnURL"=>$returnURL,
      "notifHeader"=>"Request Sent",
      "notifMessage"=>"You will receive an email with order details and insructions when Quote is ready.",
      "firldsRed"=>"",
      "closeStatus"=>"",
     ];
    }
    elseif($cmd==="submitBuy"){
     $returnOrderURL=$pathslash."orderPayment.php?id=".$idrecOrder."&secure=".encrypt_id(intval($idrecOrder));
     if($payment=='GP'){$returnOrderURL=$pathslash."templates/gateways/globalpayments/orderPaymentRedirect.php?id=".$idrecOrder;}
     if(sendMailSMTPFromTemplate($email,$name,[],[],[],"toCustomerNewOrder",$idrecOrder,$idrecOrder,"") && 
        sendMailSMTPFromTemplate($generalData['e_senderEmail'],$generalData['e_senderName'],[],[],[],"toAdminNewOrder",$idrecOrder,$idrecOrder,""))
     {
      $msgArr=
      [
       "reload"=>"Y",
       "dataReload"=>"",
       "removerecordsIDs"=>[],
       "returnURL"=>$returnOrderURL,
       "notifHeader"=>"",
       "notifMessage"=>"",
       "firldsRed"=>"",
       "closeStatus"=>"",
      ];	   
     }
     else
     {
      $msgArr=
      [
       "reload"=>"N",
       "dataReload"=>"",
       "removerecordsIDs"=>[],
       "returnURL"=>$returnURL,
       "notifHeader"=>"Form Error",
       "notifMessage"=>"Email has not been sent.",
       "firldsRed"=>"",
       "closeStatus"=>"",
      ];    
     }
     //redirect to payment

     $msgArr=
     [
      "reload"=>"Y",
      "dataReload"=>"",
      "removerecordsIDs"=>[],
      "returnURL"=>$returnOrderURL,
      "notifHeader"=>"",
      "notifMessage"=>"",
      "firldsRed"=>"",
      "closeStatus"=>"",
     ];     
    }
    	 

   } 
   else
   {//error
    $msgArr=
    [
     "reload"=>"N",
     "dataReload"=>"",
     "removerecordsIDs"=>[],
     "returnURL"=>$returnURL,
     "notifHeader"=>"Form Error",
     "notifMessage"=>"Please enter required values.",
     "firldsRed"=>$error_msg,
     "closeStatus"=>"show",
    ];     
   }
  }
  else
  {
   $msgArr=["reload"=>"N","dataReload"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];				
  }   
  echo json_encode($msgArr);
  break;   
 }

 case "tacShow":
 {
  $sql = "SELECT pageHeader, content FROM wwwPages where fileName='terms_and_conditions.php';";
  $result = mysqli_query($pDB,$sql);
  if(mysqli_num_rows($result)==1)
  {
   $row = mysqli_fetch_assoc($result);
    $msgArr=
    [
     "reload"=>"N",
     "dataReload"=>"",
     "removerecordsIDs"=>[],
     "returnURL"=>"",
     "notifHeader"=>$row["pageHeader"],
     "notifMessage"=>$row["content"],
     "firldsRed"=>"",
     "closeStatus"=>"",
    ];	   
  }
  else
  {
   $msgArr=
   [
    "reload"=>"Y",
    "dataReload"=>"",
    "removerecordsIDs"=>[],
    "returnURL"=>$returnOrderURL,
    "notifHeader"=>$row["pageHeader"],
    "notifMessage"=>$row["content"],
    "firldsRed"=>"",
    "closeStatus"=>"",
   ];	     
  }
  echo json_encode($msgArr);
  break;
 }
 case "sendContactForm":
 {//ok
  $validate=[];
  $allFields=[];
  $checkEmail=filter_var(@$cEmail, FILTER_VALIDATE_EMAIL);
  if($checkEmail)
  {
   $validate[]=["field"=>"cEmail","value"=>$cEmail];
   $allFields[]=["field" => "Email:","value" => $cEmail];
  }
  else
  {
   $validate[]=["field"=>"cEmail","value"=>""];
  }
   
  $allToValidate=getAllRecords("SELECT fieldname,titletext,size,maxlength,cols,'rows',fieldtype,contentvalues,validation,validationmessage from customer_fields WHERE visible=1  AND type='F' order by position ASC");
  foreach($allToValidate as $m=>$t)
  {
   if($t["validation"]==1){
    $validate[]=["field" => $t["fieldname"],"value" => isset(${$t["fieldname"]}) ? ${$t["fieldname"]} : ""];
   }
   $allFields[]=["field" => $t["titletext"],"value" => isset(${$t["fieldname"]}) ? ${$t["fieldname"]} : ""];
  }
  $error_msg=validateForm($validate);
  if(count($error_msg)==0 && empty($fnames) && array_key_exists('fnames', $_REQUEST) && isset($_REQUEST['fnames']) && $_REQUEST['fnames'] === '')
  {//correct
   //printR($allFields);
   $messagetxt = '';
   foreach ($allFields as $item) {
    $messagetxt .= $item['field'] . ' ' . $item['value'] . '<br>';
   }
   if(sendMailSMTPFromTemplate($generalData['e_senderEmail'],$generalData['e_senderName'],[],[],[],"toAdminContact","","",$messagetxt))
   {
    $msgArr=
    [
     "reload"=>"N",
     "dataReload"=>"",
     "removerecordsIDs"=>[],
     "returnURL"=>$returnURL,
     "notifHeader"=>"Email Sent",
     "notifMessage"=>"We will get back to you shortly.",
     "firldsRed"=>"",
     "closeStatus"=>"",
    ];	    
   }
   else
   {
    $msgArr=
    [
     "reload"=>"N",
     "dataReload"=>"",
     "removerecordsIDs"=>[],
     "returnURL"=>$returnURL,
     "notifHeader"=>"Form Error",
     "notifMessage"=>"Email has not been sent.",
     "firldsRed"=>"",
     "closeStatus"=>"",
    ];    
   }  
  }
  else
  {//errors 
   $msgArr=
   [
    "reload"=>"N",
    "dataReload"=>"",
    "removerecordsIDs"=>[],
    "returnURL"=>$returnURL,
    "notifHeader"=>"Form Error",
    "notifMessage"=>"Please enter required values.",
    "firldsRed"=>$error_msg,
    "closeStatus"=>"show",
   ];    
  }
  echo json_encode($msgArr);
  break;
 }
 case "savefAsk":
 {

  if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
  {
   $validate=[];
   $checkEmail=filter_var(@$email_qs, FILTER_VALIDATE_EMAIL);
   if($checkEmail)
   {$validate[]=["field"=>"email_qs","value"=>@$email_qs];}
   else
   {
    $validate[]=["field"=>"email_qs","value"=>""];
   }
   $validate[]=["field"=>"question","value"=>@$question];
   $error_msg=validateForm($validate);
   if(count($error_msg)==0 && empty($title_qs) && array_key_exists('title_qs', $_REQUEST) && isset($_REQUEST['title_qs']) && $_REQUEST['title_qs'] === '')
   {//allcorrect
    $orderStatus="QUESTION";
    $dane_serialize=[];
    $dane_serialize_res="";
    $divXFAr=[];
    $divXFAr = getSerialisedDataProd($prID);
    foreach($divXFAr as $m=>$t)
    {
     if(isset($xfname[$t["selector_efg"]]))
     {
      foreach($xfname[$t["selector_efg"]] as $mxf => $txf)
      {
       $xfData = getAllXFforID($txf);
       $ue_value = $ue["id_item"] ?? "";
       $dane_serialize[$t["name_efg"]][$xfData["name_ef"]][$txf] = array($xfData["price_ef"],$ue_value,$xfData["canbuy"]);
      }
     }
    }
    $dane_serialize_res=addslashes(serialize($dane_serialize));
    $recordArray[] = array("field"=>"id_invoice","value"=>"","type"=>"E");
    $recordArray[] = array("field"=>"id_oe","value"=>0,"type"=>"N");
    $recordArray[] = array("field"=>"date","value"=>time(),"type"=>"N");
    $recordArray[] = array("field"=>"order_date","value"=>date('Y-m-d H:i:s', time()),"type"=>"C");
    $recordArray[] = array("field"=>"inv_data","value"=>$dane_serialize_res,"type"=>"S");
    $token = bin2hex(openssl_random_pseudo_bytes(16));
    $designToken=$token.md5($email_qs);
    $recordArray[] = array("field"=>"designToken","value"=>$designToken,"type"=>"C");    
    //$recordArray[] = array("field"=>"additional_info","value"=>"","type"=>"S");
    $recordArray[] = array("field"=>"price","value"=>$total_price,"type"=>"D");
    $recordArray[] = array("field"=>"vat","value"=>0,"type"=>"D");

    $recordArray[] = array("field"=>"email","value"=>$email_qs,"type"=>"M");
    $recordArray[] = array("field"=>"name","value"=>$name_qs,"type"=>"S");

    $recordArray[] = array("field"=>"phone","value"=>$phone_qs,"type"=>"S"); 

    $recordArray[] = array("field"=>"productID","value"=>$prID,"type"=>"S");
    //$recordArray[] = array("field"=>"productprice","value"=>$base_prod_price,"type"=>"S");

    //$recordArray[] = array("field"=>"oe_status","value"=>$oe_status,"type"=>"S");
    //$recordArray[] = array("field"=>"order_option","value"=>$order_option,"type"=>"S");
    //$recordArray[] = array("field"=>"order_orygin","value"=>$order_orygin,"type"=>"S");
    $recordArray[] = array("field"=>"orderStatus","value"=>$orderStatus,"type"=>"S");
    //$recordArray[] = array("field"=>"pay","value"=>"","type"=>"YN");
    //$recordArray[] = array("field"=>"delivered","value"=>"","type"=>"YN");
    //$recordArray[] = array("field"=>"process","value"=>"","type"=>"YN");
    //$recordArray[] = array("field"=>"contacted","value"=>"","type"=>"YN");
    $recordArray[] = array("field"=>"question","value"=>$question,"type"=>"S");
    $recordArray[] = array("field"=>"typecontact","value"=>$typecontact,"type"=>"S");
    //$recordArray[] = array("field"=>"noteAdmin","value"=>"","type"=>"S");
    $idrecOrder=insertRecord("ordersNEW",$recordArray,0);
    $to=$email_qs;
    $toEmailName = !empty($name_qs) ? $name_qs : '';
    if(sendMailSMTPFromTemplate($generalData['e_senderEmail'],$generalData['e_senderName'],[],[],[],"toAdminAskQuestion",$idrecOrder,$idrecOrder,""))
    //if(sendMailSMTPFromTemplate($to,$toEmailName,[],[],[],"toAdminAskQuestion",$idrecOrder,$idrecOrder,""))
    {
     $msgArr=
     [
      "reload"=>"N",
      "dataReload"=>"",
      "removerecordsIDs"=>[],
      "returnURL"=>$returnURL,
      "notifHeader"=>"Email Sent",
      "notifMessage"=>"Email with your question was sent to us.<br>We will get back to you shortly.",
      "firldsRed"=>"",
      "closeStatus"=>"",
     ];	    
    }
    else
    {
     $msgArr=
     [
      "reload"=>"N",
      "dataReload"=>"",
      "removerecordsIDs"=>[],
      "returnURL"=>$returnURL,
      "notifHeader"=>"Form Error",
      "notifMessage"=>"Email has not been sent.",
      "firldsRed"=>"",
      "closeStatus"=>"",
     ];    
    }

   } 
   else
   {//error
    $msgArr=
    [
     "reload"=>"N",
     "dataReload"=>"",
     "removerecordsIDs"=>[],
     "returnURL"=>$returnURL,
     "notifHeader"=>"Form Error",
     "notifMessage"=>"Please enter required values.",
     "firldsRed"=>$error_msg,
     "closeStatus"=>"show",
    ];     
   }
  }
  else
  {
   $msgArr=["reload"=>"N","dataReload"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];				
  }   
  echo json_encode($msgArr);
  break;   
 }
 case "sendfSave":
 {
  //printR($_REQUEST);
  if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
  {
   $validate=[];
   $checkEmail=filter_var(@$email_qs, FILTER_VALIDATE_EMAIL);
   if($checkEmail)
   {$validate[]=["field"=>"email_qs","value"=>@$email_qs];}
   else
   {$validate[]=["field"=>"email_qs","value"=>""];}
   $error_msg=validateForm($validate);
   if(count($error_msg)==0 && empty($title_qs) && array_key_exists('title_qs', $_REQUEST) && isset($_REQUEST['title_qs']) && $_REQUEST['title_qs'] === '')
   {//allcorrect
    $orderStatus="SELECTION";
    $dane_serialize=[];
    $dane_serialize_res="";
    $divXFAr=[];
    $divXFAr = getSerialisedDataProd($prID);
    foreach($divXFAr as $m=>$t)
    {
     if(isset($xfname[$t["selector_efg"]]))
     {
      foreach($xfname[$t["selector_efg"]] as $mxf => $txf)
      {
       $xfData = getAllXFforID($txf);
       $ue_value = $ue["id_item"] ?? "";
       $dane_serialize[$t["name_efg"]][$xfData["name_ef"]][$txf] = array($xfData["price_ef"],$ue_value,$xfData["canbuy"]);
      }
     }
    }
    $dane_serialize_res=addslashes(serialize($dane_serialize));
    $recordArray[] = array("field"=>"id_invoice","value"=>"","type"=>"E");
    $recordArray[] = array("field"=>"id_oe","value"=>0,"type"=>"N");
    $recordArray[] = array("field"=>"date","value"=>time(),"type"=>"S");
    $recordArray[] = array("field"=>"order_date","value"=>date('Y-m-d H:i:s', time()),"type"=>"C");
    $recordArray[] = array("field"=>"inv_data","value"=>$dane_serialize_res,"type"=>"S");
    $token = bin2hex(openssl_random_pseudo_bytes(16));
    $designToken=$token.md5($email_qs);
    $recordArray[] = array("field"=>"designToken","value"=>$designToken,"type"=>"C");
    $recordArray[] = array("field"=>"additional_info","value"=>"","type"=>"S");
    $recordArray[] = array("field"=>"price","value"=>$total_price,"type"=>"D");
    $recordArray[] = array("field"=>"vat","value"=>0,"type"=>"D");

    $recordArray[] = array("field"=>"email","value"=>$email_qs,"type"=>"M");
    $recordArray[] = array("field"=>"name","value"=>$name_qs,"type"=>"S");

    $recordArray[] = array("field"=>"phone","value"=>$phone_qs,"type"=>"S"); 
    /*$recordArray[] = array("field"=>"companyname","value"=>$cCompany,"type"=>"S");   
    $recordArray[] = array("field"=>"address","value"=>$cAddress1,"type"=>"S");
    $recordArray[] = array("field"=>"address2","value"=>$cAddress2,"type"=>"S");
    $recordArray[] = array("field"=>"city","value"=>$cTown,"type"=>"S");
    $recordArray[] = array("field"=>"country","value"=>$cCountry,"type"=>"S");
    $recordArray[] = array("field"=>"postcode","value"=>strtoupper($cPostcode),"type"=>"S");*/
 //daddress


    $recordArray[] = array("field"=>"productID","value"=>$prID,"type"=>"S");
    $recordArray[] = array("field"=>"productprice","value"=>$base_prod_price,"type"=>"S");

    //$recordArray[] = array("field"=>"oe_status","value"=>$oe_status,"type"=>"S");
    //$recordArray[] = array("field"=>"order_option","value"=>$order_option,"type"=>"S");
    //$recordArray[] = array("field"=>"order_orygin","value"=>$order_orygin,"type"=>"S");
    $recordArray[] = array("field"=>"orderStatus","value"=>$orderStatus,"type"=>"S");
    //$recordArray[] = array("field"=>"pay","value"=>"","type"=>"YN");
    //$recordArray[] = array("field"=>"delivered","value"=>"","type"=>"YN");
    //$recordArray[] = array("field"=>"process","value"=>"","type"=>"YN");
    $recordArray[] = array("field"=>"contacted","value"=>$contacted_qs,"type"=>"YN");

    //$recordArray[] = array("field"=>"typecontact","value"=>$typecontact,"type"=>"S");
    //$recordArray[] = array("field"=>"noteAdmin","value"=>"","type"=>"S");
    //$recordArray[] = array("field"=>"token","value"=>$tokenLong,"type"=>"S");
    //$recordArray[] = array("field"=>"validToken","value"=>$valid,"type"=>"N");
    
    
    $idrecOrder=insertRecord("ordersNEW",$recordArray,0);
    $to=$email_qs;
    $toEmailName = !empty($name_qs) ? $name_qs : '';
    if(sendMailSMTPFromTemplate($email_qs,$name_qs,[],[],[],"toCustomerSaveSelection",$idrecOrder,$idrecOrder,"") && 
     sendMailSMTPFromTemplate($generalData['e_senderEmail'],$generalData['e_senderName'],[],[],[],"toAdminSaveSelection",$idrecOrder,$idrecOrder,""))
    {
     $msgArr=
     [
      "reload"=>"N",
      "dataReload"=>"",
      "removerecordsIDs"=>[],
      "returnURL"=>"",
      "notifHeader"=>"Email Sent",
      "notifMessage"=>"You have been sent an email with a link to your saved selection.",
      "firldsRed"=>"",
      "closeStatus"=>"",
     ];	    
    }
    else
    {
     $msgArr=
     [
      "reload"=>"N",
      "dataReload"=>"",
      "removerecordsIDs"=>[],
      "returnURL"=>"",
      "notifHeader"=>"Form Error",
      "notifMessage"=>"Email has not been sent.",
      "firldsRed"=>"",
      "closeStatus"=>"",
     ];    
    }

   } 
   else
   {//error
    $msgArr=
    [
     "reload"=>"N",
     "dataReload"=>"",
     "removerecordsIDs"=>[],
     "returnURL"=>"",
     "notifHeader"=>"Form Error",
     "notifMessage"=>"Please enter required values.",
     "firldsRed"=>$error_msg,
     "closeStatus"=>"show",
    ];     
   }
  }
  else
  {
   $msgArr=["reload"=>"N","dataReload"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];				
  }   
  echo json_encode($msgArr);
  break;   

 }
 case "searchAction":
 {
  $q= strtolower($_REQUEST['q']);
  $q=preg_replace('/[^\w\-\(\)]/', '-', $q);
  if(strlen($q)>=3)
  {
   $returnURL=$pathslash."tag/".$q;
   /*$msgArr=$msgArrTemplate;*/
   $msgArr=["reload"=>"Y","reloadafter"=>"N","returnURL"=>$returnURL,"notifHeader"=>"","notifMessage"=>"","firldsRed"=>"","closeStatus"=>"show"];				

  }
  else
  {
   $msgArr=["reload"=>"N","reloadafter"=>"N","returnURL"=>"","notifHeader"=>"Search Error","notifMessage"=>"Searching query is shorter than 3 characters.","closeStatus"=>"show",];
  }
  //printR(array_filter($msgArr));
  echo json_encode($msgArr);
  break;
 }  
 

case "delAdminOrderSession":
{
 unset($_SESSION['adminorder']);
 $msgArr=["reload"=>"Y","returnURL"=>$pathslash."account"];
 echo json_encode($msgArr);
 break;
}
case "duplicateOrderAdmin":
{
 //unset($_SESSION['adminorder']);
 break;
}  

case "orderCustDetailsSaveSession":
{ 
 foreach($_REQUEST as $m => $t){$$m=$t;}
 $cEmail=filter_var($cEmail, FILTER_VALIDATE_EMAIL);
 $cEmail=trim($cEmail);
 $error_msg=[];   
 if(empty($cFName)){$error_msg[]=["txtLAbel"=>"First Name","fieldID"=>"cFName"];}
 if(empty($cSName)){$error_msg[]=["txtLAbel"=>"Last Name","fieldID"=>"cSName"];}
 if(empty($cEmail) || $cEmail==false){$error_msg[]=["txtLAbel"=>"Email Address","fieldID"=>"cEmail"];}
 if(empty($cPhone)){$error_msg[]=["txtLAbel"=>"Phone","fieldID"=>"cPhone"];}
 if(empty($cAddress1)){$error_msg[]=["txtLAbel"=>"Address Line","fieldID"=>"cAddress1"];}
 if(empty($cTown)){$error_msg[]=["txtLAbel"=>"Address - Town","fieldID"=>"cTown"];}
 if(!IsPostcode(strtoupper($cPostcode))){$error_msg[]=["txtLAbel"=>"Address - Postcode","fieldID"=>"cPostcode"];}     
 if(!empty($xtradeliveryAddress))
 {
  if(empty($dAddress1)){$error_msg[]=["txtLAbel"=>"Delivery Address Line","fieldID"=>"dAddress1"];}
  if(empty($dTown)){$error_msg[]=["txtLAbel"=>"Delivery Address - Town","fieldID"=>"dTown"];}
  if(!IsPostcode(strtoupper($dPostcode))){$error_msg[]=["txtLAbel"=>"Delivery Address - Postcode","fieldID"=>"dPostcode"];}    
 }
 if(count($error_msg)>0)
 {//errors 
  $errorList="";
  $errorFieldsAr=[];
  $errorList.='<ul class="ulError">';
  foreach($error_msg as $m=>$t)
  {
   $errorList.='<li>'.$t["txtLAbel"].'</li>';
   $errorFieldsAr[]=$t["fieldID"];
  }
  $errorList.='</ul>';
  //$msgArr=["reload"=>"N","msgWindow"=>"messageFP","formName"=>"fpCustomerData","fpassInit"=>"N","errorHeader"=>"Recovery Password Error","errorMessage"=>"Sending error.<br>Please provide your Email and try again."];
  $msgArr=["reload"=>"N","notifHeader"=>"Order Form Error","notifMessage"=>"Please enter:<br>".$errorList,"firldsRed"=>$errorFieldsAr];
  echo json_encode($msgArr);
 }
 else
 {//all correct filled-in
  $recordArray=[];
  $recordArray[] = array("field"=>"id_item","value"=>0,"type"=>"N");
  $recordArray[] = array("field"=>"date","value"=>"","type"=>"S");
  $recordArray[] = array("field"=>"newsletter","value"=>"","type"=>"S");
  $recordArray[] = array("field"=>"accType","value"=>"RETAIL","type"=>"S");
  $recordArray[] = array("field"=>"discountPCent","value"=>0,"type"=>"N");
  $recordArray[] = array("field"=>"accNrKevin","value"=>1553,"type"=>"N");
  $recordArray[] = array("field"=>"email","value"=>$cEmail,"type"=>"M");
  $recordArray[] = array("field"=>"title","value"=>$cTitle,"type"=>"M");
  $recordArray[] = array("field"=>"forename","value"=>$cFName,"type"=>"S");
  $recordArray[] = array("field"=>"surname","value"=>$cSName,"type"=>"S");
  $recordArray[] = array("field"=>"company","value"=>$cCompany,"type"=>"S");
  $recordArray[] = array("field"=>"telephone","value"=>$cPhone,"type"=>"S");

  $recordArray[] = array("field"=>"address1","value"=>$cAddress1,"type"=>"S");
  $recordArray[] = array("field"=>"address2","value"=>$cAddress2,"type"=>"S");
  $recordArray[] = array("field"=>"town","value"=>$cTown,"type"=>"S");
  $recordArray[] = array("field"=>"county","value"=>$cCounty,"type"=>"S");
  $recordArray[] = array("field"=>"country","value"=>$cCountry,"type"=>"S");
  $recordArray[] = array("field"=>"postcode","value"=>strtoupper($cPostcode),"type"=>"S");
  if(!empty($xtradeliveryAddress))
  {
   $recordArray[] = array("field"=>"d_address1","value"=>$dAddress1,"type"=>"S");
   $recordArray[] = array("field"=>"d_address2","value"=>$dAddress2,"type"=>"S");
   $recordArray[] = array("field"=>"d_town","value"=>$dTown,"type"=>"S");
   $recordArray[] = array("field"=>"d_county","value"=>$dCounty,"type"=>"S");
   $recordArray[] = array("field"=>"d_country","value"=>$dCountry,"type"=>"S");
   $recordArray[] = array("field"=>"d_postcode","value"=>strtoupper($dPostcode),"type"=>"S");       
  }
  else
  {
   $recordArray[] = array("field"=>"d_address1","value"=>$cAddress1,"type"=>"S");
   $recordArray[] = array("field"=>"d_address2","value"=>$cAddress2,"type"=>"S");
   $recordArray[] = array("field"=>"d_town","value"=>$cTown,"type"=>"S");
   $recordArray[] = array("field"=>"d_county","value"=>$cCounty,"type"=>"S");
   $recordArray[] = array("field"=>"d_country","value"=>$cCountry,"type"=>"S");
   $recordArray[] = array("field"=>"d_postcode","value"=>strtoupper($cPostcode),"type"=>"S");       
  }    

  //if(empty($createAccountBasket))
  {//session
   foreach($recordArray as $m=>$t)
   {
    $_SESSION['temp'][$t["field"]]=$t["value"];
   } 
   $msgArr=["reload"=>"Y","reloadafter"=>"N","returnURL"=>$returnURL,"notifHeader"=>"","notifMessage"=>"","firldsRed"=>"","closeStatus"=>"show"];
   echo json_encode($msgArr);         
  }
 }
 break;
}
case "orderCustDetailsSave":
{
 foreach($_REQUEST as $m => $t){$$m=$t;}
 $cEmail=filter_var($cEmail, FILTER_VALIDATE_EMAIL);
 $error_msg=[];
 if(empty($cFName)){$error_msg[]=["txtLAbel"=>"First Name","fieldID"=>"cFName"];}
 if(empty($cSName)){$error_msg[]=["txtLAbel"=>"Last Name","fieldID"=>"cSName"];}
 if(empty($cEmail) || $cEmail==false){$error_msg[]=["txtLAbel"=>"Email Address","fieldID"=>"cEmail"];}
 if(empty($cPhone)){$error_msg[]=["txtLAbel"=>"Phone","fieldID"=>"cPhone"];}
 if(empty($cAddress1)){$error_msg[]=["txtLAbel"=>"Billing Address Line","fieldID"=>"cAddress1"];}
 if(empty($cTown)){$error_msg[]=["txtLAbel"=>"Billing Address - Town","fieldID"=>"cTown"];}
 if(!IsPostcode(strtoupper($cPostcode))){$error_msg[]=["txtLAbel"=>"Billing Address - Postcode","fieldID"=>"cPostcode"];}
 if(empty($dAddress1)){$error_msg[]=["txtLAbel"=>"Delivery Address Line","fieldID"=>"dAddress1"];}
 if(empty($dTown)){$error_msg[]=["txtLAbel"=>"Delivery Address - Town","fieldID"=>"dTown"];}
 if(!IsPostcode(strtoupper($dPostcode))){$error_msg[]=["txtLAbel"=>"Delivery Address - Postcode","fieldID"=>"dPostcode"];}
 if(count($error_msg)>0)
 {//errors 
  $errorList="";
  $errorFieldsAr=[];
  $errorList.='<ul class="ulError">';
  foreach($error_msg as $m=>$t)
  {
   $errorList.='<li>'.$t["txtLAbel"].'</li>';
   $errorFieldsAr[]=$t["fieldID"];
  }
  $errorList.='</ul>';
  //$msgArr=["reload"=>"N","msgWindow"=>"messageFP","formName"=>"fpCustomerData","fpassInit"=>"N","errorHeader"=>"Recovery Password Error","errorMessage"=>"Sending error.<br>Please provide your Email and try again."];
  $msgArr=["reload"=>"N","notifHeader"=>"Order Form Error","notifMessage"=>"Please enter:<br>".$errorList,"firldsRed"=>$errorFieldsAr];
  echo json_encode($msgArr);
 }
 else
 {//all correct
  $recordArray=[];
  $recordArray[] = array("field"=>"email","value"=>$cEmail,"type"=>"M");
  $recordArray[] = array("field"=>"title","value"=>$cTitle,"type"=>"M");
  $recordArray[] = array("field"=>"forename","value"=>$cFName,"type"=>"S");
  $recordArray[] = array("field"=>"surname","value"=>$cSName,"type"=>"S");
  $recordArray[] = array("field"=>"company","value"=>$cCompany,"type"=>"S");
  $recordArray[] = array("field"=>"telephone","value"=>$cPhone,"type"=>"S");

  $recordArray[] = array("field"=>"address1","value"=>$cAddress1,"type"=>"S");
  $recordArray[] = array("field"=>"address2","value"=>$cAddress2,"type"=>"S");
  $recordArray[] = array("field"=>"town","value"=>$cTown,"type"=>"S");
  $recordArray[] = array("field"=>"county","value"=>$cCounty,"type"=>"S");
  $recordArray[] = array("field"=>"country","value"=>$cCountry,"type"=>"S");
  $recordArray[] = array("field"=>"postcode","value"=>strtoupper($cPostcode),"type"=>"S");

  $recordArray[] = array("field"=>"d_address1","value"=>$dAddress1,"type"=>"S");
  $recordArray[] = array("field"=>"d_address2","value"=>$dAddress2,"type"=>"S");
  $recordArray[] = array("field"=>"d_town","value"=>$dTown,"type"=>"S");
  $recordArray[] = array("field"=>"d_county","value"=>$dCounty,"type"=>"S");
  $recordArray[] = array("field"=>"d_country","value"=>$dCountry,"type"=>"S");
  $recordArray[] = array("field"=>"d_postcode","value"=>strtoupper($dPostcode),"type"=>"S");

  $theTable="customers";
  $whereClause="id_item=".decrypt_id($checkSum);
  updateRecord($theTable,$whereClause,$recordArray,0);						
  $msgArr=["reload"=>"Y","reloadafter"=>"N","returnURL"=>$returnURL,"notifHeader"=>"","notifMessage"=>"","firldsRed"=>"","closeStatus"=>"show"];
  echo json_encode($msgArr);
 }
 break;
}

case "addBasket":
case "addBasketAdmin":
{
 $qty=1;
 foreach($_REQUEST as $m => $t){$$m=$t;}
//printR($_REQUEST);
 $prodData=getBasketBasicData($pid);
   $arfg=$pid.'_'.$pidupdsell.'_'.$upsell_cartline_id;
   //printR($arfg);
   $upSellArg=encrypt_decrypt ($arfg, true);
   //echo $upSellArg;
   //if($checksumarg==$upSellArg){printR('OK  ');}


 //printR($prodData);

 //exit;
 if($cartID>0)
 {//basket exists
  $listComponents=retrieveProdComponents($pid,$productComponents);
  //printR($listComponents);

  //printR($prodData);
  $listReturnField="id_cartline";
  $recordArrayLines[] = array("field"=>"cartID","value"=>$cartID,"type"=>"N");
  $recordArrayLines[] = array("field"=>"productID","value"=>$pid,"type"=>"N");
  $recordArrayLines[] = array("field"=>"upsell_prod_id","value"=>$pidupdsell,"type"=>"N");
  $recordArrayLines[] = array("field"=>"upsell_cartline_id","value"=>$upsell_cartline_id,"type"=>"N");
  $recordArrayLines[] = array("field"=>"productComponents","value"=>$productComponents,"type"=>"C");
  $recordArrayLines[] = array("field"=>"productCode","value"=>"$pcode","type"=>"S");
  $recordArrayLines[] = array("field"=>"productName","value"=>$prodData["prodName"],"type"=>"S");
  $recordArrayLines[] = array("field"=>"priceUnitRetailNet","value"=>$prodData["retailNetPrice"],"type"=>"D");
  $recordArrayLines[] = array("field"=>"priceUnitTradeNet","value"=>$prodData["tradeNetPrice"],"type"=>"D");
  $recordArrayLines[] = array("field"=>"sellPriceNet","value"=>$prodData["price"],"type"=>"D");
  $recordArrayLines[] = array("field"=>"xfNet","value"=>$listComponents["total"],"type"=>"D");

  $recordArrayLines[] = array("field"=>"parcelType","value"=>$prodData["parcelType"],"type"=>"N");
  $lineBasket=checkIfRecordExists("basket_contents",$listReturnField,$recordArrayLines,0);
  $recordArrayLines[] = array("field"=>"qty","value"=>$qty,"type"=>"N");
  if($lineBasket>0)
  {//exists so update
   updateBasketLine($cartID,$lineBasket,$qty,"add");
  }
  else
  {//insert line
   $recordArrayLines=[];
   $recordArrayLines[] = array("field"=>"cartID","value"=>$cartID,"type"=>"N");
   $recordArrayLines[] = array("field"=>"productID","value"=>$pid,"type"=>"N");
   $recordArrayLines[] = array("field"=>"upsell_prod_id","value"=>$pidupdsell,"type"=>"N");
   $recordArrayLines[] = array("field"=>"upsell_cartline_id","value"=>$upsell_cartline_id,"type"=>"N");
   $recordArrayLines[] = array("field"=>"productComponents","value"=>$productComponents,"type"=>"C");
   $recordArrayLines[] = array("field"=>"productCode","value"=>"$pcode","type"=>"S");
   $recordArrayLines[] = array("field"=>"productName","value"=>$prodData["prodName"],"type"=>"S");
   $recordArrayLines[] = array("field"=>"qty","value"=>$qty,"type"=>"N");
   $recordArrayLines[] = array("field"=>"priceUnitRetailNet","value"=>$prodData["retailNetPrice"],"type"=>"D");
   $recordArrayLines[] = array("field"=>"priceUnitTradeNet","value"=>$prodData["tradeNetPrice"],"type"=>"D");
   $recordArrayLines[] = array("field"=>"sellPriceNet","value"=>$prodData["price"],"type"=>"D");
   $recordArrayLines[] = array("field"=>"xfNet","value"=>$listComponents["total"],"type"=>"D");
   $recordArrayLines[] = array("field"=>"priceSubTotalNet","value"=>$qty*($prodData["price"]+$listComponents["total"]),"type"=>"D");
   $recordArrayLines[] = array("field"=>"parcelType","value"=>$prodData["parcelType"],"type"=>"N");
   $recordArrayLines[] = array("field"=>"date","value"=>date("Y-m-d H:i:s"),"type"=>"C");
   $recordArrayLines[] = array("field"=>"taxrate","value"=>1,"type"=>"N");
   $recordArrayLines[] = array("field"=>"lineID","value"=>1,"type"=>"N");
   $idrecBasketLines=insertRecord("basket_contents",$recordArrayLines,0);		
   $msgArr=["notifHeader"=>"Basket","notifMessage"=>"Product added to your Basket","cmd"=>$cmd];										
  }
  recalculateBasketTotal($cartID);
  $msgArr=["reload"=>"Y","returnURL"=>$returnURL,"notifHeader"=>"Basket","notifMessage"=>"Product added to your Basket","cmd"=>$cmd];
 }
 else
 {//basket creating
  $recordArray=[];
  $listComponents=retrieveProdComponents($pid,$productComponents);
  $recordArray[] = array("field"=>"id_item","value"=>"","type"=>"E");
  $recordArray[] = array("field"=>"cartDate","value"=>date("Y-m-d H:i:s"),"type"=>"C");
  $recordArray[] = array("field"=>"currencyID","value"=>1,"type"=>"N");
  $recordArray[] = array("field"=>"priceTotalNet","value"=>$qty*$prodData["price"],"type"=>"D");
  $recordArray[] = array("field"=>"vat","value"=>0,"type"=>"D");
  $recordArray[] = array("field"=>"customerID","value"=>$custID,"type"=>"N");
  $idrecBasket=insertRecord("basket",$recordArray,0);
  if($cmd==="addBasket"){$_SESSION['basket']['cartID']=$idrecBasket;unset($_SESSION['order']);}
  if($cmd==="addBasketAdmin"){$_SESSION['adminorder']['cart']=$idrecBasket;}
  $recordArrayLines=[];
  $recordArrayLines[] = array("field"=>"cartID","value"=>$idrecBasket,"type"=>"N");
  $recordArrayLines[] = array("field"=>"productID","value"=>$pid,"type"=>"N");
  $recordArrayLines[] = array("field"=>"upsell_prod_id","value"=>$pidupdsell,"type"=>"N");
  $recordArrayLines[] = array("field"=>"upsell_cartline_id","value"=>$upsell_cartline_id,"type"=>"N");
  $recordArrayLines[] = array("field"=>"productComponents","value"=>$productComponents,"type"=>"C");
  $recordArrayLines[] = array("field"=>"productCode","value"=>"$pcode","type"=>"S");
  $recordArrayLines[] = array("field"=>"productName","value"=>$prodData["prodName"],"type"=>"S");
  $recordArrayLines[] = array("field"=>"qty","value"=>$qty,"type"=>"N");
  $recordArrayLines[] = array("field"=>"priceUnitRetailNet","value"=>$prodData["retailNetPrice"],"type"=>"D");
  $recordArrayLines[] = array("field"=>"priceUnitTradeNet","value"=>$prodData["tradeNetPrice"],"type"=>"D");
  $recordArrayLines[] = array("field"=>"sellPriceNet","value"=>$prodData["price"],"type"=>"D");
  $recordArrayLines[] = array("field"=>"xfNet","value"=>$listComponents["total"],"type"=>"D");
  $recordArrayLines[] = array("field"=>"priceSubTotalNet","value"=>$qty*($prodData["price"]+$listComponents["total"]),"type"=>"D");
  $recordArrayLines[] = array("field"=>"parcelType","value"=>$prodData["parcelType"],"type"=>"N");
  $recordArrayLines[] = array("field"=>"date","value"=>date("Y-m-d H:i:s"),"type"=>"C");
  $recordArrayLines[] = array("field"=>"taxrate","value"=>1,"type"=>"N");
  $recordArrayLines[] = array("field"=>"lineID","value"=>1,"type"=>"N");
  $idrecBasketLines=insertRecord("basket_contents",$recordArrayLines,0);		
  $msgArr=["reload"=>"Y","returnURL"=>$returnURL,"notifHeader"=>"Basket","notifMessage"=>"Product added to your Basket","cmd"=>$cmd];
 }
//echo $cmd;
 echo json_encode($msgArr);
 break;
}

case "setPaymentOption":
{
 //printR($_SESSION);printR($_REQUEST);exit;
 foreach($_REQUEST as $m => $t){$$m=$t;}
 $_SESSION['basket']['deliveryCost']=$deliveryCost;		
 $_SESSION['basket']['vat']=$vat;	    
 $_SESSION['basket']['totalToPay']=$totalToPay;	   
 $msgArr=["reload"=>"Y","returnURL"=>$returnURL,];
 echo json_encode($msgArr);
 break;
}
case "paymentLink":
{
 foreach($_REQUEST as $m => $t){$$m=$t;}
 if(!empty($payGateway)){
  $gateway=get1Record("SELECT id_item,gateway_code,name,enabled,description_admin,description_cust,folder,position,defaultpay,gateway_fields,logo_file from gateways where enabled='Y' and id_item=$payGateway");
  $returnURL=$pathslash."gateways/".$gateway["folder"]."/pay.php";
 }
 include($document_root."routines/classOrder.php");
 $dataItem = new Order(0,0,$token);
 include($document_root."routines/classCustomers.php");
 $cid=$dataItem->getOrderCustID();

 $custData= new Customer($cid);
 //var_dump($custData);
 $_SESSION['cust']['custID']=$cid;
 $_SESSION['cust']['logged']="Y";
 $_SESSION['cust']['userName']=$custData->getCustomerFName();
 $_SESSION['cust']['uEmail']=$custData->getCustomerEmail();
 $_SESSION['cust']['accType']=$custData->getCustomerAccType();
 $_SESSION['cust']['discountPCent']=$custData->getCustomerDiscount();
 $idrecOrder=$dataItem->getOrderID();
 $totalToPay=$dataItem->getOrderTotalPrice();
 $_SESSION['order']['orderID']=$idrecOrder;		
 $_SESSION['order']['orderTotal']=$totalToPay;	   
 $msgArr=["reload"=>"Y","returnURL"=>$returnURL,"id_order"=>$idrecOrder,"orderprice"=>$totalToPay];
 echo json_encode($msgArr);	   
 break;
}
case "payAgainCreateToken":
{
 foreach($_REQUEST as $m => $t){$$m=$t;}   
 include($document_root."routines/classOrder.php");
 include($document_root."routines/classCustomers.php"); 
 $orderData = new Order($uniqueID,0,0);
 $emailToHash=$orderData->getOrderEmail();
 $token = bin2hex(openssl_random_pseudo_bytes(16));
 $tokenLong=$token.md5($emailToHash);
 $valid_minutes=20;
 $valid=time() + ($valid_minutes*60);
 $recordArray[] = array("field"=>"token","value"=>$tokenLong,"type"=>"S");
 $recordArray[] = array("field"=>"validToken","value"=>$valid,"type"=>"S");
 $recordArray[] = array("field"=>"tokenSentDate","value"=>date("Y-m-d H:i:s"),"type"=>"C");
 $whereClause="id_item=".$uniqueID." and customerID=".$_SESSION['cust']['custID'];
 updateRecord("orders_headers", $whereClause, $recordArray,0); 
 $returnURL=$pathslash."paymentlink.php?token=".$tokenLong;
 $msgArr=["reload"=>"Y","reloadafter"=>"N","returnURL"=>$returnURL,"notifHeader"=>"","notifMessage"=>"","firldsRed"=>"","closeStatus"=>"show"];
 echo json_encode($msgArr);	   
 break;
}

case "reOrder":
{
 foreach($_REQUEST as $m => $t){$$m=$t;}
 include($document_root."routines/classOrder.php");
 include($document_root."routines/classCustomers.php");
 $custID=$_SESSION['cust']['custID'];
 $custData= new Customer($custID);
 $orderData = new Order($uniqueID,0,0);
 $orderLines=retrieveOrderLines($uniqueID);
 //printR($orderLines);
 $emailToHash=$orderData->getOrderEmail();
 $token = bin2hex(openssl_random_pseudo_bytes(16));
 $tokenLong=$token.md5($emailToHash);
 $valid_minutes=20;
 $valid=time() + ($valid_minutes*60);   
 $recordArray=[];
 $recordArray[] = array("field"=>"id_item","value"=>"","type"=>"E");
 $recordArray[] = array("field"=>"date","value"=>date("Y-m-d H:i:s"),"type"=>"C");
 $recordArray[] = array("field"=>"customer_add_info","value"=>"","type"=>"S");
 $recordArray[] = array("field"=>"priceTotalNet","value"=>$orderData->getOrderTotalNet(),"type"=>"D");
 $recordArray[] = array("field"=>"deliveryCost","value"=>$orderData->getOrderShipping(),"type"=>"D");
 $recordArray[] = array("field"=>"vat","value"=>$orderData->getOrderVat(),"type"=>"D");
 $recordArray[] = array("field"=>"totalToPay","value"=>$orderData->getOrderTotalPrice(),"type"=>"D");
 $recordArray[] = array("field"=>"forename","value"=>ucfirst(strtolower($custData->getCustomerFName())),"type"=>"S");
 $recordArray[] = array("field"=>"surname","value"=>ucfirst(strtolower($custData->getCustomerSName())),"type"=>"S");

 $recordArray[] = array("field"=>"address","value"=>$custData->getCustomerAddr1(),"type"=>"S");
 $recordArray[] = array("field"=>"address2","value"=>$custData->getCustomerAddr2(),"type"=>"S");
 $recordArray[] = array("field"=>"city","value"=>$custData->getCustomerTown(),"type"=>"S");
 $recordArray[] = array("field"=>"country","value"=>$custData->getCustomerCountry(),"type"=>"S");
 $recordArray[] = array("field"=>"postcode","value"=>$custData->getCustomerPCode(),"type"=>"S");

 $recordArray[] = array("field"=>"daddress","value"=>$custData->getCustomerDAddr1(),"type"=>"S");
 $recordArray[] = array("field"=>"daddress2","value"=>$custData->getCustomerDAddr2(),"type"=>"S");
 $recordArray[] = array("field"=>"dcity","value"=>$custData->getCustomerDTown(),"type"=>"S");
 $recordArray[] = array("field"=>"dcountry","value"=>$custData->getCustomerDCountry(),"type"=>"S");
 $recordArray[] = array("field"=>"dpostcode","value"=>$custData->getCustomerDPCode(),"type"=>"S");

 $recordArray[] = array("field"=>"companyname","value"=>$custData->getCustomerCompany(),"type"=>"S");
 $recordArray[] = array("field"=>"email","value"=>$custData->getCustomerEmail(),"type"=>"M");
 $recordArray[] = array("field"=>"phone","value"=>$custData->getCustomerPhone(),"type"=>"S");
 $recordArray[] = array("field"=>"order_origin","value"=>"WEB","type"=>"S");

 $recordArray[] = array("field"=>"customerID","value"=>$custID,"type"=>"N");
 $recordArray[] = array("field"=>"accType","value"=> strtoupper($accType),"type"=>"S");

 $recordArray[] = array("field"=>"token","value"=>$tokenLong,"type"=>"S");
 $recordArray[] = array("field"=>"validToken","value"=>$valid,"type"=>"S");
 $recordArray[] = array("field"=>"tokenSentDate","value"=>date("Y-m-d H:i:s"),"type"=>"C");   
 $idrecOrder=insertRecord("orders_headers",$recordArray,0);	
 foreach($orderLines as $m =>$t)
 {
  $recordArrayLines=[];
  $recordArrayLines[] = array("field"=>"id_item","value"=>"","type"=>"E");
  $recordArrayLines[] = array("field"=>"id_order","value"=>$idrecOrder,"type"=>"N");
  $recordArrayLines[] = array("field"=>"productID","value"=>$t['productID'],"type"=>"N");
  $recordArrayLines[] = array("field"=>"productCode","value"=>$t['productCode'],"type"=>"S");
  $recordArrayLines[] = array("field"=>"productName","value"=>$t['productName'],"type"=>"S");
  $recordArrayLines[] = array("field"=>"productComponents","value"=>$t['productComponents'],"type"=>"C");						
  $recordArrayLines[] = array("field"=>"qty","value"=>$t['qty'],"type"=>"N");
  $recordArrayLines[] = array("field"=>"priceUnitRetailNet","value"=>$t['priceUnitRetailNet'],"type"=>"D");
  $recordArrayLines[] = array("field"=>"priceUnitTradeNet","value"=>$t['priceUnitTradeNet'],"type"=>"D");
  $recordArrayLines[] = array("field"=>"sellPriceNet","value"=>$t['sellPriceNet'],"type"=>"D");
  $recordArrayLines[] = array("field"=>"xfNet","value"=>$t['xfNet'],"type"=>"D");
  $recordArrayLines[] = array("field"=>"priceSubTotalNet","value"=>$t['priceSubTotalNet'],"type"=>"D");
  $idrecBasketLines=insertRecord("orders_lines",$recordArrayLines,0);	
 }
 $to=$custData->getCustomerEmail();
 $toEmailName=$custData->getCustomerFName();
 if(sendMailSMTPFromTemplate($to,$toEmailName,[],[],[],"toCustomerNewOrder",$idrecOrder,$idrecOrder,""))   
 {
  if(sendMailSMTPFromTemplate($generalData['e_senderEmail'],$generalData['e_senderName'],[],[],[],"toAdminNewOrder",$idrecOrder,$idrecOrder,""))
  {
   $returnURL=$pathslash."paymentlink.php?token=".$tokenLong;
   $msgArr=["reload"=>"Y","returnURL"=>$returnURL,"id_order"=>$idrecOrder];
  }
  else
  {
   $msgArr=["reload"=>"N"];
  }

 }
 else
 {
  $msgArr=["reload"=>"N"];
 }

 echo json_encode($msgArr);			   
 break;
}
/*
case "paymentProcess":
case "paymentProcessAdmin":
{
 foreach($_REQUEST as $m => $t){$$m=$t;}
 //create order
 //printR($_SESSION);
 //printR($_REQUEST);
 //exit;
 $cartItems=retrieveBasketWithUpSell($cartID);
 if(count($cartItems)>0)
 {
  if(!empty($payGateway)){
   $gateway=get1Record("SELECT id_item,gateway_code,name,enabled,description_admin,description_cust,folder,position,defaultpay,gateway_fields,logo_file from gateways where enabled='Y' and id_item=$payGateway");
   $returnURL=$pathslash."gateways/".$gateway["folder"]."/pay.php";
  }
  else
  {
   $gateway["gateway_code"]="";
  }
  include($document_root."routines/classCustomers.php");
  if($cmd=="paymentProcessAdmin"){$custData= new Customer($_SESSION['adminorder']['cid']);}
  else
  {
   if(isset($_SESSION['cust']['custID'])){$custData= new Customer($_SESSION['cust']['custID']);}
   else{$custData= new Customer(0);}
  }
  $custID=$custData->getCustomerId();
  //var_dump($custData);exit;
  if($cmd=="paymentProcessAdmin"){
   $_SESSION['basket']['deliveryCost']=$deliveryCost;
  }
  $recordArray=[];
  $recordArray[] = array("field"=>"id_item","value"=>"","type"=>"E");
  $recordArray[] = array("field"=>"date","value"=>date("Y-m-d H:i:s"),"type"=>"C");
  $recordArray[] = array("field"=>"customer_add_info","value"=>"","type"=>"S");
  $recordArray[] = array("field"=>"priceTotalNet","value"=>$cartItems["cartheader"]["priceTotalNet"],"type"=>"D");
  if($cmd=="paymentProcessAdmin"){
   $recordArray[] = array("field"=>"deliveryCost","value"=>$deliveryCost,"type"=>"D");
   $recordArray[] = array("field"=>"vat","value"=>$vat,"type"=>"D");
   $recordArray[] = array("field"=>"totalToPay","value"=>$totalToPay,"type"=>"D");
  }
  else
  {
   $recordArray[] = array("field"=>"deliveryCost","value"=>$_SESSION['basket']['deliveryCost'],"type"=>"D");
   $recordArray[] = array("field"=>"vat","value"=>$_SESSION['basket']['vat'],"type"=>"D");
   $recordArray[] = array("field"=>"totalToPay","value"=>$_SESSION['basket']['totalToPay'],"type"=>"D");     
  }
  $recordArray[] = array("field"=>"forename","value"=>ucfirst(strtolower($custData->getCustomerFName())),"type"=>"S");
  $recordArray[] = array("field"=>"surname","value"=>ucfirst(strtolower($custData->getCustomerSName())),"type"=>"S");

  $recordArray[] = array("field"=>"address","value"=>$custData->getCustomerAddr1(),"type"=>"S");
  $recordArray[] = array("field"=>"address2","value"=>$custData->getCustomerAddr2(),"type"=>"S");
  $recordArray[] = array("field"=>"city","value"=>$custData->getCustomerTown(),"type"=>"S");
  $recordArray[] = array("field"=>"country","value"=>$custData->getCustomerCountry(),"type"=>"S");
  $recordArray[] = array("field"=>"postcode","value"=>$custData->getCustomerPCode(),"type"=>"S");

  $recordArray[] = array("field"=>"daddress","value"=>$custData->getCustomerDAddr1(),"type"=>"S");
  $recordArray[] = array("field"=>"daddress2","value"=>$custData->getCustomerDAddr2(),"type"=>"S");
  $recordArray[] = array("field"=>"dcity","value"=>$custData->getCustomerDTown(),"type"=>"S");
  $recordArray[] = array("field"=>"dcountry","value"=>$custData->getCustomerDCountry(),"type"=>"S");
  $recordArray[] = array("field"=>"dpostcode","value"=>$custData->getCustomerDPCode(),"type"=>"S");

  $recordArray[] = array("field"=>"companyname","value"=>$custData->getCustomerCompany(),"type"=>"S");
  $recordArray[] = array("field"=>"email","value"=>$custData->getCustomerEmail(),"type"=>"M");
  $recordArray[] = array("field"=>"phone","value"=>$custData->getCustomerPhone(),"type"=>"S");
  if($cmd=="paymentProcessAdmin"){$recordArray[] = array("field"=>"order_origin","value"=>"ADMIN","type"=>"S");}
  else{$recordArray[] = array("field"=>"order_origin","value"=>"WEB","type"=>"S");}
  $recordArray[] = array("field"=>"gateway_code","value"=>$gateway["gateway_code"],"type"=>"S");

  $recordArray[] = array("field"=>"customerID","value"=>$custID,"type"=>"N");
  $recordArray[] = array("field"=>"accType","value"=> strtoupper($accType),"type"=>"S");
  $idrecOrder=insertRecord("orders_headers",$recordArray,0);					
  $_SESSION['order']['orderID']=$idrecOrder;		
  if($cmd=="paymentProcessAdmin")
  {
   $_SESSION['order']['orderTotal']=$totalToPay;	
  }
  else
  {
   $_SESSION['order']['orderTotal']=$_SESSION['basket']['totalToPay'];	
  }

  //create order lines
  //printR($cartItems);
  foreach($cartItems["lines"] as $m =>$t)
  {
   $recordArrayLines=[];
   $recordArrayLines[] = array("field"=>"id_item","value"=>"","type"=>"E");
   $recordArrayLines[] = array("field"=>"id_order","value"=>$idrecOrder,"type"=>"N");
   $recordArrayLines[] = array("field"=>"productID","value"=>$t['productID'],"type"=>"N");
   $recordArrayLines[] = array("field"=>"productCode","value"=>$t['productCode'],"type"=>"S");
   $recordArrayLines[] = array("field"=>"productName","value"=>$t['productName'],"type"=>"S");
   $recordArrayLines[] = array("field"=>"productComponents","value"=>$t['productComponents'],"type"=>"C");						
   $recordArrayLines[] = array("field"=>"qty","value"=>$t['qty'],"type"=>"N");
   $recordArrayLines[] = array("field"=>"priceUnitRetailNet","value"=>$t['priceUnitRetailNet'],"type"=>"D");
   $recordArrayLines[] = array("field"=>"priceUnitTradeNet","value"=>$t['priceUnitTradeNet'],"type"=>"D");
   $recordArrayLines[] = array("field"=>"sellPriceNet","value"=>$t['sellPriceNet'],"type"=>"D");
   $recordArrayLines[] = array("field"=>"xfNet","value"=>$t['xfNet'],"type"=>"D");
   $recordArrayLines[] = array("field"=>"priceSubTotalNet","value"=>$t['priceSubTotalNet'],"type"=>"D");
   $idrecBasketLines=insertRecord("orders_lines",$recordArrayLines,0);	
  }
  //removeCart($cartID);

  $to=$custData->getCustomerEmail();
  $toEmailName=$custData->getCustomerFName();
  if(sendMailSMTPFromTemplate($to,$toEmailName,[],[],[],"toCustomerNewOrder",$idrecOrder,$idrecOrder,""))   
  {
   if(sendMailSMTPFromTemplate($generalData['e_senderEmail'],$generalData['e_senderName'],[],[],[],"toAdminNewOrder",$idrecOrder,$idrecOrder,""))
   {
    if($cmd=="paymentProcessAdmin")
    {
     unset($_SESSION['adminorder']);
     $msgArr=["reload"=>"Y","returnURL"=>$returnURL,"id_order"=>$idrecOrder,"orderprice"=>$totalToPay];
    }
    else
    {
     $msgArr=["reload"=>"Y","returnURL"=>$returnURL,"id_order"=>$idrecOrder,"orderprice"=>$_SESSION['basket']['totalToPay']];
    }
   }
   else
   {
    $msgArr=["reload"=>"N"];
   }

  }
  else
  {
   $msgArr=["reload"=>"N"];
  }    

  echo json_encode($msgArr);			
 }
 else
 {
  $msgArr=["reload"=>"N","notifHeader"=>"Order Error","notifMessage"=>"Something went wrong... Please contact us."];
  echo json_encode($msgArr);		
 }
 //prepare form to send to HandyPay
 //redirect to payment
 break;
}*/
}
