<div class="content">
 <?php
 if(!empty($wwwData->getPageHeader())){
 ?>
 <span class="titleBody"><?=$wwwData->getPageHeader();?></span> 
 <?php
 }
 if(!empty($wwwData->getPageSnippet())){
 ?> 
 <div class="pageContent">
  <?=$wwwData->getPageSnippet();?>
 </div>

 <?php
 }
 ?>
</div>  
<?php
include($document_root."routines/functionsSitemap.php");

$productsTree = listProductTree(1);
$articlesTree = listArticleTree(1);
$pages = listStaticPages();
?>
<?php
/*
<div class="columns">
 <ul>
  <?=renderProductsTreeContentOnly($productsTree); ?>
  <?=renderArticleTreeContentOnly($articlesTree); ?>
  <?=renderStaticPagesContentOnly($pages); ?>
 </ul>
</div>
 * */
?>
<div class="columns">
 <div class="column"><div class="sm_header">Products:</div><?=renderProductsTree($productsTree); ?><div class="sm_header">Pages:</div><?=renderStaticPages($pages); ?></div>
 <div class="column"><div class="sm_header">Articles:</div><?=renderArticleTree($articlesTree); ?></div>
</div>