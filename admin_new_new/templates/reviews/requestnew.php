<?php
$buttons=["edit","reqReview"];
$req_uri=strtok($_SERVER["REQUEST_URI"], '?');

$prefix="Order";
$fileSystem_ITEM="reviews";
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/requests.php";
$recordsPerPage=15;
$page=1;
if(!empty($_REQUEST['page'])){$page=$_REQUEST['page'];}
$offset=($page-1)*$recordsPerPage;
$pageprev=$page-1;
$pagenext=$page+1;


$sql="SELECT oh.id_item,r.orderID,r.status,oh.date,oh.customer_add_info,
oh.priceTotalNet,oh.deliveryCost,oh.vat,oh.totalToPay,
oh.title,oh.forename,oh.surname,
oh.customerID,oh.accType,
oh.address,oh.address2,oh.city,oh.country,oh.postcode,
oh.daddress,oh.daddress2,oh.dcity,oh.dcountry,oh.dpostcode,
oh.companyname,oh.email,oh.phone,
oh.pay,oh.gateway_code,oh.delivered,oh.deliveryDate,oh.reviewPromptDate,oh.noteAdmin,oh.process,oh.processDate,oh.order_origin from orders_headers as oh 
left join reviews  as r on r.orderID=oh.id_item 

where r.orderID is null 
and oh.delivered='Y' and oh.deliveryDate!='' 

and oh.deliveryDate>='".$datesReqRev["stopRequestBeforeOrOn"]."'
and (
 (oh.deliveryDate<='".$datesReqRev["firstRequestAfterOrOn"]."' and oh.reviewPromptDate='')
 || 
 (oh.reviewPromptDate!='' and oh.reviewPromptDate<='".$datesReqRev["nextRequestAfterOrOn"]."')
)

order by oh.date desc,oh.id_item desc";
$headerLine="Request Review";
$headerLine2="";	

$allRecords=getAllRecords($sql);
$recordsCount=count($allRecords);
if($recordsCount>1){$returnURL=$pathAdminSlash.$fileSystem_ITEM."/requestnew.php";}
$pageMax=ceil($recordsCount/$recordsPerPage);
$sliceRecords= array_slice($allRecords, $offset,$recordsPerPage);
$fileSystem_ITEM="orders";
include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/orderslist.php');
$fileSystem_ITEM="reviews";
?>

<div class="mainCanvasBottom">
	<div class="naviBottom">
		<div class="pagination">
			<div class="totalcount font14">Total records: <?=$recordsCount;?></div>
			<?php if($page>1){?><a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/view.php?page=1&skey=<?=@$skey;?>"><div class="page_first"></div></a><?php } ?>
			<?php if($page>1){?><a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/view.php?page=<?=$pageprev;?>&skey=<?=@$skey;?>"><div class="page_prev"></div></a><?php } ?>
			<?php if($pageMax>0){?><div class="pageinfo font14">Page <?=$page;?> of <?=$pageMax;?></div><?php } ?>
			<?php if($page<$pageMax){?><a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/view.php?page=<?=$pagenext;?>&skey=<?=@$skey;?>"><div class="page_next"></div></a><?php } ?>
			<?php if($page<$pageMax){?><a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/view.php?page=<?=$pageMax;?>&skey=<?=@$skey;?>"><div class="page_last"></div></a><?php } ?>
		</div>
		<form id="actionForm" method="POST">

			<input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
			<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
			<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
			<input id="returnURL" type="hidden" name="returnURL" value="<?=$returnURL;?>">	
		</form>	
	</div>	
</div>