<?php
$prefix="Shipping Zone";
$fileSystem_ITEM="shippingzones/";
$returnURL=$pathAdminSlash.$fileSystem_ITEM."view.php";
$dataRes=[];
$sql="SELECT id_item,cname,selected,pos,sticky FROM country order by id_item";
$allCountries=getAllRecords($sql);
$requestList=["id_item"];
foreach($requestList as $m => $t){$$t=@$_REQUEST[$t];}
$checkSum=decodeInt(intval(@$_REQUEST['id_item']));
$id_item=intval(@$_REQUEST['id_item']);
if($id_item==0)
{
 $cmdVar='insertItem';$headT="Insert";
	$dataRes=["id_item"=>"","zone_name"=>"","countryIDs"=>"","countries_List"=>"", "countyList" => "", "visible" => "Y", "freeAboveTotalOrder" => 0, "highestShippingCap" => 0];
}
else
{
	$cmdVar='saveItem';$headT="Edit";
	$sql="SELECT id_item,zone_name,countryIDs,countries_List,countyList,visible,freeAboveTotalOrder,highestShippingCap FROM shipping_zones where id_item=".$id_item;
	$dataRes=get1Record($sql);
}
$selectedCntry=explode(";",$dataRes['countryIDs']);
?>
<div class="view_canvas">
<form id="mainForm">  
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?> Details</div></div>
	<div><span class="inputLabel txA_r">Zone Name: </span><input name="zone_name" class="formInput font15 w350" type="text" value="<?=$dataRes['zone_name'];?>"></div>
	<div class="notabsDataCanvas">
		<div class="itemBox flexbasis50proc">
			<div class="itemBoxHeadDiv"><?=$prefix;?> Details</div>
			<div class="itemBoxInputDiv">
				<div class="formInputDiv flexbasis50proc">
					<label for="freeAboveTotalOrder" class="label dib txA_l">Free Shipping above Total Order</label>
					<div class="w100">
						<strong><?=$currSymbol;?></strong>
						<input name="freeAboveTotalOrder" class="formInput font15 w60" type="text" value="<?=$dataRes['freeAboveTotalOrder'];?>">
						
					</div>
					<div class="hinttip">Set Total Order Price for free shipping. Set 0 if not applicable.</div>
				</div>
				<div class="formInputDiv flexbasis50proc">
					<label for="highestShippingCap" class="label dib txA_l">Highest Shipping cumulative Cost</label>
					<div class="w100">
						<strong><?=$currSymbol;?></strong>
						<input name="highestShippingCap" class="formInput font15 w60" type="text" value="<?=$dataRes['highestShippingCap'];?>">
						
					</div>
					<div class="hinttip">Set Max Shipping price after cumulation. Set 0 if not applicable.</div>
				</div>
			</div>
		</div>
		<div class="itemBox flexbasis50proc">
			<div class="itemBoxHeadDiv"><?=$prefix;?> County Prefix List</div>
			<div class="formInputDiv"><textarea class="wWFA" name="countyList" rows="5"><?=$dataRes['countyList'];?></textarea></div>	
		</div>
		<div class="itemBox flexbasis50proc itemBoxH66proc minH440px">
			<div class="itemBoxHeadDiv">Full List of Countries</div>
			<div class="itemBoxInputDiv">
				<div class="cListZone listAllItems flexbasis100proc">
					<input id="filtrctr" type="text" value="" name="filtrctr" class="itext3">
					<select multiple id="sAllCountries" class="selectCZone">
					<?php
					$selectedCountries=[];
					$stickyCountries=[];
					foreach($allCountries as $m => $t)
					{
							$clVis="";
							if (in_array($t['id_item'], $selectedCntry))
							{
									$selectedCountries[]=["id_item"=>$t['id_item'],"cname"=>$t['cname']];
									$clVis=" dn";
							}
							else
							{
							?>
							<option class="listItem<?=$clVis;?>" value="<?=$t['id_item'];?>"><?=$t['cname'];?></option>
							<?php
							}
					}
					$selectedCountriesIDs=implode(';', array_map(function ($entry) {return $entry['id_item'];}, $selectedCountries));	
					$stickyItemsIDS=implode(';', array_map(function ($entry) {return $entry['id_item'];}, $stickyCountries));
					?>
					</select>
				</div>
			</div>
		</div>
		<div class="itemBox flexbasis50proc itemBoxH66proc minH440px">
			<div class="itemBoxHeadDiv">Selected Countries</div>
			<div class="itemBoxInputDiv">
				<div class="cListZone listAllItems flexbasis100proc">
					<select multiple id="sSelectedCountries" class="selectC2Zone">
					<?php
					foreach($selectedCountries as $m2 => $t2)
					{
					?>
							<option class="listItem" value="<?=$t2['id_item'];?>"><?=$t2['cname'];?></option>
					<?php
					}
					?>
					</select>
					<div class="iconWrap"><div class="cntryBt"><div class="makeRemove"></div></div></div>
				</div>						
				<input name="selectedItems" id="selectedItems" type="hidden" value="<?=$dataRes['countryIDs'];?>">
			</div>
		</div>								
	</div>
</form> 
</div>
<div class="mainCanvasBottom">
<form id="actionForm"> 
	<input type="hidden" name="uniqueID" value="<?=$id_item;?>">
	<input type="hidden" name="cmd" value="<?=$cmdVar;?>">
	<input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">	
</form> 
</div>


