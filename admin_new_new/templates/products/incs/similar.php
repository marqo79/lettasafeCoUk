<?php
$allProdWithSimilarMark=getSimilarForProdID($id_item);
//printR($allProdWithSimilarMark);
$path_To_Default_Sim_Images_Slash=$pathToShopimages.$fileUploadSetting["products"]["subfolders"]["normal"]["path"];
$unUsedSimilar="";
$usedSimilar="";
foreach($allProdWithSimilarMark["UNUSED"] as $mUnUsedSim=>$tUnUsedSimData)
{
 //printR($tUnUsedSimData);
 $imageProd=$tUnUsedSimData["image"];
 $imgDefaultSrc=checkIfFileExists($path_To_Default_Sim_Images_Slash,$imageProd,"placeholder.jpg");
 $unUsedSimilar.='<div data-pridsim="'.$mUnUsedSim.'" id="hitemselector'.$mUnUsedSim.'" class="default'.$mUnUsedSim.'">';
  $unUsedSimilar.='<div class="xfHname font11">';
   $unUsedSimilar.='<img width="70" height="70" id="imgProd'.$tUnUsedSimData["id_item"].'" src="'.$imgDefaultSrc["fullPath"].'">';
   $unUsedSimilar.='<div>'.$tUnUsedSimData["code"].' - '.$tUnUsedSimData["name"].'</div>';
  $unUsedSimilar.='</div>';
 $unUsedSimilar.='</div>';		
}
$similarIDs=[];
foreach($allProdWithSimilarMark["USED"] as $mUsedSim=>$tUsedSimData)
{
 $imageProd=$tUsedSimData["image"];
 $similarIDs[]=$tUsedSimData["id_item"];
 $imgDefaultSrc=checkIfFileExists($path_To_Default_Sim_Images_Slash,$imageProd,"placeholder.jpg");
 $usedSimilar.='<div data-pridsim="'.$mUsedSim.'" id="hitemselector'.$mUsedSim.'" class="default'.$mUsedSim.'">';
  $usedSimilar.='<div class="xfHname font11">';
   $usedSimilar.='<img width="70" height="70" id="imgProd'.$tUsedSimData["id_item"].'" src="'.$imgDefaultSrc["fullPath"].'">';
   $usedSimilar.='<div>'.$tUsedSimData["code"].' - '.$tUsedSimData["name"].'</div>';
  $usedSimilar.='</div>';
 $usedSimilar.='</div>';		
}
$usedSimilarIDs=implode(",",$similarIDs);
?>
<div class="headdisable">REMAINING PRODUCTS</div>
<div id="unSelectedSimilar" class="connectedxfGroups"><?=$unUsedSimilar;?></div>
<div class="headdisable">SELECTED SIMILAR PRODUCT</div>
<div id="selectedSimilar" class="connectedxfGroups"><?=$usedSimilar;?></div>					