<?php
include("static/settings.php");
include($document_root."static/sql/sql_articles.php");
include($document_root."static/sql/sql_homeRotator.php");

include($document_root."routines/classArticles.php");
include($document_root."routines/classArticleSection.php");
include($document_root."routines/functionsArticles.php");
$includeJS=[];
//printR($_REQUEST);
$aid=$_REQUEST['aid'];
$sid=$_REQUEST['sid'];
if(empty($aid) || !is_numeric($aid)){$aid=0;}
if(empty($sid) || !is_numeric($sid)){$sid=1;}

$idwww=$aid+2000;
$fileName= "article.php";
$thisTemplate = "article.php";


$article = new Article($aid,0);
$articleSection = new ArticleSection($sid,1);
if (empty($article->data['id_item']) || empty($articleSection->data['id_sec'])) {
 header("HTTP/1.1 404 Not Found");
 include($document_root.$templateSetPath.'includes/top.php');
 include($document_root.$templateSetPath.'404.php'); // jeśli masz plik 404
 include($document_root.$templateSetPath.'includes/footer.php'); 
 exit;
}
else
{
 $trail=getTrailParentTreeFromID($sqlQuery["articles_sections"],"id_sec",$sid,"id_parent",$trailData);
 $breadCrumb[]=["name"=>"Home","link"=>$pathslash,"alt"=>"Letterboxes,Letterbox Manufacturer,Secure Postboxes,Mailboxes,Letter Boxes UK","linkA"=>"Y"];
 foreach($trail as $m=>$t)
 {
  $linkA="Y";
  $breadCrumb[]=["name"=>$t["name"],"link"=>createLinkForArticleSection($t['name'], $t['id_sec'], $t['prefixlink']),"alt"=>$t["name"],"linkA"=>$linkA];
 }
 $breadCrumb[]=["name"=>$article->getArticleTitle(),"link"=>createLinkForArt($article->getArticleTitle(),$aid, $sid,$article->getArticlePrefixLink()), "alt"=>$article->getArticleTitle()." : ".$article->getArticleMetaTitle(),"linkA"=>"N"];
 //printR($breadCrumb);

 $metaDat["title"]=$article->getArticleMetaTitle();
 $metaDat["description"]=$article->getArticleMetaDescription();
 include(__DIR__.'/templates/includes/render-page.php');
}
