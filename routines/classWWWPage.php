<?php
/* class wwwPage */
class WWWPage{
 public $data=[];
 private $isEmpty = true; 

 public function __construct($id_item, $fileName)
 {
  global $pDB, $sqlQuery, $defaultSet;

  $this->data = $defaultSet["wwwPages"];
  if (empty($id_item) && empty($fileName)) {
   return;
  }

  if (!empty($id_item)) {
   $column = 'id_item';
   $value = $id_item;
  } else {
   $column = 'fileName';
   $value = $fileName;
  }
  $value = mysqli_real_escape_string($pDB, $value);
  $result = mysqli_query($pDB, $sqlQuery["wwwPages"]." WHERE $column = '$value'");
  if (mysqli_num_rows($result) > 0) {
   $this->data = mysqli_fetch_assoc($result);
   $this->isEmpty = false;
  }
 }

 public function getPageId() {
  return $this->data['id_item'];
 }

 public function getPageFileName() {
  return $this->data['fileName'];
 }

 public function getPageAlias() {
  return $this->data['aliasHTACCESS'];
 }

 public function getPageLinkText() {
  return $this->data['linkText'];
 }

 public function getPageMetaTitle() {
  return $this->data['metaTitle'];
 }

 public function getPageLastModified() {
  return $this->data['lastModified'];
 }

 public function getPageMetaDescription() {
  return $this->data['metaDescription'];
 }

 public function getPageContent() {
  return $this->data['content'];
 }

 public function getPageShowFooterMenu() {
  return $this->data['showFooterMenu'];
 }
 
 public function getPageShowSitemap() {
  return $this->data['showSitemap'];
 } 

 public function getPageCanDelete() {
  return $this->data['canDelete'];
 }

 public function getPageCanModify() {
  return $this->data['canModify'];
 } 
 public function getPageHeader() {
  return $this->data['pageHeader'];
 }

 public function getPageSnippet() {
  if ($this->data['pageSnippet'] != "") {
   return $this->data['pageSnippet'];
  }
 }

}

/* end class wwwPage */
