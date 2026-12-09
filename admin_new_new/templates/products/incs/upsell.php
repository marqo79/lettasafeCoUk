<?php
$urlXF="http://lettasafe2021/admin_new/o/products/upsellxf.php";
$urlXF=$pathAdminSlash."o/products/upsellxf.php";
$allProdWithUpsellMark=getUpsellForProdID($id_item);
//printR($allProdWithUpsellMark);
$path_To_Default_Sim_Images_Slash=$pathToShopimages.$fileUploadSetting["products"]["subfolders"]["normal"]["path"];
$unUsedUpsell="";
$usedUpsell="";
foreach($allProdWithUpsellMark["UNUSED"] as $mUnUsedUpsell=>$tUnUsedUpsellData)
{
 //printR($tUnUsedUpsellData);
 $imageProd=$tUnUsedUpsellData["image"];
 $imgDefaultSrc=checkIfFileExists($path_To_Default_Sim_Images_Slash,$imageProd,"placeholder.jpg");
 $unUsedUpsell.='<div data-mainpid="'.$id_item.'" data-prid="'.$mUnUsedUpsell.'" id="upsitemselector'.$mUnUsedUpsell.'" class="default'.$mUnUsedUpsell.'" data-url="'.$urlXF.'">';
  $unUsedUpsell.='<div class="xfHname font11">';
   $unUsedUpsell.='<img width="70" height="70" id="imgProd'.$tUnUsedUpsellData["id_item"].'" src="'.$imgDefaultSrc["fullPath"].'">';
   $unUsedUpsell.='<div>'.$tUnUsedUpsellData["code"].' - '.$tUnUsedUpsellData["name"].'</div>';
  $unUsedUpsell.='</div>';
 $unUsedUpsell.='</div>';		
}
$upsellIDs=[];
foreach($allProdWithUpsellMark["USED"] as $mUsedUpsell=>$tUsedUpsellData)
{
 $imageProd=$tUsedUpsellData["image"];
 $upsellIDs[]=$tUsedUpsellData["id_item"];
 $imgDefaultSrc=checkIfFileExists($path_To_Default_Sim_Images_Slash,$imageProd,"placeholder.jpg");
 $usedUpsell.='<div data-mainpid="'.$id_item.'" data-prid="'.$mUsedUpsell.'" id="upsitemselector'.$mUsedUpsell.'" class="default'.$mUsedUpsell.'" data-url="'.$urlXF.'">';
  $usedUpsell.='<div class="xfHname font11">';
   $usedUpsell.='<img width="70" height="70" id="imgProd'.$tUsedUpsellData["id_item"].'" src="'.$imgDefaultSrc["fullPath"].'">';
   $usedUpsell.='<div>'.$tUsedUpsellData["code"].' - '.$tUsedUpsellData["name"].'</div>';
  $usedUpsell.='</div>';
 $usedUpsell.='</div>';		
}
$usedUpsellIDs="";
$usedUpsellIDs=implode(",",$upsellIDs);
?>
<div class="headdisable">REMAINING PRODUCTS</div>
<div id="unSelectedUpSellP" class="connectedUpsell"><?=$unUsedUpsell;?></div>
<div class="headdisable">SELECTED UPSELL PRODUCT</div>
<div id="selectedUpSellP" class="connectedUpsell"><?=$usedUpsell;?></div>		