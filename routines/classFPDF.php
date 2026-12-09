<?php
/* class fPDF */
class FPDF {
 public $data = [];
 private $isEmpty = true; 
 
 public function __construct($id_item)
 {
  global $pDB, $sqlQuery, $defaultSet;

  $this->data = $defaultSet["pdfs"];
  if (empty($id_item)) {
   return;
  }

  $value = mysqli_real_escape_string($pDB, $id_item);
  $result = mysqli_query($pDB, $sqlQuery["pdfs"]." WHERE id_item = '$value'");
  if (mysqli_num_rows($result) > 0) {
   $this->data = mysqli_fetch_assoc($result);
   $this->isEmpty = false;
  }
 }

 public function getId() {
  return $this->data["id_item"];
 }

 public function getPDFFileName() {
  return $this->data["pdf_file"];
 }

 public function getPDFDesc() {
  return $this->data["pdf_desc"];
 }

}

/* end fPDF */
