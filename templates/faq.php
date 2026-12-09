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
 <div class="faq">
 <?php
  $pQuery = $sqlQuery["faq"]." WHERE visible = 'Y'";
  $pRes = mysqli_query($pDB,$pQuery);
  while($pRow = mysqli_fetch_array($pRes)){
  ?>
   <div class="faq_question" align="left"><?= $pRow["question"];?></div>
   <div class="faq_answer" align="left"><?= $pRow["answer"];?></div>
  <?php	
  }
 ?>
 </div> 
</div>
