<?php
$returnURL=create_product_link($product->getProductName(),$product->getProductCode());
$pid=$product->getProductId();
$toSelect = [];
$idOrder="";
$selectedOnly=false;

if(isset($_COOKIE['tokendesign']['token']) && isset($_COOKIE['tokendesign']['pid']) && $pid===$_COOKIE['tokendesign']['pid'] && 1==2)
{
 $tokenLong=$_COOKIE['tokendesign']['token'];
 $selectedOnly=false;
 $orderDataClass = new Order(0, $tokenLong, 0);
 $pid=$orderDataClass->getOrderProductID();
 
 $optionxXF=[];
 $optionxXF=$orderDataClass->getOrderInvData();
 //printR($optionxXF);
 $idOrder=$orderDataClass->getOrderID();

 if(count($optionxXF)>0)
 {
    foreach ($optionxXF as $section) {
     foreach ($section as $subcategory) {
      foreach ($subcategory as $key => $value) {
       //if(isMe()){printR($subcategory);}
       $toSelect[] = ["xfid"=>$key,"price"=>$value[0]];
       //$toSelect[] = ["xfid"=>$key,"price"=>10];
      }
     }
    }
 }
 //if(isMe()){printR($toSelect);}
}
else
{
 $orderDataClass = new Order(0, 0, 0);
}

$checkSum=encrypt_id(intval($pid));
//$allXFGroups=getAllRecwithIDasKey("select selector_efg,selectionmode_efg,selecetxt_efg,name_efg,efg_xtrainfo,imageMaxSize,imageResizeRatio,efield,standalone_efg,howManyShow from extrafield_groups order by efield desc,id_sec asc","selector_efg");
$allXFGroups=getAllRecwithIDasKey($sqlQuery["extrafield_groups"]." order by efield desc,id_sec asc","selector_efg");
//print_r($allXFGroups);
$allXFieldsForProdID= getAllRecwithIDasKey("SELECT x.id_item as xid_item,xp.position,xp.id_item as pid_item,xp.id_prod,x.name_ef,xp.xfselected,"
. "x.price_ef,x.promptText,x.typeEntry,"
. "x.colour_code,x.targetplace,x.user_entry,x.canbuy,"
. "x.hintimage as defaultHintImage,"
. "xp.hintimage as prodHintImage,"
. "xp.hintimage_show,x.captiontxt as defaultCaptiontxt,"
. "xp.captiontxt as prodCaptiontxt,"
. "xp.captiontxt_show,"
. "'' as dependantGroups from extrafields as x left join products_extrafields as xp on xp.id_item=x.id_item and xp.id_prod=".$pid." where xp.id_prod=".$pid." order by xp.position ASC,x.targetplace;","targetplace",1);
//printR($allXFieldsForProdID);
if(!empty($product->getProductTemplates()))
{
 $tmplWithDep= json_decode($product->getProductTemplates(),true);
}
//printR($tmplWithDep);
foreach($tmplWithDep as $m=>$t)
{
 $dependantOptions=[];

 if($allXFGroups[$m]["efield"]=='Y'){
  $divXFAr[]=["selector_efg"=>$m,"selecetxt_efg"=>$allXFGroups[$m]["selecetxt_efg"],"name_efg"=>strtoupper($allXFGroups[$m]["name_efg"]),"efg_xtrainfo"=>$allXFGroups[$m]["efg_xtrainfo"],"selectionmode_efg"=>$allXFGroups[$m]["selectionmode_efg"],"standalone_efg"=>$allXFGroups[$m]["standalone_efg"],"depGroups"=>$dependantOptions,"howManyShow"=>$allXFGroups[$m]["howManyShow"]];
 }
 //$divXFAr[]=["selector_efg"=>$m,"selecetxt_efg"=>$allXFGroups[$m]["selecetxt_efg"],"name_efg"=>strtoupper($allXFGroups[$m]["name_efg"]),"efg_xtrainfo"=>$allXFGroups[$m]["efg_xtrainfo"],"selectionmode_efg"=>$allXFGroups[$m]["selectionmode_efg"],"standalone_efg"=>$allXFGroups[$m]["standalone_efg"],"depGroups"=>$dependantOptions];
 
}

//printR($divXFAr);
?>
<FORM id="actionForm" name="actionForm" METHOD="POST" ACTION="<?=$pathslash;?>sendData.php">
<div class="ss">
 <div class="bar_pr01 bullp_prod">
  <div class="ballwrap">
   <div class="bullimg"><img class="mrgtop_2" src="<?=$pathslash.$imagesPath;?>blt1.png" alt="Select Design"></div>
   <div class="bulltxt">&nbsp;Select your design by either <span class="c_orange">SHAPE</span> or <span class="c_orange">FUNCTIONALITY</span></div>
   <div class="ballback">&nbsp;&nbsp;&nbsp;<a href="<?=$path;?>"><img src="<?=$pathslash.$imagesPath;?>ball1back.png" alt="Back"></a></div>
  </div>
 </div> 

 <div class="prod">
  <div class="halficircle"></div>
  <div class="proddetcanvas">    
   <div class="proddetails">
   <?php
 //  $sql = "SELECT name, id_sec FROM sections where id_sec=\"".$_GET['secid']."\";";
   $sql = "SELECT name, id_sec FROM sections where id_sec=\"".$secid."\";";
   $result = mysqli_query($pDB,$sql);
   $row_sec = mysqli_fetch_array($result);
   $sectioncode = $row_sec["id_sec"];
   ?>
    <div class="crumb">
     <a href="<?=create_section_link($row_sec["name"],$secid);?>" class="titlemenuleft_products2"><?=$row_sec["name"];?></a>
     <span style="padding:5px 0 0 0px;" class="titlemenuleft_products2">&nbsp;&raquo;&nbsp;<?=$product->getProductName();?></span>
    </div>
    <div class="pr">
     <h1><?=$product->getProductName();?></h1>
     <span class="pcode2">Product code: <?=$product->getProductCode();?></span>
    </div>
    <img class="border2" src="<?=$pathslash.$pathToShopimages.$fileUploadSetting["products"]["subfolders"]["normal"]["path"].$product->getProductImages();?>" alt="<?=$product->getProductName().'-'.$product->getProductCode();?>">
    <?php
    if($product->getShowPrice()) //$product[11] == "N" odwrotno�� jak N to poka� jak Y to ukryj cene
    {
    ?>

    <div class="selected_xfprod">
     <div class="h2 c_orange">You have selected:</div>
     <div class="sel_prod_name"><?=$product->getProductName();?></div>
     <input type="hidden" id="total_price" name="total_price" value="<?=$product->getProductPrice();?>">
     <input type="hidden" id="base_prod_price" name="base_prod_price" value="<?=$product->getProductPrice();?>">
     <div id="orderDetails"></div>
     <?php
     $next_month = date('Y-m-t', strtotime("+6 months", strtotime("NOW")));
     foreach($divXFAr as $m=>$t)
     {
     ?>           
     <div id="txt<?=$t["selector_efg"];?>" style="display:none;" class="c_orange sopts"><?=$t["name_efg"];?>:<span></span></div>
     <?php           
     }
     ?>
     <div class="buybtfl">
     <div class="buyPrice">Total Price: <span>&#163;</span><span class="priceTotal"><?=$product->getProductPrice();?></span>
     </div>
     <div class="buybutton">
      <button type="button" id="formbuy"><img src="<?=$pathslash.$imagesPath;?>bt_buy.png" alt="Click me"></button>
      <button type="button" id="formquote" class="dn"><img src="<?=$pathslash.$imagesPath;?>bt_quote.png" alt="Click me"></button>
     </div>
     </div>
     <div class="formbuy">
      <?php formProdBuy($product->getProductCode($returnURL),$orderDataClass); ?>
     </div>
    </div>
    <div class="btflex">
    <div class="viewdetails_bt_mob" id="product_details_amob" title="Go to Product Details"><img src="<?=$pathslash.$imagesPath;?>button.png" alt="Details of product" alt="Go to Product Details"></div>
     <?php checkIfSimilarExist($pid,$product->getProductCode()); ?>
    </div>
   <?php
   }
   ?>
   </div>
  </div>
  <div class="right_panel pr">
   <div class="prform">
    

    <?php
    foreach($divXFAr as $m=>$t)
    {
     if($m==0) {$nrm=2;}
     else {$nrm='next';}
     if($t["selectionmode_efg"]=='RADIO') { $validatefields[]=array('ext'.$t["selector_efg"],$t["selecetxt_efg"].' '.$t["name_efg"]);}
     dotPointProd($nrm,$m,$t["selecetxt_efg"],$t["name_efg"],$t["selector_efg"],$t["efg_xtrainfo"]);
     $showNumber=$t["howManyShow"];
     ?>
     <div id="xfwrap_<?=$t["selector_efg"];?>" class="colorsbox" data-grpdisplay="<?=$t["name_efg"];?>" data-group="<?=$t["selector_efg"];?>" data-grouptype="<?=$t["selectionmode_efg"];?>">
     <?php
      if(array_key_exists($t["selector_efg"], $allXFieldsForProdID)){
       ?>
       <div class="ml20 setxf">
       <?php
       foreach($allXFieldsForProdID[$t["selector_efg"]] as $mXF => $tXF)
       {
        //echo createXFEntry($tXF,$t,$t["selector_efg"],$accType);
        if($selectedOnly){
         if(in_array($tXF["xid_item"], $toSelect)){echo createXFEntry($tXF,$t,$toSelect,true);}
        }
        else{
         echo createXFEntry($tXF,$t,$toSelect,false);
        }
       }
       ?>
       </div>
      <?php
       if(count($allXFieldsForProdID[$t["selector_efg"]])>$showNumber && $showNumber>0)
        {?>
         <div class="showmorelabel cp"><input name="showNumber" value="<?=$showNumber;?>" type="hidden"></div>
        <?php 
        }     
      }    
      ?> 
     </div>
     <?php
     //colorbox($product->getProductId(),$t);         
    }
    /*foreach($validatefields as $m=>$t)
    {
     $arrFields[]='\''.$t[0].'\'';
     $arrValidation[]='\''.$t[1].'\'';
    }
    $arrFields=implode(',',$arrFields);
    $arrValidation=implode(',',$arrValidation);*/
    ?>
    <div class="viewdetails_bt" id="product_details_a" title="Go to Product Details"><img src="<?=$pathslash.$imagesPath;?>button.png" alt="Details of product" alt="Go to Product Details"></div>
    <div id="want2forms" class="dn">
     <div class="bullet-container bull_next">
      <div class="bullimg"><img src="<?=$pathslash.$imagesPath;?>arrow_step4.png"></div>
      <div class="bulltxtWrap">
       <div class="bulltxt">&nbsp;I want to....</div>
      </div>
     </div>

     <div class="optWantTo">
      <div class="selectoption">
       <div class="formselect divradio"><input type="radio" name="iWantTo" value="fAsk" id="fAsk"></div>
       <div class="formselecttext"><span class="titlemenuleft_products3"><label for="fAsk">ask more questions</label></span></div>
      </div>
      <div class="selectoption">
       <div class="formselect divradio"><input type="radio" name="iWantTo" value="fSave" id="fSave"></div>
       <div class="formselecttext"><span class="titlemenuleft_products3"><label for="fSave">save my selection</label></span></div>
      </div>    
      <?php formFieldsAskQuestionSave($pid,$returnURL);?>
     </div>
    </div>
   </div>


   <?php
   if($product->getShowPrice()) 
   {?><div class="selected_prod_options2"></div><?php }?>
  </div> 

  <div class="c2a_mob"><img src="<?=$pathslash.$imagesPath;?>prod_call2action.png" alt="Call us"></div>
  <div class="zindtabs">
   <div class="menu" id="tabsMenu">
    <?php
    $prodAllSubMenu=[
      "productDetails"=>["header"=>"Product & Help","class"=>"pm_info","handle"=>"pminfo","source"=>"getProductHelp","subsource"=>"","pmactive"=>"pmactive"],
      "productFixingKits"=>["header"=>"Fixing Kits","class"=>"pm_fixingk","handle"=>"pmfixingk","source"=>"getProductTabFixingKits","subsource"=>"","pmactive"=>""],
      "prod_gallery"=>["header"=>"Gallery","class"=>"pm_gallery","handle"=>"pmgallery","source"=>"getProductTabGallery","subsource"=>"code","pmactive"=>""],
      "prod_misc"=>["header"=>"Options","class"=>"pm_misc","handle"=>"pmmisc","source"=>"getProductTabMisc","subsource"=>"code","pmactive"=>""],
      "productDimensions"=>["header"=>"Dimensions","class"=>"pm_dimensions","handle"=>"pmdimensions","source"=>"getProductTabDimensions","subsource"=>"","pmactive"=>""],
      "productTechnical"=>["header"=>"Technical","class"=>"pm_technical","handle"=>"pmtechnical","source"=>"getProductTabTechnical","subsource"=>"","pmactive"=>""],
      "productAssemblyInstructions"=>["header"=>"Instructions","class"=>"pm_assembly","handle"=>"pmassembly","source"=>"getProductTabAssembly","subsource"=>"","pmactive"=>""],
     ]; 
    $tabsContent = '<div class="proddescmore">';


    foreach ($prodAllSubMenu as $m => $t) {
     $act = !empty($t["pmactive"]) ? "button_act" : "";
     $tabcont = !empty($t["pmactive"]) ? "db" : "";
     $method = $t['source'];
     $handle = $t["handle"];
     $header = strtoupper($t["header"]);

     if (method_exists($product, $method)) {
      $resFnc = $product->$method();

      // obsługa pustych wyników
      if (is_array($resFnc)) {
       $content = $t["subsource"] !== "" && isset($resFnc[$t["subsource"]]) ? $resFnc[$t["subsource"]] : '';
      } else {
       $content = is_string($resFnc) ? $resFnc : '';
      }

      if (!empty($content)) {
       echo <<<HTML
       <div class="button $act cp" data-show="desc$handle">
        <span class="bleft"></span>
        <span class="bcenter">$header</span>
        <span class="bright"></span>
       </div>
       HTML;

       $tabsContent .= "<div class=\"desc $tabcont\" id=\"desc$handle\">$content<br></div>";
      }
     }
    }
   $tabsContent .= '</div>';

    ?>    
   </div>
   <?=$tabsContent;?>
  </div>
 </div> 
</div>
<input type="hidden" name="prID" value="<?=$pid;?>">
<input  type="hidden" name="uniqueID" id="uniqueID" value="<?=$pid;?>" type="hidden">
<input type="hidden" name="checkSum" value="<?=$checkSum;?>">
<input type="hidden" name="prodcode" value="<?=$product->getProductCode();?>">
<input type="hidden" name="basepriceNEW" value="<?=$product->getProductPrice();?>" disabled> 
<input name="pathSlash" id="pathSlash" value="<?=$pathslash;?>" type="hidden">
</FORM>
<?php
$checkedR="";
if($checkedR!=''&&$checkedC!='')
{
 ?>

 <?php 
}
        
