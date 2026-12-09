<?php /*GENERAL*/ ?>  
<div class="generalDataCanvas">
 <div class="itemBox flexbasis24proc">
  <div class="itemBoxHeadDiv"><?=$prefix;?> Basic Info</div>
  <div class="itemBoxInputDiv">
   <div class="formInputDiv flexbasis40proc">
    <div class="label txA_l">Product Code:</div>
    <input name="code" class="formInput font12 w60" type="text" value="<?=$dataRes["code"];?>">
   </div>
   <div class="formInputDiv flexbasis40proc dnn">
    <div class="label txA_l">Parcel Type:</div>
    <select class="formInput font12 w100" name="parcelType">
    <?php 
     foreach($parcelTypes as $m=>$val)
     {
      $sel="";
      if($m==$dataRes['parcelType']){$sel="selected";}
      ?>
      <option <?=$sel;?> value="<?=$m;?>"><?=$val;?></option>
     <?php
     }
     ?>								
    </select>
   </div>							
   <div class="formInputDiv flexbasis28proc dnn">
    <div class="label txA_l">Trade Net Price <?=$currSymbol;?></div>
    <input name="tradeNetPrice" class="formInput font15 w60" type="text" value="<?=formatPrice($dataRes["tradeNetPrice"],$xcRate);?>">
   </div>
   <div class="formInputDiv flexbasis28proc dnn">
    <label for="retailNetPrice_<?=$id_item;?>" class="label txA_l">Retail Net Price <?=$currSymbol;?></label>
    <input id="retailNetPrice_<?=$id_item;?>" name="retailNetPrice" class="formInput font15 w60" type="text" value="<?=formatPrice($dataRes["retailNetPrice"],$xcRate);?>">
   </div>

   <div class="formInputDiv flexbasis28proc">
    <label for="price1" class="label txA_l">Web Gross Price <?=$currSymbol;?></label>
    <input id="price1" name="price1" class="formInput font15 w60" type="text" value="<?=formatPrice($dataRes["price1"],$xcRate);?>">
   </div>
			<div class="formInputDiv flexbasis100proc txA_c diflex pc_c">
				<div class="label txA_r ac_c"><?=$prefix;?> Visible:</div>
				<label><input class="chbradio" type="radio" name="visible" value="Y" data-set="<?=$dataRes['visibility'];?>">YES</label>
				<label><input class="chbradio" type="radio" name="visible" value="N" data-set="<?=$dataRes['visibility'];?>">NO</label>
			</div>			

			<div class="formInputDiv flexbasis100proc txA_c diflex pc_c dnn">
				<div class="label txA_r ac_c">Upsell:</div>
				<label><input class="chbradio" type="radio" name="onlyUpsell" value="Y" data-set="<?=$dataRes['onlyUpsell'];?>">Only Upsell</label>
				<label><input class="chbradio" type="radio" name="onlyUpsell" value="N" data-set="<?=$dataRes['onlyUpsell'];?>">Always Sellable</label>
			</div>		   
 
  </div>
 </div>
 <div class="itemBox flexbasis24proc">
  <div class="itemBoxHeadDiv"><?=$prefix;?> Posted to</div>
  <div class="itemBoxInputDiv">
   <div class="selectedSectionsArticlesWrap wWFA" id="selectedSectionsArticles">
    <div class="selectedItemSectionList">
     <?php  
     //printR($sectionsTree);
     ?>
     <?=toULItemSectionsWithPosition($id_item,$sectionsTree,$sec4ProdID,"","checkbox");?>
     <input type="hidden" id="selectedSectionsItemsIds" name="selectedSectionsItemsIds" value="<?=$sec4ProdIDtxt;?>">
    </div>
   </div>
  </div>
 </div>					
 <div class="itemBox flexbasis50proc">
  <div class="itemBoxHeadDiv">Meta Data</div>
  <div class="itemBoxInputDiv">
   <div class="formInputDiv">
    <div for="metaTitle" class="label txA_l">Meta Title:</div>
    <input name="metaTitle_1" class="formInput font12" type="text" value="<?=$dataRes['metaTitle_1'];?>">
   </div>
   <div class="formInputDiv">
    <div for="metaDescription" class="label txA_l">Meta Description:</div>
    <input name="metaDescription_1" class="formInput font12" type="text" value="<?=$dataRes['metaDescription_1'];?>">
   </div>
   <div class="formInputDiv">
    <div for="admin_note" class="label txA_l">Admin Note:</div>
    <textarea name="admin_note" rows="5" class="wWFA"><?=$dataRes['admin_note'];?></textarea>
   </div>
  </div>
 </div>						
 <div class="itemBox flexbasis100proc">
  <div class="itemBoxHeadDiv"><?=$prefix;?> Image</div>

  <div class="itemBoxInputDiv">
   <div class="hinttip">For bullet point use: <strong><?=htmlentities('&bull;');?></strong></div>
   <?php /*=uploadMultiImageForm($pathToShopimages.$fileUploadSetting["products"]["subfolders"]["normal"]["path"],$dataRes["image"]["array"],"uploadonly","prod");*/?>
   <?=uploadImageForm($pathToShopimages.$fileUploadSetting["products"]["subfolders"]["normal"]["path"],$dataRes['image'],true,"upload","img");?>
  </div>
 </div>

</div>