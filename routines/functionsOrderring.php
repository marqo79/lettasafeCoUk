<?php

/* function showCartRow($nrlist,$tData,$editBasket,$listComponents,$showlink=true) 
 * function retrieveProdComponents($pid,$productComponents,$mode="advanced") 
 * function getUpsell($pid,$cartLineId,$cartID) 
 * function retrieveOneOption($pid,$xfid,$mode="advanced") 
 * function updateBasketLine($cartID,$id_cartline,$qty,$mode) 
 * function updatePricesBasket($idCart) 
 * function removeCart($idCart) 
 * function recalculateBasketTotal($idCart) 
 * function getDeliveryCharge($custID,$shippingTypeInBasketSum) 
 * function getShippingRates($zoneID,array $shipRatesInBasket) 
 * function getShippingZone($countryID,$pcode="") 
 */

function showCartRow($nrlist,$tData,$editBasket,$listComponents,$showlink=true)
{
 global $currSymbol,$defaultVatRate;
 //printR($tData);
 $productComponents=$tData["productComponents"];
		$mobonly="";
		if($nrlist>1){$mobonly=" mobonly";} 
 ?>
  <div class="cartRow">
   <div class="vcartleft">
    <div class="cartNoWrap">
     <div class="cartNoHead bckcell<?=$mobonly;?>">No</div>
     <div class="cartNo"><div class="vamiddle"><?=$nrlist;?></div></div>
    </div>
    <div class="cartDescWrap">
     <div class="cartDescHead bckcell<?=$mobonly;?>">Item Description</div>			
     <div class="cartDesc prodComponents fnt12 p5px">
      <?php /*<div class="img140 mbt10"><img class="boxWhiteShadow" src="<?=$pathslash.$pathToShopimages.$fileUploadSetting["products"]["subfolders"]["thumbnails"]["path"].$prodData["prodImage"];?>" alt="<?=$t['productName'];?>"></div> */?>
      <div class="cartTopDet">
       <div class="prodDetails">
        <?php if($showlink){?>
        <div><a class="linkcart" href="<?=create_product_link($tData['productName'],$tData['productCode']);?>"><?=$tData['productName'];?></a> <span class="prodxfselprice">(<?=$currSymbol.$tData['sellPriceNet'];?>)</span></div>
        <div class="pcode">Product Code: <span class="fntb"><?=$tData['productCode'];?></span></div>
        <?php } ?>
        <?=$listComponents["productComponentsLine"];?>
       </div>
      </div>
     </div>
    </div>    
   </div>
   <div class="wraphere"></div>
   <div class="vcartright">
    <div class="cartQtyWrap">
     <div class="cartQtyHead bckcell<?=$mobonly;?>">Qty</div>
     <div class="cartQty">
      <div class="vamiddle">
      <?php if($editBasket=='Y'){?>
      <div class="quantity buttons_added">
      <input id="minus" type="button" value="-" class="minus">
      <input data-pid="<?=$tData['productID'];?>" data-id="<?=$tData["id_cartline"];?>" id="qty<?=$tData["id_cartline"];?>" type="number" step="1" name="qty[<?=$tData["id_cartline"];?>]" value="<?=$tData['qty'];?>" title="Qty" class="input-text qty text" size="4">
      <input id="plus" type="button" value="+" class="plus">
      </div>
      <?php } 
      else
      {
      echo $tData['qty'];
      }
      ?>

      </div>
     </div>
    </div>
    <div class="cartPriceWrap">
     <div class="cartPriceHead bckcell<?=$mobonly;?>">Price</div>
     <div class="cartPrice"><div class="vamiddle"><?=$currSymbol.number_format($tData['priceSubTotalNet'],2, '.', '')."<br>"."(Inc. VAT ".$currSymbol.(number_format($tData['priceSubTotalNet']*(1+$defaultVatRate/100),2, '.', '')).")";?></div></div>
    </div>
    <?php if($editBasket=='Y'){?>
    <input type="hidden" name="pid" value="">
    <div class="actionWrap">
     <div class="actionHead<?=$mobonly;?>">&nbsp;</div>
     <div class="actionbt">
      <div class="vamiddle"><div class="sbtn"><div id="basketDeleteItem<?=$tData["id_cartline"];?>" class="delete" title="Delete"></div></div></div>
     </div>
    </div>
    <?php } ?>
   </div>    
  </div>
 <?php
}

/*function retrieveBasket($idCart)
{
	global $pDB;
	$allRecords=["lines"=>""];
	$cart=["cartheader"=>""];
	$resArray=[];
	$sql="SELECT id_item,cartDate,currencyID,priceTotalNet,vat,customerNote,customerID FROM basket where id_item=$idCart";
	$result = mysqli_query($pDB,$sql);
	if(mysqli_num_rows($result)>0)
	{
		$row = mysqli_fetch_assoc($result);
		$theQuery="SELECT id_cartline,productID,upsell_prod_id,upsell_cartline_id,productComponents,productCode,productName,qty,priceSubTotalNet,priceUnitRetailNet,priceUnitTradeNet,sellPriceNet,taxrate,date,lineID,parcelType FROM basket_contents where cartID=$idCart";
  $resultLines = mysqli_query($pDB,$theQuery);
		if(mysqli_num_rows($resultLines)>0)
		{
			while($rowLinesT = mysqli_fetch_assoc($resultLines))
			{
				$rowLines[]=$rowLinesT;
			}
		}	
		$allRecords["lines"]=$rowLines;		
		$cart["cartheader"]=$row;
	}
	$resArray=array_merge($cart,	$allRecords);
	return $resArray;
}*/

/*function retrieveBasketWithUpSell($idCart)
{
	global $pDB;
	$allRecords=["lines"=>""];
	$cart=["cartheader"=>""];
	$resArray=[];
	$sql="SELECT id_item,cartDate,currencyID,priceTotalNet,vat,customerNote,customerID FROM basket where id_item=$idCart";
	$result = mysqli_query($pDB,$sql);
	if(mysqli_num_rows($result)>0)
	{
		$row = mysqli_fetch_assoc($result);
		$theQuery="SELECT id_cartline,productID,upsell_prod_id,upsell_cartline_id,productComponents,productCode,productName,qty,priceSubTotalNet,priceUnitRetailNet,priceUnitTradeNet,sellPriceNet,xfNet,taxrate,date,lineID,parcelType, null as upselllist FROM basket_contents where upsell_prod_id=0 and cartID=$idCart";
  $resultLines = mysqli_query($pDB,$theQuery);
		if(mysqli_num_rows($resultLines)>0)
		{
			while($rowLinesT = mysqli_fetch_assoc($resultLines))
			{
    
    $theQueryUS="SELECT id_cartline,productID,upsell_prod_id,upsell_cartline_id,productComponents,productCode,productName,qty,priceSubTotalNet,priceUnitRetailNet,priceUnitTradeNet,sellPriceNet,xfNet,taxrate,date,lineID,parcelType, null as upselllist FROM basket_contents where upsell_cartline_id=".$rowLinesT["id_cartline"]." and upsell_prod_id=".$rowLinesT["productID"]." and cartID=$idCart";
    $resultLinesUS = mysqli_query($pDB,$theQueryUS);  
    $rowLinesT["upselllist"]=[];
    if(mysqli_num_rows($resultLinesUS)>0){
     
     while($rowLinesTUS = mysqli_fetch_assoc($resultLinesUS))
     {
      $rowLinesT["upselllist"][]=$rowLinesTUS;
     }
    }
    $rowLines[]=$rowLinesT;
				
    
			}
   $allRecords["lines"]=$rowLines;		
		}	
		
		$cart["cartheader"]=$row;
	}
	$resArray=array_merge($cart,	$allRecords);
	return $resArray;
}
*/

function retrieveProdComponents($pid,$productComponents,$mode="advanced")
{
	global $pDB,$currSymbol,$accType,$pathToShopimages,$fileUploadSetting;
	$total=0;
 $productDepComponentsLine="";
	$productComponentsLine='<div class="comprow">';
	$productComponentsAr= (array) json_decode($productComponents,true);
 //printR($productComponentsAr);
	foreach($productComponentsAr as $mc => $tc)
	{
//  /printR($tc);
		$sqlXFg="select name_efg from extrafield_groups where selector_efg='".$tc["group"]."'";
		$resultXFg = mysqli_query($pDB,$sqlXFg);
		if(mysqli_num_rows($resultXFg)>0)
		{
			$rowXFg = mysqli_fetch_assoc($resultXFg);
			$xfG=$rowXFg["name_efg"];
   //$productComponentsLine.='<div class="prodxfgroup">'.strtoupper($xfG).':</div>';
   $optionXF=[];
   $optionXF=retrieveOneOption($pid,$tc["xfid"],$mode);
   //printR($optionXF);
   if(count($optionXF)>0)
   {
    $optionXF_dep=[];
    $productDepComponentsLine="";
    if($tc["dependant"]!='' && count($tc["dependant"])>0)
    {
						
     $productDepComponentsLine="";
     foreach($tc["dependant"] as $xfDep)
     {
						//printR($xfDep);
						$sqlXFgDep="select name_efg from extrafield_groups where selector_efg='".$xfDep["group"]."'";
						$resultXFgDep = mysqli_query($pDB,$sqlXFgDep);
						if(mysqli_num_rows($resultXFgDep)>0)
						{
							$rowXFgDep = mysqli_fetch_assoc($resultXFgDep);
							$xfGDep=$rowXFgDep["name_efg"];
						}						
      $optionXF_dep=retrieveOneOption($pid,$xfDep["xfid"],$mode);
						//printR($optionXF_dep);
      $total+=$optionXF_dep[$accType."NetPrice_ef"];
      $uenteredValue="";
						$imgXF_depfullPath="";
						$imgLine_dep="";
						switch($optionXF_dep["hintimage_show"])
						{
							case "DEFAULT":
							{
								$imgXF_depfullPath=checkIfFileExists($pathToShopimages.$fileUploadSetting["xf".$optionXF_dep["targetplace"]]["subfolders"]["normal"]["path"],$optionXF_dep["himg_def"],"placeholder.jpg");
								$imgLine_dep='<div class="imgboxtcell vacart_middle"><img class="imgXF" src="'.$imgXF_depfullPath["fullPath"].'" alt="'.$optionXF_dep["name_ef"].'"></div>';
								break;
							}
							case "PRODUCT":
							{
								$imgXF_depfullPath=checkIfFileExists($pathToShopimages.$fileUploadSetting["pxf".$optionXF_dep["targetplace"]]["subfolders"]["normal"]["path"],$optionXF_dep["himg_prod"],"placeholder.jpg");
								$imgLine_dep='<div class="imgboxtcell vacart_middle"><img class="imgXF" src="'.$imgXF_depfullPath["fullPath"].'" alt="'.$optionXF_dep["name_ef"].'"></div>';
								break;
							}
							case "X":
							case "N":
							default:
							{
								$imgXF_depfullPath=checkIfFileExists("","","placeholder.jpg");
								$imgLine_dep='<div class="imgboxtcell vacart_middle"><img class="imgXF" src="'.$imgXF_depfullPath["fullPath"].'" alt="'.$optionXF_dep["name_ef"].'"></div>';						
		//      $imgXF_depfullPath="";

								break;
							}     
						}						
      if($xfDep["userentry"]=="Y"){$uenteredValue=' '.$xfDep["userentryVal"];}     
      $productDepComponentsLine.='<div class="xfopt_cart">'.$imgLine_dep.'<div class="prodxfgroup">'.strtoupper($xfGDep).':</div><div><span class="prodxfselprice">'.$currSymbol.$optionXF_dep[$accType."NetPrice_ef"].'</span> '.$optionXF_dep["name_ef"].$uenteredValue.'</div></div>';
     }
    }     
    $uenteredValue="";
    $price=$optionXF[$accType."NetPrice_ef"];
    //$price=$tc["dispprice"];
    $imgXF_fullPath="";
    $imgLine="";
    switch($optionXF["hintimage_show"])
    {
     case "DEFAULT":
     {
      $imgXF_fullPath=checkIfFileExists($pathToShopimages.$fileUploadSetting["xf".$optionXF["targetplace"]]["subfolders"]["normal"]["path"],$optionXF["himg_def"],"placeholder.jpg");
      $imgLine='<div class="imgboxtcell vacart_middle"><img class="imgXF" src="'.$imgXF_fullPath["fullPath"].'" alt="'.$optionXF["name_ef"].'"></div>';
      break;
     }
     case "PRODUCT":
     {
      $imgXF_fullPath=checkIfFileExists($pathToShopimages.$fileUploadSetting["pxf".$optionXF["targetplace"]]["subfolders"]["normal"]["path"],$optionXF["himg_prod"],"placeholder.jpg");
      $imgLine='<div class="imgboxtcell vacart_middle"><img class="imgXF" src="'.$imgXF_fullPath["fullPath"].'" alt="'.$optionXF["name_ef"].'"></div>';
      break;
     }
     case "X":
     case "N":
     default:
     {
      $imgXF_fullPath=checkIfFileExists("","","placeholder.jpg");
						$imgLine='<div class="imgboxtcell vacart_middle"><img class="imgXF" src="'.$imgXF_fullPath["fullPath"].'" alt="'.$optionXF["name_ef"].'"></div>';						
//      $imgXF_fullPath="";
						
      break;
     }     
    }
    //$hcaptionShowStaus=$optionXF['captiontxt_show'];
    
    
    if($tc["userentry"]=="Y")
    {
     $uenteredValue=' '.$tc["userentryVal"];
    }
    if($tc["userentry"]=="fcY")
    {
     $func=$optionXF["functionName"];
     $userentryVal=str_replace(array( '(', ')' ), '', $tc["userentryVal"]);
     $priceAr=$func($userentryVal);
     $price=$priceAr[$accType."NetPrice"];
     $uenteredValue=' '.$tc["userentryVal"];
    }
    $total+=$price;
    $productComponentsLine.='<div class="xfopt_cart">'.$imgLine.'<div class="prodxfgroup">'.strtoupper($xfG).':</div><div><span class="prodxfselprice">'.$currSymbol.$price.'</span> '.$optionXF["name_ef"].$uenteredValue.'</div>'.$productDepComponentsLine.'</div>';
   }
  
  }
	}
 $productComponentsLine.='</div>';
	return $list=["total"=>$total,"productComponentsLine"=>$productComponentsLine];
}

function getUpsell($pid,$cartLineId,$cartID)
{
	global $pDB;
 
 $upsellAr=[];
	//$sql="SELECT pidsim from products_similar where pid=".$pid." order by pos";
 $sql="SELECT p.code,p.name,null as shortdescription,p.shortdescriptionSrc,p.shortdescriptionEditor,p.shortdescriptionSnippet,mimg.image,p.retailNetPrice,p.tradeNetPrice,p.visible,null as cartid_upsell,ps.pid,ps.pidupsell,ps.pos from products_upsell as ps, products as p left join products_mainpx as mimg on mimg.image=(select image from products_mainpx as mimg where id_prod=p.id_item order by mimg.pxgroup,mimg.position limit 1) where p.id_item=ps.pidupsell and ps.pid=".$pid." and p.visible='Y' order by ps.pos,p.code";

	$result = mysqli_query($pDB,$sql);
	if(mysqli_num_rows($result)>0)
	{
  while ($row = mysqli_fetch_assoc($result)){
   $row["shortdescription"]=$row["shortdescriptionEditor"];
   if($row["shortdescriptionSrc"]=="SNIPPET")
   {
    $snippet=getSnippetContentForID("",$row["shortdescriptionSnippet"]);
    //printR($snippet);
    $row["shortdescription"]=$snippet["content"];
   }    
   $sqlCheckBasket="SELECT id_cartline,productID,upsell_prod_id,upsell_cartline_id,productComponents,productCode,productName,qty FROM basket_contents where cartID=$cartID and upsell_cartline_id=$cartLineId and upsell_prod_id=$pid and productID=".$row['pidupsell'];
   //printR($sqlCheckBasket);
   $resultCheckBasket = mysqli_query($pDB,$sqlCheckBasket);
   if(mysqli_num_rows($resultCheckBasket)===0){
    $row["cartid_upsell"]=$cartLineId;
    $upsellAr[]=$row;
   }
  }
 }
 
 return $upsellAr;
}

function retrieveOneOption($pid,$xfid,$mode="advanced")
{
 global $pDB;
 $list=[];
 if($mode=="simple"){
  $sqlXF="select x.id_item,x.name_ef,x.retailNetPrice_ef,x.tradeNetPrice_ef,x.colour_code,x.targetplace,x.user_entry,x.canbuy,x.functionName from extrafields as x WHERE x.targetplace!='HIGHLIGHT' and x.id_item=".$xfid.";";
 }
 else{
 $sqlXF="SELECT xp.id_item,x.name_ef,x.retailNetPrice_ef,x.tradeNetPrice_ef,x.colour_code,x.targetplace,x.user_entry,x.canbuy,"
 . "xp.hintimage as himg_prod,"
 . "x.hintimage as himg_def,"
 . "xp.hintimage_show,"
 . "xp.captiontxt,"
 . "x.captiontxt as caption_def,"
 . "xp.captiontxt as caption_prod,"
 . "xp.captiontxt_show, x.functionName,x.promptText,x.validationError,x.limitFromChar,x.limitToChar,x.typeEntry,x.validateNFrom,x.validateNTo "
 . "FROM products_extrafields as xp, extrafields as x WHERE x.targetplace!='HIGHLIGHT' and xp.id_prod=".$pid." and x.id_item=xp.id_item and x.id_item=".$xfid.";";
 }
 //echo $sqlXF;
 $resultXF = mysqli_query($pDB,$sqlXF);
 if(mysqli_num_rows($resultXF)>0)
 {
  $rowXF = mysqli_fetch_assoc($resultXF);
  $list=$rowXF;
 }
 return $list;
}

function updateBasketLine($cartID,$id_cartline,$qty,$mode)
{
	global $pDB;
	if($mode=="add")
	{$sql="update basket_contents set qty=qty+$qty,priceSubTotalNet=priceSubTotalNet+(sellPriceNet+xfNet)*$qty where id_cartline=$id_cartline and cartID=$cartID";}
	else{$sql="update basket_contents set qty=$qty,priceSubTotalNet=(sellPriceNet+xfNet)*$qty where id_cartline=$id_cartline and cartID=$cartID";}
	mysqli_query($pDB,$sql);	
}

function updatePricesBasket($idCart)
{
	global $pDB,$accType;
	$basketLines=[];
	if($accType=='trade')
	{
		$sql="select id_cartline, productID,qty from basket_contents where cartID=$idCart";
		$result = mysqli_query($pDB,$sql);
		if(mysqli_num_rows($result)>0)
		{
			while($row = mysqli_fetch_assoc($result))
			{
				$basketLines[]=$row;
			}			
		}
		foreach($basketLines as $v)
		{
			$allPrices=getBasketBasicData($v["productID"]);
			$sql="update basket_contents set sellPriceNet=".$allPrices["price"].", priceSubTotalNet=".$allPrices["price"]*$v["qty"]." where id_cartline=".$v["id_cartline"]." and cartID=$idCart";
			mysqli_query($pDB,$sql);
		}
		recalculateBasketTotal($idCart);
	}
}

function removeCart($idCart)
{
	deleteRecord("basket_contents","cartID",$idCart);
	deleteRecord("basket","id_item",$idCart);
	unset($_SESSION['basket']['cartID']);
}

function recalculateBasketTotal($idCart)
{	
	global $pDB,$custID;
	$theQuery="SELECT SUM(priceSubTotalNet) FROM basket_contents where cartID=$idCart";
	$result = mysqli_query($pDB,$theQuery);
	$row = mysqli_fetch_row($result);
	if($row[0]>0 && countRecords("basket","id_item=".$idCart)>0)
	{//update basket
		$recordArray=[];
		$recordArray[] = array("field"=>"priceTotalNet","value"=>$row[0],"type"=>"D");
		$recordArray[] = array("field"=>"customerID","value"=>$custID,"type"=>"N");
		$recordArray[] = array("field"=>"cartDate","value"=>date("Y-m-d H:i:s"),"type"=>"C");
		$theTable="basket";
		$whereClause="id_item=".$idCart;
		updateRecord($theTable,$whereClause,$recordArray,0);					
	}
	else
	{
		deleteRecord("basket_contents","cartID",$idCart);
		deleteRecord("basket","id_item",$idCart);
		unset($_SESSION['basket']['cartID']);
		$_SESSION['basket']['cartID']="";
	}
}

function getDeliveryCharge($custID,$shippingTypeInBasketSum)
{
 $custData=[];
 $countries=[];
 if(!empty($custID))
 {
  $custData=getCustomerData($custID);
 }
 else
 {
  $custData=getCustomerDataFromSession();
 } 
  
 if(count($custData)>0)
 {
  $countries=getCountries();
  $key = array_search($custData["d_country"], array_column($countries, 'cname'));
  $shipZone=getShippingZone($countries[$key]["id_item"]);
  $vatrateInt=$countries[$key]["vatrate"];
  if(IsPostcode($custData["d_postcode"]) && $countries[$key]["id_item"]==222)
  {
   $pcodeCheck=strtoupper(trim(substr($custData["d_postcode"], 0, -3)));
   //$pcodeCheck='UB4 9YE';
   $pcode1stPart=trim(substr($pcodeCheck, 0, 2));
   $pcode2ndPart=trim(substr($pcodeCheck, 2));
   $shipZone=getShippingZone($countries[$key]["id_item"],$pcodeCheck);

   if(count($shipZone)==0)
   {
    $shipZone=getShippingZone($countries[$key]["id_item"],$pcode1stPart);
    //printR($shipZone);
    if(count($shipZone)==0)
    {
     $shipZone=getShippingZone($countries[$key]["id_item"],substr($pcode1stPart,0,-1));
    }
    else
    {
     $shipRates=getShippingRates($shipZone["id_item"],$shippingTypeInBasketSum);
    }

   }
   $shipRates=getShippingRates($shipZone["id_item"],$shippingTypeInBasketSum);		
  }
  else
  {
   $shipZone=getShippingZone($countries[$key]["id_item"]);
   $shipRates=getShippingRates($shipZone["id_item"],$shippingTypeInBasketSum);
  }
  if($custData["accType"]=="RETAIL"){return $retailShippingTotal = ["delivery"=>array_sum(array_column($shipRates,'retailDelivery')),"vatrate"=>$vatrateInt];}
  else{return $tradeShippingTotal = ["delivery"=>array_sum(array_column($shipRates,'tradeDelivery')),"vatrate"=>$vatrateInt];}
 }
 
   
}

function getShippingRates($zoneID,array $shipRatesInBasket)
{
	global $pDB;
	if(empty($zoneID)){$zoneID=1;}
	if(count($shipRatesInBasket)==0){$shipRatesInBasket=[1];}
	$shipRatesKeys=implode(', ',array_keys($shipRatesInBasket));
	$listRecords=[];
	$sql = $sqlQuery["shipping_rates"]." where zoneID=$zoneID and parcelID in ($shipRatesKeys) order by tradeNetPrice desc,retailNetPrice desc";
 //"SELECT zoneID,parcelID,retailNetPrice,retailAdditional,tradeNetPrice,tradeAdditional from shipping_rates where zoneID=$zoneID and parcelID in ($shipRatesKeys) order by tradeNetPrice desc,retailNetPrice desc";
	$result = mysqli_query($pDB,$sql);
 while ($row = mysqli_fetch_assoc($result)){
  $listRecords[] = ["parcelID"=>$row["parcelID"],"retailNetPrice"=>$row["retailNetPrice"],"retailAdditional"=>$row["retailAdditional"],"tradeNetPrice"=>$row["tradeNetPrice"],"tradeAdditional"=>$row["tradeAdditional"]];
 }
	foreach($listRecords as $m=>$t)
	{
		if($m==0){
			$shipRatesInBasketRes[]=
			[
				"parcelID"=>$t["parcelID"],
					"qty1st"=>1,
					"qtyAdd"=>$shipRatesInBasket[$t["parcelID"]]-1,
					"retailDelivery"=>$t["retailNetPrice"]*1+$t["retailAdditional"]*($shipRatesInBasket[$t["parcelID"]]-1),
					"tradeDelivery"=>$t["tradeNetPrice"]*1+$t["tradeAdditional"]*($shipRatesInBasket[$t["parcelID"]]-1),
			];
		}
		else {
			$shipRatesInBasketRes[]=
			[
				"parcelID"=>$t["parcelID"],
				"qty1st"=>0,
				"qtyAdd"=>$shipRatesInBasket[$t["parcelID"]],
				"retailDelivery"=>$t["retailNetPrice"]*0+$t["retailAdditional"]*$shipRatesInBasket[$t["parcelID"]],
				"tradeDelivery"=>$t["tradeNetPrice"]*0+$t["tradeAdditional"]*$shipRatesInBasket[$t["parcelID"]],			
			];
		}
	}
	return $shipRatesInBasketRes;		
}

function getShippingZone($countryID,$pcode="")
{
	global $pDB;
	$listRecords=[];
	$andStatemtn="";
	if(!empty($pcode)){$andStatemtn=" and countyList like '%;$pcode;%'";}
	$sql = $sqlQuery["shipping_zones"]." where countryIDs like '%$countryID;%' ".$andStatemtn;
 //"SELECT zone_name,id_item,freeAboveTotalOrder,highestShippingCap from shipping_zones where countryIDs like '%$countryID;%' ".$andStatemtn;
 //echo $sql;
  $result = mysqli_query($pDB,$sql);
  while ($row = mysqli_fetch_assoc($result)){
   $listRecords = $row;
  }
	return $listRecords;		
}
