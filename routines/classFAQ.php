<?php
/*class Faq*/
class Faq{
		public $data=[];
  private $isEmpty = true; 
  
		var $sid;
 public function __construct($id_item, $sid)
 {
  global $pDB, $sqlQuery;

  $this->data = ["id_item"=>"","question"=>"","answer"=>"","visible"=>"Y","image"=>""];
  $this->sid = $sid;
  if (empty($id_item)) {
   return;
  }

  $value = mysqli_real_escape_string($pDB, $id_item);
  $result = mysqli_query($pDB, $sqlQuery["faq"]." WHERE id_item = '$value'");
  if (mysqli_num_rows($result) > 0) {
   $this->data = mysqli_fetch_assoc($result);
   $this->isEmpty = false;
  }
 }
		public function getFAQId(){
				return $this->data['id_item'];
		}
		public function getFAQQuestion(){
				return $this->data['question'];
		}
		public function getFAQAnswer(){
				return $this->data['answer'];
		}
		public function getFAQVisibility(){
				return $this->data['visible'];
		}
		public function getFAQImage(){
				return $this->data['image'];
		}
		public function getAllSections4FAQ(){
				return getSections4FAQ($this->getFAQId(),$this->sid);
		}	
}
/*end class Faq*/
