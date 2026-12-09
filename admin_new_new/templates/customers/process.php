<?php
///add ifs, check edit items
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	//print_r($_REQUEST);exit;	
	switch($cmd){
		case "saveItem":{
			$validate=[];
			$savePass=false;
			$error_msgline="";
			if((!empty($password))&&(!empty($password2))){
				if($password==$password2)
				{
					//ok
					$savePass=true;
				}
				else
				{
					//do not match or empty
					$validate[]=["field"=>"password","value"=>""];
					$validate[]=["field"=>"password2","value"=>""];
					$error_msgline.="Passwords do not match<br>";				
				}
				//ok

			}

			if(!uniqueCustomerEmail($uniqueID,$email)){
				$error_msgline.="Email is used by another Customer<br>";
				$validate[]=["field"=>"email","value"=>""];
			}
   $validate[]=["field"=>"email","value"=>@$email];
   $validate[]=["field"=>"address1","value"=>@$address1];
   $validate[]=["field"=>"town","value"=>@$town];
   $validate[]=["field"=>"postcode","value"=>@$postcode];
   $validate[]=["field"=>"d_address1","value"=>@$d_address1];
   $validate[]=["field"=>"d_town","value"=>@$d_town];
   $validate[]=["field"=>"d_postcode","value"=>@$d_postcode];
			$error_msg=validateForm($validate);

			if(count($error_msg)==0)
			{//all correct				
				$recordArray=[];
				/*update */
				if($savePass){$recordArray[] = array("field"=>"password","value"=>md5($password),"type"=>"C");}
				$recordArray[] = array("field"=>"company","value"=>$company,"type"=>"C");
				$recordArray[] = array("field"=>"title","value"=>$title,"type"=>"S");
				$recordArray[] = array("field"=>"forename","value"=>$forename,"type"=>"S");
				$recordArray[] = array("field"=>"surname","value"=>$surname,"type"=>"S");
				$recordArray[] = array("field"=>"telephone","value"=>$telephone,"type"=>"C");
				$recordArray[] = array("field"=>"email","value"=>$email,"type"=>"C");
				$recordArray[] = array("field"=>"accType","value"=>$accType,"type"=>"S");
				$recordArray[] = array("field"=>"discountPCent","value"=>$discountPCent,"type"=>"D");
				$recordArray[] = array("field"=>"accNrKevin","value"=>$accNrKevin,"type"=>"S");
				$recordArray[] = array("field"=>"address1","value"=>$address1,"type"=>"S");
				$recordArray[] = array("field"=>"address2","value"=>$address2,"type"=>"S");
				$recordArray[] = array("field"=>"town","value"=>$town,"type"=>"S");
				$recordArray[] = array("field"=>"county","value"=>$county,"type"=>"S");
				$recordArray[] = array("field"=>"postcode","value"=>$postcode,"type"=>"S");
				$recordArray[] = array("field"=>"country","value"=>$country,"type"=>"S");
				$recordArray[] = array("field"=>"d_address1","value"=>$d_address1,"type"=>"S");
				$recordArray[] = array("field"=>"d_address2","value"=>$address2,"type"=>"S");
				$recordArray[] = array("field"=>"d_town","value"=>$d_town,"type"=>"S");
				$recordArray[] = array("field"=>"d_county","value"=>$d_county,"type"=>"S");
				$recordArray[] = array("field"=>"d_postcode","value"=>$d_postcode,"type"=>"S");
				$recordArray[] = array("field"=>"d_country","value"=>$d_country,"type"=>"S");
				$theTable="customers";
				$whereClause="id_item=".$uniqueID;
				updateRecord($theTable,$whereClause,$recordArray,0);
				$msgArr=
				[
					"reload"=>"Y",
					"reloadafter"=>"",
					"removerecordsIDs"=>[],
					"returnURL"=>$returnURL,
					"notifHeader"=>"",
					"notifMessage"=>"",
					"firldsRed"=>"",
					"closeStatus"=>"",
				];	
			}
			else
			{//error
				$msgArr=
				[
					"reload"=>"N",
					"reloadafter"=>"",
					"removerecordsIDs"=>[],
					"returnURL"=>$returnURL,
					"notifHeader"=>"Form Error",
					"notifMessage"=>$error_msgline,
					"firldsRed"=>$error_msg,
					"closeStatus"=>"show"
				];				
						
			}
   echo json_encode($msgArr);		
			break;
		}

		case "insertItem":{
   if(empty($uniqueID) && $randkey==decrypt_id($checkSum))
   {
    $validate=[];
    $savePass=false;
    $error_msgline="";
    if(!empty($password)&&!empty($password2) && $password==$password2){
     //ok
     $savePass=true;
    }
    else{
     //do not match or empty
     $validate[]=["field"=>"password","value"=>""];
     $validate[]=["field"=>"password2","value"=>""];
     $error_msgline.="Passwords do not match<br>";
    }		
    if(!uniqueCustomerEmail(0,$email)){
     $error_msgline.="Email is used by another Customer<br>";
     $validate[]=["field"=>"email","value"=>""];
    }
    $validate[]=["field"=>"email","value"=>@$email];
    $validate[]=["field"=>"address1","value"=>@$address1];
    $validate[]=["field"=>"town","value"=>@$town];
    $validate[]=["field"=>"postcode","value"=>@$postcode];
    $validate[]=["field"=>"d_address1","value"=>@$d_address1];
    $validate[]=["field"=>"d_town","value"=>@$d_town];
    $validate[]=["field"=>"d_postcode","value"=>@$d_postcode];
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct
     $recordArray=[];
     $recordArray[] = array("field"=>"id_item","value"=>"","type"=>"E");
     $recordArray[] = array("field"=>"date","value"=>date("Y-m-d H:i:s"),"type"=>"C");			
     $recordArray[] = array("field"=>"password","value"=>md5($password),"type"=>"C");			
     $recordArray[] = array("field"=>"company","value"=>$company,"type"=>"C");
     $recordArray[] = array("field"=>"title","value"=>$title,"type"=>"S");
     $recordArray[] = array("field"=>"forename","value"=>$forename,"type"=>"S");
     $recordArray[] = array("field"=>"surname","value"=>$surname,"type"=>"S");
     $recordArray[] = array("field"=>"telephone","value"=>$telephone,"type"=>"C");
     $recordArray[] = array("field"=>"email","value"=>$email,"type"=>"C");
     $recordArray[] = array("field"=>"accType","value"=>$accType,"type"=>"S");
     $recordArray[] = array("field"=>"discountPCent","value"=>$discountPCent,"type"=>"D");
     $recordArray[] = array("field"=>"accNrKevin","value"=>$accNrKevin,"type"=>"S");
     $recordArray[] = array("field"=>"address1","value"=>$address1,"type"=>"S");
     $recordArray[] = array("field"=>"address2","value"=>$address2,"type"=>"S");
     $recordArray[] = array("field"=>"town","value"=>$town,"type"=>"S");
     $recordArray[] = array("field"=>"county","value"=>$county,"type"=>"S");
     $recordArray[] = array("field"=>"postcode","value"=>$postcode,"type"=>"S");
     $recordArray[] = array("field"=>"country","value"=>$country,"type"=>"S");
     $recordArray[] = array("field"=>"d_address1","value"=>$d_address1,"type"=>"S");
     $recordArray[] = array("field"=>"d_address2","value"=>$address2,"type"=>"S");
     $recordArray[] = array("field"=>"d_town","value"=>$d_town,"type"=>"S");
     $recordArray[] = array("field"=>"d_county","value"=>$d_county,"type"=>"S");
     $recordArray[] = array("field"=>"d_postcode","value"=>$d_postcode,"type"=>"S");
     $recordArray[] = array("field"=>"d_country","value"=>$d_country,"type"=>"S");
     $idrec=insertRecord("customers",$recordArray,0);
     if(!empty($modalClose)){$returnURL.='?page=1&skey='.$email;}
     $msgArr=
     [
      "reload"=>"Y",
      "reloadafter"=>"",
      "removerecordsIDs"=>[],
      "returnURL"=>$returnURL,
      "notifHeader"=>"",
      "notifMessage"=>"",
      "firldsRed"=>"",
      "closeStatus"=>"",
     ];					
    }
    else
    {//error
     $msgArr=
     [
      "reload"=>"N",
      "reloadafter"=>"",
      "removerecordsIDs"=>[],				
      "returnURL"=>$returnURL,
      "notifHeader"=>"Form Error",
      "notifMessage"=>$error_msgline,
      "firldsRed"=>$error_msg,
      "closeStatus"=>"show"
     ];
    }
   }
   else
   {
    $msgArr=["reload"=>"N","reloadafter"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];				
   }
   echo json_encode($msgArr);	
   break;    
		}

		case "deleteItem":{
			deleteRecord("customers","id_item",$uniqueID);
			$msgArr=
			[
				"reload"=>"Y",
				"reloadafter"=>"",
				"removerecordsIDs"=>[],
				"returnURL"=>$returnURL,
				"notifHeader"=>"",
				"notifMessage"=>"",
				"firldsRed"=>"",
				"closeStatus"=>"",
			];	
			echo json_encode($msgArr);
			break;
		}	
		case "search":{
			if(!empty($skey)){$urlTail="?page=1&skey=".$skey;$returnURL.=$urlTail;}
			$msgArr=
			[
				"reload"=>"Y",
				"reloadafter"=>"",
				"removerecordsIDs"=>[],
				"returnURL"=>$returnURL,
				"notifHeader"=>"",
				"notifMessage"=>"",
				"firldsRed"=>"",
				"closeStatus"=>"",
			];				
			echo json_encode($msgArr);
			break;
		}
  
  case "createOrder":
  {
   $returnURL=$pathAdminSlash.$fileSystem."/createorder.php";
   $_SESSION['adminorder']['cid']=$cid;
			$msgArr=
			[
				"reload"=>"Y",
				"reloadafter"=>"",
				"removerecordsIDs"=>[],
				"returnURL"=>$returnURL.$urlTail,
				"notifHeader"=>"",
				"notifMessage"=>"",
				"firldsRed"=>"",
				"closeStatus"=>"",
			];				
   echo json_encode($msgArr);   
   break;
  }
  case "getCustomerData":
  {
   $_SESSION['adminorder']['cid']=$cid;
			$msgArr=
			[
				"reload"=>"Y",
				"reloadafter"=>"",
				"removerecordsIDs"=>[],
				"returnURL"=>$returnURL.$urlTail,
				"notifHeader"=>"",
				"notifMessage"=>"",
				"firldsRed"=>"",
				"closeStatus"=>"",
			];				
   echo json_encode($msgArr);
   break;
  }
  case "duplicateOrderBt":
  {
   //echo $orderID;
   $orderHeader=rettieveOrderHeader($orderID);
   $orderLines=retrieveOrderLines($orderID);
   //printR($orderHeader);
   $cid=$orderHeader["customerID"];
   $_SESSION['adminorder']['cid']=$cid;
   //echo $cid;
   //printR($_SESSION);
   $recordArray=[];
   
   $recordArray[] = array("field"=>"id_item","value"=>"","type"=>"E");
   $recordArray[] = array("field"=>"cartDate","value"=>date("Y-m-d H:i:s"),"type"=>"C");
   $recordArray[] = array("field"=>"currencyID","value"=>1,"type"=>"N");
   $recordArray[] = array("field"=>"priceTotalNet","value"=>$orderHeader["priceTotalNet"],"type"=>"D");
   $recordArray[] = array("field"=>"vat","value"=>0,"type"=>"D");
   $recordArray[] = array("field"=>"customerID","value"=>$cid,"type"=>"N");
   $idrecBasket=insertRecord("basket",$recordArray,0);
   $_SESSION['adminorder']['cart']=$idrecBasket;
   foreach($orderLines as $m=>$t)
   {
    $prodData=getBasketBasicData($t["productID"]);
    $listComponents=retrieveProdComponents($t["productID"],$t["productComponents"]);
    $recordArrayLines=[];
    $recordArrayLines[] = array("field"=>"cartID","value"=>$idrecBasket,"type"=>"N");
    $recordArrayLines[] = array("field"=>"productID","value"=>$t["productID"],"type"=>"N");
    $recordArrayLines[] = array("field"=>"productComponents","value"=>$t["productComponents"],"type"=>"C");
    $recordArrayLines[] = array("field"=>"productCode","value"=>$t["productCode"],"type"=>"S");
    $recordArrayLines[] = array("field"=>"productName","value"=>$t["productName"],"type"=>"S");
    $recordArrayLines[] = array("field"=>"qty","value"=>$t["qty"],"type"=>"N");
    $recordArrayLines[] = array("field"=>"priceUnitRetailNet","value"=>$t["priceUnitRetailNet"],"type"=>"D");
    $recordArrayLines[] = array("field"=>"priceUnitTradeNet","value"=>$t["priceUnitTradeNet"],"type"=>"D");
    $recordArrayLines[] = array("field"=>"sellPriceNet","value"=>$prodData["price"],"type"=>"D");
    $recordArrayLines[] = array("field"=>"xfNet","value"=>$listComponents["total"],"type"=>"D");
    $recordArrayLines[] = array("field"=>"priceSubTotalNet","value"=>$t["qty"]*($prodData["price"]+$listComponents["total"]),"type"=>"D");
    $recordArrayLines[] = array("field"=>"parcelType","value"=>$prodData["parcelType"],"type"=>"N");
    $recordArrayLines[] = array("field"=>"date","value"=>date("Y-m-d H:i:s"),"type"=>"C");
    $recordArrayLines[] = array("field"=>"taxrate","value"=>1,"type"=>"N");
    $recordArrayLines[] = array("field"=>"lineID","value"=>1,"type"=>"N");
    $idrecBasketLines=insertRecord("basket_contents",$recordArrayLines,0);		    
   }
			$msgArr=
			[
				"reload"=>"Y",
				"reloadafter"=>"",
				"removerecordsIDs"=>[],
				"returnURL"=>$returnURL.$urlTail,
				"notifHeader"=>"",
				"notifMessage"=>"",
				"firldsRed"=>"",
				"closeStatus"=>"",
			];				
   //echo $cid;
   echo json_encode($msgArr);
   break;
  }
	}
}
