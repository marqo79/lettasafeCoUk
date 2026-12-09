<?php
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	//print_r($_REQUEST);exit;
	
	switch($cmd){
  case "saveOrInsertItemSection":{
   if((!empty($uniqueID) && $uniqueID==decrypt_id($checkSum)) || (!empty($randkey) && $randkey==decrypt_id($checkSum))) {
    $isInsert = empty($uniqueID);

    $validate=[];
    $validate[]=["field"=>"name","value"=>@$name];
    $error_msg=validateForm($validate);

    if(count($error_msg)==0) {
     $recordArray=[];
     $imgToSave_img = !empty($newImgName_img_0) ? $newImgName_img_0 : ($existImgName_img_0 ?? '');

     $recordArray[] = ["field"=>"name","value"=>$name,"type"=>"S"];
     $recordArray[] = ["field"=>"alias","value"=>replacechar($name),"type"=>"S"];
     $recordArray[] = ["field"=>"visible","value"=>$visible,"type"=>"YN"];
     $recordArray[] = ["field"=>"id_parent","value"=>$parentid,"type"=>"N"];
     $recordArray[] = ["field"=>"description","value"=>$description,"type"=>"C"];
     $recordArray[] = ["field"=>"image","value"=>$imgToSave_img,"type"=>"X"];

     $theTable = "faq_sections";

     if($isInsert) {
      $recordArray = array_merge([["field"=>"id_sec","value"=>"","type"=>"E"]], $recordArray);
      $idrec = insertRecord($theTable, $recordArray, 0);

      // RENAME IMAGE
      if(!empty($imgToSave_img)) {
       $key = $fileUploadSettingId["img"];
       $oldPrefix = $fileUploadSetting[$key]["fileNamePrefix"] . '0_';
       $newPrefix = $fileUploadSetting[$key]["fileNamePrefix"] . $idrec . '_';
       $imgRenamed = str_replace($oldPrefix, $newPrefix, $imgToSave_img);

       $recordArrayImg[] = ["field"=>"image","value"=>$imgRenamed,"type"=>"X"];
       updateRecord($theTable, "id_sec=".$idrec, $recordArrayImg, 0);

       foreach($fileUploadSetting[$key]["subfolders"] as $val) {
        $src = $document_root.$pathToShopimages.$val["path"].$imgToSave_img;
        $dst = $document_root.$pathToShopimages.$val["path"].$imgRenamed;
        if(is_file($src)) { rename($src, $dst); }
       }
      }
     } else {
      updateRecord($theTable, "id_sec=".$uniqueID, $recordArray, 0);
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
  
		case "saveItemSection":{
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    $validate=[];
    $validate[]=["field"=>"name","value"=>@$name];
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct				
     $recordArray=[];
     $recordArray[] = array("field"=>"name","value"=>$name,"type"=>"S");
     $recordArray[] = array("field"=>"alias","value"=>replacechar($name),"type"=>"S");
     $recordArray[] = array("field"=>"visible","value"=>$visible,"type"=>"YN");
     $recordArray[] = array("field"=>"id_parent","value"=>$parentid,"type"=>"N");
     $recordArray[] = array("field"=>"description","value"=>$description,"type"=>"C");
     $imgToSave_img = !empty($newImgName_img_0) ? $newImgName_img_0 : ($existImgName_img_0 ?? '');
     //if($newImgName_img_0!=''){$imgToSave_img=$newImgName_img_0;}else{$imgToSave_img=@$existImgName_img_0;}
     $recordArray[] = array("field"=>"image","value"=>$imgToSave_img,"type"=>"X");
     $theTable="faq_sections";
     $whereClause="id_sec=".$uniqueID;
     updateRecord($theTable,$whereClause,$recordArray,0);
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

		case "insertItemSection":{
   if(empty($uniqueID) && !empty($randkey) && $randkey==decrypt_id($checkSum))
   {
    $validate=[];
    $validate[]=["field"=>"name","value"=>@$name];
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct		
     $recordArray=[];
     $recordArray[] = array("field"=>"id_sec","value"=>"","type"=>"E");
     $recordArray[] = array("field"=>"name","value"=>$name,"type"=>"S");
     $recordArray[] = array("field"=>"alias","value"=>replacechar($name),"type"=>"S");
     $recordArray[] = array("field"=>"visible","value"=>$visible,"type"=>"YN");
     $recordArray[] = array("field"=>"id_parent","value"=>$parentid,"type"=>"N");
     $recordArray[] = array("field"=>"description","value"=>$description,"type"=>"C");
     $idrec=insertRecord("faq_sections",$recordArray,0);
     /*insert update img start*/
     $imgToRename = !empty($newImgName_img_0) ? $newImgName_img_0 : ($existImgName_img_0 ?? '');
     //if($newImgName_img_0!=''){$imgToRename=$newImgName_img_0;}else{$imgToRename=@$existImgName_img_0;}
     if(!empty($imgToRename))
     {
      $key=$fileUploadSettingId["img"];
      $fileNamePrefix=$fileUploadSetting[$key]["fileNamePrefix"].$uniqueID.'_';     
      $imgRenamed=str_replace($fileNamePrefix, $fileUploadSetting[$key]["fileNamePrefix"].$idrec."_", $imgToRename);
      $recordArrayImg[] = array("field"=>"image","value"=>$imgRenamed,"type"=>"X");
      $theTable="faq_sections";
      $whereClause="id_sec=".$idrec;
      updateRecord($theTable,$whereClause,$recordArrayImg,0);
      foreach($fileUploadSetting[$key]["subfolders"] as $val)
      {
       if(is_file($document_root.$pathToShopimages.$val["path"].$imgToRename)){rename($document_root.$pathToShopimages.$val["path"].$imgToRename,$document_root.$pathToShopimages.$val["path"].$imgRenamed);}
      }
     }
     /*insert update img end*/			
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

/*		case "deleteItem":{
			$returnURL.='?'.$urlTail;
			deleteRecord("faq_relations","id_item",$uniqueID);
			deleteRecord("faq","id_item",$uniqueID);
			$filesToDel = $fileNamePrefix;
			deleteImageWhenParentDeleted($filesToDel,$fileUploadSettingId);				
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
*/
  
		case "deleteSection":{
			if(!empty($urlTailParent)){$returnURL.='?'.$urlTailParent;}else{$returnURL.='?'.$urlTail;}
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    deleteRecord("faq_sections","id_sec",$uniqueID);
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
  
		case "saveSortedItemsSections":{
   if(!empty($sOrder) && !empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    $secIDs=explode(",",$sOrder);
				foreach($secIDs as $pos => $sid)
				{
					$sql= "UPDATE faq_sections SET position = ".$pos." WHERE id_sec = ".$sid.";";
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
