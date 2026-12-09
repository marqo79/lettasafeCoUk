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
    $selectedItems=str_replace(";","','",$selectedItems);
    $stickyItems=str_replace(";","','",$stickyItems);
    $recordArray[] = array("field"=>"selected","value"=>"N","type"=>"S");
    $recordArray[] = array("field"=>"sticky","value"=>"N","type"=>"S");
    $theTable="country";
    $whereClause="";
    updateRecord($theTable,$whereClause,$recordArray,0);

    $recordArraySelected[] = array("field"=>"selected","value"=>"Y","type"=>"S");
    $whereClause="id_item in ('".$selectedItems."')";
    updateRecord($theTable,$whereClause,$recordArraySelected,0);

    $recordArraySticky[] = array("field"=>"sticky","value"=>"Y","type"=>"S");
    $whereClause="id_item in ('".$stickyItems."')";
    updateRecord($theTable,$whereClause,$recordArraySticky,0);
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
   {
    $msgArr=["reload"=>"N","reloadafter"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];				
   }
			echo json_encode($msgArr);
			break;
		}
	}
}