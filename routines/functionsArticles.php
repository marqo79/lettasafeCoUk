<?php
/* function showArticles4Sorting($array,$pathToFileAfterRoot) 
 * function getArticleData($id_art,$full=true) 
 * function getAllArticlesABC() 
 * function getSections4Article($id_item,$id_sec) 
 * 
 */

function showArticles4Sorting($array,$pathToFileAfterRoot)
{/*ok*/
	?>
	<ul id="sortable" class="">
		<?php 
		foreach ($array as $m=>$t)
		{
			$img=checkIfFileExists($pathToFileAfterRoot,$t["image"],"placeholder.jpg")
		?>
		<li data-id="<?=$t["id_item"];?>" class="sortElement">
			<div class="sortElementImg"><img class="img50" src="<?=$img["fullPath"];?>"></div>
			<div class="sortElementR">
				<div class="sortElementHeader"><?=$t["name"];?><div class="sortElementDet fl_r"><?=$t["date"];?> Visible: <?=$t["visible"];?></div></div>
				<div class="sortElementTxt"><?=substr(strip_tags($t["content"]),0,350)."....";?></div>
			</div>
		</li>
		<?php 
		} ?>
	</ul>
<?php
}

function getArticleData($id_art,$full=true)
{
 global $pDB;
 $artData=[];
 if($full){
  $sql = "SELECT metaTitle,metaDescription,name,content,date,null as sections FROM articles WHERE id_item = \"$id_art\" and visible = \"Y\";";
 }else{
  $sql = "SELECT metaTitle,metaDescription FROM articles WHERE id_item = \"$id_art\" and visible = \"Y\";";
 } 
 $result = mysqli_query($pDB,$sql);
 //echo $sql;
	if(mysqli_num_rows($result)>0)
 {
  $row = mysqli_fetch_assoc($result);
  if($full){
   $row["sections"]=getSections4Article($id_art,0);
  }
  $artData=$row;
 }
 return $artData;
}

function getAllArticlesABC()
{/*ok*/
	global $pDB,$path;
	$allArticles=[];
	$sql="select a.id_item,a.name,a.content,a.date,a.visible,a.metaTitle,a.metaDescription,a.prefixlink,a.image,count(ar.id_item) as assigned from articles as a 
	left join articles_relations as ar on ar.id_item=a.id_item
	group by a.id_item
	order by a.id_item";
	$result = mysqli_query($pDB,$sql);
	if(mysqli_num_rows($result)>0)
	{
		while($row = mysqli_fetch_assoc($result)){
			$allArticles[]=$row;
		}
		return $allArticles;
	}
}

function getSections4Article($id_item,$id_sec)
{
	global $pDB;
	unset($sections4Items);
	$sections4Items=[];
	$sql = "SELECT s.id_sec,s.name,s.position,s.id_parent,s.visible,s.metaTitle,s.metaDescription,s.prefixlink FROM articles_relations as ar,articles_sections as s WHERE ar.id_item='$id_item' and ar.id_sec=s.id_sec and s.visible='Y' ORDER BY s.id_sec ASC;";

	if($id_item=="" && $id_sec>0){
			$sql = "SELECT s.id_sec,s.name,s.position,s.id_parent,s.visible,s.metaTitle,s.metaDescription,s.prefixlink FROM articles_sections as s WHERE s.id_sec='$id_sec' ORDER BY s.id_sec ASC;";
	}
 //echo $sql;
	$result = mysqli_query($pDB,$sql);
	if(mysqli_num_rows($result)>0)
	{
		while($row = mysqli_fetch_assoc($result)){
			$sections4Items[]=$row;
		}
		return $sections4Items;
	}
	return $sections4Items;
}