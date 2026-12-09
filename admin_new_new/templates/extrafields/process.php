<?php
$sqlMode=0;
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	//print_r($_REQUEST);//exit;
	//$fileNamePrefix=@$fileUploadSetting[$fileUploadSettingId]["fileNamePrefix"].$uniqueID.'_';
	switch($cmd){
  case "saveOrInsert": {
   if (
    (!empty($uniqueID) && $uniqueID == decrypt_id($checkSum)) || (empty($uniqueID) && !empty($randkey) && $randkey == decrypt_id($checkSum))) {
    $isInsert = empty($uniqueID);

    $validate = [];
    $validate[] = ["field" => "name_ef", "value" => @$name_ef];
    $validate[] = ["field" => "targetplace", "value" => @$targetplace];
    $error_msg = validateForm($validate);

    if (count($error_msg) == 0) {
     $recordArray = [];
     if ($isInsert) {
      $recordArray[] = ["field" => "id_item", "value" => "", "type" => "E"];
     }

     $recordArray[] = ["field" => "name_ef", "value" => $name_ef, "type" => "S"];
     $recordArray[] = ["field" => "codeSKU", "value" => $codeSKU, "type" => "S"];
     $recordArray[] = ["field" => "price_ef", "value" => $price_ef, "type" => "D"];
     //$recordArray[] = ["field" => "retailNetPrice_ef", "value" => $retailNetPrice_ef, "type" => "D"];
     //$recordArray[] = ["field" => "tradeNetPrice_ef", "value" => $tradeNetPrice_ef, "type" => "D"];
     $recordArray[] = ["field" => "colour_code", "value" => $colour_code, "type" => "S"];
     $recordArray[] = ["field" => "targetplace", "value" => $targetplace, "type" => "S"];
     $recordArray[] = ["field" => "user_entry", "value" => $user_entry, "type" => "YN"];
     $recordArray[] = ["field" => "canbuy", "value" => $canbuy, "type" => "YN"];
     $recordArray[] = ["field" => "captiontxt", "value" => $captiontxt, "type" => "S"];
     $recordArray[] = ["field" => "typeEntry", "value" => $typeEntry, "type" => "S"];
     $recordArray[] = ["field" => "limitFromChar", "value" => $limitFromChar, "type" => "N"];
     $recordArray[] = ["field" => "limitToChar", "value" => $limitToChar, "type" => "N"];
     $recordArray[] = ["field" => "validateNFrom", "value" => $validateNFrom, "type" => "N"];
     $recordArray[] = ["field" => "validateNTo", "value" => $validateNTo, "type" => "N"];
     $recordArray[] = ["field" => "promptText", "value" => $promptText, "type" => "S"];
     $recordArray[] = ["field" => "validationError", "value" => $validationError, "type" => "S"];
     $recordArray[] = ["field" => "admin_note", "value" => $admin_note, "type" => "C"];

     $imgToSave_img = !empty($newImgName_dXF_0) ? $newImgName_dXF_0 : ($existImgName_dXF_0 ?? '');
     $recordArray[] = ["field" => "hintimage", "value" => $imgToSave_img, "type" => "X"];

     $key = $fileUploadSettingId["dXF"];

     if ($isInsert) {
      $idrec = insertRecord("extrafields", $recordArray, 0);
     } else {
      updateRecord("extrafields", "id_item=" . $uniqueID, $recordArray, 0);
      $idrec = $uniqueID;
     }

     if ($isInsert && !empty($imgToSave_img)) {
      $oldPrefix = $fileUploadSetting[$key]["fileNamePrefix"] . '0_';
      $newPrefix = $fileUploadSetting[$key]["fileNamePrefix"] . $idrec . '_';
      $imgRenamed = str_replace($oldPrefix, $newPrefix, $imgToSave_img);

      if ($imgRenamed != $imgToSave_img) {
       $recordArrayImg[] = ["field" => "hintimage", "value" => $imgRenamed, "type" => "X"];
       updateRecord("extrafields", "id_item=" . $idrec, $recordArrayImg, $sqlMode);

       foreach ($fileUploadSetting[$key]["subfolders"] as $val) {
        $src = $document_root . $pathToShopimages . $val["path"] . $imgToSave_img;
        $dst = $document_root . $pathToShopimages . $val["path"] . $imgRenamed;
        if (is_file($src)) { rename($src, $dst); }
       }
      }
     }


     if (!empty($itemsave) && count($itemsave) > 0) {
      foreach ($itemsave as $m => $t) {
       $pid = $m;
       foreach ($t as $mmut => $ttut) {
        $prodHintImg = @$ttut[$uniqueID]["imageProduct"];
        $prodHintCaption = @$ttut[$uniqueID]["prodCaptiontxt"];
        $recordArrayXF = [];
        $recordArrayXF[] = ["field" => "id_prod", "value" => $pid, "type" => "S"];
        $recordArrayXF[] = ["field" => "hintimage", "value" => $prodHintImg, "type" => "C"];
        $recordArrayXF[] = ["field" => "hintimage_show", "value" => $ttut[$uniqueID]["hintimage_show"], "type" => "S"];
        $recordArrayXF[] = ["field" => "captiontxt", "value" => $prodHintCaption, "type" => "C"];
        //$recordArrayXF[] = ["field" => "captiontxt_show", "value" => $ttut[$uniqueID]["captiontxt_show"], "type" => "S"];
        $recordArrayXF[] = ["field" => "captiontxt_show", "value" => (isset($ttut["captiontxt_show"]) && $ttut["captiontxt_show"] !== '') ? $ttut["captiontxt_show"] : 'N', "type"  => "S"];

        if (!empty($recordArrayXF)) {
         updateRecord("products_extrafields", "id_prod=" . $pid . " and id_item=" . $idrec, $recordArrayXF, $sqlMode);
        }
       }
      }
     }

     if (empty($s)) { $s = 'ALL'; }
     $msgArr = [
      "reload" => "Y",
      "reloadafter" => "",
      "removerecordsIDs" => [],
      "returnURL" => $returnURL,
      "notifHeader" => "",
      "notifMessage" => "",
      "firldsRed" => "",
      "closeStatus" => ""
     ];
    } else {
     $msgArr = [
      "reload" => "N",
      "reloadafter" => "",
      "removerecordsIDs" => [],
      "returnURL" => $returnURL,
      "notifHeader" => "Form Error",
      "notifMessage" => "Please enter required values.",
      "firldsRed" => $error_msg,
      "closeStatus" => "show"
     ];
    }
   } else {
    $msgArr = [
     "reload" => "N",
     "reloadafter" => "Y",
     "removerecordsIDs" => [],
     "returnURL" => $returnURL,
     "notifHeader" => "Oooops. Something went wrong.",
     "notifMessage" => "Please refresh the page.",
     "firldsRed" => "",
     "closeStatus" => "show"
    ];
   }
   echo json_encode($msgArr);
   break;
  }

 
  
  
		case "saveItem":{
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    //echo '12';
    $validate=[];
    $validate[]=["field"=>"name_ef","value"=>@$name_ef];
    $validate[]=["field"=>"targetplace","value"=>@$targetplace];
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct
     $recordArray=[];
     $recordArray[] = array("field"=>"name_ef","value"=>$name_ef,"type"=>"S");
     $recordArray[] = array("field"=>"codeSKU","value"=>$codeSKU,"type"=>"S");
     $recordArray[] = array("field"=>"price_ef","value"=>$price_ef,"type"=>"D");
     //$recordArray[] = array("field"=>"retailNetPrice_ef","value"=>$retailNetPrice_ef,"type"=>"D");
     //$recordArray[] = array("field"=>"tradeNetPrice_ef","value"=>$tradeNetPrice_ef,"type"=>"D");
     $recordArray[] = array("field"=>"colour_code","value"=>$colour_code,"type"=>"S");
     $recordArray[] = array("field"=>"targetplace","value"=>$targetplace,"type"=>"S");
     $recordArray[] = array("field"=>"user_entry","value"=>$user_entry,"type"=>"YN");
     $recordArray[] = array("field"=>"canbuy","value"=>$canbuy,"type"=>"YN");
     $recordArray[] = array("field"=>"captiontxt","value"=>$captiontxt,"type"=>"S");
     $recordArray[] = array("field"=>"typeEntry","value"=>$typeEntry,"type"=>"S");
     $recordArray[] = array("field"=>"limitFromChar","value"=>$limitFromChar,"type"=>"N");
     $recordArray[] = array("field"=>"limitToChar","value"=>$limitToChar,"type"=>"N");
     $recordArray[] = array("field"=>"validateNFrom","value"=>$validateNFrom,"type"=>"N");
     $recordArray[] = array("field"=>"validateNTo","value"=>$validateNTo,"type"=>"N");
     $recordArray[] = array("field"=>"promptText","value"=>$promptText,"type"=>"S");
     $recordArray[] = array("field"=>"validationError","value"=>$validationError,"type"=>"S");
     $recordArray[] = array("field"=>"admin_note","value"=>$admin_note,"type"=>"C");
     $imgToSave_img = !empty($newImgName_dXF_0) ? $newImgName_dXF_0 : ($existImgName_dXF_0 ?? '');
     //if($newImgName_dXF_0!=''){$imgToSave_img=$newImgName_dXF_0;}else{$imgToSave_img=@$existImgName_dXF_0;}
     $recordArray[] = array("field"=>"hintimage","value"=>$imgToSave_img,"type"=>"X");  

     $theTable="extrafields";
     $whereClause="id_item=".$uniqueID;
     updateRecord($theTable,$whereClause,$recordArray,0);

     if(!empty($itemsave) && count($itemsave)>0)
     {
      //printR($itemsave);  
      foreach($itemsave as $m=>$t)
      //foreach($usedEFComb as $u_m=>$u_t)
      {

       $pid=$m;
       //echo $pid;
       foreach($t as $mmut=>$ttut){
        //printR($ttut[$uniqueID]);
        $prodHintImg=@$ttut[$uniqueID]["imageProduct"];
        $prodHintCaption=@$ttut[$uniqueID]["prodCaptiontxt"];
        $recordArrayXF=[];
        $recordArrayXF[] = array("field"=>"id_prod","value"=>$pid,"type"=>"S");
        //$recordArrayXF[] = array("field"=>"targetplace","value"=>$ttut["targetplace"],"type"=>"S");
        $recordArrayXF[] = array("field"=>"hintimage","value"=>$prodHintImg,"type"=>"C");
        $recordArrayXF[] = array("field"=>"hintimage_show","value"=>$ttut[$uniqueID]["hintimage_show"],"type"=>"S");
        $recordArrayXF[] = array("field"=>"captiontxt","value"=>$prodHintCaption,"type"=>"C");
        $recordArrayXF[] = array("field"=>"captiontxt_show","value"=>$ttut[$uniqueID]["captiontxt_show"],"type"=>"S");
        updateRecord("products_extrafields", "id_prod=".$pid." and id_item=".$uniqueID, $recordArrayXF,$sqlMode);
       }
      }
     }



     if(empty($s)){$s='ALL';}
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
   if(empty($uniqueID) && !empty($randkey) && $randkey==decrypt_id($checkSum))
   {
    $validate=[];
    $validate[]=["field"=>"name_ef","value"=>@$name_ef];
    $validate[]=["field"=>"targetplace","value"=>@$targetplace];
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct
     $recordArray=[];
     $recordArray[] = array("field"=>"id_item","value"=>"","type"=>"E");
     $recordArray[] = array("field"=>"name_ef","value"=>$name_ef,"type"=>"S");
     $recordArray[] = array("field"=>"codeSKU","value"=>$codeSKU,"type"=>"S");
     $recordArray[] = array("field"=>"retailNetPrice_ef","value"=>$retailNetPrice_ef,"type"=>"D");
     $recordArray[] = array("field"=>"tradeNetPrice_ef","value"=>$tradeNetPrice_ef,"type"=>"D");
     //$recordArray[] = array("field"=>"colour_code","value"=>$colour_code,"type"=>"S");
     $recordArray[] = array("field"=>"targetplace","value"=>$targetplace,"type"=>"S");
     $recordArray[] = array("field"=>"user_entry","value"=>$user_entry,"type"=>"YN");
     $recordArray[] = array("field"=>"canbuy","value"=>$canbuy,"type"=>"YN");
     $recordArray[] = array("field"=>"captiontxt","value"=>$captiontxt,"type"=>"S");
     $recordArray[] = array("field"=>"typeEntry","value"=>$typeEntry,"type"=>"S");
     $recordArray[] = array("field"=>"limitFromChar","value"=>$limitFromChar,"type"=>"N");
     $recordArray[] = array("field"=>"limitToChar","value"=>$limitToChar,"type"=>"N");
     $recordArray[] = array("field"=>"validateNFrom","value"=>$validateNFrom,"type"=>"N");
     $recordArray[] = array("field"=>"validateNTo","value"=>$validateNTo,"type"=>"N");			
     $recordArray[] = array("field"=>"promptText","value"=>$promptText,"type"=>"S");
     $recordArray[] = array("field"=>"validationError","value"=>$validationError,"type"=>"S");
     $recordArray[] = array("field"=>"admin_note","value"=>$admin_note,"type"=>"C");
     $idrec=insertRecord("extrafields",$recordArray,0);
     /*insert update img start*/
     if($newImgName_dXF_0!=''){$imgToRename=$newImgName_dXF_0;}else{$imgToRename=@$existImgName_dXF_0;}
     if(!empty($imgToRename))
     {
      $key=$fileUploadSettingId["dXF"];
      $fileNamePrefix=$fileUploadSetting[$key]["fileNamePrefix"].$uniqueID.'_';     
      $imgRenamed=str_replace($fileNamePrefix, $fileUploadSetting[$key]["fileNamePrefix"].$idrec."_", $imgToRename);      
      $recordArrayImg[] = array("field"=>"hintimage","value"=>$imgRenamed,"type"=>"X");
      $theTable="extrafields";
      $whereClause="id_item=".$idrec;
      updateRecord($theTable,$whereClause,$recordArrayImg,$sqlMode);
      foreach($fileUploadSetting[$key]["subfolders"] as $val)
      {
       if(is_file($document_root.$pathToShopimages.$val["path"].$imgToRename)){rename($document_root.$pathToShopimages.$val["path"].$imgToRename,$document_root.$pathToShopimages.$val["path"].$imgRenamed);}
      }
     }
     /*insert update img end*/			
     if(empty($s)){$s='ALL';}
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
		case "deleteItem":{
			$returnURL.='?'.$urlTail;
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    if(!empty($urlTail)){$returnURL.='?sid='.$urlTail;}
    deleteRecord("extrafields","id_item",$uniqueID,$sqlMode);
    deleteRecord("products_extrafields","id_item",$uniqueID,$sqlMode);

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

	}
}