<?php
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	switch($cmd){
  case "downloadCSVorders":
  {
   if(!empty($downloadOrdersNo)){
    $sql="SELECT id_item,null as orderID, date,customer_add_info,
    priceTotalNet,deliveryCost,vat,totalToPay,
    title,forename,surname,
    customerID,accType,
    address,address2,city,country,postcode,
    daddress,daddress2,dcity,dcountry,dpostcode,
    companyname,email,phone,
    pay,delivered,deliveryDate,reviewPromptDate,noteAdmin,process,order_origin, null as order_components from orders_headers where id_item in (".$downloadOrdersNo.") order by id_item desc";
    $allItems=getAllRecords($sql);
//printR($allItems);
    foreach($allItems as $om=>$ot)
    {
     $comp=[];
     $orderLines=retrieveOrderLines($ot["id_item"]);
     //printR($ot);
     foreach($orderLines as $olm=>$olt)
     {
      $xfarr=[];
      //print($olt["productID"].' '.$olt["qty"]);
      $xfarr[]=$olt["productID"];
      $orderComponentsAR=(array) json_decode($olt["productComponents"],true);
      //printR($orderComponentsAR);
      foreach($orderComponentsAR as $tt)
      {
       $xfarr[]=$tt["xfid"];
       if(!empty($tt["dependant"]))
       {
        foreach($tt["dependant"] as $tdep)
        {$xfarr[]=$tdep["xfid"];}
       }
      }
      $comp[]=$olt["qty"].":{".implode(",",$xfarr)."}";
      
     }
     $allItems[$om]["order_components"]=implode(",",$comp);
     
    }
    //printR($allItems);
    $date=date("Y-m-d H:i:s");
    array_csv_download( $allItems,$downloadFileName.'_'.$date.'.csv',"|",'"' );
   }
   break;
  }  
	}
}
else
{header("Location: ".$pathAdminSlash."index.php");}