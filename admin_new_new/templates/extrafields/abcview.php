<?php
$fileSystem_ITEM="extrafields";
$fileSystem_SECTION="extrafieldgroups";

if(empty($_REQUEST['selectoption'])){$_REQUEST['selectoption']='ALL';}
$req_uri=strtok($_SERVER["REQUEST_URI"], '?');

$prefix="Extra Field";

$returnURL=$pathAdminSlash.$fileSystem_ITEM."/abcview.php";
$breadCrumb=[];
$sid=0;
$allEFields=[];
$sql="SELECT id_item,codeSKU,name_ef,retailNetPrice_ef,tradeNetPrice_ef,concat('#',colour_code) as colour_code,targetplace,hintimage,user_entry,canbuy,captiontxt,functionName,admin_note FROM extrafields where targetplace!='HIGHLIGHT' order by name_ef";
$allEFields=getAllRecords($sql);
$sqlg="SELECT id_sec,selector_efg,imageMaxSize,imageResizeRatio,null as selected FROM extrafield_groups where efield='Y' order by id_sec";
$allEFGroups=getAllRecords($sqlg);
if($_REQUEST['selectoption']!="ALL"){
	$key = array_search($_REQUEST['selectoption'], array_column($allEFGroups, 'selector_efg'));
	$allEFGroups[$key]["selected"]="selected";
}
?>
<div class="view_canvas">
	<div class="viev_canvasTopDiv">
		<div class="viev_canvas_Header">ABC <?=$prefix;?>s'</div>
  <?php 
  if(count($allEFGroups)>0)
  {
  ?>  
		<select class="selectTop" id="filterView" name="<?=$_REQUEST['selectoption'];?>">
			<option name="filter" class="listItem" value="ALL">ALL</option>
			<?php 
			foreach($allEFGroups as $mefg => $texg)
			{
			?>
			<option name="filter" class="listItem" value="<?=$texg['selector_efg'];?>" <?=$texg['selected'];?>><?=$texg['selector_efg'];?></option>
			<?php
			}
			?>
		</select>
  <?php
  }
  ?>
		<a class="bbtnTop" href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php"><div class="addtxt">New <?=$prefix;?></div></a>
	</div>
	<div class="mainStructureView">
 <?php 
 if(count($allEFields)>0)
 {
 ?>
		<table class="w100pcent">
			<tr class="th_bckgcol">
				<th>ID</th>
				<th><?=$prefix;?> Name</th>
				<th>Net Price</th>
				<th><?=$prefix;?> Type</th>
				<th>User Entry</th>
				<th>Can BUY if selected</th>
				<th>Image Info</th>
				<th>Default Image</th>
				<th>Default Caption</th>
				<th>Used in</th>
				<th>Action</th>
			</tr>
			<?php

			foreach($allEFields as $m => $t)
			{
				$allEFieldsProd=[];
				$usedin=[];		
				$usedintxt="";
    $codeSKU="";
    if($t["codeSKU"]!=""){$codeSKU='<br><strong>SKU: '.$t["codeSKU"].'</strong>';}   
				$imgXF=checkIfFileExists($pathToShopimages.$fileUploadSetting["xf".$t['targetplace']]["subfolders"]["normal"]["path"],$t["hintimage"],"placeholderwhite.jpg");
    //printR($imgXF);
				if($t["hintimage"]=='')
				{
					list($width, $height)=["",""];
				}
				else
				{
					if(!empty($imgXF["rootPath"]))
					{
						list($width, $height) = getimagesize($imgXF["rootPath"]);
					}
					
				}

				
				$sql4efprod="SELECT id_prod FROM products_extrafields WHERE id_item = '".$t["id_item"]."'";
				$result = mysqli_query($pDB,$sql4efprod);
				if(mysqli_num_rows($result)>0){
					while ($row = mysqli_fetch_array($result))
					{
						$allEFieldsProd[] = $row[0];
					}
				}				
				if(!empty($allEFieldsProd))
				{
					$usedSql="select code from products where id_item in(".implode(",",$allEFieldsProd).");";
					$result = mysqli_query($pDB,$usedSql);
					if(mysqli_num_rows($result)>0){
						while ($row = mysqli_fetch_array($result))
						{
							$usedin[] = $row[0];
						}
					}						
					$usedintxt=implode(", ",$usedin);
				}
				$data_link = '';
				$actionMode = '';
				if (empty($_REQUEST['cmd2'])) {
					$data_link = 'data-link="' . $pathAdminSlash . $fileSystem_ITEM . '/editItem.php?id_item=' . $t['id_item'] . '"';
					$actionMode = "editItem";
				}							
			?>
			<tr class="cp rec filters <?=$t["targetplace"];?>" id="rec_<?=$t["id_item"];?>" <?=$data_link;?>" data-tooltipFlat="Click on record to Edit">
				<td class="p5px  <?=$actionMode;?>  txA_r font11"><?=$t["id_item"];?></td>	
				<td class="p5px  <?=$actionMode;?>  w250 font13"><?=$t["name_ef"].$codeSKU;?><br><i class="adminnote"><?=$t["admin_note"];?></i></td>
				<td class="txA_c  <?=$actionMode;?>  w120 font11">Retail: <strong><?=$currSymbol.formatPrice($t["retailNetPrice_ef"],$xcRate);?></strong><br>Trade: <strong><?=$currSymbol.formatPrice($t["tradeNetPrice_ef"],$xcRate);?></strong></td>
				<td class="p5px  <?=$actionMode;?>  txA_c font11"><?=$t["targetplace"];?></td>
				<td class="p5px  <?=$actionMode;?>  w60 txA_c font11"><?=$t["user_entry"];?></td>
				<td class="p5px  <?=$actionMode;?>  w60 txA_c font11"><?=$t["canbuy"];?></td>
				<td class="p5px  <?=$actionMode;?>  txA_l font11"><?php if($width>0){echo $imgXF["fName"].'<br>w:'.$width.' x h:'.$height.' px';};?></td>
				<td class="p5px  <?=$actionMode;?>  posRel w120"><img class="img300" src="<?=$imgXF["fullPath"];?>"><div class="showImg" data-offtop=""><img src="<?=$imgXF["fullPath"];?>"></div></td>
				<td class="p5px  <?=$actionMode;?>  txA_l font11"><?=$t["captiontxt"];?></td>
				<td class="p5px  <?=$actionMode;?>  txA_l font11"><?=$usedintxt;?></td>
				<td class="txA_c w74">
					<a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php?id_item=<?=$t["id_item"];?>" class="sbtn"><div class="edit" data-tooltiptop="Edit"></div></a>
     <div id="action_<?=$t["id_item"];?>" class="stogglearrowProdOn arrowListS">
      <div class="actionbox txA_l">
       <div class="aBtWrapp cp" id="deleteItem<?=$t["id_item"];?>" data-checksum="<?=encrypt_id(intval($t["id_item"]));?>" data-returnsid="0">
        <div class="acbtn"><div class="delete"></div></div><div class="acbtHead">Delete</div>
       </div>
      </div>
     </div>     
				</td>
			</tr>
			<?php
			}
			?>				
		</table>
		<?php
		}
  else
  {
   ?>
   <div class="norec">No records to display</div>
   <?php
  }
		?>								
	</div>						
</div>
<div class="mainCanvasBottom">
<form id="actionForm" method="POST">
	<input name="fileUploadSettingId[img]" id="fileUploadSettingId" value="<?="xf".$grName;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>	
</div>


