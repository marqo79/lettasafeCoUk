			<div class="generalDataCanvas">
				<div class="itemBox flexbasis50proc">
					<div class="itemBoxHeadDiv"><?=$prefix;?> Basic Info</div>
					<div class="itemBoxInputDiv">
						<div class="formInputDiv">
							<label for="link_name" class="label txA_r">Link Name :</label>
							<input name="linkText" class="formInput font15 w350" type="text" value="<?=$dataRes['linkText'];?>">
							<div class="hinttip">any word e.g. <strong>Home, About Us, etc.</strong></div>
						</div>
					</div>					
				</div>
				<div class="itemBox flexbasis50proc">
					<div class="itemBoxHeadDiv">Meta Data</div>
					<div class="itemBoxInputDiv">
						<div class="formInputDiv">
							<label for="metaTitle" class="label txA_l">Meta Title:</label>
							<input name="metaTitle" class="formInput font12" type="text" value="<?=$dataRes['metaTitle'];?>">
						</div>
						<div class="formInputDiv">
							<label for="metaDescription" class="label txA_l">Meta Description:</label>
							<input name="metaDescription" class="formInput font12" type="text" value="<?=$dataRes['metaDescription'];?>">
						</div>
					</div>
				</div>				

				<div class="itemBox flexbasis50proc">
					<div class="itemBoxHeadDiv"><?=$prefix;?> Header</div>
					<div class="itemBoxInputDiv">
						<div class="formInputDiv">
							<input name="pageHeader" class="formInput font12" type="text" value="<?=$dataRes['pageHeader'];?>">
							<div class="hinttip">Page Header - <strong>will appear on the top of the web page content</strong></div>
						</div>
					</div>
				</div>								
				<div class="itemBox flexbasis50proc">
					<div class="itemBoxHeadDiv"><?=$prefix;?> Snippet</div>
					<div class="itemBoxInputDiv">
						<div class="formInputDiv">
							<textarea class="wWFA" name="pageSnippet" rows="5"><?=$dataRes['pageSnippet'];?></textarea>
							<div class="hinttip">
								Page Snippet - <strong>will follow Page Header and can serve as short description of the web page</strong>
								<br>Page Snippet can be left EMPTY</div>
						</div>	
					</div>
				</div>
			<div class="itemBox flexbasis50proc">
					<div class="itemBoxHeadDiv">Show in Bottom Links</div>
					<div class="itemBoxInputDiv">
      <div class="formInputDiv">
       <label for="visible" class="label txA_r"><?=$prefix;?> Show:</label>
       <?php
       $vis1='checked';$vis2='';
       if($dataRes['showFooterMenu']=='N'){$vis1='';$vis2='checked';}
       ?>
       <input class="chbradio" type="radio" name="showFooterMenu" value="Y" <?=$vis1;?>><div class="dib">YES</div>
       <input class="chbradio" type="radio" name="showFooterMenu" value="N" <?=$vis2;?>><div class="dib">NO</div>
      </div>
					</div>
				</div>								
				<div class="itemBox flexbasis50proc">
					<div class="itemBoxHeadDiv">Show in Sitemap</div>
					<div class="itemBoxInputDiv">
      <div class="formInputDiv">
       <label for="visible" class="label txA_r"><?=$prefix;?> Show:</label>
       <?php
       $vis3='checked';$vis4='';
       if($dataRes['showSitemap']=='N'){$vis3='';$vis4='checked';}
       ?>
       <input class="chbradio" type="radio" name="showSitemap" value="Y" <?=$vis3;?>><div class="dib">YES</div>
       <input class="chbradio" type="radio" name="showSitemap" value="N" <?=$vis4;?>><div class="dib">NO</div>
      </div>
					</div>
				</div>
    <?php
    if($_SESSION['adminuser']['userType']=='sa'){
    ?>
				<div class="itemBox flexbasis50proc">
					<div class="itemBoxHeadDiv">Delete</div>
					<div class="itemBoxInputDiv">
      <div class="formInputDiv">
       <label for="visible" class="label txA_r"><?=$prefix;?> Can Delete:</label>
       <?php
       $vis5='checked';$vis6='';
       if($dataRes['canDelete']=='N'){$vis5='';$vis6='checked';}
       ?>
       <input class="chbradio" type="radio" name="canDelete" value="Y" <?=$vis5;?>><div class="dib">YES</div>
       <input class="chbradio" type="radio" name="canDelete" value="N" <?=$vis6;?>><div class="dib">NO</div>
      </div>
					</div>
				</div>	
   	<div class="itemBox flexbasis50proc">
					<div class="itemBoxHeadDiv">Modify</div>
					<div class="itemBoxInputDiv">
      <div class="formInputDiv">
       <label for="visible" class="label txA_r"><?=$prefix;?> Can Modify:</label>
       <?php
       $vis7='checked';$vis8='';
       if($dataRes['canModify']=='N'){$vis7='';$vis8='checked';}
       ?>
       <input class="chbradio" type="radio" name="canModify" value="Y" <?=$vis7;?>><div class="dib">YES</div>
       <input class="chbradio" type="radio" name="canModify" value="N" <?=$vis8;?>><div class="dib">NO</div>
      </div>
					</div>
				</div>	
    <?php
    }
    ?>    
			</div>