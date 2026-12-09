<?php
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	//print_r($_REQUEST);exit;	
	switch($cmd){
  case "saveOrInsert": {
   if ((int)$uniqueID == decrypt_id($checkSum) || (empty($uniqueID) && !empty($randkey) && $randkey == decrypt_id($checkSum))) {
    $isInsert = empty($uniqueID);
    $validate = [];
    $validate[] = ["field" => "ulogin", "value" => @$ulogin];
    if (($pass != "" || $pass2 != "") && ($pass !== $pass2)) {
     $validate[] = ["field" => "pass", "value" => @$pass];
     $validate[] = ["field" => "pass2", "value" => @$pass2];
    } elseif ($isInsert) {
     $validate[] = ["field" => "pass", "value" => @$pass];
     $validate[] = ["field" => "pass2", "value" => @$pass2];
    }
    $error_msg = validateForm($validate);
    if (count($error_msg) == 0) {
     $recordArray = [];
     $recordArray[] = ["field" => "ulogin", "value" => $ulogin, "type" => "S"];
     $recordArray[] = ["field" => "name", "value" => $name, "type" => "S"];
     if ($pass != "" && $pass2 != "" && $pass === $pass2) {
      $recordArray[] = ["field" => "pass", "value" => md5($pass), "type" => "C"];
     }
     $recordArray[] = ["field" => "typeRole", "value" => $typeRole, "type" => "S"];
     $recordArray[] = ["field" => "active", "value" => $active, "type" => "YN"];

     if ($isInsert) {
      $recordArray = array_merge([["field" => "id_item", "value" => "", "type" => "E"]], $recordArray);
      $idrec = insertRecord("user", $recordArray, 0);
     } else {
      $theTable = "user";
      $whereClause = "id_item=" . $uniqueID;
      updateRecord($theTable, $whereClause, $recordArray, 0);
     }

     $msgArr = [
      "reload" => "Y",
      "reloadafter" => "",
      "removerecordsIDs" => [],
      "returnURL" => $returnURL,
      "notifHeader" => "",
      "notifMessage" => "",
      "firldsRed" => "",
      "closeStatus" => "",
     ];
    } else {
     $msgArr = [
      "reload" => "N",
      "reloadafter" => "",
      "removerecordsIDs" => [],
      "returnURL" => $returnURL,
      "notifHeader" => "Form Error",
      "notifMessage" => "Please enter required values.",
      "firldsRed" => $error_msg,
      "closeStatus" => "show"
     ];
    }
   } else {
    $msgArr = [
     "reload" => "N",
     "reloadafter" => "Y",
     "removerecordsIDs" => [],
     "returnURL" => $returnURL,
     "notifHeader" => "Oooops. Something went wrong.",
     "notifMessage" => "Please refresh the page.",
     "firldsRed" => "",
     "closeStatus" => "show"
    ];
   }
   echo json_encode($msgArr);
   break;
  }
  
		case "saveItem":
		{
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    $validate=[];
    $validate[]=["field"=>"ulogin","value"=>@$ulogin];
    if(($pass!="" || $pass2!="") && ($pass!==$pass2))
    {
     $validate[]=["field"=>"pass","value"=>@$pass];
     $validate[]=["field"=>"pass2","value"=>@$pass2];
    }   
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct				
     $recordArray=[];
     /*update article*/
     $recordArray[] = array("field"=>"ulogin","value"=>$ulogin,"type"=>"S");
     $recordArray[] = array("field"=>"name","value"=>$name,"type"=>"S");

     if($pass!="" && $pass2!="" && ($pass==$pass2)){
      $recordArray[] = array("field"=>"pass","value"=>md5($pass),"type"=>"C");
     }
     $recordArray[] = array("field"=>"typeRole","value"=>$typeRole,"type"=>"S");
     $recordArray[] = array("field"=>"active","value"=>$active,"type"=>"YN");
     $theTable="user";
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
      "notifMessage"=>"Please enter required values.",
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

		case "insertItem":{
   if(empty($uniqueID) && !empty($randkey) && $randkey==decrypt_id($checkSum))
   {
    $validate=[];
    $validate[]=["field"=>"ulogin","value"=>@$ulogin];
    $validate[]=["field"=>"pass","value"=>@$pass];
    $validate[]=["field"=>"pass2","value"=>@$pass2];
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct				
     if($pass!="" && $pass2!="" && ($pass==$pass2)){
      $recordArray=[];
      $recordArray[] = array("field"=>"id_item","value"=>"","type"=>"E");
      $recordArray[] = array("field"=>"ulogin","value"=>$ulogin,"type"=>"S");
      $recordArray[] = array("field"=>"name","value"=>$name,"type"=>"S");
      $recordArray[] = array("field"=>"pass","value"=>md5($pass),"type"=>"C");
      $recordArray[] = array("field"=>"typeRole","value"=>$typeRole,"type"=>"S");
      $recordArray[] = array("field"=>"active","value"=>$active,"type"=>"YN");
      $idrec=insertRecord("user",$recordArray,0);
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
      $error_msg=["pass","pass2"];
      $msgArr=
      [
       "reload"=>"N",
       "reloadafter"=>"",
       "removerecordsIDs"=>[],
       "returnURL"=>$returnURL,
       "notifHeader"=>"Form Error",
       "notifMessage"=>"Please enter required values.",
       "firldsRed"=>$error_msg,
       "closeStatus"=>"show"
      ];
     }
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
      "notifMessage"=>"Please enter required values.",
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
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    deleteRecord("user","id_item",$uniqueID);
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
   {//!chsum
    $msgArr=["reload"=>"N","reloadafter"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];	
   }
			echo json_encode($msgArr);
			break;
		}
	}
}