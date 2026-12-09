<?php
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	//print_r($_REQUEST);exit;	
	switch($cmd){
  case "pruneCartsN":
  {
   $fields=["emailTmplFilePreview","emailTmplName"];
   $emaildata=getEmailTemplate($uniqueID,"",$fields);
   $urlmodal=$modalurl.'?file='.$emaildata["emailTmplFilePreview"];
   $msgModalArr=["urlmodal"=>$urlmodal,"file"=>$emaildata["emailTmplFilePreview"],"emailTmplName"=>$emaildata["emailTmplName"]];
   echo json_encode($msgModalArr);
   break;
  }
  
  
  case "pruneCartsNoCustomer":
  {
   $fields=["emailTmplName","defaultParamSubject","defaultParamLInk","emailTmplFilePreview"];
   $emaildata=getEmailTemplate($uniqueID,"",$fields);
   if(sendMailSMTPFromTemplate($generalData['e_senderEmail'],$generalData['e_senderName'],[],[],[],$emaildata["emailTmplName"],$emaildata["defaultParamSubject"],$emaildata["defaultParamLInk"],""))
   {
    $msgArr=
				[
					"reload"=>"N",
					"reloadafter"=>"",
					"removerecordsIDs"=>[],
					"returnURL"=>"",
					"notifHeader"=>"Carts Deleted",
					"notifMessage"=>"Abandoned carts you selected are deleted",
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
					"returnURL"=>"",
					"notifHeader"=>"Carts Not Deleted",
					"notifMessage"=>"Something went wrong....",
					"firldsRed"=>"",
					"closeStatus"=>"show"
				];
   }
   echo json_encode($msgArr);
   break;
  } 
  
  
  case "pruneCartsWithCustomer":
  case "pruneCartsWithNoCustomer":
  {
   if($cmd=="pruneCartsWithCustomer"){deletePruneCartsRecords(30,"withCustomerID");}
   if($cmd=="pruneCartsWithNoCustomer"){deletePruneCartsRecords(30,"withNocustomerID");}
   $msgArr=
			[
				"reload"=>"Y",
				"reloadafter"=>"",
				"removerecordsIDs"=>[],
				"returnURL"=>$returnURL,
				"notifHeader"=>"Carts Deleted",
				"notifMessage"=>"Abandoned carts you selected are deleted",
				"firldsRed"=>"",
				"closeStatus"=>"show"
			];
   echo json_encode($msgArr);
   break;
  }   
 }
}