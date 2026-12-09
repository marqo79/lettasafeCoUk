<?php
$fileSystem_ITEM = "products";
$fileSystem_SECTION = "sections";

$requestList=["sid"=>1];
foreach($requestList as $m => $t){$$m=$_REQUEST[$m] ?? $t;/*echo $m.'->'.$$m.'<br>';*/}

$prefix="Product";
$dataSection=new Section($sid,1);
$dataRes['id_parent']=$dataSection->getSectionParent();
//$sid=$dataSection->getSectionId();

$returnURL = $pathAdminSlash . $fileSystem_SECTION . '/view.php';

$breadCrumb = [];
$req_uri = strtok($_SERVER["REQUEST_URI"], '?');
foreach ($dataSection->getTrail() as $m => $t) {
 $breadCrumb[] = '<a href="' . $path . $req_uri . '?sid=' . $t["id_sec"] . '">' . $t["name"] . '</a>';
}
$breadCrumbTxt = implode("", $breadCrumb);
?>
<div class="view_canvas">
	<div class="viev_canvasTopDiv">
		<div class="viev_canvas_Header"><?=$prefix;?>s' Section Structure</div>
	</div>
	<div class="breadcrumb"><?=$breadCrumbTxt;?></div>
	<div class="mainStructureView">
		<table class="w100pcent mainStructureTb">
   <?php
   if ($sid > 0) {
    $imgS = checkIfFileExists($pathToShopimages . $fileUploadSetting["sections"]["subfolders"]["thumbnails"]["path"], $dataSection->getSectionImage(), "placeholder.jpg");
    if ($sid == $sid) {
     $urlTailParent = 'sid=' . $dataRes['id_parent'];
    }
				$data_link = '';
				$actionMode = '';
				if (empty($_REQUEST['cmd2'])&&($sid > 1)) {
					$dataLink = $pathAdminSlash . $fileSystem_SECTION.'/editSection.php?sid='.$sid;
					$actionMode = "editSection";
				}							

    ?>
    <tr class="th_bckgcol">
     <th colspan="2"><?=$prefix;?> Section Name</th>
     <th>Meta Title</th>
     <th>Meta Description</th>
     <th>Visible</th>
     <th>Action</th>
    </tr>
    <tr class="srec cp" id="srec_<?=$sid;?>" data-link="<?=$dataLink;?>" data-tooltipFlat="Click on record to Edit">
     <td class="p5px  <?=$actionMode;?>  w150"><img class="img150" src="<?=$imgS["fullPath"];?>"></td>
     <td class="p5px  <?=$actionMode;?>  w400px font14"><?=$dataSection->getSectionName();?></td>
     <td class="p5px  <?=$actionMode;?>  font11"><?=$dataSection->getSectionMetaTitle();?></td>
     <td class="p5px  <?=$actionMode;?>  font11"><?=$dataSection->getSectionMetaDescription();?></td>
     <td class="txA_c  <?=$actionMode;?>  w60 font11"><?=$dataSection->getSectionVisibility();?></td>
     <td class="txA_c">
      <?php
      if ($sid > 1) { ?>
       <a href="<?=$pathAdminSlash . $fileSystem_SECTION;?>/editSection.php?sid=<?=$sid;?>" class="sbtn">
        <div class="edit" data-tooltiptop="Edit"></div>
       </a>
       <?php if (count($dataSection->getSectionProducts('ALL')) == 0 && count($dataSection->getSubSections()) == 0) { ?>
        <div class="sbtn">
         <div id="delSection<?=$sid;?>" data-checksum="<?=encrypt_id(intval($sid));?>" data-returnsid="<?=$dataRes['id_parent'];?>" class="delete" data-tooltiptop="Delete"></div>
        </div>
       <?php } ?>
      <?php } ?>
     </td>
    </tr>
   <?php } ?>
			<tr>
				<td colspan="6">
					<div class="whitecanvas w98pcent fl_r p5px">
						<div class="head_tb_sub fl_l">SubSections</div>
						<a class="bbtn fl_r" href="<?=$pathAdminSlash . $fileSystem_SECTION;?>/editSection.php?parentid=<?=$sid;?>">
							<div class="addtxt">New Section</div>
						</a>
      <?php if (count($dataSection->getSubSections()) > 1) { ?>
       <a class="bbtn fl_r" href="<?=$pathAdminSlash . $fileSystem_SECTION;?>/sortSections.php?sid=<?=$sid;?>">
        <div class="reorder">Sort/Reorder</div>
       </a>
      <?php } ?>
      <?php if (count($dataSection->getSubSections()) > 0) { ?>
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
        foreach ($dataSection->getSubSections() as $m => $t) {
         $cntSubSections = count(getDependantforParentID($t["id_sec"], "SELECT id_sec,name,position,id_parent,visible,metaTitle,metaDescription,image FROM sections WHERE id_parent={?} ORDER BY position, id_sec ASC;"));
         $cntItems = count(getProductsforSecID($t["id_sec"]));
         $img = checkIfFileExists($pathToShopimages . $fileUploadSetting["sections"]["subfolders"]["thumbnails"]["path"], $t["image"], "placeholder.jpg");
									$data_link = '';
									$actionMode = '';									
									if (empty($_REQUEST['cmd2'])) {
										$data_link = 'data-link="' . $pathAdminSlash . $fileSystem_SECTION . '/view.php?sid=' . $t["id_sec"] . '"';
										$actionMode = "openSection";
									} 											
         ?>
         <tr class="srec cp" id="srec_<?=$t["id_sec"];?>" <?=$data_link;?>>
          <td class="p5px  <?=$actionMode;?>  w150"><img class="img150" src="<?=$img["fullPath"];?>"></td>
          <td class="p5px  <?=$actionMode;?>  w400px font14"><?=$t["name"];?></td>
          <td class="p5px  <?=$actionMode;?>  font11"><?=$t["metaTitle"];?></td>
          <td class="p5px  <?=$actionMode;?>  font11"><?=$t["metaDescription"];?></td>
          <td class="txA_c  <?=$actionMode;?>  w60 font11"><?=$t["visible"];?></td>
          <td class="txA_c  <?=$actionMode;?>  w60 font11">
           <div class="tbnumber w50pcent txA_r p5px_r"><?=$cntSubSections;?></div>
          </td>
          <td class="txA_c openSection w60 font11">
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
     <?= showArticles($dataSection->getSectionProducts('ALL'), $sid);?>
				</td>
			</tr>
		</table>

	</div>
</div>
<div class="mainCanvasBottom">
	<form id="actionForm" method="POST">
  <input name="fileUploadSettingId[img]" id="fileUploadSettingId_img" value="<?=$fileSystem_SECTION;?>" type="hidden">
  <input name="fileUploadSettingId[boximg]" id="fileUploadSettingId_boximg" value="box" type="hidden">   
		<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_SECTION;?>" type="hidden">
		<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
		<input type="hidden" name="returnURL" value="<?=$returnURL;?>">
	</form>
</div>

<?php

function showArticles($array, $sid, $sort = true) {
 global $pathAdminSlash, $prefix, $pathToShopimages, $fileUploadSetting, $fileSystem_ITEM, $fileSystem_SECTION;
 //printR($array);
 ?>
 <div class="whitecanvas w98pcent fl_r p5px">
  <div class="head_tb_sub fl_l">Products</div>
  <a class="bbtn fl_r" href="<?=$pathAdminSlash . $fileSystem_ITEM;?>/editItem.php?sid=<?=$sid;?>">
   <div class="addtxt">New <?=$prefix;?></div>
  </a>
  <?php if (count($array) > 1) { ?>
   <?php if ($sort) { ?>
    <a class="bbtn fl_r" href="<?=$pathAdminSlash . $fileSystem_ITEM;?>/sortItems.php?sid=<?=$sid;?>">
     <div class="reorder">Sort/Reorder</div>
    </a>
   <?php } ?>
  <?php } ?>
  <?php if (count($array) > 0) { ?>
   <table class="w100pcent sub_tb">
    <tr class="th_bckgcol">
					<th>ID</th>
     <th colspan="2">Name</th>
     <th>Code</th>
     <th>Meta Title</th>
     <th>Meta Description</th>
     <th>Visible</th>
     <th>Action</th>
    </tr>
    <?php
    foreach ($array as $m => $t) {
					$data_link = '';
					$actionMode = '';
					if (empty($_REQUEST['cmd2'])) {
						$data_link = 'data-link="' . $pathAdminSlash . $fileSystem_ITEM . '/editItem.php?id_item=' . $t['id_item'] . '"';
						$actionMode = "editItem";
					}							
     $img = checkIfFileExists($pathToShopimages . $fileUploadSetting["products"]["subfolders"]["thumbnails"]["path"], $t["image"], "placeholder.jpg");
     ?>
					<tr class="cp rec" id="rec_<?=$t["id_item"];?>" <?=$data_link;?> data-tooltipFlat="Click on record to Edit">
						<td class="txA_c  <?=$actionMode;?>  font11"><?=$t['id_item'];?></td>
      <td class="p5px editItem">
       <img class="img50" src="<?=$img["fullPath"];?>">
      </td>
      <td class="p5px  <?=$actionMode;?>  w400px font14">
       <div class="fl_l"></div><?=$t["name"];?>
       <div class="adminhint font11"><?=$t["admin_note"];?></div>
      </td>
      <td class="txA_c  <?=$actionMode;?>  font11" id="cl<?=$t["id_item"];?>"><?=$t["code"];?></td>
      <td class="p5px  <?=$actionMode;?>  font11"><?=$t["metaTitle"];?></td>
      <td class="p5px  <?=$actionMode;?>  font11"><?=$t["metaDescription"];?></td>
      <td class="txA_c  <?=$actionMode;?>  w60 font11"><?=$t["visible"];?></td>
      <td class="txA_c w74">
       <a href="<?=$pathAdminSlash . $fileSystem_ITEM;?>/editItem.php?sid=<?=$sid;?>&id_item=<?=$t["id_item"];?>" class="sbtn">
        <div id="erec_<?=$t["id_item"];?>" class="edit" data-tooltiptop="Edit"></div>
       </a>
       <div id="action_<?=$t["id_item"];?>" class="stogglearrowProdOn arrowListS">
        <div class="actionbox txA_l">
         <div class="aBtWrapp cp" id="removeItem<?=$sid . "_" . $t["id_item"];?>" data-fileSystem="<?=$fileSystem_SECTION;?>">
          <div class="acbtn">
           <div class="remove" data-tooltiptop="Remove from Section"></div>
          </div>
          <div class="acbtHead">Remove</div>
         </div>
         <div class="aBtWrapp cp" id="deleteItem<?=$t["id_item"];?>" data-checksum="<?=encrypt_id(intval($t["id_item"]));?>" data-returnsid="0" data-fileSystem="<?=$fileSystem_ITEM;?>">
          <div class="acbtn">
           <div class="delete" data-tooltiptop="Delete"></div>
          </div>
          <div class="acbtHead">Delete</div>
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
