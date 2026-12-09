<?php
include("static/settings.php");
include($document_root."static/sql/sql_ipAllowed.php");
include($document_root."static/sql/sql_user.php");
include($document_root.$adminSetPath."routines/adminFunctions.php");

$ip=$_SERVER['REMOTE_ADDR'];
$ipVal=filter_var($ip,FILTER_VALIDATE_IP);

foreach($_REQUEST as $m => $t){$$m=$t;}

switch($cmd){
	case "login":
	{
		$login=isset($_POST['uLoginName']) ? htmlspecialchars(trim($_POST['uLoginName']),ENT_QUOTES,'UTF-8') : '';
		$password=isset($_POST['uPassword']) ? trim($_POST['uPassword']) : '';

		if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
		{
			$validate=[];
			$validate[]=["field"=>"uLoginName","value"=>$login];
			$validate[]=["field"=>"uPassword","value"=>$password];
			$error_msg=validateForm($validate);

			if(count($error_msg)==0)
			{
				if(isset($_SESSION['last_submit_login'])){
					$cooldown=30;
					$timeSinceLast=time() - $_SESSION['last_submit_login'];
					if($timeSinceLast < $cooldown){
						$wait=$cooldown - $timeSinceLast;
						$msgArr=[
							"reload"=>"N",
							"reloadafter"=>"N",
							"removerecordsIDs"=>[],
							"returnURL"=>"",
							"notifHeader"=>"Login Form",
							"notifMessage"=>"Please wait {$wait} seconds before submitting again.",
							"firldsRed"=>"",
							"closeStatus"=>"show"
						];
						echo json_encode($msgArr);
						break;
					}
				}

				$_SESSION['last_submit_login']=time();
				$userData=checkIfUserExists($login,$password);

				if(count($userData)>0)
				{
					$_SESSION['adminuser']=[
						"userID"=>$userData["id_item"],
						"userName"=>$userData["name"],
						"userType"=>$userData["typeRole"],
						"logged"=>'Y'
					];
     if (!isset($_COOKIE[$adminCookieMasterKey]) || $_COOKIE[$adminCookieMasterKey] !== $tokenCookie) {
      $tokenCookie = hash("sha256", $adminCookieMasterKey);
						setcookie($adminCookieName,$tokenCookie,time() + (60*60*24*365),"/","",true,true);
      $cookieJustSet = true;
					}

					$msgArr=[
						"reload"=>"Y",
						"reloadafter"=>"N",
						"removerecordsIDs"=>[],
						"returnURL"=>$returnURL,
						"notifHeader"=>"Login Successful",
						"notifMessage"=>"Welcome back!",
						"firldsRed"=>"",
						"closeStatus"=>"show"
					];
				}
				else
				{
					unset($_SESSION['adminuser']);
					$msgArr=[
						"reload"=>"N",
						"reloadafter"=>"N",
						"removerecordsIDs"=>[],
						"returnURL"=>"",
						"notifHeader"=>"Form Error",
						"notifMessage"=>"Login Data mismatch.",
						"firldsRed"=>"",
						"closeStatus"=>"show"
					];
				}
			}
			else
			{
				unset($_SESSION['adminuser']);
				$msgArr=[
					"reload"=>"N",
					"reloadafter"=>"N",
					"removerecordsIDs"=>[],
					"returnURL"=>"",
					"notifHeader"=>"Form Error",
					"notifMessage"=>"Please enter required values.",
					"firldsRed"=>$error_msg,
					"closeStatus"=>"show"
				];
			}
		}
		else
		{
			unset($_SESSION['adminuser']);
			$msgArr=[
				"reload"=>"N",
				"reloadafter"=>"N",
				"removerecordsIDs"=>[],
				"returnURL"=>"",
				"notifHeader"=>"Oooops. Something went wrong.",
				"notifMessage"=>"Please refresh the page.",
				"firldsRed"=>"",
				"closeStatus"=>"show"
			];
		}
		echo json_encode($msgArr);
		break;
	}

	case "requestIP":
	{
		$login=isset($_POST['uLoginName']) ? htmlspecialchars(trim($_POST['uLoginName']),ENT_QUOTES,'UTF-8') : '';
		$returnURL=isset($_POST['returnURL']) ? htmlspecialchars(trim($_POST['returnURL']),ENT_QUOTES,'UTF-8') : '';

		if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
		{
			$validate=[];
			$validate[]=["field"=>"uLoginName","value"=>$login];
			$error_msg=validateForm($validate);

			if(count($error_msg)==0)
			{
				if(isset($_SESSION['last_submit_reqip'])){
					$cooldown=30;
					$timeSinceLast=time() - $_SESSION['last_submit_reqip'];
					if($timeSinceLast < $cooldown){
						$wait=$cooldown - $timeSinceLast;
						$msgArr=[
							"reload"=>"N",
							"reloadafter"=>"N",
							"removerecordsIDs"=>[],
							"returnURL"=>"",
							"notifHeader"=>"Verification Code",
							"notifMessage"=>"Please wait {$wait} seconds before submitting again.",
							"firldsRed"=>"",
							"closeStatus"=>"show"
						];
						echo json_encode($msgArr);
						break;
					}
				}

				$_SESSION['last_submit_reqip']=time();

				if(checkIfUserExists($login)){
					$code=str_pad(rand(0,999999),6,'0',STR_PAD_LEFT);
					$valid=time() + (5*60); // 5 minutes validity
					$recordArray[]=["field"=>"ipString","value"=>$ipVal,"type"=>"S"];
					$recordArray[]=["field"=>"code","value"=>$code,"type"=>"S"];
					$recordArray[]=["field"=>"validCode","value"=>$valid,"type"=>"S"];
					upsertRecord("ipAllowedList",$recordArray,0);
					$codeToSend=$code."&ip=".$ip;

					if(sendMailSMTPFromTemplate($generalData['e_senderEmail'],$generalData['e_senderName'],[],[],[],"toAdminIP","",$codeToSend,"")){
						$msgArr=[
							"reload"=>"N",
							"reloadafter"=>"Y",
							"removerecordsIDs"=>[],
							"returnURL"=>$returnURL,
							"notifHeader"=>"Verification Code",
							"notifMessage"=>"Email Verification Code has been sent.",
							"firldsRed"=>"",
							"closeStatus"=>"show"
						];
					}else{
						$msgArr=[
							"reload"=>"N",
							"reloadafter"=>"N",
							"removerecordsIDs"=>[],
							"returnURL"=>"",
							"notifHeader"=>"Form Error",
							"notifMessage"=>"Email was not sent.",
							"firldsRed"=>"",
							"closeStatus"=>"show"
						];
					}
				}
				else{
					$msgArr=[
						"reload"=>"N",
						"reloadafter"=>"N",
						"removerecordsIDs"=>[],
						"returnURL"=>"",
						"notifHeader"=>"Form Error",
						"notifMessage"=>"Login doesn't exist.",
						"firldsRed"=>"",
						"closeStatus"=>"show"
					];
				}
			}
			else{
				$msgArr=[
					"reload"=>"N",
					"reloadafter"=>"N",
					"removerecordsIDs"=>[],
					"returnURL"=>"",
					"notifHeader"=>"Form Error",
					"notifMessage"=>"Please enter required values.",
					"firldsRed"=>$error_msg,
					"closeStatus"=>"show"
				];
			}
		}
		else{
			$msgArr=[
				"reload"=>"N",
				"reloadafter"=>"N",
				"removerecordsIDs"=>[],
				"returnURL"=>"",
				"notifHeader"=>"Oooops. Something went wrong.",
				"notifMessage"=>"Please refresh the page.",
				"firldsRed"=>"",
				"closeStatus"=>"show"
			];
		}
		echo json_encode($msgArr);
		break;
	}

	case "verifyIP":
	{
		$login=isset($_POST['uLoginName']) ? htmlspecialchars(trim($_POST['uLoginName']),ENT_QUOTES,'UTF-8') : '';
		$returnURL=isset($_POST['returnURL']) ? htmlspecialchars(trim($_POST['returnURL']),ENT_QUOTES,'UTF-8') : '';
		$code=(isset($_POST['iprefcode']) && preg_match('/^\d+$/', trim($_POST['iprefcode']))) ? trim($_POST['iprefcode']) : '';

		if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
		{
			$validate=[];
			$validate[]=["field"=>"uLoginName","value"=>$login];
			$validate[]=["field"=>"iprefcode","value"=>$code];
			$error_msg=validateForm($validate);

			if(count($error_msg)==0)
			{
				if(isset($_SESSION['last_submit_verip'])){
					$cooldown=30;
					$timeSinceLast=time() - $_SESSION['last_submit_verip'];
					if($timeSinceLast < $cooldown){
						$wait=$cooldown - $timeSinceLast;
						$msgArr=[
							"reload"=>"N",
							"reloadafter"=>"N",
							"removerecordsIDs"=>[],
							"returnURL"=>"",
							"notifHeader"=>"Verification Code",
							"notifMessage"=>"Please wait {$wait} seconds before submitting again.",
							"firldsRed"=>"",
							"closeStatus"=>"show"
						];
						echo json_encode($msgArr);
						break;
					}
				}

				$_SESSION['last_submit_verip']=time();

				if(checkIfUserExists($login)){
					$ipData=get1Record("SELECT ipString,ipType,allowed,code,validCode FROM ipAllowedList WHERE ipString='".$ipVal."' AND code='".$code."'");
					if($ipData && $ipData["validCode"]-time()>0){
						$recordArray[]=["field"=>"allowed","value"=>"Y","type"=>"S"];
						$recordArray[]=["field"=>"code","value"=>"","type"=>"S"];
						$recordArray[]=["field"=>"validCode","value"=>"","type"=>"S"];
						$whereClause="ipString='".$ipVal."'";
						updateRecord("ipAllowedList",$whereClause,$recordArray,0);

						$msgArr=[
							"reload"=>"Y",
							"reloadafter"=>"N",
							"removerecordsIDs"=>[],
							"returnURL"=>$returnURL,
							"notifHeader"=>"IP Request",
							"notifMessage"=>"IP is Enabled. Login now.",
							"firldsRed"=>"",
							"closeStatus"=>"show"
						];
					}
					else{
						$msgArr=[
							"reload"=>"N",
							"reloadafter"=>"N",
							"removerecordsIDs"=>[],
							"returnURL"=>"",
							"notifHeader"=>"Code Expired",
							"notifMessage"=>"Verification code expired or invalid.",
							"firldsRed"=>"",
							"closeStatus"=>"show"
						];
					}
				}
				else{
					$msgArr=[
						"reload"=>"N",
						"reloadafter"=>"N",
						"removerecordsIDs"=>[],
						"returnURL"=>"",
						"notifHeader"=>"Form Error",
						"notifMessage"=>"Login does not exist.",
						"firldsRed"=>"",
						"closeStatus"=>"show"
					];
				}
			}
			else{
				$msgArr=[
					"reload"=>"N",
					"reloadafter"=>"N",
					"removerecordsIDs"=>[],
					"returnURL"=>"",
					"notifHeader"=>"Form Error",
					"notifMessage"=>"Please enter required values.",
					"firldsRed"=>$error_msg,
					"closeStatus"=>"show"
				];
			}
		}
		else{
			$msgArr=[
				"reload"=>"N",
				"reloadafter"=>"N",
				"removerecordsIDs"=>[],
				"returnURL"=>"",
				"notifHeader"=>"Oooops. Something went wrong.",
				"notifMessage"=>"Please refresh the page.",
				"firldsRed"=>"",
				"closeStatus"=>"show"
			];
		}
		echo json_encode($msgArr);
		break;
	}
}

/*
include("static/settings.php");
include($document_root."static/sql/sql_ipAllowed.php");
include($document_root."static/sql/sql_user.php");
include($document_root.$adminSetPath."routines/adminFunctions.php");
$ip = $_SERVER['REMOTE_ADDR'];
$ipVal=filter_var($ip, FILTER_VALIDATE_IP);
//printR($_REQUEST);
foreach($_REQUEST as $m => $t){$$m=$t;}
	switch($cmd){
  case "login":
  {
   $login = isset($_POST['uLoginName']) ? htmlspecialchars(trim($_POST['uLoginName']), ENT_QUOTES, 'UTF-8') : '';
   $password = isset($_POST['uPassword']) ? trim($_POST['uPassword']) : '';   
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {//chsum ok
    $validate=[];
    $validate[]=["field"=>"uLoginName","value"=>$login];
    $validate[]=["field"=>"uPassword","value"=>$password];
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct	
     if (isset($_SESSION['last_submit_login'])) {
      $cooldown = 30; // seconds
      $timeSinceLast = time() - $_SESSION['last_submit_login'];
      if ($timeSinceLast < $cooldown) {
       $wait = $cooldown - $timeSinceLast;
       $msgArr=
       [
        "reload"=>"N",
        "reloadafter"=>"N",
        "removerecordsIDs"=>[],
        "returnURL"=>"",
         "notifHeader"=>"Login Form",
         "notifMessage"=>"Please wait {$wait} seconds before submitting again.",
         "firldsRed"=>"",
         "closeStatus"=>"show"
       ];	    
      }
     }
     $_SESSION['last_submit_login'] = time();
     if(count(checkIfUserExists($login,$password))>0)
     {//user exists
      $userData=checkIfUserExists($login,$password);
      $_SESSION['adminuser']['userID']=$userData["id_item"];
      $_SESSION['adminuser']['userName']=$userData["name"];
      $_SESSION['adminuser']['userType']=$userData["typeRole"];
      $_SESSION['adminuser']['logged']='Y';  
      $cookieJustSet = false;
      if(!isset($_COOKIE[$adminCookieName])){setcookie($adminCookieName, $tokenLong, time() + (60*60*24*365), "/");$cookieJustSet = true;}
      $msgArr=
      [
       "reload"=>"Y",
       "reloadafter"=>"N",
       "removerecordsIDs"=>[],
       "returnURL"=>$returnURL,
       "notifHeader"=>"Login Successful",
       "notifMessage"=>"Welcome back!",
       "firldsRed"=>"",
       "closeStatus"=>"show",
      ];	        
     }
     else
     {//no user or login details incorrect
      unset($_SESSION['adminuser']);
      $msgArr=
      [
       "reload"=>"N",
       "reloadafter"=>"N",
       "removerecordsIDs"=>[],
       "returnURL"=>"",
       "notifHeader"=>"Form Error",
       "notifMessage"=>"Login Data mismatch.",
       "firldsRed"=>"",
       "closeStatus"=>"show",
      ];	       
     }      
    }
    else
    {//val error
     unset($_SESSION['adminuser']);
     $msgArr=
     [
      "reload"=>"N",
      "reloadafter"=>"N",
      "removerecordsIDs"=>[],
      "returnURL"=>"",
      "notifHeader"=>"Form Error",
      "notifMessage"=>"Please enter required values.",
      "firldsRed"=>$error_msg,
      "closeStatus"=>"show",
     ];	     
    }
   }
   else
   {//!scksm
    unset($_SESSION['adminuser']);
    $msgArr=["reload"=>"N","reloadafter"=>"N","removerecordsIDs"=>[],"returnURL"=>"","notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];				
   }
   echo json_encode($msgArr);      
   break;
  }
		case "requestIP":
  {
   $login = isset($_POST['uLoginName']) ? htmlspecialchars(trim($_POST['uLoginName']), ENT_QUOTES, 'UTF-8') : '';
   $returnURL = isset($_POST['returnURL']) ? htmlspecialchars(trim($_POST['returnURL']), ENT_QUOTES, 'UTF-8') : '';
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    $validate=[];
    $validate[]=["field"=>"uLoginName","value"=>$login];
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct	
     if (isset($_SESSION['last_submit_reqip'])) {
      $cooldown = 30; // seconds
      $timeSinceLast = time() - $_SESSION['last_submit_reqip'];
      if ($timeSinceLast < $cooldown) {
       $wait = $cooldown - $timeSinceLast;
       $msgArr=
       [
        "reload"=>"N",
        "reloadafter"=>"N",
        "removerecordsIDs"=>[],
        "returnURL"=>"",
         "notifHeader"=>"Verification Code",
         "notifMessage"=>"Please wait {$wait} seconds before submitting again.",
         "firldsRed"=>"",
         "closeStatus"=>"show"
       ];	    
   //    /die("? Please wait {$wait} seconds before submitting again.");
      }
     }  
     $_SESSION['last_submit_reqip'] = time();
     if(checkIfUserExists($login)){
      $ip = $_SERVER['REMOTE_ADDR'];
      $code = str_pad(rand(0, 999999), 6, '0', STR_PAD_LEFT);
      $codeToSend=$code."&ip=".$ip;
      $valid_minutes=5;
      $valid=time() + ($valid_minutes*60);
      $recordArray[] = array("field"=>"ipString","value"=>$ipVal,"type"=>"S");
      $recordArray[] = array("field"=>"code","value"=>$code,"type"=>"S");
      $recordArray[] = array("field"=>"validCode","value"=>$valid,"type"=>"S");
      upsertRecord("ipAllowedList", $recordArray,0);
      if(sendMailSMTPFromTemplate($generalData['e_senderEmail'],$generalData['e_senderName'],[],[],[],"toAdminIP","",$codeToSend,""))
      //if(sendMailSMTPFromTemplate($generalData['e_senderEmail'],$generalData['e_senderName'],[],[],[],"toAdminContact","",$code,""))
      {
       $msgArr=
       [
        "reload"=>"N",
        "reloadafter"=>"Y",
        "removerecordsIDs"=>[],
        "returnURL"=>$returnURL,
         "notifHeader"=>"Verification Code",
         "notifMessage"=>"Email Verification Code has been sent.",
         "firldsRed"=>"",
         "closeStatus"=>"show"
       ];	
      }
      else
      {
       $msgArr=["reload"=>"N","reloadafter"=>"N","removerecordsIDs"=>[],"returnURL"=>"","notifHeader"=>"Form Error","notifMessage"=>"Email was not send.","firldsRed"=>"","closeStatus"=>"show"];
      }    
     }
     else
     {//user doesnt exist
      $msgArr=
      [
       "reload"=>"N",
       "reloadafter"=>"N",
       "removerecordsIDs"=>[],
       "returnURL"=>"",
       "notifHeader"=>"Form Error",
       "notifMessage"=>"Login doesn't exist",
       "firldsRed"=>"",
       "closeStatus"=>"show",
      ];	
     }     
    }
    else
    {//error validation
     $msgArr=
     [
      "reload"=>"N",
      "reloadafter"=>"N",
      "removerecordsIDs"=>[],
      "returnURL"=>"",
      "notifHeader"=>"Form Error",
      "notifMessage"=>"Please enter required values.",
      "firldsRed"=>$error_msg,
      "closeStatus"=>"show",
     ];	     
    }
   }
   else
   {
    $msgArr=["reload"=>"N","reloadafter"=>"N","removerecordsIDs"=>[],"returnURL"=>"","notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];				
   }
   echo json_encode($msgArr);
   break;
  }
  case "verifyIP":
  {
   $login = isset($_POST['uLoginName']) ? htmlspecialchars(trim($_POST['uLoginName']), ENT_QUOTES, 'UTF-8') : '';
   $returnURL = isset($_POST['returnURL']) ? htmlspecialchars(trim($_POST['returnURL']), ENT_QUOTES, 'UTF-8') : '';
   $code = (isset($_POST['iprefcode']) && preg_match('/^\d+$/', trim($_POST['iprefcode']))) ? trim($_POST['iprefcode']) : '';
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    $validate=[];
    $validate[]=["field"=>"uLoginName","value"=>$login];
    $validate[]=["field"=>"iprefcode","value"=>$iprefcode];
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct	
     if (isset($_SESSION['last_submit_verip'])) {
      $cooldown = 30; // seconds
      $timeSinceLast = time() - $_SESSION['last_submit_verip'];
      if ($timeSinceLast < $cooldown) {
       $wait = $cooldown - $timeSinceLast;
       $msgArr=
       [
        "reload"=>"N",
        "reloadafter"=>"N",
        "removerecordsIDs"=>[],
        "returnURL"=>"",
         "notifHeader"=>"Verification Code",
         "notifMessage"=>"Please wait {$wait} seconds before submitting again.",
         "firldsRed"=>"",
         "closeStatus"=>"show"
       ];	    
   //    /die("? Please wait {$wait} seconds before submitting again.");
      }
     }  
     $_SESSION['last_submit_verip'] = time();
     if(checkIfUserExists($login)){
      $ipData=get1Record("select ipString,ipType,allowed,code,validCode from ipAllowedList where ipString='".$ipVal."' and code='".$code."'");
      if($ipData["validCode"]-time()>0)
      {//valid Code - wszystko ok

       $recordArray[] = array("field"=>"allowed","value"=>"Y","type"=>"S");
       $recordArray[] = array("field"=>"code","value"=>"","type"=>"S");
       $recordArray[] = array("field"=>"validCode","value"=>"","type"=>"S");
       $whereClause="ipString='".$ipVal."'";
       updateRecord("ipAllowedList", $whereClause, $recordArray, 0);       
       $msgArr=
       [
        "reload"=>"Y",
        "reloadafter"=>"N",
        "removerecordsIDs"=>[],
        "returnURL"=>$returnURL,
        "notifHeader"=>"IP Request",
        "notifMessage"=>"IP is Enabled. Login now.",
        "firldsRed"=>"",
        "closeStatus"=>"show",
       ];	       
      }
      else
      {//code expired
       $msgArr=
       [
        "reload"=>"N",
        "reloadafter"=>"N",
        "removerecordsIDs"=>[],
        "returnURL"=>"",
         "notifHeader"=>"Code Expired",
         "notifMessage"=>"Request sending a new one",
         "firldsRed"=>"",
         "closeStatus"=>"show"
       ];	       
      }
     }
     else
     {//user doesnt exist
      $msgArr=
      [
       "reload"=>"N",
       "reloadafter"=>"N",
       "removerecordsIDs"=>[],
       "returnURL"=>"",
       "notifHeader"=>"Form Error",
       "notifMessage"=>"Data mismatch.",
       "firldsRed"=>"",
       "closeStatus"=>"show",
      ];	
     }     
    }
    else
    {//error validation
     $msgArr=
     [
      "reload"=>"N",
      "reloadafter"=>"N",
      "removerecordsIDs"=>[],
      "returnURL"=>"",
      "notifHeader"=>"Form Error",
      "notifMessage"=>"Please enter required values.",
      "firldsRed"=>$error_msg,
      "closeStatus"=>"show",
     ];	     
    }
   }
   else
   {
    $msgArr=["reload"=>"N","reloadafter"=>"N","removerecordsIDs"=>[],"returnURL"=>"","notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];				
   }
   echo json_encode($msgArr);   
   break;
  }
 }
 */