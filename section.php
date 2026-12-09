<?php 
include("static/settings.php");

include($document_root."static/sql/sql_products.php");
include($document_root."routines/classSection.php");
include($document_root."routines/functionsSection.php");
$includeJS=[];

$sid=$_REQUEST['sid'];
if(empty($sid) || !is_numeric($sid)){$sid=2;}
//echo $sid;
$fileName= "section.php";
$thisTemplate = "section.php";


$idwww=$sid+3000;
$section = new Section($sid,'');

$trail=$section->getTrail();
//printR($trail);
$breadCrumb[]=["name"=>"Home","link"=>$pathslash,"alt"=>"Letterboxes,Letterbox Manufacturer,Secure Postboxes,Mailboxes,Letter Boxes UK","linkA"=>"Y"];
foreach($trail as $m=>$t)
{
 $linkA="Y";
 $breadCrumb[]=["name"=>$t["name"],"link"=>create_section_link($t['name'], $t['id_sec']),"alt"=>$t["name"],"linkA"=>$linkA];
}
$metaDat["title"]=$section->getSectionMetaTitle();
$metaDat["description"]=$section->getSectionMetaDescription();
include(__DIR__.'/templates/includes/render-page.php');