<?php
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	//print_r($_REQUEST);exit;
	$fileNamePrefix="";
	switch($cmd){
		case "saveItem":{
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    $validate=[];
    $validate[]=["field"=>"name","value"=>@$name];
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct	
     $recordArray=[];
     /*update article*/
     $recordArray[] = array("field"=>"name","value"=>$name,"type"=>"S");
     $recordArray[] = array("field"=>"description_admin","value"=>$description_admin,"type"=>"C");
     $recordArray[] = array("field"=>"description_cust","value"=>$description_cust,"type"=>"C");
     $recordArray[] = array("field"=>"enabled","value"=>$enabled,"type"=>"YN");
     $recordArray[] = array("field"=>"defaultpay","value"=>$defaultpay,"type"=>"YN");
     $theTable="gateways";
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
  case "setDefaultPay":
  {
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    $recordArrayOld=[];
    $recordArrayOld[] = array("field"=>"defaultpay","value"=>"N","type"=>"YN");
    $theTable="gateways";
    $whereClause="1=1";
    updateRecord($theTable,$whereClause,$recordArrayOld,0);    

    /*update article*/
    $recordArray=[];
    $recordArray[] = array("field"=>"defaultpay","value"=>"Y","type"=>"YN");
    $theTable="gateways";
    $whereClause="id_item=".$uniqueID;
    updateRecord($theTable,$whereClause,$recordArray,0);   
   }
   else
   {
    $msgArr=["reload"=>"N","dataReloadURL"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];				
   }
   echo json_encode($msgArr);	
   break;    
  }
		case "saveSortedItems":{
   if(!empty($sOrder) && !empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    $itemIDs=explode(",",$sOrder);
				foreach($itemIDs as $pos => $itemid)
				{
					$sql= "UPDATE gateways SET position = ".$pos." WHERE id_item = ".$itemid.";";
					mysqli_query($pDB,$sql);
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
   }
   else
   {
    $msgArr=["reload"=>"N","reloadafter"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];				
   }
   echo json_encode($msgArr);	
   break;
  }		
	}
}
