<?php
$prefix="Abandoned Carts";
$fileSystem_ITEM="tasks";
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/carts.php";
$allItems=getPruneCartsRecords(30);
?>
<div class="view_canvas">
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$prefix;?>' List</div></div>
	<div class="p5px">Carts which are converted to Orders are automatically deleted.</div>
	<div class="p5px">Abandoned Carts are still on the database because customer did not complete ordering process.</div>
	<div class="notabsDataCanvas">
		<div class="itemBox flexbasis60proc">
			<div class="itemBoxHeadDiv">Abandoned Carts of existing Customers</div>
   <div class="p20px dflex">
    <?php 
    if(count($allItems["customer"])>0)
    {
    ?>
    <div class="flexgrow1">
    <table>
     <tr class="th_bckgcol">
      <th>Cart ID</th>
      <th>Date Created</th>
      <th>Price Net</th>
      <th>Customer ID</th>
      <th>Action</th>
     </tr>
     <?php
     foreach($allItems["customer"] as $m => $t)
     {
     ?>
     <tr class="rec">
      <td class="p5px font15"><?=$t["id_item"];?></td>
      <td class="p5px font15"><?=$t["cartDate"];?></td>
      <td class="p5px font15"><?=$t["priceTotalNet"];?></td>
      <td class="p5px font15"><?=$t["customerID"];?></td>
      <td class="txA_c">
       <div class="sbtn"><div id="preview_<?=$t["id_item"];?>" class="bt_preview" data-tooltiptop="View Basket Content" data-url="<?=$pathAdminSlash;?>e/emails/preview.php"></div></div>
      </td>
     </tr>
     <?php
     }
     ?>				
    </table>
    </div>
    <div><input type="button" value="Delete" class="btn" id="pruneCartsC"></div>
    <?php
    }
    else
    {
    ?>
    <div>No carts</div>
    <?php
    }
    ?>    
   </div>
  </div> 
		<div class="itemBox flexbasis60proc">
			<div class="itemBoxHeadDiv">Anonymous abandoned Carts</div>
   <div class="p20px dflex">
    <?php 
    if(count($allItems["nocustomer"])>0)
    {
    ?>
    <div class="flexgrow1">
    <table>
     <tr class="th_bckgcol">
      <th>Cart ID</th>
      <th>Date Created</th>
      <th>Price Net</th>
      <th>Action</th>
     </tr>
     <?php
     foreach($allItems["nocustomer"] as $m => $t)
     {
     ?>
     <tr class="rec">
      <td class="p5px font15"><?=$t["id_item"];?></td>
      <td class="p5px font15"><?=$t["cartDate"];?></td>
      <td class="p5px font15"><?=$t["priceTotalNet"];?></td>
      <td class="txA_c">
       <div class="sbtn"><div id="preview_<?=$t["id_item"];?>" class="bt_preview" data-tooltiptop="View Basket Content" data-url="<?=$pathAdminSlash;?>e/emails/preview.php"></div></div>
      </td>
     </tr>
     <?php
     }
     ?>				
    </table>
    </div>
    <div><input type="button" value="Delete" class="btn" id="pruneCartsNC" data-tooltiptop="Delete"></div>
    <?php
    }
    else
    {
    ?>
    <div>No carts</div>
    <?php
    }
    ?>       
   </div> 
  </div>
 </div>
</div>

<div class="mainCanvasBottom">
<form class="hWFA" id="actionForm" method="POST">
	<input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">			
</form>
</div>

