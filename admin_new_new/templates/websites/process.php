<?php
if(isset($_SESSION['adminuser']))
{
	foreach($_REQUEST as $m => $t){$$m=$t;}
	//print_r($_REQUEST);exit;

	$date=date("Y-m-d H:i:s");
	switch($cmd){
		case "saveItem":{
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    $validate=[];
    $validate[]=["field"=>"metaTitle","value"=>@$metaTitle];
    $validate[]=["field"=>"metaDescription","value"=>@$metaDescription];
    $validate[]=["field"=>"linkText","value"=>@$linkText];
    $error_msg=validateForm($validate); 
    if(count($error_msg)==0)
    {//all correct		
     $recordArray=[];
     $recordArray[] = array("field"=>"metaTitle","value"=>$metaTitle,"type"=>"S");
     $recordArray[] = array("field"=>"metaDescription","value"=>$metaDescription,"type"=>"S");
     $recordArray[] = array("field"=>"userModified","value"=>"0","type"=>"N");
     $recordArray[] = array("field"=>"lastModified","value"=>$date,"type"=>"C");
     $recordArray[] = array("field"=>"linkText","value"=>$linkText,"type"=>"S");
     $recordArray[] = array("field"=>"pageHeader","value"=>$pageHeader,"type"=>"C");
     $recordArray[] = array("field"=>"pageSnippet","value"=>$pageSnippet,"type"=>"C");
     $recordArray[] = array("field"=>"showFooterMenu","value"=>$showFooterMenu,"type"=>"YN");
     $recordArray[] = array("field"=>"showSitemap","value"=>$showSitemap,"type"=>"YN");
     if($_SESSION['adminuser']['userType']=='sa'){
      $recordArray[] = array("field"=>"canDelete","value"=>$canDelete,"type"=>"YN");
      $recordArray[] = array("field"=>"canModify","value"=>$canModify,"type"=>"YN");
     }
     $theTable="wwwPages";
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
    {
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
    $validate[]=["field"=>"file_name","value"=>@$fileName];
    $validate[]=["field"=>"metaTitle","value"=>@$metaTitle];
    $validate[]=["field"=>"metaDescription","value"=>@$metaDescription];
    $validate[]=["field"=>"linkText","value"=>@$linkText];
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct			
     $recordArray=[];
     $recordArray[] = array("field"=>"id_item","value"=>"","type"=>"E");
     $recordArray[] = array("field"=>"fileName","value"=>strtolower($fileName),"type"=>"F");
     $recordArray[] = array("field"=>"metaTitle","value"=>$metaTitle,"type"=>"S");
     $recordArray[] = array("field"=>"metaDescription","value"=>$metaDescription,"type"=>"S");
     $recordArray[] = array("field"=>"content","value"=>$content,"type"=>"C");
     $recordArray[] = array("field"=>"userModified","value"=>"0","type"=>"N");
     $recordArray[] = array("field"=>"lastModified","value"=>$date,"type"=>"C");
     $recordArray[] = array("field"=>"linkText","value"=>$linkText,"type"=>"S");
     $recordArray[] = array("field"=>"pageHeader","value"=>$pageHeader,"type"=>"C");
     $recordArray[] = array("field"=>"pageSnippet","value"=>$pageSnippet,"type"=>"C");
     $recordArray[] = array("field"=>"showFooterMenu","value"=>$showFooterMenu,"type"=>"YN");
     $recordArray[] = array("field"=>"showSitemap","value"=>$showSitemap,"type"=>"YN");
     if($_SESSION['adminuser']['userType']=='sa'){
      $recordArray[] = array("field"=>"canDelete","value"=>$canDelete,"type"=>"YN");
      $recordArray[] = array("field"=>"canModify","value"=>$canModify,"type"=>"YN");
     }    
     $idrec=insertRecord("wwwPages",$recordArray,0);

  $fileName=sanitize("F", $fileName);
  $data_index='<?php
  include("'.$document_root.'static/settings.php");
  include("'.$document_root.'static/general.php");
  include("'.$document_root.'routines/classWWWPage.php"); 
  /*
  if $pagetype="www" => must $file_name be specified
  else not
  */
  $pagetype="www";
  $file_name="'.strtolower($fileName).'";
  $thisTemplate = "page.php";

  $wwwData = new wwwPage(0,$file_name);
  $breadCrumb[]=["name"=>"Home","link"=>$pathslash,"alt"=>"Letterboxes,Letterbox Manufacturer,Secure Postboxes,Mailboxes,Letter Boxes UK","linkA"=>"Y"];
  $breadCrumb[]=["name"=>$wwwData->getLinkName(),"link"=>$path.$_SERVER["REQUEST_URI"],"alt"=>$wwwData->getMetaTitle(),"linkA"=>"N"];

  $jsonitemWeb=[
    "@context"=>"https://schema.org",
    "@type"=>"WebPage",
    "isPartOf"=>[
      "@type"=>"WebSite",
      "url"=>$pathslash,
      "name"=>$generalData["brand"]
    ],
    "name"=>$generalData["brand"].":".$wwwData->getMetaTitle(),
    "url"=>$path.$_SERVER["REQUEST_URI"]
  ];

  $schemajsonBreadArr=["@context"=>"https://schema.org","@type"=>"BreadcrumbList","itemListElement"=>[]];
  foreach($breadCrumb as $m=>$t)
  {
   $schemajsonBreadArr["itemListElement"][]=["@type"=>"ListItem","position"=>$m+1,"name"=>$t["name"],"item"=>$t["link"]];
  }
  $metaDat["schemajsonWeb"]=$jsonitemWeb;
  $metaDat["schemajsonBread"]=$schemajsonBreadArr;

  $metaDat["title"]=$wwwData->getMetaTitle();
  $metaDat["description"]=$wwwData->getMetaDescription();
  include($document_root.$templateSetPath."includes/top.php");
  include($document_root.$templateSetPath.$thisTemplate);
  include($document_root.$templateSetPath."includes/footer.php");';

     //createFile("x_".strtolower($webfile_name),$data_index);				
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

		case "deleteItem":{   
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    $sql="SELECT fileName FROM wwwPages WHERE id_item =".$uniqueID;
    $recordWWW=get1Record($sql);
    deleteRecord("wwwPages","id_item",$uniqueID);
    //@unlink($document_root."x_".$recordWWW["file_name"]);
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
   {
    $msgArr=["reload"=>"N","reloadafter"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];				
   }
   echo json_encode($msgArr);	
   break;    
		}
	}
}
function createFile($fname,$content)
{
	global $document_root;
	$fp = fopen($document_root.$fname,"wb");
	fwrite($fp,$content);
	fclose($fp);		
}