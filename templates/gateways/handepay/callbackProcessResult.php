<?php
//include($_SERVER['DOCUMENT_ROOT'] . '/static/settings.php');
global $document_root,$document_root_to_public_html,$adminTemplateSetPath;
$document_root = $_SERVER['DOCUMENT_ROOT']."/";
$document_root_to_public_html=$_SERVER['DOCUMENT_ROOT']."/";
$pathslash="https://www.lettasafe.co.uk/"; 
$templateSetPath="templates/";
 
include($document_root."static/dbconnect.php");
include($document_root."routines/siteAPI.php");
include($document_root."routines/functionsDB.php");
include($document_root."routines/functionsCommon.php");
$generalData=getGeneralDataAll();
$res=[];
$res = $_POST;
if(is_array($res)&&!empty($res)){
 $resMmessage = $res["responseMessage"];
 $orderID = $res["transactionUnique"];
 $statusCode = $res['responseCode'];
}
/*
        ob_start();
        //print_r($_GET);
        print_r($res);
        $restosave = ob_get_contents();
        ob_end_clean();
        $restosave.="END--Marek test";
sendMailSMTPFromTemplate($generalData['e_senderEmail'],$generalData['e_senderName'],[],[],[],"toAdminContact","","",$restosave);*/

//$orderID=5865;$statusCode=0;
$recordArray[] = array("field"=>"post_raport","value"=>$restosave,"type"=>"C");
if(!empty($orderID) && $statusCode==0)
{
 $recordArray[] = array("field"=>"pay","value"=>"Y","type"=>"S");
 $recordArray[] = array("field"=>"post_raport","value"=>$resMmessage,"type"=>"E");
 $recordArray[] = array("field"=>"token","value"=>"","type"=>"E");
 $recordArray[] = array("field"=>"validToken","value"=>"","type"=>"E");
 $theTable="ordersNEW";
 $whereClause="id_invoice=".$orderID;
 updateRecord($theTable,$whereClause,$recordArray,0);

 $sql  = "SELECT name, email FROM ordersNEW where id_invoice=".$orderID;
 $orderData=get1Record($sql);
 $to=$orderData["email"];
 $toEmailName=$orderData["name"];
 sendMailSMTPFromTemplate($to,$toEmailName,[],[],[],"toCustomerOrderPaid",$orderID,$orderID,"");
 sendMailSMTPFromTemplate($generalData['e_senderEmail'],$generalData['e_senderName'],[],[],[],"toAdminOrderPaid",$orderID,$orderID,"");
 
}
else
{//error
 
}