<?php
/* function getFAQforSecID($fqid) 
 * function showFAQ4Sorting($array,$pathToImgFolder) 
 * function getSections4FAQ($id_item,$id_sec) 
 */

function getFAQforSecID($fqid)
{/*ok*/
		global $pDB;
		$listFAQ = array();
    $sql = "SELECT faqa.id_item,faqa.question,faqa.answer,faqa.visible,image
    FROM faq as faqa
    JOIN faq_relations as faqr ON faqr.id_sec = '$fqid' and faqa.id_item = faqr.id_item
    ORDER BY faqr.position ASC;";
				//echo $sql;
    $result = mysqli_query($pDB,$sql);
    while ($row = mysqli_fetch_assoc($result)){
      $listFAQ[] = $row;
    }
				return $listFAQ;
}

/*function getAllFAQ()
{
 global $pDB;
 $listFAQ=[];
 $sql = "SELECT id_item,question,answer,visible FROM faq where visible='Y' and question!='' and answer!='' order by id_item";
	$result = mysqli_query($pDB,$sql);
	if(mysqli_num_rows($result)>0)
 {
  while($row = mysqli_fetch_assoc($result)){
   $listFAQ[]=$row;
  }
 }
 return $listFAQ;
}*/

function showFAQ4Sorting($array,$pathToImgFolder)
{/*ok*/
?>
<ul id="sortable" class="">
	<?php 
	foreach ($array as $m=>$t)
	{
		$img=checkIfFileExists($pathToImgFolder,$t["image"],"placeholder.jpg");
	?>
	<li data-id="<?=$t["id_item"];?>" class="sortElement">
		<div class="sortElementImg"><img class="img50" src="<?=$img["fullPath"];?>"></div>
		<div class="sortElementR">
			<div class="sortElementHeader"><?=$t["question"];?><div class="sortElementDet fl_r">Visible: <?=$t["visible"];?></div></div>
			<div class="sortElementTxt"><?=substr(strip_tags($t["answer"]),0,350)."....";?></div>
		</div>
	</li>
	<?php 
	} ?>
</ul>
<?php
}

function getSections4FAQ($id_item,$id_sec)
{
	global $pDB;
	unset($sections4Items);
	$sections4Items=[];
	$sql = "SELECT s.id_sec,s.name,s.id_parent,s.visible FROM faq_relations as ar,faq_sections as s WHERE ar.id_item='$id_item' and ar.id_sec=s.id_sec and s.visible='Y' ORDER BY s.id_sec ASC;";

	if($id_item=="" && $id_sec>0){
		$sql = "SELECT s.id_sec,s.name,s.id_parent,s.visible FROM faq_sections as s WHERE s.id_sec='$id_sec' ORDER BY s.id_sec ASC;";
	}
	$result = mysqli_query($pDB,$sql);
	if(mysqli_num_rows($result)>0)
	{
		while($row = mysqli_fetch_assoc($result)){
			$trailDataFromIDArtSec=[];
			$sections4Items[]=$row;
		}
		return $sections4Items;
	}
	return $sections4Items;
}