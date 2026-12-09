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
    $validate[]=["field"=>"zone_name","value"=>@$zone_name];
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct				
     $selectedItems=rtrim($selectedItems,";");
     $countyList=rtrim($countyList,";");
     $recordArray=[];
     $recordArray[] = array("field"=>"zone_name","value"=>$zone_name,"type"=>"S");
     $recordArray[] = array("field"=>"freeAboveTotalOrder","value"=>$freeAboveTotalOrder,"type"=>"D");
     $recordArray[] = array("field"=>"highestShippingCap","value"=>$highestShippingCap,"type"=>"D");
     $recordArray[] = array("field"=>"countyList","value"=>$countyList.";","type"=>"C");
     $recordArray[] = array("field"=>"countryIDs","value"=>$selectedItems.";","type"=>"C");
     $theTable="shipping_zones";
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
			$validate[]=["field"=>"zone_name","value"=>@$zone_name];
			$error_msg=validateForm($validate);
			if(count($error_msg)==0)
			{//all correct				
				$selectedItems=rtrim($selectedItems,";");
				$countyList=rtrim($countyList,";");
				$recordArray=[];
				$recordArray[] = array("field"=>"id_item","value"=>"","type"=>"E");
				$recordArray[] = array("field"=>"zone_name","value"=>$zone_name,"type"=>"S");
				$recordArray[] = array("field"=>"freeAboveTotalOrder","value"=>$freeAboveTotalOrder,"type"=>"D");
				$recordArray[] = array("field"=>"highestShippingCap","value"=>$highestShippingCap,"type"=>"D");
				$recordArray[] = array("field"=>"countyList","value"=>$countyList.";","type"=>"C");
				$recordArray[] = array("field"=>"countryIDs","value"=>$selectedItems.";","type"=>"C");
				$idrec=insertRecord("shipping_zones",$recordArray,0);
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
			deleteRecord("shipping_zones","id_item",$uniqueID);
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