<div class="view_canvas">
 <form id="dCSV" method="POST" action="<?=$pathAdminSlash.$fileSystem_ITEM;?>/download.php" target="sendDataFrame">
  <input id="downloadFileName" name="downloadFileName" type="hidden" value="lettasafe_orders">
  <input id="downloadOrdersNo" name="downloadOrdersNo" type="hidden" value="">
 </form>
	<div class="viev_canvasTopDiv">
  <div class="viev_canvas_Header"><?=$headerLine;?></div>
  <div class="diflex" id="bulkSelection">
   <div class="diflex">
    <div class="p5px  viewItem  font12 txA_r nowrap">With Selected:</div>
    <select class="formInput font12 wWFA" id="bulkaction" name="bulkaction" autocomplete="off">
     <option value="0">-------</option>
     <option value="bulkDelete">Delete</option>
    </select>    
   </div>   
   <div class="bbtn fl_l dnn" id="downloadCSVorders">
    <div class="bdownload nowrap">Download&nbsp;CSV</div>
   </div>
  </div>
 </div>
	<?=$headerLine2;?>
	<div class="notabsDataCanvas">
  <?php
  if(count($sliceRecords)>0)
  {
  ?>
		<table class="w100pcent cb mainStructureTb">
			<tr class="th_bckgcol">
				<?php if($exportChkBoxs){?><th><input type="checkbox" id="allOrders" name="allOrders" value="ALL"></th><?php }?>
    <th>Order No</th>
				<th>Date</th>
				<th>Email</th>
				<th>Customer</th>
				<th>Phone</th>
				<th>Total Price</th>
				<th>Status</th>
				<th>Processed</th>
				<th>Admin Note</th>
				<?php if($questionShow){?><th>Question</th><?php }?>
				<th>Paid</th>
				<th>Delivered</th>
				<th>Action</th>
			</tr>
			<?php
			foreach($sliceRecords as $m => $t)
			{
				$customerData=[];
				$customerName=[];
				if(!empty($t["companyname"])){$customerData[]=$t["companyname"];}
				if(!empty($t["name"])){$customerName[]=$t["name"];}
				$customerData[]=implode(" ",$customerName);
				$customerDataTxt=implode("<br>",$customerData);
				$data_link = '';
				$actionMode = '';
				if (empty($_REQUEST['cmd2'])) {
					$data_link = 'data-link="' . $pathAdminSlash . $fileSystem_ITEM . '/viewItem.php?id_invoice=' . $t['id_invoice'] . '"';
					$actionMode = "viewItem";
				} 	
    $txtQuestion = !empty($t['question']) ? '<b>Question:</b> '.$t['question'] : '';
    ?>
			<tr class="cp rec" id="rec_<?=$t["id_invoice"];?>" <?=$data_link;?> data-tooltipFlat="Click on record to View">
    <?php if($exportChkBoxs){?><td class="txA_c"><input type="checkbox" id="oneOrder_<?=$t["id_invoice"];?>" name="oneOrder[<?=$t["id_invoice"];?>]" value="<?=$t["id_invoice"];?>"></td><?php }?>
				<td class="p5px  <?=$actionMode;?>  font12 txA_c"><?=$t["id_invoice"];?></td>
				<td class="p5px  <?=$actionMode;?>  font12 txA_c w74"><?=$t["order_date"];?></td>
				<td class="p5px  <?=$actionMode;?>  font12 txA_l"><?=$t["email"];?></td>
				<td class="p5px  <?=$actionMode;?>  font12 txA_l"><?=$customerDataTxt;?></td>
				<td class="p5px  <?=$actionMode;?>  font12 txA_c"><?=$t["phone"];?></td>
				<td class="p5px  <?=$actionMode;?>  font12 txA_r"><?=$currSymbol.$t["price"];?></td>
				<td class="p5px  <?=$actionMode;?>  font12 txA_c"><?=$t["orderStatus"];?></td>
				<td class="p5px  <?=$actionMode;?>  font12 txA_c"><?=$t["process"];?><div></div></td>
				<td class="p5px  <?=$actionMode;?>  font12 txA_c"><?=$t['noteAdmin'];?></td>
				<?php if($questionShow){?><td class="p5px  <?=$actionMode;?>  font12 txA_c"><?=$txtQuestion;?></td><?php }?>
				<td class="p5px  <?=$actionMode;?>  font12 txA_c"><?=$t["pay"];?></td>
				<td class="p5px  <?=$actionMode;?>  font12 txA_c"><?=$t["delivered"];?></td>
				<td class="txA_c w170">
					<a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/viewItem.php?id_invoice=<?=$t["id_invoice"];?>&ref=<?=$refid;?>" class="sbtn"><div class="bt_preview" data-tooltiptop="View Order"></div></a>
					<a href="<?=$pathAdminSlash.$fileSystem_ITEM;?>/editItem.php?id_invoice=<?=$t["id_invoice"];?>&ref=<?=$refid;?>" class="sbtn"><div class="edit" data-tooltiptop="Edit"></div></a>
					<?php if($t["pay"]=="N" && $t["delivered"]=="N" && $t["process"]=="N"){?><div class="sbtn"><div id="deleteItem<?=$t["id_invoice"];?>" data-checksum="<?=encrypt_id(intval($t["id_invoice"]));?>" data-returnsid="0" data-retpage="<?=$ret_page;?>" data-tooltiptop="Delete" class="delete"></div></div><?php }?>
     <?php if($t["pay"]=="N" && in_array("payLink", $buttons)){?><div class="sbtn"><div id="sendLinkPay<?=$t["id_invoice"];?>" class="paylink" data-checksum="<?=encrypt_id(intval($t["id_invoice"]));?>" data-returnsid="0" data-retpage="<?=$ret_page;?>" data-tooltiptop="Send link to Payment"></div></div><?php }?>
     <?php if(in_array("duplicate", $buttons)){?><div class="sbtn"><div id="duplicateOrder<?=$t["id_invoice"];?>" class="duplicateorder" data-tooltiptop="Duplicate Order"></div></div><?php }?>
     <?php
     ?>
				</td>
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
<iframe title="sendDataFrame" name="sendDataFrame" style="display:none;"></iframe>