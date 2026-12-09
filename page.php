<?php
$pageName=$_REQUEST['site'];
if(empty($pageName)){
 //redirect
 header("Location: " . ((isset($_SERVER['HTTPS']) ? "https" : "http") . "://" . $_SERVER['HTTP_HOST'] . "/"));
 exit;
}
else
{
 include("static/settings.php");
 include($document_root."static/sql/sql_wwwPages.php");
 include($document_root."routines/classWWWPage.php"); 
 $includeJS=[];
 $pathComponennts = explode('/', $_REQUEST['site']);
 $fileName = end($pathComponennts);
 $thisTemplate=$fileName;
 //echo $fileName;
 $wwwData = new WWWPage(0,$fileName);
 $idwww=$wwwData->getPageId();
 $metaDat["title"]=$wwwData->getPageMetaTitle();
 $metaDat["description"]=$wwwData->getPageMetaDescription();
 include($document_root.$templateSetPath.'includes/top.php');
 if (file_exists($document_root.$templateSetPath.$thisTemplate))
 {
  include($document_root.$templateSetPath.$thisTemplate);
 }
 else
 {
  include($document_root.$templateSetPath."page.php");
 }
 include($document_root.$templateSetPath.'includes/footer.php'); 
}

 
