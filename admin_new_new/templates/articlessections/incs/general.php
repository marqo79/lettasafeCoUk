			<div class="generalDataCanvas">
				<div class="itemBox flexbasis50proc">
					<div class="itemBoxHeadDiv"><?=$prefix;?> Section Basic Info</div>
					<div class="itemBoxInputDiv">
						<div class="formInputDiv">
							<label for="prefixlink" class="label txA_r">Link Prefix :</label>
							<input name="prefixlink" class="formInput font15 w350" type="text" value="<?=$dataRes['prefixlink'];?>">
							<div class="hinttip">any word e.g. <strong>letterbox</strong> <br>as per link <?=$pathslash;?><strong>letterbox</strong>/lockable-letter-boxes_6_2</div>
						</div>
						<div class="formInputDiv flexbasis100proc txA_c diflex pc_c">
							<div class="label txA_r ac_c"><?=$prefix;?> Visible:</div>
							<label><input class="chbradio" type="radio" name="visible" value="Y" data-set="<?=$dataRes['visibility'];?>">YES</label>
							<label><input class="chbradio" type="radio" name="visible" value="N" data-set="<?=$dataRes['visibility'];?>">NO</label>
						</div>								
					</div>
				</div>					
				<div class="itemBox flexbasis50proc">
					<div class="itemBoxHeadDiv">Meta Data</div>
					<div class="itemBoxInputDiv">
						<div class="formInputDiv">
							<label for="metaTitle" class="label txA_l">Meta Title:</label>
							<input name="metaTitle_1" class="formInput font12" type="text" value="<?=$dataRes['metaTitle'];?>">
						</div>
						<div class="formInputDiv">
							<label for="metaDescription" class="label txA_l">Meta Description:</label>
							<input name="metaDescription_1" class="formInput font12" type="text" value="<?=$dataRes['metaDescription'];?>">
						</div>
					</div>						
				</div>					
				<div class="itemBox flexbasis50proc">
					<div class="itemBoxHeadDiv">Section's Parent</div>
					<div class="itemBoxInputDiv">
						<div class="selectedSectionsArticlesWrap" id="selectedSectionsArticles">
							<div class="selectedItemSectionList">
								<?=toULItemSections($sectionsTree,$dataRes['sectionsArray'],"","radio");?>
							</div>
							<input type="hidden" id="parentid" name="parentid" value="<?=$dataRes['id_parent'];?>">
						</div>
					</div>
				</div>
    <?php if($uploadForm){ ?>
				<div class="itemBox flexbasis50proc">
					<div class="itemBoxHeadDiv">Section <?=$prefix;?> Image</div>
					<?=uploadImageForm($pathToShopimages.$fileUploadSetting["articlessections"]["subfolders"]["normal"]["path"],$dataRes["image"],true,"upload","img");?>
				</div>		
    <?php } ?>
			</div>