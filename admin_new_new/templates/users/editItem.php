<?php
$prefix="Admin User";
$fileSystem_ITEM="users";
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/abcview.php";

///CHECKSUM copy to all
$requestList=["id_item"=>0];
foreach($requestList as $m => $t){$$m=$_REQUEST[$m] ?? $t;}

$start = random_int(1000000, 9999999); // Losowy punkt startowy ponad 1 milion
$randKey = random_int($start, $start + 1000); 
$checkSum = encrypt_id(!empty($id_item) ? (int)$id_item : (int)$randKey);
///END CHECKSUM

$id_item=intval($id_item);

if($id_item==0){$cmdVar='insertItem';$headT="Insert";}
else{$cmdVar='saveItem';$headT="Edit";}
$cmdVar="saveOrInsert";
if($id_item!=$_SESSION['adminuser']['userID'] && $_SESSION['adminuser']['userType']=='s'){$id_item=$_SESSION['adminuser']['userID'];}
$sql="SELECT id_item,ulogin,name,pass,typeRole,active FROM user where id_item = ".$id_item;
$result = mysqli_query($pDB,$sql);
if(mysqli_num_rows($result)>0)
{
		$row = mysqli_fetch_assoc($result);
		$dataItem = $row;
}
else
{
		$dataItem = array("id_item"=>"","ulogin"=>"","name"=>"","pass"=>"","typeRole"=>"s","active"=>"Y");
}
$dataRes['id_item']=$dataItem["id_item"];
$dataRes['ulogin']=$dataItem["ulogin"];
$dataRes['name']=$dataItem["name"];
$dataRes['pass']="";
$dataRes['pass2']="";
$dataRes['typeRole']=$dataItem["typeRole"];
$dataRes['active']=$dataItem["active"];
?>
<div class="view_canvas">
<form id="mainForm">   
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?></div></div>
	<div class="notabsDataCanvas">
		<div class="itemBox flexbasis50proc">
			<div class="itemBoxHeadDiv">Basic <?=$prefix;?> Data</div>
			<div class="itemBoxInputDiv">
				<div class="formInputDiv">
					<label for="ulogin" class="label txA_l">Login:</label>
					<input name="ulogin" class="formInput font12" type="text" value="<?=$dataRes['ulogin'];?>">
				</div>
				<div class="formInputDiv">
					<label for="name" class="label txA_l">Name:</label>
					<input name="name" class="formInput font12" type="text" value="<?=$dataRes['name'];?>">
				</div>
			</div>
		</div>
		<div class="itemBox flexbasis50proc">
			<div class="itemBoxHeadDiv">Password <?=$prefix;?></div>
			<div class="itemBoxInputDiv">
				<div class="formInputDiv">
					<label for="pass" class="label txA_l">Password:</label>
					<input name="pass" class="formInput font12" type="password" value="<?=$dataRes['pass'];?>">
				</div>
				<div class="formInputDiv">
					<label for="pass2" class="label txA_l">Repeat Password:</label>
					<input name="pass2" class="formInput font12" type="password" value="<?=$dataRes['pass2'];?>">
				</div>
			</div>
		</div>								
		<div class="itemBox flexbasis50proc">
			<div class="itemBoxHeadDiv"><?=$prefix;?> Status</div>
			<div class="itemBoxInputDiv">
				<div class="formInputDiv flexbasis100proc txA_c diflex pc_c">
					<div class="label txA_r ac_c"><?=$prefix;?> Active:</div>
					<label><input class="chbradio" type="radio" name="active" value="Y" data-set="<?=$dataRes['active'];?>">YES</label>
					<label><input class="chbradio" type="radio" name="active" value="N" data-set="<?=$dataRes['active'];?>">NO</label>
				</div>				
			</div>
		</div>
		<div class="itemBox flexbasis50proc">
			<div class="itemBoxHeadDiv"><?=$prefix;?> Role</div>
			<div class="itemBoxInputDiv">

				<div class="formInputDiv flexbasis100proc txA_c diflex pc_c">
					<label><input class="chbradio" type="radio" name="typeRole" value="s" data-set="<?=$dataRes['typeRole'];?>">USER</label>
					<label><input class="chbradio" type="radio" name="typeRole" value="a" data-set="<?=$dataRes['typeRole'];?>">ADMIN</label>
					<label><input disabled class="chbradio" type="radio" name="typeRole" value="sa" data-set="<?=$dataRes['typeRole'];?>">SADMIN</label>
				</div>								

			</div>					
		</div>
	</div>
</form>
</div>
<div class="mainCanvasBottom">
<form id="actionForm">  
 <input type="hidden" name="randkey" value="<?=$randKey;?>">  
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

