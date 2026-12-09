<?php 
//$id_item=intval(@$_REQUEST['id_item']);
$mainpid=intval(@$_REQUEST['mpid']);
//echo '3:'.$id_item,' mpid:'.$mainpid;
//$id_item=97;
$dataItem = new Product($id_item,0);
$dataRes['template_components']=$dataItem->getProductTemplateComponents();
$dataRes['templateComponents']=$dataItem->getProductTemplates();
$tmplWithDep=[];
if(!empty($dataRes['templateComponents'])){$tmplWithDep= json_decode($dataRes['templateComponents'],true);}
else{$xfProductNamesGroupsAr=explode(",",$dataRes['template_components']);}
//printR($tmplWithDep);
$xfProductNamesGroupsAr=array_keys($tmplWithDep);
$xfProductNamesGroupsTxt="''";
if(count($xfProductNamesGroupsAr)>0){$xfProductNamesGroupsTxt="'".implode("','",$xfProductNamesGroupsAr)."'";}

$imUpsoldin=[];
$imUpsoldin=getProdIDUpsellingMe($id_item,$mainpid);
$prodExFieldsAllGroups["Y"]["UNUSED"]["STANDALONE"]=[];
$prodExFieldsAllGroups["Y"]["UNUSED"]["DEPENDANT"]=[];
$prodExFieldsAllGroups["Y"]["USED"]["STANDALONE"]=[];
$prodExFieldsAllGroups["Y"]["USED"]["DEPENDANT"]=[];
$prodExFieldsAllGroups["N"]["UNUSED"]["STANDALONE"]=[];
$prodExFieldsAllGroups["N"]["UNUSED"]["DEPENDANT"]=[];
$prodExFieldsAllGroups["N"]["USED"]["STANDALONE"]=[];
$prodExFieldsAllGroups["N"]["USED"]["DEPENDANT"]=[];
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
		$type=$rowall["efield"];
  
		$dependency="DEPENDANT";
		if($rowall["standalone_efg"]=='Y'){$dependency="STANDALONE";}
		$sort='UNUSED';
  //if(in_array($rowall["selector_efg"], $xfProductNamesGroupsAr, true)){$sort='USED';}
		if(in_array($rowall["selector_efg"], $xfProductNamesGroupsAr, true)|| in_array($rowall["selector_efg"], $tmplDepOnly,true) || $rowall["selector_efg"]=="HIGHLIGHT"){$sort='USED';}
  foreach($imUpsoldin as $mUpSold => $tUpSold)
  {
   //printR($tUpSold);
   $prodExFieldsAllGroups[$type][$sort][$dependency][$rowall["selector_efg"]]["options"][$tUpSold]=["SELECTED"=>[],"UNSELECTED"=>[]];
   $sqloptions="SELECT x.id_item as xid_item,xp.upsell_prod_id as upselID, xp.position,xp.id_prod,x.name_ef,x.retailNetPrice_ef,x.tradeNetPrice_ef,x.colour_code,x.targetplace,x.user_entry,x.canbuy,xp.dependant_excluded,x.hintimage as defaultHintImage,xp.hintimage as prodHintImage,xp.hintimage_show,x.captiontxt as defaultCaptiontxt,xp.captiontxt as prodCaptiontxt,xp.captiontxt_show,x.admin_note from extrafields as x left join products_extrafields as xp on xp.id_item=x.id_item and xp.id_prod=".$id_item." and xp.upsell_prod_id=".$tUpSold." where x.targetplace='".$rowall["selector_efg"]."' order by xp.id_prod desc,xp.position ASC,x.name_ef;";
   //echo $sqloptions;
   $resultalloptions = mysqli_query($pDB,$sqloptions);
   if(mysqli_num_rows($resultalloptions)>0)
   {
    while($rowOptionsAll = mysqli_fetch_assoc($resultalloptions))
    {
     //printR($rowOptionsAll);
     $selected="UNSELECTED";
     if(!is_null($rowOptionsAll["id_prod"])){$selected="SELECTED";}
     //printR($selected);
     //if(empty($rowOptionsAll["upselID"])){$rowOptionsAll["upselID"]=0;}
     $prodExFieldsAllGroups[$type][$sort][$dependency][$rowall["selector_efg"]]["options"][$tUpSold][$selected][$rowOptionsAll["xid_item"]]=$rowOptionsAll;
     //$prodExFieldsAllGroups[$type][$sort][$dependency][$rowall["selector_efg"]]["options"][$selected][$rowOptionsAll["xid_item"]]=$rowOptionsAll;
    }
   }		
   $prodExFieldsAllGroups[$type][$sort][$dependency][$rowall["selector_efg"]]["settings"]=$rowall;
  }
	}
 
}
?>
<div class="view_canvas">
 <form id="mainForm"> 
 <div class="viev_canvasTopDiv"><div class="viev_canvas_Header">XFields for </div></div>
 <div class="mainStructureView">
<?php
include($document_root.$adminSetPath.$adminTemplateSetPath."products/incs/xfieldsedit.php");
?>
 
 </div>
 </form>
</div>
<div class="mainCanvasBottom">
<form id="actionForm">
	<div class="naviBottom">
	<input type="hidden" name="cmd" value="saveXFUpsel">
	<input type="hidden" name="id_item" value="<?=$id_item;?>">
 <input name="uniqueID" id="uniqueID" value="<?=$id_item;?>" type="hidden">
	<input type="hidden" name="mainpid" value="<?=$mainpid;?>">
 <input name="fileUploadSettingId" id="fileUploadSettingId" value="products" type="hidden">
 <input name="fileSystem" id="fileSystem" value="products" type="hidden">
	<input type="hidden" id="template_components_dep" name="template_components_dep" value='<?=$dataRes['template_components'];?>'>	
 <input type="hidden" id="templateComponents" name="templateComponents" value='<?=$dataRes['templateComponents'];?>'>
 <input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
 <input id="saveXFUPData" type="button" value="Save" class="btn btnGreen dn">
	</div>
</form>
</div>  
<script>
 var datachangeXFUP=false;
 function saveBtnXFUPEnable(){
  //console.log('action7');
  if(datachangeXFUP===true){$('#saveXFUPData').removeClass("dn");}
  else{$('#saveXFUPData').addClass("dn");}
 } 
 
 $(':input:not("[id^=menuchk]")').on("keypress keydown change",function (e) {
  if( e.which === 8 || e.which === 46 ){datachangeXFUP=true;saveBtnXFUPEnable();}
  datachangeXFUP=true;saveBtnXFUPEnable();
 });  


 $('[id^=selectedDependantXFGroups],#unSelectedDependantXFGroups').sortable({
		tolerance: 'pointer',
		connectWith:'[id^=selectedDependantXFGroups],#unSelectedDependantXFGroups',
  //items:'#dependantAllDivs [id^=dependantDiv] [id^=selectedDependantXFGroups] [id^=xfGroup]',
  receive: function(event, ui) {
   updateDependant();
   datachangeXFUP=true;saveBtnXFUPEnable();
  },  
		update: function( event, ui ) 
		{
			var idsDependantInOrder = $("[id^=selectedDependantXFGroups]").sortable('toArray', { attribute: 'data-selector' });
			$('#template_components_dep').val(idsDependantInOrder);
   datachangeXFUP=true;saveBtnXFUPEnable();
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
   //console.log('146'+parent_id+' '+datachange);
			if($('#'+parent_id).is('[id^=unSelectedXFGroups]')){
				$(this).find('[id^=userselector]').find('[id^=temselector]').find('[id^=used]').val("false");
			}
   datachangeXFUP=true;saveBtnXFUPEnable();
   console.log('146'+parent_id+' '+datachange);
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
 
 $('[id^=ssh]:not([id$=_0])').removeClass('dnn'); 
 
$("[id^=ssh]").each(function(){
  var addSSHID=$(this).attr('id');
  var restparts1 = addSSHID.split('_').filter(Boolean);  
  var restparts2 = restparts1[0].split('ssh').filter(Boolean);  
  var uposelID=restparts1[1];
  var target=restparts2[0];
  //console.log('uposelID:'+uposelID+' target:'+target);
 
  $('[id^=userselector],[id^=useremainingselector]').each(function(){
   //console.log('ffff');
   //getTarget=$(this).data("target");
   //console.log(restparts[0]+' '+getTarget);
   $('#userselector'+target+uposelID+',#useremainingselector'+target+uposelID).sortable({
    //revert       : true,
    tolerance: 'pointer',
    connectWith:'.connectedXF'+target+uposelID,
    //cancel:'.headdisable',
    receive: function( event, ui ) {
     var parent_id=ui.item.parent().attr('id');
     var arrElements=['used','pidxf','idxf','pid','pidus','fileSystem','fileUploadSettingId','dependancy','targetplace','stand','imageProduct','hintimage','hintimage_show','hintcaption','captiontxt_show','hintimage_show','prodCaptiontxt'];
     if($('#'+parent_id).is('[id^=userselector]')){
      $(this).find('[id^=itemselector]').find('[id^=used]').val("true");
      var elDisStat=$(this).find('[id^=itemselector]');
      $.each(arrElements, function(index, item){
       //console.log('false:'+item+' ');
       elDisStat.find('[id^='+item+']').prop('disabled', false);
      });
      
     }
     else{
      $(this).find('[id^=itemselector]').find('[id^=used]').val("false");
      var elDisStat=$(this).find('[id^=itemselector]');
      $.each(arrElements, function(index, item){
       //console.log('true:'+item+' ');
       elDisStat.find('[id^='+item+']').prop('disabled', true);
      });      
     }
     datachangeXFUP=true;saveBtnXFUPEnable();
     datachange=true;saveBtnEnable();
    },
    stop:function( event, ui ) {datachangeXFUP=true;saveBtnXFUPEnable();datachange=true;saveBtnEnable();}
   });
  });
  
 });
</script>