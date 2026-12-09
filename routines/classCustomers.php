<?php
/*class Customer*/
class Customer{
		public $data=[];
 public function __construct($id_item)
 {
  global $pDB;

  if (!empty($id_item)) {
   $id = mysqli_real_escape_string($pDB, $id_item);
   $sql = "SELECT id_item,email,accType,discountPCent,accNrKevin,password,title,forename,surname,address1,address2,town,county,country,postcode,telephone,company,date,newsletter,d_address1,d_address2,d_town,d_county,d_country,d_postcode,token FROM customers WHERE id_item = '$id'";
   $result = mysqli_query($pDB, $sql);
   if (mysqli_num_rows($result) > 0) {
    $this->data = mysqli_fetch_assoc($result);
    return;
   }
  }

  $sessionFields = [
   "id_item", "email", "title", "forename", "surname", "address1", "address2",
   "town", "county", "country", "postcode", "telephone", "company", "date",
   "newsletter", "d_address1", "d_address2", "d_town", "d_county", "d_country",
   "d_postcode",
  ];
  $this->data = array_fill_keys($sessionFields, "");
  foreach ($sessionFields as $field) {
   $this->data[$field] = $_SESSION["temp"][$field] ?? "";
  }
  $this->data += [
   "accType" => "RETAIL", "discountPCent" => 0, "accNrKevin" => 1553,
   "password" => "", "token" => "",
  ];
 }
		public function getCustomerId(){return $this->data["id_item"];}
		public function getCustomerEmail(){return $this->data["email"];}
		public function getCustomerPasswd(){return $this->data["password"];}
		public function getCPasswdToken(){return $this->data["token"];}
		public function getCustomerPhone(){return $this->data["telephone"];}
		public function getCustomerFax(){return $this->data["fax"] ?? null;}
		public function getCustomerTitle(){return $this->data["title"];}
		public function getCustomerFName(){return $this->data["forename"];}
		public function getCustomerSName(){return $this->data["surname"];}
		public function getCustomerDate(){return $this->data["date"];}
		public function getCustomerNewsLetter(){return $this->data["newsletter"];}

		public function getCustomerCompany(){return $this->data["company"];}
		public function getCustomerAccType(){return $this->data["accType"];}
		public function getCustomerDiscount(){return $this->data["discountPCent"];}
		public function getCustomerKevinID(){return $this->data["accNrKevin"];}

		
		public function getCustomerAddr1(){return $this->data["address1"];}
		public function getCustomerAddr2(){return $this->data["address2"];}
		public function getCustomerTown(){return $this->data["town"];}
		public function getCustomerCounty(){return $this->data["county"];}
		public function getCustomerCountry(){return $this->data["country"];}
		public function getCustomerPCode(){return $this->data["postcode"];}
		
		public function getCustomerDAddr1(){return $this->data["d_address1"];}
		public function getCustomerDAddr2(){return $this->data["d_address2"];}
		public function getCustomerDTown(){return $this->data["d_town"];}
		public function getCustomerDCounty(){return $this->data["d_county"];}
		public function getCustomerDCountry(){return $this->data["d_country"];}
		public function getCustomerDPCode(){return $this->data["d_postcode"];}		
}
/* end class Customer*/
