    <?php if($uploadForm){ ?>
    <div class="itemBox flexbasis50proc">
     <div class="itemBoxHeadDiv">Box on Index Image</div>
     <div class="itemBoxInputDiv">
     <?=uploadImageForm($pathToShopimages.$fileUploadSetting["box"]["subfolders"]["normal"]["path"],$dataRes['box_image'],true,"upload","boximg");?>
     </div>
    </div>
    <?php } ?>
    <textarea id="BoxSnippet" name="boxSnippet" style="width:75%;height:200px;" mce_editable="true"><?=$dataRes['boxSnippet'];?></textarea>