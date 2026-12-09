<?php
$key = $_GET['q'];
?>
<div class="bar_02">
 <div class="searchtexttop">Search Results for "<span class="c_orange"><?=$key;?></span>"</div>
</div>   
<div class="sectionwrap">
<?php
$sql = "SELECT * FROM products WHERE 
  code LIKE '%".$key."%' OR
  name LIKE '%".$key."%' OR
  shortdescriptionEditor LIKE '%".$key."%' OR
  description LIKE '%".$key."%' OR
  productDetailsEditor LIKE '%".$key."%' OR
  productFixingKitsEditor LIKE '%".$key."%' OR
  productLetteringEditor LIKE '%".$key."%' OR
  productTechnicalEditor LIKE '%".$key."%' OR
  productDimensionsEditor LIKE '%".$key."%' OR
  productAssemblyInstructionsEditor LIKE '%".$key."%' OR
  productIndexDescriptionEditor LIKE '%".$key."%';";
//echo $sql;
$allItems=getAllRecords($sql);
if (count($allItems)>0)
{
 foreach($allItems as $m => $row)
 {
  sectionBoxProduct($row);
 }
}
else
{
?>
  <div><p>No Products Found in this category!</p></div>
<?php
}
?>
</div>