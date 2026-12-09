<?php
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	//print_r($_REQUEST);exit;	
	switch($cmd){
		case "saveItem":{
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    $validate=[];
    $validate[]=["field"=>"name_ef","value"=>@$name_ef];
    if($existImgName_img_0==="" && $newImgName_img_0===""){$validate[]=["field"=>"formImageWrapper","value"=>""];}
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct
     $recordArray=[];
     $recordArray[] = array("field"=>"name_ef","value"=>$name_ef,"type"=>"X");
     $recordArray[] = array("field"=>"colour_code","value"=>"","type"=>"S");
     $recordArray[] = array("field"=>"targetplace","value"=>"HIGHLIGHT","type"=>"S");
     $recordArray[] = array("field"=>"user_entry","value"=>"N","type"=>"YN");
     $recordArray[] = array("field"=>"canbuy","value"=>"N","type"=>"YN");
     $recordArray[] = array("field"=>"captiontxt","value"=>$name_ef,"type"=>"X");
     $imgToSave_img = !empty($newImgName_img_0) ? $newImgName_img_0 : ($existImgName_img_0 ?? '');
     //if($newImgName_img_0!=''){$imgToSave_img=$newImgName_img_0;}else{$imgToSave_img=@$existImgName_img_0;}
     $recordArray[] = array("field"=>"hintimage","value"=>$imgToSave_img,"type"=>"X");

     $theTable="extrafields";
     $whereClause="id_item=".$uniqueID;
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
		case "insertItem":{

			$validate=[];
			$validate[]=["field"=>"name_ef","value"=>@$name_ef];
   if($existImgName_img_0==="" && $newImgName_img_0===""){$validate[]=["field"=>"formImageWrapper","value"=>""];}
			$error_msg=validateForm($validate);
			if(count($error_msg)==0)
			{//all correct
				$recordArray=[];
				$recordArray[] = array("field"=>"id_item","value"=>"","type"=>"E");
				$recordArray[] = array("field"=>"name_ef","value"=>$name_ef,"type"=>"X");

				$recordArray[] = array("field"=>"colour_code","value"=>"","type"=>"S");
				$recordArray[] = array("field"=>"targetplace","value"=>"HIGHLIGHT","type"=>"S");
				$recordArray[] = array("field"=>"user_entry","value"=>"N","type"=>"YN");
				$recordArray[] = array("field"=>"canbuy","value"=>"N","type"=>"YN");
				$recordArray[] = array("field"=>"captiontxt","value"=>$name_ef,"type"=>"X");
				$idrec=insertRecord("extrafields",$recordArray,0);
				/*insert update img start*/
    $imgToRename = !empty($newImgName_img_0) ? $newImgName_img_0 : ($existImgName_img_0 ?? '');
				//if($newImgName_img_0!=''){$imgToRename=$newImgName_img_0;}else{$imgToRename=@$existImgName_img_0;}
				if(!empty($imgToRename))
				{
     $key=$fileUploadSettingId["img"];
     $fileNamePrefix=$fileUploadSetting[$key]["fileNamePrefix"].$uniqueID.'_';     
					$imgRenamed=str_replace($fileNamePrefix, $fileUploadSetting[$key]["fileNamePrefix"].$idrec."_", $imgToRename);     

     $recordArrayImg[] = array("field"=>"hintimage","value"=>$imgRenamed,"type"=>"X");
					$theTable="extrafields";
					$whereClause="id_item=".$idrec;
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
				echo json_encode($msgArr);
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
				];				echo json_encode($msgArr);
			}
			break;
		}
		case "deleteItem":{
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
			echo json_encode($msgArr);
			break;
		}
	}
}