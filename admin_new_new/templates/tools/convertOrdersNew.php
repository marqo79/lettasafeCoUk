<div class="view_canvas">
require_once __DIR__ . '/../../../static/local-config.php';
<?php
function getXfGroupDataNewerOrders($xfID)
{
 global $pDB;
 $list=[];
 $sql="select xf.id_item,xf.name_ef,xf.retailNetPrice_ef,xf.tradeNetPrice_ef,xf.targetplace,xf.user_entry,xf.canbuy,xfG.selector_efg,xfG.name_efg from extrafields as xf, extrafield_groups as xfG where xf.targetplace=xfG.selector_efg and xf.id_item=".$xfID." limit 1";
	$result = mysqli_query($pDB,$sql);
	if(mysqli_num_rows($result)==1)
	{
		$row = mysqli_fetch_assoc($result);
		$list= $row;
	}
	return $list;	 
}

function getXfGroupData($xfName,$price)
{
 global $pDB;
 $list=[];
 $newxfID=0;
 $xfName=trim($xfName);
 if($xfName=='1&frac12;  Brick Wall' && $price=0.00){$newxfID=1218;}
 if($xfName=='1&frac12; Brick Wall' && $price=0.00){$newxfID=1218;}
 if($xfName=='1.5 Brick Wall' && $price=0.00){$newxfID=1218;}
 if($xfName=='1&frac12; Brick Pier or Wall' && $price=0.00){$newxfID=1315;}
 if($xfName=='1&frac12;  Brick Pier or Wall' && $price=0.00){$newxfID=1315;}
 if($xfName=='1.5 Brick Pier or Wall' && $price=0.00){$newxfID=1315;}
 if($xfName=='1.5 Brick Wall' && $price=38.40){$newxfID=1018;}
 if($xfName=='2 Brick (440mm) Pier' && $price=46.80){$newxfID=1019;}
 if($xfName=='2 Brick Pier or Wall' && $price=46.80){$newxfID=1019;}
 if($xfName=='2&frac12;  Brick Pier or Wall' && $price=46.80){$newxfID=1220;}
 if($xfName=='2.5 Brick Pier or Wall' && $price=46.80){$newxfID=1220;}
 if($xfName=='2½  Brick Pier or Wall' && $price=46.80){$newxfID=1220;}
 if($xfName=='3 Brick Pier or Wall' && $price=57.60){$newxfID=1221;}
 if($xfName=='Restrictor plate' && $price=14.40){$newxfID=1022;}
 if($xfName=='Anti Theft Restrictor Plate' && $price='14.40'){$newxfID=1022;}
 if($xfName=='House Name' && $price='24.00'){$newxfID=1110;}
 if($xfName=='House Name' && $price='0.00'){$newxfID=1117;}
 if($xfName=='Free House Name and Number' && $price='0.00'){$newxfID=1006;}
 if($xfName=='Brushed Chrome' && $price='0.00'){$newxfID=1014;}
 if($xfName=='Polished Chrome' && $price='0.00'){$newxfID=1015;}
 if($xfName=='Double Wall Chute' && $price='16.00'){$newxfID=1028;}
 if($xfName=='Double Wall with 230mm box' && $price=16){$newxfID=1034;}
 if($xfName=='Double Wall (230mm Case)' && $price=16){$newxfID=1034;}
 if($xfName=='Metal Railing Fixing Kit' && $price=29.76){$newxfID=1026;}
 if($xfName=='Wooden Fence/Gate Fix Kit' && $price=22.80){$newxfID=1027;}
 if($xfName=='Standard Collection Box' && $price=180.00){$newxfID=1062;}
 if($xfName=='Extended Collection Box' && $price=195.00){$newxfID=1118;}
 if($xfName=='Draught Excluder' && $price=10.80){$newxfID=1089;}
 if($xfName=='Cavity Wall Chute' && $price=20.00){$newxfID=1029;}
 if($xfName=='No Drill Fixing Clamps' && $price=23.76){$newxfID=1009;}
 if($xfName=='Cavity Wall (230mm Case)' && $price='20.00'){$newxfID=1035;}
 if($xfName=='Cavity Wall with 230mm box' && $price='20.00'){$newxfID=1035;}
 if($xfName=='Single Wall (230mm Case)' && $price=0.00){$newxfID=1033;}
 if($xfName=='Single Wall (230mm Case)' && $price='0.00'){$newxfID=1033;}
 if($xfName=='2 Brick (440 mm) Pier' && $price='38.4'){$newxfID=1219;}

 if($xfName=='Sloped 195-245mm' && $price='12.00'){$newxfID=1085;}
 if($xfName=='Extended Depth (350mm)' && $price='38.40'){$newxfID=1065;}
 if($xfName=='Slim Collection Box' && $price='175.00'){$newxfID=1011;}
 
 if($xfName=='Collection Box 150mm deep' && $price='175.00'){$newxfID=1062;}
 if($xfName=='Collection Box 230mm deep' && $price='180.00'){$newxfID=1063;}
 if($xfName=='Collection Box 350mm deep' && $price='195.00'){$newxfID=1064;}
 if($xfName=='Lettasafe Anthracite (7016)' && $price='0.00'){$newxfID=1078;}
 if($xfName=='Lettasafe Gloss White' && $price='0.00'){$newxfID=1103;}
 if($xfName=='Extended 350 - 485mm' && $price='15.00'){$newxfID=1061;}

 if($xfName=='Custom Depth (100-220)' && $price='0.00'){$newxfID=1071;}
 if($xfName=='Custom Depth (336-445)' && $price='46.80'){$newxfID=1073;}
 if($xfName=='Custom Depth (446-555)' && $price=57.60){$newxfID=1074;}
 if($xfName=='Custom Wall Depth (446-555)' && $price=57.60){$newxfID=1074;}
//echo $xfName.'<br>';
 if(empty($newxfID)){$sql="select xf.id_item,xf.name_ef,xf.retailNetPrice_ef,xf.tradeNetPrice_ef,xf.targetplace,xf.user_entry,xf.canbuy,xfG.selector_efg,xfG.name_efg from extrafields as xf, extrafield_groups as xfG where xf.targetplace=xfG.selector_efg and xf.name_ef='".$xfName."' and xf.retailNetPrice_ef=".$price." limit 1";}
 else{$sql="select xf.id_item,xf.name_ef,xf.retailNetPrice_ef,xf.tradeNetPrice_ef,xf.targetplace,xf.user_entry,xf.canbuy,xfG.selector_efg,xfG.name_efg from extrafields as xf, extrafield_groups as xfG where xf.targetplace=xfG.selector_efg and xf.id_item=".$newxfID." limit 1";}
//echo $sql;
	$result = mysqli_query($pDB,$sql);
	if(mysqli_num_rows($result)==1)
	{
		$row = mysqli_fetch_assoc($result);
		$list= $row;
	}
	return $list;	
}
$del=true;
$del=false;

if($del){
 $sqldelOH="delete from orders_headers where id_item>1";
 $sqldelOH="delete from orders_headers where id_item in (1117,1196,1200,1205,1215,1218,1235,1275,1298,1332,2518,2520,2535,2545,2562,2569,2608,2611,2637,2656,2670,2688,2706,2745,2809)";
 mysqli_query($pDB,$sqldelOH);
 $sqlALterOH="ALTER TABLE orders_headers AUTO_INCREMENT = 2;";
 //mysqli_query($pDB,$sqlALterOH);
 $sqldel="delete from orders_lines where id_order>1";
 $sqldel="delete from orders_lines where id_order in (1117,1196,1200,1205,1215,1218,1235,1275,1298,1332,2518,2520,2535,2545,2562,2569,2608,2611,2637,2656,2670,2688,2706,2745,2809)";
 mysqli_query($pDB,$sqldel);
 $sqlALter="ALTER TABLE orders_lines AUTO_INCREMENT = 3;";
 //mysqli_query($pDB,$sqlALter);
}
exit;
//id_invoice in (1117,1196,1200,1205,1215,1218,1235,1275,1298,1332,2518,2520,2535,2545,2562,2569,2608,2611,2637,2656,2670,2688,2706,2745,2809);


$sql="select 
id_invoice,id_oe,date,inv_data,price,vat,
name,
address,address2,city,country,postcode,
dname,	
daddress,daddress2,dcity,dcountry,dpostcode,
productID,companyname,dcompanyname,email,phone,dphone,pay,productprice,productinfo,delivered,post_raport,note,process,oe_status,order_option,contacted,typecontact,order_orygin	
from ordersNEW where id_invoice NOT IN (SELECT oh.id_item FROM orders_headers as oh) or id_invoice in (1117,1196,1200,1205,1215,1218,1235,1275,1298,1332,2518,2520,2535,2545,2562,2569,2608,2611,2637,2656,2670,2688,2706,2745,2809) order by id_invoice";
$allOrders=getAllRecords($sql);
//printR($allOrders);
foreach($allOrders as $m => $t)
{
 echo $t["id_invoice"].'<br>';
 $country="United Kingdom";	 
 $xfTotal=0;
 $jsonArr=unserialize($t["inv_data"]);
 $productComponentsAr=[];
 //printR($jsonArr);
 if($t["id_invoice"]<2830 && $t["id_invoice"]!=2821){
  foreach($jsonArr as $mjson=>$tjson)
  {
   //printR($tjson);
   foreach($tjson as $m1=>$t1)
   {
    $m1=trim($m1);
    if($m1=="Northern Ireland Delivery")
    {
     $country="Northern Ireland";
     $deliveryCost=6/1.2;
     $priceTotalNet=$t["price"]/1.2-$deliveryCost;
     $vat=$priceTotalNet*0.2;
    }
    else if($m1=="Rep. of Ireland Delivery" || $m1=="R.O.I. Delivery")
    {
     $country="Ireland";
     $deliveryCost=12;
     $priceTotalNet=$t["price"]-$deliveryCost;
     $vat=0;      
    }
    else if($m1=="Free Delivery (UK Mainland)" || $m1=="Free Delivery" || $m1=="Free Next Day Delivery")
    {
     $country="United Kingdom";
     $deliveryCost=0;
     $priceTotalNet=$t["price"]/1.2-$deliveryCost;
     $vat=$priceTotalNet*0.2;    
    }
    else
    {
     $country="United Kingdom";
     $deliveryCost=0;
     $priceTotalNet=$t["price"]/1.2-$deliveryCost;
     $vat=$priceTotalNet*0.2;    
    }   
    if($m1!=="Northern Ireland Delivery" && $m1!=="Rep. of Ireland Delivery" && $m1!=="Free Delivery (UK Mainland)" && $m1!=="Free Delivery" && $m1!=="Free Next Day Delivery" && $m1!=="R.O.I. Delivery")
    {
     //printR($t1);
     $orderCorrect=true;

     $dataxf=getXfGroupData($m1,$t1[0]);
     //printR($dataxf);
     if(count($dataxf)==0){echo $t["id_invoice"].' '.$m1.' '.$t1[0]."<br>";$orderCorrect=false;}
     else{
      $productComponentsAr[]=[
       "gID" => $dataxf["selector_efg"],
       "gHead" => $dataxf["name_efg"],
       "xfname" => $dataxf["name_ef"],
       "xfid" => $dataxf["id_item"],
       "dispprice" => $t1[0]/1.2,
       "userentry" => $dataxf["user_entry"],
       "userentryVal" => $t1[1],
       "dependant" => "",
      ];
      $xfTotal+=$t1[0];
     }
    }
   }
  }  
  
 }
 else{
  $orderCorrect=true;
  foreach($jsonArr as $mjson=>$tjson)
  {
   //printR($mjson);
   foreach($tjson as $m1=>$t1)
   {
    //printR($m1);
    foreach($t1 as $m2=>$t2)
    {
     //printR($m2);
     
     //printR($t2);
     if($m1=="Northern Ireland Delivery")
     {
      $country="Northern Ireland";
      $deliveryCost=6/1.2;
      $priceTotalNet=$t["price"]/1.2-$deliveryCost;
      $vat=$priceTotalNet*0.2;
     }
     else if($m1=="Rep. of Ireland Delivery" || $m1=="R.O.I. Delivery")
     {
      $country="Ireland";
      $deliveryCost=12;
      $priceTotalNet=$t["price"]-$deliveryCost;
      $vat=0;      
     }
     else if($m1=="Free Delivery (UK Mainland)" || $m1=="Free Delivery" || $m1=="Free Next Day Delivery")
     {
      $country="United Kingdom";
      $deliveryCost=0;
      $priceTotalNet=$t["price"]/1.2-$deliveryCost;
      $vat=$priceTotalNet*0.2;    
     }
     else
     {
      $country="United Kingdom";
      $deliveryCost=0;
      $priceTotalNet=$t["price"]/1.2-$deliveryCost;
      $vat=$priceTotalNet*0.2;    
     }   
     if($m1!=="Northern Ireland Delivery" && $m1!=="Rep. of Ireland Delivery" && $m1!=="Free Delivery (UK Mainland)" && $m1!=="Free Delivery" && $m1!=="Free Next Day Delivery" && $m1!=="R.O.I. Delivery")
     {
      //printR($t1);
      

      $dataxfno=getXfGroupDataNewerOrders($m2+1000);
      //printR($dataxfno);
      if(count($dataxfno)==0){echo $t["id_invoice"].' '.$m1.' '.$t2[0]."<br>";$orderCorrect=false;}
      else{
       $productComponentsAr[]=[
        "gID" => $dataxfno["selector_efg"],
        "gHead" => $dataxfno["name_efg"],
        "xfname" => $dataxfno["name_ef"],
        "xfid" => $dataxfno["id_item"],
        "dispprice" => number_format($t2[0]/1.2,2, '.', ''),
        "userentry" => $dataxfno["user_entry"],
        "userentryVal" => $t2[1],
        "dependant" => "",
       ];
       $xfTotal+=$t2[0];
      }
     }
     
    }
    
    
   }
   
  }
  //printR($productComponentsAr);
 }
 
 if($country=="United Kingdom"){
  $xfTotalNet=$xfTotal/1.2;
  $sellPriceNet=$priceTotalNet-$xfTotalNet;
 }
 else if($country=="Ireland"){
  $xfTotalNet=$xfTotal;
  $sellPriceNet=$priceTotalNet-$xfTotalNet;   
 }
 else if($country=="Northern Ireland"){
  $xfTotalNet=$xfTotal/1.2;
  $sellPriceNet=$priceTotalNet-$xfTotalNet;   
 }
 //create Customer
	//echo $t["productID"].' '.$t["name"].' ';echo $t["id_invoice"].' new<br>';
 $title="";
 $forename="";
 $surname="";
 $sqlC="select id_item,email,accType,discountPCent,accNrKevin,password,title,forename,surname,address1,address2,town,county,country,postcode,telephone,email,company,date,newsletter,d_address1,d_address2,d_town,d_county,d_country,d_postcode,token from customers where email='".$t["email"]."'";
 $cID=0;
 $accType="retail";
		
 $resultC = mysqli_query($pDB,$sqlC);
 if(mysqli_num_rows($resultC)==1)
 {
  $rowC = mysqli_fetch_assoc($resultC);
  $cID=$rowC["id_item"];
  $title=$rowC["title"];
  $forename=$rowC["forename"];
  $surname=$rowC["surname"];
  if(!empty($rowC["country"])){$country=$rowC["country"];}
 }
 else
 {
  // create customer
  $title="";
  $forename="";
  $surname="";
  preg_match('#^(\w+\.)?\s*([\'\’\w]+)\s+([\'\’\w]+)\s*(\w+\.?)?$#', $t["name"], $wyn);
  if(count($wyn)>1){array_shift($wyn);}
  else{$wyn[]=$t["name"];}
  $surname=ucwords(strtolower(end($wyn))); 
  array_pop($wyn);
  $wyn=array_values(array_filter($wyn));
  if(count($wyn)>0)
  {
   preg_match('/^(Miss|Mr|Mrs|Ms|Dr)$/i', $wyn[0],$wynTitle);
   if(count($wynTitle)>0)
   {
    array_shift($wyn);
    $title=ucwords(strtolower($wynTitle[1]));
   }
  }
  $forename=ucwords(strtolower(implode(" ",$wyn)));
  //echo 't:'.$title.' n:'.$forename.' s:'.$surname.'<br><br><br>';
  $recordArrayC=[];
  $recordArrayC[] = array("field"=>"id_item","value"=>"","type"=>"E");
  $recordArrayC[] = array("field"=>"date","value"=>date("Y-m-d H:i:s",$t["date"]),"type"=>"C");			
  $recordArrayC[] = array("field"=>"password","value"=>md5(lettaSafeConfig('LETTASAFE_IMPORTED_CUSTOMER_PASSWORD')),"type"=>"C");			
  $recordArrayC[] = array("field"=>"company","value"=>$t["companyname"],"type"=>"C");
  $recordArrayC[] = array("field"=>"title","value"=>$title,"type"=>"S");
  $recordArrayC[] = array("field"=>"forename","value"=>$forename,"type"=>"S");
  $recordArrayC[] = array("field"=>"surname","value"=>$surname,"type"=>"S");
  $recordArrayC[] = array("field"=>"telephone","value"=>$t["phone"],"type"=>"C");
  $recordArrayC[] = array("field"=>"email","value"=>$t["email"],"type"=>"C");
  $recordArrayC[] = array("field"=>"accType","value"=>strtoupper($accType),"type"=>"S");
  $recordArrayC[] = array("field"=>"discountPCent","value"=>0,"type"=>"D");
  $recordArrayC[] = array("field"=>"accNrKevin","value"=>1553,"type"=>"S");
  $recordArrayC[] = array("field"=>"address1","value"=>$t["address"],"type"=>"S");
  $recordArrayC[] = array("field"=>"address2","value"=>$t["address2"],"type"=>"S");
  $recordArrayC[] = array("field"=>"town","value"=>$t["city"],"type"=>"S");
  $recordArrayC[] = array("field"=>"county","value"=>"","type"=>"S");
  $recordArrayC[] = array("field"=>"postcode","value"=>$t["postcode"],"type"=>"S");
  $recordArrayC[] = array("field"=>"country","value"=>$country,"type"=>"S");
  $recordArrayC[] = array("field"=>"d_address1","value"=>$t["daddress"],"type"=>"S");
  $recordArrayC[] = array("field"=>"d_address2","value"=>$t["daddress2"],"type"=>"S");
  $recordArrayC[] = array("field"=>"d_town","value"=>$t["dcity"],"type"=>"S");
  $recordArrayC[] = array("field"=>"d_county","value"=>"","type"=>"S");
  $recordArrayC[] = array("field"=>"d_postcode","value"=>$t["dpostcode"],"type"=>"S");
  $recordArrayC[] = array("field"=>"d_country","value"=>$country,"type"=>"S");
  //save Customer
  $cID=insertRecord("customers",$recordArrayC,0);
 }
 $custData= new Customer($cID);
 $custID=$custData->getCustomerId();
 //create order_header
 if($orderCorrect){
  $recordArrayOH=[];
  $recordArrayOH[] = array("field"=>"id_item","value"=>$t["id_invoice"],"type"=>"N");
  $recordArrayOH[] = array("field"=>"post_raport","value"=>$t["post_raport"],"type"=>"C");
  $recordArrayOH[] = array("field"=>"order_origin","value"=>"WEB","type"=>"S");
  $recordArrayOH[] = array("field"=>"date","value"=>date("Y-m-d H:i:s",$t["date"]),"type"=>"C");
  $recordArrayOH[] = array("field"=>"customer_add_info","value"=>"","type"=>"S");

  $recordArrayOH[] = array("field"=>"priceTotalNet","value"=>number_format($priceTotalNet,2, '.', ''),"type"=>"D");
  $recordArrayOH[] = array("field"=>"deliveryCost","value"=>number_format($deliveryCost,2, '.', ''),"type"=>"D");
  $recordArrayOH[] = array("field"=>"vat","value"=>number_format($vat,2, '.', ''),"type"=>"D");
  $recordArrayOH[] = array("field"=>"totalToPay","value"=>number_format($t["price"],2, '.', ''),"type"=>"D");

  $recordArrayOH[]=array("field"=>"pay","value"=>$t["pay"],"type"=>"YN");
  $recordArrayOH[]=array("field"=>"delivered","value"=>$t["delivered"],"type"=>"YN");
  $deliveryDate="";if($t["delivered"]=="Y"){$deliveryDate=date("Y-m-d H:i:s",$t["date"]);}    
  $recordArrayOH[]=array("field"=>"deliveryDate","value"=>$deliveryDate,"type"=>"S");
  $process="N";if($t["delivered"]=="Y"){$process="Y";}    
  $recordArrayOH[]=array("field"=>"process","value"=>$process,"type"=>"YN");
  $processDate="";if($process=="Y"){$processDate=date("Y-m-d H:i:s",$t["date"]);}
  $recordArrayOH[]=array("field"=>"processDate","value"=>$processDate,"type"=>"S");
  $recordArrayOH[]=array("field"=>"noteAdmin","value"=>"","type"=>"C");

  $recordArrayOH[] = array("field"=>"customerID","value"=>$custID,"type"=>"N");
  $recordArrayOH[] = array("field"=>"accType","value"=>strtoupper($accType),"type"=>"N");				
  
  $recordArrayOH[]=array("field"=>"title","value"=>$custData->getCustomerTitle(),"type"=>"S");
  $recordArrayOH[]=array("field"=>"forename","value"=>$custData->getCustomerFName(),"type"=>"S");
  $recordArrayOH[]=array("field"=>"surname","value"=>$custData->getCustomerSName(),"type"=>"S");
  
  $recordArrayOH[] = array("field"=>"companyname","value"=>$custData->getCustomerCompany(),"type"=>"S");
  $recordArrayOH[] = array("field"=>"email","value"=>$custData->getCustomerEmail(),"type"=>"M");
  $recordArrayOH[] = array("field"=>"phone","value"=>$custData->getCustomerPhone(),"type"=>"S");
  
  $recordArrayOH[] = array("field"=>"address","value"=>$custData->getCustomerAddr1(),"type"=>"S");
  $recordArrayOH[] = array("field"=>"address2","value"=>$custData->getCustomerAddr2(),"type"=>"S");
  $recordArrayOH[] = array("field"=>"city","value"=>$custData->getCustomerTown(),"type"=>"S");
  $recordArrayOH[] = array("field"=>"country","value"=>$custData->getCustomerCountry(),"type"=>"S");
  $recordArrayOH[] = array("field"=>"postcode","value"=>$custData->getCustomerPCode(),"type"=>"S");

  $recordArrayOH[] = array("field"=>"daddress","value"=>$custData->getCustomerDAddr1(),"type"=>"S");
  $recordArrayOH[] = array("field"=>"daddress2","value"=>$custData->getCustomerDAddr2(),"type"=>"S");
  $recordArrayOH[] = array("field"=>"dcity","value"=>$custData->getCustomerDTown(),"type"=>"S");
  $recordArrayOH[] = array("field"=>"dcountry","value"=>$custData->getCustomerDCountry(),"type"=>"S");
  $recordArrayOH[] = array("field"=>"dpostcode","value"=>$custData->getCustomerDPCode(),"type"=>"S");
  $orderID=insertRecord("orders_headers",$recordArrayOH,0);
 
  //create order_lines 

		//printR($productComponentsAr);
  $productComponents=json_encode($productComponentsAr);
  printR($productComponents);
  $prodData=getBasketBasicData($t['productID']);
  //printR($prodData);

  $recordArrayLines=[];
  $recordArrayLines[] = array("field"=>"id_item","value"=>"","type"=>"E");
  $recordArrayLines[] = array("field"=>"id_order","value"=>$t["id_invoice"],"type"=>"N");
  $recordArrayLines[] = array("field"=>"productID","value"=>$t['productID'],"type"=>"N");
  $recordArrayLines[] = array("field"=>"productCode","value"=>$prodData['prodCode'],"type"=>"S");
  $recordArrayLines[] = array("field"=>"productName","value"=>$prodData['prodName'],"type"=>"S");
  $recordArrayLines[] = array("field"=>"productComponents","value"=>$productComponents,"type"=>"C");						
  $recordArrayLines[] = array("field"=>"qty","value"=>1,"type"=>"N");
  $recordArrayLines[] = array("field"=>"priceUnitRetailNet","value"=>number_format($sellPriceNet,2, '.', ''),"type"=>"D");
  $recordArrayLines[] = array("field"=>"priceUnitTradeNet","value"=>number_format($sellPriceNet,2, '.', ''),"type"=>"D");
  $recordArrayLines[] = array("field"=>"sellPriceNet","value"=>number_format($sellPriceNet,2, '.', ''),"type"=>"D");
  $recordArrayLines[] = array("field"=>"xfTotalNet","value"=>number_format($xfTotalNet,2, '.', ''),"type"=>"D");
  $recordArrayLines[] = array("field"=>"priceSubTotalNet","value"=>number_format($priceTotalNet,2, '.', ''),"type"=>"D");
  $idrecBasketLines=insertRecord("orders_lines",$recordArrayLines,0);	  
  $sqlError="update ordersNEW set productinfo='' where id_invoice=".$t["id_invoice"];
  mysqli_query($pDB,$sqlError);  
  echo $t["id_invoice"].'<br>';
 }
 else{
  //mark wrong order
  $sqlError="update ordersNEW set productinfo='INCORRECT' where id_invoice=".$t["id_invoice"];
  mysqli_query($pDB,$sqlError);
 }  
}
?>
</div>