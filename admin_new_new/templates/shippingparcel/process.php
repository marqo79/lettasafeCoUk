<?php
if(isset($_SESSION['adminuser']))
{
 foreach($_REQUEST as $m => $t){$$m=$t;}
 switch($cmd){
  case "saveItem":{
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    $validate=[];
    $validate[]=["field"=>"parcelType","value"=>@$parcelType];
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct				
     $recordArray=[];
     $recordArray[] = array("field"=>"parcelType","value"=>$parcelType,"type"=>"S");
     $theTable="shipping_parcelTypes";
     $whereClause="id_item=".$uniqueID;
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

  case "insertItem":{
   $validate=[];
   $validate[]=["field"=>"parcelType","value"=>@$parcelType];
   $error_msg=validateForm($validate);
   if(count($error_msg)==0)
   {//all correct				
    $recordArray=[];
    $recordArray[] = array("field"=>"id_item","value"=>"","type"=>"E");
    $recordArray[] = array("field"=>"parcelType","value"=>$parcelType,"type"=>"S");
    $idrec=insertRecord("shipping_parcelTypes",$recordArray,0);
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

  case "deleteItem":{
   deleteRecord("shipping_parcelTypes","id_item",$uniqueID);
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
   echo json_encode($msgArr);
   break;
  }
 }
}