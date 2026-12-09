<?php 
include("static/settings.php");
include($document_root."static/sql/sql_articles.php");
include($document_root."static/sql/sql_homeRotator.php");

include($document_root."routines/classArticles.php");
include($document_root."routines/classArticleSection.php");
include($document_root."routines/functionsArticles.php");

$includeJS=[];

$sid=$_REQUEST['sid'];
if(empty($sid) || !is_numeric($sid)){$sid=1;}
//echo $sid;
$fileName= "artsection.php";
$thisTemplate = "artsection.php";


$idwww=$sid+3000;
$articleSection = new ArticleSection($sid);

$trail=getTrailParentTreeFromID($sqlQuery["articles_sections"],"id_sec",$sid,"id_parent",$trailData);
$breadCrumb[]=["name"=>"Home","link"=>$pathslash,"alt"=>"Letterboxes,Letterbox Manufacturer,Secure Postboxes,Mailboxes,Letter Boxes UK","linkA"=>"Y"];
foreach($trail as $m=>$t)
{
 $linkA="Y";
 $breadCrumb[]=["name"=>$t["name"],"link"=>createLinkForArticleSection($t['name'], $t['id_sec'], $t['prefixlink']),"alt"=>$t["name"],"linkA"=>$linkA];
}
$metaDat["title"]=$articleSection->getArticleSectionMetaTitle();
$metaDat["description"]=$articleSection->getArticleSectionMetaDescription();
include(__DIR__.'/templates/includes/render-page.php');