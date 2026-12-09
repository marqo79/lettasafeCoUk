<?php
$sqlMode=0;
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	//print_r($_REQUEST);exit;
	
	switch($cmd){
  case "saveOrInsertItemSection":{
   if ((int)$uniqueID == decrypt_id($checkSum) || (empty($uniqueID) && !empty($randkey) && $randkey == decrypt_id($checkSum))) {
    $isInsert = empty($uniqueID);
    $validate = [];
    //$varName = "name_" . $selectedAIcontent;
    $validate[] = ["field" => "name", "value" => @$name];
    $validate[] = ["field" => "metaTitle", "value" => @$metaTitle];
    $validate[] = ["field" => "metaDescription", "value" => @$metaDescription];
    
    /*$validate[] = ["field"=>"name_$selectedAIcontent","value"=>@${"name_$selectedAIcontent"}];
    $validate[] = ["field"=>"metaTitle_$selectedAIcontent","value"=>@${"metaTitle_$selectedAIcontent"}];
    $validate[] = ["field"=>"metaDescription_$selectedAIcontent","value"=>@${"metaDescription_$selectedAIcontent"}];    
    $validate[] = ["field" => "shortDescription", "value" => @$shortDescription];*/

    $error_msg = validateForm($validate);

    if (count($error_msg) == 0) {
     $recordArray = [];
     $recordArray[] = ["field" => "name", "value" => $name, "type" => "S"];
     //$recordArray[] = ["field"=>"name","value"=>${"name_$selectedAIcontent"},"type"=>"S"];
     $recordArray[] = ["field" => "shortDescription", "value" => $shortDescription, "type" => "C"];
     $recordArray[] = ["field" => "topSnippet", "value" => ${"topSnippetEditor_$selectedAItopSnippet"}, "type" => "C"];
     $recordArray[] = ["field" => "bottomSnippet", "value" => ${"bottomSnippetEditor_$selectedAIbottomSnippet"}, "type" => "C"];
     $recordArray[] = ["field" => "visible", "value" => $visible, "type" => "YN"];
     $recordArray[] = ["field" => "metaTitle", "value" => $metaTitle, "type" => "S"];
     $recordArray[] = ["field" => "metaDescription", "value" => $metaDescription, "type" => "S"];
     $recordArray[] = ["field" => "id_parent", "value" => $parentid, "type" => "N"];

     $imgToSave = !empty($newImgName_img_0) ? $newImgName_img_0 : ($existImgName_img_0 ?? '');

     if ($isInsert) {
      $recordArray = array_merge([["field" => "id_sec", "value" => "", "type" => "E"]], $recordArray);
      $idrec = insertRecord("sections", $recordArray, $sqlMode);

      if (!empty($imgToSave)) {
       $key = $fileUploadSettingId["img"];
       $oldPrefix = $fileUploadSetting[$key]["fileNamePrefix"] . '0_';
       $newPrefix = $fileUploadSetting[$key]["fileNamePrefix"] . $idrec . '_';
       $imgRenamed = str_replace($oldPrefix, $newPrefix, $imgToSave);

       $recordArrayImg[] = ["field" => "image", "value" => $imgRenamed, "type" => "X"];
       foreach ($fileUploadSetting[$key]["subfolders"] as $val) {
        $src = $document_root . $pathToShopimages . $val["path"] . $imgToSave;
        $dst = $document_root . $pathToShopimages . $val["path"] . $imgRenamed;
        if (is_file($src)) { rename($src, $dst); }
       }
       updateRecord("sections", "id_sec=" . $idrec, $recordArrayImg, $sqlMode);
      }

      $msgArr = ["reload" => "Y", "reloadafter" => "", "removerecordsIDs" => [], "returnURL" => $returnURL, "notifHeader" => "", "notifMessage" => "", "firldsRed" => "", "closeStatus" => ""];
     } else {
      $recordArray[] = ["field" => "image", "value" => $imgToSave, "type" => "X"];
      $res = updateRecord("sections", "id_sec=" . $uniqueID, $recordArray, $sqlMode);

      if ($res === 0) {
       $msgArr = ["reload" => "Y", "reloadafter" => "", "removerecordsIDs" => [], "returnURL" => $returnURL, "notifHeader" => "", "notifMessage" => "", "firldsRed" => "", "closeStatus" => ""];
      } else {
       $error_msg = ['name'];
       $msgArr = ["reload" => "N", "reloadafter" => "", "removerecordsIDs" => [], "returnURL" => $returnURL, "notifHeader" => "Form Error", "notifMessage" => "Section Name exists on Database", "firldsRed" => $error_msg, "closeStatus" => "show"];
      }
     }
    } else {
     $msgArr = ["reload" => "N", "reloadafter" => "", "removerecordsIDs" => [], "returnURL" => $returnURL, "notifHeader" => "Form Error", "notifMessage" => "Please enter required values.", "firldsRed" => $error_msg, "closeStatus" => "show"];
    }
   } else {
    $msgArr = ["reload" => "N", "reloadafter" => "Y", "removerecordsIDs" => [], "returnURL" => $returnURL, "notifHeader" => "Oooops. Something went wrong.", "notifMessage" => "Please refresh the page.", "firldsRed" => "", "closeStatus" => "show"];
   }
   echo json_encode($msgArr);
   break;
  }
  
		case "removeItemFromSection":{
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    deleteRecordWhereQuery("products_tree","id_item=".$uniqueID." and id_sec=".$id_sec,0);
    $msgArr=["reload"=>"Y","reloadafter"=>"","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"","notifMessage"=>"","firldsRed"=>"","closeStatus"=>"",];		
   }
   else
   {
    $msgArr=["reload"=>"N","reloadafter"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];				
   }
   echo json_encode($msgArr);	
   break;
		}	   
/*
		case "deleteItem":{
			$returnURL.='?'.$urlTail;
			deleteRecord("products_tree","id_item",$uniqueID);
			deleteRecord("products","id_item",$uniqueID);
			$filesToDel = $fileNamePrefix;
			deleteImageWhenParentDeleted($filesToDel,$fileUploadSettingId);	
			$msgArr=["reload"=>"Y","reloadafter"=>"","removerecordsIDs"=>[],"returnURL"=>$returnURL,notifHeader"=>"","notifMessage"=>"",firldsRed"=>"",closeStatus"=>"",];		
			echo json_encode($msgArr);
			break;
		}
 */
		case "deleteSection":{
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    $requestList=["sid"=>0];
    foreach($requestList as $m => $t){$$m=$_REQUEST[$m] ?? $t;/*echo $m.'->'.$$m.'<br>';*/}

    deleteRecord("sections","id_sec",$uniqueID,0);

    $fileNamePrefix=$fileUploadSetting[$fileUploadSettingId["img"]]["fileNamePrefix"].$uniqueID.'_';	
    $filesToDel = $fileNamePrefix;
    deleteImageWhenParentDeleted($filesToDel,$fileUploadSettingId["img"]);	

    $fileNamePrefix=$fileUploadSetting[$fileUploadSettingId["boximg"]]["fileNamePrefix"].$uniqueID.'_';	
    $filesToDel = $fileNamePrefix;
    deleteImageWhenParentDeleted($filesToDel,$fileUploadSettingId["boximg"]);	

    $msgArr=["reload"=>"Y","reloadafter"=>"","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifMessage"=>"","firldsRed"=>"","closeStatus"=>"",];		
   }
   else
   {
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
					$sql= "UPDATE sections SET position = ".$pos." WHERE id_sec = ".$sid.";";
					mysqli_query($pDB,$sql);
				}
    $msgArr=["reload"=>"Y","reloadafter"=>"","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"","notifMessage"=>"","firldsRed"=>"","closeStatus"=>"",];	
   }
   else
   {
    $msgArr=["reload"=>"N","reloadafter"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];				
   }
   echo json_encode($msgArr);	
   break;  
		}	
  case "carouselSave":{
			if($carousel!='')
			{
    $sqlInit= "UPDATE sections SET carouselVisible='N', carouselPosition = 999";
    mysqli_query($pDB,$sqlInit);    
				$secIDs=explode(",",$carousel);
				foreach($secIDs as $pos => $sid)
				{
					$sql= "UPDATE sections SET carouselVisible='Y',carouselPosition = ".$pos." WHERE id_sec = ".$sid.";";
					mysqli_query($pDB,$sql);
				}
			}   
			$msgArr=["reload"=>"Y","reloadafter"=>"","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"","notifMessage"=>"","firldsRed"=>"","closeStatus"=>"",];		
			echo json_encode($msgArr);   
   break;
  }
		case "search":{
			if(!empty($skey)){$urlTail="?page=1&skey=".$skey;$returnURL.=$urlTail;}
   $msgArr=["reload"=>"Y","reloadafter"=>"","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"","notifMessage"=>"","firldsRed"=>"","closeStatus"=>"",];
			echo json_encode($msgArr);
			break;
		}  
	}
}