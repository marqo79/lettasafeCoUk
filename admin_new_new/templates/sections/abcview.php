<?php
$fileSystem_SECTION = "sections";

$requestList=["sid"=>0,"page"=>1,"skey"=>""];
foreach($requestList as $m => $t){$$m=$_REQUEST[$m] ?? $t;/*echo $m.'->'.$$m.'<br>';*/}

$prefix = "Product";

$returnURL = $pathAdminSlash . $fileSystem_SECTION . '/abcview.php';

$recordsPerPage = 20;
$offset = ($page - 1) * $recordsPerPage;
$pageprev = $page - 1;
$pagenext = $page + 1; 

if (!empty($skey)) {
 $where = [];
 $skeys = explode(" ", $skey);
 foreach ($skeys as $val) {
  if (!empty($val)) {$where[] = "CONCAT_WS(' ',  name) LIKE '%$val%'";}
 }
 $wheresql = implode(" or ", $where);
 $sql = "SELECT id_sec,name,position,id_parent,visible,metaTitle,metaDescription,image FROM sections WHERE $wheresql order by name asc";
} else {
 $sql = "SELECT id_sec,name,position,id_parent,visible,metaTitle,metaDescription,image FROM sections order by name asc";

 $headerLine = "ABC " . $prefix . "s' List";
 $headerLine2 = "";
}

$allRecords = getAllRecords($sql);
$recordsCount = count($allRecords);
$pageMax = ceil($recordsCount / $recordsPerPage);
$pageMaxAfterDel = ceil(($recordsCount - 1) / $recordsPerPage);
$sliceRecords = array_slice($allRecords, $offset, $recordsPerPage);
?>
<div class="view_canvas">
 <div class="viev_canvasTopDiv">
  <div class="viev_canvas_Header">ABC Sections List</div><a class="bbtn fl_r" href="<?=$pathAdminSlash.$fileSystem_SECTION;?>/editSection.php?parentid=1">
   <div class="addtxt">New Section</div>
  </a>
 </div>
 <div class="mainStructureView">
 <?php if (count($sliceRecords) > 0) { ?>
  <table class="w100pcent mainStructureTb">
   <tr class="th_bckgcol">
    <th colspan="2">Section Name</th>
    <th>Meta Title</th>
    <th>Meta Description</th>
    <th>Visible</th>
    <th>No of Subsections</th>
    <th>No of <?=$prefix;?></th>
    <th>Action</th>
   </tr>
   <?php
   foreach ($sliceRecords as $m => $t) {
    $cntSubSections = count(getDependantforParentID($t["id_sec"], "SELECT id_sec,name,position,id_parent,visible,metaTitle,metaDescription,image FROM sections WHERE id_parent={?} ORDER BY position, id_sec ASC;"));
    $cntItems = count(getProductsforSecID($t["id_sec"]));
    $img = checkIfFileExists($pathToShopimages . $fileUploadSetting["sections"]["subfolders"]["thumbnails"]["path"], $t["image"], "placeholder.jpg");
    $data_link = '';
    $editItem = '';
    if (empty($_REQUEST['cmd2'])) {
     $data_link = 'data-link="' . $pathAdminSlash . $fileSystem_SECTION . '/editSection.php?sid=' . $t['id_sec'] . '"';
     $actionMode = "editSection";
    } 											
    ?>
    <tr class="srec cp" id="srec_<?=$t["id_sec"];?>" <?=$data_link;?> data-tooltipFlat="Click on record to Edit">
     <td class=" p5px <?=$actionMode;?>"><img class="img150" src="<?=$img["fullPath"];?>"></td>
     <td class="p5px <?=$actionMode;?> w400px font14"><a href="<?=$path . $req_uri;?>?sid=<?=$t["id_sec"];?>"><?=$t["name"];?></a></td>
     <td class="p5px <?=$actionMode;?> font11"><?=$t["metaTitle"];?></td>
     <td class="p5px <?=$actionMode;?> font11"><?=$t["metaDescription"];?></td>
     <td class="txA_c <?=$actionMode;?> w60 font11"><?=$t["visible"];?></td>
     <td class="txA_c <?=$actionMode;?> w60 font11">
      <div class="tbnumber w50pcent txA_r p5px_r"><?=$cntSubSections;?></div>
     </td>
     <td class="txA_c <?=$actionMode;?> w60 font11">
      <div class="tbnumber w50pcent txA_r p5px_r"><?=$cntItems;?></div>
     </td>
     <td class="txA_c">
      <a href="<?=$pathAdminSlash . $fileSystem_SECTION;?>/editSection.php?sid=<?=$t["id_sec"];?>" class="sbtn">
       <div class="edit" data-tooltiptop="Edit"></div>
      </a>
      <?php if ($cntSubSections == 0 && $cntItems == 0) {
      ?>
       <div id="saction_<?=$t["id_sec"];?>" class="stogglearrowProdOn arrowListS">
        <div class="sactionbox txA_l">
         <div class="aBtWrapp cp" id="delSection<?=$t["id_sec"];?>" data-checksum="<?=encrypt_id(intval($t["id_sec"]));?>" data-returnsid="<?=$t['id_parent'];?>">
          <div class="acbtn">
           <div class="delete"></div>
          </div>
          <div class="acbtHead">Delete</div>
         </div>
        </div>
       </div>
      <?php } ?>
     </td>
    </tr>
    <?php } ?>
  </table>
 <?php } ?>
 </div>
</div>
<div class="mainCanvasBottom">
 <div class="naviBottom">
  <div class="pagination">
   <div class="totalcount font14">Total records: <?=$recordsCount;?></div>
   <?php if($page>1){ ?><a href="<?=$pathAdminSlash . $fileSystem_SECTION;?>/abcview.php?page=1&skey=<?= @$skey;?>"><div class="page_first" data-tooltiptop="First Page"></div></a><?php } ?>
   <?php if($page>1) { ?><a href="<?=$pathAdminSlash . $fileSystem_SECTION;?>/abcview.php?page=<?=$pageprev;?>&skey=<?= @$skey;?>"><div class="page_prev" data-tooltiptop="Previous Page"></div></a><?php } ?>
   <?php if($pageMax>0) { ?><div class="pageinfo font14">Page <?=$page;?> of <?=$pageMax;?></div><?php } ?>
   <?php if($page<$pageMax) { ?><a href="<?=$pathAdminSlash . $fileSystem_SECTION;?>/abcview.php?page=<?=$pagenext;?>&skey=<?= @$skey;?>"><div class="page_next" data-tooltiptop="Next Page"></div></a><?php } ?>
   <?php if($page<$pageMax) { ?><a href="<?=$pathAdminSlash . $fileSystem_SECTION;?>/abcview.php?page=<?=$pageMax;?>&skey=<?= @$skey;?>"><div class="page_last" data-tooltiptop="Last Page"></div></a><?php } ?>
  </div>
  <form id="actionForm" method="POST">
   <div class="searchBox">
    <input name="skey" class="skey formInput font14 w250" type="text" value="<?=@$skey;?>">
    <div class="ic_removesearchkey" data-tooltiptop="Clear search term"></div>
    <div class="ic_search" data-tooltiptop="Search"></div>
    <input name="page" type="hidden" value="<?=$page;?>">
    <input name="prodCnt" type="hidden" value="<?=$recordsCount;?>">
    <input id="cmd" name="cmd" type="hidden" value="search">
   </div>
   <input name="fileUploadSettingId[img]" id="fileUploadSettingId" value="<?=$fileSystem_SECTION;?>" type="hidden">
   <input name="fileSystem" id="fileSystem" value="<?=$fileSystem_SECTION;?>" type="hidden">
   <input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
   <input id="returnURL" type="hidden" name="returnURL" value="<?=$returnURL;?>">
   <input id="createOrderURL" type="hidden" name="createOrderURL" value="<?=@$createOrderURL;?>">
  </form>
 </div>
</div>