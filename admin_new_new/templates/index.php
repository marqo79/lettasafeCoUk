<?php
$tables = [
    "articles",
    "articles_options",
    "articles_relations",
    "articles_sections",
    "country",
    "customers",
    "customer_fields",
    "db_backup",
    "emailTmpl",
    "extrafields",
    "extrafield_groups",
    "faq",
    "faq_relations",
    "faq_sections",
    "gateways",
    "general",
    "home_rotator",
    "menu_groups",
    "news",
    "ordersNEW",
    "pdfs",
    "products",
    "products_extrafields",
    "products_gallery",
    "products_misc",
    "products_similar",
    "products_tree",
    "sections",
    "shipping_parcelTypes",
    "shipping_rates",
    "shipping_zones",
    "tasks",
    "testimonials",
    "user",
    "wwwPages"
];
function getSqlQueries(mysqli $pDB, array $tables): array {
    $sqlQuery = [];

    foreach ($tables as $table) {
        $escapedTable = $pDB->real_escape_string($table);
        $columns = [];

        $result = $pDB->query("SHOW COLUMNS FROM `$escapedTable`");
        if ($result) {
            while ($row = $result->fetch_assoc()) {
                $columns[] = $row['Field'];
            }
            $result->free();
        }

        if (!empty($columns)) {
            $sqlQuery[$table] = "SELECT \n  " . implode(",", $columns) . "\n FROM $table";
        }
    }

    return $sqlQuery;
}


$sqlQuery = getSqlQueries($pDB, $tables);

// Output or use as needed
echo "<pre>";
print_r($sqlQuery);
echo "</pre>";
/*
foreach($tables as $m=>$t)
{
 echo 'SELECT <br>';
 printR(implode(',',getTableColumns($t)));
 echo 'FROM '.$t.'<br>-----------<br>';
}
*/

$prefix="Admin Overview";

?>
<div class="view_canvas">
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$prefix;?></div></div>
	<div class="mainStructureView">
  <div class="tableDiv">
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
     <div class="itemBox flexbasis50proc">
      <div class="indexboxHead">Reviews</div>
      <div class="itemBoxInputDiv">
       <div class="ireviews"></div>
       <?php 
       //$cntrOveriewReviewsNew=countRecords("orders_headers","(process='N' or pay='N' or delivered='N') and optCanDelete!='N'");
       $cntrOveriewReviewsNew=0;
       if($cntrOveriewReviewsNew>0){
       ?>
       <div class="cntOvtb">
        <div>New</div>
        <div class="ovewCntr">
         <a href="<?=$pathslash.$adminSetPath;?>reviews/new.php">
         <?=$revCounters["cntr_ReviewsNew"];?>
         </a>
        </div>
       </div>  
       <div class="cntOvtb">
        <div>Replied</div>
        <div class="ovewCntr">
         <a href="<?=$pathslash.$adminSetPath;?>reviews/replied.php">
         <?=$revCounters["cntr_ReviewsReply"];?>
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