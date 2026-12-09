<?php
$fileSystem_ITEM = 'products';
$prefix = 'Product';

$btedit = true;
$returnURL = $pathAdminSlash . $fileSystem_ITEM . '/abcview.php';
if (!empty($_REQUEST['cmd2'])) {
	$fileSystem_ITEM = 'o/products';
	$returnURL = $pathAdminSlash . $fileSystem_ITEM . '/abcview.php';
	$createOrderURL = $pathAdminSlash . $fileSystem_ITEM . '/orderprocess.php';
	$btedit = false;
}
$page = 1;
$headerLine = '';
$headerLine2 = '';
if (!empty($_REQUEST['page'])) {
	$page = $_REQUEST['page'];
}
$recordsPerPage = 20;
$offset = ($page - 1) * $recordsPerPage;
$pageprev = $page - 1;
$pagenext = $page + 1;
$skey = @$_REQUEST['skey'];
if (!empty($skey)) {
	$where = [];
	$skeys = explode(' ', $skey);
	foreach ($skeys as $val) {
		if (!empty($val)) {
			$where[] = "CONCAT_WS(' ', code, name) LIKE '%$val%'";
		}
	}
	$wheresql = implode(' or ', $where);
	$sql = $sqlQuery["productsSmall"]." WHERE $wheresql order by code asc";

	$headerLine = $prefix . ' Search';
	$headerLine2 = '<div class="font15">Results for: <u>' . $skey . '</u></div>';
} else {
	$sql = $sqlQuery["productsSmall"]." order by code asc";

	// echo $sql;
	$headerLine = 'ABC ' . $prefix . "s' List";
	$headerLine2 = '';
}
$allRecords = getAllRecords($sql);
// printR($allRecords);
$recordsCount = count($allRecords);
$pageMax = ceil($recordsCount / $recordsPerPage);
$pageMaxAfterDel = ceil(($recordsCount - 1) / $recordsPerPage);
$sliceRecords = array_slice($allRecords, $offset, $recordsPerPage);
?>
<div class="view_canvas">
	<div class="viev_canvasTopDiv">
		<div class="viev_canvas_Header">ABC <?=$prefix;?>s' List</div>
		<?php 
		if ($btedit) 
		{
		?><a class="bbtnTop" href="<?=$pathAdminSlash . $fileSystem_ITEM;?>/editItem.php?returnURL=articles/abcview.php">
					<div class="addtxt">New <?=$prefix;?></div>
				</a>
		<?php 
		}
		?>
	</div>
	<div class="mainStructureView">
		<?php
		if (count($sliceRecords) > 0) {
		?>
			<table class="w100pcent">
				<tr class="th_bckgcol">
					<?php /*<th><input type="checkbox" id="allProducts" name="allProducts" value="ALL"></th>*/?>
					<th>ID</th>
					<th colspan="2">Title</th>
					<th>Code</th>
					<th>Meta Title</th>
					<th>Meta Description</th>
					<th>Visible</th>
					<th>Posted to No of Sections</th>
					<?php if($btedit){ ?><th>Action</th><?php } ?>
				</tr>
				<?php
				foreach ($sliceRecords as $m => $t) {
					$idrec = '';
					if (!empty($_REQUEST['cmd2'])) {
						$idrec = ' id="pid_' . $t['id_item'] . '"';
					}

					// printR($t);
					$img = checkIfFileExists($pathToShopimages . $fileUploadSetting['products']['subfolders']['thumbnails']['path'], $t['image'], 'placeholder.jpg');
					$sqlSectionExists = 'select id_sec from products_tree where id_item=' . $t['id_item'];
					$SectionExists = getAllRecords($sqlSectionExists);
					$data_link = '';
					$actionMode = '';
					if (empty($_REQUEST['cmd2'])) {
						$data_link = 'data-link="' . $pathAdminSlash . $fileSystem_ITEM . '/editItem.php?id_item=' . $t['id_item'] . '"';
						$actionMode = "editItem";
					} 
					?>
					<tr class="cp rec" <?=$idrec;?> id="rec_<?=$t["id_item"];?>" <?=$data_link;?> data-tooltipFlat="Click on record to Edit">
						<?php /*<td class="txA_c"><input type="checkbox" id="oneProduct_<?=$t['id_item'];?>" name="oneProduct[<?=$t['id_item'];?>]" value="<?=$t['id_item'];?>"></td>*/?>
						<td class="txA_c  <?=$actionMode;?>  font11"><?=$t['id_item'];?></td>
						<td class="p5px"><img class="img50" src="<?=$img['fullPath'];?>"></td>
						<td class="p5px  <?=$actionMode;?>  w400px font14">
							<div class="fl_l"></div>
							<?=$t['name'];?>
						</td>
						<td class="txA_c  <?=$actionMode;?>  font11"><?=$t['code'];?></td>
						<td class="p5px  <?=$actionMode;?>  font11"><?=$t['metaTitle'];?></td>
						<td class="p5px  <?=$actionMode;?>  font11"><?=$t['metaDescription'];?></td>
						<td class="txA_c  <?=$actionMode;?>  w60 font11"><?=$t['visible'];?></td>
						<td class="txA_c  <?=$actionMode;?>  w60 font11"><?= count($SectionExists);?></td>
						<?php 
						if($btedit){ ?>
							<td class="txA_c">
								<a href="<?=$pathAdminSlash . $fileSystem_ITEM;?>/editItem.php?id_item=<?=$t['id_item'];?>" class="sbtn">
									<div class="edit" data-tooltiptop="Edit"></div>
								</a>
								<div id="action_<?=$t['id_item'];?>" class="stogglearrowProdOn arrowListS">
									<div class="actionbox txA_l">
										<div class="aBtWrapp cp" id="deleteItem<?=$t['id_item'];?>" data-checksum="<?=encrypt_id(intval($t["id_item"]));?>" data-returnsid="0" data-fileSystem="<?=$fileSystem_ITEM;?>">
											<div class="acbtn">
												<div class="delete"></div>
											</div>
											<div class="acbtHead">Delete</div>
										</div>
									</div>
								</div>
							</td>
						<?php } ?>
					</tr>
				<?php
				}
				?>
			</table>
		<?php
		} else {
		?>
			<div class="norec">No records to display</div>
		<?php
		}
		?>
	</div>
</div>
<div class="mainCanvasBottom">
	<div class="naviBottom">
		<div class="pagination">
			<div class="totalcount font14">Total records: <?=$recordsCount;?></div>
			<?php if($page>1){ ?><a href="<?=$pathAdminSlash . $fileSystem_ITEM;?>/abcview.php?page=1&skey=<?= @$skey;?>"><div class="page_first" data-tooltiptop="First Page"></div></a><?php } ?>
			<?php if($page>1){ ?><a href="<?=$pathAdminSlash . $fileSystem_ITEM;?>/abcview.php?page=<?=$pageprev;?>&skey=<?= @$skey;?>"><div class="page_prev" data-tooltiptop="Previous Page"></div></a><?php } ?>
			<?php if ($pageMax > 0) { ?><div class="pageinfo font14">Page <?=$page;?> of <?=$pageMax;?></div><?php } ?>
			<?php if ($page < $pageMax) { ?><a href="<?=$pathAdminSlash . $fileSystem_ITEM;?>/abcview.php?page=<?=$pagenext;?>&skey=<?= @$skey;?>"><div class="page_next" data-tooltiptop="Next Page"></div></a><?php } ?>
			<?php if ($page < $pageMax) { ?><a href="<?=$pathAdminSlash . $fileSystem_ITEM;?>/abcview.php?page=<?=$pageMax;?>&skey=<?= @$skey;?>"><div class="page_last" data-tooltiptop="Last Page"></div></a><?php } ?>
		</div>
		<form id="actionForm" method="POST">
			<div class="searchBox">
				<input name="skey" class="skey formInput font14 w250" type="text" value="<?= @$skey;?>">
				<div class="ic_removesearchkey" data-tooltiptop="Clear search term"></div>
				<div class="ic_search" data-tooltiptop="Search"></div>
				<input name="page" type="hidden" value="<?=$page;?>">
				<input name="prodCnt" type="hidden" value="<?=$recordsCount;?>">
				<input id="cmd" name="cmd" type="hidden" value="search">
			</div>
			<input name="fileUploadSettingId[img]" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
			<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
			<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
			<input id="returnURL" type="hidden" name="returnURL" value="<?=$returnURL;?>">
			<input id="createOrderURL" type="hidden" name="createOrderURL" value="<?=$createOrderURL;?>">
		</form>
	</div>
</div>