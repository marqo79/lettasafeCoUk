<?php
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	//print_r($_REQUEST);exit;	
	switch($cmd){
		case "saveItem":{
			//print_r($price);
			foreach($price as $m=>$t)
			{
				foreach($t as $m2=>$t2)
				{
					$recordArray=[];
					$recordArray[] = array("field"=>"zoneID","value"=>$m,"type"=>"N");
					$recordArray[] = array("field"=>"parcelID","value"=>$m2,"type"=>"N");
					$recordArray[] = array("field"=>"retailNetPrice","value"=>$t2["retailNetPrice"],"type"=>"D");
					$recordArray[] = array("field"=>"retailAdditional","value"=>$t2["retailAdditional"],"type"=>"D");
					$recordArray[] = array("field"=>"tradeNetPrice","value"=>$t2["tradeNetPrice"],"type"=>"D");
					$recordArray[] = array("field"=>"tradeAdditional","value"=>$t2["tradeAdditional"],"type"=>"D");
					if(!insertRecord("shipping_rates",$recordArray,0))
					{
						$whereClause="zoneID=".$m." and parcelID=".$m2;
						updateRecord("shipping_rates",$whereClause,$recordArray,0);
					}
				}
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
