<?php
require_once __DIR__ . '/local-config.php';
@session_start();
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);
global 
$accType,$adminCookieMasterKey,$adminCookieName,$adminMenuTree,$adminSetPath,$arrSecProducts,$brand,$breadCrumb,$breadCrumbSeparator,$canonicalpath,$cartID,$carouselOnOff,$canonicalpathslash,$clearedGenData,$cnt1stlevel,$cntr_InBasket,$cntr_InBasketL,
$cookieJustSet,$currency,$currID,$currSymbol,$custID,$custTitlesAr,$datesReqRev,$defaultVatRate,$defaultSet,$dirBackup,$dirCSV,$discount,$document_root,$document_root_to_public_html,$exportChkBoxs,
$fileUploadSetting,$gateway,$gatewayFolder,$gatewayMode,$gatewayVendor,$generalData,$generalLogoFile,$idwww,$imagesPath,$includeCSS,$includeJS,$interval,$intervalTxt,$jsonitemListOrg,$logoDomain,$menuArray,$menuTree,$metaDat,$msgArrTemplate,
$msgArrWrongCheckSum,$myIP,$offset,$orderEdit,$pagenext,$pageprev,$pagetype,$path,$pathAdminSlash,$pathslash,$pathToPlaceHolder,$pathToPlaceHolder0,$pathToPlaceHolderArticle,$pathToShopimages,
$path_to_prod_props,$pDB,$questionShow,$refOrderCodes,$refid,$revCounters,$revOrders,$sections4ArticleID,$showNoProd,$sqlQuery,$tabs,$teaEncryptionKey,$templateSetPath,$tokenSessionValid,$tokenSessionValidTxt,$toAdminEmail,
$toAdminEmailPassword,$trailDataFromIDArtSec,$recordsPerPage,$uploadForm,$uploadFormOverride,$urlTail,$wwwData,$xcRate,$xFrom;
define('ENCRYPTION_KEY', lettaSafeConfig('LETTASAFE_ENCRYPTION_KEY')); // must be 32 bytes
define('CIPHER_METHOD', 'aes-256-cbc');
$cnt1stlevel="";

define('DEV_IP', '37.31.8.28');
define('DEV_TOOLS', true);
//gateway settings
$gatewayMode="LIVE";
$gatewayVendor="handepay";
$questionShow=false;
//$gatewayFolder="gateways/handepay/";
//end gateway settings
$uploadForm=false;
$uploadFormOverride=false;
$uploadFormOverride=true;
$sqlQuery=[];
$defaultSet=[];
$exportChkBoxs=false;
$cntr_InBasket=0;
$cntr_InBasketL="";
$urlTail="";
$custID=0;
$discount=0;
$accType='retail';
$includeCSS=[];
$includeJS=[];
$cartID=0;
$currID=1;
$metaDat=[];
$xFrom="";
$generalData=[];
$gateway=[];
$menuArray=[];
$arrSecProducts=[];
$sections4ArticleID=[];
date_default_timezone_set('Europe/London');
$carouselOnOff=false;
$showNoProd=false;


$document_root_to_public_html=$_SERVER['DOCUMENT_ROOT'].'/';
$document_root = $_SERVER['DOCUMENT_ROOT'].'/';
$path="https://www.lettasafe.co.uk"; 
$dirBackup='/home/u384056229/.db_backup/couk/';
$dirCSV='/home/u384056229/.csvFiles/';

$generalLogoFile='images/logolight250.png';
$pathslash=$path."/";
$templateSetPath="templates/";
$imagesPath="images/";
$adminSetPath="admin_new_new/";
$pathAdminSlash=$pathslash."admin_new_new/";
$adminTemplateSetPath="templates/";
$pathToShopimages="shopimages/";
$pathToPDFFIles="pdfdocs/";
$pathToPlaceHolderArticle=$pathslash.$pathToShopimages."placeholderArticle.jpg";

$pathToPlaceHolder0=$pathslash.$pathToShopimages."placeholder0.jpg";
$pathToPlaceHolder=$pathslash.$pathToShopimages."placeholder.jpg";
$pathToPlaceHolderWhite=$pathslash.$pathToShopimages."placeholderwhite.jpg";
include($document_root."static/dbconnect.php");
include($document_root."static/sql/sql_general.php");
include($document_root."routines/siteAPI.php");
include($document_root."routines/functionsDB.php");
include($document_root."routines/functionsCommon.php");
include($document_root."routines/filesUploadSizes.php");
if(isset($_SESSION['cust']) && (isset($_SESSION['cust']['logged']) && $_SESSION['cust']['logged']=='Y') && (isset($_SESSION['cust']['accType'])) && (isset($_SESSION['cust']['discountPCent'])))
{
	$custID=$_SESSION['cust']['custID'];
	$discount=$_SESSION['cust']['discountPCent'];
	$accType= strtolower($_SESSION['cust']['accType']);
}
//if(isset($_SESSION['cust']) && (isset($_SESSION['cust']['logged']) && $_SESSION['cust']['logged']=='Y')){$custID=$_SESSION['cust']['custID'];}
/////if(isset($_SESSION['cust']) && !empty($_SESSION['basket']['cartID']) && countRecords("basket","id_item=".$_SESSION['basket']['cartID'])>0){$cartID=$_SESSION['basket']['cartID'];}
/////if(isset($_SESSION['adminorder']) && !empty($_SESSION['adminorder']['cart']) && countRecords("basket","id_item=".$_SESSION['adminorder']['cart'])>0){$cartID=$_SESSION['adminorder']['cart'];}
if(!empty($_SESSION['basket']['cartID'])){$cartID=$_SESSION['basket']['cartID'];}
if(!empty($_SESSION['adminorder']['cart'])){$cartID=$cartID=$_SESSION['adminorder']['cart'];}

$defaultVatRate=20;
$adminCookieName="x8Rz7QpL2mYaT4vN";
$adminCookieMasterKey = lettaSafeConfig('LETTASAFE_ADMIN_COOKIE_MASTER_KEY');
$teaEncryptionKey = lettaSafeConfig('LETTASAFE_TEA_KEY');
$custTitlesAr=[["tVal"=>"","tName"=>"Select"],["tVal"=>"Ms","tName"=>"Ms"],["tVal"=>"Mr","tName"=>"Mr"],["tVal"=>"Mrs","tName"=>"Mrs"],["tVal"=>"Miss","tName"=>"Miss"],["tVal"=>"Dr","tName"=>"Dr"]];
$breadCrumb=[];
$breadCrumbSeparator = "&#187;";
$currency[]=["currID"=>1,"currSign"=>"&#163;","xRate"=>1];
$currency[]=["currID"=>2,"currSign"=>"$","xRate"=>0.75];//divide pound price by <-xchrate
foreach($currency as $mc =>$tc)
{
	if($tc["currID"]==$currID){$currSymbol=$tc["currSign"];$xcRate=$tc["xRate"];}
}
$tokenSessionValid=20*60;//20min
$tokenSessionValidTxt='20 minutes';
/*2h*/
$interval=2*60*60;$intervalTxt='2 hours';
//1min
//$interval=1*60;$intervalTxt='1 min';
$logoDomain="LETTASAFE.co.uk";

$returnURL="";
$msgArrWrongCheckSum=["reload"=>"N","reloadafter"=>"Y","returnURL"=>$returnURL,"notifHeader"=>"Form Error","notifMessage"=>"Please refresh the page.","firldsRed"=>"","closeStatus"=>"show"];
include($document_root."static/general.php");
$refid="P";
$refOrderCodes=[
 "P"=>["status"=>"PAID","url"=>"/view.php"],
 "U"=>["status"=>"UNPAID","url"=>"/unpaidview.php"],
 "E"=>["status"=>"QOUTE","url"=>"/qview.php"],
 "S"=>["status"=>"SELECTION","url"=>"/selview.php"],
 "Q"=>["status"=>"QUESTION","url"=>"/askview.php"],
 "R"=>["status"=>"REPLIED","url"=>"/askrepview.php"],
 "A"=>["status"=>"ARCHIVED","url"=>"/aview.php"],
 ];