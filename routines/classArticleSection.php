<?php
/*class ArticleSection*/
class ArticleSection{
	public $data=[];
 private $isEmpty = true; 
 
 public function __construct($id_sec)
 {
  global $pDB, $sqlQuery, $defaultSet;

  $this->data = $defaultSet["articles_sections"];
  if (empty($id_sec)) {
   return;
  }

  $value = mysqli_real_escape_string($pDB, $id_sec);
  $result = mysqli_query($pDB, $sqlQuery["articles_sections"]." WHERE id_sec = '$value'");
  if (mysqli_num_rows($result) > 0) {
   $this->data = mysqli_fetch_assoc($result);
   $this->isEmpty = false;
  }
 }
	public function getArticleSectionId(){
		return $this->data['id_sec'];
	}   
	public function getArticleSectionParent(){
		return $this->data['id_parent'];
	}
	public function getArticleSectionPosition(){
		return $this->data['position'];
	}
	public function getArticleSectionTitle(){
		return $this->data['name'];
	}   
	public function getArticleSectionContent(){
		return $this->data['content'];
	}   
	public function getArticleSectionLink(){
		return createLinkForArticleSection($this->getArticleSectionTitle(), $this->getArticleSectionId(), $this->getArticleSectionPrefixLink());
	}			
	public function getArticleSectionVisibility(){
		return $this->data['visible'];
	}   
	public function getArticleSectionMetaTitle(){
		return $this->data['metaTitle'];
	}   
	public function getArticleSectionMetaDescription(){
		return $this->data['metaDescription'];
	}   
	public function getArticleSectionPrefixLink(){
		return $this->data['prefixlink'];
	}
	public function getArticleSectionImage(){
		return $this->data['image'];
	} 
	public function getTrail()
	{
		global $trailData,$sqlQuery;
		$trailData=[];
		return getTrailParentTreeFromID($sqlQuery["articles_sections"],"id_sec",$this->getArticleSectionId(),"id_parent",$trailData);
	}
	public function getArticles()
	{
		return getArticlesforSecID($this->getArticleSectionId(),true);
	}
	public function getSubSections()
	{
  global $sqlQuery;
		//return getArticlesSectionsforParentID($this->getArticleSectionId());
		return getDependantforParentID($this->getArticleSectionId(),$sqlQuery["articles_sections"]." WHERE id_parent={?} ORDER BY position, id_sec ASC;");
	}		
}		
/*end class ArticleSection*/
