<?php
$fileSystem_ITEM="gateways";
$prefix="Payment Option";
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/view.php";
$requestList=["id_item"];
foreach($requestList as $m => $t){$$t=@$_REQUEST[$t];}
$checkSum=decodeInt(intval(@$_REQUEST['id_item']));
$id_item=intval(@$_REQUEST['id_item']);
if($id_item==0){$cmdVar='insertItem';$headT="Insert";}
else{$cmdVar='saveItem';$headT="Edit";}
$sql="SELECT id_item,gateway_code,name,enabled,description_admin,description_cust,folder,position,defaultpay,gateway_fields from gateways where id_item = ".$id_item;
$result = mysqli_query($pDB,$sql);
if(mysqli_num_rows($result)>0)
{
		$row = mysqli_fetch_assoc($result);
		$dataRes = $row;
}
else
{
		$dataRes = array("id_item"=>"","gateway_code"=>"","name"=>"","enabled"=>"Y","description_admin"=>"","description_cust"=>"Y","folder"=>"","position"=>9999,"defaultpay"=>"N","gateway_fields"=>"");
}

?>
<div class="view_canvas">
<form id="mainForm">   
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?></div></div>
	<div class="notabsDataCanvas">
		<div class="itemBox flexbasis50proc">
			<div class="itemBoxHeadDiv">Customer <?=$prefix;?> Details</div>
			<div class="itemBoxInputDiv">
				<div class="formInputDiv">
					<label for="name" class="label txA_l">Name:</label>
					<input id="name" name="name" class="formInput font12" type="text" value="<?=$dataRes['name'];?>">
				</div>
				<div class="formInputDiv">
					<label for="description_cust" class="label txA_l">Info Snippet:</label>
     <textarea name="description_cust" rows="5" class="wWFA"><?=$dataRes['description_cust'];?></textarea>
     <div class="hinttip">Enter additional info for payment e.g. <strong>All Cards Accepted</strong> if applicable or leave it blank.</div>
				</div>
			</div>
		</div>
							
		<div class="itemBox flexbasis50proc">
			<div class="itemBoxHeadDiv">Admin <?=$prefix;?> Details</div>
			<div class="itemBoxInputDiv">
				<div class="formInputDiv flexbasis100proc txA_c diflex">
					<div class="label txA_r ac_c w250">Active:</div>
					<label><input class="chbradio" type="radio" name="enabled" value="Y" data-set="<?=$dataRes['enabled'];?>">YES</label>
					<label><input class="chbradio" type="radio" name="enabled" value="N" data-set="<?=$dataRes['enabled'];?>">NO</label>
				</div>		

				<div class="formInputDiv flexbasis100proc txA_c diflex">
					<div class="label txA_r ac_c w250">Default:</div>
					<label><input class="chbradio" type="radio" name="defaultpay" value="Y" data-set="<?=$dataRes['defaultpay'];?>">YES</label>
					<label><input class="chbradio" type="radio" name="defaultpay" value="N" data-set="<?=$dataRes['defaultpay'];?>">NO</label>
				</div>	
				<div class="hinttip"><strong>Only one</strong> Payment Option cab be set to default.<br>If set to <strong>YES</strong> this will <strong>preselect</strong> this Payment Option for Customers.</div>
    <div class="formInputDiv">
     <label for="description_admin" class="label txA_l">Admin Info:</label>
     <textarea name="description_admin" rows="5" class="wWFA"><?=$dataRes['description_admin'];?></textarea>
     <div class="hinttip">Type e.g. <strong>Handepay - All cards payment</strong> to recognise gateways if applicable or leave it blank.</div>
    </div>   
   </div>
  </div>
	</div>
</form>
</div>
<div class="mainCanvasBottom">
<form id="actionForm">  
	<input type="hidden" name="checkSum" value="<?=$checkSum;?>">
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

