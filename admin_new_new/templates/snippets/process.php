<?php
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
//	print_r($_REQUEST);exit;
	switch($cmd){
		case "saveItem":{
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    $validate=[];
    $validate[]=["field"=>"title","value"=>@$title];
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct				
     $recordArray=[];
     /*update article*/
     $recordArray[] = array("field"=>"title","value"=>$title,"type"=>"F");
     $recordArray[] = array("field"=>"content","value"=>$content,"type"=>"C");
     $theTable="snippets";
     $whereClause="id_item=".$uniqueID;
     updateRecord($theTable,$whereClause,$recordArray,0);
     $returnURL=$refferalURL;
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
     if(str_contains($refferalURL, 'abcview')){$returnURL=$refferalURL;}else{$returnURL.='?sid='.$sid;}    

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
			$validate[]=["field"=>"title","value"=>@$title];
			$error_msg=validateForm($validate);
			if(count($error_msg)==0)
			{//all correct				
				$recordArray=[];
				//foreach($_REQUEST as $m => $t){echo ' ...'.$m.'='.$t.' ';}		
				$recordArray[] = array("field"=>"id_item","value"=>"","type"=>"E");
				$recordArray[] = array("field"=>"title","value"=>$title,"type"=>"F");
				$recordArray[] = array("field"=>"content","value"=>$content,"type"=>"C");
				$idrec=insertRecord("snippets",$recordArray,0);
    $returnURL=$refferalURL;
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
    if(str_contains($refferalURL, 'abcview')){$returnURL=$refferalURL;}else{$returnURL.='?sid='.$sid;}  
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
   //print_r($_REQUEST);exit;
   echo json_encode($msgArr);
			break;
		}
		/*repeated in both sections and items folders, correct*/
		case "deleteItem":{
			$returnURL.='?'.$urlTail;
			deleteRecord("snippets","id_item",$uniqueID);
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