<?php
/*class Article*/
class Article{
		public $data=[];
  private $isEmpty = true; 
  
		var $sid;
 public function __construct($id_item, $sid)
 {
  global $pDB, $sqlQuery, $defaultSet;

  $this->data = $defaultSet["articles"];
  if (empty($id_item)) {
   return;
  }

  $value = mysqli_real_escape_string($pDB, $id_item);
  $result = mysqli_query($pDB, $sqlQuery["articles"]." WHERE id_item = '$value'");
  if (mysqli_num_rows($result) > 0) {
   $this->data = mysqli_fetch_assoc($result);
   $this->isEmpty = false;
  }
 }
  
		public function getArticleId(){
				return $this->data['id_item'];
		}   
		public function getArticleTitle(){
				return $this->data['name'];
		}   
		public function getArticleLink(){
				return createLinkForArt($this->getArticleTitle(), $this->getArticleId(), $this->getAllSections4Article()[0][0],	$this->getArticlePrefixLink());
		}			
		public function getArticleContent(){
				return $this->data['content'];
		}   
		public function getArticleDate(){
				return $this->data['date'];
		}   
		public function getArticleVisibility(){
				return $this->data['visible'];
		}   
		public function getArticleMetaTitle(){
				return $this->data['metaTitle'];
		}   
		public function getArticleMetaDescription(){
				return $this->data['metaDescription'];
		}   
		public function getArticlePrefixLink(){
				return $this->data['prefixlink'];
		}   
		public function getArticleImage(){
				return $this->data['image'];
		}   
		public function getAllSections4Article(){
				return getSections4Article($this->getArticleId(),$this->sid);
		}
}
/*end class Article*/
