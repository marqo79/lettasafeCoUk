<?php
$uploadForm=false;
$uploadForm = $uploadFormOverride ? true : $uploadForm;

$prefix="ExtraField";
$fileSystem_ITEM="priceupdate";			
$btedit=true;
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/xfsprices.php";
$allItems=[];
//$recCount=countRecords("extrafields","targetplace!='HIGHLIGHT'");	
$sql="SELECT id_item,codeSKU,name_ef,retailNetPrice_ef,tradeNetPrice_ef,concat('#',colour_code) as colour_code,targetplace,hintimage,user_entry,canbuy,captiontxt,functionName,admin_note FROM extrafields where targetplace!='HIGHLIGHT' order by targetplace,name_ef";
$allItems=getAllRecords($sql);
?>
<div class="view_canvas">
<form id="dCSV" method="POST" action="<?=$pathAdminSlash.$fileSystem_ITEM;?>/download.php" target="sendDataFrame"><input id="downloadFileName" name="downloadFileName" type="hidden" value="lettasafe_xtrafields"></form>
<form id="mainForm" target="sendDataFrame"> 
	<div class="viev_canvasTopDiv">
  <div class="viev_canvas_Header">ABC <?=$prefix;?>s' List</div>
  <div>
   <div id="downloadCSVxtrafields" class="bbtn fl_l"><div class="bdownload">Download CSV</div></div>
   <div id="uploadCSVxtrafields" class="bbtn fl_l"><div class="bupload">Upload CSV</div></div>
   <?php if($uploadForm){ ?>
   <div class="csvUploadWraper" style="display: none;">
    <div class="closeXF"><img src="<?=$pathslash;?>images/iClose.jpg"></div>
    <?=uploadImageForm($pathToShopimages.$fileUploadSetting["editor"]["subfolders"]["normal"]["path"],"",false,'csvupload',"xf",true);?>
    <div id="errorMsg"></div>
   </div>
   <?php } ?>   
  </div>   
 </div>
	<div class="notabsDataCanvas">
  <?php if(count($allItems)>0)
  {
  ?>   
		<table class="w100pcent">
			<tr class="th_bckgcol">
				<th>ID</th>
				<th><?=$prefix;?> Name</th>
				<th><?=$prefix;?> Type</th>
				<th>Default Image</th>
				<th>Default Caption</th>
				<th>Used in</th>
				<th>Trade Net Price</th>
				<th>Retail Net Price</th>
				<th>Web Gross Price</th>        
			</tr>
			<?php
			foreach($allItems as $m => $t)
			{
    $idrec="";
				$allEFieldsProd=[];
				$usedin=[];		
    $usedinExt=[];
				$usedintxt="";
    $colour_code="";
    $codeSKU="";
    if($t["codeSKU"]!=""){$codeSKU='<br><strong>SKU: '.$t["codeSKU"].'</strong>';}  
    if($t["colour_code"]!="#"){$colour_code=$t["colour_code"];}    
				$imgXF=checkIfFileExists($pathToShopimages.$fileUploadSetting["xf".$t['targetplace']]["subfolders"]["normal"]["path"],$t["hintimage"],"placeholderwhite.jpg");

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
					$usedSql="select code,name from products where id_item in(".implode(",",$allEFieldsProd).");";
					$result = mysqli_query($pDB,$usedSql);
					if(mysqli_num_rows($result)>0){
						while ($row = mysqli_fetch_array($result))
						{
       $usedinExt[] = $row[0].'-'.$row[1];
							$usedin[] = $row[0];
						}
					}						
					$usedintxt=implode(", ",$usedin);
				}    
			?>
			<tr class="rec filters <?=$t["targetplace"];?>">
				<td class="p5px txA_r font11"><?=$t["id_item"];?></td>	
				<td class="p5px w250 font13"><?=$t["name_ef"].$codeSKU;?><br><i class="adminnote"><?=$t["admin_note"];?></i></td>
				<td class="p5px txA_c font11"><?=$t["targetplace"];?></td>
				<td class="p5px posRel w120"><img class="img300" src="<?=$imgXF["fullPath"];?>"><div class="showImg" data-offtop=""><img src="<?=$imgXF["fullPath"];?>"></div></td>
				<td class="p5px txA_l font11"><?=$t["captiontxt"];?></td>
				<td class="p5px txA_l font11"><?=$usedintxt;?></td>
    <td class="txA_r font13 w170">
     <div class="divflintable">
      <div class="divcell">Existing: <strong><?=$currSymbol;?></strong></div>
      <div class="divcell font15"><input disabled name="price[<?=$t["id_item"];?>][tradeOldNetPrice_ef]" class="formInputDisabled font15 w60" type="text" value="<?=$t["tradeNetPrice_ef"];?>"></div>
     </div>
     <div class="divflintable">
      <div class="divcell">New: <strong><?=$currSymbol;?></strong></div>
      <div class="divcell font15"><input name="price[<?=$t["id_item"];?>][tradeNetPrice_ef]" class="formInput font15 w60" type="text" value=""></div>
     </div>       
    </td>
    <td class="txA_r font11 w170">
     <div class="divflintable">
      <div class="divcell">Existing: <strong><?=$currSymbol;?></strong></div>
      <div class="divcell font15"><input disabled name="price[<?=$t["id_item"];?>][retailOldNetPrice_ef]" class="formInputDisabled font15 w60" type="text" value="<?=$t["retailNetPrice_ef"];?>"></div>
     </div>
     <div class="divflintable">
      <div class="divcell">New: <strong><?=$currSymbol;?></strong></div>
      <div class="divcell font15"><input id="retailNetPrice_<?=$t["id_item"];?>" name="price[<?=$t["id_item"];?>][retailNetPrice_ef]" class="formInput font15 w60" type="text" value=""></div>
     </div>      
    </td>
    <td class="txA_r font11 w170">
     <div class="divflintable">
      <div class="divcell">Existing: <strong><?=$currSymbol;?></strong></div>
      <div class="divcell font15"><input disabled name="price[<?=$t["id_item"];?>][displayOldPrice]" class="formInputDisabled font15 w60" type="text" value="<?=number_format($t["retailNetPrice_ef"]*(1+$defaultVatRate/100),2, '.', '');?>"></div>
     </div>
     <div class="divflintable">
      <div class="divcell">New: <strong><?=$currSymbol;?></strong></div>
      <div class="divcell font15"><input id="grossretailNetPrice_<?=$t["id_item"];?>" name="price[<?=$t["id_item"];?>][grossretailNetPrice]" class="formInput font15 w60" type="text" value=""></div>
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
</form> 
</div>
<div class="mainCanvasBottom">
	<div class="naviBottom">
		<form class="divflinl flexgrow1" id="actionForm" method="POST">
			<input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
			<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
			<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
			<input id="returnURL" type="hidden" name="returnURL" value="<?=$returnURL;?>">	
   <input type="hidden" name="cmd" value="saveXFPrices">
   <div class="txA_c"><input id="saveData" type="button" value="Save" class="btn btnGreen dn"></div>
		</form>		
	</div>
</div>
<iframe title="sendDataFrame" name="sendDataFrame" style="display:none;"></iframe>