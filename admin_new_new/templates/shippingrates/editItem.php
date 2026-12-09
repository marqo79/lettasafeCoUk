<?php
$prefix="Shipping Rates";
$fileSystem_ITEM="shippingrates";
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/editItem.php";
$cmdVar='saveItem';
$headT="Edit";
$allData=generateShippingZonesRates();
$existingRates=getAllRatesWithZones();
?>

<div class="view_canvas">
<form id="mainForm"> 
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?></div></div>
	<div class="notabsDataCanvas">
		<?php
  if(count($allData)>0)
  {
   foreach($allData as $m=>$t)
   {
   ?>
   <div class="itemBox flexbasis100proc">
    <div class="itemBoxHeadDiv"><?=$t["zone_name"];?></div>
    <div class="dflex">
    <?php
    foreach($t["rates"] as $m2=>$t2)
    {
    ?>
    <div class="itemBoxinBox">
     <div class="itemBoxHeadDiv"><?=$t2['parcelType'];?></div>
     <div class="itemBoxInputDiv">
      <div class="formInputDiv">
       <div class="label dflex"><div class="w50">&nbsp;</div><div class="w74">First</div><div class="w50">Additional</div></div>
       <div class="label">Retail: <strong><?=$currSymbol;?></strong>
        <input name="price[<?=$t["id_item"];?>][<?=$t2['id_item'];?>][retailNetPrice]" class="formInput font15 w60" type="text" value="<?=@$existingRates[$t["id_item"]][$t2['id_item']]["retailNetPrice"];?>">
        <input name="price[<?=$t["id_item"];?>][<?=$t2['id_item'];?>][retailAdditional]" class="formInput font15 w60" type="text" value="<?=@$existingRates[$t["id_item"]][$t2['id_item']]["retailAdditional"];?>"></div>
       <div class="label">Trade: <strong><?=$currSymbol;?></strong>
        <input name="price[<?=$t["id_item"];?>][<?=$t2['id_item'];?>][tradeNetPrice]" class="formInput font15 w60" type="text" value="<?=@$existingRates[$t["id_item"]][$t2['id_item']]["tradeNetPrice"];?>">
        <input name="price[<?=$t["id_item"];?>][<?=$t2['id_item'];?>][tradeAdditional]" class="formInput font15 w60" type="text" value="<?=@$existingRates[$t["id_item"]][$t2['id_item']]["tradeAdditional"];?>"></div>
      </div>
     </div>
    </div>
    <?php
    }
    ?>
    </div>
   </div>
   <?php
   }
  }
  else
  {
   ?>
   <div class="norec">No records to display</div>
   <?php
  }
		?>
	</div>
</form>
</div>
<div class="mainCanvasBottom">
<form id="actionForm">
	<input type="hidden" name="cmd" value="<?=$cmdVar;?>">
	<input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>
</div>


