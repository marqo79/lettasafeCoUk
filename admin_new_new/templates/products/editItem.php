<?php
///UPLOAD FORM
$uploadForm=true;
$uploadForm = $uploadFormOverride ? true : $uploadForm;
///END UPLOAD

$prefix="Product";
$fileSystem_ITEM="products";			
$fileSystem_SECTION="sections";
$fileNamePrefix=$fileUploadSetting["products"]["fileNamePrefix"];

///CHECKSUM copy to all
$requestList=["id_item"=>0,"sid"=>1];
foreach($requestList as $m => $t){$$m=$_REQUEST[$m] ?? $t;}

$start = random_int(1000000, 9999999); // Losowy punkt startowy ponad 1 milion
$randKey = random_int($start, $start + 1000); 
$checkSum = encrypt_id(!empty($id_item) ? (int)$id_item : (int)$randKey);
///END CHECKSUM

$id_item=intval($id_item);
$sid=intval($sid);

if($id_item==0){$cmdVar='insertItem';$headT="Insert";}
else{$cmdVar='saveItem';$headT="Edit";}
$cmdVar='saveOrInsert';
$dataItem = $id_item === 0
    ? Product::createEmpty()
    : (Product::findById($id_item) ?? Product::createEmpty());
$dataRes['name_1']=$dataItem->getProductName();
//$dataRes['imagestring']=$dataItem->getProductImagesString();
$dataRes['image']=$dataItem->getProductImages();
//$dataRes["image"]=$dataItem->getProductMainPx();
//printR($dataRes["image"]);
$dataRes['code']=$dataItem->getProductCode();
$dataRes['retailNetPrice']=$dataItem->getProductRetailNetPrice();
$dataRes['tradeNetPrice']=$dataItem->getProductTradeNetPrice();
$dataRes['price1']=$dataItem->getProductPrice();
$dataRes['visibility']=$dataItem->getProductVisibility();
$dataRes['onlyUpsell']=$dataItem->getProductUpsellStatus();
$dataRes['metaTitle_1']=$dataItem->getProductMetaTitle();
$dataRes['metaDescription_1']=$dataItem->getProductMetaDescription();
$dataRes['admin_note']=$dataItem->getProductAdminNote();

$dataRes['shortdescriptionSrc_1']=$dataItem->getProductDescSrc();
$dataRes['shortdescriptionSnippet_1']=$dataItem->getProductDescSnippet();
$dataRes['shortdescriptionEditor_1']=$dataItem->getProductDescEditor();

$dataRes['productDetailsSrc_1']=$dataItem->getProductHelpSrc();
$dataRes['productDetailsSnippet_1']=$dataItem->getProductHelpSnippet();
$dataRes['productDetailsEditor_1']=$dataItem->getProductHelpEditor();

$dataRes['productFixingKitsSrc_1']=$dataItem->getProductTabFixingKitsSrc();
$dataRes['productFixingKitsEditor_1']=$dataItem->getProductTabFixingKitsEditor();
$dataRes['productFixingKitsSnippet_1']=$dataItem->getProductTabFixingKitsSnippet();


$dataRes['productDimensionsSrc_1']=$dataItem->getProductTabDimensionsSrc();
$dataRes['productDimensionsEditor_1']=$dataItem->getProductTabDimensionsEditor();
$dataRes['productDimensionsSnippet_1']=$dataItem->getProductTabDimensionsSnippet();

$dataRes['productTechnicalSrc_1']=$dataItem->getProductTabTechnicalSrc();
$dataRes['productTechnicalEditor_1']=$dataItem->getProductTabTechnicalEditor();
$dataRes['productTechnicalSnippet_1']=$dataItem->getProductTabTechnicalSnippet();


$dataRes['productLetteringSrc_1']=$dataItem->getProductTabLetteringSrc();
$dataRes['productLetteringEditor_1']=$dataItem->getProductTabLetteringEditor();
$dataRes['productLetteringSnippet_1']=$dataItem->getProductTabLetteringSnippet();

$dataRes['productAssemblyInstructionsSrc_1']=$dataItem->getProductTabAssemblySrc();
$dataRes['productAssemblyInstructionsEditor_1']=$dataItem->getProductTabAssemblyEditor();
$dataRes['productAssemblyInstructionsSnippet_1']=$dataItem->getProductTabAssemblySnippet();


$dataRes['productIndexDescriptionSrc_1']=$dataItem->getProductIndexDescriptionSrc();
$dataRes['productIndexDescriptionEditor_1']=$dataItem->getProductIndexDescriptionEditor();
$dataRes['productIndexDescriptionSnippet_1']=$dataItem->getProductIndexDescriptionSnippet();


$dataRes['productGallery']=$dataItem->getProductTabGallery();
$dataRes['productMisc']=$dataItem->getProductTabMisc();

$dataRes['showprice']=$dataItem->getShowPrice();
$dataRes['parcelType']=$dataItem->getParcelType();
//$dataRes['template_components']=$dataItem->getProductTemplateComponents();
$dataRes['templateComponents']=$dataItem->getProductTemplates();
//printR($dataRes);

$allSections=getAllRecords("SELECT id_sec,name,position,id_parent FROM sections WHERE id_parent>=1 and visible='Y' ORDER BY id_parent,position ASC;");
$sectionsTree=buildTreeSections($allSections,1,1,true);
//$sec4ProdID=getSectionsForProdID($id_item);
$sec4ProdID=getSectionsForProdIDPosition($id_item);
//if(!empty($sid)){$sec4ProdID[]=['id_sec'=>$sid,'position'=>'9999'];}
//$sec4ProdID=array_unique($sec4ProdID);}
//$sec4ProdIDtxt=implode(";",$sec4ProdID);
//printR($sec4ProdID);
$sec4ProdIDtxt="";
$sec4ProdIDtxtArr=[];
if(count($sec4ProdID)>0)
{
 $sec4ProdIDtxtArr = array_map(
    fn($r) => implode('|', [$r['id_item'], $r['id_sec'], $r['position']]),
    $sec4ProdID
);
 /*foreach($sec4ProdID as $m=>$t)
 {
  $sec4ProdIDtxtArr[]=$t;
 }*/
 //printR($sec4ProdIDtxtArr);
 $sec4ProdIDtxt=implode(";", $sec4ProdIDtxtArr); 
}

//$parcelTypes=getOnlyParcelTypes();
$refferalURL=@$_SERVER['HTTP_REFERER'];
//printR($_SERVER);
if($refferalURL!=""){
 if(str_contains($refferalURL, 'abcview')){$returnURL=$refferalURL;}
 else{$returnURL=$pathAdminSlash.$fileSystem_SECTION.'/view.php';}
}
else{$returnURL=$pathAdminSlash.$fileSystem_SECTION.'/view.php';}

$tmplWithDep=[];
if(!empty($dataRes['templateComponents'])){$tmplWithDep= json_decode($dataRes['templateComponents'],true);}
//printR($tmplWithDep);
$xfProductNamesGroupsAr=array_keys($tmplWithDep);
$xfProductNamesGroupsTxt="''";
if(count($xfProductNamesGroupsAr)>0){$xfProductNamesGroupsTxt="'".implode("','",$xfProductNamesGroupsAr)."'";}


$imUpsoldin=[];
$imUpsoldin=getProdIDUpsellingMe($id_item,"");
//$exFields=[];
$prodExFieldsAllGroups["Y"]["UNUSED"]["STANDALONE"]=[];
//$prodExFieldsAllGroups["Y"]["UNUSED"]["DEPENDANT"]=[];
$prodExFieldsAllGroups["Y"]["USED"]["STANDALONE"]=[];
//$prodExFieldsAllGroups["Y"]["USED"]["DEPENDANT"]=[];
$prodExFieldsAllGroups["N"]["UNUSED"]["STANDALONE"]=[];
//$prodExFieldsAllGroups["N"]["UNUSED"]["DEPENDANT"]=[];
$prodExFieldsAllGroups["N"]["USED"]["STANDALONE"]=[];
//$prodExFieldsAllGroups["N"]["USED"]["DEPENDANT"]=[];
//get ALL XF groups
$where="";
$sqlall="SELECT id_sec,selector_efg,standalone_efg,selectionmode_efg,selecetxt_efg,name_efg,imageMaxSize,imageResizeRatio,efield FROM extrafield_groups $where order by FIELD  (selector_efg,".$xfProductNamesGroupsTxt.",selector_efg)";
//echo $sqlall;
$resultall = mysqli_query($pDB,$sqlall);
if(mysqli_num_rows($resultall)>0)
{
 $tmplDep=[];
 $tmplDepOnly=[];
 foreach($tmplWithDep as $m=>$t)
 {
  if(count($t["dependant"])>0)
  {
   $tmplDep[$m]=array_values($t["dependant"]);
   foreach($t["dependant"] as $m2=>$t2){$tmplDepOnly[]=$t2;}
  }
 }
 
	while($rowall = mysqli_fetch_assoc($resultall))
	{
		$type='Y';
  
		$dependency="DEPENDANT";
		if($rowall["standalone_efg"]=='Y'){$dependency="STANDALONE";}
		$sort='UNUSED';
  //if(in_array($rowall["selector_efg"], $xfProductNamesGroupsAr, true)){$sort='USED';}
		if(in_array($rowall["selector_efg"], $xfProductNamesGroupsAr, true)|| in_array($rowall["selector_efg"], $tmplDepOnly,true) || $rowall["selector_efg"]=="HIGHLIGHT"){$sort='USED';}
  $prodExFieldsAllGroups[$type][$sort][$dependency][$rowall["selector_efg"]]["options"]=["SELECTED"=>[],"UNSELECTED"=>[]];
  $sqloptions="SELECT x.id_item as xid_item, xp.position,xp.id_prod,x.name_ef,x.price_ef,x.colour_code,x.targetplace,x.user_entry,x.canbuy,xp.xfselected,x.hintimage as defaultHintImage,x.admin_note,xp.hintimage as prodHintImage,xp.hintimage_show,x.captiontxt as defaultCaptiontxt,xp.captiontxt as prodCaptiontxt,xp.captiontxt_show from extrafields as x left join products_extrafields as xp on xp.id_item=x.id_item and xp.id_prod=".$id_item." where x.targetplace='".$rowall["selector_efg"]."' order by xp.id_prod desc,xp.position ASC,x.name_ef;";
  //echo $sqloptions;
  $resultalloptions = mysqli_query($pDB,$sqloptions);
  if(mysqli_num_rows($resultalloptions)>0)
  {
   while($rowOptionsAll = mysqli_fetch_assoc($resultalloptions))
   {
    //printR($rowOptionsAll);
    $selected="UNSELECTED";
    if(!is_null($rowOptionsAll["id_prod"])){$selected="SELECTED";}
    $prodExFieldsAllGroups[$type][$sort][$dependency][$rowall["selector_efg"]]["options"][$selected][$rowOptionsAll["xid_item"]]=$rowOptionsAll;
   }
  }		
  $prodExFieldsAllGroups[$type][$sort][$dependency][$rowall["selector_efg"]]["settings"]=$rowall;
	}
 
}
//printR($prodExFieldsAllGroups);

$tabs=[
 ["label"=>"General","checked"=>"checked","editor"=>"","pdf"=>"","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."products/incs/general.php","selectlink"=>"N"],
 ["label"=>"Txt on Section","checked"=>"","editor"=>"productShortDetails[1]","pdf"=>"Y","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."products/incs/shortTxt.php","selectlink"=>"N"],
 ["label"=>"Txt on Home","checked"=>"","editor"=>"productIndexDescription[1]","pdf"=>"Y","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."products/incs/homeTxt.php","selectlink"=>"N"],
 ["label"=>"Prod&Help","checked"=>"","editor"=>"productProdHelp[1]","pdf"=>"Y","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."products/incs/product_help.php","selectlink"=>"pminfo"],
 //["label"=>"Fixing Kits","checked"=>"","editor"=>"productFixingKit","pdf"=>"Y","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."products/incs/fixingkit.php","selectlink"=>"pmfixingk"],
 //["label"=>"Lettering","checked"=>"","editor"=>"productLettering","pdf"=>"Y","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."products/incs/lettering.php","selectlink"=>"pmlettering"],
 ["label"=>"Gallery","checked"=>"","editor"=>"","pdf"=>"","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."products/incs/gallery.php","selectlink"=>"pmgallery"],
 ["label"=>"Options","checked"=>"","editor"=>"","pdf"=>"","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."products/incs/misc.php","selectlink"=>"pmmisc"],
 ["label"=>"Dimensions","checked"=>"","editor"=>"productDimensions[1]","pdf"=>"Y","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."products/incs/dimensions.php","selectlink"=>"pmdimensions"],
 ["label"=>"Technical","checked"=>"","editor"=>"productTechnical[1]","pdf"=>"Y","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."products/incs/technical.php","selectlink"=>"pmtechnical"],
 ["label"=>"Assembly","checked"=>"","editor"=>"productAssembly[1]","pdf"=>"Y","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."products/incs/assembly.php","selectlink"=>"pmassembly"],
 ["label"=>"Xtra Fields","checked"=>"","editor"=>"","pdf"=>"","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."products/incs/xfieldsedit.php","selectlink"=>"N"],
// ["label"=>"Highlights","checked"=>"","editor"=>"","pdf"=>"","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."products/incs/highlights.php","selectlink"=>"N"],
 ["label"=>"Similar","checked"=>"","editor"=>"","pdf"=>"","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."products/incs/similar.php","selectlink"=>"N"],
 /*["label"=>"Upsell","checked"=>"","editor"=>"","pdf"=>"","include"=>$document_root.$adminSetPath.$adminTemplateSetPath."products/incs/upsell.php","selectlink"=>"N"],*/
];

include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/loadTabs.php');

?>
<?php
include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/aicontent.php');
?>
<div class="view_canvas">
<form id="mainForm"> 
 <?=$radioTabs;?>
 <div class="viev_canvasTopDiv"><div class="viev_canvas_Header"><?=$headT;?> <?=$prefix;?></div></div>
 <div class="formInputDiv">
		<div class="label dib txA_l">Product Name:</div>
		<input name="name_1" autocomplete="off" class="formInput" type="text" value="<?=$dataRes['name_1'];?>">
	</div>
 <div class="artTabs">
  <?=$menuTabs;?>
  <div class="artTabRest"></div>
 </div>
 <div class="artViewsWrapper">
  <?=$contentTabs;?>
 </div>
</form>
</div>
<div class="mainCanvasBottom">
<form id="actionForm">
 <input type="hidden" name="randkey" value="<?=$randKey;?>">  
 <input type="hidden" name="checkSum" value="<?=$checkSum;?>">
	<input type="hidden" name="cmd" value="<?=$cmdVar;?>">
	<input type="hidden" name="id_item" value="<?=$id_item;?>">
	<input type="hidden" id="templateComponents" name="templateComponents" value='<?=$dataRes['templateComponents'];?>'>
	<input type="hidden" id="similar" name="similar" value="<?=$usedSimilarIDs;?>">	
	<input type="hidden" id="upsell" name="upsell" value="">	
	<input name="fileUploadSettingId[img]" id="fileUploadSettingId_prod" value="products" type="hidden">
	<input name="fileUploadSettingId[misc]" id="fileUploadSettingId_misc" value="productsMisc" type="hidden">
	<input name="fileUploadSettingId[gallery]" id="fileUploadSettingId_gallery" value="productsGallery" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_ITEM;?>" type="hidden">
	<input name="uniqueID" id="uniqueID" value="<?=$id_item;?>" type="hidden">
 <input name="sid" id="sid" value="<?=$sid;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="button" value="Back" class="btn" data-onclick="<?=$refferalURL;?>">
 
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input type="hidden" name="refferalURL" value="<?=$refferalURL;?>">	
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>	
</div>
<script>
//saveBtnEnable();
window.CKEDITOR_IMAGE_BROWSER_URL = '<?=$pathAdminSlash;?>image_uploader.php';
window.CKEDITOR_PDF_BROWSER_URL = '<?=$pathAdminSlash;?>pdf_uploader.php';
window.CKEDITOR_ADMIN_SLASH = '<?=$pathAdminSlash;?>';

/*----*/

$( function() {
 $('[id^=hitemselector]').each(function(){
  $(this).css("order",$(this).attr('data-order'));
 });

 $('[id^=upitstemselector]').each(function(){
  $(this).css("order",$(this).attr('data-order'));
 });  


	$('.multiImgWrapper_gallery').sortable({
  items: '[id^=imagesWrapper_gallery_]:not(#imagesWrapper_gallery_0)',
		tolerance: 'pointer'
	});

	$('.multiImgWrapper_options').sortable({
  items: '[id^=imagesWrapper_options_]:not(#imagesWrapper_options_0)',
		tolerance: 'pointer'
	});
  
 $('[id^=selectedDependantXFGroups],#unSelectedDependantXFGroups').sortable({
		tolerance: 'pointer',
		connectWith:'[id^=selectedDependantXFGroups],#unSelectedDependantXFGroups',
  //items:'#dependantAllDivs [id^=dependantDiv] [id^=selectedDependantXFGroups] [id^=xfGroup]',
  receive: function(event, ui) {
   updateDependant();
  },  
		update: function( event, ui ) 
		{
			var idsDependantInOrder = $("[id^=selectedDependantXFGroups]").sortable('toArray', { attribute: 'data-selector' });
			$('#template_components_dep').val(idsDependantInOrder);
		}		
  
	});  
  
	$('#unSelectedSimilar,#selectedSimilar').sortable({
		tolerance: 'pointer',
		connectWith:'#unSelectedSimilar,#selectedSimilar',
		//cancel:'.headdisable'
		update: function( event, ui ) 
		{
			var idsInOrder = $("#selectedSimilar").sortable('toArray', { attribute: 'data-pridsim' });
			$('#similar').val(idsInOrder);
			//$('#datachange').val("true");saveBtnEnable();
   datachange=true;saveBtnEnable();
		}					
	});		
 
	$('#unSelectedUpSellP,#selectedUpSellP').sortable({
		tolerance: 'pointer',
		connectWith:'#unSelectedUpSellP,#selectedUpSellP',
		//cancel:'.headdisable'
		update: function( event, ui ) 
		{
   
			var idsInOrder = $("#selectedUpSellP").sortable('toArray', { attribute: 'data-prid' });
			//$('#upsell').val(idsInOrder);
			//$('#datachange').val("true");saveBtnEnable();
   datachange=true;saveBtnEnable();
		},  
		receive: function( event, ui ) {
			var parent_id=ui.item.parent().attr('id');
			if($('#'+parent_id).is('[id^=selectedHUpSellP]')){
				$(this).find('[id^=upsitemselector]').find('[id^=used]').val("true");
			}
			else{
				$(this).find('[id^=upsitemselector]').find('[id^=used]').val("false");
			}			
   datachange=true;saveBtnEnable();
		}			
	});	

	$('#unSelectedHighlightXF,#selectedHighlightXF').sortable({
		tolerance: 'pointer',
		connectWith:'#unSelectedHighlightXF,#selectedHighlightXF',
		receive: function( event, ui ) {
			var parent_id=ui.item.parent().attr('id');
			if($('#'+parent_id).is('[id^=selectedHighlightXF]')){
				$(this).find('[id^=hitemselector]').find('[id^=used]').val("true");
			}
			else{
				$(this).find('[id^=hitemselector]').find('[id^=used]').val("false");
			}			
		}			
	});	
 
	function findFirstChild()
 {
  $('#multiImgWrapper_prod [id^=gr_imagesWrapper_prod_]:not(#gr_imagesWrapper_prod_X)').each(function(){
   $(this).find('[id^=imagesWrapper_prod_]:first').addClass("firstChildImg");
   $(this).find('[id^=imagesWrapper_prod_]').not(':first').removeClass("firstChildImg");
  });
 }
 
function addRemGroup()
 {
  var optionsGroups = $('#multiImgWrapper_prod [id^=gr_imagesWrapper_prod_]:not(#gr_imagesWrapper_prod_X)').sortable('option');
  var lastGr=1;
  var lastb1Gr=1;  
  grElementsIDs = $('#multiImgWrapper_prod').find('[id^=gr_imagesWrapper_prod_]:not(#gr_imagesWrapper_prod_X)').map(function() {return this.id.split('gr_imagesWrapper_prod_').filter(Boolean);}).toArray(); 
  maxGrId=Math.max.apply(Math,grElementsIDs);
  var nextGrID=+maxGrId+1;
  if(grElementsIDs.length>=3)
  {
   lastGr=grElementsIDs.pop();
   lastb1Gr=grElementsIDs.pop();
   if($('#multiImgWrapper_prod #gr_imagesWrapper_prod_'+lastGr).find('[id^=imagesWrapper_prod_]').length===0 && $('#multiImgWrapper_prod #gr_imagesWrapper_prod_'+lastb1Gr).find('[id^=imagesWrapper_prod_]').length===0)
   {$('#multiImgWrapper_prod #gr_imagesWrapper_prod_'+lastGr).remove();}
   if($('#multiImgWrapper_prod #gr_imagesWrapper_prod_'+lastGr).find('[id^=imagesWrapper_prod_]').length!==0)
   {
    newAppendGroup=$('<div id="gr_imagesWrapper_prod_'+nextGrID+'" class="group_imagesWrapper" data-grid="'+nextGrID+'"><div class="grImg">Group<div class="grCol_'+nextGrID+'"></div></div></div>');
    newAppendGroup.sortable(optionsGroups).insertAfter($('#multiImgWrapper_prod [id^=gr_imagesWrapper_prod_]').last());
   }       
  }
  else{
   lastGr=grElementsIDs.pop();
   if($('#multiImgWrapper_prod #gr_imagesWrapper_prod_'+lastGr).find('[id^=imagesWrapper_prod_]').length!==0)
   {
    newAppendGroup=$('<div id="gr_imagesWrapper_prod_'+nextGrID+'" class="group_imagesWrapper" data-grid="'+nextGrID+'"><div class="grImg">Group<div class="grCol_'+nextGrID+'"></div></div></div>');
    newAppendGroup.sortable(optionsGroups).insertAfter($('#multiImgWrapper_prod [id^=gr_imagesWrapper_prod_]').last());
   }   
  }
  if ($('#multiImgWrapper_prod #gr_imagesWrapper_prod_'+nextGrID).hasClass("ui-sortable")) {
   $('#multiImgWrapper_prod [id^=gr_imagesWrapper_prod_]:not([id^=gr_imagesWrapper_prod_][id$=_X])').sortable('refresh'); 
  }
  if ($('#multiImgWrapper_prod').hasClass("ui-sortable")) {
   $('#multiImgWrapper_prod').sortable('refresh'); 
  }  
 }


findFirstChild();
  
 $('#multiImgWrapper_prod').sortable({
  items: '[id^=gr_imagesWrapper_prod_]:not([id^=gr_imagesWrapper_prod_][id$=_X])',
		tolerance: 'pointer',
		//connectWith:'#multiImgWrapper_prod [id^=gr_imagesWrapper_]',
  update: function( event, ui )
  {
   addRemGroup();
   findFirstChild();
   datachange=true;saveBtnEnable();
  }
 });
  

 $('#multiImgWrapper_prod [id^=gr_imagesWrapper_prod_]:not([id^=gr_imagesWrapper_prod_][id$=_X])').sortable({
  items: '[id^=imagesWrapper_prod_]:not(#imagesWrapper_prod_X)',
		tolerance: 'pointer',
  connectWith:'#multiImgWrapper_prod [id^=gr_imagesWrapper_prod_]',
  appendTo: "parent",
  change: function( event, ui )
  {
   addRemGroup();
   findFirstChild();
   datachange=true;saveBtnEnable();
  } ,
  update: function( event, ui )
  {
   addRemGroup();
   findFirstChild();
   $('#saveData').removeClass("dn");
   $('#multiImgWrapper_prod [id^=gr_imagesWrapper_prod_]:not(#gr_imagesWrapper_prod_X)').sortable('refresh');    
  },
  receive: function(event, ui) {
    var grID=$(this).attr('id');
    var restpartsgrID = grID.split('gr_imagesWrapper_prod_').filter(Boolean);
    
    var curr_id=ui.item.attr('id');
    var restpartsitemID = curr_id.split('imagesWrapper_prod_').filter(Boolean);
    count = $('[id^=multiImgWrapper_prod] #gr_imagesWrapper_prod_'+restpartsitemID+' [id^=imagesWrapper_prod_]').length;
    position=count+1;
    $('#'+curr_id+' #targetgr_prod_'+restpartsitemID).val(restpartsgrID);
  }
 });
 
 $('.bt_addgr').on('click', function() {
  var optionsGroups = $('#multiImgWrapper_prod [id^=gr_imagesWrapper_prod_]:not(#gr_imagesWrapper_prod_X)').sortable('option');
    
  grElementsIDs = $('#multiImgWrapper_prod').find('[id^=gr_imagesWrapper_prod_]:not(#gr_imagesWrapper_prod_X)').map(function() {return this.id.split('gr_imagesWrapper_prod_').filter(Boolean);}).toArray(); 
  maxGrId=Math.max.apply(Math,grElementsIDs); 
  nextGrIDbefore=+maxGrId+1;
  newAppendGroup=$('<div id="gr_imagesWrapper_prod_'+nextGrIDbefore+'" class="group_imagesWrapper" data-grid="'+nextGrIDbefore+'"><div class="grImg">Group<div class="grCol_'+nextGrIDbefore+'"></div></div></div>');
  newAppendGroup.sortable(optionsGroups).insertAfter($('#multiImgWrapper_prod [id^=gr_imagesWrapper_prod_X]'));
  $('#saveData').removeClass("dn");
  if ($('#multiImgWrapper_prod #gr_imagesWrapper_prod_'+nextGrIDbefore).hasClass("ui-sortable")) {
   $('#multiImgWrapper_prod [id^=gr_imagesWrapper_prod_]:not([id^=gr_imagesWrapper_prod_][id$=_X])').sortable('refresh'); 
  }
  if ($('#multiImgWrapper_prod').hasClass("ui-sortable")) {
   $('#multiImgWrapper_prod').sortable('refresh'); 
  }

 }); 


 
	$('#selectedXFGroups,#unSelectedXFGroups').sortable({
		tolerance: 'pointer',
		connectWith:'#selectedXFGroups,#unSelectedXFGroups',
		receive: function( event, ui ) {
			var parent_id=ui.item.parent().attr('id');
			if($('#'+parent_id).is('#selectedXFGroups')){
    var addID=ui.item.attr('id');
    var restparts = addID.split('xfGroup').filter(Boolean);
    newAppendDepDiv='<div id="dependantDiv'+restparts[0]+'">';
     newAppendDepDiv+='<div class="headdep">When any option from '+restparts[0]+' is selected prompt for:</div>';
     newAppendDepDiv+='<div id="selectedDependantXFGroups'+restparts[0]+'" class="connectedxfGroups"></div>';
     newAppendDepDiv+='<input type="hidden" name="parentSelected['+restparts[0]+']" value="ANYOPTION">';
     newAppendDepDiv+='<input type="hidden" name="prompt['+restparts[0]+']" value="TOGETHER">';
    newAppendDepDiv+='</div>';
    $('#dependantAllDivs').append(newAppendDepDiv);
    $('#selectedDependantXFGroups'+restparts[0]).sortable();
    $('#selectedDependantXFGroups'+restparts[0]).sortable('refresh');
			}
			else{
    var remID=ui.item.attr('id');
    var restparts = remID.split('xfGroup').filter(Boolean);    
    $('#dependantDiv'+restparts[0]).remove();
    $('#selectedDependantXFGroups'+restparts[0]).sortable();
    $('#selectedDependantXFGroups'+restparts[0]).sortable('refresh');
   }
			var parent_id=ui.item.parent().attr('id');
   console.log(parent_id);
			if($('#'+parent_id).is('[id^=unSelectedXFGroups]')){
				$(this).find('[id^=userselector]').find('[id^=temselector]').find('[id^=used]').val("false");
			}   
		}, 
		update: function( event, ui ) 
		{

		}
	});	
	
 function updateDependant()
 {
  $('[id^=dpen]').val('');
  $('[id^=linked]').html('');
  $('[id^=selectedDependantXFGroups]').each(function(){
   var parentID=$(this).attr('id').split('selectedDependantXFGroups').filter(Boolean);
   var IDs = [];
   $(this).find('[id^=xfGroup]').each(function(){
    var childID=$(this).attr('id').split('xfGroup').filter(Boolean);
    IDs.push(childID[0]);
   });
   var idsTXT=IDs.toString();
   $('[id^=dpen'+parentID[0]+']').val(idsTXT);
   if(idsTXT.length){$('[id^=linked'+parentID[0]+']').html('<div class="linkedCircle"></div>');}
  });
 }
 updateDependant();
 //
 var arrElements = [
  'used','xfSnippet','xfselected','xclude','pidxf','idxf','pid','pidus',
  'fileSystem','fileUploadSettingId','dependancy','dpen','targetplace',
  'stand','imageProduct','hintimage','hintcaption',
  'prodCaptiontxt','newImgName_xf_','existImgName_xf_'
 ]; 
 
/* 
$('[id^="itemselector"]').each(function() {
	const $block = $(this);
	const suffix = this.id.replace(/^itemselector/, '');
	const isUsed = String($block.data('used')) === "true";

	const selector = arrElements.map(field => 
		'[id^=' + field + '][id$=' + suffix + ']'
	).join(',');

	$(selector).prop('disabled', !isUsed);
}); 
*/

/*Marek
$('[id^="itemselector"]').each(function() {
	const $block = $(this);
	const suffix = this.id.replace(/^itemselector/, '');
	const isInsideUserSelector = $block.closest('[id^=userselector]').length > 0;

	arrElements.forEach(function(field) {
		$('[id^=' + field + ']').filter(function() {
			return this.id.includes(suffix);
		}).prop('disabled', !isInsideUserSelector);
	});
});
*/
 /*
 $('[id^="itemselector"]').each(function() {
  let $block = $(this);
  let suffix = $block.attr('id').replace(/^itemselector/, '');
  let isUsed = $block.data('used') === true || $block.data('used') === "true";

  arrElements.forEach(function(field) {
   $('[id^=' + field + '][id$=' + suffix + ']').prop('disabled', !isUsed);
   $('textarea[id^=' + field + '][id$=' + suffix + ']').prop('disabled', !isUsed);
   $('select[id^=' + field + '][id$=' + suffix + ']').prop('disabled', !isUsed);
  });
 }); 
 */
 /*$('[id^="itemselector"]').each(function() {
  let $block = $(this);
  let fullID = $block.attr('id'); // np. itemselector125_0_128N, itemselectorCOLOUR125_0_128
  let suffix = fullID.replace(/^itemselector/, ''); // zostaje np. 125_0_128N lub COLOUR125_0_128

  // Znajdujemy dopasowany input hidden [id^=used] i kończący się na ten suffix
  let $used = $('[id^=used][id$=' + suffix + ']');

  let isUsed = ($used.length && $used.val() === "true");

  // 🔁 Przełączanie disabled na podstawie statusu
  arrElements.forEach(function(field) {
   $('[id^=' + field + '][id$=' + suffix + ']').prop('disabled', !isUsed);
   $('textarea[id^=' + field + '][id$=' + suffix + ']').prop('disabled', !isUsed);
   $('select[id^=' + field + '][id$=' + suffix + ']').prop('disabled', !isUsed);
  });
 }); */
/*
 $('[id^="useremainingselector"]').each(function() {
  $(this).find('[id^="itemselector"]').each(function() {
   let fullId = $(this).attr('id'); // np. itemselector125_0_142
   let suffix = fullId.replace(/^itemselector/, ''); // 125_0_142

   arrElements.forEach(function(field) {
    // Szeroki selektor: znajdź wszystko, co zawiera field i suffix w tej kolejności
    $('[id*="'+field+'"][id*="'+suffix+'"]').each(function(){
     $(this).prop('disabled', true);
    });
   });
  });
 });
*/


	$("[id^=ssh]").each(function(){
		var addSSHID = $(this).attr('id');
		var restparts1 = addSSHID.split('_').filter(Boolean);  
		var restparts2 = restparts1[0].split('ssh').filter(Boolean);  
		var uposelID = restparts1[1];
		var target = restparts2[0];

		$('#userselector'+target+uposelID+', #useremainingselector'+target+uposelID).sortable({
			tolerance: 'pointer',
			connectWith: '.connectedXF'+target+uposelID,
			delay: 150,

			receive: function(event, ui){
				var parent_id = ui.item.parent().attr('id');
				var elDisStat = ui.item;

				var isUserSelector = $('#'+parent_id).is('[id^=userselector]');
				elDisStat.find('[id^=used]').val(isUserSelector ? "true" : "false");

				// 5. Ustaw disabled/false dla pól z tablicy arrElements
				arrElements.forEach(function(field){
					elDisStat.find('[id^='+field+'], textarea[id^='+field+'], select[id^='+field+']')
						.prop('disabled', !isUserSelector);
				});

				// 6. Obsługa pól newImgName_xf... i existImgName_xf...
				elDisStat.find('[id^=used]').each(function(){
					var usedID = $(this).attr('id'); // np. used125_0_22
					var suffix = usedID.replace(/^used/, ''); // zostaje 125_0_22

					$('#newImgName_xf'+suffix).prop('disabled', !isUserSelector);
					$('#existImgName_xf'+suffix).prop('disabled', !isUserSelector);
				});

				datachange = true;
				saveBtnEnable();
			},

			stop: function(event, ui){
				datachange = true;
				saveBtnEnable();
			}
		});
	});
 
 



 
 /*$("[id^=ssh]").each(function(){
  var addSSHID=$(this).attr('id');
  var restparts1 = addSSHID.split('_').filter(Boolean);  
  var restparts2 = restparts1[0].split('ssh').filter(Boolean);  
  var uposelID=restparts1[1];
  var target=restparts2[0];

  $('#userselector'+target+uposelID+', #useremainingselector'+target+uposelID).sortable({
   tolerance: 'pointer',
   connectWith: '.connectedXF'+target+uposelID,
   delay: 150,

   receive: function(event, ui){
    var parent_id = ui.item.parent().attr('id');
    var elDisStat = ui.item;

    if($('#'+parent_id).is('[id^=userselector]')){
     elDisStat.find('[id^=used]').val("true");
     $.each(arrElements, function(index, item){
      elDisStat.find('[id^='+item+']').prop('disabled', false);
     });
    } else {
     elDisStat.find('[id^=used]').val("false");
     $.each(arrElements, function(index, item){
      elDisStat.find('[id^='+item+']').prop('disabled', true);
     });
    }
    datachange = true;
    saveBtnEnable();
   },

   stop: function(event, ui){
    datachange = true;
    saveBtnEnable();
   }
  });
 });*/
 
 $('[id^=ch_expshrink]').on("change",function(){
  //if($(this).is(":checked")){$('[id^=selectedDependantXFGroups]').removeClass("shortView");}
  //else{$('[id^=selectedDependantXFGroups]').addClass("shortView");}
 });

 //var search = document.getElementById("productDetailsSnippet");
 //var els = document.querySelectorAll(".productDetailsSnippetListItem"); 
 var search = document.querySelector('[id^="productDetailsSnippet"]');
 var els = document.querySelectorAll('[class^="productDetailsSnippetListItem"]');


 search.addEventListener("keyup", function() {
  Array.prototype.forEach.call(els, function(el) {
   if (el.textContent.toLowerCase().trim().indexOf(search.value.toLowerCase()) > -1)
    {el.style.display = 'block';}
   else {el.style.display = 'none';}
  });
 });	
 

 
});
</script>
