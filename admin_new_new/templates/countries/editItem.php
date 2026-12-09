<?php
$prefix="Countries";
$fileSystem_ITEM="countries";	
$returnURL=$pathAdminSlash.$fileSystem_ITEM."/editItem.php";
$cmdVar='saveItem';
$sql="SELECT id_item,cname,selected,pos,sticky FROM country order by id_item";
$allCountries=getAllRecords($sql);

$start = random_int(1000000, 9999999); // Losowy punkt startowy ponad 1 milion
$randKey = random_int($start, $start + 1000);
$checkSum=encrypt_id(intval($randKey));
?>

<div class="view_canvas">
<form id="mainForm"> 
 <div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$prefix;?> Manager</div>		</div>
 <div class="notabsDataCanvas">
  <div class="itemBox flexbasis32proc">
   <div class="itemBoxHeadDiv">Full List of <?=$prefix;?></div>
   <div class="itemBoxInputDiv">
    <div class="cList listAllItems">
     <input id="filtrctr" type="text" value="" name="filtrctr" class="itext3">
     <ul id="sAllCountries" class="selectC">
     <?php
					$bttnsCnt='<div class="iconWrap dn"><div class="cntryBt makeSticky" data-tooltip="Make Sticky"></div><div class="cntryBt makeRemove" data-tooltip="Remove"></div><div class="cntryBt makeUnSticky" data-tooltip="UnStick it"></div></div>';
     $selectedCountries=[];
     $stickyCountries=[];
     foreach($allCountries as $m => $t)
     {
      $clVis="";
      if($t["selected"]=="Y")
      {
       $selectedCountries[]=["id_item"=>$t['id_item'],"cname"=>$t['cname']];
       if($t['sticky']=="Y"){$stickyCountries[]=["id_item"=>$t['id_item'],"cname"=>$t['cname']];}
       $clVis=" dn";
      }
     ?>
      <li class="listItemCountry rec<?=$clVis;?>" data-cntid="<?=$t['id_item'];?>"><?=$t['cname'];?><?=$bttnsCnt;?></li>
     <?php
     }
     $selectedCountriesIDs=implode(';', array_map(function ($entry) {return $entry['id_item'];}, $selectedCountries));	
     $stickyItemsIDS=implode(';', array_map(function ($entry) {return $entry['id_item'];}, $stickyCountries));
     ?>
     </ul>
    </div>
   </div>
  </div>
  <div class="itemBox flexbasis32proc">
   <div class="itemBoxHeadDiv">Selected <?=$prefix;?></div>
   <div class="itemBoxInputDiv">
    <div class="cList listSelectedItems">
     <ul id="sSelectedCountries" class="selectC2">
     <?php
     foreach($selectedCountries as $m2 => $t2)
     {
     ?>
      <li class="listItemCountry rec" data-cntid="<?=$t2['id_item'];?>"><?=$t2['cname'];?><?=$bttnsCnt;?></li>
     <?php
     }
     ?>
     </ul>
     
    </div>
   </div>
  </div>								
  <div class="itemBox flexbasis32proc">
   <div class="itemBoxHeadDiv">Sticky <?=$prefix;?></div>
   <div class="itemBoxInputDiv">
    <div class="cList listSelectedItems">
     <ul id="sStickyCountries" class="selectC2">
     <?php
     foreach($stickyCountries as $m3 => $t3)
     {
     ?>
      <li class="listItemCountry rec" data-cntid="<?=$t3['id_item'];?>"><?=$t3['cname'];?><?=$bttnsCnt;?></li>
     <?php
     }
     ?>
     </ul>
    </div>
   </div>
  </div>
  <input name="selectedItems" id="selectedItems" type="hidden" value="<?=$selectedCountriesIDs;?>">
  <input name="stickyItems" id="stickyItems" type="hidden" value="<?=$stickyItemsIDS;?>">
 </div>
</form>
</div>		
<div class="mainCanvasBottom">
<form id="actionForm">
 <input type="hidden" name="randkey" value="<?=$randKey;?>">  
 <input type="hidden" name="checkSum" value="<?=$checkSum;?>">  
 <input type="hidden" name="cmd" value="<?=$cmdVar;?>">
 <input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_ITEM;?>" type="hidden">
 <input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
 <input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
 <input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
 <input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>
</div>	


