<?php
/*class FAQSection*/
class FAQSection{
  public $data=[];
  private $isEmpty = true; 
  
 public function __construct($id_sec)
 {
  global $pDB, $sqlQuery, $defaultSet;

  $this->data = $defaultSet["faq_sections"];
  if (empty($id_sec)) {
   return;
  }

  $value = mysqli_real_escape_string($pDB, $id_sec);
  $result = mysqli_query($pDB, $sqlQuery["faq_sections"]." WHERE id_sec = '$value'");
  if (mysqli_num_rows($result) > 0) {
   $this->data = mysqli_fetch_assoc($result);
   $this->isEmpty = false;
  }
 }
		public function getFAQSectionId(){return $this->data['id_sec'];}
		public function getFAQSectionParent(){return $this->data['id_parent'];}
		public function getFAQSectionPosition(){return $this->data['position'];}
		public function getFAQSectionTitle(){return $this->data['name'];}
		public function getFAQSectionAlias(){return $this->data['alias'];}
		public function getFAQSectionDescription(){return $this->data['description'];}
		public function getFAQSectionVisibility(){return $this->data['visible'];}
		public function getFAQSectionImage(){return $this->data['image'];} 	
		public function getTrail()
		{
   global $trailData,$sqlQuery;
   $trailData=[];
   return getTrailParentTreeFromID($sqlQuery["faq_sections"],"id_sec",$this->getFAQSectionId(),"id_parent",$trailData);
		}
		public function getFAQSubSections()
		{
   global $sqlQuery;
   return getDependantforParentID($this->getFAQSectionId(),$sqlQuery["faq_sections"]." WHERE id_parent={?} ORDER BY position, id_sec ASC;");
		}		
		public function getItems()
		{
				return getFAQforSecID($this->getFAQSectionId());
		}		
}
/*end class FAQSection*/
