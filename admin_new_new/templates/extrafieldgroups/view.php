<?php
$fileSystem_ITEM="extrafields";
$fileSystem_SECTION="extrafieldgroups";
$sid=0;
if(!empty($_REQUEST['sid'])){$sid=$_REQUEST['sid'];}

$prefix="Extra Field";

$returnURL=$pathAdminSlash.$fileSystem_SECTION."/view.php";
$breadCrumb=[];
$allEFields=[];
$req_uri=strtok($_SERVER["REQUEST_URI"], '?');
if(isset($_REQUEST['sid']) && ($_REQUEST['sid']>0))
{
	$sid=$_REQUEST['sid'];
	$sql="SELECT id_sec,selector_efg,standalone_efg,selectionmode_efg,addNoneOption,selecetxt_efg,name_efg,imageMaxSize,imageResizeRatio FROM extrafield_groups where efield='Y' and id_sec=$sid";
	$allEFGroups=get1Record($sql);
	$breadCrumb=['<a href="'.$path.$req_uri.'">Main</a>','<a href="'.$path.$req_uri.'?sid='.$allEFGroups["id_sec"].'">'.$allEFGroups["selector_efg"].'</a>'];
}
else
{
	$sql="SELECT id_sec,selector_efg,standalone_efg,selectionmode_efg,addNoneOption,selecetxt_efg,name_efg,imageMaxSize,imageResizeRatio FROM extrafield_groups where efield='Y' order by id_sec";
	$allEFGroups=getAllRecords($sql);
	$breadCrumb=['<a href="'.$path.$req_uri.'">Main</a>'];
}
$breadCrumbTxt=	implode("",	$breadCrumb);
?>
<div class="view_canvas">
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$prefix;?>s' Structure</div></div>
	<div class="breadcrumb"><?=$breadCrumbTxt;?></div>
	<div class="mainStructureView">
		<a class="bbtn fl_r" href="<?=$pathAdminSlash.$fileSystem_SECTION;?>/editSection.php"><div class="addtxt">New Group</div></a>
  <?php if(count($allEFGroups)>0)
  {
  ?>  
		<table class="w100pcent cb mainStructureTb">
			<?php 
			if($sid>0)
			{
				$data_link = '';
				$actionMode = '';
				if (empty($_REQUEST['cmd2'])) {
					$data_link = 'data-link="' . $pathAdminSlash . $fileSystem_SECTION . '/editSection.php?sid=' . $allEFGroups["id_sec"] . '"';
					$actionMode = "editSection";
				}
			?>
			<tr class="th_bckgcol">
				<th>Selector</th>
				<th>Group Type</th>
				<th>Mode</th>
				<th>Selection Text</th>
				<th>Image Settings</th>
				<th>Action</th>
			</tr>
			<tr class="cp srec" id="srec_<?=$allEFGroups['id_sec'];?>" <?=$data_link;?> data-tooltipFlat="Click on record to Edit">
				<td class="p5px w250px font14"><div class="fl_l "><?=$allEFGroups["selector_efg"];?></div></td>
				<?php 
				$sql4group="SELECT id_item,codeSKU,name_ef,retailNetPrice_ef,tradeNetPrice_ef,concat('#',colour_code) as colour_code,targetplace,hintimage,user_entry,canbuy,captiontxt,functionName,admin_note FROM extrafields WHERE targetplace = '".$allEFGroups["selector_efg"]."' order by name_ef";
				$allEFields=getAllRecords($sql4group);		
    $noneOption='';
    if($allEFGroups["addNoneOption"]=='Y'){$noneOption=" + 'NONE'";}
				if($allEFGroups["standalone_efg"]=="Y"){$standalone_val="STANDALONE";} else {$standalone_val="DEPENDENT";}?><td class="p5px  <?=$actionMode;?>  w250px font12"><div class="fl_l "></div><?=$standalone_val;?></td>
				<td class="p5px  <?=$actionMode;?>  w250px font12"><div class="fl_l "></div><?=$allEFGroups["selectionmode_efg"].$noneOption;?></td>
				<td class="p5px  <?=$actionMode;?>  w250px font14"><div class="fl_l "></div><?=$allEFGroups["selecetxt_efg"].' '.strtoupper($allEFGroups["name_efg"]);?></td>
				<td class="p5px  <?=$actionMode;?>  w250px font11"><div class="fl_l "></div>Max size: <?=$allEFGroups["imageMaxSize"].'px, Ratio ('.strtoupper($allEFGroups["imageResizeRatio"]);?>)</td>
				<td class="txA_c">
					<a href="<?=$pathAdminSlash.$fileSystem_SECTION;?>/editSection.php?sid=<?=$allEFGroups["id_sec"];?>" class="sbtn"><div class="edit" data-tooltiptop="Edit"></div></a>
					<?php if(count($allEFields)==0){ ?><div class="sbtn"><div id="delSection<?=$allEFGroups["id_sec"];?>" data-checksum="<?=encrypt_id(intval($allEFGroups['id_sec']));?>" data-returnsid="0" class="delete" data-tooltiptop="Delete"></div></div><?php } ?>		
				</td>
			</tr>
			<tr>
				<td colspan="6">
					<?=showItems($allEFields,$sid,$prefix);?>
				</td>
			</tr>				
			<?php 
			}
			else
			{
			?>
			<tr class="th_bckgcol">
				<th>Selector</th>
				<th>Group Type</th>
				<th>Mode</th>
				<th>Selection Text</th>
				<th>Image Settings</th>
				<th>Action</th>
			</tr>
			<?php
			foreach($allEFGroups as $m => $t)
			{
   $noneOption='';
   if($t["addNoneOption"]=='Y'){$noneOption=" + 'NONE'";}
			$data_link = '';
			$actionMode = '';									
			if (empty($_REQUEST['cmd2'])) {
				$data_link = 'data-link="' . $pathAdminSlash . $fileSystem_SECTION . '/view.php?sid=' . $t["id_sec"] . '"';
				$actionMode = "openSection";
			} 					
			?>
			<tr class="trh srec cp" id="srec_<?=$t["id_sec"];?>" <?=$data_link;?>>
				<td class="p5px  <?=$actionMode;?>  w250px font14"><div class="fl_l "></div><?=$t["selector_efg"];?></td>
				<?php
				$sql4group="SELECT id_item,name_ef,retailNetPrice_ef,tradeNetPrice_ef,colour_code,targetplace,hintimage,user_entry,canbuy,captiontxt,functionName FROM extrafields WHERE targetplace = '".$t["selector_efg"]."' order by name_ef";
				$allEFields=getAllRecords($sql4group);
				?>
				<?php if($t["standalone_efg"]=="Y"){$standalone_val="STANDALONE";} else {$standalone_val="DEPENDENT";}?><td class="p5px  <?=$actionMode;?>  w250px font12"><div class="fl_l "></div><?=$standalone_val;?></td>
				<td class="p5px  <?=$actionMode;?>  w250px font12"><div class="fl_l "></div><?=$t["selectionmode_efg"].$noneOption;?></td>
				<td class="p5px  <?=$actionMode;?>  w250px font14"><div class="fl_l "></div><?=$t["selecetxt_efg"].' '.strtoupper($t["name_efg"]);?></td>
				<td class="p5px  <?=$actionMode;?>  w250px font11"><div class="fl_l "></div>Max size: <?=$t["imageMaxSize"].'px, Ratio ('.strtoupper($t["imageResizeRatio"]);?>)</td>
				<td class="txA_c">
					<a href="<?=$pathAdminSlash.$fileSystem_SECTION;?>/editSection.php?sid=<?=$t["id_sec"];?>" class="sbtn"><div class="edit" data-tooltiptop="Edit"></div></a>
					<?php if(count($allEFields)==0){ 
     ?>
     <div id="saction_<?=$t["id_sec"];?>" class="stogglearrowProdOn arrowListS">
      <div class="sactionbox txA_l">
       <div class="aBtWrapp cp" id="delSection<?=$t["id_sec"];?>" data-checksum="<?=encrypt_id(intval($t["id_sec"]));?>" data-returnsid="0">
        <div class="acbtn"><div class="delete"></div></div><div class="acbtHead">Delete</div>
       </div>
      </div>
     </div>       
      <?php } 
      ?>
    
				</td>
			</tr>
			<?php
			}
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
	<input name="fileUploadSettingId[img]" id="fileUploadSettingId_img" value="<?=$fileSystem_SECTION;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_SECTION;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>	 
</div>	

<?php
function showItems($array,$sid,$prefix)
{
global $pDB,$pathAdminSlash,$fileSystem_ITEM,$prefix,$xcRate,$currSymbol,$pathToShopimages,$fileUploadSetting;
//printR($array);
?>
<div class="whitecanvas w98pcent fl_r p5px">
	<div class="head_tb_sub fl_l"><?=$prefix;?>s' Entries</div>
	<a class="bbtn fl_r" href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php?sid=<?=$sid;?>&id_item=0"><div class="addtxt">New <?=$prefix;?></div></a>
	<?php if(count($array)>0){ ?>
	<table class="w100pcent sub_tb">
		<tr class="th_bckgcol">
			<th>ID</th>
			<th><?=$prefix;?> Name</th>
			<th>Price NET</th>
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
		foreach($array as $m => $t)
		{
   $codeSKU="";
   if($t["codeSKU"]!=""){$codeSKU='<br><strong>SKU: '.$t["codeSKU"].'</strong>';}     
			$allEFieldsProd=[];
			$usedin=[];		
			$usedintxt="";					
			$imgXF=checkIfFileExists($pathToShopimages.$fileUploadSetting["xf".$t['targetplace']]["subfolders"]["normal"]["path"],$t["hintimage"],"placeholderwhite.jpg");
			if($t["hintimage"]==''){list($width, $height)=["",""];}else{list($width, $height) = getimagesize($imgXF["fullPath"]);}

			$sql4efprod="SELECT id_prod FROM products_extrafields WHERE id_item = '".$t["id_item"]."'";
   //echo $sql4efprod;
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
		<tr class="cp rec" id="rec_<?=$t["id_item"];?>" <?=$data_link;?> data-tooltipFlat="Click on record to Edit">
			<td class="p5px  <?=$actionMode;?>  txA_r font11"><?=$t["id_item"];?></td>		
			<td class="p5px  <?=$actionMode;?>  w250 font13"><?=$t["name_ef"].$codeSKU;?><br><i class="adminnote"><?=$t["admin_note"];?></i></td>
			<td class="txA_c  <?=$actionMode;?>  w120 font11">Retail: <strong><?=$currSymbol.formatPrice($t["retailNetPrice_ef"],$xcRate);?></strong><br>Trade: <strong><?=$currSymbol.formatPrice($t["tradeNetPrice_ef"],$xcRate);?></strong></td>
			<td class="p5px  <?=$actionMode;?>  txA_c font11"><?=$t["targetplace"];?></td>
			<td class="p5px  <?=$actionMode;?>  w60 txA_c font11"><?=$t["user_entry"];?></td>
			<td class="p5px  <?=$actionMode;?>  w60 txA_c font11"><?=$t["canbuy"];?></td>
			<td class="p5px  <?=$actionMode;?>  txA_l font11"><?php if($width>0){echo $imgXF["fName"].'<br>w:'.$width.' x h:'.$height.' px';};?></td>
			<?php
			if($t["hintimage"]==''){?><td class="p5px td50"></td><?php }
			else{?><td class="p5px posRel"><img class="img300" src="<?=$imgXF["fullPath"];?>"><div class="showImg"><img src="<?=$imgXF["fullPath"];?>"></div></td><?php } ?>					
			<td class="p5px txA_l font11"><?=$t["captiontxt"];?></td>
			<td class="p5px txA_l font11"><?=$usedintxt;?></td>			
			<td class="txA_c w74">
				<a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php?sid=<?=$sid;?>&id_item=<?=$t["id_item"];?>" class="sbtn"><div class="edit" data-tooltiptop="Edit"></div></a>
    <div id="action_<?=$t["id_item"];?>" class="stogglearrowProdOn arrowListS">
     <div class="actionbox txA_l">
      <div class="aBtWrapp cp" id="deleteItem<?=$t["id_item"];?>" data-checksum="<?=encrypt_id(intval($t["id_item"]));?>" data-returnsid="0" data-xfUploadId="xf<?=$t['targetplace'];?>">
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
	?>	
</div>		
<?php
}

