<?php
$prefix="FAQ";
$fileSystem_ITEM="faq";
$fileSystem_SECTION="faqsections";

$id_item = isset($_REQUEST['id_item']) ? intval($_REQUEST['id_item']) : 0;
$sid     = isset($_REQUEST['sid']) ? intval($_REQUEST['sid']) : 1;

$dataSection=new FAQSection($sid);
$dataRes['id_parent']=$dataSection->getFAQSectionParent();
$dataRes['sid']=$dataSection->getFAQSectionId();

if(!empty($dataRes['sid'])){$urlTail='sid='.$sid;}
$returnURL=$pathAdminSlash.$fileSystem_SECTION.'/view.php';

$breadCrumb=[];
$req_uri=strtok($_SERVER["REQUEST_URI"], '?');
foreach($dataSection->getTrail() as $m=>$t)
{
	$breadCrumb[]='<a href="'.$path.$req_uri.'?sid='.$t["id_sec"].'">'.$t["name"].'</a>';
}
$breadCrumbTxt=	implode("",	$breadCrumb);
?>

<div class="view_canvas">
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$prefix;?> Section Structure</div></div>
	<div class="breadcrumb"><?=$breadCrumbTxt;?></div>
	<div class="mainStructureView">
		<table class="w100pcent cb mainStructureTb">
			<?php 
			if($sid>1){
				$imgS=checkIfFileExists($pathToShopimages.$fileUploadSetting["faqsections"]["subfolders"]["normal"]["path"],$dataSection->getFAQSectionImage(),"placeholder.jpg");
				$data_link = '';
				$actionMode = '';
				if (empty($_REQUEST['cmd2'])) {
					$data_link = 'data-link="' . $pathAdminSlash . $fileSystem_SECTION . '/editSection.php?sid=' . $dataRes['sid'] . '"';
					$actionMode = "editSection";
				} 					
			?>
			<tr class="th_bckgcol">
				<th colspan="2"><?=$prefix;?> Section Name</th>
				<th>Description</th>
				<th>Visible</th>
				<th>Action</th>
			</tr>
			<tr class="cp srec" id="srec_<?=$dataRes['sid'];?>" <?=$data_link;?> data-tooltipFlat="Click on record to Edit">
				<td class="p5px  <?=$actionMode;?>  w60 txA_c"><img class="imgmax50" src="<?=$imgS["fullPath"];?>"></td>
				<td class="p5px  <?=$actionMode;?>  w250 font14"><a href="<?=$pathAdminSlash.$fileSystem_SECTION;?>/editSection.php?sid=<?=$dataRes['sid'];?>"><?=$dataSection->getFAQSectionTitle();?></a></td>
				<td class="p5px  <?=$actionMode;?>  w50pcent font13"><?=nl2br($dataSection->getFAQSectionDescription());?></td>
				<td class="txA_c  <?=$actionMode;?>  w60 font11"><?=$dataSection->getFAQSectionVisibility();?></td>
				<td class="txA_c">
					<a href="<?=$pathAdminSlash.$fileSystem_SECTION;?>/editSection.php?sid=<?=$dataRes['sid'];?>" class="sbtn"><div class="edit" data-tooltiptop="Edit"></div></a>
					<?php if(count($dataSection->getItems())==0 && count($dataSection->getFAQSubSections())==0)
						{ ?><div class="sbtn"><div id="delSection<?=$dataRes['sid'];?>" data-checksum="<?=encrypt_id(intval($dataRes['sid']));?>" data-returnsid="<?=$dataRes['id_parent'];?>" class="delete" data-tooltiptop="Delete"></div></div><?php } ?>								
				</td>
			</tr>
			<?php } ?>
			<tr>
				<td colspan="5">
					<div class="whitecanvas w98pcent fl_r p5px">
						<div class="head_tb_sub fl_l">SubSections</div>
						<a class="bbtn fl_r" href="<?=$pathAdminSlash.$fileSystem_SECTION;?>/editSection.php?parentid=<?=$dataRes['sid'];?>"><div class="addtxt">New Section</div></a>
						<?php if(count($dataSection->getFAQSubSections())>1){ ?>
						<a class="bbtn fl_r" href="<?=$pathAdminSlash.$fileSystem_SECTION;?>/sortSections.php?sid=<?=$dataRes['sid'];?>"><div class="reorder">Sort/Reorder</div></a>
						<?php } ?>
						<?php if(count($dataSection->getFAQSubSections())>0){ ?>
						<table class="w100pcent cb mainStructureTb">
							<tr class="th_bckgcol">
								<th colspan="2">FAQ Section Name</th>
								<th>Description</th>
								<th>Visible</th>
								<th>No of Subsections</th>
								<th>No&nbsp;of FAQs</th>
								<th>Action</th>
							</tr>
							<?php
							foreach($dataSection->getFAQSubSections() as $m => $t){
								$cntSubSections=count(getDependantforParentID($t["id_sec"],"SELECT id_sec,id_parent,name,visible,image,description FROM faq_sections WHERE id_parent={?} ORDER BY position, id_sec ASC;"));
								$cntArticles=count(getFAQforSecID($t["id_sec"]));
								$img=checkIfFileExists($pathToShopimages.$fileUploadSetting["faqsections"]["subfolders"]["normal"]["path"],$t["image"],"placeholder.jpg");
								$data_link = '';
								$actionMode = '';									
								if (empty($_REQUEST['cmd2'])) {
									$data_link = 'data-link="' . $pathAdminSlash . $fileSystem_SECTION . '/view.php?sid=' . $t["id_sec"] . '"';
									$actionMode = "openSection";
								} 								
							?>
							<tr class="srec cp" id="srec_<?=$t["id_sec"];?>" <?=$data_link;?>>
								<td class="p5px  <?=$actionMode;?>  txA_c w50"><img class="imgmax50" src="<?=$img["fullPath"];?>"></td>
								<td class="p5px  <?=$actionMode;?>  w250 font14"><?=$t["name"];?></td>
								<td class="txA_l  <?=$actionMode;?>  p5px font13"><?=nl2br($t["description"]);?></td>
								<td class="txA_c  <?=$actionMode;?>  w60 font11"><?=$t["visible"];?></td>
								<td class="txA_c  <?=$actionMode;?>  w60 font11"><div class="tbnumber w50pcent txA_r p5px_r"><?=$cntSubSections;?></div></td>
								<td class="txA_c  <?=$actionMode;?>  w60 font11"><div class="tbnumber w50pcent txA_r p5px_r"><?=$cntArticles;?></div></td>
								<td class="txA_c">
									<a href="<?=$pathAdminSlash.$fileSystem_SECTION;?>/editSection.php?sid=<?=$t["id_sec"];?>" class="sbtn"><div class="edit" data-tooltiptop="Edit"></div></a>
									<?php if($cntSubSections==0 && $cntArticles==0){ 
         ?>
         <div id="saction_<?=$t["id_sec"];?>" class="stogglearrowProdOn arrowListS">
          <div class="sactionbox txA_l">
           <div class="aBtWrapp cp" id="delSection<?=$t["id_sec"];?>" data-checksum="<?=encrypt_id(intval($t["id_sec"]));?>" data-returnsid="<?=$dataRes['id_parent'];?>">
            <div class="acbtn"><div class="delete"></div></div><div class="acbtHead">Delete</div>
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
					<?=showItems($dataSection->getItems(),$sid);?>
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
function showItems($array,$sid,$sort=true)
{
	global $pathAdminSlash,$prefix,$pathToShopimages,$fileUploadSetting,$fileSystem_ITEM;
?>
<div class="whitecanvas w98pcent fl_r p5px">
	<div class="head_tb_sub fl_l">FAQ Entries</div>
	<a class="bbtn fl_r" href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php?sid=<?=$sid;?>"><div class="addtxt">New <?=$prefix;?></div></a>
	<?php if(count($array)>1){ ?>
	<?php if($sort){?><a class="bbtn fl_r" href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/sortItems.php?sid=<?=$sid;?>"><div class="reorder">Sort/Reorder</div></a><?php } ?>
	<?php } ?>
	<?php if(count($array)>0){ ?>
	<table class="w100pcent sub_tb">
		<tr class="th_bckgcol">
			<th colspan="2">Question</th>
			<th>Answer</th>
			<th>Visible</th>
			<th>Action</th>
		</tr>
		<?php
		foreach($array as $m => $t)
		{
			$data_link = '';
			$actionMode = '';
			if (empty($_REQUEST['cmd2'])) {
				$data_link = 'data-link="' . $pathAdminSlash . $fileSystem_ITEM . '/editItem.php?id_item=' . $t['id_item'] . '"';
				$actionMode = "editItem";
			} 					
			$img=checkIfFileExists($pathToShopimages.$fileUploadSetting["faq"]["subfolders"]["normal"]["path"],$t["image"],"placeholder.jpg");
		?>
		<tr class="cp rec" id="rec_<?=$t["id_item"];?>" <?=$data_link;?> data-tooltipFlat="Click on record to Edit">
			<td class="p5px  <?=$actionMode;?>  w60"><img class="img50" src="<?=$img["fullPath"];?>"></td>
			<td class="p5px  <?=$actionMode;?>  w400px font13"><a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php?sid=<?=$sid;?>&id_item=<?=$t["id_item"];?>"><?=$t["question"];?></a></td>
			<td class="p5px  <?=$actionMode;?>  txA_l font11"><?=$t["answer"];?></td>
			<td class="txA_c  <?=$actionMode;?>  w60 font11"><?=$t["visible"];?></td>
			<td class="txA_c w74">
				<a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php?sid=<?=$sid;?>&id_item=<?=$t["id_item"];?>" class="sbtn"><div class="edit" data-tooltiptop="Edit"></div></a>
    <div id="action_<?=$t["id_item"];?>" class="stogglearrowProdOn arrowListS">
     <div class="actionbox txA_l">
      <div class="aBtWrapp cp" id="deleteItem<?=$t["id_item"];?>" data-checksum="<?=encrypt_id(intval($t["id_item"]));?>" data-returnsid="0" data-fileSystem="<?=$fileSystem_ITEM;?>">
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
?>
	