<?php
$pid=@$_REQUEST['id_item'];
$pidupsell=@$_REQUEST['pidupsell'];
if(!empty((int)@$_REQUEST['id_item'])){$pid=(int)@$_REQUEST['id_item'];}else{$pid=0;}
$prod = new Product($pid,0);
$pcode=$prod->getProductCode();
$images=$prod->getProductMainPx();
if(!empty($pcode)){
 $priceType="";
 $price='Call us';
 $funcNamePrice="getProduct".$accType."NetPrice";
 //$prod->$funcNamePrice();
 $priceNet= number_format($prod->$funcNamePrice(),2, '.', '');
 $price= number_format($prod->$funcNamePrice()*(1+$defaultVatRate/100),2, '.', '');

 if($accType=="trade")
 {
  $price= number_format($prod->$funcNamePrice()*(1-$discount/100),2, '.', '');
  $priceType="NET with ".($discount + 0)."% discount";
 }
 $allXFGroups=getAllRecwithIDasKey("select selector_efg,selectionmode_efg,selecetxt_efg,name_efg,efg_xtrainfo,imageMaxSize,imageResizeRatio,efield,standalone_efg from extrafield_groups order by efield desc,id_sec asc","selector_efg");
 $allXFields=getAllRecwithIDasKey("SELECT x.id_item as xid_item,xp.position,xp.id_item as pid_item,xp.id_prod,x.name_ef,"
 . "x.retailNetPrice_ef,x.tradeNetPrice_ef,"
 . "x.colour_code,x.targetplace,x.user_entry,x.canbuy,"
 . "xp.dependant_excluded,xp.moreInfoSnippet,xp.xfselected,"
 . "x.hintimage as defaultHintImage,"
 . "xp.hintimage as prodHintImage,"
 . "xp.hintimage_show,x.captiontxt as defaultCaptiontxt,"
 . "xp.captiontxt as prodCaptiontxt,"
 . "xp.captiontxt_show,"
 . "x.typeEntry,x.promptText,x.validationError,"
 . "x.functionName,"
 . "x.limitFromChar,x.limitToChar,"
 . "x.validateNFrom,x.validateNTo, '' as dependantGroups from extrafields as x left join products_extrafields as xp on xp.id_item=x.id_item and xp.id_prod=".$pid." where xp.id_prod=".$pid." order by xp.position ASC,x.targetplace;","targetplace",1);

 //printR($allXFGroups);
 $tmplWithDep=[];
 if(!empty($prod->getProductTemplates()))
 {
  $tmplWithDep= json_decode($prod->getProductTemplates(),true);
 }
 //printR($tmplWithDep);
 foreach($tmplWithDep as $m=>$t)
 {
  $dependantOptions=[];
  if(count($t["dependant"])>0){
   foreach($t["dependant"] as $vvv){
    $dependantOptions[$vvv]=["selector_efg"=>$allXFGroups[$vvv]["selector_efg"],"selecetxt_efg" =>$allXFGroups[$vvv]["selecetxt_efg"],"name_efg" =>strtoupper($allXFGroups[$vvv]["name_efg"]),"efg_xtrainfo"=>$allXFGroups[$vvv]["efg_xtrainfo"],"selectionmode_efg"=>$allXFGroups[$vvv]["selectionmode_efg"],"rule"=>[$t["rule"]["parentSelected"],$t["rule"]["prompt"]]];
   }
  }
  if($allXFGroups[$m]["efield"]=='Y'){
   $divXFAr[]=["selector_efg"=>$m,"selecetxt_efg"=>$allXFGroups[$m]["selecetxt_efg"],"name_efg"=>strtoupper($allXFGroups[$m]["name_efg"]),"efg_xtrainfo"=>$allXFGroups[$m]["efg_xtrainfo"],"selectionmode_efg"=>$allXFGroups[$m]["selectionmode_efg"],"standalone_efg"=>$allXFGroups[$m]["standalone_efg"],"depGroups"=>$dependantOptions];
  }
 }
 $divXFAr[]=["selector_efg"=>"SUMMARY","selecetxt_efg"=>"","name_efg"=>"SUMMARY","efg_xtrainfo"=>"","selectionmode_efg"=>"CART","standalone_efg"=>"","depGroups"=>[]];
 //printR($divXFAr); 
 include($document_root.$templateSetPath."includes/customisebuy.php");
 ?>
 <div class="">
  <form method="post" id="addToCartData" action="<?=$pathslash;?>sendData.php">
   <input type="hidden" id="robots" name="robots" value="">
   <input type="hidden" name="pid" value="<?=$pid;?>">
  <input type="hidden" name="upsell_cartline_id" value="<?=$upsell_cartline_id;?>">
   <input type="hidden" name="pidupdsell" value="<?=$pidupsell;?>">
   <input type="hidden" name="qty" value="1">
   <input type="hidden" name="pcode" value="<?=$pcode;?>">
   <input type="hidden" id="basePriceNet" name="basePriceNet" value="<?=$priceNet;?>">
   <input type="hidden" id="basePriceDisplay" name="basePriceDisplay" value="<?=$price;?>">
   <input type="hidden" id="productComponents" name="productComponents" value="[]">
   <input type="hidden" id="templateComponents3333333333" name="templateComponents" value="">
   <input type="hidden" name="cmd" value="addBasketAdmin">
   <input type="hidden" name="returnURL" value="<?=$pathAdminSlash;?>customers/createorder.php">
  </form>
  
	</form>  
 </div>
 <?php
}
else
{
 header("Location: ".$pathAdminSlash."o/products/abcview.php");
}

