<?php
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
 //echo $cmd;
 $retURL=$pathAdminSlash.$fileSystem.$refOrderCodes[$returnURL]["url"];
 //exit;
	switch($cmd){
  case "saveItemQuoted":
  {
   $validate = [];
   $error_msg = validateForm($validate);

   if (count($error_msg) == 0) {
    $recordArray = [];
    if (isset($pay)) {$recordArray[] = ["field"=>"pay","value"=>$pay,"type"=>"YN"];}
    if (isset($delivered)) {$recordArray[] = ["field"=>"delivered","value"=>$delivered,"type"=>"YN"];   if ($delivered=="Y") {
      $deliveryDate = date("Y-m-d");
      if (!empty($delDate) && $delDate!='YYYY-MM-DD') {
       $deliveryDate = $delDate;
      }
      $recordArray[] = ["field"=>"deliveryDate","value"=>$deliveryDate,"type"=>"C"];
     }
    }
    if (isset($process)) {
     $recordArray[] = ["field"=>"process","value"=>$process,"type"=>"YN"];
     if ($process=="Y") {
      $processDate = date("Y-m-d H:i");
      if (!empty($procDate)) {
       $processDate = $procDate;
      }
      $recordArray[] = ["field"=>"processDate","value"=>$processDate,"type"=>"C"];
     }
    }
    if (isset($noteAdmin)) {
     $upJournal="";
     if($orderStatus=='QUOTE'){$upJournal=date("Y-m-d H:i")." :\n- Prices Quoted\n- Email to Customer with 'link to pay' sent\n---------------------\n";}
     $recordArray[]=["field"=>"noteAdmin","value"=>$upJournal.$noteAdmin,"type"=>"C"];
    }

    if (isset($pay) && $pay=='Y') {
     $recordArray[] = ["field"=>"token","value"=>"","type"=>"E"];
     $recordArray[] = ["field"=>"validToken","value"=>"","type"=>"E"];
    }

    if(isset($orderxf)){
     $dane_serialize_res=serialize($orderxf);
     //echo $dane_serialize_res;
    }
    $recordArray[] = array("field"=>"date","value"=>time(),"type"=>"N");
    $recordArray[] = array("field"=>"order_date","value"=>date('Y-m-d H:i:s', time()),"type"=>"C");    
    if(isset($companyname))   $recordArray[] = ["field"=>"companyname","value"=>$companyname,"type"=>"C"];
    if(isset($name))          $recordArray[] = ["field"=>"name","value"=>$name,"type"=>"S"];
    if(isset($phone))         $recordArray[] = ["field"=>"phone","value"=>$phone,"type"=>"C"];
    if(isset($email))         $recordArray[] = ["field"=>"email","value"=>$email,"type"=>"M"];
    if(isset($address1))      $recordArray[] = ["field"=>"address","value"=>$address1,"type"=>"S"];
    if(isset($address2))      $recordArray[] = ["field"=>"address2","value"=>$address2,"type"=>"S"];
    if(isset($town))          $recordArray[] = ["field"=>"city","value"=>$town,"type"=>"S"];
    if(isset($postcode))      $recordArray[] = ["field"=>"postcode","value"=>$postcode,"type"=>"S"];
    if(isset($country))       $recordArray[] = ["field"=>"country","value"=>$country,"type"=>"S"];
    if(isset($d_address1))    $recordArray[] = ["field"=>"daddress","value"=>$d_address1,"type"=>"S"];
    if(isset($d_address2))    $recordArray[] = ["field"=>"daddress2","value"=>$d_address2,"type"=>"S"];
    if(isset($d_town))        $recordArray[] = ["field"=>"dcity","value"=>$d_town,"type"=>"S"];
    if(isset($d_postcode))    $recordArray[] = ["field"=>"dpostcode","value"=>$d_postcode,"type"=>"S"];
    if(isset($d_country))     $recordArray[] = ["field"=>"dcountry","value"=>$d_country,"type"=>"S"];
    if(isset($typecontact))   $recordArray[] = ["field"=>"typecontact","value"=>$typecontact,"type"=>"S"];
    if(isset($additional_info)) $recordArray[] = ["field"=>"additional_info","value"=>$additional_info,"type"=>"S"];
    if(isset($contacted))     $recordArray[] = ["field"=>"contacted","value"=>$contacted,"type"=>"YN"];
    if(isset($priceTotal))    $recordArray[] = ["field"=>"price","value"=>$priceTotal,"type"=>"D"];
    if(isset($dane_serialize_res))    $recordArray[] = ["field"=>"inv_data","value"=>$dane_serialize_res,"type"=>"C"];
    if(isset($question))      $recordArray[] = ["field"=>"question","value"=>$pquestion,"type"=>"C"];
    
    $recordArray[] = ["field"=>"orderStatus","value"=>"PURCHASE","type"=>"S"];
    $token = bin2hex(openssl_random_pseudo_bytes(16));
    $tokenLong=$token.md5($email);
    $valid_minutes=60*12;
    $valid=time() + ($valid_minutes*60);
    $recordArray[] = array("field"=>"token","value"=>$tokenLong,"type"=>"S");
    $recordArray[] = array("field"=>"validToken","value"=>$valid,"type"=>"S");
    $recordArray[] = array("field"=>"tokenSentDate","value"=>date("Y-m-d H:i:s"),"type"=>"S");     

    // update
    $theTable="ordersNEW";
    $whereClause="id_invoice=".$uniqueID;
    updateRecord($theTable,$whereClause,$recordArray,0);
    //if(isMe()){updateRecord($theTable,$whereClause,$recordArray,1);}
    //else{updateRecord($theTable,$whereClause,$recordArray,0);}
    if(isset($email)){
     $to=$email;
     $toEmailName=$name;
     if(sendMailSMTPFromTemplate($to,$toEmailName,[],[],[],"toCustomerQuoteUpdate","",$tokenLong,""))
     {
      $msgArr=
      [
       "reload"=>"N",
       "reloadafter"=>"",
       "removerecordsIDs"=>[],
       "returnURL"=>$retURL,
       "notifHeader"=>"Quoted Order Email",
       "notifMessage"=>"Email with updated prices has been sent.",
       "firldsRed"=>"",
       "closeStatus"=>"show"
      ];
     }
     else
     {
      $msgArr=
      [
       "reload"=>"N",
       "reloadafter"=>"",
       "removerecordsIDs"=>[],
       "returnURL"=>$retURL,
       "notifHeader"=>"Quoted Order Email",
       "notifMessage"=>"Something went wrong.",
       "firldsRed"=>"",
       "closeStatus"=>"show"
      ];
     }      
    }
    else
    {
     //email error
     $msgArr=
     [
      "reload"=>"N",
      "reloadafter"=>"",
      "removerecordsIDs"=>[],
      "returnURL"=>$retURL,
      "notifHeader"=>"Quoted Order Email",
      "notifMessage"=>"Something went wrong.",
      "firldsRed"=>"",
      "closeStatus"=>"show"
     ];     
    }
   } else {
    $msgArr = [
     "reload"=>"N",
     "reloadafter"=>"",
     "removerecordsIDs"=>[],
     "returnURL"=>$retURL,
     "notifHeader"=>"Form Error",
     "notifMessage"=>$error_msgline,
     "firldsRed"=>$error_msg,
     "closeStatus"=>"show"
    ];
   }

   echo json_encode($msgArr);   
   break;
  }
  
  case "saveItem":
  case "saveItemFromView": {
   $validate = [];
   $error_msg = validateForm($validate);

   if (count($error_msg) == 0) {
    $recordArray = [];
    // --- pola wspólne ---
    if (isset($pay)) {
     $recordArray[] = ["field"=>"pay","value"=>$pay,"type"=>"YN"];
    }
    if (isset($delivered)) {
     $recordArray[] = ["field"=>"delivered","value"=>$delivered,"type"=>"YN"];
     if ($delivered=="Y") {
      $deliveryDate = date("Y-m-d");
      if (!empty($delDate) && $delDate!='YYYY-MM-DD') {
       $deliveryDate = $delDate;
      }
      $recordArray[] = ["field"=>"deliveryDate","value"=>$deliveryDate,"type"=>"C"];
     }
    }
    if (isset($process)) {
     $recordArray[] = ["field"=>"process","value"=>$process,"type"=>"YN"];
     if ($process=="Y") {
      $processDate = date("Y-m-d H:i");
      if (!empty($procDate)) {
       $processDate = $procDate;
      }
      $recordArray[] = ["field"=>"processDate","value"=>$processDate,"type"=>"C"];
     }
    }
    if (isset($noteAdmin)) {
     $upJournal="";
     if($orderStatus=='QUOTE'){$upJournal=date("Y-m-d H:i")." :<br>- Prices Quoted<br>- Email to Customer with 'link to pay' sent<br>---------------------<br>";}
     $recordArray[] = ["field"=>"noteAdmin","value"=>$upJournal.$noteAdmin,"type"=>"C"];
    }
    if (isset($pay) && $pay=='Y') {
     $recordArray[] = ["field"=>"token","value"=>"","type"=>"E"];
     $recordArray[] = ["field"=>"validToken","value"=>"","type"=>"E"];
    }
    // --- dodatkowe pola tylko z saveItem ---
    if ($cmd=="saveItem") 
    {
     if(isset($orderxf)){
      $dane_serialize_res=serialize($orderxf);
      //echo $dane_serialize_res;
     }
     if(isset($companyname))   $recordArray[] = ["field"=>"companyname","value"=>$companyname,"type"=>"C"];
     if(isset($name))          $recordArray[] = ["field"=>"name","value"=>$name,"type"=>"S"];
     if(isset($phone))         $recordArray[] = ["field"=>"phone","value"=>$phone,"type"=>"C"];
     if(isset($email))         $recordArray[] = ["field"=>"email","value"=>$email,"type"=>"M"];
     if(isset($address1))      $recordArray[] = ["field"=>"address","value"=>$address1,"type"=>"S"];
     if(isset($address2))      $recordArray[] = ["field"=>"address2","value"=>$address2,"type"=>"S"];
     if(isset($town))          $recordArray[] = ["field"=>"city","value"=>$town,"type"=>"S"];
     if(isset($postcode))      $recordArray[] = ["field"=>"postcode","value"=>$postcode,"type"=>"S"];
     if(isset($country))       $recordArray[] = ["field"=>"country","value"=>$country,"type"=>"S"];
     if(isset($d_address1))    $recordArray[] = ["field"=>"daddress","value"=>$d_address1,"type"=>"S"];
     if(isset($d_address2))    $recordArray[] = ["field"=>"daddress2","value"=>$d_address2,"type"=>"S"];
     if(isset($d_town))        $recordArray[] = ["field"=>"dcity","value"=>$d_town,"type"=>"S"];
     if(isset($d_postcode))    $recordArray[] = ["field"=>"dpostcode","value"=>$d_postcode,"type"=>"S"];
     if(isset($d_country))     $recordArray[] = ["field"=>"dcountry","value"=>$d_country,"type"=>"S"];
     if(isset($typecontact))   $recordArray[] = ["field"=>"typecontact","value"=>$typecontact,"type"=>"S"];
     if(isset($additional_info)) $recordArray[] = ["field"=>"additional_info","value"=>$additional_info,"type"=>"S"];
     if(isset($contacted))     $recordArray[] = ["field"=>"contacted","value"=>$contacted,"type"=>"YN"];
     if(isset($priceTotal))    $recordArray[] = ["field"=>"price","value"=>$priceTotal,"type"=>"D"];
     if(isset($dane_serialize_res))    $recordArray[] = ["field"=>"inv_data","value"=>$dane_serialize_res,"type"=>"C"];
     if(isset($question))      $recordArray[] = ["field"=>"question","value"=>$pquestion,"type"=>"C"];
    }
    // update
    $theTable="ordersNEW";
    $whereClause="id_invoice=".$uniqueID;
    updateRecord($theTable,$whereClause,$recordArray,0);
    $msgArr = [
     "reload"=>"Y",
     "reloadafter"=>"",
     "removerecordsIDs"=>[],
     "returnURL"=>$retURL,
     "notifHeader"=>"",
     "notifMessage"=>"",
     "firldsRed"=>"",
     "closeStatus"=>"",
    ];
   } else {
    $msgArr = [
     "reload"=>"N",
     "reloadafter"=>"",
     "removerecordsIDs"=>[],
     "returnURL"=>$retURL,
     "notifHeader"=>"Form Error",
     "notifMessage"=>$error_msgline,
     "firldsRed"=>$error_msg,
     "closeStatus"=>"show"
    ];
   }
   echo json_encode($msgArr);
   break;
  }
 
		case "search":{
			if(!empty($skey)){$urlTail="?page=1&skey=".$skey;}
			$msgArr=
			[
				"reload"=>"Y",
				"reloadafter"=>"",
				"removerecordsIDs"=>[],
				"returnURL"=>$retURL.$urlTail,
				"notifHeader"=>"",
				"notifMessage"=>"",
				"firldsRed"=>"",
				"closeStatus"=>"",
			];					
			echo json_encode($msgArr);
			break;
		}
		case "deleteItem":{
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
			deleteRecord("ordersNEW","id_invoice",$uniqueID);
			$msgArr=
			[
				"reload"=>"Y",
				"reloadafter"=>"",
				"removerecordsIDs"=>[],
				"returnURL"=>$retURL,
				"notifHeader"=>"",
				"notifMessage"=>"",
				"firldsRed"=>"",
				"closeStatus"=>"",
			];		
   }
   else
   {//!chsum
    $msgArr=["reload"=>"N","reloadafter"=>"Y","removerecordsIDs"=>[],"returnURL"=>$retURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];	
   }
   echo json_encode($msgArr);	
   break; 

		}
		case "deleteBulk":{
   if(!empty($ordersIDs))
   {
			//deleteRecord("ordersNEW","id_invoice",$uniqueID);
   $where="id_invoice in ($ordersIDs)";
   deleteRecordWhereQuery("ordersNEW", $where,0);
			$msgArr=
			[
				"reload"=>"Y",
				"reloadafter"=>"",
				"removerecordsIDs"=>[],
				"returnURL"=>$retURL,
				"notifHeader"=>"",
				"notifMessage"=>"",
				"firldsRed"=>"",
				"closeStatus"=>"",
			];		
   }
   else
   {//!chsum
    $msgArr=["reload"=>"N","reloadafter"=>"Y","removerecordsIDs"=>[],"returnURL"=>$retURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];	
   }
   echo json_encode($msgArr);	
   break; 

		}  
  case "convertAnswered":
  {
   if((!empty($uniqueID) && $uniqueID==decrypt_id($checkSum)) || (!empty($randkey) && $randkey==decrypt_id($checkSum))) {
    $orderNewInfo=rettieveOrderNewInfo($uniqueID,0);
    $recordArray=[];
    $recordArray[] = array("field"=>"orderStatus","value"=>"ANSWERED","type"=>"S");
    $whereClause="id_invoice=".$uniqueID;
    updateRecord("ordersNEW", $whereClause, $recordArray,0);    
    $msgArr=
    [
     "reload"=>"Y",
     "reloadafter"=>"",
     "removerecordsIDs"=>[],
     "returnURL"=>$retURL,
     "notifHeader"=>"Updated",
     "notifMessage"=>"Order Status uodated to ANSWERED.",
     "firldsRed"=>"",
     "closeStatus"=>"show"
    ];    
   } 
   echo json_encode($msgArr);
   break;   
  }
  case "questionReply":
  {
   if((!empty($uniqueID) && $uniqueID==decrypt_id($checkSum)) || (!empty($randkey) && $randkey==decrypt_id($checkSum))) {
    $validate=[];
    $validate[]=["field"=>"answer","value"=>@$answer];
    $error_msg=validateForm($validate);
    if(count($error_msg)==0) {
     $orderNewInfo=rettieveOrderNewInfo($uniqueID,0);
     $recordArray=[];
     $recordArray[] = array("field"=>"orderStatus","value"=>"ANSWERED","type"=>"S");
     $recordArray[] = array("field"=>"answer","value"=>$answer,"type"=>"C");
     $whereClause="id_invoice=".$uniqueID;
     updateRecord("ordersNEW", $whereClause, $recordArray,0);
     $to=$orderNewInfo["email"];
     $toEmailName=$orderNewInfo["name"];
     $designToken=$orderNewInfo["designToken"];
     //printR($orderNewInfo);exit;
     if(sendMailSMTPFromTemplate($to,$toEmailName,[],[],[],"toCustomerQuestionAnswer","",$uniqueID,""))
     {
      $msgArr=
      [
       "reload"=>"Y",
       "reloadafter"=>"",
       "removerecordsIDs"=>[],
       "returnURL"=>$retURL,
       "notifHeader"=>"Email with Reply",
       "notifMessage"=>"Email with a Reply has been sent.",
       "firldsRed"=>"",
       "closeStatus"=>"show"
      ];
     }
     else
     {
      $msgArr=
      [
       "reload"=>"N",
       "reloadafter"=>"",
       "removerecordsIDs"=>[],
       "returnURL"=>$retURL,
       "notifHeader"=>"Error Email with Reply",
       "notifMessage"=>"Something went wrong.",
       "firldsRed"=>"",
       "closeStatus"=>"show"
      ];
     }     
    }
    else
    {
     $msgArr = [
      "reload"=>"N",
      "reloadafter"=>"",
      "removerecordsIDs"=>[],
      "returnURL"=>$retURL,
      "notifHeader"=>"Form Error",
      "notifMessage"=>"Please enter required values.",
      "firldsRed"=>$error_msg,
      "closeStatus"=>"show",
     ];  
    }
   }
   else {
    $msgArr = [
     "reload"=>"N",
     "reloadafter"=>"Y",
     "removerecordsIDs"=>[],
     "returnURL"=>$retURL,
     "notifHeader"=>"Oooops. Something went wrong.",
     "notifMessage"=>"Please refresh the page.",
     "firldsRed"=>"",
     "closeStatus"=>"show"
    ];
   }

   echo json_encode($msgArr);
   break;
  }
  case "paymentLink":
  {
   /*$orderHeader=rettieveOrderHeader($uniqueID);
   if(!empty($orderHeader["customerID"]))
   {
    $custDetails=getCustomerData($orderHeader["customerID"]);
   }
   else
   {
    $custDetails["email"]=$orderHeader["email"];
   }  */
   $orderNewInfo=rettieveOrderNewInfo($uniqueID,0);
   //printR($orderHeader);
   //printR($custDetails);
   $recordArray=[];
   $token = bin2hex(openssl_random_pseudo_bytes(16));
   //$tokenLong = hash('sha256', $token . $custDetails["email"]);
   //$tokenLong=$token.md5($custDetails["email"]);
   $tokenLong=$token.md5($orderNewInfo["email"]);
   $valid_minutes=60*12;
   $valid=time() + ($valid_minutes*60);
   $recordArray[] = array("field"=>"token","value"=>$tokenLong,"type"=>"S");
   $recordArray[] = array("field"=>"validToken","value"=>$valid,"type"=>"S");
   $recordArray[] = array("field"=>"tokenSentDate","value"=>date("Y-m-d H:i:s"),"type"=>"S");
   $whereClause="id_invoice=".$uniqueID;
   updateRecord("ordersNEW", $whereClause, $recordArray,0);
   $to=$orderNewInfo["email"];
   $toEmailName=$orderNewInfo["name"];
   if(sendMailSMTPFromTemplate($to,$toEmailName,[],[],[],"toCustomerPaymentLink","",$tokenLong,""))
   {
    $msgArr=
				[
					"reload"=>"N",
					"reloadafter"=>"",
					"removerecordsIDs"=>[],
					"returnURL"=>$retURL,
					"notifHeader"=>"Link to Pay",
					"notifMessage"=>"Email with link to pay has been sent.",
					"firldsRed"=>"",
					"closeStatus"=>"show"
				];
   }
   else
   {
    $msgArr=
				[
					"reload"=>"N",
					"reloadafter"=>"",
					"removerecordsIDs"=>[],
					"returnURL"=>$retURL,
					"notifHeader"=>"Error Link to Pay",
					"notifMessage"=>"Something went wrong.",
					"firldsRed"=>"",
					"closeStatus"=>"show"
				];
   }
   echo json_encode($msgArr);
   break;
  }
  case "rateOrderPrompt":
  {
   $orderHeader=rettieveOrderHeader($uniqueID);
   if(!empty($orderHeader["customerID"]))
   {
    $custDetails=getCustomerData($orderHeader["customerID"]);
   }
   else
   {
    $custDetails["email"]=$orderHeader["email"];
   }    
   $recordArray=[];
   $recordArray[] = array("field"=>"reviewPromptDate","value"=>date("Y-m-d"),"type"=>"C");
   $whereClause="id_invoice=".$uniqueID;
  // updateRecord("ordersNEW", $whereClause, $recordArray);
   $listConcatFields=["reviewPromptDate"];
   updateRecordConcatenate("ordersNEW",$listConcatFields,$whereClause,$recordArray,0);
   $to=$custDetails["email"];
   $toEmailName=$custDetails["forename"];

   if(sendMailSMTPFromTemplate($to,$toEmailName,[],[],[],"toCustomerOrderReview",$uniqueID,$uniqueID,""))
   {
    $msgArr=
				[
					"reload"=>"N",
					"reloadafter"=>"",
					"removerecordsIDs"=>[],
					"returnURL"=>$retURL,
					"notifHeader"=>"Link to Review",
					"notifMessage"=>"Email with prompt to review has been sent.",
					"firldsRed"=>"",
					"closeStatus"=>"show"
				];				
   }
   else
   {
    $msgArr=
				[
					"reload"=>"N",
					"reloadafter"=>"",
					"removerecordsIDs"=>[],
					"returnURL"=>$retURL,
					"notifHeader"=>"Error Link to Review",
					"notifMessage"=>"Something went wrong.",
					"firldsRed"=>"",
					"closeStatus"=>"show"
				];
   }
   echo json_encode($msgArr);
   break;   
  }
  case "downloadCSVorders":
  {
			$msgArr=
			[
				"reload"=>"N",
				"reloadafter"=>"",
				"removerecordsIDs"=>[],
				"returnURL"=>"",
				"notifHeader"=>"",
				"notifMessage"=>"",
				"firldsRed"=>"",
				"closeStatus"=>"",
			];				
   echo json_encode($msgArr);	
   break;
  }  
	}
}
