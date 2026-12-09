<?php
$fileSystem_ITEM="extrafields";
$fileSystem_SECTION="extrafieldgroups";
$prefix="Extra Field";

///CHECKSUM copy to all
$requestList=["id_item"=>0,"sid"=>1];
foreach($requestList as $m => $t){$$m=$_REQUEST[$m] ?? $t;}

$start = random_int(1000000, 9999999); // Losowy punkt startowy ponad 1 milion
$randKey = random_int($start, $start + 1000); 
$checkSum = encrypt_id(!empty($id_item) ? (int)$id_item : (int)$randKey);
///END CHECKSUM

$id_item=intval($id_item);
$sid=intval($sid);

//$sqlg="SELECT id_sec,selector_efg,imageMaxSize,imageResizeRatio,standalone_efg,selectionmode_efg,name_efg,efield FROM extrafield_groups where efield='Y' order by id_sec";
$sqlg=$sqlQuery["extrafield_groups"]." where efield='Y' order by id_sec";

$allEFGroups=getAllRecwithIDasKey($sqlg,"selector_efg");
//printR($allEFGroups);
if(empty($id_item))
{
	$id_item=0;$cmdVar='insertItem';$headT="Insert";
	//$dataRes=["id_item"=>"","name_ef"=>"","codeSKU"=>"","retailNetPrice_ef"=>"","tradeNetPrice_ef"=>"","colour_code"=>"", "targetplace" => "", "hintimage"=>"", "user_entry" => "N","canbuy" => "Y", "captiontxt" => "","typeEntry"=>"","limitFromChar"=>"","limitToChar"=>"","validateNFrom"=>"","validateNTo"=>"","promptText"=>"","validationError"=>"","functionName"=>"","admin_note"=>""];
 $dataRes=$defaultSet["faq_sections"]; 
	$compareGroup=$sid;
 //$grName=$sid; 
}
else
{
	$cmdVar='saveItem';$headT="Edit";
//	$sql="SELECT id_item,name_ef,codeSKU,price_ef,retailNetPrice_ef,tradeNetPrice_ef,colour_code,targetplace,hintimage,user_entry,canbuy,captiontxt,functionName,typeEntry,limitFromChar,limitToChar,validateNFrom,validateNTo,promptText,validationError,admin_note FROM extrafields WHERE targetplace!='HIGHLIGHT' and id_item =".$id_item;
	$sql=$sqlQuery["extrafields"]." WHERE targetplace!='HIGHLIGHT' and id_item =".$id_item;
	$dataRes=get1Record($sql);
	$compareGroup=$dataRes['targetplace'];
 //$grName=$dataRes['targetplace']; 
}
$cmdVar="saveOrInsert";
//printR($dataRes);

if(!empty($sid)){$urlTail='?sid='.$sid;}
$returnURL=$pathAdminSlash.$fileSystem_SECTION.'/view.php'.$urlTail;
//$returnURL=$pathAdminSlash.$fileSystem_SECTION."/view.php";
?>

<div class="view_canvas">
<form id="mainForm"> 
 <div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?></div></div>
 <div class="notabsDataCanvas">
  <div class="itemBox flexbasis32proc">
   <div class="itemBoxHeadDiv"><?=$prefix;?> Basic Data</div>
   <div class="itemBoxInputDiv">
    <div class="formInputDiv flexbasis47proc">
     <label for="name_ef" class="label"><?=$prefix;?> Name:</label>
     <input name="name_ef" class="formInput font12" type="text" value="<?=$dataRes['name_ef'];?>">
    </div>
    <div class="formInputDiv flexbasis47proc">
     <label for="codeSKU" class="label"><?=$prefix;?> SKU:</label>
     <input name="codeSKU" class="formInput font12" type="text" value="<?=$dataRes['codeSKU'];?>">
    </div>    
    <div class="formInputDiv sepFormInput">
     <div for="name_ef" class="label"><?=$prefix;?> GROSS Price:</div>
     <div>
      <span class="descLabel">Retail: </span>
      <label for="price_ef"><strong><?=$currSymbol;?></strong></label>
      <input name="price_ef" class="formInput font15 w50" type="text" value="<?=formatPrice($dataRes["price_ef"],$xcRate);?>"> 
     </div>
    </div>
    <?php
    /*
    <div class="formInputDiv sepFormInput">
     <div for="name_ef" class="label"><?=$prefix;?> NET Prices:</div>
     <div>
      <span class="descLabel">Retail: </span>
      <label for="retailNetPrice_ef"><strong><?=$currSymbol;?></strong></label>
      <input name="retailNetPrice_ef" class="formInput font15 w50" type="text" value="<?=formatPrice($dataRes["retailNetPrice_ef"],$xcRate);?>"> 
      <span class="descLabel">Trade: </span>
      <label for="tradeNetPrice_ef"><strong><?=$currSymbol;?></strong></label>
      <input name="tradeNetPrice_ef" class="formInput font15 w50" type="text" value="<?=formatPrice($dataRes["tradeNetPrice_ef"],$xcRate);?>">
     </div>
    </div>    
    */
    ?>
    <div class="formInputDiv sepFormInput">
     <div for="name_ef" class="label">Colour Code:</div>
     <div>
      <label for="colour_code"><strong>#</strong></label>
      <input name="colour_code" class="formInput font12 w50" type="text" value="<?=$dataRes['colour_code'];?>">
      <div class="hinttip">Enter 6 characters e.g. <strong>3c0e0e</strong> if applicable or leave it blank.</div>
     </div>
    </div>
				<div class="formInputDiv sepFormInput flexbasis100proc txA_c dflex">
					<div class="label txA_r ac_c">Can BUY if selected:</div>
					<label><input class="chbradio" type="radio" name="canbuy" value="Y" data-set="<?=$dataRes['canbuy'];?>">YES</label>
					<label><input class="chbradio" type="radio" name="canbuy" value="N" data-set="<?=$dataRes['canbuy'];?>">NO</label>
					<div class="hinttip flexbasis100proc txA_l">If <strong>NO</strong> user will not see BUY button and order will require action.</div>
				</div>
				
				

    <div class="formInputDiv">
     <div for="admin_note" class="label">Admin Note:</div>
     <textarea name="admin_note" rows="5" class="wWFA"><?=$dataRes['admin_note'];?></textarea>
    </div>					
   </div>
  </div>
  <div class="itemBox flexbasis32proc">
   <div class="itemBoxHeadDiv"><?=$prefix;?> User Input Settings:</div>
   <div class="itemBoxInputDiv">
				<div class="formInputDiv sepFormInput flexbasis100proc txA_c dflex">
					<div class="label txA_r ac_c"><?=$prefix;?> User Input:</div>
					<label><input class="chbradio" type="radio" name="user_entry" value="Y" data-set="<?=$dataRes['user_entry'];?>">YES</label>
					<label><input class="chbradio" type="radio" name="user_entry" value="N" data-set="<?=$dataRes['user_entry'];?>">NO</label>
					<div class="hinttip flexbasis100proc txA_l">If <strong>YES</strong> user input will be expected e.g. size or house number.</div>
				</div>		
				
	
    <div id="restSettings">
					<div class="formInputDiv sepFormInput flexbasis100proc txA_c dflex">
						<div class="label txA_l ac_c flexbasis100proc"><?=$prefix;?> Entry Type:</div>
						<label class="descLabel"><input class="chbradio" type="radio" name="typeEntry" value="" data-set="<?=$dataRes['typeEntry'];?>">N/A</label>
						<label class="descLabel"><input class="chbradio" type="radio" name="typeEntry" value="N" data-set="<?=$dataRes['typeEntry'];?>">Numbers</label>
						<label class="descLabel"><input class="chbradio" type="radio" name="typeEntry" value="L" data-set="<?=$dataRes['typeEntry'];?>">Letters</label>
						<label class="descLabel"><input class="chbradio" type="radio" name="typeEntry" value="B" data-set="<?=$dataRes['typeEntry'];?>">Both</label>
						<div class="hinttip flexbasis100proc txA_l">What type of Entry user should make.</div>
					</div>							

     <div class="formInputDiv sepFormInput">
      <div class="label">Numeric Entry Range:</div>
      <div class="formInputDiv txA_l">
       <span class="descLabel">From: </span><input name="validateNFrom" class="formInput font12 w50" type="text" value="<?=$dataRes["validateNFrom"];?>"> 
       <span class="descLabel">To: </span><input name="validateNTo" class="formInput font12 w50" type="text" value="<?=$dataRes["validateNTo"];?>">
       <div class="hinttip">Only for numeric entries such as depth or size. Leave 0 if not applicable.</div>
      </div>	
     </div>
     <div class="formInputDiv sepFormInput">
      <div for="limitFromChar" class="label">Limit of Char:</div>
      <div class="formInputDiv">
       <span class="descLabel">Chars Min: </span><input name="limitFromChar" class="formInput font12 w50" type="text" value="<?=$dataRes["limitFromChar"];?>">
       <span class="descLabel">Max: </span><input name="limitToChar" class="formInput font12 w50" type="text" value="<?=$dataRes["limitToChar"];?>">
       <div class="hinttip">No of characters user can enter. Leave 0 if not applicable.</div>
      </div>
     </div>
     <div class="formInputDiv sepFormInput">
      <div for="promptText" class="label">Prompt entry Text:</div>
      <input name="promptText" class="formInput font12" type="text" value="<?=$dataRes['promptText'];?>" maxlength="20">
      <div class="hinttip">E.g. <strong>"Enter Size"</strong>. Limit 20 chars.</div>
     </div>
     <div class="formInputDiv">
      <div for="validationError" class="label">Validation Error Text:</div>
      <input name="validationError" class="formInput font12" type="text" value="<?=$dataRes['validationError'];?>" maxlength="50">
      <div class="hinttip">E.g. <strong>"Incorrect Case Size"</strong>. Limit 50 chars.<br>If left blank with USER INPUT='Y' - default message <strong>"Incorect entry"</strong> will be shown.</div>
     </div>		
   </div>
   </div>
  </div>					
   <div class="itemBox flexbasis24proc">
    <div class="itemBoxHeadDiv"><?=$prefix;?> Group</div>
    <div class="itemBoxInputDiv">
     <div class="selectedItemSectionList">
      <ul class="m_l5px targetplace">
      <?php
      foreach($allEFGroups as $m=>$t)
      {
      $checkedMode="";
      if($compareGroup==$t["id_sec"] || $compareGroup==$t["selector_efg"]){$checkedMode="checked";$grName=$t["selector_efg"];}
      else{if($m==array_key_first($allEFGroups)){$grName=$t["selector_efg"];}}
      ?>
      <li class="listnone"><label class="checkcontainer"><?=$t["selector_efg"];?><input data-returnURL="<?=$pathAdminSlash.$fileSystem_SECTION;?>/view.php?sid=<?=$t["id_sec"];?>" data-imagemax="<?=$t["imageMaxSize"];?>" data-imageratio="<?=$t["imageResizeRatio"];?>" type="radio" <?=$checkedMode;?> name="targetplace" value="<?=$t["selector_efg"];?>"><span class="checkmark"></span></label></li>
      <?php
      }
      ?>
      </ul>
     </div>
    </div>
   </div>
   <div class="itemBox flexbasis50proc">
    <div class="itemBoxHeadDiv"><?=$prefix;?> Display Settings</div>
    <div class="itemBoxInputDiv">
     <div class="formInputDiv">
      <div for="captiontxt" class="label">Default <?=$prefix;?> Text:</div>
      <textarea id="captiontxt" name="captiontxt"  rows="5" class="formInput font12" maxlength="250"><?=$dataRes['captiontxt'];?></textarea><div id="charNum"></div>
      <div class="hinttip">This text will appear on the front website as XtraField's description or explanation. Can be EMPTY if image provides sufficient info.</div>
     </div>
    </div>
   </div>	
   <div class="itemBox flexbasis24proc">
    <div class="itemBoxHeadDiv"><?=$prefix;?> Default Image</div>
    <div class="itemBoxInputDiv">
    <?php 
    
     $dataDXfImg[1][]=["id_item"=>$id_item,"image"=>$dataRes["hintimage"],"image_info"=>"","altImg"=>""];
    //printR("xf" . $grName);
    //printR($pathToShopimages . $fileUploadSetting["xf" . $grName]["subfolders"]["normal"]["path"]);
    //printR($dataDXfImg);
    /* */
    ?>
     <?=uploadImageForm($pathToShopimages.$fileUploadSetting["xf".$grName]["subfolders"]["normal"]["path"],$dataRes['hintimage'],true,"upload","dXF");?>
     <?php 
     //echo uploadImageForm($pathToShopimages.$fileUploadSetting["xf".$grName]["subfolders"]["normal"]["path"],$dataRes['hintimage'],true,"upload","img"); 
     //echo uploadMultiImageForm($pathToShopimages.$fileUploadSetting["xf".$grName]["subfolders"]["normal"]["path"],$dataRes["hintimage"],"upload","img");?>
     <?php
     //uploadMultiImageForm($pathToShopimages.$fileUploadSetting["xf".$grName]["subfolders"]["normal"]["path"],$dataDXfImg,"uploadonly","dXF");*/
     ?>
    </div>
   </div>

   <?php
   $usedXFGroups="";
   $prodExFieldsAllGroups=[];
   $sqloptions="SELECT p.code,p.name,x.id_item as xid_item,xp.position,xp.id_item as pid_item,xp.id_prod,x.name_ef,x.price_ef,x.retailNetPrice_ef,x.tradeNetPrice_ef,x.colour_code,x.targetplace,x.user_entry,x.canbuy,xp.xfselected,x.hintimage as defaultHintImage,xp.hintimage as prodHintImage,xp.hintimage_show,x.captiontxt as defaultCaptiontxt,xp.captiontxt as prodCaptiontxt,xp.captiontxt_show,x.admin_note from products as p,extrafields as x
left join products_extrafields as xp on xp.id_item=x.id_item 
where p.id_item=xp.id_prod and xp.id_item=".$id_item." order by p.code,xp.position ASC,x.name_ef;";
   //echo $sqloptions;
   $resultalloptions = mysqli_query($pDB,$sqloptions);
   if(mysqli_num_rows($resultalloptions)>0)
   {
    while($rowOptionsAll = mysqli_fetch_assoc($resultalloptions))
    {
     $prodExFieldsAllGroups[$rowOptionsAll["id_prod"]]=$rowOptionsAll;
    }
   }

   //printR($prodExFieldsAllGroups);
   if(count($prodExFieldsAllGroups)>0){
    foreach($prodExFieldsAllGroups as $m=>$t)
    {
     $depSerialized="";
     $prodInfo=$t["code"].' - '.$t["name"];
     $path_To_Default_XF_Images_Slash=$pathToShopimages.$fileUploadSetting["xf".$grName]["subfolders"]["normal"]["path"];
     $path_To_XF_Images_Slash=$pathToShopimages.$fileUploadSetting["pxf".$grName]["subfolders"]["normal"]["path"];
     $fileNamePrefix=$fileUploadSetting["pxf".$grName]["fileNamePrefix"];	
     $fileEXSystem="pxf".$grName;
     $usedOptionsSelected="";
     $usedOptionsRemaining="";
     $imageMaxSize=$allEFGroups[$grName]["imageMaxSize"];
     if($allEFGroups[$grName]["imageResizeRatio"]!="SQUARE"){$imageResizeRatio="";}
     else{$imageResizeRatio=$allEFGroups[$grName]["imageResizeRatio"];}	      
     $xfFieldUsedInProdAr[$grName][]=createXFForm($t,$t["id_prod"],0,"STANDALONE",$depSerialized,"true",$prodInfo);
//      /createXFForm($t["id_prod"],$t["xid_item"],$t["targetplace"], $depSerialized,$t["name_ef"],$t,$path_To_Default_XF_Images_Slash,$path_To_XF_Images_Slash,$fileEXSystem,$fileNamePrefix,$imageMaxSize,$imageResizeRatio,"true","true",$prodInfo);
    }
    $usedOptionsSelected.='<div id="userselector'.$grName.'" class="font11 connectedXF'.$grName.'" data-target="'.$grName.'">'.implode("",$xfFieldUsedInProdAr[$grName]).'</div>';
    $usedXFGroups.='<div data-selector="'.$grName.'" id="xfGroup'.$grName.'" class="cg default'.$grName.'"><div class="headerxfGroup"><div class="headerxfGroupName">'.$grName.'</div><div id="linked'.$grName.'" class="iclinked"></div>';
    $usedXFGroups.='</div><div class="optionsWrapperXFEdit">'.$usedOptionsSelected.'</div></div>';

   ?>

   <?php
   }
   else
   {
    $usedXFGroups="NOT USED IN ANY PRODUCTS";
   }
   ?>
   <div class="itemBox flexbasis100proc">
    <div class="itemBoxHeadDiv"><?=$prefix;?> Used in Products</div>
    <div class="xfVariants">   
     <div id="selectedXFGroups" class="connectedxfGroups"><?=$usedXFGroups;?></div>
    </div>
   </div>   
 </div>
</form> 
</div>

<div class="mainCanvasBottom">
<form id="actionForm" method="POST">
 <input type="hidden" name="randkey" value="<?=$randKey;?>">  
 <input type="hidden" name="checkSum" value="<?=$checkSum;?>">
	<input type="hidden" name="cmd" value="<?=$cmdVar;?>">
 <input name="fileUploadSettingId[dXF]" id="fileUploadSettingId_dXF" value="<?="xf".$grName;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="uniqueID" id="uniqueID" value="<?=(int)$id_item;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
	<input type="hidden" name="returnURL" id="returnURL" value="<?=$returnURL;?>">	
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>	
</div>

