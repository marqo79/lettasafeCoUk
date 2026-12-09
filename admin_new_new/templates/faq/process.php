<?php
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	//print_r($_REQUEST);exit;
	
	switch($cmd){
  case "saveOrInsert":{
   if((!empty($uniqueID) && $uniqueID==decrypt_id($checkSum)) || (!empty($randkey) && $randkey==decrypt_id($checkSum))) {
   //if((int)$uniqueID === decrypt_id($checkSum) || (int)$uniqueID === 0) {
    $isInsert = empty($uniqueID);

    $validate=[];
    $validate[]=["field"=>"question","value"=>@$question];
    $validate[]=["field"=>"answer","value"=>@$answer];
    $validate[]=["field"=>"cke_answer","value"=>@$answer];
    $error_msg=validateForm($validate);

    if(count($error_msg)==0) {
     $recordArray=[];
     $imgToSave_img = !empty($newImgName_img_0) ? $newImgName_img_0 : ($existImgName_img_0 ?? '');

     if($isInsert) {
      $recordArray[] = ["field"=>"id_item","value"=>"","type"=>"E"];
     }

     $recordArray[] = ["field"=>"question","value"=>$question,"type"=>"S"];
     $recordArray[] = ["field"=>"answer","value"=>$answer,"type"=>"C"];
     $recordArray[] = ["field"=>"visible","value"=>$visible,"type"=>"YN"];
     $recordArray[] = ["field"=>"image","value"=>$imgToSave_img,"type"=>"X"];

     $theTable = "faq";

     if($isInsert) {
      $idrec = insertRecord($theTable, $recordArray, 0);

      // rename image
      if(!empty($imgToSave_img)) {
       $key = $fileUploadSettingId["img"];
       $oldPrefix = $fileUploadSetting[$key]["fileNamePrefix"] . '0_';
       $newPrefix = $fileUploadSetting[$key]["fileNamePrefix"] . $idrec . '_';
       $imgRenamed = str_replace($oldPrefix, $newPrefix, $imgToSave_img);

       $recordArrayImg[] = ["field"=>"image","value"=>$imgRenamed,"type"=>"X"];
       updateRecord($theTable, "id_item=".$idrec, $recordArrayImg, 0);

       foreach($fileUploadSetting[$key]["subfolders"] as $val) {
        $src = $document_root . $pathToShopimages . $val["path"] . $imgToSave_img;
        $dst = $document_root . $pathToShopimages . $val["path"] . $imgRenamed;
        if(is_file($src)) { rename($src, $dst); }
       }
      }

      $idUsed = $idrec;
     } else {
      updateRecord($theTable, "id_item=".$uniqueID, $recordArray, 0);
      $idUsed = $uniqueID;
     }

     
     
     $secIDs = explode(";", $selectedSectionsItemsIds);

     if(!$isInsert) {
      $secIDsNotIn = implode(",", $secIDs);
      if ($secIDsNotIn !== "") {$whereq = "id_item=".$uniqueID." and id_sec not in (".$secIDsNotIn.")";} 
      else {$whereq = "id_item=".$uniqueID;}      
      deleteRecordWhereQuery("faq_relations", $whereq, 0);
     }


     foreach($secIDs as $tt) {
      $recordArray2 = [];
      $recordArray2[] = ["field"=>"id_item","value"=>$idUsed,"type"=>"N"];
      $recordArray2[] = ["field"=>"id_sec","value"=>$tt,"type"=>"N"];
      insertRecord("faq_relations", $recordArray2, 0);
     }

     if(in_array($sid,$secIDs)) {
      $returnURL .= '?sid='.$sid;
     } else {
      $returnURL .= '?sid='.$secIDs[0];
     }

     $msgArr = [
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
     $returnURL .= '?sid='.$sid;
     $msgArr = [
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
    $msgArr = [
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
    deleteRecord("faq_relations","id_item",$uniqueID);
    deleteRecord("faq","id_item",$uniqueID);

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
		case "saveSortedItems":{
   if(!empty($sOrder) && !empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
				$itemIDs=explode(",",$sOrder);
				foreach($itemIDs as $pos => $itemid)
				{
					$sql= "UPDATE faq_relations SET pos = ".$pos." WHERE id_sec = ".$uniqueID." and id_item = ".$itemid.";";
					mysqli_query($pDB,$sql);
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
