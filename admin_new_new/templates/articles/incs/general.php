   <div class="generalDataCanvas">
    <div class="itemBox flexbasis50proc">
     <div class="itemBoxHeadDiv"><?=$prefix;?> Basic Info</div>
     <div class="itemBoxInputDiv">
      <div class="formInputDiv">
       <div for="prefixlink" class="label">Link Prefix :</div>
       <input name="prefixlink" class="formInput font15 w350" type="text" value="<?=$dataRes['prefixlink'];?>">
       <div class="hinttip">any word e.g. <strong>letterbox</strong> <br>as per link <?=$pathslash;?><strong>letterbox</strong>/lockable-letter-boxes_6_2</div>
      </div>
						<div class="formInputDiv txA_c diflex pc_c">
							<div class="label txA_r ac_c"><?=$prefix;?> Visibility:</div>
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
       <input name="metaTitle_1" id="metaTitle" class="formInput font12" type="text" value="<?=$dataRes['metaTitle'];?>">
      </div>
      <div class="formInputDiv">
       <div for="metaDescription" class="label txA_l">Meta Description:</div>
       <input name="metaDescription_1" id="metaDescription" class="formInput font12" type="text" value="<?=$dataRes['metaDescription'];?>">
      </div>
     </div>
    </div>
    <div class="itemBox flexbasis50proc">
     <div class="itemBoxHeadDiv"><?=$prefix;?> Posted to</div>
     <div class="itemBoxInputDiv">
      <div class="selectedSectionsArticlesWrap" id="selectedSectionsArticles">
       <div class="selectedItemSectionList">
        <?=toULItemSections($sectionsTree,$dataRes['sectionsIDs'],"","checkbox");?>
        <input type="hidden" id="selectedSectionsItemsIds" name="selectedSectionsItemsIds" value="<?=$dataRes['sectionsString'];?>">
       </div>
      </div>
     </div>
    </div>
    <?php if($uploadForm){ ?>
    <div class="itemBox flexbasis50proc">
     <div class="itemBoxHeadDiv"><?=$prefix;?> Image</div>
     <div class="itemBoxInputDiv">
     <?=uploadImageForm($pathToShopimages.$fileUploadSetting["articles"]["subfolders"]["normal"]["path"],$dataRes["image"],true,"upload","img");?>
     </div>
    </div>
    <?php } ?>
   </div>