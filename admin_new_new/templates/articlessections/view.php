<?php
$prefix = "Article";
$fileSystem_ITEM = "articles";
$fileSystem_SECTION = "articlessections";

$id_item = isset($_REQUEST['id_item']) ? intval($_REQUEST['id_item']) : 0;
$sid     = isset($_REQUEST['sid']) ? intval($_REQUEST['sid']) : 1;

$dataSection = new ArticleSection($sid);
$dataRes['id_parent'] = $dataSection->getArticleSectionParent();
$dataRes['sid'] = $dataSection->getArticleSectionId();

if(!empty($dataRes['sid'])){$urlTail = 'sid=' . $sid;}
$returnURL = $pathAdminSlash . $fileSystem_SECTION . '/view.php';

$breadCrumb = [];
$req_uri = strtok($_SERVER["REQUEST_URI"], '?');
foreach ($dataSection->getTrail() as $m => $t)
{
 $breadCrumb[] = '<a href="' . $path . $req_uri . '?sid=' . $t["id_sec"] . '">' . $t["name"] . '</a>';
}
$breadCrumbTxt = implode("", $breadCrumb);
?>

<div class="view_canvas">
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$prefix;?>s' Section Structure</div></div>
	<div class="breadcrumb"><?=$breadCrumbTxt;?></div>
	<div class="mainStructureView">
		<table class="w100pcent mainStructureTb">
   <?php
   if ($sid > 1) {
    $imgS = checkIfFileExists($pathToShopimages . $fileUploadSetting["articlessections"]["subfolders"]["thumbnails"]["path"], $dataSection->getArticleSectionImage(), "placeholder.jpg");
    if ($sid === $dataRes['sid']) {
     $urlTailParent = 'sid=' . $dataRes['id_parent'];
    }
				$data_link = '';
				$actionMode = '';
				if (empty($_REQUEST['cmd2'])) {
					$data_link = 'data-link="' . $pathAdminSlash . $fileSystem_SECTION . '/editSection.php?sid=' . $dataRes['sid'] . '"';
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
    <tr class="cp srec" id="srec_<?=$dataRes['sid'];?>" <?=$data_link;?> data-tooltipFlat="Click on record to Edit">
     <td class="p5px editSection"><img class="img50" src="<?=$imgS["fullPath"];?>"></td>
     <td class="p5px  <?=$actionMode;?>  w400px font14"><?=$dataSection->getArticleSectionTitle();?></td>
     <td class="p5px  <?=$actionMode;?>  font11"><?=$dataSection->getArticleSectionMetaTitle();?></td>
     <td class="p5px  <?=$actionMode;?>  font11"><?=$dataSection->getArticleSectionMetaDescription();?></td>
     <td class="txA_c  <?=$actionMode;?>  w60 font11"><?=$dataSection->getArticleSectionVisibility();?></td>
     <td class="txA_c">
      <a href="<?=$pathAdminSlash . $fileSystem_SECTION;?>/editSection.php?sid=<?=$dataRes['sid'];?>" class="sbtn"><div class="edit" data-tooltiptop="Edit"></div></a>
      <?php
      if (count($dataSection->getArticles()) == 0 && count($dataSection->getSubSections()) == 0) {
       ?>
       <div id="saction_<?=$dataRes['sid'];?>" class="stogglearrowProdOn arrowListS">
        <div class="sactionbox txA_l">
         <div class="aBtWrapp cp" id="delSection<?=$dataRes['sid'];?>" data-checksum="<?=encrypt_id(intval($dataRes['sid']));?>" data-returnsid="<?=$dataRes['id_parent'];?>">
          <div class="acbtn"><div class="delete"></div></div><div class="acbtHead">Delete</div>
         </div>
        </div>
       </div>
      <?php } ?>
     </td>
    </tr>
   <?php } ?>
			<tr>
				<td colspan="6">
					<div class="whitecanvas w98pcent fl_r p5px">
						<div class="head_tb_sub fl_l">SubSections</div>
						<a class="bbtn fl_r" href="<?=$pathAdminSlash . $fileSystem_SECTION;?>/editSection.php?parentid=<?=$dataRes['sid'];?>"><div class="addtxt">New Section</div></a>
      <?php if (count($dataSection->getSubSections()) > 1) { ?>
       <a class="bbtn fl_r" href="<?=$pathAdminSlash . $fileSystem_SECTION;?>/sortSections.php?sid=<?=$dataRes['sid'];?>"><div class="reorder">Sort/Reorder</div></a>
      <?php } ?>
      <?php if (count($dataSection->getSubSections()) > 0) { ?>
       <table class="w100pcent mainStructureTb">
        <tr class="th_bckgcol">
         <th colspan="2">Article Section Name</th>
         <th>Meta Title</th>
         <th>Meta Description</th>
         <th>Visible</th>
         <th>No of Subsections</th>
         <th>No of Articles</th>
         <th>Action</th>
        </tr>
        <?php
        foreach ($dataSection->getSubSections() as $m => $t) {
         $cntSubSections = count(getDependantforParentID($t["id_sec"], $sqlQuery["articles_sections"]." WHERE id_parent={?} ORDER BY position, id_sec ASC;"));
         $cntArticles = count(getArticlesforSecID($t["id_sec"]));
         $img = checkIfFileExists($pathToShopimages . $fileUploadSetting["articlessections"]["subfolders"]["thumbnails"]["path"], $t["image"], "placeholder.jpg");
									$data_link = '';
									$actionMode = '';									
									if (empty($_REQUEST['cmd2'])) {
										$data_link = 'data-link="' . $pathAdminSlash . $fileSystem_SECTION . '/view.php?sid=' . $t["id_sec"] . '"';
										$actionMode = "openSection";
									} 									
         ?>
         <tr class="srec cp" id="srec_<?=$t["id_sec"];?>" <?=$data_link;?>>
          <td class="p5px  <?=$actionMode;?> "><img class="img50" src="<?=$img["fullPath"];?>"></td>
          <td class="p5px  <?=$actionMode;?>  w400px font14"><?=$t["name"];?></td>
          <td class="p5px  <?=$actionMode;?>  font11"><?=$t["metaTitle"];?></td>
          <td class="p5px  <?=$actionMode;?>  font11"><?=$t["metaDescription"];?></td>
          <td class="txA_c  <?=$actionMode;?>  w60 font11"><?=$t["visible"];?></td>
          <td class="txA_c  <?=$actionMode;?>  w60 font11"><div class="tbnumber w50pcent txA_r p5px_r"><?=$cntSubSections;?></div></td>
          <td class="txA_c  <?=$actionMode;?>  w60 font11"><div class="tbnumber w50pcent txA_r p5px_r"><?=$cntArticles;?></div></td>
          <td class="txA_c">
           <a href="<?=$pathAdminSlash . $fileSystem_SECTION;?>/editSection.php?sid=<?=$t["id_sec"];?>" class="sbtn"><div class="edit" data-tooltiptop="Edit"></div></a>
           <div id="action_<?=$t["id_sec"];?>" class="stogglearrowProdOn arrowListS">
            <div class="actionbox txA_l">
             <div class="aBtWrapp cp" id="delSection<?=$t["id_sec"];?>" data-checksum="<?=encrypt_id(intval($t["id_sec"]));?>" data-returnsid="<?=$dataRes['sid'];?>" data-fileSystem="<?=$fileSystem_ITEM;?>">
              <div class="acbtn"><div class="delete" data-tooltiptop="Delete"></div></div><div class="acbtHead">Delete</div>
             </div>
            </div>
           </div>           
          </td>
         </tr>
        <?php } ?>
       </table>
      <?php } ?>
					</div>
     <?= showArticles($dataSection->getArticles(), $sid);?>
				</td>
			</tr>
		</table>
	</div>
</div>
<div class="mainCanvasBottom">
 <form id="actionForm" method="POST">
  <input name="fileUploadSettingId[img]" id="fileUploadSettingId_img" value="<?=$fileSystem_SECTION;?>" type="hidden">
  <input name="fileSystem" id="fileSystem" value="<?=$fileSystem_SECTION;?>" type="hidden">
  <input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
  <input type="hidden" name="returnURL" value="<?=$returnURL;?>">
 </form>
</div>

<?php

function showArticles($array, $sid, $sort = true) {
 global $pathAdminSlash, $prefix, $pathToShopimages, $fileUploadSetting, $fileSystem_ITEM,$fileSystem_SECTION;
 ?>
 <div class="whitecanvas w98pcent fl_r p5px">
  <div class="head_tb_sub fl_l">Articles</div>
  <a class="bbtn fl_r" href="<?=$pathAdminSlash . $fileSystem_ITEM;?>/editItem.php?sid=<?=$sid;?>"><div class="addtxt">New <?=$prefix;?></div></a>
  <?php if (count($array) > 1) { ?>
   <?php if ($sort) { ?><a class="bbtn fl_r" href="<?=$pathAdminSlash . $fileSystem_ITEM;?>/sortItems.php?sid=<?=$sid;?>"><div class="reorder">Sort/Reorder</div></a><?php } ?>
  <?php } ?>
  <?php if (count($array) > 0) { ?>
   <table class="w100pcent sub_tb">
    <tr class="th_bckgcol">
     <th colspan="2">Title</th>
     <th>Meta Title</th>
     <th>Meta Description</th>
     <th>Date</th>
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
     $img = checkIfFileExists($pathToShopimages . $fileUploadSetting["articles"]["subfolders"]["thumbnails"]["path"], $t["image"], "placeholder.jpg");
     ?>
     <tr class="cp rec" id="rec_<?=$t["id_item"];?>" <?=$data_link;?> data-tooltipFlat="Click on record to Edit">
      <td class="p5px  <?=$actionMode;?> "><img class="img50" src="<?=$img["fullPath"];?>"></td>
      <td class="p5px w400px font14  <?=$actionMode;?> "><div class="iconArticle fl_l"></div><a href="<?=$pathAdminSlash . $fileSystem_ITEM;?>/editItem.php?sid=<?=$sid;?>&id_item=<?=$t["id_item"];?>"><?=$t["name"];?></a></td>
      <td class="p5px font11  <?=$actionMode;?> "><?=$t["metaTitle"];?></td>
      <td class="p5px font11  <?=$actionMode;?> "><?=$t["metaDescription"];?></td>
      <td class="txA_c font11  <?=$actionMode;?> "><?=$t["date"];?></td>
      <td class="txA_c w60 font11  <?=$actionMode;?> "><?=$t["visible"];?></td>
      <td class="txA_c w74">
       <a href="<?=$pathAdminSlash . $fileSystem_ITEM;?>/editItem.php?sid=<?=$sid;?>&id_item=<?=$t["id_item"];?>" class="sbtn"><div class="edit" data-tooltiptop="Edit"></div></a>
       <div id="action_<?=$t["id_item"];?>" class="stogglearrowProdOn arrowListS">
        <div class="actionbox txA_l">
         <div class="aBtWrapp cp" id="removeItem<?=$sid . "_" . $t["id_item"];?>" data-fileSystem="<?=$fileSystem_SECTION;?>">
          <div class="acbtn"><div  class="remove" data-tooltiptop="Remove from Category"></div></div><div class="acbtHead">Remove</div>
         </div>
         <div class="aBtWrapp cp" id="deleteItem<?=$t["id_item"];?>" data-checksum="<?=encrypt_id(intval($t["id_item"]));?>" data-returnsid="<?=$sid;?>" data-fileSystem="<?=$fileSystem_ITEM;?>">
          <div class="acbtn"><div class="delete" data-tooltiptop="Delete"></div></div><div class="acbtHead">Delete</div>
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
