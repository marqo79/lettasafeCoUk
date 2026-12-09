			<div class="generalDataCanvas">
    <div class="itemBox flexbasis50proc">
     <div class="itemBoxHeadDiv">Section Basic Info</div>
     <div class="itemBoxInputDiv">
      <div class="formInputDiv">
       <textarea id="captiontxt" name="shortDescription"  rows="5" class="formInput font12" maxlength="255"><?=$dataRes['shortDescription'];?></textarea>
       <div id="charNum"></div>
       <div class="hinttip">this text will appear only on sections carousel displayed in lower parts of Sections and Products pages above Footer</div>
      </div>
      <div class="formInputDiv txA_c diflex pc_c">
       <div class="label txA_r ac_c">Section Visible:</div>
       <label><input class="chbradio" type="radio" name="visible" value="Y" data-set="<?=$dataRes['visibility'];?>">YES</label>
       <label><input class="chbradio" type="radio" name="visible" value="N" data-set="<?=$dataRes['visibility'];?>">NO</label>
      </div>
     </div>
    </div>	
    <div class="itemBox flexbasis50proc">
     <div class="itemBoxHeadDiv">Meta Data</div>
     <div class="itemBoxInputDiv">
      <div class="formInputDiv">
       <div for="metaTitle" class="label txA_l">Meta Title:</div>
       <input name="metaTitle" class="formInput font12" type="text" value="<?=$dataRes['metaTitle'];?>">
      </div>
      <div class="formInputDiv">
       <div for="metaDescription" class="label txA_l">Meta Description:</div>
       <input name="metaDescription" class="formInput font12" type="text" value="<?=$dataRes['metaDescription'];?>">
      </div>
     </div>
    </div>			

    <div class="itemBox flexbasis50proc">
     <div class="itemBoxHeadDiv">Section's Parent</div>
     <div class="itemBoxInputDiv">
      <div class="selectedSectionsArticlesWrap wWFA" id="selectedSectionsArticles">
       <div class="selectedItemSectionList">
        <?=toULItemSections($sectionsTree,$dataRes['sectionsArray'],"","radio");?>
       </div>
       <input type="hidden" id="parentid" name="parentid" value="<?=$dataRes['id_parent'];?>">
      </div>
     </div>
    </div>
    <?php if($uploadForm){ ?>
    <div class="itemBox flexbasis50proc">
     <div class="itemBoxHeadDiv">Section Image</div>
     <div class="itemBoxInputDiv">
     <?=uploadImageForm($pathToShopimages.$fileUploadSetting["sections"]["subfolders"]["normal"]["path"],$dataRes['image'],true,"upload","img");?>
     </div>
    </div>			
    <?php } ?>
   </div>