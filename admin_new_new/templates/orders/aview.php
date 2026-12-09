<?php
$prefixSearch="Order";
$prefix="ARCHIVED Order";
$fileSystem_ITEM="orders";

$exportChkBoxs=true;
$buttons=["view","edit","duplicate","payLink"];
$req_uri=strtok($_SERVER["REQUEST_URI"], '?');
$ret_page="aview.php";
$allGeneralData=getReviewSettings();
//printR($allGeneralData);

$returnURL=$pathAdminSlash.$fileSystem_ITEM."/aview.php";
$refid="A";
$recordsPerPage=15;
$page=1;
if(!empty($_REQUEST['page'])){$page=$_REQUEST['page'];}
$offset=($page-1)*$recordsPerPage;
$pageprev=$page-1;
$pagenext=$page+1;

$skey=@$_REQUEST['skey'];
if(!empty($skey))
{
	$where=[];
	$skeys=explode(" ",$skey);
	foreach($skeys as $val)
	{
		if(!empty($val)){$where[]="CONCAT_WS(' ', id_invoice, name,companyname,email,phone) LIKE '%$val%'";}
	}
	$wheresql= implode(" or ", $where)." and optCanDelete!='N'";
 $sql=$sqlQuery["orders"]." WHERE $wheresql order by date desc,companyname asc";
	$headerLine=$prefixSearch." Search";
	$headerLine2="<div class=\"font15\">Results for: <u>".$skey."</u></div>";
}
else
{
	//$ordersCount=countRecords("orders_headers","(process='N' or pay='N' or delivered='N') and optCanDelete!='N'");
	//$pageMax=ceil($ordersCount/$recordsPerPage);

 //$sql=$sqlQuery["orders"]." where ((process='Y' and pay='Y' and delivered='Y')||(`date` >= UNIX_TIMESTAMP(NOW() - INTERVAL 60 DAY))) and optCanDelete!='N' order by date desc,id_invoice desc";
 $sql = $sqlQuery["orders"] . " WHERE ((process='Y' AND pay='Y' AND delivered='Y') OR (`date` < UNIX_TIMESTAMP(NOW() - INTERVAL 60 DAY))) AND optCanDelete!='N' ORDER BY `date` DESC, id_invoice DESC";
	$headerLine=$prefix."s' List";
	$headerLine2="";	
}
$allRecords=getAllRecords($sql);
$recordsCount=count($allRecords);
$pageMax=ceil($recordsCount/$recordsPerPage);
$sliceRecords= array_slice($allRecords, $offset,$recordsPerPage);
include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/orderslist.php');
?>

<div class="mainCanvasBottom">
	<div class="naviBottom">
		<div class="pagination">
			<div class="totalcount font14">Total records: <?=$recordsCount;?></div>
			<?php if($page>1){?><a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/aview.php?page=1&skey=<?=@$skey;?>"><div class="page_first" data-tooltiptop="First Page"></div></a><?php } ?>
			<?php if($page>1){?><a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/aview.php?page=<?=$pageprev;?>&skey=<?=@$skey;?>"><div class="page_prev" data-tooltiptop="Previous Page"></div></a><?php } ?>
			<?php if($pageMax>0){?><div class="pageinfo font14">Page <?=$page;?> of <?=$pageMax;?></div><?php } ?>
			<?php if($page<$pageMax){?><a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/aview.php?page=<?=$pagenext;?>&skey=<?=@$skey;?>"><div class="page_next" data-tooltiptop="Next Page"></div></a><?php } ?>
			<?php if($page<$pageMax){?><a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/aview.php?page=<?=$pageMax;?>&skey=<?=@$skey;?>"><div class="page_last" data-tooltiptop="Last Page"></div></a><?php } ?>
		</div>
		<form id="actionForm" method="POST">
			<div class="searchBox">
				<input name="skey" class="skey formInput font14 w250" type="text" value="<?=@$skey;?>">
				<div class="ic_removesearchkey" data-tooltiptop="Clear search term"></div><div class="ic_search" data-tooltiptop="Search"></div>
				<input name="page" type="hidden" value="<?=$page;?>">
				<input id="cmd" name="cmd" type="hidden" value="search">
			</div>	
			<input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
			<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
			<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
			<input id="returnURL" type="hidden" name="returnURL" value="<?=$returnURL;?>">	
		</form>	
	</div>	
</div>