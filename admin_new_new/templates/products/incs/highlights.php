<?php
$unUsedHighlightsXF="";
$usedHighlightsXF="";
//printR($prodExFieldsAllGroups);
foreach($prodExFieldsAllGroups["N"]["USED"]["STANDALONE"] as $mUnUsedHL=>$tUnUsedHLData)
{
 //printR($tUnUsedHLData);
 $pathXFImagesD=$pathToShopimages.$fileUploadSetting["xf".$tUnUsedHLData["settings"]["selector_efg"]]["subfolders"]["normal"]["path"];
 $xfFieldHLUsedNotSelectedAr[$mUnUsedHL]=[];
 if(array_key_exists("UNSELECTED", $tUnUsedHLData["options"][0])){
  //echo 'l';
  ksort($prodExFieldsAllGroups["N"]["USED"]["STANDALONE"]["HIGHLIGHT"]["options"][0]["UNSELECTED"]);
  //printR($prodExFieldsAllGroups["N"]["USED"]["STANDALONE"]["HIGHLIGHT"]);
  foreach($tUnUsedHLData["options"][0]["UNSELECTED"] as $m=>$t)
  {
   $imgDefaultSrc=checkIfFileExists($pathXFImagesD,$t["defaultHintImage"],"placeholderwhite.jpg");
   $unUsedHighlightsXF.='<div data-selector="'.$m.'" id="hitemselector'.$m.'" class="default'.$m.'" data-order="'.$m.'">';
    $unUsedHighlightsXF.='<div class="xfHname font11">';
     $unUsedHighlightsXF.='<img width="40" height="40" class="imgHhint" src="'.$imgDefaultSrc["fullPath"].'">';
     $unUsedHighlightsXF.='<div>'.$t["defaultCaptiontxt"].'</div>';
    $unUsedHighlightsXF.='</div>';
    $unUsedHighlightsXF.='<input type="hidden" name="itemsave['.$id_item.'][0]['.$m.'][targetplace]" value="'.$t["targetplace"].'">';
    $unUsedHighlightsXF.='<input type="hidden" name="itemsave['.$id_item.'][0]['.$m.'][idxf]" value="'.$t["xid_item"].'">';
    $unUsedHighlightsXF.='<input type="hidden" id="used'.$t["xid_item"].'" name="itemsave['.$id_item.'][0]['.$m.'][used]" value="false">';
    $unUsedHighlightsXF.='<input type="hidden" name="itemsave['.$id_item.'][0]['.$m.'][pidus]" value="0">';    
    $unUsedHighlightsXF.='<input type="hidden" name="itemsave['.$id_item.'][0]['.$m.'][prodCaptiontxt]" value="">';
    $unUsedHighlightsXF.='<input type="hidden" iname="itemsave['.$id_item.'][0]['.$m.'][imageProduct]" value="">';
    $unUsedHighlightsXF.='<input type="hidden" name="itemsave['.$id_item.'][0]['.$m.'][hintimage_show]" value="DEFAULT">';
    $unUsedHighlightsXF.='<input type="hidden" name="itemsave['.$id_item.'][0]['.$m.'][captiontxt_show]" value="DEFAULT">';
    //$unUsedHighlightsXF.='<input type="hidden" name="itemsave['.$id_item.']['.$m.'][dposition]" value="'.$m.'">';
    $unUsedHighlightsXF.='<input type="hidden" name="itemsave['.$id_item.'][0]['.$m.'][stand]" value="STANDALONE">';
   $unUsedHighlightsXF.='</div>';
  }
 }
 if(array_key_exists("SELECTED", $tUnUsedHLData["options"][0])){
  ksort($prodExFieldsAllGroups["N"]["USED"]["STANDALONE"]["HIGHLIGHT"]["options"][0]["SELECTED"]);
  foreach($tUnUsedHLData["options"][0]["SELECTED"] as $m=>$t)
  {
   $imgDefaultSrc=checkIfFileExists($pathXFImagesD,$t["defaultHintImage"],"placeholderwhite.jpg");
   $usedHighlightsXF.='<div data-selector="'.$m.'" id="hitemselector'.$m.'" class="default'.$m.'" data-order="'.$m.'">';
    $usedHighlightsXF.='<div class="xfHname font11">';
     $usedHighlightsXF.='<img width="40" height="40" id="imgDefaultHint'.$t["xid_item"].'" class="imgHhint" src="'.$imgDefaultSrc["fullPath"].'">';
     $usedHighlightsXF.='<div>'.$t["defaultCaptiontxt"].'</div>';
    $usedHighlightsXF.='</div>';
    $usedHighlightsXF.='<input type="hidden" name="itemsave['.$id_item.'][0]['.$m.'][targetplace]" value="'.$t["targetplace"].'">';
    $usedHighlightsXF.='<input type="hidden" id="idxf'.$t["xid_item"].'" name="itemsave['.$id_item.'][0]['.$m.'][idxf]" value="'.$t["xid_item"].'">';
    $usedHighlightsXF.='<input type="hidden" id="used'.$t["xid_item"].'" name="itemsave['.$id_item.'][0]['.$m.'][used]" value="true">';
    $usedHighlightsXF.='<input type="hidden" name="itemsave['.$id_item.'][0]['.$m.'][pidus]" value="0">';    
    $usedHighlightsXF.='<input type="hidden" id="prodCaptiontxt'.$t["xid_item"].'" name="itemsave['.$id_item.'][0]['.$m.'][prodCaptiontxt]" value="">';
    $usedHighlightsXF.='<input type="hidden" id="imageProduct'.$t["xid_item"].'" name="itemsave['.$id_item.'][0]['.$m.'][imageProduct]" value="">';
    $usedHighlightsXF.='<input type="hidden" id="hintimage'.$t["xid_item"].'" name="itemsave[['.$id_item.'][0]['.$m.'][hintimage_show]" value="DEFAULT">';
    $usedHighlightsXF.='<input type="hidden" id="hintcaption'.$t["xid_item"].'" name="itemsave['.$id_item.'][0]['.$m.'][captiontxt_show]" value="DEFAULT">';
    $usedHighlightsXF.='<input type="hidden" id="dposition'.$t["xid_item"].'" name="itemsave['.$id_item.'][0]['.$m.'][dposition]" value="'.$m.'">';
    $usedHighlightsXF.='<input type="hidden" name="itemsave['.$id_item.'][0]['.$m.'][stand]" value="STANDALONE">';
   $usedHighlightsXF.='</div>';			
  }
 }	
}
?>
<div class="headdisable">NOT USED HIGHLIGHTS</div>
<div id="unSelectedHighlightXF" class="connectedxfGroups"><?=$unUsedHighlightsXF;?></div>
<div class="headdisable">SELECTED PRODUCT HIGHLIGHTS</div>
<div id="selectedHighlightXF" class="connectedxfGroups"><?=$usedHighlightsXF;?></div>				