<?php
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	//print_r($_REQUEST);exit;	
	switch($cmd){
		case "saveItem":{
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    $validate=[];
    $validate[]=["field"=>"reviewsGapPromptDays","value"=>(int)@$reviewsGapPromptDays];
    $validate[]=["field"=>"reviewsGapPokeDays","value"=>(int)@$reviewsGapPokeDays];
    $validate[]=["field"=>"reviewsGapLeaveDays","value"=>(int)@$reviewsGapLeaveDays];   
    $validate[]=["field"=>"reviewRejectIfNoReply","value"=>(int)@$reviewRejectIfNoReply];   
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct
     $recordArray=[];
     $recordArray[] = array("field"=>"reviewsGapPromptDays","value"=>$reviewsGapPromptDays,"type"=>"N");
     $recordArray[] = array("field"=>"reviewsGapPokeDays","value"=>$reviewsGapPokeDays,"type"=>"N");
     $recordArray[] = array("field"=>"reviewsGapLeaveDays","value"=>$reviewsGapLeaveDays,"type"=>"N");
     $recordArray[] = array("field"=>"reviewRejectIfNoReply","value"=>$reviewRejectIfNoReply,"type"=>"N");
     $theTable="general";
     $whereClause="id_item=1";
     updateRecord($theTable,$whereClause,$recordArray,0);
     $msgArr=
     [
      "reload"=>"Y",
      "reloadafter"=>"",
      "removerecordsIDs"=>[],
      "returnURL"=>$returnURL,
      "notifHeader"=>"",
      "notifMessage"=>"",
      "firldsRed"=>"",
      "closeStatus"=>"",
     ];		
    }
    else
    {//error
     $returnURL.='?sid='.$sid;
     $msgArr=
     [
      "reload"=>"N",
      "reloadafter"=>"",
      "removerecordsIDs"=>[],
      "returnURL"=>$returnURL,
      "notifHeader"=>"Form Error",
      "notifMessage"=>"Please enter required values.",
      "firldsRed"=>$error_msg,
      "closeStatus"=>"show"
     ];				
    } 
   }
   else
   {
    $msgArr=["reload"=>"N","reloadafter"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];				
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
				//printR($custDetails);
    $toEmailName=$custDetails["forename"];
    $to=$custDetails["email"];
   }
   else
   {
    $toEmailName=$orderHeader["forename"];
    $to=$orderHeader["email"];
   } 
   $recordArray=[];
   $token = bin2hex(openssl_random_pseudo_bytes(16));
   $tokenLong=$token.md5($to);   
   $recordArray[] = array("field"=>"tokenReview","value"=>$tokenLong,"type"=>"S");
   $whereClause="id_item=".$uniqueID;
   updateRecord("orders_headers", $whereClause, $recordArray);   
   
   $recordArray[] = array("field"=>"reviewPromptDate","value"=>date("Y-m-d"),"type"=>"C");
//   $whereClause="id_item=".$uniqueID;
   $listConcatFields=["reviewPromptDate"];
   updateRecordConcatenate("orders_headers",$listConcatFields,$whereClause,$recordArray,0);
   
   
   if(sendMailSMTPFromTemplate($to,$toEmailName,[],[],[],"toCustomerOrderReview","",$tokenLong,""))
   {
				$msgArr=
				[
					"reload"=>"N",
					"reloadafter"=>$returnURL,
					"removerecordsIDs"=>["rec_".$uniqueID],
					"returnURL"=>$returnURL,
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
					"reloadafter"=>$returnURL,
					"removerecordsIDs"=>[],
					"returnURL"=>$returnURL,
					"notifHeader"=>"Error Link to Review",
					"notifMessage"=>"Something went wrong.",
					"firldsRed"=>"",
					"closeStatus"=>"show"
				];
   }
   echo json_encode($msgArr);
   break;   
  }
  case "rejectReview":
  {
   $recordArray=[];
   $reviewData=getLastRecReviewData($uniqueID);
   //printR($reviewData);
   $recordArray[] = array("field"=>"status","value"=>"REJECTED","type"=>"S");
   $theTable="reviews";
   $whereClause="orderID=".$uniqueID;
   updateRecord($theTable,$whereClause,$recordArray,0);   
   $msgArr=
			[
				"reload"=>"Y",
				"reloadafter"=>"",
				"removerecordsIDs"=>[],
				"returnURL"=>$returnURL,
				"notifHeader"=>"New Review Reply",
				"notifMessage"=>"Email with prompt to review has been sent.",
				"firldsRed"=>"",
				"closeStatus"=>"show"
			];
   echo json_encode($msgArr); 
   break;
  }
  case "acceptReview":
  {
   $recordArray=[];
   $reviewData=getLastRecReviewData($uniqueID);
   //printR($reviewData);
   $recordArray[] = array("field"=>"status","value"=>"PUBLISHED","type"=>"S");
   $theTable="reviews";
   $whereClause="orderID=".$uniqueID;
   updateRecord($theTable,$whereClause,$recordArray,0);   
   $msgArr=
			[
				"reload"=>"Y",
				"reloadafter"=>"",
				"removerecordsIDs"=>[],
				"returnURL"=>$returnURL,
				"notifHeader"=>"New Review Reply",
				"notifMessage"=>"Email with prompt to review has been sent.",
				"firldsRed"=>"",
				"closeStatus"=>"show"
			];
			echo json_encode($msgArr); 
   break;
  }  
  case "replyReview":
  {
   $validate=[];
			$validate[]=["field"=>"revtxt_".$uniqueID,"value"=>@$revtxt];   
			$error_msg=validateForm($validate);
			if(count($error_msg)==0)
   {//all correct
    $reviewData=getLastRecReviewData($uniqueID);
    //printR($reviewData);
    $recordArrayRevPre=[];
    $recordArrayRevPre[] = array("field"=>"status","value"=>"REPLIED","type"=>"S");
    $theTable="reviews";
    $whereClause="orderID=".$uniqueID;
    updateRecord($theTable,$whereClause,$recordArrayRevPre,0);     
    $recordArrayRev=[];
    $recordArrayRev[] = array("field"=>"id_item","value"=>"","type"=>"E");
    $recordArrayRev[] = array("field"=>"parentID","value"=>$reviewData["id_item"],"type"=>"M");
    $recordArrayRev[] = array("field"=>"date","value"=>date("Y-m-d H:i"),"type"=>"C");
    $recordArrayRev[] = array("field"=>"revFrom","value"=>"ADMIN","type"=>"S");
    $recordArrayRev[] = array("field"=>"revTo","value"=>"CUSTOMER","type"=>"S");
    $recordArrayRev[] = array("field"=>"orderID","value"=>$uniqueID,"type"=>"M");
    $recordArrayRev[] = array("field"=>"customerID","value"=>$reviewData["customerID"],"type"=>"M");
    $recordArrayRev[] = array("field"=>"cTitle","value"=>$reviewData["cTitle"],"type"=>"S");
    $recordArrayRev[] = array("field"=>"cFName","value"=>$reviewData["cFName"],"type"=>"S");
    $recordArrayRev[] = array("field"=>"cSName","value"=>$reviewData["cSName"],"type"=>"S");
    $recordArrayRev[] = array("field"=>"cEmail","value"=>$reviewData["cEmail"],"type"=>"M");
    $recordArrayRev[] = array("field"=>"cTown","value"=>$reviewData["cTown"],"type"=>"S");
    $recordArrayRev[] = array("field"=>"cCountry","value"=>$reviewData["cCountry"],"type"=>"S");
    $recordArrayRev[] = array("field"=>"txtbody","value"=>$revtxt,"type"=>"C");
    $recordArrayRev[] = array("field"=>"status","value"=>"REPLIED","type"=>"S");
    $recordArrayRev[] = array("field"=>"rating","value"=>$reviewData["rating"],"type"=>"S");
    $recordArrayRev[] = array("field"=>"review_origin","value"=>"WEBSITE","type"=>"S");
    $idrecRev=insertRecord("reviews",$recordArrayRev,0);
    
    $orderHeader=rettieveOrderHeader($uniqueID);
    if(!empty($orderHeader["customerID"]))
    {
     $custDetails=getCustomerData($custID);
     $toEmailName=$custDetails["forename"];
     $to=$custDetails["email"];
    }
    else
    {
     $toEmailName=$orderHeader["forename"];
     $to=$orderHeader["email"];
    }     
    
    $recordArray=[];
    $token = bin2hex(openssl_random_pseudo_bytes(16));
    $tokenLong=$token.md5($to);   
    $recordArray[] = array("field"=>"tokenReview","value"=>$tokenLong,"type"=>"S");
    $recordArray[] = array("field"=>"reviewPromptDate","value"=>date("Y-m-d"),"type"=>"C");
    $whereClause="id_item=".$uniqueID;
    updateRecord("orders_headers", $whereClause, $recordArray);     
    
    $listConcatFields=["reviewPromptDate"];
    updateRecordConcatenate("orders_headers",$listConcatFields,$whereClause,$recordArray,0);   

    if(sendMailSMTPFromTemplate($to,$toEmailName,[],[],[],"toCustomerOrderReviewReply","",$tokenLong,""))
    {
					$msgArr=
					[
						"reload"=>"Y",
						"reloadafter"=>"",
						"removerecordsIDs"=>[],
						"returnURL"=>$returnURL,
						"notifHeader"=>"New Review Reply",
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
						"returnURL"=>$returnURL,
						"notifHeader"=>"Error Review Reply",
						"notifMessage"=>"Something went wrong.",
						"firldsRed"=>"",
						"closeStatus"=>"show"
					];
    }
   }
			else
			{//error
				$msgArr=
				[
					"reload"=>"N",
					"reloadafter"=>"",
					"removerecordsIDs"=>[],
					"returnURL"=>$returnURL,
					"notifHeader"=>"Form Error",
					"notifMessage"=>"Please enter required values.",
					"firldsRed"=>$error_msg,
					"closeStatus"=>"show"
				];
			}    
   echo json_encode($msgArr);   
   break;
  }
	}
}