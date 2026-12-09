<?php
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	//print_r($_REQUEST);exit;	
	switch($cmd){
  case "getLinkToModal":
  {
   $fields=["emailTmplFilePreview","emailTmplName"];
   $emaildata=getEmailTemplate($uniqueID,"",$fields);
   $urlmodal=$modalurl.'?file='.$emaildata["emailTmplFilePreview"];
   $msgModalArr=["urlmodal"=>$urlmodal,"file"=>$emaildata["emailTmplFilePreview"],"emailTmplName"=>$emaildata["emailTmplName"]];
   echo json_encode($msgModalArr);
   break;
  }
  
  
  case "sendEmailtoAdminPreview":
  {
   $fields=["emailTmplName","defaultParamSubject","defaultParamLInk","emailTmplFilePreview"];
   $emaildata=getEmailTemplate($uniqueID,"",$fields);
   if(sendMailSMTPFromTemplate($generalData['e_senderEmail'],$generalData['e_senderName'],[],[],[],$emaildata["emailTmplName"],$emaildata["defaultParamSubject"],$emaildata["defaultParamLInk"],""))
   {
    $msgArr=
				[
					"reload"=>"N",
					"dataReloadURL"=>"",
					"reloadafter"=>[],
					"returnURL"=>"",
					"notifHeader"=>"Email Preview Sent",
					"notifMessage"=>"Check your email....",
					"firldsRed"=>"",
					"closeStatus"=>""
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
					"notifHeader"=>"Email Preview Not Sent",
					"notifMessage"=>"Something went wrong....",
					"firldsRed"=>"",
					"closeStatus"=>""				
				];
   }
   echo json_encode($msgArr);
   break;
  }  
 }
}