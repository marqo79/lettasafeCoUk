<?php
$prefix="Product Highlight";
$fileSystem_ITEM="producthighlights";
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/abcview.php";
$sqlg="SELECT id_sec,selector_efg,imageMaxSize,imageResizeRatio FROM extrafield_groups where efield='N' and selector_efg='HIGHLIGHT' order by id_sec";
$allEFGroups=get1Record($sqlg);
$sql="SELECT id_item,name_ef,targetplace,hintimage,captiontxt FROM extrafields where targetplace='HIGHLIGHT' order by name_ef";
$allEFields=getAllRecords($sql);
?>
<div class="view_canvas">
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header">ABC <?=$prefix;?>s'</div><a class="bbtnTop" href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php"><div class="addtxt">New <?=$prefix;?></div></a></div>
	<div class="mainStructureView">
<?php if(count($allEFields)>0){ ?>
		<table class="w100pcent">
			<tr class="th_bckgcol">
				<th>Image</th>
				<th><?=$prefix;?> Name</th>
				<th><?=$prefix;?> Type</th>
				<th>Image Info</th>
				<th>Action</th>
			</tr>
			<?php
			foreach($allEFields as $m => $t)
			{
				$img=checkIfFileExists($pathToShopimages.$fileUploadSetting["xf".$t['targetplace']]["subfolders"]["normal"]["path"],$t["hintimage"],"placeholderwhite.jpg");
				if($t["hintimage"]==''){list($width, $height)=["",""];}else{list($width, $height) = getimagesize($img["fullPath"]);}				
				$sql4efprod="SELECT id_item FROM products_extrafields WHERE id_item = '".$t["id_item"]."'";
				$allEFieldsProd=getAllRecords($sql4efprod);
				$data_link = '';
				$actionMode = '';
				if (empty($_REQUEST['cmd2'])) {
					$data_link = 'data-link="' . $pathAdminSlash . $fileSystem_ITEM . '/editItem.php?id_item=' . $t['id_item'] . '"';
					$actionMode = "editItem";
				}						
			?>
			<tr class="cp rec" id="rec_<?=$t["id_item"];?>" <?=$data_link;?>" data-tooltipFlat="Click on record to Edit">
				<td class="p5px  <?=$actionMode;?>  posRel txA_c w60"><img class="img50" src="<?=$img["fullPath"];?>"></td>
				<td class="p5px  <?=$actionMode;?>  w400px font13"><?=$t["name_ef"];?></td>
				<td class="p5px  <?=$actionMode;?>  txA_c font11"><?=$t["targetplace"];?></td>
				<td class="p5px  <?=$actionMode;?>  txA_l font11"><?php if($width>0){echo $img["fName"].'<br>w:'.$width.' x h:'.$height.' px';};?></td>
				<td class="txA_c w74">
					<a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php?id_item=<?=$t["id_item"];?>" class="sbtn"><div class="edit" data-tooltiptop="Edit"></div></a>
					<?php if(count($allEFieldsProd)==0){ ?><div class="sbtn"><div id="deleteItem<?=$t["id_item"];?>" data-checksum="<?=encrypt_id(intval($t["id_item"]));?>" data-returnsid="0" class="delete" data-tooltiptop="Delete"></div></div><?php } ?>		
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
  <input name="fileUploadSettingId[img]" id="fileUploadSettingId_img" value="xfHIGHLIGHT" type="hidden">
  <input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
  <input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
  <input type="hidden" name="returnURL" value="<?=$returnURL;?>">
 </form> 
</div>


