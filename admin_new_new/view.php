<?php
include("static/settings.php");
require_once __DIR__.'/static/admin_session.php';
requireAdminSession($pathAdminSlash.'index.php', ($_GET['mode'] ?? '') === 'process');

 include($document_root."static/general.php");
 $folder=$_GET['folder'];
 $mode=$_GET['mode'];
 $cmd=@$_REQUEST["cmd"];
 $cmd2=@$_REQUEST["cmd2"];
 
 include($document_root.$adminSetPath."static/admin_settings.php");

	//printR($adminMenuTree);
 switch($folder)
 {
  case "articles":
  {
   $id_item=intval(@$_REQUEST['id_item']);
   if(!checksIfIDExists("articles","id_item",$id_item) && $id_item>0){header("Location: ".$pathAdminSlash.$fileUploadSetting["articles"]["folder"]."editItem.php"); exit;}
   checkedToAccess("Content");
   checkedToAccess("Articles");
   include($document_root."static/sql/sql_articles.php");
   include($document_root."routines/classArticles.php");
   include($document_root."routines/classArticleSection.php");
   include($document_root."routines/functionsArticles.php");
   break;		
  }
  case "articlessections":
  {
   $sid=intval(@$_REQUEST['sid']);
   if(!checksIfIDExists("articles_sections","id_sec",$sid) && $sid>0){header("Location: ".$pathAdminSlash.$fileUploadSetting["articlessections"]["folder"]."view.php"); exit;}
   checkedToAccess("Content");
   checkedToAccess("Articles");
   include($document_root."static/sql/sql_articles.php");
   include($document_root."routines/classArticles.php");
   include($document_root."routines/classArticleSection.php");
   include($document_root."routines/functionsArticles.php");
   break;		
  }
  case "company":
  {
   checkedToAccess("General");
   break;
  } 
  case "countries":
  {
   checkedToAccess("General");
   include($document_root."static/sql/sql_country.php");
   break;
  }     
  
  case "DBbackup":
  {
   checkedToAccess("TasksMore");
   checkedToAccess("Tasks");
   include($document_root."static/sql/sql_db_backup.php");
   break;
  }
  case "customers":
  {
   $includeJS[]="resources/basket.js";
   $includeJS[]="resources/product.js";
   $id_item=intval(@$_REQUEST['id_item']);
   if(!checksIfIDExists("customers","id_item",$id_item) && $id_item>0){header("Location: ".$pathAdminSlash."customers/editItem.php"); exit;}
   checkedToAccess("Customers");
   include($document_root."routines/classCustomers.php");
   include($document_root."routines/functionsCustomers.php");
   include($document_root."routines/functionsOrderring.php");		
   break;
  }
  case "emails":
  {
   checkedToAccess("EmailTmpl");
   include($document_root."static/sql/sql_emailTmpl.php");
   break;
  }  
  case "extrafieldgroups":
  {
   $sid=intval(@$_REQUEST['sid']);
   if(!checksIfIDExists("extrafield_groups","id_sec",$sid) && $sid>0){header("Location: ".$pathAdminSlash.$fileUploadSetting["extrafieldgroups"]["folder"]."view.php"); exit;}			
   checkedToAccess("XFields");
   include($document_root."static/sql/sql_extrafields.php");
   break;
  }
  case "extrafields":
  {
   $id_item=intval(@$_REQUEST['id_item']);
   if(!checksIfIDExists("extrafields","targetplace!='HIGHLIGHT' and id_item",$id_item) && $id_item>0){header("Location: ".$pathAdminSlash.$fileUploadSetting["xf"]["folder"]."editItem.php"); exit;}
   checkedToAccess("XFields");
   include($document_root."static/sql/sql_extrafields.php");
   break;
  }
  case "faq":
  {
   $id_item=intval(@$_REQUEST['id_item']);
   if(!checksIfIDExists("faq","id_item",$id_item) && $id_item>0){header("Location: ".$pathAdminSlash.$fileUploadSetting["faq"]["folder"]."editItem.php"); exit;}
   checkedToAccess("Content");
   checkedToAccess("FAQ");
   include($document_root."static/sql/sql_faq.php");
   include($document_root."routines/classFAQ.php");
   include($document_root."routines/classFAQSections.php");
   include($document_root."routines/functionsFAQ.php");		
   break;
  }
  case "faqsections":
  {
   $sid=intval(@$_REQUEST['sid']);
   if(!checksIfIDExists("faq_sections","id_sec",$sid) && $sid>0){header("Location: ".$pathAdminSlash.$fileUploadSetting["faqsections"]["folder"]."view.php"); exit;}			
   checkedToAccess("Content");
   checkedToAccess("FAQ");
   include($document_root."static/sql/sql_faq.php");
   include($document_root."routines/classFAQ.php");
   include($document_root."routines/classFAQSections.php");
   include($document_root."routines/functionsFAQ.php");
   break;
  }
  case "gateways":
  {
   $id_item=intval(@$_REQUEST['id_item']);
   if(!checksIfIDExists("gateways","id_item",$id_item) && $id_item>0){header("Location: ".$pathAdminSlash."gateways/editItem.php"); exit;}
   checkedToAccess("PayGateway");
   include($document_root."static/sql/sql_gateways.php");
   break;
  }
  case "orders":
  {
   $id_item=intval(@$_REQUEST['id_invoice']);
   if(!checksIfIDExists("ordersNEW","id_invoice",$id_item) && $id_item>0){header("Location: ".$pathAdminSlash."orders/editItem.php"); exit;}
   checkedToAccess("OrdersMore");
   checkedToAccess("Orders");
   //include($document_root."static/sql/sql_products.php");
   include($document_root."static/sql/sql_country.php");
   include($document_root."static/sql/sql_orders.php");
   //include($document_root."routines/classProduct.php");
   include($document_root."routines/classCustomers.php");
   include($document_root."routines/classOrder.php");
   include($document_root."routines/functionsOrderring.php");
   break;	
  }

  case "priceupdate":
  {
   checkedToAccess("Prices");
   break;
  }  
  
  case "products":
  {
   $includeJS[]="product.js";
   //$includeJS[]="resources/productshared.js";
   $id_item=intval(@$_REQUEST['id_item']);
   if(!checksIfIDExists("products","id_item",$id_item) && $id_item>0){header("Location: ".$pathAdminSlash.$fileUploadSetting["products"]["folder"]."editItem.php"); exit;}
   checkedToAccess("Content");
   checkedToAccess("Sections");
   checkedToAccess("Products");
   include($document_root."static/sql/sql_products.php");
   include($document_root."routines/classProduct.php");
   include($document_root."routines/classSection.php");
   include($document_root."routines/functionsProduct.php");
   
   break;
  }

  case "producthighlights":
  {
   $id_item=intval(@$_REQUEST['id_item']);
   if(!checksIfIDExists("extrafields","targetplace='HIGHLIGHT' and id_item",$id_item) && $id_item>0){header("Location: ".$pathAdminSlash.$fileUploadSetting["xfHIGHLIGHT"]["folder"]."editItem.php"); exit;}
   checkedToAccess("XFields");
   break;
  }		
  case "pdfdocs":
  {

   $id_item=intval(@$_REQUEST['id_item']);
   if(!checksIfIDExists("pdfs","id_item",$id_item) && $id_item>0){header("Location: ".$pathAdminSlash.$fileUploadSetting["pdfdocs"]["folder"]."editItem.php"); exit;}
   checkedToAccess("Content");
   checkedToAccess("PDFs");
   include($document_root."static/sql/sql_pdfs.php");
   include($document_root."routines/classFPDF.php");   
   break;
  }	
  case "reviews":
  {
   $sid=intval(@$_REQUEST['sid']);
   if(!checksIfIDExists("sections","id_sec",$sid) && $sid>0){header("Location: ".$pathAdminSlash.$fileUploadSetting["sections"]["folder"]."view.php"); exit;}				
   checkedToAccess("Reviews");
   checkedToAccess("ReviewsMore");
   include($document_root."routines/classProduct.php");
   include($document_root."routines/classSection.php");
   include($document_root."routines/functionsProduct.php");
   break;	
  }   
  case "sections":
  {
   $sid=intval(@$_REQUEST['sid']);
   $id_item=intval(@$_REQUEST['id_item']);
   if(!checksIfIDExists("sections","id_sec",$sid) && $sid>0){header("Location: ".$pathAdminSlash.$fileUploadSetting["sections"]["folder"]."view.php"); exit;}
   checkedToAccess("Content");
   checkedToAccess("Products");
   checkedToAccess("Sections");
   include($document_root."static/sql/sql_products.php");
   include($document_root."routines/classProduct.php");
   include($document_root."routines/classSection.php");
   include($document_root."routines/functionsProduct.php");
   break;	
  }  
  case "shippingparcel":
  case "shippingrates":
  {
   checkedToAccess("Shipping");
   include($document_root."static/sql/sql_shipping.php");
   break;
  }
  case "shippingzones":
  {
   $id_item=intval(@$_REQUEST['id_item']);
   if(!checksIfIDExists("shipping_zones","id_item",$id_item) && $id_item>0){header("Location: ".$pathAdminSlash."shippingzones/editItem.php"); exit;}   
   checkedToAccess("Shipping");
   include($document_root."static/sql/sql_shipping.php");
   break;
  }
  case "snippets":
  {
   $id_item=intval(@$_REQUEST['id_item']);
   if(!checksIfIDExists("snippets","id_item",$id_item) && $id_item>0){header("Location: ".$pathAdminSlash."snippets/editItem.php"); exit;}
   checkedToAccess("Content");
   checkedToAccess("Snippets");
   include($document_root."routines/classArticles.php");
   include($document_root."routines/classArticleSection.php");
   include($document_root."routines/functionsArticles.php");
   break;		
  }  
  case "tasks":
  {
   $id_item=intval(@$_REQUEST['id_item']);
   if(!checksIfIDExists("tasks","id_item",$id_item) && $id_item>0){header("Location: ".$pathAdminSlash."tasks/view.php"); exit;}
   checkedToAccess("TasksMore");
   checkedToAccess("Tasks");
   include($document_root."static/sql/sql_tasks.php"); 
   break;
  }  
  case "tools":
  {
   include($document_root."routines/classCustomers.php"); 
   checkedToAccess("Tools");
   break;
  }  
    
  case "users":
  {
   $id_item=intval(@$_REQUEST['id_item']);
   if(!checksIfIDExists("user","id_item",$id_item) && $id_item>0){header("Location: ".$pathAdminSlash."users/editItem.php"); exit;}
   checkedToAccess("AdminUsers");
   include($document_root."static/sql/sql_user.php");
   break;
  }	
  case "websites":
  {
   $id_item=intval(@$_REQUEST['id_item']);
   if(!checksIfIDExists("wwwPages","id_item",$id_item) && $id_item>0){header("Location: ".$pathAdminSlash."websites/abcview.php"); exit;}   
   checkedToAccess("WwwContent");
   include($document_root."static/sql/sql_wwwPages.php");
   include($document_root."routines/classWWWPage.php");    
   break;
  }		
 }
 $metaDat["title"]='Administration';
 $metaDat["description"]='Administration for Lettasafe';

	$uID=$_SESSION['adminuser']['userID'];
	$uLStatus=$_SESSION['adminuser']['logged'];
	$uType=$_SESSION['adminuser']['userType'];
	$thisTemplate=$folder."/".$mode.".php";
	if(is_file($document_root.$adminSetPath.$adminTemplateSetPath.$thisTemplate)){
		if(!empty($cmd2) && $mode!=='process'){
   if($cmd2=='o'){include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/top_empty.php');}
   if($cmd2=='e'){include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/top_nocss.php');}
			include($document_root.$adminSetPath.$adminTemplateSetPath.$thisTemplate);
   if($cmd2=='o'){include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/bottom.php');}
   if($cmd2=='e'){include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/bottom_nocss.php');}   
		}
  else if(!empty($cmd))
  {
   include($document_root.$adminSetPath.$adminTemplateSetPath.$thisTemplate);
  }
		else{
   //if($_SERVER["REMOTE_ADDR"]=='46.204.12.230'){print_r($_SESSION);}
			include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/top.php');
			include($document_root.$adminSetPath.$adminTemplateSetPath.$thisTemplate);
			include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/bottom.php');
		}
	}
	else
 {
  include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/top_login.php');
  include($document_root.$adminSetPath.$adminTemplateSetPath."index.php");
  include($document_root.$adminSetPath.$adminTemplateSetPath.'includes/bottom_login.php');
//	header("Location: ".$pathAdminSlash."login.php");
	}
