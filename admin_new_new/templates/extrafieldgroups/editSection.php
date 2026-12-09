<?php
///UPLOAD FORM
$uploadForm=false;
$uploadForm = $uploadFormOverride ? true : $uploadForm;
///END UPLOAD

$fileSystem_SECTION="extrafieldgroups";
$prefix="Extra Field Group";

///CHECKSUM copy to all
$requestList=["sid"=>0];
foreach($requestList as $m => $t){$$m=$_REQUEST[$m] ?? $t;}

$start = random_int(1000000, 9999999); // Losowy punkt startowy ponad 1 milion
$randKey = random_int($start, $start + 1000); 
$checkSum = encrypt_id(!empty($sid) ? (int)$sid : (int)$randKey);
///END CHECKSUM

$sid=intval($sid);

$returnURL=$pathAdminSlash.$fileSystem_SECTION."/view.php";
if($sid==0)
{
 $headT="Insert";$readonly="";
	$dataRes=["id_sec"=>"","selector_efg"=>"","standalone_efg"=>"Y","addNoneOption"=>"","selectionmode_efg"=>"RADIO","selecetxt_efg" => "", "name_efg" => "","imageMaxSize"=>"300","imageResizeRatio"=>"KEEP"];
}
else
{
 $headT="Edit";
	$sql="SELECT id_sec,selector_efg,standalone_efg,addNoneOption,selectionmode_efg,selecetxt_efg,name_efg,imageMaxSize,imageResizeRatio FROM extrafield_groups where efield='Y' and id_sec=".$sid;
	$dataRes=get1Record($sql);
	$sql4group="SELECT id_item,name_ef,retailNetPrice_ef,tradeNetPrice_ef,colour_code,targetplace,hintimage,user_entry,canbuy,captiontxt FROM extrafields WHERE targetplace = '".$dataRes["selector_efg"]."' order by name_ef";
	$allEFields=getAllRecords($sql4group);
	$readonly="";
	if(count($allEFields)>0){$readonly="readonly";}
}
$cmdVar='saveOrInsertItemSection';
?>

<div class="view_canvas">
<form id="mainForm">
 <div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?>'s Details</div></div>
 <div class="notabsDataCanvas">
  <div class="itemBox flexbasis50proc">
   <div class="itemBoxHeadDiv">Selector</div>
   <div class="itemBoxInputDiv">
    <div class="formInputDiv">
     <input name="selector_efg" class="formInput font12" type="text" value="<?=$dataRes['selector_efg'];?>" <?=$readonly;?>>
     <div class="hinttip">Must be one word in capitals (no spaces) e.g. DELIVERY.<br>Cannot be edited whilst in use.</div>
    </div>
   </div>	
  </div>
  <div class="itemBox flexbasis50proc">
   <div class="itemBoxHeadDiv">Web Front Selection Phrase</div>
   <div class="itemBoxInputDiv">
    <div class="formInputDiv flexbasis100proc">
     <div class="hinttip">Phrase appears as combination of these 2 fields.</div>
    </div>
    <div class="formInputDiv flexbasis47proc">
     <input name="selecetxt_efg" class="formInput font12" type="text" value="<?=$dataRes['selecetxt_efg'];?>">
    </div>
    <div class="formInputDiv flexbasis47proc">
     <input name="name_efg" class="formInput font12" type="text" value="<?=strtoupper($dataRes['name_efg']);?>">
    </div>
    <div class="formInputDiv flexbasis100proc">
     <div class="hinttip">E.g. <strong>'Select your' (first box)</strong> and <strong>'DELIVERY' (second box)</strong>.</div>
    </div>					
   </div>	
  </div>				
  <div class="itemBox flexbasis50proc dnn">
   <div class="itemBoxHeadDiv">Group Type</div>
   <div class="itemBoxInputDiv">
				<div class="formInputDiv txA_c dflex">
					<label><input class="chbradio" type="radio" name="standalone_efg" value="Y" data-set="<?=$dataRes['standalone_efg'];?>">STANDALONE</label>
					<label><input class="chbradio" type="radio" name="standalone_efg" value="N" data-set="<?=$dataRes['standalone_efg'];?>">DEPENDENT</label>
					<div class="hinttip flexbasis100proc txA_l">Select DEPENDENT only if this group will have optional values when another are selected.<br>Dependencies will be specified whilst creating product template.</div>
				</div>				
   </div>
  </div>
  <div class="itemBox flexbasis50proc">
   <div class="itemBoxHeadDiv">Selection Mode</div>
   <div class="itemBoxInputDiv">
				<div class="formInputDiv txA_c dflex">
					<label><input class="chbradio" type="radio" name="selectionmode_efg" value="RADIO" data-set="<?=$dataRes['selectionmode_efg'];?>">RADIO</label>
					<label><input class="chbradio" type="radio" name="selectionmode_efg" value="CHECKBOX" data-set="<?=$dataRes['selectionmode_efg'];?>">CHECKBOX</label>
					<div class="hinttip flexbasis100proc txA_l">Select DEPENDENT only if this group will have optional values when another are selected.<br>Dependencies will be specified whilst creating product template.</div>
				</div>					
   </div>
   
  </div>
  <?php
		/*
		<div class="itemBox flexbasis24proc">
   <div class="itemBoxHeadDiv">Add 'NONE' Option</div>
   <div class="itemBoxInputDiv">
				<div class="formInputDiv txA_c dflex">
					<label><input class="chbradio" type="radio" name="addNoneOption" value="Y" data-set="<?=$dataRes['addNoneOption'];?>">YES</label>
					<label><input class="chbradio" type="radio" name="addNoneOption" value="N" data-set="<?=$dataRes['addNoneOption'];?>">NO</label>
					<div class="hinttip flexbasis100proc txA_l">This will add 'NONE' option to unselect others.</div>
				</div>						
    <div class="formInputDiv">
     <?php
     $Wnvis1='checked';$Wnvis2='';
     if($dataRes['addNoneOption']=='N'){$Wnvis1='';$Wnvis2='checked';}
     ?>
     <input class="chbradio" type="radio" id="contactChoice7" name="addNoneOption" value="Y" <?=$Wnvis1;?>><div class="dib p20px_r">YES</div>
     <input class="chbradio" type="radio" id="contactChoice8" name="addNoneOption" value="N" <?=$Wnvis2;?>><div class="dib p20px_r">NO</div>
     <div class="hinttip">This will add 'NONE' option to unselect others</div>
    </div>				
   </div>
   
  </div> 
		*/
		?>
  <div class="itemBox flexbasis50proc">
   <div class="itemBoxHeadDiv">Image Settings</div>
   <div class="itemBoxInputDiv">
    <div class="formInputDiv">
     <label for="imageMaxSize" class="label txA_r">Max image size (px)</label>
     <input name="imageMaxSize" class="formInput font15 w350" type="text" value="<?=$dataRes['imageMaxSize'];?>">
    </div>
				<div class="itemBoxInputDiv">
					<div class="formInputDiv txA_c dflex">
						<label><input class="chbradio" type="radio" name="imageResizeRatio" value="KEEP" data-set="<?=$dataRes['imageResizeRatio'];?>">KEEP EXISTING</label>
						<label><input class="chbradio" type="radio" name="imageResizeRatio" value="SQUARE" data-set="<?=$dataRes['imageResizeRatio'];?>">SQUARE</label>
						<div class="hinttip flexbasis100proc txA_l">SQUARE - image will be resized and cropped to equal width and height,<br>KEEP EXISTING - will only resize to max dimension keeping ratio.</div>
					</div>					
				</div>				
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
	<input name="fileUploadSettingId[img]" id="fileUploadSettingId_img" value="<?=$fileSystem_SECTION;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_SECTION;?>" type="hidden">
	<input name="uniqueID" id="uniqueID" value="<?=(int)$sid;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>			
</div>

