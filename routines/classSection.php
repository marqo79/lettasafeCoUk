<?php
/*class Section*/
class Section{
		public $data=[];
  private $isEmpty = true; 
  
 public function __construct($id_sec, $parent)
 {
  global $pDB, $sqlQuery, $defaultSet;

  $this->data = $defaultSet["sections"];
  if (empty($id_sec)) {
   return;
  }

  $value = mysqli_real_escape_string($pDB, $id_sec);
  $result = mysqli_query($pDB, $sqlQuery["sections"]." WHERE id_sec = '$value'");
  if (mysqli_num_rows($result) > 0) {
   $this->data = mysqli_fetch_assoc($result);
   $this->isEmpty = false;
  }
 }
		public function getSectionId(){
				return $this->data['id_sec'];
		}      
		public function getSectionName(){
						return $this->data['name'];
		}
		public function getBoxSnippet(){
						return $this->data['boxSnippet'];
		}    
		public function getSectionTopSnippet(){
						return $this->data['topSnippet'];
		}  		
		public function getSectionLink(){
						return create_section_link($this->getSectionName(),	$this->getSectionId());
		}  
		public function getSectionImage(){
						return $this->data['image'];
		} 
		public function getSectionBoxImage(){
						return $this->data['box_image'];
		}  
		public function getSectionVisibility(){
						return $this->data['visible'];
		} 		
		public function getSectionMetaTitle(){
				return $this->data['metaTitle'];
		}    
		public function getSectionMetaDescription(){
				return $this->data['metaDescription'];
		}
	
		public function getSectionBottomSnippet(){
				return $this->data['bottomSnippet'];
		} 
		public function getSectionShortDescription(){
				return $this->data['shortDescription'];
		}
		public function getSectionParent(){
				return $this->data['id_parent'];
		}
		public function getTrail()
		{
				global $trailData;
				$trailData=[];
				return getTrailParentTreeFromID("SELECT id_sec,name,metaTitle,id_parent FROM sections","id_sec",$this->getSectionId(),"id_parent",$trailData);
		}	
		public function getSubSections()
		{
   global $sqlQuery;
				//return getArticlesSectionsforParentID($this->getArticleSectionId());
				return getDependantforParentID($this->getSectionId(),$sqlQuery["sections"]." WHERE id_parent={?} ORDER BY position, id_sec ASC;");
		}	
		public function getSectionProducts($mode='VISIBLE', $includeDetails=true){
				global $pDB,$arrProd;
    $modeQuery = '';
    if ($mode === 'VISIBLE'){$modeQuery = " AND p.visible = 'Y'";}
    
				$arrProd=[];
    $columns = "p.code, p.name, p.price1, p.shortdescriptionEditor, p.image";
    if ($includeDetails) {
     $columns .= ", p.id_item, p.admin_note, p.metaTitle, p.metaDescription, p.shortdescriptionSrc, p.shortdescriptionSnippet, p.visible, p.onlyUpsell, ROUND(p.retailNetPrice, 2) AS retailNetPrice, ROUND(p.tradeNetPrice, 2) AS tradeNetPrice, p.showprice";
    }
    $sql = "SELECT ".$columns." FROM products p
            JOIN products_tree pt ON pt.id_item = p.id_item
            WHERE pt.id_sec = '".$this->getSectionId()."'".$modeQuery."
            ORDER BY pt.position";
				$result = mysqli_query($pDB,$sql);
				if(mysqli_num_rows($result)>0)
				{

     while($row = mysqli_fetch_assoc($result)){
      if ($includeDetails) {
       $row["shortdescription"] = $row["shortdescriptionEditor"];
       if ($row["shortdescriptionSrc"] == "SNIPPET") {
        $snippet = getSnippetContentForID("", $row["shortdescriptionSnippet"]);
        if (count($snippet) > 0) {
         $row["shortdescription"] = $snippet["content"];
        }
       }
      }

      $arrProd[] = $row;
     }
				}
				return $arrProd;
		}     
}
/* end class Section*/
