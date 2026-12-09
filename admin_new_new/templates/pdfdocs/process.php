<?php
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	//print_r($_REQUEST);exit;
	switch($cmd){
  case "saveOrInsert":{
   if((!empty($uniqueID) && $uniqueID==decrypt_id($checkSum)) || (!empty($randkey) && $randkey==decrypt_id($checkSum))) {
    $isInsert = empty($uniqueID);
    $validate=[];
    $validate[]=["field"=>"pdf_desc","value"=>@$pdf_desc];
    if($existImgName_pdf_0==="" && $newImgName_pdf_0==="") {
     $validate[]=["field"=>"formImageWrapper","value"=>""];
    }

    $error_msg = validateForm($validate);

    if(count($error_msg)==0)
    {//all correct
     $recordArray=[];
     $imgToSave = !empty($newImgName_pdf_0) ? $newImgName_pdf_0 : ($existImgName_pdf_0 ?? '');
     $recordArray[] = ["field"=>"pdf_desc","value"=>$pdf_desc,"type"=>"C"];

     $theTable = "pdfs";

     if($isInsert)
     {
      $recordArray = array_merge([["field"=>"id_item","value"=>"","type"=>"E"]], $recordArray);
      $idrec = insertRecord($theTable, $recordArray, 0);

      // Rename image
      if(!empty($imgToSave)) {
       $key = $fileUploadSettingId["pdf"];
       $oldPrefix = $fileUploadSetting[$key]["fileNamePrefix"] . $uniqueID . '_';
       $newPrefix = $fileUploadSetting[$key]["fileNamePrefix"] . $idrec . '_';
       $imgRenamed = str_replace($oldPrefix, $newPrefix, $imgToSave);

       $recordArrayImg[] = ["field"=>"pdf_file","value"=>$imgRenamed,"type"=>"X"];
       updateRecord($theTable, "id_item=".$idrec, $recordArrayImg, 0);

       foreach($fileUploadSetting[$key]["subfolders"] as $val)
       {
        $src = $document_root.$pathToShopimages.$val["path"].$imgToSave;
        $dst = $document_root.$pathToShopimages.$val["path"].$imgRenamed;
        if(is_file($src)) { rename($src, $dst); }
       }
      }
     }
     else
     {
      $recordArray[] = ["field"=>"pdf_file","value"=>$imgToSave,"type"=>"X"];
      updateRecord($theTable, "id_item=".$uniqueID, $recordArray, 0);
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
    }
    else
    {//validation error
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
   }
   else
   {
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
  
		case "saveItem":{
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    $validate=[];
    $validate[]=["field"=>"pdf_desc","value"=>@$pdf_desc];
    if($existImgName_pdf_0==="" && $newImgName_pdf_0===""){$validate[]=["field"=>"formImageWrapper","value"=>""];}

    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct		
     $recordArray=[];
     /*update article*/
     $recordArray[] = array("field"=>"pdf_desc","value"=>$pdf_desc,"type"=>"C");
     $imgToSave_img = !empty($newImgName_img_0) ? $newImgName_img_0 : ($existImgName_img_0 ?? '');
     //if($newImgName_pdf_0!=''){$imgToSave_img=$newImgName_pdf_0;}else{$imgToSave_img=@$existImgName_pdf_0;}
     $recordArray[] = array("field"=>"pdf_file","value"=>$imgToSave_img,"type"=>"X");

     $theTable="pdfs";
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
   if(empty($uniqueID) && !empty($randkey) && $randkey==decrypt_id($checkSum))
   {
    $validate=[];
    $validate[]=["field"=>"pdf_desc","value"=>@$pdf_desc];
    if($existImgName_pdf_0==="" && $newImgName_pdf_0===""){$validate[]=["field"=>"formImageWrapper","value"=>""];}
    //$validate[]=["field"=>"formImageWrapper","value"=>@$newImgName];
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct		
     $recordArray=[];
     $recordArray[] = array("field"=>"id_item","value"=>"","type"=>"E");
     $recordArray[] = array("field"=>"pdf_desc","value"=>$pdf_desc,"type"=>"C");
     $idrec=insertRecord("pdfs",$recordArray,0);
     /*insert update img start*/
     if($newImgName_pdf_0!=''){$imgToRename=$newImgName_pdf_0;}else{$imgToRename=@$existImgName_pdf_0;}
     if(!empty($imgToRename))
     {

      $key=$fileUploadSettingId["pdf"];
      $fileNamePrefix=$fileUploadSetting[$key]["fileNamePrefix"].$uniqueID.'_';     
      $imgRenamed=str_replace($fileNamePrefix, $fileUploadSetting[$key]["fileNamePrefix"].$idrec."_", $imgToRename); 

      $recordArrayImg[] = array("field"=>"pdf_file","value"=>$imgRenamed,"type"=>"X");
      $theTable="pdfs";
      $whereClause="id_item=".$idrec;
      updateRecord($theTable,$whereClause,$recordArrayImg,0);
      foreach($fileUploadSetting[$key]["subfolders"] as $val)
      {
       if(is_file($document_root.$pathToShopimages.$val["path"].$imgToRename)){rename($document_root.$pathToShopimages.$val["path"].$imgToRename,$document_root.$pathToShopimages.$val["path"].$imgRenamed);}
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
/*Marek delete pdf file*/
		case "deleteItem":{
   if(!empty($urlTail)){$returnURL.='?sid='.$urlTail;}
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    deleteRecord("pdfs","id_item",$uniqueID);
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
