<?php
/* ;function array2csv(array &$array) */
/* ;function download_send_headers($filename) */
/* ;function getCsvData($table,$fields_to_update,$where_field,$delimiter=";" ,$enclosure ='"') */
/* ;function array_csv_download( $array, $filename = "export.csv", $delimiter=";" ,$enclosure ='"') */
/* ;function deleteImageWhenParentDeleted($fileNamePrefix,$fileUploadSettingId) */
/* ;function uploadImageForm($dest_DIRslash,$existingImageName,$delBtnShow=true,$uplbtID="upload",$diffsel="",$pdf=false) */
/* ;function uploadMultiImageForm($dest_DIRslash,$existingImageName,$cmd="upload",$diffsel="",$pdf=false) */
/* ;function createXFForm($xfData,$pid,$pidUoSell,$standalone,$xfDepGroups,$xfUseStatus,$prodInfo="",$uploadForm="false") */
/* ;function createUploadForm($idXF,$pid="",$pidUoSell="",$diffsel="xf") */
/* ;function getOnlyParcelTypes() */
/* ;function createSignature(array $dataS, $key) */
/* ;function checkedToAccess($accesscode) */
/* ;function toULMenuWithPosition(array $array,$ulID) */
/* ;function createAdminMenuGroup($record) */
/* ;function createAdminMenuSUBMENU($record) */
/* ;function createAdminMenuLINK($record) */
/* ;function checkIP($ip) */
/* ;function checkIfUserExists($userLogin,$uPassword="") */
/* ;function tokenIPCheck($ip,$token) */
/* ;function renderMenu($items) */
/* ;function getMenuItems($parentId = 0) */
/* ;function getOrderCounters() */
/* ;function formatSizeUnits($bytes) */
/* ;function getAllPDFs() */
/* ;function updateTasks($taskCode,$journalMsg) */
/* ;function getProductsforSecID($aSid) */
/* ;function generateShippingZonesRates() */
/* ;function getAllRatesWithZones() */
/* ;function toULItemSectionsWithPosition($pid,array $array, $arrSelected,$nameCombined,$type="checkbox") */
/* ;function toULItemSections(array $array, $arrSelected,$nameCombined,$type="checkbox") */
/* ;function showGateways4Sorting($array) */
/* ;function showSections4Sorting($array,$pathToImgFolder) */
/* ;function uploadFiles($tmpFilePath,$imageNameToUpload,$dir_Normal_Img, $img_Normal_maxWH, $img_Normal_Ratio, $dir_Thumb_Img,  $img_Thumb_maxWH, $img_Thumb_Ratio,$extFile='') */
/* ;function imageResizeRatio($destFilePath,$img_src,$imageNameToUpload,$widthImg,$heightImg,$maxDimentionImg,$ratioIndicator) */
/* ;function exportCSV($filename, array $list) */
/* ;function createOptionsGroup($dataArray,$type,$sort,$standalone,$pid) */

function array2csv(array &$array)
{
 if (count($array) == 0){return null;}
 ob_start();
 $df = fopen("php://output", 'w');
 fputcsv($df, array_keys(reset($array)));
 foreach ($array as $row){fputcsv($df, $row);}
 fclose($df);
 return ob_get_clean();
} 

function download_send_headers($filename) {
 header('Content-Description: File Transfer');
 header('Content-Type: application/octet-stream');
 header("Content-Disposition: attachment; filename={$filename}");
 header('Content-Transfer-Encoding: binary');
 header('Expires: 0');
 header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
 header('Cache-Control: public');
 header('Pragma: public');
 readfile($filename); 
}

function getCsvData($table,$fields_to_update,$where_field,$delimiter=";" ,$enclosure ='"')
{
 global $pDB;
 $csv=[];
 if(is_array($_FILES) && count($_FILES)>0){
  $tmpFilePath=$_FILES['file']['tmp_name'];
  if (($handle = fopen($tmpFilePath, "r")) !== FALSE) {
   $header = fgetcsv($handle,1000,$delimiter,$enclosure);
   if($header)
   {
    while (($data = fgetcsv($handle, 1000,$delimiter,$enclosure)) !== FALSE)
    {
     $csv[] = array_combine($header, $data);
    }
   }   
   fclose($handle);
   $theQuery="update ".$table." set";
   foreach($csv as $tkd)
   {
    //printR($tkd);
    $noerrorFile=false;
    $theQueryrec=[];
    $where=[];
    foreach($fields_to_update as $t)
    {
     if(array_key_exists($t, $tkd))
     {
      $noerrorFile=true;
      $theQueryrec[]=$t."=".$tkd[$t];
     }
    }
    foreach($where_field as $tuw)
    {
     if(array_key_exists($t, $tkd))
     {
      $noerrorFile=true;
      $where[]=$tuw."=".$tkd[$tuw];
     }
    }
    if($noerrorFile)
    {
     $theQueryFinal=$theQuery." ".implode(",",$theQueryrec)." where ".implode(" and ",$where).";";
     mysqli_query($pDB,$theQueryFinal);
     //echo $theQuery;
    }
   }
  } 
  //echo $theQueryFinal;
  //mysqli_query($pDB,$theQueryFinal);
  unlink($tmpFilePath);   
 } 
 return $csv;
}

function array_csv_download( $array, $filename = "export.csv", $delimiter=";" ,$enclosure ='"')
{
 header('Content-Description: File Transfer');
 header('Content-Type: application/octet-stream');
 header('Content-Disposition: attachment; filename='.$filename);
 header('Content-Transfer-Encoding: binary');
 header('Expires: 0');
 header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
 header('Cache-Control: public');
 header('Pragma: public');
 $fp = fopen('php://output', 'w');
 fputcsv($fp, array_keys(reset($array)),$delimiter,$enclosure);
 foreach ($array as $row){fputcsv($fp,$row,$delimiter,$enclosure);}
 fclose($fp);
}



function deleteImageWhenParentDeleted($fileNamePrefix,$fileUploadSettingId)
{
	global $document_root,$fileUploadSetting,$pathToShopimages;
 //printR(func_get_args());exit;
	$filesToDel = $fileNamePrefix;
 //printR($fileUploadSetting[$fileUploadSettingId]);
	$filesImg = array_map('basename', glob($document_root.$pathToShopimages.$fileUploadSetting[$fileUploadSettingId]["subfolders"]["normal"]["path"].$filesToDel.'*', GLOB_BRACE));
	//printR($filesImg);
 foreach($filesImg as $file)
	{
		foreach($fileUploadSetting[$fileUploadSettingId]["subfolders"] as $val)
		{
			if(is_file($document_root.$pathToShopimages.$val["path"].$file)){unlink($document_root.$pathToShopimages.$val["path"].$file);}
		}			
	}
}

function uploadImageForm($dest_DIRslash,$existingImageName,$delBtnShow=true,$uplbtID="upload",$diffsel="",$pdf=false)
{
 //printR(func_get_args());
	global $pathslash,$adminSetPath;
	$uploadImgForm="";
	$uploadImgForm.='<div class="formImageWrapper flexbasis100proc">';
		$uploadImgForm.='<label class="file">';
			$uploadImgForm.='<input type="file" id="file_'.$diffsel.'">';
			$uploadImgForm.='<div class="fileFCustom" id="fileFCustom_'.$diffsel.'">';
				$uploadImgForm.='<div class="chooseFiletxt">Chooose file...</div>';
				$uploadImgForm.='<div class="browsetxt">Browse</div>';
			$uploadImgForm.='</div>';
		$uploadImgForm.='</label>';
		$uploadImgForm.='<div class="fileChosen" id="fileChosen_'.$diffsel.'">';
			$uploadImgForm.='<button type="button" class="sbtn"><div class="delete" data-tooltiptop="Delete"></div></button>';
			$uploadImgForm.='<input id="fileToUpload_'.$diffsel.'" class="uploadFilename" disabled>';
			$uploadImgForm.='<div class="uploadtxt" id="'.$uplbtID.'_'.$diffsel.'">Upload</div>';										
		$uploadImgForm.='</div>';
	$uploadImgForm.='</div>';
	$dn='';
	$img=checkIfFileExists($dest_DIRslash,$existingImageName,"placeholderwhite.jpg");
 //printR($img);
	if($img["status"]=="N"){$existingImageName="";}/*$dn=' dn';*/
	//else{if($pdf){/*$img["fullPath"]=$pathslash."images/pdfico.png";*/$existingImageName=$pathslash."images/pdfico.png";}}
	$uploadImgForm.='<div id="imagesWrapper_'.$diffsel.'_0" class="imagesWrapper'.$dn.'" data-id="'.$existingImageName.'" data-mode="single">';
		$uploadImgForm.='<img src="'.$img["fullPath"].'" id="srcImageHolder_'.$diffsel.'_0">';
		$uploadImgForm.='<div class="fileinfo" id="srcHolderFileName_'.$diffsel.'_0">'.$existingImageName.'</div>';
  if($delBtnShow){$uploadImgForm.='<button type="button" class="sbtn" id="deleteDefImgName_'.$diffsel.'_0"><div class="delete" data-tooltiptop="Delete"></div></button>';}
		$uploadImgForm.='<input name="newImgName_'.$diffsel.'_0" id="newImgName_'.$diffsel.'_0" type="hidden">';
		$uploadImgForm.='<input name="existImgName_'.$diffsel.'_0" id="existImgName_'.$diffsel.'_0" type="hidden" value="'.$existingImageName.'">';
	$uploadImgForm.='</div>';
	$uploadImgForm.='<div id="progress_'.$diffsel.'"><img src="'.$pathslash.$adminSetPath.'images/64x64.gif"></div>';
	return $uploadImgForm;
}

function uploadMultiImageForm($dest_DIRslash,$existingImageName,$cmd="upload",$diffsel="",$pdf=false)
{
 //printR(func_get_args());
	global $pathslash,$adminSetPath,$tabs;
	$uploadImgForm="";
	$uploadImgForm.='<div class="formImageWrapper flexbasis100proc">';
		$uploadImgForm.='<label class="file">';
			$uploadImgForm.='<input type="file" id="file_'.$diffsel.'">';
			$uploadImgForm.='<div class="fileFCustom" id="fileFCustom_'.$diffsel.'">';
				$uploadImgForm.='<div class="chooseFiletxt">Chooose file...</div>';
				$uploadImgForm.='<div class="browsetxt">Browse</div>';
			$uploadImgForm.='</div>';
		$uploadImgForm.='</label>';
		$uploadImgForm.='<div class="fileChosen" id="fileChosen_'.$diffsel.'">';
			$uploadImgForm.='<button type="button" class="sbtn"><div class="delete" data-tooltiptop="Delete"></div></button>';
			$uploadImgForm.='<input id="fileToUpload_'.$diffsel.'" class="uploadFilename" disabled>';
			$uploadImgForm.='<div class="uploadtxt" id="'.$cmd.'_'.$diffsel.'">Upload</div>';										
		$uploadImgForm.='</div>';
	$uploadImgForm.='</div>';
 if($diffsel==='prod'){
  $uploadImgForm.='<div class="bt_addGroup cp bt_addgr" id="addGroup">Add Group</div>';
  $uploadImgForm.='<input type="checkbox" id="ch_expshrink_gr" class="dn"><label for="ch_expshrink_gr" id="expshrinkGr" class="expshrinkOnOffGr"></label>';
  
 }
	$dn='';
	$uploadImgForm.='<div class="multiImgWrapper_'.$diffsel.'" id="multiImgWrapper_'.$diffsel.'">';
//	/$existingImageNameArr=explode(";",$existingImageName);
	$img=checkIfFileExists($dest_DIRslash,"placeholderwhite.jpg","placeholderwhite.jpg");
	if($img["status"]=="N"){$imgeach="";} 
 $uploadImgForm.='<div id="gr_imagesWrapper_'.$diffsel.'_X" class="group_imagesWrapper">';
  $uploadImgForm.='<div id="imagesWrapper_'.$diffsel.'_X" data-mode="multi">';
   $uploadImgForm.='<img src="'.$img["fullPath"].'" id="srcImageHolder_'.$diffsel.'_X">';
   $uploadImgForm.='<div class="fileinfo" id="srcHolderFileName_'.$diffsel.'_X"></div>';
   $uploadImgForm.='<button type="button" class="sbtn" id="deleteImgName_'.$diffsel.'_X"><div class="delete" data-tooltiptop="Delete"></div></button>';
   $uploadImgForm.='<input name="newImgName" id="newImgName_'.$diffsel.'_X" type="hidden">';
   $uploadImgForm.='<input name="existImgName" id="existImgName_'.$diffsel.'_X" type="hidden" value="">';
  $uploadImgForm.='</div>';	
 $uploadImgForm.='</div>';
 
 //printR($existingImageName);
 $gr_imgNoNext=1;
 if(count($existingImageName)>0){
  $newImgNo=1;
  foreach($existingImageName as $gr_imgNo => $gr_imgeach)
  {
   if($diffsel==='prod'){$uploadImgForm.='<div id="gr_imagesWrapper_'.$diffsel.'_'.$gr_imgNo.'" class="group_imagesWrapper" data-grid="'.$gr_imgNo.'"><div class="grImg">Group<div class="grCol_'.$gr_imgNo.'"></div></div>';}
   else{$uploadImgForm.='<div id="gr_imagesWrapper_'.$diffsel.'_'.$gr_imgNo.'" class="group_imagesWrapper" data-grid="'.$gr_imgNo.'">';}
   
   foreach($gr_imgeach as $imgNo => $imgeach)
   {//st
    //printR($imgeach);
    //$gr_imgNoNext=$gr_imgNo+1;
    if(!empty($imgeach)&&!is_array($imgeach)){
     //$newImgNo=$imgNo+1;
     $newImgNo=$imgNo;
     $img=checkIfFileExists($dest_DIRslash,$imgeach,"placeholderwhite.jpg");
     if($img["status"]=="N"){$imgeach="";}
     //else{if($pdf){$img["fullPath"]=$pathslash."images/pdfico.png";}}
     $uploadImgForm.='<div id="imagesWrapper_'.$diffsel.'_'.$newImgNo.'" class="imagesWrapper" data-id="'.$img["fName"].'">';
      $uploadImgForm.='<img src="'.$img["fullPath"].'" id="srcImageHolder_'.$diffsel.'_'.$newImgNo.'">';
      $uploadImgForm.='<div class="fileinfo" id="srcHolderFileName_'.$diffsel.'_'.$newImgNo.'">'.$imgeach.'</div>';
      $uploadImgForm.='<button type="button" class="sbtn" id="deleteImgName_'.$diffsel.'_'.$newImgNo.'"><div class="delete" data-tooltiptop="Delete"></div></button>';
      $uploadImgForm.='<input id="newImgName_'.$diffsel.'_'.$newImgNo.'" type="hidden">';
      $uploadImgForm.='<input id="existImgName_'.$diffsel.'_'.$newImgNo.'" type="hidden" value="'.$imgeach.'">';
     $uploadImgForm.='</div>';
     
    }
    else
    {
     $gr_imgNoNext=$gr_imgNo+1;
     //$newImgNo=$imgNo+1;
     $img=checkIfFileExists($dest_DIRslash,$imgeach["image"],"placeholderwhite.jpg");
     //printR($img);
     //print("ddd".$imgeach["image"]."eee");
     if($img["status"]=="N"){$imgeach["image"]="";}
     $uploadImgForm.='<div id="imagesWrapper_'.$diffsel.'_'.$newImgNo.'" class="imagesWrapper" data-id="'.$imgeach["image"].'">';
      $uploadImgForm.='<img src="'.$img["fullPath"].'" id="srcImageHolder_'.$diffsel.'_'.$newImgNo.'">';
      $uploadImgForm.='<div class="fileinfo" id="srcHolderFileName_'.$diffsel.'_'.$newImgNo.'">'.$imgeach["image"].'</div>';
      $uploadImgForm.='<button type="button" class="sbtn" id="deleteImgName_'.$diffsel.'_'.$newImgNo.'"><div class="delete" data-tooltiptop="Delete"></div></button>';
      $uploadImgForm.='<input name="newImgName_'.$diffsel.'['.$newImgNo.']" id="newImgName_'.$diffsel.'_'.$newImgNo.'" type="hidden">';
      $uploadImgForm.='<input name="existImgName_'.$diffsel.'['.$newImgNo.']" id="existImgName_'.$diffsel.'_'.$newImgNo.'" type="hidden" value="'.$imgeach["image"].'">';
      $uploadImgForm.='<input name="targetgr_'.$diffsel.'['.$newImgNo.']" id="targetgr_'.$diffsel.'_'.$newImgNo.'" type="hidden" value="'.$gr_imgNo.'">';
      $uploadImgForm.='<textarea class="t_area_b" name="description_'.$diffsel.'['.$newImgNo.']" cols="61" rows="6">'.$imgeach["image_info"].'</textarea>';
      if($diffsel==='prod'){
       //printR($tabs);
       
       $uploadImgForm.='<div class="txA_l">';
        $uploadImgForm.='<div for="anchortxt_'.$diffsel.'_'.$newImgNo.'" class="label_over txA_l">Anchor Txt:</div>';
        $uploadImgForm.='<input name="anchortxt_'.$diffsel.'['.$newImgNo.']" id="anchortxt_'.$diffsel.'_'.$newImgNo.'" type="text" class="formInput font12" value="'.$imgeach["anchortxt"].'">';
        $uploadImgForm.='<div>';
         $uploadImgForm.='<label for="linkTo_'.$diffsel.'_'.$newImgNo.'" class="label_over txA_l">LinkTo: </label>';
         $uploadImgForm.='<select class="formInput font12 w120" id="linkTo_'.$diffsel.'_'.$newImgNo.'" name="linkTo_'.$diffsel.'['.$newImgNo.']">';
          $uploadImgForm.='<option value="0">NONE</option>';
          foreach($tabs as $m => $t)
          {
           $sel="";
           if($imgeach["linkTo"]==$t["selectlink"]){$sel="selected";}
           if($t["selectlink"]!='N'){
            $uploadImgForm.='<option '.$sel.' value="'.$t["selectlink"].'">'.$t["label"].'</option>';
           }
          }
         $uploadImgForm.='</select>';
        $uploadImgForm.='</div>';
       $uploadImgForm.='</div>';
      }
      $uploadImgForm.='<div>';
      $uploadImgForm.='<div for="alt_'.$diffsel.'_'.$newImgNo.'" class="label_over txA_l">Image Alt:</div>';
      $uploadImgForm.='<textarea id="alt_'.$diffsel.'_'.$newImgNo.'" class="t_area_s" name="alt_'.$diffsel.'['.$newImgNo.']" cols="61" rows="2">'.$imgeach["altImg"].'</textarea>';
      $uploadImgForm.='</div>';
     $uploadImgForm.='</div>';
     $newImgNo++;
    }
   }//end
   $uploadImgForm.='</div>';
  }
  if($diffsel==='prod'){$uploadImgForm.='<div id="gr_imagesWrapper_prod_'.$gr_imgNoNext.'" class="group_imagesWrapper" data-grid="'.$gr_imgNoNext.'"><div class="grImg">Group<div class="grCol_'.$gr_imgNoNext.'"></div></div></div>';}
 }
 else
 {
  if($diffsel==='prod'){
   $uploadImgForm.='<div id="gr_imagesWrapper_prod_1" class="group_imagesWrapper" data-grid="1"><div class="grImg">Group<div class="grCol_1"></div></div></div>';
  }
  else{$uploadImgForm.='<div id="gr_imagesWrapper_'.$diffsel.'_1" class="group_imagesWrapper" data-grid="1"></div>';}
 }
 $uploadImgForm.='</div>';
 $uploadImgForm.='<div id="progress_'.$diffsel.'"><img src="'.$pathslash.$adminSetPath.'images/64x64.gif"></div>';
 
	return $uploadImgForm;
}

//---
function xfHidden($id, $name, $value, $disabled = '') {
	return '<input type="hidden" id="'.$id.'" name="'.$name.'" value="'.$value.'" '.$disabled.'>';
}

function xfCaptionRadio($pidxf, $itemSaveTxt, $type, $label, $checked, $disabled) {
	return '<input id="hintcaption'.$pidxf.$type.'" name="itemsave'.$itemSaveTxt.'[captiontxt_show]" class="radioCaptionShow exyn" '.($checked ? 'checked' : '').' type="radio" value="'.$label.'" title="'.($label == 'X' ? 'Hide Caption Text' : 'Display '.$label.' Caption Text').'" '.$disabled.'>';
}

function xfTextarea($id, $name, $value, $disabled, $max = 250) {
	return '<textarea id="'.$id.'" name="'.$name.'" rows="5" class="formInput font12 xfTxtArea" maxlength="'.$max.'" '.$disabled.'>'.$value.'</textarea>';
}

function xfSnippetControl($pidxf) {
	return '<div class="xfSnippetCont posRel">
	<label for="xfSnippet'.$pidxf.'" title="More Info Snippet">More Info:</label>
	<div id="xfSnippet'.$pidxf.'_List" class="multilistXF txA_l" style="display: none;" data-snippet="xfSnippet'.$pidxf.'"></div>
	<div class="sbtw posAbs prevbt">
		<div id="xfSnippet'.$pidxf.'_Switch" class="stogglearrowProdOn arrowListP" data-snippet="xfSnippet'.$pidxf.'"></div>
	</div>
</div>
<div class="snippetDiv dn" id="xfSnippet'.$pidxf.'_ContentPreview"></div>';
}

function xfCaptionBlock($pidxf, $xfID, $itemSaveTxt, $captToShow, $xfData, $disablestatus) {
	$out = '<div class="dataRest">';
	$out .= '<div data-xfid="'.$xfID.'" id="caption'.$pidxf.'N" class="caption mw20">';
	$out .= '<div class="captionShowRadioHead txA_c">';
	$out .= xfCaptionRadio($pidxf, $itemSaveTxt, 'X', 'N', $captToShow['X'], $disablestatus);
	$out .= '<div>X</div></div></div>';

	$out .= '<div id="caption'.$pidxf.'D" class="caption">';
	$out .= '<div class="captionShowRadioHead mw30">';
	$out .= xfCaptionRadio($pidxf, $itemSaveTxt, 'D', 'DEFAULT', $captToShow['D'], $disablestatus);
	$out .= '<div>DFLT</div></div>';
	$out .= '<div class="efynt">'.xfTextarea('defaultCaptiontxt'.$pidxf, 'itemsave'.$itemSaveTxt.'[defaultCaptiontxt]', $xfData['defaultCaptiontxt'], 'disabled '.$disablestatus).'</div></div>';

	$out .= '<div data-xfid="'.$xfID.'" id="caption'.$pidxf.'P" class="caption">';
	$out .= '<div class="captionShowRadioHead mw30">';
	$out .= xfCaptionRadio($pidxf, $itemSaveTxt, 'P', 'PRODUCT', $captToShow['P'], $disablestatus);
	$out .= '<div>PROD</div></div>';
	$out .= '<div class="efynt">'.xfTextarea('prodCaptiontxt'.$pidxf, 'itemsave'.$itemSaveTxt.'[prodCaptiontxt]', $xfData['prodCaptiontxt'], $disablestatus).'<div id="pcharNum'.$pidxf.'"></div></div></div>';
	$out .= xfSnippetControl($pidxf);
	$out .= '</div>'; // .dataRest
	return $out;
}


function xfImageBlock($pidxf, $itemSaveTxt, $imgToShow, $disablestatus, $imgDefaultSrc, $imgProdSrc, $uploadForm, $xfID, $pid, $pidUoSell) {
	$out = '<div class="wrapImgplace">';
	$out .= '<div id="imgplace'.$pidxf.'N" class="imgplace">
		<div class="imgShowRadioHead">
			<input id="hintimage'.$pidxf.'N" name="itemsave'.$itemSaveTxt.'[hintimage_show]" class="radioImgShow exyn" '.$imgToShow['X'].' type="radio" value="N" title="Hide XField Option Image" '.$disablestatus.'>
			<label for="hintimage'.$pidxf.'N">X</label>
		</div>
	</div>';
	$out .= '<div id="imgplace'.$pidxf.'D" class="imgplace w44img">
		<div class="imgShowRadioHead">
			<input id="hintimage'.$pidxf.'D" name="itemsave'.$itemSaveTxt.'[hintimage_show]" class="radioImgShow exyn" '.$imgToShow['D'].' type="radio" value="DEFAULT" title="Use Default XField Option Image" '.$disablestatus.'>
			<label for="hintimage'.$pidxf.'D">DFLT</label>
		</div>
		<img width="40" height="40" id="imgDefaultHint'.$pidxf.'" class="imghint" src="'.$imgDefaultSrc['fullPath'].'" />
		<div class="showImg"><div>DEFAULT XFIELD IMAGE</div><img class="imghintshow" id="previewimgDefaultHint'.$pidxf.'" src="'.$imgDefaultSrc['fullPath'].'"></div>
	</div>';
	$out .= '<div id="imgplace'.$pidxf.'P" class="imgplace w44img">
		<div class="imgShowRadioHead">
			<input id="hintimage'.$pidxf.'P" name="itemsave'.$itemSaveTxt.'[hintimage_show]" class="radioImgShow exyn" '.$imgToShow['P'].' type="radio" value="PRODUCT" title="Use Product Specific XField Option Image" '.$disablestatus.'>
			<label for="hintimage'.$pidxf.'P">PROD</label>
		</div>
		<img width="40" height="40" id="imgProdHint'.$pidxf.'" class="imghint" src="'.$imgProdSrc['fullPath'].'" />
		<div class="showImg"><div>PRODUCT XFIELD IMAGE</div><img class="imghintshow" id="previewimgProdHint'.$pidxf.'" src="'.$imgProdSrc['fullPath'].'"></div>
	</div>';

	$out .= '<div class="fileFCustomImgWrapper w20">';
	if ($uploadForm) {
		$out .= '<button type="button" class="sbtn" id="fileFCustomImg'.$pidxf.'"><div class="supload" title="Upload"></div></button>';
		$showClass = ($imgProdSrc['status'] == 'Y') ? '' : 'dn';
		$out .= '<button type="button" class="sbtn '.$showClass.'" id="delXFProdImage'.$pidxf.'"><div class="delete" title="Delete"></div></button>';
		$out .= createUploadForm($xfID, $pid, $pidUoSell, "xf");
	}
	$out .= '</div>';

	$out .= '</div>';
	return $out;
}


function createXFForm($xfData, $pid, $pidUoSell, $standalone, $xfDepGroups, $xfUseStatus,$prodInfo = "", $uploadForm = "false") {
	global $fileUploadSetting, $pathToShopimages;
	$xfFieldDataUser = "";
	$xfID = $xfData["xid_item"];
	$pidxf = $pid.'_'.$pidUoSell.'_'.$xfID;
	$itemSaveTxt = "[$pid][$pidUoSell][$xfID]";
 //$disablestatus = "";
 //$disablestatus = !$xfUseStatus ? "disabled" : "";
 $disablestatus = ($xfUseStatus === "false") ? "disabled" : "";
 //printR($xfData);echo $xfUseStatus.' disablestatus:'.$disablestatus."<br>------------<br>";
	$xfName = $xfData["name_ef"];
	$xfAdmin = $xfData["admin_note"];
	$xfGroup = $xfData["targetplace"];
	$xfImgD = $xfData["defaultHintImage"];
	$xfImgP = $xfData["prodHintImage"];
	$xfselected = $xfData["xfselected"];

	$checkedImageShow = $xfData["hintimage_show"];
	$imgToShow = [
		"X" => $checkedImageShow == "N" ? "checked" : "",
		"D" => $checkedImageShow == "DEFAULT" ? "checked" : "",
		"P" => $checkedImageShow == "PRODUCT" ? "checked" : ""
	];

	$checkedCaptionShow = $xfData["captiontxt_show"];
	$captToShow = [
		"X" => $checkedCaptionShow == "N" ? "checked" : "",
		"D" => $checkedCaptionShow == "DEFAULT" ? "checked" : "",
		"P" => $checkedCaptionShow == "PRODUCT" ? "checked" : ""
	];

	$imgDefaultSrc = checkIfFileExists(
		$pathToShopimages . $fileUploadSetting["xf".$xfGroup]["subfolders"]["normal"]["path"],
		$xfImgD,
		"placeholderwhite.jpg"
	);

	$imgProdSrc = checkIfFileExists(
		$pathToShopimages . $fileUploadSetting["pxf".$xfGroup]["subfolders"]["normal"]["path"],
		$xfImgP,
		"placeholderwhite.jpg"
	);

	if (!empty($prodInfo)) {
		$xfFieldDataUser .= '<div id="prodInfo'.$pidxf.'">'.$prodInfo.'</div>';
	}

	$xfFieldDataUser .= '<div id="itemselector'.$pidxf.'" data-used="'.$xfUseStatus.'">';
	$xfFieldDataUser .= '<div class="xfnameprice">';
	$xfFieldDataUser .= '<div>'.$xfName.'</div>';
	$xfFieldDataUser .= '<div class="adminhint">'.$xfAdmin.'</div>';
	$xfFieldDataUser .= '</div>';

	$checked = $xfselected == "Y" ? "checked" : "";
	$xfFieldDataUser .= xfHidden("used$pidxf", "itemsave{$itemSaveTxt}[used]", $xfUseStatus, $disablestatus);
	$xfFieldDataUser .= '<div id="data_itemselector'.$pidxf.'" class="formXF">';
	$xfFieldDataUser .= '<div class="chbSelected">';
	$xfFieldDataUser .= '<label for="xfselected'.$pidxf.'" title="Selected">Selected';
	$xfFieldDataUser .= '<input type="checkbox" id="xfselected'.$pidxf.'" name="itemsave'.$itemSaveTxt.'[xfselected]" value="Y" '.$checked.' /></label>';
	$xfFieldDataUser .= '</div>';

	$xfFieldDataUser .= xfHidden("pidxf$pidxf", "itemsave{$itemSaveTxt}[pidxf]", $pidxf, $disablestatus);
	$xfFieldDataUser .= xfHidden("idxf$pidxf", "itemsave{$itemSaveTxt}[idxf]", $xfID, $disablestatus);
	$xfFieldDataUser .= xfHidden("pid$pidxf", "itemsave{$itemSaveTxt}[pid]", $pid, $disablestatus);
	$xfFieldDataUser .= xfHidden("pidus$pidxf", "itemsave{$itemSaveTxt}[pidus]", $pidUoSell, $disablestatus);
	$xfFieldDataUser .= xfHidden("fileSystem$pidxf", "itemsave{$itemSaveTxt}[fileSystem]", '', $disablestatus);
	$xfFieldDataUser .= xfHidden("fileUploadSettingId$pidxf", "itemsave{$itemSaveTxt}[fileUploadSettingId]", "pxf".$xfGroup, $disablestatus);
	$xfFieldDataUser .= xfHidden("dpen{$xfGroup}$pidxf", "itemsave{$itemSaveTxt}[dependancy]", $xfDepGroups, $disablestatus);
	$xfFieldDataUser .= xfHidden("targetplace$pidxf", "itemsave{$itemSaveTxt}[targetplace]", $xfGroup, $disablestatus);
	$xfFieldDataUser .= xfHidden("stand$pidxf", "itemsave{$itemSaveTxt}[stand]", $standalone, $disablestatus);
	$xfFieldDataUser .= xfHidden("imageProduct$pidxf", "itemsave{$itemSaveTxt}[imageProduct]", $xfImgP, $disablestatus);
 
 $xfFieldDataUser .= xfImageBlock($pidxf, $itemSaveTxt, $imgToShow, $disablestatus, $imgDefaultSrc, $imgProdSrc, $uploadForm, $xfID, $pid, $pidUoSell);
	$xfFieldDataUser .= xfCaptionBlock($pidxf, $xfID, $itemSaveTxt, $captToShow, $xfData, $disablestatus);
	$xfFieldDataUser .= '</div>'; // formXF
	$xfFieldDataUser .= '</div>'; // itemselector

	return $xfFieldDataUser;
}


function createXFFormOLD($xfData,$pid,$pidUoSell,$standalone,$xfDepGroups,$xfUseStatus,$prodInfo="",$uploadForm="false")
{
 global $fileUploadSetting,$pathToShopimages;
 //printR(func_get_args());
 //printR("xf".$xfData["targetplace"]);
 $xfFileSystem=$pathToShopimages.$fileUploadSetting["xf".$xfData["targetplace"]]["folder"];
 $pathXFImagesD=$pathToShopimages.$fileUploadSetting["xf".$xfData["targetplace"]]["subfolders"]["normal"]["path"];
 $pathXFImagesP=$pathToShopimages.$fileUploadSetting["pxf".$xfData["targetplace"]]["subfolders"]["normal"]["path"];
 
	$xfFieldDataUser="";
 $xfID=$xfData["xid_item"];
 $pidxf=$pid.'_'.$pidUoSell.'_'.$xfData["xid_item"];
 $itemSaveTxt='['.$pid.']['.$pidUoSell.']['.$xfID.']';
 $disablestatus="";
 //if($xfUseStatus!=='true'){$disablestatus=' disabled';}else{$disablestatus="";}
 //$itemSaveTxt='['.$pid.']['.$xfID.']['.$pidUoSell.']';
 $xfName=$xfData["name_ef"];
 $xfAdmin=$xfData["admin_note"];
 $xfGroup=$xfData["targetplace"];
 $xfImgD=$xfData["defaultHintImage"];
 $xfImgP=$xfData["prodHintImage"];
 //$xcld=$xfData["dependant_excluded"];
 $xfselected=$xfData["xfselected"];
 if(!empty($prodInfo)){$xfFieldDataUser.='<div id="prodInfo'.$pidxf.'">'.$prodInfo.'</div>';} 
 $xfFieldDataUser.='<div id="itemselector'.$pidxf.'">';
  $xfFieldDataUser.='<div class="xfnameprice">';
   $xfFieldDataUser.='<div>'.$xfName.'</div>';
//   $xfFieldDataUser.='<div>(&#163;'.formatPrice($xfData["retailNetPrice_ef"]).'|&#163;'.formatPrice($xfData["tradeNetPrice_ef"]).')</div>';
   $xfFieldDataUser.='<div>(&#163;'.formatPrice($xfData["price_ef"]).')</div>';
   $xfFieldDataUser.='<div class="adminhint">'.$xfAdmin.'</div>';
  $xfFieldDataUser.='</div>';
//  $xfFieldDataUser.='<div class="adminhint">'.$xfAdmin.'</div>';
		$xfFieldDataUser.='<input type="hidden" id="used'.$pidxf.'" name="itemsave'.$itemSaveTxt.'[used]" value="'.$xfUseStatus.'" '.$disablestatus.'>';
		$xfFieldDataUser.='<div id="data_itemselector'.$pidxf.'" class="formXF">';
  $xfselected_checked="";
  if($xfselected=="Y"){$xfselected_checked=" checked";}
  /*$xcld_checked="";
  if($xcld=="Y"){$xcld_checked=" checked";}  */
   $xfFieldDataUser.='<div class="chbSelected"><label for="xfselected'.$pidxf.'" title="Selected">Selected<input type="checkbox" id="xfselected'.$pidxf.'" name="itemsave'.$itemSaveTxt.'[xfselected]"'.$xfselected_checked.' value="Y" /></label></div>';
   $xfFieldDataUser.='<input type="hidden" id="pidxf'.$pidxf.'" name="itemsave'.$itemSaveTxt.'[pidxf]" value="'.$pidxf.'" '.$disablestatus.'>';
			$xfFieldDataUser.='<input type="hidden" id="idxf'.$pidxf.'" name="itemsave'.$itemSaveTxt.'[idxf]" value="'.$xfID.'" '.$disablestatus.'>';
   $xfFieldDataUser.='<input type="hidden" id="pid'.$pidxf.'" name="itemsave'.$itemSaveTxt.'[pid]" value="'.$pid.'" '.$disablestatus.'>';
   $xfFieldDataUser.='<input type="hidden" id="pidus'.$pidxf.'" name="itemsave'.$itemSaveTxt.'[pidus]" value="'.$pidUoSell.'" '.$disablestatus.'>';
			$xfFieldDataUser.='<input type="hidden" id="fileSystem'.$pidxf.'" name="itemsave'.$itemSaveTxt.'[fileSystem]" value="'.$xfFileSystem.'" '.$disablestatus.'>';
			$xfFieldDataUser.='<input type="hidden" id="fileUploadSettingId'.$pidxf.'" name="itemsave'.$itemSaveTxt.'[fileUploadSettingId]" value="'."pxf".$xfData["targetplace"].'" '.$disablestatus.'>';
			$xfFieldDataUser.='<input type="hidden" id="dpen'.$xfGroup.$pidxf.'" name="itemsave'.$itemSaveTxt.'[dependancy]" value="'.$xfDepGroups.'" '.$disablestatus.'>';
			$xfFieldDataUser.='<input type="hidden" id="targetplace'.$pidxf.'" name="itemsave'.$itemSaveTxt.'[targetplace]" value="'.$xfGroup.'" '.$disablestatus.'>';
			$xfFieldDataUser.='<input type="hidden" id="stand'.$pidxf.'" name="itemsave'.$itemSaveTxt.'[stand]" value="'.$standalone.'" '.$disablestatus.'>';
			$xfFieldDataUser.='<input type="hidden" id="imageProduct'.$pidxf.'" name="itemsave'.$itemSaveTxt.'[imageProduct]" value="'.$xfImgP.'" '.$disablestatus.'>';
			$xfFieldDataUser.='<div class="wrapImgplace">';
   $imgToShow=["X"=>"checked","D"=>"","P"=>""];
   $captToShow=["X"=>"checked","D"=>"","P"=>""];
   switch($xfData["hintimage_show"])
   {
				case "DEFAULT":{$imgToShow=["X"=>"","D"=>"checked","P"=>""];break;}					
				case "PRODUCT":{$imgToShow=["X"=>"","D"=>"","P"=>"checked"];break;}
				case "N":{$imgToShow=["X"=>"checked","D"=>"","P"=>""];break;}    
    default: {$imgToShow=["X"=>"checked","D"=>"","P"=>""];break;} 
   }
   switch($xfData["captiontxt_show"])
   {
 			case "DEFAULT":{$captToShow=["X"=>"","D"=>"checked","P"=>""];break;}					
				case "PRODUCT":{$captToShow=["X"=>"","D"=>"","P"=>"checked"];break;}
				case "N":{$captToShow=["X"=>"checked","D"=>"","P"=>""];break;}       
				default:{$captToShow=["X"=>"checked","D"=>"","P"=>""];break;}       
   }
   if(empty($xfData['defaultCaptiontxt']) && empty($xfData['prodCaptiontxt'])){$captToShow=["X"=>"checked","D"=>"","P"=>""];}
   if(empty($xfData["defaultHintImage"]) && empty($xfData["prodHintImage"])){$imgToShow=["X"=>"checked","D"=>"","P"=>""];}
			$imgDefaultSrc=checkIfFileExists($pathXFImagesD,$xfImgD,"placeholderwhite.jpg");
   //printR($imgDefaultSrc);
   ${"disabledImg".$pidxf."D"}="";
   if($imgDefaultSrc["status"]=="N"){${"disabledImg".$pidxf."D"}="disabled";}
			
   $imgProdSrc=checkIfFileExists($pathXFImagesP,$xfImgP,"placeholderwhite.jpg");
   ${"disabledImg".$pidxf."P"}="";
   if($imgProdSrc["status"]=="N"){${"disabledImg".$pidxf."P"}="disabled";}
   
   $xfFieldDataUser.='<div id="imgplace'.$pidxf.'N" class="imgplace">';
				$xfFieldDataUser.='<div class="imgShowRadioHead">';
     $xfFieldDataUser.='<input id="hintimage'.$pidxf.'N" name="itemsave'.$itemSaveTxt.'[hintimage_show]" class="radioImgShow exyn" '.$imgToShow["X"].' type="radio" value="N" title="Hide XField Option Image" '.$disablestatus.'>';
					$xfFieldDataUser.='<label for="hintimage'.$pidxf.'N">X</label></div>';
				$xfFieldDataUser.='</div>';
    //xf img default
    $xfFieldDataUser.='<div id="imgplace'.$pidxf.'D" class="imgplace w44img">';
					$xfFieldDataUser.='<div class="imgShowRadioHead">';
      $xfFieldDataUser.='<input '.${"disabledImg".$pidxf."D"}.' id="hintimage'.$pidxf.'D" name="itemsave'.$itemSaveTxt.'[hintimage_show]" class="radioImgShow exyn" '.$imgToShow["D"].' type="radio" value="DEFAULT" title="Use Dafault XField Option Image" '.$disablestatus.'>';
      $xfFieldDataUser.='<label for="hintimage'.$pidxf.'D">DFLT</label>';
     $xfFieldDataUser.='</div>';
					$xfFieldDataUser.='<img width="40" height="40" id="imgDefaultHint'.$pidxf.'" class="imghint" src="'.$imgDefaultSrc["fullPath"].'">';
					$xfFieldDataUser.='<div class="showImg"><div>DEFAULT XFIELD IMAGE</div><img class="imghintshow" id="previewimgDefaultHint'.$pidxf.'" src="'.$imgDefaultSrc["fullPath"].'"></div>';
				$xfFieldDataUser.='</div>';
    //xf img prod
    $xfFieldDataUser.='<div id="imgplace'.$pidxf.'P" class="imgplace w44img">';
					$xfFieldDataUser.='<div class="imgShowRadioHead">';
      $xfFieldDataUser.='<input '.${"disabledImg".$pidxf."P"}.' id="hintimage'.$pidxf.'P" name="itemsave'.$itemSaveTxt.'[hintimage_show]" class="radioImgShow exyn" '.$imgToShow["P"].' type="radio" value="PRODUCT" title="Use Products Specific XField Option Image" '.$disablestatus.'>';
      $xfFieldDataUser.='<label for="hintimage'.$pidxf.'P">PROD</label>';
     $xfFieldDataUser.='</div>';
     $xfFieldDataUser.='<img width="40" height="40" id="imgProdHint'.$pidxf.'" class="imghint" src="'.$imgProdSrc["fullPath"].'">';
					$xfFieldDataUser.='<div class="showImg"><div>PRODUCT XFIELD IMAGE</div><img class="imghintshow" id="previewimgProdHint'.$pidxf.'" src="'.$imgProdSrc["fullPath"].'"></div>';
				$xfFieldDataUser.='</div>';
			
    $xfFieldDataUser.='<div class="fileFCustomImgWrapper w20">';
   	if($uploadForm){
				$xfFieldDataUser.='<button type="button" class="sbtn" id="fileFCustomImg'.$pidxf.'"><div class="supload" title="Upload"></div></button>';
    $showClass="dn";
    if($imgProdSrc["status"]=='Y'){$showClass="";}
    $xfFieldDataUser.='<button type="button" class="sbtn '.$showClass.'" id="delXFProdImage'.$pidxf.'"><div class="delete" title="Delete"></div></button>';
    $xfFieldDataUser.=createUploadForm($xfID,$pid,$pidUoSell,"xf");
    }	
			$xfFieldDataUser.='</div>';							
		$xfFieldDataUser.='</div>';
		$xfFieldDataUser.='<div class="dataRest">';
			$xfFieldDataUser.='<div data-xfid="'.$xfID.'" id="caption'.$pidxf.'N" class="caption mw20">';
				$xfFieldDataUser.='<div class="captionShowRadioHead txA_c">';
					$xfFieldDataUser.='<input id="hintcaption'.$pidxf.'N" name="itemsave'.$itemSaveTxt.'[captiontxt_show]" class="radioCaptionShow exyn" '.$captToShow["X"].' type="radio" value="N" title="Hide Caption Text" '.$disablestatus.'>';
				$xfFieldDataUser.='<div>X</div>';
   $xfFieldDataUser.='</div>';
  $xfFieldDataUser.='</div>';
		${"disabledHint".$pidxf."D"}="";
  if(empty($xfData['defaultCaptiontxt'])){${"disabledHint".$pidxf."D"}="disabled";}
		$xfFieldDataUser.='<div id="caption'.$pidxf.'D" class="caption">';
			$xfFieldDataUser.='<div class="captionShowRadioHead mw30">';
    $xfFieldDataUser.='<input '.${"disabledHint".$pidxf."D"}.' id="hintcaption'.$pidxf.'D" name="itemsave'.$itemSaveTxt.'[captiontxt_show]" class="radioCaptionShow exyn" '.$captToShow["D"].' type="radio" value="DEFAULT" title="Display Default Caption Text" '.$disablestatus.'>';
				$xfFieldDataUser.='<div>DFLT</div>';
			$xfFieldDataUser.='</div>';			
			$xfFieldDataUser.='<div class="efynt"><textarea disabled id="defaultCaptiontxt'.$pidxf.'" name="itemsave'.$itemSaveTxt.'[defaultCaptiontxt]"  rows="5" class="formInput font12 xfTxtArea" maxlength="250" '.$disablestatus.'>'.$xfData['defaultCaptiontxt'].'</textarea></div>';
  $xfFieldDataUser.='</div>';
		${"disabledHint".$pidxf."P"}="";
  if(empty($xfData['prodCaptiontxt'])){${"disabledHint".$pidxf."P"}="disabled";}
		$xfFieldDataUser.='<div data-xfid="'.$xfID.'" id="caption'.$pidxf.'P" class="caption">';
			$xfFieldDataUser.='<div class="captionShowRadioHead mw30">';
				$xfFieldDataUser.='<input '.${"disabledHint".$pidxf."P"}.' id="hintcaption'.$pidxf.'P" name="itemsave'.$itemSaveTxt.'[captiontxt_show]" class="radioCaptionShow exyn" '.$captToShow["P"].' type="radio" value="PRODUCT" title="Display Product Specific Caption Text">';
				$xfFieldDataUser.='<div>PROD</div>';					
			$xfFieldDataUser.='</div>';
			$xfFieldDataUser.='<div class="efynt"><textarea id="prodCaptiontxt'.$pidxf.'" name="itemsave'.$itemSaveTxt.'[prodCaptiontxt]"  rows="5" class="formInput font12 xfTxtArea" maxlength="250" '.$disablestatus.'>'.$xfData['prodCaptiontxt'].'</textarea><div id="pcharNum'.$pidxf.'"></div>';
  $xfFieldDataUser.='</div>';
 $xfFieldDataUser.='</div>';
  $xfFieldDataUser.='<div class="xfSnippetCont posRel">';
   $xfFieldDataUser.='<label for="xfSnippet'.$pidxf.'" title="More Info Snippet">More Info:</label>';
   //$xfFieldDataUser.='<input type="text" class="getProductList" id="xfSnippet'.$pidxf.'" name="itemsave'.$itemSaveTxt.'[xfSnippet]" readonly data-snippet="xfSnippet'.$pidxf.'" value="'.$xfData['moreInfoSnippet'].'" '.$disablestatus.'/>';
   $xfFieldDataUser.='<div id="xfSnippet'.$pidxf.'_List" class="multilistXF txA_l" style="display: none;" data-snippet="xfSnippet'.$pidxf.'"></div>';
   $xfFieldDataUser.='<div class="sbtw posAbs prevbt">';
    $xfFieldDataUser.='<div id="xfSnippet'.$pidxf.'_Switch" class="stogglearrowProdOn arrowListP" data-snippet="xfSnippet'.$pidxf.'"></div>';
   $xfFieldDataUser.='</div>';
   
  $xfFieldDataUser.='</div>';
  $xfFieldDataUser.='<div class="snippetDiv dn" id="xfSnippet'.$pidxf.'_ContentPreview"></div>';
  //$xfFieldDataUser.='<div class="chbXclItem"><label for="xclude'.$pidxf.'" title="Exclude from Dependant Groups">Dependant Exclude<input type="checkbox" id="xclude'.$pidxf.'" name="itemsave'.$itemSaveTxt.'[xclde]"'.$xcld_checked.' value="Y" /></label></div>';
			
 $xfFieldDataUser.='</div>';
$xfFieldDataUser.='</div>';
$xfFieldDataUser.='</div>';
return $xfFieldDataUser;
}

function createUploadForm($idXF,$pid="",$pidUoSell="",$diffsel="xf")
{
	global $pathslash;
// /echo $pidUoSell;
 if(!empty($pid)){$idRes=$pid.'_'.$pidUoSell.'_'.$idXF;}
 else{$idRes='0_'.$idXF;}
	$uplform="";
	$uplform.='<div class="xfImageWrapper'.$idRes.'">';
 //$uplform.=$pidUoSell;
		$uplform.='<div class="closeXF"><img src="'.$pathslash.'images/iClose.jpg"></div>';
		$uplform.='<label class="file">';
			$uplform.='<input type="file" id="xfFile_'.$diffsel.'_'.$idRes.'">';
			$uplform.='<div class="fileFCustom" id="fileFCustom_'.$diffsel.'_'.$idRes.'">';
				$uplform.='<div class="chooseFiletxt">Chooose file...</div>';
				$uplform.='<div class="browsetxt">Browse</div>';
			$uplform.='</div>';
		$uplform.='</label>';
		$uplform.='<div class="fileChosen" id="fileChosen_'.$diffsel.'_'.$idRes.'">';
			$uplform.='<button type="button" class="sbtn xfidelete_'.$diffsel.'_'.$idRes.'"><div class="delete" data-tooltiptop="Delete"></div></button>';
			$uplform.='<input name="newImgName_'.$diffsel.'_'.$idRes.'" id="newImgName_'.$diffsel.'_'.$idRes.'" type="hidden">';
			$uplform.='<input name="existImgName_'.$diffsel.'_'.$idRes.'" id="existImgName_'.$diffsel.'_'.$idRes.'" type="hidden" value="">';			
			$uplform.='<input id="fileN_'.$diffsel.'_'.$idRes.'" class="uploadFilename" disabled>';
			$uplform.='<div class="uploadtxt" id="xfimgupload_'.$diffsel.'_'.$idRes.'">Upload</div>';
		$uplform.='</div>';
	$uplform.='</div>';
	return $uplform;
}

function getOnlyParcelTypes()
{
	global $pDB,$sqlQuery;
	$listShippingParcels=[];
	$sqlR = $sqlQuery["shipping_parcelTypes"];
	$resultR = mysqli_query($pDB,$sqlR);
	if(mysqli_num_rows($resultR)>0)
	{
		while($rowR = mysqli_fetch_assoc($resultR)){
			$listShippingParcels[$rowR["id_item"]]=$rowR["parcelType"];
		}
	}
	return $listShippingParcels;
}

function createSignature(array $dataS, $key) 
{
	ksort($dataS);
	$ret = http_build_query($dataS, '', '&');

	$ret = str_replace(array('%0D%0A', '%0A%0D', '%0D'), '%0A', $ret);
	return hash('SHA512', $ret . $key);
}
/*function unbclockAdminUsers()
{
	global $pDB;

	$sqlunlock = "UPDATE user SET login_attempts = 0, time_blocked=0  WHERE time_blocked>0 and  time_blocked<".time();
	mysqli_query($pDB,$sqlunlock);
	return mysqli_affected_rows($pDB);
}*/

/*function unbclockAdminUser($userID,$userName)
{
	global $pDB;
	$sqlunlock = "UPDATE user SET login_attempts = 0, time_blocked=0  WHERE id_item =".$userID." and ulogin = '".$userName."'";
	mysqli_query($pDB,$sqlunlock);
}*/

/*function blockAdminUser($userID,$userName,$settime=0)
{
	global $pDB;
	$settimeout=0;
	if($settime>0){$settimeout=time()+$settime;}
	$sqlunlock = "UPDATE user SET login_attempts = login_attempts+1, time_blocked=".$settimeout."  WHERE id_item =".$userID." and ulogin = '".$userName."'";
	mysqli_query($pDB,$sqlunlock);
}*/

function checkedToAccess($accesscode)
{
 global $access;
 if(array_key_exists($accesscode, $access[$_SESSION['adminuser']['userType']]))
 {
  $access[$_SESSION['adminuser']['userType']][$accesscode]["open"]="Y";    
 }
}

/*function buildTreeMenu(array &$allMenu, $parentId = 0, $trimID = "", $sub = true) {
 // ok stays here 
 $branch = [];
 $subSections = [];
 foreach ($allMenu as $element) {
  if ($element['g_parentid'] == $parentId && $element['id_item'] != $trimID) {
   if ($sub) {
    $subSections = buildTreeMenu($allMenu, $element['id_item'], $trimID, $sub);
   }
   $element['subSections'] = $subSections;
   $branch[$element['id_item']] = $element;
  }
 }
 return $branch;

}*/

function toULMenuWithPosition(array $array,$ulID)
{/*ok*/
	global $pathslash,$adminSetPath;
	//printR($array);
	if(!empty($ulID)){$html = '<ul id="elemUL_'.$ulID.'">' . PHP_EOL;}
	else{$html = '<ul>' . PHP_EOL;}
		
		foreach ($array as $value)
		{
			$subSectionsClass="";
			if (count($value['subSections'])>0){$subSectionsClass=" subCnt";}
			if(!empty($value['g_link']) && $value['g_type']=='LINK'){$html .= '<li class="listnone'.$subSectionsClass.'" id="elemLi_'.$value['g_accessCode'].'"><a href="'.$pathslash.$adminSetPath.$value['g_link'].'">'. $value['g_name'].'</a>';}
			else{$html .= '<li class="listnone'.$subSectionsClass.'" id="elemLI_'.$value['g_accessCode'].'"><input type="checkbox" id="menuCB_'.$value['g_accessCode'].'" checked=""><label for="menuCB_'.$value['g_accessCode'].'">'.$value['g_name'].'</label>';}
//			/$html .= '<li class="listnone">'. $value['g_name'];
			if (count($value['subSections'])>0){
				//$html .= '<div class="arrow-down"></div>';
			//	$html .= '<input type="checkbox" id="menuCB_'.$value['g_accessCode'].'" checked=""><label></label>';
				$html .= toULMenuWithPosition($value['subSections'],$value['g_accessCode']);
				
			}
			$html .= '</li>' . PHP_EOL;
		}
		$html .= '</ul>' . PHP_EOL;
		return $html;
}



function createAdminMenuGroup($record)
{
 global $access;
 $chkb_checked="";
 $menuGroupCode="";
 $accesAllowedFieldsArr=$access[$_SESSION['adminuser']['userType']];
 if(array_key_exists($record["accessCode"], $accesAllowedFieldsArr)){
  if($accesAllowedFieldsArr[$record['accessCode']]["open"]=='N'){$chkb_checked="checked";}
  $menuGroupCode='<div id="'.$record['accessCode'].'">';
  $menuGroupCode.='<input type="checkbox" id="menuchk'.$record['accessCode'].'" '.$chkb_checked.'>';
  $menuGroupCode.='<div id=switch_'.$record['accessCode'].'><div class="groupHeader"><label for="menuchk'.$record['accessCode'].'">'.$record['name'].'</label><div class="arrowswitch_'.$record['accessCode'].'"></div></div>';
  if(count($record["sub"])>0)
  {
   $menuGroupCode.='<div class="groupWrapper">';
   foreach($record["sub"] as $m=>$t){
    switch($t["type"])
    {
     case "SUBMENU":
     {
      $menuGroupCode.=createAdminMenuSUBMENU($t);
      break;
     }     
     case "LINK":
     {
      $menuGroupCode.=createAdminMenuLINK($t);
      break;
     }
    }
   }
   $menuGroupCode.='</div>';
  }
  $menuGroupCode.='</div>';
  $menuGroupCode.='</div>';
 }
 return $menuGroupCode;
}

function createAdminMenuSUBMENU($record)
{
 global $access;
 $chkb_checked="";
 $menuSubCode="";
 $accesAllowedFieldsArr=$access[$_SESSION['adminuser']['userType']];
 if(array_key_exists($record["accessCode"], $accesAllowedFieldsArr)){
  if($accesAllowedFieldsArr[$record['accessCode']]["open"]=='N'){$chkb_checked="checked";}
  $menuSubCode.='<input type="checkbox" id="menuchk'.$record['accessCode'].'" '.$chkb_checked.'>';
  $menuSubCode.='<div id=switch_'.$record['accessCode'].'><div class="subHeader"><div class="arrowswitch_'.$record['accessCode'].'"></div><label for="menuchk'.$record['accessCode'].'">'.$record['name'].'</label></div>';
  if(count($record["sub"])>0)
  {
   $menuSubCode.='<div class="subWrapper">';
   foreach($record["sub"] as $m=>$t){
    switch($t["type"])
    {
         
     case "LINK":
     {
      $menuSubCode.=createAdminMenuLINK($t);
      break;
     }
    }
   }
   $menuSubCode.='</div>';
  }  
  $menuSubCode.='</div>';
 }
 return $menuSubCode;
}

function createAdminMenuLINK($record)
{
 global $pathslash,$adminSetPath,$access,$revCounters;
 $requestURI=str_replace($adminSetPath, "", $_SERVER["REQUEST_URI"]);
 $menuLinkCode="";
 $counter="";
 $cntr=0;
 //printR($record);
 if(array_key_exists("counter", $record)){
  switch($record['counter'])
  {
   case "cntr_OrdersList":
   {
    $cntr=countRecords("ordersNEW","(process='N' or pay='N' or delivered='N') and optCanDelete!='N'");
    break;
   }
   case "cntr_ReviewsAsk":
   {
    $cntr=$revCounters["cntr_ReviewsAsk"];
    break;
   }
   case "cntr_ReviewsNew":
   {
    $cntr=$revCounters["cntr_ReviewsNew"];
    break;
   }
   case "cntr_ReviewsReply":
   {
    $cntr=$revCounters["cntr_ReviewsReply"];
    break;
   }
   case "cntr_ReviewsAccepted":
   {
    $cntr=$revCounters["cntr_ReviewsAccepted"];
    break;
   }
   case "cntr_ReviewsRejected":
   {
    $cntr=$revCounters["cntr_ReviewsRejected"];
    break;
   }
   case "cntr_ReviewsRequested":
   {
    $cntr=$revCounters["cntr_ReviewsRequested"];
    break;
   }
   case "cntr_ReviewsExpired":
   {
    $cntr=$revCounters["cntr_ReviewsExpired"];
    break;
   }
  } 

  $counter='<div id="'.$record['counter'].'" class="counter">('.$cntr.')</div>';
 }
 $actLink="";
 if($requestURI=="/".$record['link']){$actLink="mActive";} 
 $accesAllowedFieldsArr=$access[$_SESSION['adminuser']['userType']];
 if(array_key_exists($record["accessCode"], $accesAllowedFieldsArr)){
  switch($record["level"])
  {
   case 0:
   {
    $menuLinkCode.='<div id="'.$record['accessCode'].'" class="linkTopLevel"><a href="'.$pathslash.$adminSetPath.$record['link'].'">'.$record['name'].'</a></div>';
    break;
   }
   default:
   {
    $menuLinkCode.='<div class="linkSubLevel"><a class="'.$actLink.'" href="'.$pathslash.$adminSetPath.$record['link'].'">'.$record['name'].'</a>'.$counter.'</div>'; 
    break;
   }
  }
 }
 return $menuLinkCode;
}

function checkIP($ip)
{
 global $sqlQuery;
 $ipVal=filter_var($ip, FILTER_VALIDATE_IP);

 $sql=$sqlQuery["ipAllowed"]." where ipString='".$ipVal."'";
 //echo $sql;
 $dataRes=get1Record($sql);
 if(!empty($dataRes)){return true;}else{return false;}
}

function checkIfUserExists($userLogin,$uPassword="")
{
 global $sqlQuery;
 $userLogin = trim($userLogin);
 if(!empty($uPassword)){
  $encPasswd=md5($uPassword);
  $sql=$sqlQuery["user"]." where ulogin='".$userLogin."' and pass='".$encPasswd."'";
  $dataRes=get1Record($sql);
  return $dataRes;
 }
 else{
  $sql=$sqlQuery["user"]." where ulogin='".$userLogin."'";
  $dataRes=get1Record($sql);
  if(!empty($dataRes)){return true;}else{return false;}
 }
}

function tokenIPCheck($ip,$token)
{
 global $pDB,$sqlQuery;
 $sql=$sqlQuery["ipAllowed"]." where ipString=".$ip." and token='".$token."' and validToken>";
 $dataRes=get1Record($sql);
 
}

function getCurrentFolderFromRequestUri() {
	$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH); // strips query string
	$parts = explode('/', trim($uri, '/'));
	return count($parts) > 1 ? $parts[count($parts) - 2] : '';
}

$currentFolder = getCurrentFolderFromRequestUri();

function renderMenu($items)
{
	global $pathslash, $adminSetPath, $revOrders, $cnt1stlevel;
	static $submenuId = 0;
	static $currentFolder = null;

	if ($currentFolder === null) {
		$currentFolder = getCurrentFolderFromRequestUri(); // our reliable URI-based method
	}

	$html = "<ul>";

	foreach ($items as $item) {
		$labelRaw = htmlspecialchars($item['g_name']);
		$hasChildren = !empty($item['children']);
		$isLink = !empty($item['g_link']);
		$parentClass = ($item['g_parentid'] == 0) ? "mi_class0" : "";

		// Get folder from g_link
		$linkFolder = $isLink ? explode('/', $item['g_link'])[0] : '';
		$isActive = ($linkFolder === $currentFolder);

		// Check if any child is active (recursively!)
		$childHasActive = false;
		if ($hasChildren) {
			foreach ($item['children'] as $child) {
				if (!empty($child['g_link']) && explode('/', $child['g_link'])[0] === $currentFolder) {
					$childHasActive = true;
					break;
				}
			}
		}

		// Inject "Y" to force open if active or child is active
		if ($isActive || $childHasActive) {
			$item['g_opened'] = 'Y';
		}

		// Counter
		if (!empty($item['g_counterName'])) {
			$countVal = $revOrders[$item['g_counterName']] ?? 0;
			$cnt1stlevel = "<span class='counterBall'>{$countVal}</span>";
		} else {
			$cnt1stlevel = "";
		}

		$activeClass = $isActive ? 'activeMenuItem' : '';

		if ($hasChildren) {
			$submenuId++;
			$submenuIdAttr = "id='submenu{$submenuId}'";
			$submenuStyle = ($item['g_opened'] === 'Y') ? "" : "style='display:none;'";
			$arrowIcon = ($item['g_opened'] === 'Y') ? '&#x25BC;' : '&#x25BA;';
			$toggleArrow = "<span class='toggle-arrow {$parentClass}'><span class='arrow-icon'>{$arrowIcon}</span></span>";
			$toggleLabel = "<span class='toggle-label {$parentClass} {$activeClass}' data-toggle='submenu{$submenuId}'>"
						 . $toggleArrow
						 . "<span class='label-text'>{$labelRaw}{$cnt1stlevel}</span>"
						 . "</span>";
		} else {
			$toggleLabel = "<span class='label-text {$parentClass} {$activeClass}'>{$labelRaw}{$cnt1stlevel}</span>";
			$submenuIdAttr = "";
			$submenuStyle = "";
		}

		if ($isLink) {
			$link = htmlspecialchars($pathslash . $adminSetPath . $item['g_link']);
			$label = "<a href='{$link}'>{$toggleLabel}</a>";
		} else {
			$label = $toggleLabel;
		}

		$html .= "<li>{$label}";

		if ($hasChildren) {
			$html .= "<ul {$submenuIdAttr} {$submenuStyle}>" . renderMenu($item['children']) . "</ul>";
		}

		$html .= "</li>";
	}

	$html .= "</ul>";
	return $html;
}


/*
function renderMenu($items)
{
	global $pathslash, $adminSetPath, $revOrders, $cnt1stlevel;
	static $submenuId = 0;
	static $currentFolder = null;

	if ($currentFolder === null) {
		$currentFolder = getCurrentFolderFromRequestUri(); // We call our function here only once
	}
	$html = "<ul>";

	foreach ($items as $item) {
		$labelRaw = htmlspecialchars($item['g_name']);
		$hasChildren = !empty($item['children']);
		$isLink = !empty($item['g_link']);
		$parentClass = ($item['g_parentid'] == 0) ? "mi_class0" : "";

		// Counter
		if (!empty($item['g_counterName'])) {
			$countVal = $revOrders[$item['g_counterName']] ?? 0;
			$cnt1stlevel = "<span class='counterBall'>{$countVal}</span>";
		} else {
			$cnt1stlevel = "";
		}

		// Highlighting
		$isActive = false;
		if (!empty($item['g_link'])) {
			$folder = explode('/', $item['g_link'])[0]; // get folder name from g_link
			if ($folder === $currentFolder) {
				$isActive = true;
			}
		}

		$activeClass = $isActive ? 'activeMenuItem' : '';

		// Label rendering
		if ($hasChildren) {
			$submenuId++;
			$submenuIdAttr = "id='submenu{$submenuId}'";
			$submenuStyle = ($item['g_opened'] === 'Y') ? "" : "style='display:none;'";
			$arrowIcon = ($item['g_opened'] === 'Y') ? '&#x25BC;' : '&#x25BA;';
			$toggleArrow = "<span class='toggle-arrow {$parentClass}'><span class='arrow-icon'>{$arrowIcon}</span></span>";
			$toggleLabel = "<span class='toggle-label {$parentClass} {$activeClass}' data-toggle='submenu{$submenuId}'>"
						 . $toggleArrow
						 . "<span class='label-text'>{$labelRaw}{$cnt1stlevel}</span>"
						 . "</span>";
		} else {
			$toggleLabel = "<span class='label-text {$parentClass} {$activeClass}'>{$labelRaw}{$cnt1stlevel}</span>";
			$submenuIdAttr = "";
			$submenuStyle = "";
		}

		// Link wrapper
		if ($isLink) {
			$link = htmlspecialchars($pathslash . $adminSetPath . $item['g_link']);
			$label = "<a href='{$link}'>{$toggleLabel}</a>";
		} else {
			$label = $toggleLabel;
		}

		$html .= "<li>{$label}";

		if ($hasChildren) {
			$html .= "<ul {$submenuIdAttr} {$submenuStyle}>" . renderMenu($item['children']) . "</ul>";
		}

		$html .= "</li>";
	}

	$html .= "</ul>";
	return $html;
}
*/

/*
function renderMenu($items)
{
 global $pathslash,$adminSetPath,$revOrders,$cnt1stlevel;
 static $submenuId = 0; // Unique ID counter

 $html = "<ul>";
 foreach ($items as $item) {
  $labelRaw = htmlspecialchars($item['g_name']);
  $hasChildren = !empty($item['children']);
  $isLink = !empty($item['g_link']);
  $parentClass = ($item['g_parentid'] == 0) ? "mi_class0" : "";
  //echo $item['g_counterName'];
  //if(!empty($item['g_counterName'])){$cnt1stlevel="(".$revOrders[$item['g_counterName']].")";}else{$cnt1stlevel="";}
  if(!empty($item['g_counterName'])){$countVal = $revOrders[$item['g_counterName']];$cnt1stlevel = "<span class='counterBall'>{$countVal}</span>";}
  else{$cnt1stlevel = "";}

  if ($hasChildren) {
   $submenuId++;
   $submenuIdAttr = "id='submenu{$submenuId}'";
   $submenuStyle = ($item['g_opened'] === 'Y') ? "" : "style='display:none;'";
   $arrowIcon = ($item['g_opened'] === 'Y') ? '&#x25BC;' : '&#x25BA;';
   $toggleArrow = "<span class='toggle-arrow {$parentClass}'><span class='arrow-icon'>{$arrowIcon}</span></span>";
   $toggleLabel = "<span class='toggle-label {$parentClass}' data-toggle='submenu{$submenuId}'>"
                . $toggleArrow
                . "<span class='label-text'>{$labelRaw}{$cnt1stlevel}</span>"
                . "</span>";
  } else {
   $toggleLabel = "<span class='label-text {$parentClass}'>{$labelRaw}{$cnt1stlevel}</span>";
   $submenuIdAttr = "";
   $submenuStyle = "";
  }

  if ($isLink) {
   $link = htmlspecialchars($pathslash.$adminSetPath.$item['g_link']);
   // If link exists, wrap label in <a>, don't wrap toggle-label to not break link
   $label = $toggleLabel ? $toggleLabel : '';
   $label = "<a href='{$link}'>{$label}</a>";
  } else {
   $label = $toggleLabel;
  }

  $html .= "<li>{$label}";

  if ($hasChildren) {
   $html .= "<ul {$submenuIdAttr} {$submenuStyle}>" . renderMenu($item['children']) . "</ul>";
  }

  $html .= "</li>";
 }
 $html .= "</ul>";

 return $html;
}*/

function getMenuItems($parentId = 0) {
 global $pDB;

 $parentId = (int)$parentId; // Always sanitize your inputs
 $query = "SELECT * FROM menuGroups WHERE g_visible='Y' and g_parentid = $parentId ORDER BY g_position ASC";
 $result = mysqli_query($pDB, $query);

 $items = [];
 if ($result) {
  while ($row = mysqli_fetch_assoc($result)) {
   $children = getMenuItems($row['id_item']); // Recursive call
   if (!empty($children)) {
    $row['children'] = $children;
   }
   else{
    $row['children']=[];
   }
   $items[] = $row;
  }
 }

 return $items;
}
function getOrderCounters()
{
 global $pDB;
 $sql = "SELECT
  SUM(CASE WHEN orderStatus='PURCHASE' AND pay='Y' THEN 1 ELSE 0 END) AS cntr_PaidOrders,
  SUM(CASE WHEN orderStatus='PURCHASE' AND pay='N' THEN 1 ELSE 0 END) AS cntr_UnPaidOrders,
  SUM(CASE WHEN orderStatus='QUOTE' THEN 1 ELSE 0 END) AS cntr_QuotePrice,
  SUM(CASE WHEN orderStatus='SELECTION' THEN 1 ELSE 0 END) AS cntr_SavedSelection,
  SUM(CASE WHEN orderStatus='QUESTION' THEN 1 ELSE 0 END) AS cntr_AskedQuestion
 FROM ordersNEW
 WHERE (delivered='N' or process='N')"; 
 
 $sql = "SELECT
  SUM(CASE WHEN orderStatus='PURCHASE' AND pay='Y' AND `date` >= UNIX_TIMESTAMP(NOW() - INTERVAL 60 DAY) THEN 1 ELSE 0 END) AS cntr_PaidOrders,
  SUM(CASE WHEN orderStatus='PURCHASE' AND pay='N' AND `date` >= UNIX_TIMESTAMP(NOW() - INTERVAL 60 DAY) THEN 1 ELSE 0 END) AS cntr_UnPaidOrders,
  SUM(CASE WHEN orderStatus='QUOTE'      AND `date` >= UNIX_TIMESTAMP(NOW() - INTERVAL 60 DAY) THEN 1 ELSE 0 END) AS cntr_QuotePrice,
  SUM(CASE WHEN orderStatus='SELECTION'  AND `date` >= UNIX_TIMESTAMP(NOW() - INTERVAL 60 DAY) THEN 1 ELSE 0 END) AS cntr_SavedSelection,
  SUM(CASE WHEN orderStatus='QUESTION'   AND `date` >= UNIX_TIMESTAMP(NOW() - INTERVAL 60 DAY) THEN 1 ELSE 0 END) AS cntr_AskedQuestion
 FROM ordersNEW
 WHERE (delivered='N' OR process='N');";
 
 //echo $sql;
 $result = mysqli_query($pDB, $sql);
 if (mysqli_num_rows($result) > 0) {
  $row = mysqli_fetch_assoc($result);
  $cnt = $row;
 }
 return $cnt; 
}
/*function getMenuAdmin()
{
 global $menuTree,$access;
 $accesAllowedFieldsArr=$access[$_SESSION['adminuser']['userType']];
 $menuSourceCode="";
 
 foreach($menuTree as $m=>$t)
 {
  if (array_key_exists($t['accessCode'], $accesAllowedFieldsArr)){
   switch($t["type"])
   {
    case "GROUP":
    {
     $menuSourceCode.=createAdminMenuGroup($t);
     break;
    }
    case "SUBMENU":
    {
     $menuSourceCode.=createAdminMenuSUBMENU($t);
     break;
    }
    case "LINK":
    {
     $menuSourceCode.=createAdminMenuLINK($t);
     break;
    }
   }
  }
 }
 return $menuSourceCode;
}
*/
/*function getRightDivMenuGroup($topMenuHead,$openStatus)
{
	global $pathslash,$adminSetPath,$access;
 
 $accesAllowedFieldsArr=$access[$_SESSION['adminuser']['userType']];
 $line='<div id="'.$topMenuHead['accessCode'].'" class="menuGroup" '.$openStatus["open"].'>';
 $arrowType="arrow-down";
 $chkb_checked="";
 if($topMenuHead["link"]===""){
  if($openStatus["open"]=='N'){$chkb_checked="checked";}
  $line.='<input type="checkbox" id="menuchk'.$topMenuHead['accessCode'].'" '.$chkb_checked.'>';
  $line.='<div class="leftMenuTopHead"><label for="menuchk'.$topMenuHead['accessCode'].'">'.$topMenuHead['name'].'</label><div class="arrowswitch_'.$topMenuHead['accessCode'].'"></div></div>';
  if(count($topMenuHead['subLinks'])>0)
  {
   $line.='<div id="subLinks_'.$topMenuHead['accessCode'].'" class="subMenuGroup">';
   foreach($topMenuHead['subLinks'] as $mSubLinks => $tSubLinks)
   {
    if(array_key_exists($tSubLinks["accessCode"], $accesAllowedFieldsArr)){
     $line.=getRightDivMenu($tSubLinks,$accesAllowedFieldsArr[$tSubLinks["accessCode"]]["open"]);
    }
   }
   $line.='</div>';
  }
  if(is_array($topMenuHead['subMenu']) && count($topMenuHead['subMenu'])>0)
  {
   $line.='<div id="subMenu_'.$topMenuHead['accessCode'].'" class="subMenuGroup">';
   foreach($topMenuHead['subMenu'] as $mSubMenu => $tSubMenu)
   {
    if(array_key_exists($tSubMenu["accessCode"], $accesAllowedFieldsArr)){
     $arrowType="arrow-down";
     $chkb_checked="";
     if($accesAllowedFieldsArr[$tSubMenu['accessCode']]["open"]=='N'){$chkb_checked="checked";}
     $line.='<input type="checkbox" id="menuchk'.$tSubMenu['accessCode'].'" '.$chkb_checked.'>';
     $line.='<div class="subMenuHead">'.getRightDivMenu($tSubMenu,$accesAllowedFieldsArr[$tSubMenu['accessCode']]["open"]).'</div>';
     if(count($tSubMenu['subLinks'])>0)
     {
      $line.='<div id="subLinks_'.$tSubMenu['accessCode'].'" class="subMenuLinks">';
      foreach($tSubMenu['subLinks'] as $m1SubLinks => $t1SubLinks)
      {
       if(array_key_exists($t1SubLinks["accessCode"], $accesAllowedFieldsArr)){
        $line.=getRightDivMenu($t1SubLinks,$accesAllowedFieldsArr[$tSubMenu['accessCode']]["open"]);
       }
      }
      $line.='</div>';
     }    
    }
   }
   $line.='</div>';
  }
 }
 else{
  
  $line.='<div class="leftMenuTopHead"><a href="'.$pathslash.$adminSetPath.$topMenuHead['link'].'">'.$topMenuHead['name'].'</a></div>';
 }
 $line.='</div>'; 
 return $line;
}
*/
/*function getRightDivMenu($arr_record,$openS,$cntr=0)
{
	global $pathslash,$adminSetPath;
 $allGeneralData=getReviewSettings();
 $requestURI=str_replace($adminSetPath, "", $_SERVER["REQUEST_URI"]);
	$linkpref='';
	$linksufx='';
	$arrow='';
	$counter='';
 $cntr_ReviewsAsk=0;
 $cntr_ReviewsNew=0;
 $cntr_ReviewsAccepted=0;
 $cntr_ReviewsRejected=0;
 $cntr_ReviewsRequested=0;
 $cntr_ReviewsExpired=0; 
 $chkb_checked="";
 if($openS=='N'){$chkb_checked="checked";}
 
	if($arr_record['counter']!=""){
  
  $sql="SELECT oh.id_item,r.orderID,r.status,oh.date,oh.customer_add_info,
  oh.priceTotalNet,oh.deliveryCost,oh.vat,oh.totalToPay,
  oh.title,oh.forename,oh.surname,
  oh.customerID,oh.accType,
  oh.address,oh.address2,oh.city,oh.country,oh.postcode,
  oh.daddress,oh.daddress2,oh.dcity,oh.dcountry,oh.dpostcode,
  oh.companyname,oh.email,oh.phone,
  oh.pay,oh.delivered,oh.deliveryDate,oh.reviewPromptDate,oh.noteAdmin,oh.process,oh.order_origin from orders_headers as oh left join reviews  as r on r.orderID=oh.id_item 

  where 
  oh.delivered='Y' and oh.deliveryDate!=''
  and ((oh.deliveryDate>='".$datesReqRev["stopRequestBeforeOrOn"]."') || (oh.deliveryDate<'".$datesReqRev["stopRequestBeforeOrOn"]."' and oh.reviewPromptDate!='')) ";
  foreach($arrOrdersCntrs as $m=>$t)
  {
   if(!empty($t["orderID"]) && $t["status"]=='NEW'){$cntr_ReviewsNew++;}
   if(!empty($t["orderID"]) && $t["status"]=='PUBLISH'){$cntr_ReviewsAccepted++;}
   if(!empty($t["orderID"]) && $t["status"]=='REJECT'){$cntr_ReviewsRejected++;}
   if(empty($t["orderID"]) && $t["deliveryDate"]<$datesReqRev["stopRequestBeforeOrOn"] && $t["reviewPromptDate"]!=''){$cntr_ReviewsExpired++;}
   if(empty($t["orderID"]) && $t["deliveryDate"]>=$datesReqRev["stopRequestBeforeOrOn"] && $t["reviewPromptDate"]!=''){$cntr_ReviewsRequested++;}
   if(empty($t["orderID"]) && $t["deliveryDate"]>=$datesReqRev["stopRequestBeforeOrOn"] && $t["reviewPromptDate"]==''){$cntr_ReviewsAsk++;}
  }
  
  $arrOrdersCntrs=getAllRecords($sql);
  switch($arr_record['counter'])
  {
   case "cntr_OrdersList":
   {
    $cntr=countRecords("orders_headers","(process='N' or pay='N' or delivered='N') and optCanDelete!='N'");
    break;
   }
   case "cntr_ReviewsAsk":
   {
    $cntr=$cntr_ReviewsAsk;
    break;
   }
   case "cntr_ReviewsNew":
   {
    $cntr=$cntr_ReviewsNew;
    break;
   }
   case "cntr_ReviewsAccepted":
   {
    $cntr=$cntr_ReviewsAccepted;
    break;
   }
   case "cntr_ReviewsRejected":
   {
    $cntr=$cntr_ReviewsRejected;
    break;
   }
   case "cntr_ReviewsRequested":
   {
    $cntr=$cntr_ReviewsRequested;
    break;
   }
   case "cntr_ReviewsExpired":
   {
    $cntr=$cntr_ReviewsExpired;
    break;
   }
  }
  $counter='<div id="'.$arr_record['counter'].'" class="counter">('.$cntr.')</div>';
 }
 
 if($arr_record['link']!="")
	{
  $id="";
  if($arr_record['id']!=""){$id='id="'.$arr_record['id'].'" ';}
  $actLink="";
  if($requestURI=="/".$arr_record['link']){$actLink="linkMenuActive";}
		$linkpref='<a '.$id.'class="menuA '.$actLink.'" href="'.$pathslash.$adminSetPath.$arr_record['link'].'">';
		$linksufx='</a>';
  $basic='<div class="subMenuLinksHead">'.$arrow.$linkpref.$arr_record['name'].$linksufx.$counter.'</div>';
	}
 else
 {
 $basic='<div class="subMenuLinksHead">'
 . '<div class="arrowswitch_'.$arr_record['accessCode'].'"></div>'
 . '<label for="menuchk'.$arr_record['accessCode'].'">'.$arr_record['name'].'</label>'
 . '</div>';  
 }

 
	//
	return $basic;
}
*/
/*function checkDataSent($dataF)
{
	if(isset($_REQUEST[$dataF]) && $_REQUEST[$dataF]!=""){return true;}else{return false;}
}*/





function formatSizeUnits($bytes)
{
	if ($bytes >= 1073741824){$bytes = number_format($bytes / 1073741824, 2, '.', '') . ' GB';}
	elseif ($bytes >= 1048576){$bytes = number_format($bytes / 1048576, 2, '.', '') . ' MB';}
	elseif ($bytes >= 1024){$bytes = number_format($bytes / 1024, 2, '.', '') . ' KB';}
	elseif ($bytes > 1){$bytes = $bytes . ' bytes';}
	elseif ($bytes == 1){$bytes = $bytes . ' byte';}
	else{$bytes = '0 bytes';}
	return $bytes;
}

function getAllPDFs()
{/*ok*/
	global $pDB,$document_root,$pathToShopimages,$fileUploadSetting;
	$listPDF = [];
	$sql = "SELECT id_item,pdf_file,pdf_desc FROM pdfs ORDER BY pdf_file ASC;";
	$result = mysqli_query($pDB,$sql);
	while ($row = mysqli_fetch_assoc($result))
	{
  $pdf=checkIfFileExists($pathToShopimages.$fileUploadSetting["pdfdocs"]["subfolders"]["normal"]["path"],$row['pdf_file'],"placeholderwhite.jpg");
  if($pdf["status"]=="Y"){
   $listPDF[$row['id_item']] = ['id_item'=>$row['id_item'],'pdf_file'=>$row['pdf_file'],'pdf_desc'=>$row['pdf_desc']];
  }
  //else{@unlink($document_root.$pathToShopimages.$fileUploadSetting["pdfdocs"]["subfolders"]["normal"]["path"].$row['pdf_file']);}
	}
	return $listPDF;
}



/*function getPruneCartsRecords($gapdays)
{//ok
	global $pDB;
	$list["customer"]=[];
 $list["nocustomer"]=[]; 
 $list["3customer"]=[];

 $todayNow=date("Y-m-d H:i:s");
 $subtr="-".$gapdays." day";
 $todayNowTS=strtotime($todayNow);
 $monthAgo=date("Y-m-d H:i:s",strtotime("$subtr", $todayNowTS));

	$sql="SELECT id_item,priceTotalNet,cartDate,customerID FROM basket where cartDate < '".$monthAgo."' order by id_item desc";
	$result = mysqli_query($pDB,$sql);
	if(mysqli_num_rows($result)>0){
		while ($row = mysqli_fetch_assoc($result))
		{
   if(!empty($row["customerID"])){$list["customer"][]=$row;}
   else{$list["nocustomer"][] = $row;}
			
		}
	}
	return $list;
}*/

/*function deletePruneCartsRecords($gapdays,$mode)
{//ok
	global $pDB;
	$list=[];

 $todayNow=date("Y-m-d H:i:s");
 $subtr="-".$gapdays." day";
 $todayNowTS=strtotime($todayNow);
 $monthAgo=date("Y-m-d H:i:s",strtotime("$subtr", $todayNowTS));
 if($mode=="withCustomerID"){$whereMode=" and customerID!=''";$journalMsg="Deleted Abandoned Carts with Customer ID";}
 if($mode=="withNocustomerID"){$whereMode=" and customerID=''";$journalMsg="Deleted Abandoned Carts with No Customer ID";}
	$sql="SELECT id_item,priceTotalNet,cartDate,customerID FROM basket where cartDate < '".$monthAgo."'".$whereMode." order by id_item desc";
	$result = mysqli_query($pDB,$sql);
	if(mysqli_num_rows($result)>0){
		while ($row = mysqli_fetch_assoc($result))
		{
			$list[] = $row;
		}
	}
 foreach($list as $m=>$t)
 {
  deleteRecord("basket","id_item",$t["id_item"],0);
  $where="cartID=".$t["id_item"];
  deleteRecordWhereQuery("basket_contents",$where,0);
 }
 updateTasks("pruneCarts",$journalMsg);
}
*/
function updateTasks($taskCode,$journalMsg)
{
 $sql="SELECT id_item,taskCode,taskname,lastrundate,frequnit,frequency,journal from tasks where taskCode='".$taskCode."'";
 $taskData=get1Record($sql);
 $todayNow=date("Y-m-d H:i:s");
 $journal=$taskData["journal"];
 $newjournal=$todayNow." - ".$journalMsg."\n".$journal;
 switch($taskData['frequnit'])
 {
  case "d": {$unitadd="day";$freq=$taskData['frequency'];$unit="day";if($taskData['frequency']>1){$unit="days";} break;}    
  case "w": {$unitadd="week";$freq=$taskData['frequency'];$unit="week";if($taskData['frequency']>1){$unit="weeks";} break;}    
  case "m": {$unitadd="day";$freq=$taskData['frequency']*30;$unit="month";if($taskData['frequency']>1){$unit="months";} break;}
  case "y": {$unitadd="year";$freq=$taskData['frequency'];$unit="year";if($taskData['frequency']>1){$unit="years";} break;}
 }
  
 if(!empty($taskData['lastrundate'])){$date = strtotime($taskData['lastrundate']);$add="+".$freq." ".$unitadd;$date = strtotime("$add", $date);}
 else{$taskData['lastrundate']="--not run yet--";$date=strtotime(date("Y-m-d"));}
 $nextrun=date("Y-m-d",$date);
 
 $recordArray=[];
 $recordArray[] = array("field"=>"lastrundate","value"=>$todayNow,"type"=>"C");
 $recordArray[] = array("field"=>"nextrundate","value"=>$nextrun,"type"=>"C");
 $recordArray[] = array("field"=>"journal","value"=>$newjournal,"type"=>"C");
 $whereClause="taskCode='".$taskCode."'";
 updateRecord("tasks",$whereClause,$recordArray,0);
}



function getProductsforSecID($aSid)
{/*ok*/
	global $pDB;
	$listArticles = [];
 $sql = "SELECT p.id_item, p.code, p.name,p.metaTitle,p.metaDescription,p.visible,p.shortdescriptionSnippet,p.description,
		p.thumbnail as image,price1,p.showprice FROM products p,products_tree pt WHERE pt.id_sec='".$aSid."' and pt.id_item=p.id_item and p.visible='Y' order by pt.position";
 //.com
	/*$sql = "SELECT p.id_item, p.code, p.name,p.metaTitle,p.metaDescription,p.visible,
		mimg.image as image,round(p.retailNetPrice,2) as retailNetPrice,round(p.tradeNetPrice,2) as tradeNetPrice,
			p.showprice FROM products p,products_tree pt left join products_mainpx as mimg on mimg.image=(select image from products_mainpx as mimg where id_prod=id_item order by mimg.pxgroup,mimg.position limit 1) WHERE pt.id_sec='".$aSid."' and pt.id_item=p.id_item and p.visible='Y' order by pt.position";
 */
	//echo $sql;
 $result = mysqli_query($pDB,$sql);
	while ($row = mysqli_fetch_assoc($result)){
		$listArticles[] = $row;
	}
	return $listArticles;
}

function generateShippingZonesRates()
{
	global $pDB,$sqlQuery;	
	$listShippingZones=[];

	$sql = $sqlQuery["shipping_zones"];
 //"SELECT id_item,zone_name,countries_List,countyList,visible,freeAboveTotalOrder,highestShippingCap FROM shipping_zones";
	$result = mysqli_query($pDB,$sql);
	if(mysqli_num_rows($result)>0)
	{
		while ($row = mysqli_fetch_assoc($result)){
			$listShippingParcels=[];
			$sqlR = $sqlQuery["shipping_parcelTypes"];
   //"SELECT id_item,parcelType FROM shipping_parcelTypes";
			$resultR = mysqli_query($pDB,$sqlR);
			if(mysqli_num_rows($resultR)>0)
			{
				while($rowR = mysqli_fetch_assoc($resultR)){
					$listShippingParcels[]=$rowR;
				}
			}
			if(count($listShippingParcels)>0){
				$listShippingZones[]=array_merge($row,["rates"=>$listShippingParcels]);
			}
		}
	}
	return $listShippingZones;
}

function getAllRatesWithZones()
{
	global $pDB;	
	$listShippingZones=[];		
	$sql = $sqlQuery["shipping_rates"];
 //"SELECT id_item,zoneID,parcelID,retailNetPrice,retailAdditional,tradeNetPrice,tradeAdditional FROM shipping_rates";
	$result = mysqli_query($pDB,$sql);
	if(mysqli_num_rows($result)>0)
	{
		while ($row = mysqli_fetch_assoc($result)){
			$listShippingZones[$row["zoneID"]][$row["parcelID"]]=["retailNetPrice"=>$row["retailNetPrice"],"retailAdditional"=>$row["retailAdditional"],"tradeNetPrice"=>$row["tradeNetPrice"],"tradeAdditional"=>$row["tradeAdditional"],"id_item"=>$row["id_item"]];
		}
	}
	return $listShippingZones;
}

function toULItemSectionsWithPosition($pid,array $array, $arrSelected,$nameCombined,$type="checkbox")
{/*ok*/
		$html = '<ul>' . PHP_EOL;
		foreach ($array as $value)
		{
   //printR($value);
			$checkedMode="";
			$nameCombined.='>'.$value["name"];
   $keySecPos=array_search($value['id_sec'], array_column($arrSelected, 'id_sec'));
   $dataPosition="9999";
   if(($keySecPos!==false)){$checkedMode="checked";$dataPosition=$arrSelected[$keySecPos]['position'];}
			//if(in_array($value['id_sec'],$arrSelected['id_sec'])){$checkedMode="checked";}
			$html .= '<li class="listnone"><label class="checkcontainer">'. $value['name'].'<input data-position="'.$dataPosition.'" data-combined="'.$nameCombined.'" type="'.$type.'" '.$checkedMode.' name="secItemAssoc" id="secItemAssoc['.$value['id_sec'].']" value="'.$pid.'|'.$value['id_sec'].'|'.$dataPosition.'"><span class="checkmark"></span></label>';
			if (count($value['subSections'])>0){$html .= toULItemSectionsWithPosition($pid,$value['subSections'],$arrSelected,$nameCombined,$type);}
			else{$nameCombined = substr($nameCombined, 0, strrpos($nameCombined, ">"));}
			$html .= '</li>' . PHP_EOL;
			if(strrpos($nameCombined, ">")>1){$nameCombined = substr($nameCombined, 0, strrpos($nameCombined, ">"));}
		}
		$html .= '</ul>' . PHP_EOL;
		return $html;
}

function toULItemSections(array $array, $arrSelected,$nameCombined,$type="checkbox")
{/*ok*/
		$html = '<ul>' . PHP_EOL;
		foreach ($array as $value)
		{
			$checkedMode="";
			$nameCombined.='>'.$value["name"];
			if(in_array($value['id_sec'],$arrSelected)){$checkedMode="checked";}
			$html .= '<li class="listnone"><label class="checkcontainer">'. $value['name'].'<input data-position="'.$value['position'].'" data-combined="'.$nameCombined.'" type="'.$type.'" '.$checkedMode.' name="secItemAssoc" id="secItemAssoc['.$value['id_sec'].']" value="'.$value['id_sec'].'"><span class="checkmark"></span></label>';
			if (count($value['subSections'])>0){$html .= toULItemSections($value['subSections'],$arrSelected,$nameCombined,$type);}
			else{$nameCombined = substr($nameCombined, 0, strrpos($nameCombined, ">"));}
			$html .= '</li>' . PHP_EOL;
			if(strrpos($nameCombined, ">")>1){$nameCombined = substr($nameCombined, 0, strrpos($nameCombined, ">"));}
		}
		$html .= '</ul>' . PHP_EOL;
		return $html;
}

function showGateways4Sorting($array)
{/*ok*/
	?>
	<ul id="sortable" class="">
		<?php 
		foreach ($array as $m=>$t)
		{
		?>
		<li data-id="<?=$t["id_item"];?>" class="sortElement">
			<div class="sortElementR">
				<div class="sortElementHeader"><?=$t["name"];?><div class="sortElementDet">Enabled: <?=$t["enabled"];?></div><div class="sortElementDet">Default: <?=$t["defaultpay"];?></div></div>
			</div>
		</li>
		<?php 
		} ?>
	</ul>
<?php
}

function showSections4Sorting($array,$pathToImgFolder)
{/*ok*/
	?>
	<ul id="sortable" class="">
		<?php 
		foreach ($array as $m=>$t)
		{
			$img=checkIfFileExists($pathToImgFolder,$t["image"],"placeholder.jpg");
		?>
		<li data-id="<?=$t["id_sec"];?>" class="sortElement">
			<div class="sortElementImg"><img class="img50" src="<?=$img["fullPath"];?>"></div>
			<div class="sortElementR">
				<div class="sortElementHeader"><?=$t["name"];?><div class="sortElementDet">Visible: <?=$t["visible"];?></div></div>
			</div>
		</li>
		<?php 
		} ?>
	</ul>
<?php
}

function uploadFiles($tmpFilePath,$imageNameToUpload,$dir_Normal_Img, $img_Normal_maxWH, $img_Normal_Ratio, $dir_Thumb_Img,  $img_Thumb_maxWH, $img_Thumb_Ratio,$extFile='')
{
	global $document_root,$pathToShopimages;
//printR(func_get_args());exit;
	if($extFile=='R'){rename($tmpFilePath, $document_root.$pathToShopimages.$dir_Normal_Img.$imageNameToUpload);}
	else
	{
 //echo "tmpFilePath=".$tmpFilePath." path=".$document_root.$pathToShopimages.$dir_Normal_Img.$imageNameToUpload;exit;
  move_uploaded_file($tmpFilePath, $document_root.$pathToShopimages.$dir_Normal_Img.$imageNameToUpload);}
	//if($extFile!='pdf')
	{
		list($widthImg, $heightImg, $imageType) = getimagesize($document_root.$pathToShopimages.$dir_Normal_Img.$imageNameToUpload);
		//echo "widthImg:".$widthImg." heightImg".$heightImg." imageType".$imageType;
		switch ($imageType) {
			case IMAGETYPE_PNG:
				$img_src = imagecreatefrompng($document_root.$pathToShopimages.$dir_Normal_Img.$imageNameToUpload); 
				break;
			case IMAGETYPE_GIF:
				$img_src = imagecreatefromgif($document_root.$pathToShopimages.$dir_Normal_Img.$imageNameToUpload); 
				break;
			case IMAGETYPE_JPEG:
				$img_src = imagecreatefromjpeg($document_root.$pathToShopimages.$dir_Normal_Img.$imageNameToUpload); 
				break;
			default:
				break;
		}
		if(!empty($img_src)){
			imageResizeRatio($document_root.$pathToShopimages.$dir_Normal_Img,$img_src,$imageNameToUpload,$widthImg,$heightImg,$img_Normal_maxWH,$img_Normal_Ratio);
			if(!empty($dir_Thumb_Img)){
				imageResizeRatio($document_root.$pathToShopimages.$dir_Thumb_Img,$img_src,$imageNameToUpload,$widthImg,$heightImg,$img_Thumb_maxWH,$img_Thumb_Ratio);
			}
		}
	}
}

function imageResizeRatio($destFilePath,$img_src,$imageNameToUpload,$widthImg,$heightImg,$maxDimentionImg,$ratioIndicator)
{
	//printR(func_get_args());exit;
	$crop_x = 0;
	$crop_y = 0;
	$modifIMG=false;
	if($ratioIndicator=="SQUARE")
	{
		$modifIMG=true;
		if(min($widthImg,$heightImg)<=$maxDimentionImg){$maxDimentionImg=min($widthImg,$heightImg);}
		$new_width  =   $maxDimentionImg;
		$new_height = $maxDimentionImg;
		if($widthImg > $heightImg) 
		{
			$crop_x = ceil(($widthImg - $heightImg) / 2);
			$widthImg  =   $heightImg;
		}
		else 
		{
			$crop_y = ceil(($heightImg - $widthImg) / 2);
			$heightImg = $widthImg;
		}
	}
	else
	{
		if(max($widthImg,$heightImg)>$maxDimentionImg){$modifIMG=true;}
		if($widthImg < $heightImg) 
		{
			$new_height = $maxDimentionImg;
			$new_width = floor($widthImg * ($new_height / $heightImg));
		}
		else 
		{
			$new_width  =   $maxDimentionImg;
			$new_height =   floor( $heightImg * ( $new_width / $widthImg ));
		}
	}
	if($modifIMG)
	{
		$img_dst = imagecreatetruecolor($new_width, $new_height);
		imagecopyresampled($img_dst,$img_src,0,0,$crop_x,$crop_y,$new_width,$new_height, $widthImg,$heightImg);
		imagejpeg($img_dst,$destFilePath.$imageNameToUpload,100);
	}
}



function exportCSV($filename, array $list)
{
 global $dirCSV;
	
	$fp = fopen($dirCSV.$filename.'.csv', 'w');
	foreach ($list as $fields) {
		fputcsv($fp, $fields);
	}	
}

function createOptionsGroup($dataArray,$type,$sort,$standalone,$pid)
{
	global $pathToShopimages,$fileUploadSetting;
	$usedXFGroups="";
	$optList="";

	foreach($dataArray[$type][$sort][$standalone] as $mXFGr=>$t)
	{
  //printR($t);
		$usedOptionsSelected="";
		$usedOptionsSelectedProdUpSell="";
		$usedOptionsRemaining="";
		$usedOptionsRemainingProdUpSell="";

		$pathXFImagesD=$pathToShopimages.$fileUploadSetting["xf".$t["settings"]["selector_efg"]]["subfolders"]["normal"]["path"];
		$pathXFImagesP=$pathToShopimages.$fileUploadSetting["pxf".$t["settings"]["selector_efg"]]["subfolders"]["normal"]["path"];
		$xfFileSystem="pxf".$t["settings"]["selector_efg"];

		$imageResizeRatio=($t["settings"]["imageResizeRatio"]=="SQUARE") ? "SQUARE" : "";

		$xfFieldUnUsedAr[$sort][$mXFGr]=[];

  $statusUsed = (!empty($t["options"]["SELECTED"])) ? "true" : "false";

  foreach($t["options"] as $mUn_Sel => $optionsSet)
  {
   if(!in_array($mUn_Sel, ["SELECTED","UNSELECTED"])) continue;

   foreach($optionsSet as $xid_item => $tXfIDS)
   {
    //$statusUsed2 = (!empty($t["options"]["SELECTED"])) ? "true" : "false";
    $xfFieldUnUsedAr[$sort][$mXFGr][$mUn_Sel][$xid_item] = [];
    $depSerialized = "";
    $map = [
    "SELECTED"   => "true",
    "UNSELECTED" => "false",
   ];

    $statusUsed = $map[$mUn_Sel] ?? $mUn_Sel; 
    //echo $mUn_Sel."tXfIDS:";printR($tXfIDS);echo "pid:".$pid."statusUsed:".$statusUsed."<br>";
    $xfFieldUnUsedAr[$sort][$mXFGr][$mUn_Sel][$xid_item] = createXFForm($tXfIDS,$pid,0,$standalone,$depSerialized,$statusUsed);
   }
  }





		$optionsWrapper="";
		$mmPrID=0;
		$optionsWrapper.='<div class="optionsWrapper" id="ssh'.$mXFGr.'_'.$mmPrID.'" data-target="'.$mXFGr.'">';

		// UNSELECTED
		$optionsWrapper.='<div id="useremainingselector'.$mXFGr.$mmPrID.'" class="font11 connectedXF'.$mXFGr.$mmPrID.'" data-target="'.$mXFGr.'">'
		                .implode("",$xfFieldUnUsedAr[$sort][$mXFGr]["UNSELECTED"] ?? []).'</div>';

		// SELECTED
		$optionsWrapper.='<div id="userselector'.$mXFGr.$mmPrID.'" class="font11 connectedXF'.$mXFGr.$mmPrID.'" data-target="'.$mXFGr.'">'
		                .implode("",$xfFieldUnUsedAr[$sort][$mXFGr]["SELECTED"] ?? []).'</div>';

		$optionsWrapper.='</div>';

		$usedXFGroups.='<div data-selector="'.$mXFGr.'" id="xfGroup'.$mXFGr.'" class="cg default'.$mXFGr.'">'
		              .'<div class="headerxfGroup">'
		              .'<div class="headerxfGroupName">'.$mXFGr.'</div>'
		              .'<div id="linked'.$mXFGr.'" class="iclinked"></div>'
		              .'</div>'
		              .$optionsWrapper
		              .'</div>';
	}

	return $usedXFGroups;
}


/*
function createOptionsGroup($dataArray,$type,$sort,$standalone,$pid)
{
 global $pathToShopimages,$fileUploadSetting;
 $usedXFGroups="";
 $optList="";
 printR($dataArray[$type][$sort][$standalone]);
 foreach($dataArray[$type][$sort][$standalone] as $mXFGr=>$t)
 {
 //printR($mXFGr);
  $usedOptionsSelected="";
  $usedOptionsSelectedProdUpSell="";
  $usedOptionsRemaining="";
  $usedOptionsRemainingProdUpSell="";
  $pathXFImagesD=$pathToShopimages.$fileUploadSetting["xf".$t["settings"]["selector_efg"]]["subfolders"]["normal"]["path"];
  $pathXFImagesP=$pathToShopimages.$fileUploadSetting["pxf".$t["settings"]["selector_efg"]]["subfolders"]["normal"]["path"];
  $xfFileSystem="pxf".$t["settings"]["selector_efg"];
  //printR($xfFileSystem);
  if($t["settings"]["imageResizeRatio"]!="SQUARE"){$imageResizeRatio="";}
  else{$imageResizeRatio=$t["settings"]["imageResizeRatio"];}	  
  $xfFieldUnUsedAr[$sort][$mXFGr]=[];
  $optListLeft="";
  $implodedArr="";  
  $statusUsed=false;
  
  foreach($t["options"] as $mPrId=> $tnuOpt)
  {
   //printR($mPrId);
   //printR($tnuOpt);
   $xfFieldUnUsedAr[$sort][$mXFGr][$mPrId]=[];
   foreach($tnuOpt as $mUn_Sel=>$tXfIDS)
   {
    //echo '$mXFGr:'.$mXFGr.' $mPrId:'.$mPrId.' $mUn_Sel:'.$mUn_Sel.' c:'.count($tXfIDS).'<br>';
    //echo '1635';
    ///printR($tXfIDS);
    //echo $mUn_Sel."<br>";
    $xfFieldUnUsedAr[$sort][$mXFGr][$mPrId][$mUn_Sel]=[];
    //printR($xfFieldUnUsedAr);
    $depSerialized="";
    if($mUn_Sel=="SELECTED"){$statusUsed="true";}else{$statusUsed="false";}
    //printR($tXfIDS);
    $xfFieldUnUsedAr[$sort][$mXFGr][$mPrId][$mUn_Sel]=createXFForm($tXfIDS,$pid,0,$standalone,$depSerialized,$statusUsed);
    //$xfFieldUnUsedAr[$sort][$mXFGr][$mPrId][$mUn_Sel]=$tXfIDS;
   }
   
  }
  $optionsWrapper="";
  $mmPrID=0;
  $idUpPrID="";
  //$upPName=getNameForUpsell($mmPrID);
  $upPName="";
  //if($mmPrID!=0){$idUpPrID=$mmPrID;$optionsWrapper.='<div class="upSellName" id="upSell_ssh'.$mmPrID.'">'.$upPName.'<div class="upsellArrowOff upsellArrowS cp" data-ssh="ssh'.$mXFGr.'_'.$mmPrID.'"></div></div>';}
  //else{$optionsWrapper.='<div class="upSellName" id="upSell_ssh'.$mmPrID.'">'.$upPName.'</div>';}   
  //$optionsWrapper.='<div class="upSellName" id="upSell_ssh'.$mmPrID.'">'.$upPName.'<div class="upsellArrowOff"></div></div>';
  $optionsWrapper.='<div class="optionsWrapper" id="ssh'.$mXFGr.'_'.$mmPrID.'" data-target="'.$mXFGr.'">';

  //usedOptionsRemaining
  $optionsWrapper.='<div id="useremainingselector'.$mXFGr.$mmPrID.'" class="font11 connectedXF'.$mXFGr.$mmPrID.'" data-target="'.$mXFGr.'">'.implode("",$xfFieldUnUsedAr[$sort][$mXFGr]["UNSELECTED"]).'</div>';
  //usedOptionsSelected
  $optionsWrapper.='<div id="userselector'.$mXFGr.$mmPrID.'" class="font11 connectedXF'.$mXFGr.$mmPrID.'" data-target="'.$mXFGr.'">'.implode("",$xfFieldUnUsedAr[$sort][$mXFGr]["SELECTED"]).'</div>';
  $optionsWrapper.='</div>';

  $usedXFGroups.='<div data-selector="'.$mXFGr.'" id="xfGroup'.$mXFGr.'" class="cg default'.$mXFGr.'">'
                . '<div class="headerxfGroup">'
                 . '<div class="headerxfGroupName">'.$mXFGr.'</div>'
                 . '<div id="linked'.$mXFGr.'" class="iclinked"></div>'
                . '</div>'
                . $optionsWrapper
               . '</div>';    
 }
 //printR($xfFieldUnUsedAr);
 return $usedXFGroups;
}
 
 */