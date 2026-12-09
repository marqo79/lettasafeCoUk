<?php
/*<textarea id="BottomSnippet" name="bottomSnippet" style="width:75%;height:200px;" mce_editable="true"><?=$dataRes['bottomSnippet'];?></textarea>*/
$fSelname='bottomSnippet';
$editorID="bottomSnippet";
?>
<button type="button" class="bt_adminGenerate" onClick="addEditor('<?=$fSelname;?>')">Add Editor</button>
<div class="contentEditorsWrap">
	<div class="contentEditors" data-contener="<?=$fSelname;?>">
  <div class="editorCard">
 <?php /* <div class="editorBtnBar">
    <label class="editorSelectWrap"><input type="radio" name="selectedAI<?=$fSelname;?>Editor" value="1" checked> Select this Text</label>
    <button type="button" class="bt_adminGenerate" data-mode="new" data-contener="<?=$fSelname;?>" onclick="generateAITextFromModal.call(this)">>AI Generate NEW</button>
   </div>  
  */?>
   <div class="editorBtnBar">
    <label class="editorSelectWrap"><input type="radio" name="selectedAI<?=$fSelname;?>" value="1" checked> Select this Text</label>
    <button type="button" class="bt_adminGenerate bt_onlast content" data-mode="new" data-contener="<?=$fSelname;?>">AI Generate NEW</button>
    <button type="button" class="bt_adminGenerate content" data-mode="refine" data-contener="<?=$fSelname;?>">AI Improve This</button>
   </div>    
   <div class="formInputDiv txA_c diflex pc_c selSrc dnn">
    <div class="label txA_r ac_c">Content Source:</div>
    <label><input class="chbradio srcSelector" type="radio" name="<?=$fSelname.'Src_1';?>" value="EDITOR" data-set="<?=$dataRes[$fSelname.'Src_1'];?>">EDITOR</label>
    <label><input class="chbradio srcSelector" type="radio" name="<?=$fSelname.'Src_1';?>" value="SNIPPET" data-set="<?=$dataRes[$fSelname.'Src_1'];?>">SNIPPET</label>
   </div>
   <div id="<?=$fSelname;?>Src_EDITOR" data-setid="<?=$fSelname;?>Src_<?=$dataRes[$fSelname.'Src_1'];?>">
    <textarea class="ckenable" id="<?=$editorID;?>_1" name="<?=$fSelname.'Editor_1';?>" style="width:800px;" rows="50" style="width:75%;height:200px;" mce_editable="true"><?=$dataRes[$fSelname.'Editor_1'];?></textarea>
   </div>
   <div id="<?=$fSelname;?>Src_SNIPPET_1" class="formInputDiv selSrc"  data-setid="<?=$fSelname;?>Src_<?=$dataRes[$fSelname.'Src_1'];?>">
    <label for="<?=$fSelname.'Snippet_1';?>" class="label txA_r">Snippet :</label>
    <input id="<?=$fSelname.'Snippet';?>_1" name="<?=$fSelname.'Snippet_1';?>" class="formInput font15 w350 getSippetList" data-snippet="<?=$fSelname.'Snippet_1';?>" type="text" value="<?=$dataRes[$fSelname.'Snippet_1'];?>" readonly>
    <div id="<?=$fSelname.'Snippet';?>_List_1" class="multilist txA_l" style="display: none;"></div>
    <div id="<?=$fSelname.'Snippet';?>_ShowList_1" class="stogglearrowProdOn arrowListS" data-snippet="<?=$fSelname.'Snippet_1';?>"></div>
    <div class="sbtn">
     <div id="<?=$fSelname.'Snippet';?>_PrevSnippet_1" class="bt_preview" data-tooltiptop="Preview Snippet" data-snippet="<?=$fSelname.'Snippet_1';?>"></div>
    </div>
    <div class="snippetDiv dn" id="<?=$fSelname.'Snippet';?>_ContentPreview_1"></div>
   </div>
  </div>
	</div>
</div>
