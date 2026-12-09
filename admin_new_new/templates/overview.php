<?php
$prefix="Admin Overview";
?>

<div class="view_canvas">
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$prefix;?></div></div>
	<div class="mainStructureView">
  <div class="tableDiv w400px marg0auto">
   <div class="tableCellDiv">
    <div class="indexDataCanvas">
     <div class="itemBox flexbasis50proc">
      <div class="indexboxHead">Orders</div>
      <div class="itemBoxInputDiv">
       <div class="iorders"></div>
       <?php 
       $cntrOveriewOrdersNew=countRecords("ordersNEW","(process='N' or pay='N' or delivered='N') and optCanDelete!='N'");
       //$cntrOveriewOrdersNew=0;
       if($cntrOveriewOrdersNew>0){
       ?>       
       <div class="cntOvtb">
        <div>New Orders</div>
        <div class="ovewCntr">
         <a href="<?=$pathslash.$adminSetPath;?>orders/view.php">
         <?=$cntrOveriewOrdersNew;?>
         </a>
        </div>
       </div>
       <?php 
       }
       else
       {
       ?>
       <?php
       }
       ?>
      </div>
      
     </div>

     <?php
     $sql="SELECT id_item,taskCode,taskname,taskLink,frequency,frequnit,lastrundate,nextrundate FROM tasks order by id_item";
     $allItems=getAllRecords($sql);
     if(count($allItems)>0)
     {
     ?> 
     <div class="itemBox flexbasis100proc">
      <div class="indexboxHead">Tasks</div>
      <div class="itemBoxInputDiv">
       <div class="itasks"></div>
       <?php
       $runInDays="Run Now";
       $today=date("Y-m-d");
       $taskInfo="";

       //printR($allItems);
       foreach($allItems as $m=>$t)
       {
        if(!empty($t['lastrundate']))
        {
         $dateLastRun = strtotime($t['lastrundate']);$dateNextRun = strtotime($t['nextrundate']);
         $datediff = $dateNextRun - $dateLastRun;
         $datediff = $dateNextRun - strtotime($today);
         $runInDays=round($datediff / (60 * 60 * 24));
         $taskInfo='in <a class="ovewCntr" href="'.$pathAdminSlash.$t['taskLink'].'>">'.$runInDays.'</a> days';
         if($runInDays<=0)
         {
          $runInDays="Run Now";
          $taskInfo='<a class="ovewCntrNow" href="'.$pathAdminSlash.$t['taskLink'].'>">'.$runInDays.'</a>';
         }
        }
        ?>
       <div class="cntOvtb">
        <div><?=$t["taskname"];?></div>
        <div class="">
         <?=$taskInfo;?>
         </a>
        </div>
       </div>        
        
        
        <?php
       }
       ?>
      </div>
     </div> 
     <?php
     }
     ?>
    </div>
   </div>
  </div>
 </div>
</div>
<div class="mainCanvasBottom">
<?php
/* 
<form id="actionForm" method="POST">
	<input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
</form>	
*/
?>
</div> 