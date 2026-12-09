<?php
$access[$_SESSION['adminuser']['userType']]["Customers"]["open"]="Y";
$prefix="Customer";
$fileSystem_ITEM="customers";	
$btedit=true;
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/abcview.php";
if(!empty($_REQUEST["cmd2"]))
{
 $returnURL=$pathAdminSlash.'o/'.$fileSystem_ITEM."/abcview.php";
 $btedit=false;
 $fileSystem_ITEM="o/customers";	
}

$page=1;
$headerLine="";
$headerLine2="";
if(!empty($_REQUEST['page'])){$page=$_REQUEST['page'];}
$recordsPerPage=20;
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
		if(!empty($val)){$where[]="CONCAT_WS(' ', accType, accNrKevin, forename, surname, telephone,email,company,date) LIKE '%$val%'";}
	}
	$wheresql= implode(" or ", $where);

	$sql="SELECT * FROM customers WHERE $wheresql order by date desc,company asc";
	$headerLine=$prefix." Search";
	$headerLine2="<div class=\"font15\">Results for: <u>".$skey."</u></div>";
	
}
else
{

	$sql="select id_item,accType,discountPCent,accNrKevin,title,forename,surname,postcode,telephone,email,company,date from customers order by date desc,company asc";
	$headerLine="ABC ".$prefix."s' List";
	$headerLine2="";
}
$allRecords=getAllRecords($sql);
$recordsCount=count($allRecords);
$pageMax=ceil($recordsCount/$recordsPerPage);
$sliceRecords= array_slice($allRecords, $offset,$recordsPerPage);
?>
<div class="view_canvas">
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headerLine;?></div><a class="bbtnTop" href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php?page=<?=$page;?>"><div class="addtxt">New <?=$prefix;?></div></a></div>
	<?=$headerLine2;?>
	<div class="mainStructureView">
	<?php if(count($sliceRecords)>0)
 {
 ?>
	<table class="w100pcent">
		<tr class="th_bckgcol">
			<th>Company</th>
			<th><?=$prefix;?> Name</th>
			<th><?=$prefix;?> Type</th>
			<th><?=$prefix;?> KevID</th>
			<th>Discount %</th>
			<th>Phone</th>
			<th>Email</th>
			<th>Reg. Date</th>
			<?php if($btedit){?>
   <th>Action</th>
   <?php } ?>
		</tr>
		<?php
		foreach($sliceRecords as $m => $t)
		{
   $idrec="";
			$data_link = '';
			$actionMode = '';
			if (empty($_REQUEST['cmd2'])) {
				$data_link = 'data-link="' . $pathAdminSlash . $fileSystem_ITEM . '/editItem.php?id_item=' . $t['id_item'] . '"';
				$actionMode = "editItem";
				$idrec=' id="rec_'.$t["id_item"].'"';
			}					
			else{$idrec=' id="cid_'.$t["id_item"].'"';}
		?>
		<tr class="cp rec"<?=$idrec;?> <?=$data_link;?> data-tooltipFlat="Click on record to Edit">
			<td class="p5px  <?=$actionMode;?>  font12"><?=$t["company"];?></td>
			<td class="p5px  <?=$actionMode;?>  w400px font12"><?=$t["title"].' '.$t["forename"].' '.$t["surname"];?></td>
			<td class="txA_c  <?=$actionMode;?>  w60 txA_c font11"><?=$t["accType"];?></td>
			<td class="p5px  <?=$actionMode;?>  w60 txA_c font12"><?=$t["accNrKevin"];?></td>
			<td class="p5px  <?=$actionMode;?>  w60 txA_r font12"><?=$t["discountPCent"];?></td>
			<td class="p5px  <?=$actionMode;?>  w100 txA_l font11"><?=$t["telephone"];?></td>
			<td class="p5px  <?=$actionMode;?>  w60 txA_l font12"><?=$t["email"];?></td>
			<td class="p5px  <?=$actionMode;?>  w120 txA_c font11"><?=$t["date"];?></td>
   <?php if($btedit){?>
			<td class="w100 txA_c">
					<a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php?id_item=<?=$t["id_item"];?>" class="sbtn"><div class="edit" data-tooltiptop="Edit"></div></a>
					<?php
					$sqlOrderExists="select id_item from orders_headers where customerID=".$t["id_item"];
					$OrderExists=getAllRecords($sqlOrderExists);
					if(count($OrderExists)==0){?><div class="sbtn"><div id="deleteItem<?=$t["id_item"];?>"data-checksum="<?=encrypt_id(intval($t["id_item"]));?>" data-returnsid="0" data-tooltiptop="Delete" class="delete" ></div></div><?php } ?>	
     <div class="sbtn"><div id="createOrder_<?=$t["id_item"];?>" class="createorder" data-tooltiptop="Create Order"></div></div>
			</td>	
   <?php } ?>
		</tr>
		<?php
		}
		?>				
	</table>
	<?php
	}
 else
 {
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
			<?php if($page>1){?><a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/abcview.php?page=1&skey=<?=@$skey;?>"><div class="page_first" data-tooltiptop="First Page"></div></a><?php } ?>
			<?php if($page>1){?><a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/abcview.php?page=<?=$pageprev;?>&skey=<?=@$skey;?>"><div class="page_prev" data-tooltiptop="Previous Page"></div></a><?php } ?>
			<?php if($pageMax>0){?><div class="pageinfo font14">Page <?=$page;?> of <?=$pageMax;?></div><?php } ?>
			<?php if($page<$pageMax){?><a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/abcview.php?page=<?=$pagenext;?>&skey=<?=@$skey;?>"><div class="page_next" data-tooltiptop="Next Page"></div></a><?php } ?>
			<?php if($page<$pageMax){?><a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/abcview.php?page=<?=$pageMax;?>&skey=<?=@$skey;?>"><div class="page_last" data-tooltiptop="Last Page"></div></a><?php } ?>
		</div>
		<form id="actionForm" method="POST">
			<div class="searchBox">
				<input name="skey" class="skey formInput font14 w250" type="text" value="<?=@$skey;?>">
				<div class="ic_removesearchkey" data-tooltiptop="Clear search term"></div><div class="ic_search" data-tooltiptop="Search"></div>
				<input name="page" type="hidden" value="<?=$page;?>">
				<input id="cmd" name="cmd" type="hidden" value="search">
			</div>	
			<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
			<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
			<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
		</form>		
	</div>
</div>


