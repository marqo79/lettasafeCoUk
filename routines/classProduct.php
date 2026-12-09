<?php
/*class Product*/
class Product{
	public $data=[];
 private $isEmpty = true; 
 
 public function __construct($id_item, $pcode)
 {
  global $pDB, $sqlQuery, $defaultSet;

  $this->data = $defaultSet["products"];
  if (empty($id_item) && empty($pcode)) {
   return;
  }

  if (!empty($id_item)) {
   $value = mysqli_real_escape_string($pDB, $id_item);
   $where = " WHERE id_item = \"$value\"";
  } else {
   $value = mysqli_real_escape_string($pDB, $pcode);
   $where = " WHERE code = \"$value\"";
  }

  $result = mysqli_query($pDB, $sqlQuery["products"].$where);
  if (mysqli_num_rows($result) > 0) {
   $this->data = mysqli_fetch_assoc($result);
   $this->isEmpty = false;
  }
 }

 public static function createEmpty(): self
 {
  return new self(0, '');
 }

 public static function findById($id): ?self
 {
  $product = new self($id, '');
  return $product->isEmpty ? null : $product;
 }

 public static function findByCode($code): ?self
 {
  $product = new self(0, $code);
  return $product->isEmpty ? null : $product;
 }
	public function getProductId(){return $this->data['id_item'];}
	public function getProductName(){return $this->data['name'];}
 public function getProductAdminNote(){return $this->data['admin_note'];}
	public function getProductCode(){return $this->data['code'];}
	public function getProductPrice(){
		if($this->data['showprice']=="Y"){return $this->data['price1'];}
		else {return "Call for price";}
	} 
	public function getProductRetailNetPrice(){
		if($this->data['showprice']=="Y"){return $this->data['retailNetPrice'];}
		else {return "Call for price";}
	}
	public function getProductTradeNetPrice(){
		if($this->data['showprice']=="Y"){return $this->data['tradeNetPrice'];}
		else {return "Call for price";}
	}
	public function getShowPrice(){return $this->data['showprice'];}
	public function getProductMetaTitle(){return $this->data['metaTitle'];}
	public function getProductMetaDescription(){return $this->data['metaDescription'];}
	public function getProductKeywords(){return $this->data['keywords'];}
 
 public function getProductDescSrc(){return $this->data['shortdescriptionSrc'];}
	public function getProductDescEditor(){return $this->data['shortdescriptionEditor'];}
	public function getProductDescSnippet(){return $this->data['shortdescriptionSnippet'];}
 public function getProductDesc(){
  
  if($this->data['shortdescriptionSrc']=='EDITOR'){return $this->data['shortdescriptionEditor'];}
  else{
   $snippetData=explode(":",$this->data['shortdescriptionSnippet']);
   $snippetArr=getSnippetContentForID($snippetData[0],"");   
   if(count($snippetArr)>0){return $snippetArr["content"];}
   else{return $this->data['shortdescriptionEditor'];}
  }
 }
	
 
	public function getProductHelpSrc(){return $this->data['productDetailsSrc'];}
	public function getProductHelpEditor(){return $this->data['productDetailsEditor'];}
	public function getProductHelpSnippet(){return $this->data['productDetailsSnippet'];}
 public function getProductHelp(){
  if($this->data['productDetailsSrc']=='EDITOR'){return $this->data['productDetailsEditor'];}
  else{
   $snippetData=explode(":",$this->data['productDetailsSnippet']);
   $snippetArr=getSnippetContentForID($snippetData[0],"");
   if(count($snippetArr)>0){return $snippetArr["content"];}
   else{return $this->data['productDetailsEditor'];}   
  }
 }	
 
 public function getProductTabTechnicalSrc(){return $this->data['productTechnicalSrc'];}
 public function getProductTabTechnicalEditor(){return $this->data['productTechnicalEditor'];}
 public function getProductTabTechnicalSnippet(){return $this->data['productTechnicalSnippet'];}
 public function getProductTabTechnical(){
  if($this->data['productTechnicalSrc']=='EDITOR'){return $this->data['productTechnicalEditor'];}
  else{
   $snippetData=explode(":",$this->data['productTechnicalSnippet']);
   $snippetArr=getSnippetContentForID($snippetData[0],"");   
   if(count($snippetArr)>0){return $snippetArr["content"];}
   else{return $this->data['productTechnicalEditor'];}   
  }
 }	
 
 
	public function getProductTabFixingKitsSrc(){return $this->data['productFixingKitsSrc'];}
	public function getProductTabFixingKitsEditor(){return $this->data['productFixingKitsEditor'];}
	public function getProductTabFixingKitsSnippet(){return $this->data['productFixingKitsSnippet'];}
 public function getProductTabFixingKits(){
  if($this->data['productFixingKitsSrc']=='EDITOR'){return $this->data['productFixingKitsEditor'];}
  else{
   $snippetData=explode(":",$this->data['productFixingKitsSnippet']);
   $snippetArr=getSnippetContentForID($snippetData[0],"");   
   if(count($snippetArr)>0){return $snippetArr["content"];}
   else{return $this->data['productFixingKitsEditor'];}   
  }  
 } 
 
	public function getProductTabLetteringSrc(){return $this->data['productLetteringSrc'];}
	public function getProductTabLetteringEditor(){return $this->data['productLetteringEditor'];}
	public function getProductTabLetteringSnippet(){return $this->data['productLetteringSnippet'];}
 public function getProductTabLettering(){
  if($this->data['productLetteringSrc']=='EDITOR'){return $this->data['productLetteringEditor'];}
  else{
   $snippetData=explode(":",$this->data['productLetteringSnippet']);
   $snippetArr=getSnippetContentForID($snippetData[0],"");    
   if(count($snippetArr)>0){return $snippetArr["content"];}
   else{return $this->data['productLetteringEditor'];}   
  }  
 } 
 
 
 
	public function getProductTabDimensionsSrc(){return $this->data['productDimensionsSrc'];}
	public function getProductTabDimensionsEditor(){return $this->data['productDimensionsEditor'];}
	public function getProductTabDimensionsSnippet(){return $this->data['productDimensionsSnippet'];}
 public function getProductTabDimensions(){
  if($this->data['productDimensionsSrc']=='EDITOR'){return $this->data['productDimensionsEditor'];}
  else{
   $snippetData=explode(":",$this->data['productDimensionsSnippet']);
   $snippetArr=getSnippetContentForID($snippetData[0],"");     
   if(count($snippetArr)>0){return $snippetArr["content"];}
   else{return $this->data['productDimensionsEditor'];}   
  }   
 }  
 
	public function getProductTabAssemblySrc(){return $this->data['productAssemblyInstructionsSrc'];}
	public function getProductTabAssemblyEditor(){return $this->data['productAssemblyInstructionsEditor'];}
	public function getProductTabAssemblySnippet(){return $this->data['productAssemblyInstructionsSnippet'];}
 public function getProductTabAssembly(){
  if($this->data['productAssemblyInstructionsSrc']=='EDITOR'){return $this->data['productAssemblyInstructionsEditor'];}
  else{
   $snippetData=explode(":",$this->data['productAssemblyInstructionsSnippet']);
   $snippetArr=getSnippetContentForID($snippetData[0],"");    
   if(count($snippetArr)>0){return $snippetArr["content"];}
   else{return $this->data['productAssemblyInstructionsEditor'];}   
  }   
 }  
  
 
	public function getProductTabGallery(){return getGallery($this->data['id_item']);}
	public function getProductTabMisc(){return getMisc($this->data['id_item']);} 
 
 public function getProductFrontInfo(){return $this->data['productIndexDescriptionSrc'];}
	public function getProductIndexDescriptionSrc(){return $this->data['productIndexDescriptionSrc'];}
	public function getProductIndexDescriptionEditor(){return $this->data['productIndexDescriptionEditor'];}
	public function getProductIndexDescriptionSnippet(){return $this->data['productIndexDescriptionSnippet'];} 
 
 
 public function getProductTabSimilar(){return getSimilar($this->data['id_item']);}
 //public function getProductUpsell(){return getUpsell($this->data['id_item']);}
	public function getProductTabs()
	{
  $prodSubMenu=[];
  $tabsProdMenu=['productIndexDescription','productDetails','productFixingKits','productLettering','productDimensions','productTechnical','productAssemblyInstructions',];

  $productIndexDescriptionSnippetData=explode(":",$this->data['productIndexDescriptionSnippet']);
  if(($this->data['productIndexDescriptionSrc']=='EDITOR' && !empty($this->data['productIndexDescriptionEditor']))||
    ($this->data['productIndexDescriptionSrc']=='SNIPPET' && !empty(getSnippetContentForID($productIndexDescriptionSnippetData[0],""))))
      {$prodSubMenu[]="productIndexDescription";}  
  
  $productDetailsSnippetData=explode(":",$this->data['productDetailsSnippet']);
  if(($this->data['productDetailsSrc']=='EDITOR' && !empty($this->data['productDetailsEditor']))||
    ($this->data['productDetailsSrc']=='SNIPPET' && !empty(getSnippetContentForID($productDetailsSnippetData[0],""))))
      {$prodSubMenu[]="productDetails";}
      
		if(count(getGallery($this->data['id_item'])["array"])>0){$prodSubMenu[]="prod_gallery";} 
  if(count(getMisc($this->data['id_item'])["array"])>0){$prodSubMenu[]="prod_misc";}
  
  $productFixingKitsSnippetData=explode(":",$this->data['productFixingKitsSnippet']);
  if(($this->data['productFixingKitsSrc']=='EDITOR' && !empty($this->data['productFixingKitsEditor']))||
    ($this->data['productFixingKitsSrc']=='SNIPPET' && !empty(getSnippetContentForID($productFixingKitsSnippetData[0],""))))
      {$prodSubMenu[]="productFixingKits";}

      
  $productLetteringSnippetData=explode(":",$this->data['productLetteringSnippet']);     
  if(($this->data['productLetteringSrc']=='EDITOR' && !empty($this->data['productLetteringEditor']))||
    ($this->data['productLetteringSrc']=='SNIPPET' && !empty(getSnippetContentForID($productLetteringSnippetData[0],""))))
      {$prodSubMenu[]="productLettering";}      
    
  $productDimensionsSnippetData=explode(":",$this->data['productDimensionsSnippet']);    
  if(($this->data['productDimensionsSrc']=='EDITOR' && !empty($this->data['productDimensionsEditor']))||
    ($this->data['productDimensionsSrc']=='SNIPPET' && !empty(getSnippetContentForID($productDimensionsSnippetData[0],""))))
      {$prodSubMenu[]="productDimensions";}      

  $productTechnicalSnippetData=explode(":",$this->data['productTechnicalSnippet']);  
  if(($this->data['productTechnicalSrc']=='EDITOR' && !empty($this->data['productTechnicalEditor']))||
    ($this->data['productTechnicalSrc']=='SNIPPET' && !empty(getSnippetContentForID($productTechnicalSnippetData[0],""))))
      {$prodSubMenu[]="productTechnical";}      

  $productAssemblyInstructionsSnippetData=explode(":",$this->data['productAssemblyInstructionsSnippet']);
  if(($this->data['productAssemblyInstructionsSrc']=='EDITOR' && !empty($this->data['productAssemblyInstructionsEditor']))||
    ($this->data['productAssemblyInstructionsSrc']=='SNIPPET' && !empty(getSnippetContentForID($productAssemblyInstructionsSnippetData[0],""))))
      {$prodSubMenu[]="productAssemblyInstructions";} 
      
		if(!empty(getSimilar($this->data['id_item']))){$prodSubMenu[]="prod_similar";}
		return $prodSubMenu;
	}	
 
 public function getProductImages(){
  return $this->data['image']; 
	} 
 public function getProductMainPx(){return getProdMainImages($this->data['id_item']);}
 public function getProductMainListImages(){return getProdMainImagesAllList($this->data['id_item']);}
 
	public function getProductVisibility(){return $this->data['visible'];}
	public function getProductUpsellStatus(){return $this->data['onlyUpsell'];}
 public function getProductUpsellSelection(){return getProdUpsoldToList($this->data['id_item']);}
 
	public function getParcelType(){return $this->data['parcelType'];}
	public function getProductTemplates(){return $this->data['templateComponents'];}

}
/*end class Product*/
