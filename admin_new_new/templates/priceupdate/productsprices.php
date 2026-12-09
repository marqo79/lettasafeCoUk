<?php
$uploadForm = $uploadFormOverride ? true : $uploadForm;
$prefix="Product";
$fileSystem_ITEM="priceupdate";			
$btedit=true;
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/productsprices.php";
$allItems=[];
//$recCount=countRecords("products","1=1");	
$sql="select id_item,code,name,visible,tradeNetPrice,retailNetPrice,null as image from products order by code";
$allItems=getAllRecords($sql);
?>
<div class="view_canvas">
<form id="dCSV" method="POST" action="<?=$pathAdminSlash.$fileSystem_ITEM;?>/download.php" target="sendDataFrame"><input id="downloadFileName" name="downloadFileName" type="hidden" value="lettasafe_products"></form>
<form id="mainForm" target="sendDataFrame">
	<div class="viev_canvasTopDiv">
  <div class="viev_canvas_Header">ABC <?=$prefix;?>s' Prices List</div>
  <div>
   <div id="downloadCSVproducts" class="bbtn fl_l"><div class="bdownload">Download CSV</div></div>
   <div id="uploadCSVproducts" class="bbtn fl_l"><div class="bupload">Upload CSV</div></div>
   <?php if($uploadForm){ ?>
   <div class="csvUploadWraper" style="display: none;">
    <div class="closeXF"><img src="<?=$pathslash;?>images/iClose.jpg"></div>
    <?=uploadImageForm($pathToShopimages.$fileUploadSetting["editor"]["subfolders"]["normal"]["path"],"",false,'csvupload',"prod",true);?>
    <div id="errorMsg"></div>
   </div>
   <?php } ?>

  </div>
 </div>
	<div class="mainStructureView">
	<?php if(count($allItems)>0)
 {
 ?>  
		<table class="w100pcent">
			<tr class="th_bckgcol">
				<th>ID</th>
				<th>Code</th>
				<th colspan="2">Title</th>
				<th>Visible</th>
				<th>Trade Net Price</th>
				<th>Retail Net Price</th>
				<th>Web Gross Price</th>
			</tr>
			<?php
			foreach($allItems as $m => $t)
			{
    $idrec="";
    if(!empty($_REQUEST["cmd2"])){$idrec=' id="pid_'.$t["id_item"].'"';}
    //$allImg=explode(",",$t["image"]);
    $sqlImg="select min(pxgroup),min(position),image from products_mainpx where id_prod=".$t["id_item"]." group by pxgroup,position limit 1";
    $resultImg = mysqli_query($pDB,$sqlImg);
    $imgMain="";
    if(mysqli_num_rows($resultImg)>0)
    {
     $rowImg = mysqli_fetch_assoc($resultImg);
     $t["image"]=$rowImg["image"];
    }    
				$img=checkIfFileExists($pathToShopimages.$fileUploadSetting["products"]["subfolders"]["thumbnails"]["path"],$t["image"],"placeholder.jpg");
			?>
			<tr class="rec"<?=$idrec;?>>
     <td class="txA_c font11"><?=$t["id_item"];?></td>
					<td class="txA_c font11"><?=$t["code"];?></td>
					<td class="p5px"><img class="img50" src="<?=$img["fullPath"];?>"></td>
					<td class="p5px w400px font14"><div class="fl_l"></div><?=$t["name"];?></td>
					<td class="txA_c w60 font11"><?=$t["visible"];?></td>
					<td class="txA_r font13 w170">
      <div class="divflintable">
       <div class="divcell">Existing: <strong><?=$currSymbol;?></strong></div>
       <div class="divcell font15"><input disabled name="price[<?=$t["id_item"];?>][tradeOldNetPrice]" class="formInputDisabled font15 w60" type="text" value="<?=$t["tradeNetPrice"];?>"></div>
      </div>
      <div class="divflintable">
       <div class="divcell">New: <strong><?=$currSymbol;?></strong></div>
       <div class="divcell font15"><input name="price[<?=$t["id_item"];?>][tradeNetPrice]" class="formInput font15 w60" type="text" value=""></div>
      </div>       
     </td>
					<td class="txA_r font11 w170">
      <div class="divflintable">
       <div class="divcell">Existing: <strong><?=$currSymbol;?></strong></div>
       <div class="divcell font15"><input disabled name="price[<?=$t["id_item"];?>][retailOldNetPrice]" class="formInputDisabled font15 w60" type="text" value="<?=$t["retailNetPrice"];?>"></div>
      </div>
      <div class="divflintable">
       <div class="divcell">New: <strong><?=$currSymbol;?></strong></div>
       <div class="divcell font15"><input id="retailNetPrice_<?=$t["id_item"];?>" name="price[<?=$t["id_item"];?>][retailNetPrice]" class="formInput font15 w60" type="text" value=""></div>
      </div>      
     </td>
					<td class="txA_r font11 w170">
      <div class="divflintable">
       <div class="divcell">Existing: <strong><?=$currSymbol;?></strong></div>
       <div class="divcell font15"><input disabled name="price[<?=$t["id_item"];?>][displayOldPrice]" class="formInputDisabled font15 w60" type="text" value="<?=number_format($t["retailNetPrice"]*(1+$defaultVatRate/100),2, '.', '');?>"></div>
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
   <input type="hidden" name="cmd" value="savePrices">
   <div class="txA_c"><input id="saveData" type="button" value="Save" class="btn btnGreen dn"></div>
		</form>		
	</div>
</div>
<iframe title="sendDataFrame" name="sendDataFrame" style="display:none;"></iframe>
