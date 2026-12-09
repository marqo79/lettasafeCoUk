<?php
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	//print_r($_REQUEST);exit;	
	
	switch($cmd){
  case "saveOrInsertItemSection":{
   if (
    (!empty($uniqueID) && $uniqueID == decrypt_id($checkSum)) ||
    (empty($uniqueID) && !empty($randkey) && $randkey == decrypt_id($checkSum))
   ) {
    $isInsert = empty($uniqueID);
    if ($isInsert) { $uniqueID = $randkey; }

    $validate = [];
    $validate[] = ["field" => "name", "value" => @$name];
    $validate[] = ["field" => "metaTitle", "value" => @$metaTitle];
    $validate[] = ["field" => "metaDescription", "value" => @$metaDescription];
    $validate[] = ["field" => "shortDescription", "value" => @$shortDescription];
    $error_msg = validateForm($validate);

    if (count($error_msg) == 0) {
     $recordArray = [];
     $recordArrayImg = [];

     $recordArray[] = ["field" => "name", "value" => $name, "type" => "S"];
     $recordArray[] = ["field" => "shortDescription", "value" => $shortDescription, "type" => "C"];
     $recordArray[] = ["field" => "topSnippet", "value" => $topSnippet, "type" => "C"];
     $recordArray[] = ["field" => "bottomSnippet", "value" => $bottomSnippet, "type" => "C"];
     $recordArray[] = ["field" => "visible", "value" => $visible, "type" => "YN"];
     $recordArray[] = ["field" => "metaTitle", "value" => $metaTitle, "type" => "S"];
     $recordArray[] = ["field" => "metaDescription", "value" => $metaDescription, "type" => "S"];
     $recordArray[] = ["field" => "id_parent", "value" => $parentid, "type" => "N"];

     if ($isInsert) {
      $recordArray[] = ["field" => "id_sec", "value" => "", "type" => "E"];
      $idrec = insertRecord("sections", $recordArray, 0);
     } else {
      $idrec = $uniqueID;
      $res = updateRecord("sections", "id_sec=".$idrec, $recordArray, 0);
      if ($res !== 0) {
       $error_msg = ['name'];
       echo json_encode([
        "reload"=>"N", "reloadafter"=>"", "removerecordsIDs"=>[], "returnURL"=>$returnURL,
        "notifHeader"=>"Form Error", "notifMessage"=>"Section Name exists on Database",
        "firldsRed"=>$error_msg, "closeStatus"=>"show"
       ]);
       break;
      }
     }

     /* RENAME IMAGE – Your Holy Method */
     $imgToSave_img = !empty($newImgName_img_0) ? $newImgName_img_0 : ($existImgName_img_0 ?? '');
     if (!empty($imgToSave_img)) {
      $key = $fileUploadSettingId["img"];
      $oldPrefix = $fileUploadSetting[$key]["fileNamePrefix"] . '0_';
      $newPrefix = $fileUploadSetting[$key]["fileNamePrefix"] . $idrec . '_';
      $imgRenamed = str_replace($oldPrefix, $newPrefix, $imgToSave_img);

      $recordArrayImg[] = ["field" => "image", "value" => $imgRenamed, "type" => "X"];

      foreach ($fileUploadSetting[$key]["subfolders"] as $val) {
       $oldPath = $document_root.$pathToShopimages.$val["path"].$imgToSave_img;
       $newPath = $document_root.$pathToShopimages.$val["path"].$imgRenamed;
       if (is_file($oldPath)) {
        rename($oldPath, $newPath);
       }
      }
     }

     if (count($recordArrayImg) > 0) {
      updateRecord("sections", "id_sec=".$idrec, $recordArrayImg, 0);
     }

     $msgArr = [
      "reload"=>"Y", "reloadafter"=>"", "removerecordsIDs"=>[],
      "returnURL"=>$returnURL, "notifHeader"=>"", "notifMessage"=>"",
      "firldsRed"=>"", "closeStatus"=>""
     ];
    } else {
     $msgArr = [
      "reload"=>"N", "reloadafter"=>"", "removerecordsIDs"=>[],
      "returnURL"=>$returnURL, "notifHeader"=>"Form Error",
      "notifMessage"=>"Please enter required values.",
      "firldsRed"=>$error_msg, "closeStatus"=>"show"
     ];
    }
   } else {
    $msgArr = [
     "reload"=>"N", "reloadafter"=>"Y", "removerecordsIDs"=>[],
     "returnURL"=>$returnURL, "notifHeader"=>"Oooops. Something went wrong.",
     "notifMessage"=>"Please refresh the page.",
     "firldsRed"=>"", "closeStatus"=>"show"
    ];
   }
   echo json_encode($msgArr);
   break;
  }
 
		case "deleteSection":{
   if(!empty($urlTailParent)){$returnURL.='?'.$urlTailParent;}else{$returnURL.='?'.$urlTail;}
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    if(!empty($urlTail)){$returnURL.='?sid='.$urlTail;}
    deleteRecord("articles_sections","id_sec",$uniqueID);
    $fileNamePrefix=$fileUploadSetting[$fileUploadSettingId["img"]]["fileNamePrefix"].$uniqueID.'_';	
    $filesToDel = $fileNamePrefix;
    deleteImageWhenParentDeleted($filesToDel,$fileUploadSettingId["img"]);	
    $msgArr=["reload"=>"Y","reloadafter"=>"N","returnURL"=>$returnURL,"notifHeader"=>"","notifMessage"=>"","firldsRed"=>"","closeStatus"=>"show"];
   }
   else
   {//!chsum
    $msgArr=["reload"=>"N","reloadafter"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];	
   }
   echo json_encode($msgArr);	
   break; 
		}
		case "removeItemFromSection":{
   if(!empty($urlTail)){$returnURL.='?sid='.$urlTail;}
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
				deleteRecordWhereQuery("articles_relations","id_item=".$uniqueID." and id_sec=".$id_sec);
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
		case "saveSortedItemsSections":{
   if(!empty($sOrder) && !empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
				$secIDs=explode(",",$sOrder);
				foreach($secIDs as $pos => $sid)
				{
					$sql= "UPDATE articles_sections SET position = ".$pos." WHERE id_sec = ".$sid.";";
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