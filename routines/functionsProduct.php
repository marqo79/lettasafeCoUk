<?php
/* function createXFEntry($xfData,$xfGroupData,array $selectedIDs) 
 * function formFieldsAskQuestionSave($pid,$returnURL) 
 * function formProdBuyDelivery() 
 * function formProdBuy($returnURL) 
 * function checkIfSimilarExist($pid,$pcode) 
 * function getSimilarForProdID($pid) 
 * function dotPointProd($classnr,$bulletno,$selecetxt_efg,$name_efg,$selector_efg,$efg_xtrainfo) 
 * function createXFPoints() 
 * function colorbox($pid,$options_order_part) 
 * function showProducts4Sorting($array,$pathToImgFolder) 
 * function getNameForUpsell($pidupsell) 
 * function getProdIDUpsellingMe($pidupsell,$pid="") 
 * function getUpsellForProdID($pid) 
 * function getCarouselSections() 
 * function getSectionsForProdIDPosition($pid) 
 * function getSectionsForProdID($pid) 
 * function getSimilar($pid) 
 * function getProdUpsoldToList($pid) 
 * function getProdMainImagesAllList($pid,$fullPath=true) 
 * function getProdMainImages($pid) 
 * function getGallery($pid) 
 * function getMisc($pid) 
 * function getXFData($idxf) 
 */

function createXFEntry($xfData,$xfGroupData,array $selectedIDs,$selectedOnly=false)
{
 //if($_SERVER['REMOTE_ADDR']==='37.31.8.44'){printR($xfData);}
 //printR($xfData);
 //$bttnAddToBasket=true;
 global $currSymbol,$imagesPath,$fileUploadSetting,$pathToShopimages,$pathslash;
 $checked="";
 $selectedIDs_xfid = array_column($selectedIDs, 'xfid');
 if (($key = array_search($xfData["xid_item"], $selectedIDs_xfid)) !== false) 
 {
  $checked=" checked ";
  $priceXFdisplay = number_format($selectedIDs[$key]['price'], 2, '.', '');
 }
 else
 {
  $priceXFdisplay=number_format($xfData["price_ef"],2, '.', '');
 }
 
 //if($accType=="trade"){$priceXFdisplay=number_format($xfData[$priceXFnetPref],2, '.', '');}

 $priceXFdisplayTxt=$currSymbol.$priceXFdisplay;
 if($priceXFdisplay==0){$priceXFdisplayTxt="FREE";}
 else{$priceXFdisplayTxt='<span class="prplus">+</span>'.$priceXFdisplayTxt;}
 $hintImg="";
 if(!empty($xfData["functionName"])){$priceXFdisplay=0;$priceXFnet=0;$priceXFdisplayTxt="TBC";}
 $funcRet="";
 $depChoiceDiv="";
 if(!empty($xfData["functionName"])){$funcRet="fc";}
 $moreInfo="";
 if(!empty($xfData["moreInfoSnippet"])){$moreInfoAr=explode(":",$xfData["moreInfoSnippet"]);$moreInfo=$moreInfoAr[0];}
 $xfselected_checked="";
 if($xfData["xfselected"]=='Y'){$xfselected_checked=" checked";}
 $caption="";

 
 switch($xfData["captiontxt_show"])
 {
  case "DEFAULT":
  {
   if($xfData["defaultCaptiontxt"]!=""){$caption=$xfData["defaultCaptiontxt"];}
   break;
  }
  case "PRODUCT": 
  {
   if($xfData["prodCaptiontxt"]!=""){$caption=$xfData["prodCaptiontxt"];}
   break;
  }
  case "N":
  default:
  {
   break;
  }
 }  
 switch($xfData["hintimage_show"])
 {
  case "DEFAULT":
  {
   $imgProdSrc=checkIfFileExists($pathToShopimages.$fileUploadSetting["xf".$xfData["targetplace"]]["subfolders"]["normal"]["path"],$xfData["defaultHintImage"],"placeholder.jpg");
   break;
  }
  case "PRODUCT":
  {
   $imgProdSrc=checkIfFileExists($pathToShopimages.$fileUploadSetting["pxf".$xfData["targetplace"]]["subfolders"]["normal"]["path"],$xfData["prodHintImage"],"placeholder.jpg");
   break;
  }
  case "X":
  case "N":
  default:
  {
   $imgProdSrc=checkIfFileExists("","","placeholder.jpg");
   break;
  }
 }
 if($imgProdSrc["status"]=='Y'){$hintImg=$imgProdSrc["fullPath"];}
 //printR($imgProdSrc);
 $colourBox = '';
 if(!empty($xfData["colour_code"])){$colourBox='<div class="colorbox" style="background-color:#'.$xfData["colour_code"].'" bis_skin_checked="1"></div>';}
 
 if (!empty($hintImg)) {
  $hintImgHTML = '<img src="'.$hintImg.'" alt="' . htmlspecialchars($xfData["name_ef"]) . '">';
 } 
 $hintImgHTML = '';
 if (!empty($hintImg)) {
  $hintImgHTML = '<img src="'.$hintImg.'" alt="' . htmlspecialchars($xfData["name_ef"]) . '">';
 }

 $captionHTML = '';
 if (!empty($caption)) {
  $captionHTML = '<span>'.$caption.'</span>';
 }
 $hintDiv='';
 if(!empty($hintImg)||!empty($caption)){
  $hintDiv='<div class="hntico"><img class="padd" style="right:4px; top:1px;" src="'.$pathslash.$imagesPath.'Bbulb.png" data-target="hnt_'.$xfData["xid_item"].'" alt="More Info"></div>
  <div class="hintwin" id="chnt_'.$xfData["xid_item"].'" style="display: none;">'.$hintImgHTML.$captionHTML.'</div>';
 }
 $userEntryBox='';
 if($xfData["user_entry"]=="Y"){$userEntryBox='<div><input  placeholder="'.$xfData["promptText"].'" type="hidden" id="uexfid_'.$xfData["xid_item"].'" data-name="ue['.$xfData["xid_item"].']" class="extfuser_enters" value=""></div>';}
 //<input id="buy_{$xfData["xid_item"]}" name="buy_{$xfData["xid_item"]}" type="hidden" value="N">
 echo <<<HTML
 <div class="divrec">
  <div class="fl divradio">
   <input class="calc colorcode xfield"
    id="xfid_{$xfData["xid_item"]}"
    type="{$xfGroupData["selectionmode_efg"]}" {$checked}
    name="xfname[{$xfGroupData["selector_efg"]}][]"
    value="{$xfData["xid_item"]}"
    data-price="{$priceXFdisplay}"
    data-grpdisplay="{$xfGroupData["name_efg"]}"
    data-canbuy="{$xfData["canbuy"]}"
    data-userenter="{$xfData["user_entry"]}"
    title="{$xfData["name_ef"]}">
  </div>
  <label for="xfid_{$xfData["xid_item"]}" class="fl padtop2 cp">{$colourBox}</label>
  {$hintDiv}
  <div class="titlemenuleft_products3">
   <label for="xfid_{$xfData["xid_item"]}" class="extlabel2 divlabel cp">{$xfData["name_ef"]}</label>
   {$userEntryBox}
  </div>
 </div>
 HTML;
}

function formFieldsAskQuestionSave($pid,$returnURL)
{
 global $pathslash,$imagesPath;
 ?>
 <div class="dn" id="form2">
  <div class="dflex fAsk fSave fSA dn" id="xzname">
   <div class="qf_lab">Title:</div>
   <div class="qf_textd"><input type="text" maxlength="55" value="" name="title_qs" class="qf_text"></div>
  </div>   
  <div class="dflex fAsk fSave fSA dn">
   <div class="qf_lab">Name:</div>
   <div class="qf_textd"><input type="text" maxlength="55" value="" name="name_qs" class="qf_text"></div>
  </div>
  <div class="dflex fAsk fSave fSA dn">
   <div class="qf_lab">Email*:</div>
   <div class="qf_textd"><input type="text" maxlength="50" value="" name="email_qs" class="qf_text"></div>
  </div>
  <div class="dflex fAsk fSave fSA dn">
   <div class="qf_lab">Phone:</div>
   <div class="qf_textd"><input type="text" maxlength="50" value="" name="phone_qs" class="qf_text"></div>
  </div>
  <div class="dflex fSave fSA dn">
   <div class="qf_lab"><input type="hidden" name="contacted_qs" value="N"><input type="checkbox" name="contacted_qs" value="Y"></div>
   <div class="qf_textdd">Please contact me</div>
  </div>
  <div class="dflex fAsk fSA dn">
   <div class="qf_lab">Question*:</div>
   <div class="qf_textd"><textarea rows="5" name="question" class="qf_textarea"></textarea></div>
  </div>
  <div class="dflex fAsk fSA dn">
   <div class="qf_lab">Contact me via:</div>
   <div class="qf_textd">
    <select name="typecontact" class="qf_text">
     <option value="Email" selected>Email</option>
     <option value="Phone">Phone</option>
    </select>
   </div>
  </div> 
  <div class="dflex fAsk fSave fSA dn">
   <div class="qf_lab"></div>
   <div class="qf_textd">
    <button type="button" id="savefAsk" class="fAsk fSA dn" data-returnurl="<?=$returnURL;?>"><img src="<?=$pathslash.$imagesPath;?>bt_submit.png" alt="Click me"></button>
    <button type="button" id="sendfSave" class="fSave fSA dn" data-returnurl="<?=$returnURL;?>"><img src="<?=$pathslash.$imagesPath;?>bt_submit.png" alt="Click me"></button>
   </div>
  </div>
 </div>
 <?php
}

function formProdBuyDelivery()
{
 global $pathslash,$imagesPath,$pDB;
 ?>
   
 
<?php
}

function formProdBuy($returnURL,$orderData)
{
 global $pathslash,$imagesPath,$pDB,$sqlQuery;
 ?>
  <div class="buyFormNext dn" id="form1BuyQuote">
   <div class="formBuyProd">
    <div class="bullet-container bull_next padBttm">
     <div class="bullimg"><img src="<?=$pathslash.$imagesPath;?>arrow_step4.png"></div>
     <div class="bulltxtWrap">
      <div class="bulltxt">&nbsp;Please enter your details</div>
     </div>
    </div>    
    <div class="dflex">
     <div class="qf_lab tAlignR fnt14 fntBold">Company:</div>
     <div class="qf_textd"><input type="text" maxlength="55" value="<?=$orderData->getOrderCompanyname();?>" name="companyname" class="qf_text buy_f_fields"></div>
     <div class="qf_star"></div>
    </div>    
    <div class="dflex" id="xyname">
     <div class="qf_lab tAlignR fnt14 fntBold">Title:</div>
     <div class="qf_textd"><input type="text" maxlength="5" value="" name="qstitle" class="qf_text buy_f_fields"></div>
     <div class="qf_star">*</div>
    </div>    
    <div class="dflex">
     <div class="qf_lab tAlignR fnt14 fntBold">Name:</div>
     <div class="qf_textd"><input type="text" maxlength="55" value="<?=$orderData->getOrderName();?>" name="name" class="qf_text buy_f_fields"></div>
     <div class="qf_star">*</div>
    </div>
    <div class="dflex">
     <div class="qf_lab tAlignR fnt14 fntBold">Email:</div>
     <div class="qf_textd"><input type="text" maxlength="55" value="<?=$orderData->getOrderEmail();?>" name="email" class="qf_text buy_f_fields"></div>
     <div class="qf_star">*</div>
    </div>
    <div class="dflex">
     <div class="qf_lab tAlignR fnt14 fntBold">Phone:</div>
     <div class="qf_textd"><input type="text" maxlength="55" value="<?=$orderData->getOrderPhone();?>" name="phone" class="qf_text buy_f_fields"></div>
     <div class="qf_star">*</div>
    </div>
    <div class="dflex">
     <div class="qf_lab tAlignR fnt14 fntBold">Address Line 1:</div>
     <div class="qf_textd"><input type="text" maxlength="55" value="<?=$orderData->getOrderAddress();?>" name="address" class="qf_text buy_f_fields"></div>
     <div class="qf_star">*</div>
    </div>
    <div class="dflex">
     <div class="qf_lab tAlignR">Address Line 2:</div>
     <div class="qf_textd"><input type="text" maxlength="55" value="<?=$orderData->getOrderAddress2();?>" name="address2" class="qf_text buy_f_fields"></div>
     <div></div>
    </div>
    <div class="dflex">
     <div class="qf_lab tAlignR fnt14 fntBold">Town:</div>
     <div class="qf_textd"><input type="text" maxlength="55" value="<?=$orderData->getOrderCity();?>" name="town" class="qf_text buy_f_fields"></div>
     <div class="qf_star">*</div>
    </div>
    <div class="dflex">
     <div class="qf_lab tAlignR fnt14 fntBold">Postcode:</div>
     <div class="qf_textd"><input type="text" maxlength="55" value="<?=$orderData->getOrderPostcode();?>" name="postcode" class="qf_text buy_f_fields"></div>
     <div class="qf_star">*</div>
    </div>
    <div class="dflex">
     <div class="qf_lab tAlignR fnt14 fntBold">Country:</div>
     <div class="qf_textd">
      <?php
      $sql_cns=$sqlQuery["country"]." where selected='Y' and sticky='Y' order by pos";
      $result_cns = mysqli_query($pDB,$sql_cns);
      while($row_cns=mysqli_fetch_assoc($result_cns))
      {
       $country_sticky[]=$row_cns;
      }
      //printR($country_sticky);
      $sql_cn=$sqlQuery["country"]." where selected='Y' order by cname asc";
      //"select cname,preselected from country where selected='Y' order by cname asc";
      $result_cn = mysqli_query($pDB,$sql_cn);
      while($row_cn=mysqli_fetch_assoc($result_cn))
      {
       $country[]=$row_cn;
      }
      $country_names = array_column($country, 'cname');
      $country_sticky_names = array_column($country_sticky, 'cname');      
      $diff_names = array_diff($country_names, $country_sticky_names);
      $diff_cntry = array_filter($country, function ($item) use ($diff_names) {
       return in_array($item['cname'], $diff_names);
      });

      // Resetuj klucze tablicy, jeśli potrzebujesz ciągłych indeksów
      $diff_cntry = array_values($diff_cntry);
      $preselected="";
      ?>
      <select name="country" class="qf_text buy_f_fields">
      <?php

       if(is_array($diff_cntry) && count($diff_cntry)>0){
        foreach($country_sticky as $m => $t){
         ?><option value="<?=$t['cname'];?>" <?=($t['preselected'] === "Y") ? "selected" : "" ?> ><?=$t['cname'];?></option><?php }
         ?><option value="0">-------------</option><?php
        foreach($country as $m => $t)
        {?><option value="<?=$t['cname'];?>" <?=($t['preselected'] === "Y") ? "selected" : "" ?> ><?=$t['cname'];?></option><?php }
       }//sum of both
       else{
        foreach($country_sticky as $m => $t)
        {?><option value="<?=$t['cname'];?>" <?=($t['preselected'] === "Y") ? "selected" : "" ?> ><?=$t['cname'];?></option><?php }
       }//only sticky
       ?>
      </select>
     </div>
     <div class="qf_star">*</div>
    </div>
    <div class="dflex">
     <div class="qf_lab tAlignR"><input type="hidden" name="diffDelivery" value="N" checked><input id="diffDelivery" type="checkbox" name="diffDelivery" value="Y"></div>
     <div class="qf_textd fntWNormal"><label class="cp" for="diffDelivery">Different Delivery Address</label></div>
     <div class="qf_star"></div>
    </div>    
    <div class="dflex">
     <div class="qf_lab tAlignR"><input type="hidden" name="tacAccept" value="N" checked><span><input id="tacAccept" type="checkbox" name="tacAccept" value="Y"></span></div>
     <div class="qf_textd fntWNormal">I confirm that I accept all&nbsp;<div id="tacShow" class="black fntBold fntUndl cp">Terms and Conditions</div></div>
     <div class="qf_star"></div>
    </div>  
    <div class="formBuyProd buyFormNextDelivery dn" id="form1BuyQuoteDelivery">
    <div class="bullet-container bull_next padBttm">
     <div class="bullimg"><img src="<?=$pathslash.$imagesPath;?>arrow_step4.png"></div>
     <div class="bulltxtWrap">
      <div class="bulltxt">&nbsp;Please enter DELIVERY details</div>
     </div>
    </div>   
    <div class="dflex">
     <div class="qf_lab tAlignR fnt14 fntBold">Company:</div>
     <div class="qf_textd"><input type="text" maxlength="55" value="<?=$orderData->getOrderDcompanyname();?>" name="dcompanyname" class="qf_text buy_f_fields"></div>
     <div class="qf_star"></div>
    </div>     
    <div class="dflex">
     <div class="qf_lab tAlignR fnt14 fntBold">Name:</div>
     <div class="qf_textd"><input type="text" maxlength="55" value="<?=$orderData->getOrderDname();?>" name="dname" class="qf_text buy_f_fields"></div>
     <div class="qf_star">*</div>
    </div>
    <div class="dflex">
     <div class="qf_lab tAlignR fnt14 fntBold">Phone:</div>
     <div class="qf_textd"><input type="text" maxlength="55" value="<?=$orderData->getOrderDphone();?>" name="dphone" class="qf_text buy_f_fields"></div>
     <div class="qf_star">*</div>
    </div>
    <div class="dflex">
     <div class="qf_lab tAlignR fnt14 fntBold">Address Line 1:</div>
     <div class="qf_textd"><input type="text" maxlength="55" value="<?=$orderData->getOrderDaddress();?>" name="daddress" class="qf_text buy_f_fields"></div>
     <div class="qf_star">*</div>
    </div>
    <div class="dflex">
     <div class="qf_lab tAlignR">Address Line 2:</div>
     <div class="qf_textd"><input type="text" maxlength="55" value="<?=$orderData->getOrderDaddress2();?>" name="daddress2" class="qf_text buy_f_fields"></div>
     <div></div>
    </div>
    <div class="dflex">
     <div class="qf_lab tAlignR fnt14 fntBold">Town:</div>
     <div class="qf_textd"><input type="text" maxlength="55" value="<?=$orderData->getOrderDcity();?>" name="dtown" class="qf_text buy_f_fields"></div>
     <div class="qf_star">*</div>
    </div>
    <div class="dflex">
     <div class="qf_lab tAlignR fnt14 fntBold">Postcode:</div>
     <div class="qf_textd"><input type="text" maxlength="55" value="<?=$orderData->getOrderDpostcode();?>" name="dpostcode" class="qf_text buy_f_fields"></div>
     <div class="qf_star">*</div>
    </div>
    <div class="dflex">
     <div class="qf_lab tAlignR fnt14 fntBold">Country:</div>
     <div class="qf_textd">
      <?php
      /*$sql_cns="select cname,preselected from country where selected='Y' and sticky='Y' order by pos";
      $result_cns = mysqli_query($pDB,$sql_cns);
      while($row_cns=mysqli_fetch_assoc($result_cns))
      {
       $country_sticky[]=$row_cns;
      }
      //printR($country_sticky);
      $sql_cn="select cname,preselected from country where selected='Y' order by cname asc";
      $result_cn = mysqli_query($pDB,$sql_cn);
      while($row_cn=mysqli_fetch_assoc($result_cn))
      {
       $country[]=$row_cn;
      }
      $country_names = array_column($country, 'cname');
      $country_sticky_names = array_column($country_sticky, 'cname');      
      $diff_names = array_diff($country_names, $country_sticky_names);
      $diff_cntry = array_filter($country, function ($item) use ($diff_names) {
       return in_array($item['cname'], $diff_names);
      });

      // Resetuj klucze tablicy, jeśli potrzebujesz ciągłych indeksów
      $diff_cntry = array_values($diff_cntry);
      $preselected="";*/
      ?>
      <select name="dcountry" class="qf_text buy_f_fields">
      <?php

       if(is_array($diff_cntry) && count($diff_cntry)>0){
        foreach($country_sticky as $m => $t){
         ?><option value="<?=$t['cname'];?>" <?=($t['preselected'] === "Y") ? "selected" : "" ?> ><?=$t['cname'];?></option><?php }
         ?><option value="0">-------------</option><?php
        foreach($country as $m => $t)
        {?><option value="<?=$t['cname'];?>" <?=($t['preselected'] === "Y") ? "selected" : "" ?> ><?=$t['cname'];?></option><?php }
       }//sum of both
       else{
        foreach($country_sticky as $m => $t)
        {?><option value="<?=$t['cname'];?>" <?=($t['preselected'] === "Y") ? "selected" : "" ?> ><?=$t['cname'];?></option><?php }
       }//only sticky
       ?>
      </select>
     </div>
     <div class="qf_star">*</div>
    </div>
   </div>
    <?php /*formProdBuyDelivery();*/ ?>
    <div class="dflex">
     <div class="qf_lab"></div>
     <input type="hidden" name="idOrder" value="<?=$orderData->getOrderID();?>">
     <button type="button" id="submitBuy" class="dn" data-returnurl="<?=$returnURL;?>"><img src="<?=$pathslash.$imagesPath;?>bt_submit.png" alt="Click me"></button>
     <button type="button" id="submitQuote" class="dn" data-returnurl="<?=$returnURL;?>"><img src="<?=$pathslash.$imagesPath;?>bt_submit.png" alt="Click me"></button>
    </div>
   </div>   

  </div>
    
<?php
}



function checkIfSimilarExist($pid,$pcode)
{
 global $pDB,$pathslash,$imagesPath,$sqlQuery;
 $ssResult = mysqli_query($pDB,$sqlQuery["products_similar"]." where pid='".$pid."' order by pos");
 if(mysqli_num_rows($ssResult)>0){
 ?>
 <div class="similartext1">
   Not quite what I'm after<br>
   <a href="<?=$pathslash;?>similar.php?code=<?=$pcode;?>">
    <img src="<?=$pathslash.$imagesPath;?>bt_similar.png" title="View Something Similar">
   </a>
 </div>
 <?php  
 }
}
function getSimilarForProdID($pid)
{
	global $pDB;
	$list["UNUSED"]=[];
	$list["USED"]=[];
/*	$sqlSimilar="SELECT pid,pidsim,pos from products_similar where pid=".$pid." order by pos";
	$resultSimilar = mysqli_query($pDB,$sqlSimilar);
	
	if(mysqli_num_rows($resultSimilar)>0)
	{
		shortdescriptionEditor
	}*/
	$sqlProd="SELECT p.id_item,p.code,p.name,p.shortdescriptionEditor,p.image,p.price1,p.visible,ps.pid,ps.pidsim,ps.pos from products as p left join products_similar as ps on p.id_item=ps.pidsim and ps.pid=".$pid." and ps.pid!=ps.pidsim where p.id_item!=".$pid." order by ps.pos,p.code";
	//echo $sqlProd;
	$resultProd = mysqli_query($pDB,$sqlProd);
	if(mysqli_num_rows($resultProd)>0)
	{
		while ($row = mysqli_fetch_assoc($resultProd)){
			$sort="UNUSED";
   $imgArr=explode(",",$row['image']);
   $row['image']=$imgArr[0];
			if(!empty($row["pidsim"])){$sort="USED";}
			$list[$sort][$row["id_item"]] = $row;
		}	
	}
 //printR($list);
	return $list;	
}

function dotPointProd($classnr,$bulletno,$selecetxt_efg,$name_efg,$selector_efg,$efg_xtrainfo)
{
 global $pathslash,$imagesPath;
 ?>
<div class="bullet-container bull_<?=$classnr;?>">
 <div class="bullimg"><img src="<?=$pathslash.$imagesPath;?>blt<?=$bulletno+2;?>.png" alt="Order"></div>
 <div class="bulltxtWrap">
  <div class="bulltxt">
   <?php if (!empty($selecetxt_efg)): ?>&nbsp;<?=$selecetxt_efg;?><?php endif; ?>
   <?php if (!empty($name_efg)): ?><span class="c_orange">&nbsp;<?=strtoupper($name_efg);?></span><?php endif; ?>
   <?php if (!empty($efg_xtrainfo)): ?><span class="c_xtra">&nbsp;&nbsp;(<?=$efg_xtrainfo;?>)</span><?php endif; ?>
  </div>
 </div>
 <div class="mob_moreoptions"><img src="<?=$pathslash.$imagesPath;?>arrow_more.png" alt="More Options" name="xfwrap_<?=$selector_efg;?>" class="moremobop"></div>
</div>
<?php 
}

function createXFPoints()
{
 global $pathslash,$imagesPath,$fileUploadSetting,$pathToShopimages;
}

function colorbox($pid,$options_order_part)
{
 global $pathslash,$imagesPath,$fileUploadSetting,$pathToShopimages;
 ?>
 <div class="colorsbox">
  <?php
  $c = 0;
  $listadef = [];
  $listadef = getExtrafildListForTargetplace($options_order_part["selector_efg"]);
  //printR($listadef);
  $lista = [];
  $lista = getExtrafildListForProduct($pid,$options_order_part["selector_efg"]);
  printR($lista);
  $countLista=count($lista);
  $showNumber=$lista[0]["howManyShow"];
  if(count($lista)>0){
  ?>
   <br>
   <div class="ml20">
    <?php
    foreach($lista as $f => $efPr){
     $img_ext='';
     $folder_pref="xf";
     $caption_ext='';
     $img_ext_onoff = $efPr[7];
     $img_caption_onoff = $efPr[9];
     $ef_userEnter = $efPr["user_enter"];
     $color = $efPr[3];
     $ef_id=$efPr["id_ef"];
     $ef_name=$efPr["name"];
     $ef_price=$efPr[1];
     $ef_canBuy=$efPr[6];
     if(!is_numeric($ef_price))  $ef_price = '0.00';
     $isimg = 0;
     if($efPr[4] != ''){
      $img_ext = $efPr[4];
      $folder_pref="pxf";
      $isimg = 1;
     }else{
      $temp = checkDefaultImage($efPr["id_ef"], $listadef);
      if(isset($temp[4]) && $temp[4] != ''){
       $img_ext = $temp[4];
       $folder_pref="xf";
       $isimg = 2;
      }
     }
      $iscaption = 0;
      if($efPr[8] != ''){
       $caption_ext = $efPr[8];
       $iscaption = 1;
      }else{
       $temp = checkDefaultImage($efPr["id_ef"], $listadef);
       if(isset($temp[7]) && $temp[7] != ''){
        $caption_ext = $temp[7];
        $iscaption = 2;
       }
      }
      $checkedR='';$checkedC='';$enterVal='';
      if(isset($extarf) && is_array($extarf))
      {
       foreach($extarf as $qm=>$qt)
       {
        if($qt[0]==$efPr["id_ef"]) {$checkedR='checked="checked"';$checkedC='checked="yes"';$enterVal=$qt[1];}
       }			  
      }
      ?>
      <div class="divrec">
        <div class="fl divradio">
         <?php if($options_order_part["selectionmode_efg"]=='RADIO') {?><input name="buy_<?=$ef_id;?>" type="hidden" value="<?=$ef_canBuy;?>"><input class="calc colorcode" type="radio" <?=$checkedR;?> name="ext<?=$options_order_part["selector_efg"];?>" value="<?=$ef_id;?>" data-price="<?=$ef_price;?>" data-canbuy="<?=$ef_canBuy;?>" data-alt="<?=$options_order_part["selector_efg"];?>" data-userenter="<?=$ef_userEnter;?>" title="<?=$ef_name;?>">
         <?php } else { ?><input name="buy_<?=$ef_id;?>" type="hidden" value="<?=$ef_canBuy;?>"><input class="calc" type="checkbox" <?=$checkedC;?> name="ext<?=$options_order_part["selector_efg"];?>[]" value="<?=$ef_id;?>" data-price="<?=$ef_price;?>" data-canbuy="<?=$ef_canBuy;?>" data-alt="<?=$options_order_part["selector_efg"];?>" data-userenter="<?=$ef_userEnter;?>" title="<?=$ef_name;?>"><?php } ?>
        </div>
        <div class="fl"><?php if ($color!=''){ ?><div class="colorbox" style="background-color:#<?=$color;?>"></div><?php } ?></div>
        <?php
        if(($isimg > 0 && $img_ext_onoff == 'Show')||($iscaption > 0 && $img_caption_onoff == 'Show')){
        ?>
        <div class="hntico"><img class="padd" style="right:4px; top:1px;" src="<?=$pathslash.$imagesPath;?>Bbulb.png" data-target="hnt_<?=$ef_id;?>" alt="More Info"></div>
        <div class="hintwin dnone" id="chnt_<?=$ef_id;?>">
        <?php if($isimg > 0 && $img_ext_onoff == 'Show'){?><img src="<?=$path.$pathToShopimages.$fileUploadSetting[$folder_pref]["subfolders"]["normal"]["path"].$img_ext;?>" alt="More Info <?=$ef_name;?>"><?php } 
           if($iscaption > 0){?><span><?=$caption_ext;?></span><?php }?>
        </div>
        <?php }?>


        <div class="titlemenuleft_products3">
            <div class="extlabel2 divlabel"><?=$ef_name;?></div>
            <div>
                <?php if($ef_userEnter == 'Y'){$text = $enterVal;$display = 'display:none';
                  if($text != '') $display = '';
                ?>
                <input type="text" name="extfuser_enter[<?=$ef_id;?>]" class="extfuser_enters" value="<?=$text;?>" style="<?=$display;?>">
                <?php }
                else{?>
                <input type="hidden" name="extfuser_enter[<?=$ef_id;?>]" class="extfuser_enters" value="">
                <?php }?>
            </div>          
        </div>
      </div>
      <?php
      }
      ?>
    </div>
  <?php	  
  }
  if($countLista>$showNumber && $showNumber>0)
{?>
  <div class="showmorelabel"><input name="showNumber" value="<?=$showNumber;?>" type="hidden"></div>
<?php } ?>

 </div>  
 <?php
}

function showProducts4Sorting($array,$pathToImgFolder)
{/*ok*/
 //printR($array);
	?>

	<ul id="sortable" class="">
		<?php 
		foreach ($array as $m=>$t)
		{
			$img=checkIfFileExists($pathToImgFolder,$t["image"],"placeholder.jpg");
		?>
		<li data-id="<?=$t["id_item"];?>" class="sortElement">
			<div class="sortElementImg"><img src="<?=$img["fullPath"];?>"></div>
			<div class="sortElementR">
				<div class="sortElementHeader"><?=$t["code"];?> : <?=$t["name"];?></div>
    <div class="sortElementDet fl_r"> Visible: <?=$t["visible"];?></div>
			</div>
		</li>
		<?php 
		} ?>
	</ul>
<?php
}

function getNameForUpsell($pidupsell)
{
 global $pDB,$sqlQuery;
 $list[]=0;
 $sql=$sqlQuery["productsSmall"]." where id_item=$pidupsell limit 1";
 //"select name,code from products where id_item=$pidupsell limit 1";
	$resultProd = mysqli_query($pDB,$sql);
	if(mysqli_num_rows($resultProd)>0)
	{
		$row = mysqli_fetch_assoc($resultProd);
		return $row["code"].'-'.$row["name"];
	} 
 else
 {
  return "General"; 
 }
}

function getProdIDUpsellingMe($pidupsell,$pid="")
{
 global $pDB,$sqlQuery;
 $list[]=0;
 $where="";
 if(!empty($pid)){$where=" and pid=".$pid;}
 $sql=$sqlQuery["products_upsell"]." where pidupsell=$pidupsell.$where";
 //"select pid from products_upsell where pidupsell=$pidupsell.$where";
	$resultProd = mysqli_query($pDB,$sql);
	if(mysqli_num_rows($resultProd)>0)
	{
		while ($row = mysqli_fetch_assoc($resultProd)){
			$list[] = $row["pid"];
		}	
	} 
 sort($list);
 return $list;
}

function getUpsellForProdID($pid)
{
	global $pDB;
	$list["UNUSED"]=[];
	$list["USED"]=[];
/*	$sqlSimilar="SELECT pid,pidupsell,pos from products_similar where pid=".$pid." order by pos";
	$resultSimilar = mysqli_query($pDB,$sqlSimilar);
	
	if(mysqli_num_rows($resultSimilar)>0)
	{
		
	}*/
	$sqlProd="SELECT p.id_item,p.code,p.name,mimg.image as image,p.visible,ps.pid,ps.pidupsell,ps.pos from products as p left join products_mainpx as mimg on mimg.image=(select image from products_mainpx as mimg where id_prod=p.id_item order by mimg.pxgroup,mimg.position limit 1) "

 . "left join products_upsell as ps on p.id_item=ps.pidupsell and ps.pid=".$pid." and ps.pid!=ps.pidupsell where p.id_item!=".$pid." and p.visible='Y' order by ps.pos,p.code";
	//echo $sqlProd;
	$resultProd = mysqli_query($pDB,$sqlProd);
	if(mysqli_num_rows($resultProd)>0)
	{
		while ($row = mysqli_fetch_assoc($resultProd)){
			$sort="UNUSED";
			if(!empty($row["pidupsell"])){$sort="USED";}
			$list[$sort][$row["id_item"]] = $row;
		}	
	}
 //printR($list);
	return $list;	
}

function getCarouselSections()
{
	global $pDB,$sqlQuery;
	$list["UNUSED"]=[];
	$list["USED"]=[];
	$sqlSec=$sqlQuery["sections"]." where id_parent>0 order by carouselPosition asc,name asc";
  //"SELECT id_sec,name,position,id_parent,visible,image,shortDescription,carouselVisible,carouselPosition FROM sections where id_parent>0 order by carouselPosition asc,name asc";
	//echo $sqlProd;
	$resultSec = mysqli_query($pDB,$sqlSec);
	if(mysqli_num_rows($resultSec)>0)
	{
		while ($row = mysqli_fetch_assoc($resultSec)){
			$sort="UNUSED";
			if($row["carouselVisible"]=='Y'){$sort="USED";}
			$list[$sort][] = $row;
		}	
	}
 //printR($list);
	return $list;	
}



function getSectionsForProdIDPosition($pid)
{
	global $pDB,$sqlQuery;
	$list=[];
	$sql=$sqlQuery["products_tree"]." where id_item=".$pid;
  //"SELECT id_sec,position from products_tree where id_item=".$pid;
	$result = mysqli_query($pDB,$sql);
	while ($row = mysqli_fetch_assoc($result)){
  //printR($row);
		$list[] = $row;
  //$list[] = $row['id_sec'].'|'.$row['position'];  
	}
	return $list;	
}

function getSectionsForProdID($pid)
{
	global $pDB,$sqlQuery;
	$list=[];
	$sql=$sqlQuery["products_tree"]." where id_item=".$pid;
 //"SELECT id_sec,position from products_tree where id_item=".$pid;
	$result = mysqli_query($pDB,$sql);
	while ($row = mysqli_fetch_assoc($result)){
		$list[] = $row["id_sec"];
	}
	return $list;	
}

function getSimilar($pid)
{
	global $pDB,$accType,$defaultVatRate,$discount,$fileUploadSetting,$pathslash,$pathToShopimages;
	$list=[];
 $simRes="";
	//$sql="SELECT pidsim from products_similar where pid=".$pid." order by pos";
 $sql="SELECT p.code,p.name,mimg.image,p.retailNetPrice,p.tradeNetPrice,p.visible,ps.pid,ps.pidsim,ps.pos from products_similar as ps, products as p left join products_mainpx as mimg on mimg.image=(select image from products_mainpx as mimg where id_prod=p.id_item order by mimg.pxgroup,mimg.position limit 1) where p.id_item=ps.pidsim and ps.pid=".$pid." and p.visible='Y' order by ps.pos,p.code";

	$result = mysqli_query($pDB,$sql);
	if(mysqli_num_rows($result)>0)
	{
  $simRes= '<div class="simProductsList">';
  while ($row = mysqli_fetch_assoc($result)){
   //$normalImg=explode(",",$row['image']);
   //$normalImg=$row['image'];
   $linkProd=create_product_link($row["name"],$row["code"]);
   $priceType="";
   $price='Call us';
   $price= number_format($row[$accType.'NetPrice']*(1+$defaultVatRate/100),2, '.', '');
   if($accType=="trade")
   {
    $price= number_format($row[$accType.'NetPrice']*(1-$discount/100),2, '.', '');
    $priceType="NET with ".($discount + 0)."% discount";
   }   
   $list[] = ["simcode"=>$row["code"],"simname"=>$row["name"],"simimage"=>$row['image'],"simlink"=>$linkProd,"price"=>$price];
   $simRes.= '<div class="simProduct">';
    $simRes.='<a class="simProdLink" href="'.$linkProd.'">'.$row["name"].'</a>';
    $simRes.='<div class="simProductDetails">';
     $simRes.='<div class="simProductImg"><a href="'.$linkProd.'"><img src="'.$pathslash.$pathToShopimages.$fileUploadSetting["products"]["subfolders"]["thumbnails"]["path"].$row['image'].'" alt="'.$row["name"].'"></a></div>';
    $simRes.='</div>'; 
    $simRes.='<div class="simProductDetCodePrice">';
     if(!empty($priceType)){$simRes.='<div class="simProductPriceType">'.$priceType.'</div>';}
     $simRes.='<div class="simProductCode">Product Code: <strong>'.$row["code"].'</strong></div>';
     $simRes.='<div class="simProductPrice"><span>&#163;</span>'.$price.'</div>';
    $simRes.='</div>';
   $simRes.='</div>';
  }
  $simRes.='</div>';
	}
	return $simRes;		
}


function getProdUpsoldToList($pid)
{
	global $pDB,$sqlQuery;
 if(!empty($pid)){
  $usList=[];
  $sql=$sqlQuery["products_upsell"]." where pidupsell=".$pid." order by pid";
   //"SELECT pid from products_upsell where pidupsell=".$pid." order by pid";
  //echo $sql;
  $result = mysqli_query($pDB,$sql);
  if(mysqli_num_rows($result)>0)
  {
   while ($row = mysqli_fetch_assoc($result)){
    $usList[]=$row["pid"];
   }
   return $usList;
  }  
 }
}

function getProdMainImagesAllList($pid,$fullPath=true)
{
	global $pDB,$fileUploadSetting,$pathslash,$pathToShopimages;
 if(!empty($pid)){
  $sql="SELECT image from products_mainpx where id_prod=".$pid." order by pxgroup,position";
  //echo $sql;
  $result = mysqli_query($pDB,$sql);
  if(mysqli_num_rows($result)>0)
  {
   $pathAdd="";
   if($fullPath){$pathAdd=$pathslash.$pathToShopimages.$fileUploadSetting["products"]["subfolders"]["normal"]["path"];}
   while ($row = mysqli_fetch_assoc($result)){
    $img[]=$pathAdd.$row["image"];
   }
   return $img;
  }  
 }
}

function getProdMainImages($pid)
{
	global $pDB,$fileUploadSetting,$pathslash,$pathToShopimages;
	$prMainItems=[];
 $prMainAll=[];
 $galRes="";
 if(!empty($pid)){
  $sql="SELECT id_item,image,image_info,altImg,pxgroup,position,anchortxt,linkTo from products_mainpx where id_prod=".$pid." order by pxgroup,position";
  //echo $sql;
  $result = mysqli_query($pDB,$sql);
  if(mysqli_num_rows($result)>0)
  {
   $galRes= '<div class="galProductsList">';
   while ($row = mysqli_fetch_assoc($result)){
    $prMainItems[$row["pxgroup"]][] = $row;
    $galRes.= '<div class="galProduct">';
     $galRes.= '<div class="galProductImg"><img src="'.$pathslash.$pathToShopimages.$fileUploadSetting["products"]["subfolders"]["normal"]["path"].$row["image"].'" alt="'.$row["altImg"].'"></div>';
     $galRes.= '<div class="galProductCaption">'.$row["image_info"].'</div>';
    $galRes.= '</div>';
   }
   $galRes.= '</div>';
  }
 }
	return $prMainAll=["code"=>$galRes,"array"=>$prMainItems];		
}

function getGallery($pid)
{
	global $pDB,$fileUploadSetting,$pathslash,$pathToShopimages,$sqlQuery;
	$galItems=[];
 $galleryAll=[];
 $galRes="";
 if(!empty($pid)){
  $sql=$sqlQuery["products_gallery"]." where id_prod=".$pid." order by position";
   //"SELECT id_item,image,image_info,altImg from products_gallery where id_prod=".$pid." order by position";
  
  $result = mysqli_query($pDB,$sql);
  if(mysqli_num_rows($result)>0)
  {
   $galRes= '<div class="galProductsList">';
   while ($row = mysqli_fetch_assoc($result)){
    $galItems[1][] = $row;
    $galRes.= '<div class="galProduct">';
     $galRes.= '<div class="galProductImg"><img src="'.$pathslash.$pathToShopimages.$fileUploadSetting["productsGallery"]["subfolders"]["normal"]["path"].$row["image"].'" alt="'.$row["altImg"].'"></div>';
     $galRes.= '<div class="galProductCaption">'.$row["image_info"].'</div>';
    $galRes.= '</div>';
   }
   $galRes.= '</div>';
  }
 }
	return $galleryAll=["code"=>$galRes,"array"=>$galItems];		
}
function getMisc($pid)
{
	global $pDB,$fileUploadSetting,$pathslash,$pathToShopimages;
	$miscItems=[];
 $miscAll=[];
 $optRes="";
 if(!empty($pid)){
  $sql="SELECT id_item,image,image_info,altImg from products_misc where id_prod=".$pid." order by position";
  $result = mysqli_query($pDB,$sql);
  if(mysqli_num_rows($result)>0)
  {
   $optRes= '<div class="galProductsList">';
   while ($row = mysqli_fetch_assoc($result)){
    $miscItems[1][] = $row;
    $optRes.= '<div class="galProduct">';
     $optRes.= '<div class="galProductImg"><img src="'.$pathslash.$pathToShopimages.$fileUploadSetting["productsMisc"]["subfolders"]["normal"]["path"].$row["image"].'" alt="'.$row["altImg"].'"></div>';
     $optRes.= '<div class="galProductCaption">'.$row["image_info"].'</div>';
    $optRes.= '</div>';
   }
   $optRes.= '</div>';
  }
 }
 return $miscAll=["code"=>$optRes,"array"=>$miscItems];		
}

function getXFData($idxf)
{
	global $pDB;
	$list=[];
	$sql="SELECT functionName,typeEntry,mask,limitFromChar,limitToChar,validateNFrom,validateNTo,promptText,validationError from extrafields where id_item=".$idxf;
	$result = mysqli_query($pDB,$sql);
	if(mysqli_num_rows($result)>0)
	{
		$row = mysqli_fetch_assoc($result);
		$list= $row;
	}
	return $list;		
}
