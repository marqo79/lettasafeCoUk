<?php
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	$arrayXFItemsUsed=[];
	$arrayXFItemsNotUsed=[];
	switch($cmd){
  case "downloadCSVproducts":
  {
   $sql="SELECT id_item,code,name,visible,tradeNetPrice,retailNetPrice from products order by code asc";
   $allItems=getAllRecords($sql);
   $date=date("Y-m-d H:i:s");
   array_csv_download( $allItems,$downloadFileName.'_'.$date.'.csv',"|",'"' );
   break;
  }
  case "downloadCSVxtrafields":
  {
   $sql="SELECT xf.id_item,xf.name_ef,xf.targetplace,xf.retailNetPrice_ef,xf.tradeNetPrice_ef FROM extrafields as xf where xf.targetplace!='HIGHLIGHT' order by xf.targetplace,xf.name_ef";
   $allItems=getAllRecords($sql);
   $date=date("Y-m-d H:i:s");
   $usedintxt="-not used-";
   foreach($allItems as $m=> $t)
   {
    $usedintxt="-not used-";
    $sql4efprod="SELECT xfp.id_prod FROM products_extrafields as xfp WHERE xfp.id_item = '".$t["id_item"]."'";
    $result = mysqli_query($pDB,$sql4efprod);
    if(mysqli_num_rows($result)>0){
     $allEFieldsProd=[];
     while ($row = mysqli_fetch_array($result))
     {
      $allEFieldsProd[] = $row[0];
     }
    }				
    if(!empty($allEFieldsProd))
    {
     $usedSql="select code,name from products where id_item in(".implode(",",$allEFieldsProd).");";
     $result = mysqli_query($pDB,$usedSql);
     if(mysqli_num_rows($result)>0){
      $usedin=[];
      while ($row = mysqli_fetch_array($result))
      {
       $usedin[] = $row[0];
      }
     }						
     $usedintxt=implode(", ",$usedin);
    }
    $allItems[$m]["usedin"]=$usedintxt;
   }
   array_csv_download( $allItems,$downloadFileName.'_'.$date.'.csv',"|",'"' );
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

