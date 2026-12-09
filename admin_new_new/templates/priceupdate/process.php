<?php
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	$arrayXFItemsUsed=[];
	$arrayXFItemsNotUsed=[];
	switch($cmd){
  case "csvupload_xf":
  {
   $table="extrafields";
   $fields_to_update=["tradeNetPrice_ef","retailNetPrice_ef"];
   $where_field=["id_item"];
   $delimiter="|";
   $enclosure ='"';
   //printR($_REQUEST);
   $csvNew=getCsvData($table,$fields_to_update,$where_field,$delimiter ,$enclosure);
   $msgArr=
			[
				"reload"=>"N",
				"reloadafter"=>"",
				"removerecordsIDs"=>[],
				"returnURL"=>$returnURL,
				"notifHeader"=>"",
				"notifMessage"=>"",
				"firldsRed"=>"",
				"closeStatus"=>"",
    "csvNew"=>$csvNew,
    "cmd"=>"upload_xfcsv",
			];
   echo json_encode($msgArr);
   break;
  } 
  case "csvupload_prod":
  {
   $table="products";
   $fields_to_update=["tradeNetPrice","retailNetPrice"];
   $where_field=["id_item"];
   $delimiter="|";
   $enclosure ='"';
   //printR($_REQUEST);
   $csvNew=getCsvData($table,$fields_to_update,$where_field,$delimiter ,$enclosure);
   $msgArr=
			[
				"reload"=>"N",
				"reloadafter"=>"",
				"removerecordsIDs"=>[],
				"returnURL"=>$returnURL,
				"notifHeader"=>"",
				"notifMessage"=>"",
				"firldsRed"=>"",
				"closeStatus"=>"",
    "csvNew"=>$csvNew,
    "cmd"=>"upload_prodcsv",
			];   
   echo json_encode($msgArr);
   break;
  }
  case "downloadCSVproducts":
  {
			$msgArr=
			[
				"reload"=>"N",
				"reloadafter"=>"",
				"removerecordsIDs"=>[],
				"returnURL"=>$pathAdminSlash."login.php",
				"notifHeader"=>"",
				"notifMessage"=>"",
				"firldsRed"=>"",
				"closeStatus"=>"",
			];				
   echo json_encode($msgArr);	
   break;
  }
  case "downloadCSVxtrafields":
  {
			$msgArr=
			[
				"reload"=>"N",
				"reloadafter"=>"",
				"removerecordsIDs"=>[],
				"returnURL"=>$pathAdminSlash."login.php",
				"notifHeader"=>"",
				"notifMessage"=>"",
				"firldsRed"=>"",
				"closeStatus"=>"",
			];	
   echo json_encode($msgArr);	
   break;
  }   
  case "savePrices":
		{
			foreach($price as $m=>$t)
			{
    $recordArray=[];
    if($t["retailNetPrice"]>=0 && is_numeric($t["retailNetPrice"])){$recordArray[] = array("field"=>"retailNetPrice","value"=>$t["retailNetPrice"],"type"=>"D");}
    if($t["tradeNetPrice"]>=0 && is_numeric($t["tradeNetPrice"])){$recordArray[] = array("field"=>"tradeNetPrice","value"=>$t["tradeNetPrice"],"type"=>"D");}
    $whereClause="id_item=".$m;
    if(count($recordArray)>0){updateRecord("products",$whereClause,$recordArray,0);}
   }    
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

  case "saveXFPrices":
		{
			foreach($price as $m=>$t)
			{
    $recordArray=[];
    if($t["retailNetPrice_ef"]>=0 && is_numeric($t["retailNetPrice_ef"])){$recordArray[] = array("field"=>"retailNetPrice_ef","value"=>$t["retailNetPrice_ef"],"type"=>"D");}
    if($t["tradeNetPrice_ef"]>=0 && is_numeric($t["tradeNetPrice_ef"])){$recordArray[] = array("field"=>"tradeNetPrice_ef","value"=>$t["tradeNetPrice_ef"],"type"=>"D");}
    $whereClause="id_item=".$m;
    if(count($recordArray)>0){updateRecord("extrafields",$whereClause,$recordArray,0);}
   }    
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

