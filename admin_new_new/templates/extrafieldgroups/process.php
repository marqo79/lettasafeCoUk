<?php
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	//print_r($_REQUEST);
	//printR($fileUploadSetting[$fileUploadSettingId]);
	//echo $fileNamePrefix;exit;
	switch($cmd){
  case "saveOrInsertItemSection":{
   if((!empty($uniqueID) && $uniqueID==decrypt_id($checkSum)) || (!empty($randkey) && $randkey==decrypt_id($checkSum))) {
    $isInsert = empty($uniqueID);

    $validate=[];
    $validate[]=["field"=>"selector_efg","value"=>@$selector_efg];
    $validate[]=["field"=>"selecetxt_efg","value"=>@$selecetxt_efg];
    $validate[]=["field"=>"name_efg","value"=>@$name_efg];
    $validate[]=["field"=>"imageMaxSize","value"=>@$imageMaxSize];
    $error_msg=validateForm($validate);

    if(count($error_msg)==0) {
     $recordArray=[];
     if($imageMaxSize<300){$imageMaxSize=300;}

     $recordArray[] = array("field"=>"selector_efg","value"=>strtoupper($selector_efg),"type"=>"USTRICT");
     $recordArray[] = array("field"=>"standalone_efg","value"=>$standalone_efg,"type"=>"YN");
     //$recordArray[] = array("field"=>"addNoneOption","value"=>$addNoneOption,"type"=>"YN");
     $recordArray[] = array("field"=>"selectionmode_efg","value"=>$selectionmode_efg,"type"=>"USTRICT");
     $recordArray[] = array("field"=>"selecetxt_efg","value"=>$selecetxt_efg,"type"=>"S");
     $recordArray[] = array("field"=>"name_efg","value"=>strtoupper($name_efg),"type"=>"S");
     $recordArray[] = array("field"=>"imageMaxSize","value"=>$imageMaxSize,"type"=>"D");
     $recordArray[] = array("field"=>"imageResizeRatio","value"=>$imageResizeRatio,"type"=>"S");
     $recordArray[] = array("field"=>"efield","value"=>"Y","type"=>"YN");

     $theTable="extrafield_groups";

     if($isInsert) {
      $recordArray = array_merge([["field"=>"id_sec","value"=>"","type"=>"E"]], $recordArray);
      $idrec = insertRecord($theTable, $recordArray, 0);
     } else {
      $whereClause="id_sec=".$uniqueID;
      updateRecord($theTable, $whereClause, $recordArray, 0);
     }

     $msgArr=[
      "reload"=>"Y",
      "reloadafter"=>"",
      "removerecordsIDs"=>[],
      "returnURL"=>$returnURL,
      "notifHeader"=>"",
      "notifMessage"=>"",
      "firldsRed"=>"",
      "closeStatus"=>""
     ];
    } else {
     $msgArr=[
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
   } else {
    $msgArr=[
     "reload"=>"N",
     "reloadafter"=>"Y",
     "removerecordsIDs"=>[],
     "returnURL"=>$returnURL,
     "notifHeader"=>"Oooops. Something went wrong.",
     "notifMessage"=>"Please refresh the page.",
     "firldsRed"=>"",
     "closeStatus"=>"show"
    ];
   }

   echo json_encode($msgArr);
   break;
  }
	
		case "deleteItem":{
			$returnURL.='?'.$urlTail;
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    deleteRecord("extrafields","id_item",$uniqueID);
    $fileNamePrefix=$fileUploadSetting[$fileUploadSettingId["img"]]["fileNamePrefix"].$uniqueID.'_';	
    $filesToDel = $fileNamePrefix;
    deleteImageWhenParentDeleted($filesToDel,$fileUploadSettingId["img"]);				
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
   {//!chsum
    $msgArr=["reload"=>"N","reloadafter"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];	
   }
			echo json_encode($msgArr);
			break;
		}
		
		case "deleteSection":{
   $returnURL=strtok($returnURL, '?');
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    deleteRecord("extrafield_groups","id_sec",$uniqueID,0);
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
   {//!chsum
    $msgArr=["reload"=>"N","reloadafter"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];	
   }
   echo json_encode($msgArr);	
   break; 
		}		
	}
}