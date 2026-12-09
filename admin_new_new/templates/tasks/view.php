<?php
$prefix="Tasks";
$fileSystem_ITEM="tasks";
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/view.php";
$sql="SELECT id_item,taskCode,taskname,taskDescription,functionName,taskLink,frequency,frequnit,lastrundate,journal FROM tasks order by id_item";
$allItems=getAllRecords($sql);
$allData=generateShippingZonesRates();
$existingRates=getAllRatesWithZones();
?>
<form class="hWFA" id="actionForm" method="POST">
<div class="view_canvas">
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$prefix;?></div></div>
	<div class="notabsDataCanvas">
		<?php
  if(count($allItems)>0)
  {
   foreach($allItems as $m=>$t)
   {
    switch($t['frequnit'])
    {
     case "d": {$unitadd="day";$freq=$t['frequency'];$unit="day";if($t['frequency']>1){$unit="days";} break;}    
     case "w": {$unitadd="week";$freq=$t['frequency'];$unit="week";if($t['frequency']>1){$unit="weeks";} break;}    
     case "m": {$unitadd="day";$freq=$t['frequency']*30;$unit="month";if($t['frequency']>1){$unit="months";} break;}
     case "y": {$unitadd="year";$freq=$t['frequency'];$unit="year";if($t['frequency']>1){$unit="years";} break;}
    }
    if(!empty($t['lastrundate'])){$date = strtotime($t['lastrundate']);$add="+".$freq." ".$unitadd;$date = strtotime("$add", $date);}
    else{$t['lastrundate']="--not run yet--";$date=strtotime(date("Y-m-d"));}


    $nextrun=date("Y-m-d",$date);

   ?>
   <div class="itemBox flexbasis100proc">
    <div class="itemBoxHeadDiv"><?=$t["taskname"];?></div>
    <div class="dflex">
     <div class="flexbasis50proc">
      <div class="font15 itemBoxinBox"><div class="txA_l p5px"><?=$t["taskDescription"];?></div></div>
      <div class="itemBoxinBox p15px_t">
       <div class="flexbasis100proc font13 divflinl"><div class="w170 txA_r p5px">Frequency to run:</div><div class="txA_l p5px fntb">every <?=$t['frequency'].' '.$unit;?></div></div>
       <div class="flexbasis100proc font13 divflinl"><div class="w170 txA_r p5px">Last run date:</div><div class="txA_l p5px fntb"><?=$t['lastrundate'];?></div></div>
       <div class="flexbasis100proc font13 divflinl"><div class="w170 txA_r p5px">Next run date:</div><div class="txA_l p5px fntb"><?=$nextrun;?></div></div>       
       <div class="flexbasis100proc font13 divflinl btTask"><a href="<?=$pathAdminSlash.$t['taskLink'];?>"><div class="btTaskGoTo cp" data-url="<?=$pathAdminSlash;?>o/customers/abcview.php">Go to Task</div></a></div>       
      </div>
     </div>
     <div class="itemBoxinBox flexbasis50proc">
      <div class="itemBoxHeadDiv">Journal</div>
      <div class="itemBoxInputDiv">
       <div class="journalDiv">
        <textarea disabled name="note" rows="5" class="formInput"><?=($t['journal']);?></textarea>
       </div>
      </div>
     </div>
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
 <div class="formInputDiv"></div>
</div>
<div class="mainCanvasBottom">
	<input type="hidden" name="cmd" value="<?=$cmdVar;?>">
	<input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">			
</div>
</form>

