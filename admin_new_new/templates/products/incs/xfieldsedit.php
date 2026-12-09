<?php
//printR($prodExFieldsAllGroups);
$unUsedXFGroups="";  
$usedXFGroups="";
$usedXFDepGroups="";
$unUsedXFDepGroups="";
$unUsedXFGroups=createOptionsGroup($prodExFieldsAllGroups,"Y","UNUSED","STANDALONE",$id_item);
$usedXFGroups=createOptionsGroup($prodExFieldsAllGroups,"Y","USED","STANDALONE",$id_item);
//$usedXFDepGroups=createOptionsGroup($prodExFieldsAllGroups,"Y","USED","DEPENDANT",$id_item);
//$unUsedXFDepGroups=createOptionsGroup($prodExFieldsAllGroups,"Y","UNUSED","DEPENDANT",$id_item);

$dependantDivList="";
 
foreach($tmplWithDep as $md=>$td)
{
 if($md!=='HIGHLIGHT'){
  $dependantDivList.='<div id="dependantDiv'.$md.'">';
   $dependantDivList.='<div class="headdep">When any option from '.$md.' is selected prompt for:</div>';
   $dependantDivList.='<div id="selectedDependantXFGroups'.$md.'" class="connectedxfGroups">';
   if(array_key_exists($md, $tmplDep)){$dependantDivList.=$usedXFDepGroups;}
   $dependantDivList.='</div>';
   $dependantDivList.='<input type="hidden" name="parentSelected['.$md.']" value="ANYOPTION">';
   $dependantDivList.='<input type="hidden" name="prompt['.$md.']" value="TOGETHER">';
  $dependantDivList.='</div>';  
 }
}
$reqFieldsVal=["name_ef","colour_code","retailNetPrice_ef","tradeNetPrice_ef","canbuy","prodCaptiontxt","defaultCaptiontxt","captiontxt_show","defaultHintImage","prodHintImage","hintimage_show","user_entry"];
?>
<div class="headdisable">NOT USED GROUPS</div>
<div id="unSelectedXFGroups" class="connectedxfGroups"><?=$unUsedXFGroups;?></div>
<div class="headdisable">SELECTED PRODUCT GROUPS</div>
<div id="selectedXFGroups" class="connectedxfGroups"><?=$usedXFGroups;?></div>
<input type="checkbox" id="ch_expshrink" class="dn ch_expshrink" checked>
<div class="depManager dnn"><div class="viev_canvas_InnerHeader">Dependant Groups Manager</div><label for="ch_expshrink" id="expshrink" class="expshrinkOnOff"></label></div>
<div class="headdisable dnn">NOT USED DEPENDANT GROUPS</div>
<div id="unSelectedDependantXFGroups" class="connectedxfGroups dnn"><?=$unUsedXFDepGroups;?></div>

<div id="dependantAllDivs" class="dnn">
 <?=$dependantDivList;?>
</div>