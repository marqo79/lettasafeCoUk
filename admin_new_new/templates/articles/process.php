<?php
$sqlMode=0;
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
//	print_r($_REQUEST);exit;
	$date=date("Y-m-d H:i:s");
	switch($cmd){
  case "saveOrInsert":{
   if((!empty($uniqueID) && $uniqueID==decrypt_id($checkSum)) || (!empty($randkey) && $randkey==decrypt_id($checkSum))) {
    $isInsert = empty($uniqueID);
    $validate = [];
    $varName = "name_" . $selectedAIcontent;
    $validate[] = ["field"=>"name_$selectedAIcontent","value"=>@${"name_$selectedAIcontent"}];
    $validate[] = ["field"=>"metaTitle_$selectedAIcontent","value"=>@${"metaTitle_$selectedAIcontent"}];
    $validate[] = ["field"=>"metaDescription_$selectedAIcontent","value"=>@${"metaDescription_$selectedAIcontent"}];
    $validate[] = ["field"=>"prefixlink","value"=>@$prefixlink];
    //printR($validate);
    $error_msg = validateForm($validate);
    if(count($error_msg)==0) {
     $recordArray = [];
     if($isInsert) {
      $recordArray[] = ["field"=>"id_item", "value"=>"", "type"=>"E"];
     }
     $imgToSave_img = !empty($newImgName_img_0) ? $newImgName_img_0 : ($existImgName_img_0 ?? '');
     $recordArray[] = ["field"=>"name","value"=>${"name_$selectedAIcontent"},"type"=>"S"];
//     $recordArray[] = ["field"=>"content","value"=>${"contentEditor_$selectedAIcontent"},"type"=>"C"];
     $recordArray[] = ["field"=>"content","value"=>${"contentEditor_$selectedAIcontent"},"type"=>"C"];
     
     $recordArray[] = ["field"=>"date","value"=>$date,"type"=>"C"];
     $recordArray[] = ["field"=>"visible","value"=>$visible,"type"=>"YN"];
     $recordArray[] = ["field"=>"metaTitle","value"=>${"metaTitle_$selectedAIcontent"},"type"=>"S"];
     $recordArray[] = ["field"=>"metaDescription","value"=>${"metaDescription_$selectedAIcontent"},"type"=>"S"];
     $recordArray[] = ["field"=>"prefixlink","value"=>$prefixlink,"type"=>"S"];
     $recordArray[] = ["field"=>"image","value"=>$imgToSave_img,"type"=>"X"];
     $secIDs = explode(";",$selectedSectionsItemsIds);
     if($isInsert) {
      $idrec = insertRecord("articles", $recordArray, $sqlMode);
      // dodaj relacje
      foreach($secIDs as $secID) {
       $recordArray2 = [];
       $recordArray2[] = ["field"=>"id_item","value"=>$idrec,"type"=>"N"];
       $recordArray2[] = ["field"=>"id_sec","value"=>$secID,"type"=>"N"];
       insertRecord("articles_relations",$recordArray2,0);
      }
      // rename image
      if(!empty($imgToSave_img)) {
       $key = $fileUploadSettingId["img"];
       $oldPrefix = $fileUploadSetting[$key]["fileNamePrefix"] . '0_'; // fix
       $newPrefix = $fileUploadSetting[$key]["fileNamePrefix"] . $idrec . '_';
       $imgRenamed = str_replace($oldPrefix, $newPrefix, $imgToSave_img);
       $recordArrayImg[] = ["field"=>"image","value"=>$imgRenamed,"type"=>"X"];
       updateRecord("articles", "id_item=".$idrec, $recordArrayImg, 0);
       foreach($fileUploadSetting[$key]["subfolders"] as $val) {
        $src = $document_root . $pathToShopimages . $val["path"] . $imgToSave_img;
        $dst = $document_root . $pathToShopimages . $val["path"] . $imgRenamed;
        if(is_file($src)) { rename($src, $dst); }
       }
      }
      $idUsed = $idrec;
     } else {
      updateRecord("articles", "id_item=".$uniqueID, $recordArray, $sqlMode);
      $idUsed = $uniqueID;
      // usuń stare relacje niepotrzebne
      $secIDsNotIn = implode(",", $secIDs);
      if ($secIDsNotIn !== "") {$whereq = "id_item=".$uniqueID." and id_sec not in (".$secIDsNotIn.")";} 
      else {$whereq = "id_item=".$uniqueID;}
      deleteRecordWhereQuery("articles_relations", $whereq, $sqlMode);

      foreach($secIDs as $secID) {
       $recordArray2 = [];
       $recordArray2[] = ["field"=>"id_item","value"=>$uniqueID,"type"=>"N"];
       $recordArray2[] = ["field"=>"id_sec","value"=>$secID,"type"=>"N"];
       insertRecord("articles_relations",$recordArray2,$sqlMode);
      }
     }

     if(str_contains($refferalURL, 'abcview')) {
      $returnURL = $refferalURL;
     } else {
      if(in_array($sid, $secIDs)) {
       $returnURL .= '?sid='.$sid;
      } else {
       $returnURL .= '?sid='.$secIDs[0];
      }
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
     if(str_contains($refferalURL, 'abcview')) {
      $returnURL = $refferalURL;
     } else {
      $returnURL .= '?sid='.$sid;
     }

     $msgArr = [
      "reload"=>"N",
      "reloadafter"=>"Y",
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
  
 
		/*repeated in both sections and items folders, correct*/
  
		case "deleteItem":{
   if(!empty($urlTail)){$returnURL.='?sid='.$urlTail;}
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    
    deleteRecord("articles_relations","id_item",$uniqueID);
    deleteRecord("articles","id_item",$uniqueID,0);

    $fileNamePrefix=$fileUploadSetting[$fileUploadSettingId["img"]]["fileNamePrefix"].$uniqueID.'_';	
    $filesToDel = $fileNamePrefix;
    deleteImageWhenParentDeleted($filesToDel,$fileUploadSettingId["img"]);	
    $msgArr=
    [
     "reload"=>"Y",
     "reloadafter"=>"N",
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
					$sql= "UPDATE articles_relations SET pos = ".$pos." WHERE id_sec = ".$uniqueID." and id_item = ".$itemid.";";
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