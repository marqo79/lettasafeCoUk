<?php
/*class Order*/
class Order{
		public $data=[];
  private $isEmpty = true; 
  
 public function __construct($id_invoice, $tokenDesign, $token)
 {
  global $pDB, $sqlQuery, $defaultSet;

  $this->data = $defaultSet["orders"];
  if (empty($id_invoice) && empty($tokenDesign) && empty($token)) {
   return;
  }

  if (!empty($id_invoice)) {
   $column = 'id_invoice';
   $value = $id_invoice;
  } elseif (!empty($tokenDesign)) {
   $column = 'designToken';
   $value = $tokenDesign;
  } else {
   $column = 'token';
   $value = $token;
  }
  $value = mysqli_real_escape_string($pDB, $value);
  $result = mysqli_query($pDB, $sqlQuery["orders"]." WHERE $column = '$value'");
  if (mysqli_num_rows($result) > 0) {
   $this->data = mysqli_fetch_assoc($result);
   $this->isEmpty = false;
  }
 }

  
  public function isEmpty() {return $this->isEmpty;}
  public function getOrderID() { return $this->data['id_invoice']; }
  public function getOrderDate() { return $this->data['date']; }
  public function getOrderOrderDate() { return $this->data['order_date']; }
  public function getOrderOrderDesignToken() { return $this->data['designToken']; }
  public function getOrderInvData() {return unserialize($this->data['inv_data']);}
  public function getOrderAdditionalInfo() { return $this->data['additional_info']; }
  public function getOrderPrice() { return $this->data['price']; }
  public function getOrderVat() { return $this->data['vat']; }
  public function getOrderEmail() { return $this->data['email']; }
  public function getOrderName() { return $this->data['name']; }
  public function getOrderCompanyname() { return $this->data['companyname']; }
  public function getOrderPhone() { return $this->data['phone']; }
  public function getOrderAddress() { return $this->data['address']; }
  public function getOrderAddress2() { return $this->data['address2']; }
  public function getOrderCity() { return $this->data['city']; }
  public function getOrderCountry() { return $this->data['country']; }
  public function getOrderPostcode() { return $this->data['postcode']; }
  public function getOrderDname() { return $this->data['dname']; }
  public function getOrderDcompanyname() { return $this->data['dcompanyname']; }
  public function getOrderDphone() { return $this->data['dphone']; }
  public function getOrderDaddress() { return $this->data['daddress']; }
  public function getOrderDaddress2() { return $this->data['daddress2']; }
  public function getOrderDcity() { return $this->data['dcity']; }
  public function getOrderDcountry() { return $this->data['dcountry']; }
  public function getOrderDpostcode() { return $this->data['dpostcode']; }
  public function getOrderProductID() { return $this->data['productID']; }
  public function getOrderPay() { return $this->data['pay']; }
  public function getOrderProductprice() { return $this->data['productprice']; }
  public function getOrderProductinfo() { return $this->data['productinfo']; }
  public function getOrderDelivered() { return $this->data['delivered']; }
  public function getOrderDeliveryDate() { return $this->data['deliveryDate']; }
  public function getOrderPostRaport() { return $this->data['post_raport']; }
  public function getOrderGatewayResponse() { return $this->data['gateway_response']; }
  public function getOrderGateway() { return $this->data['gateway']; }
  public function getOrderNoteAdmin() { return $this->data['noteAdmin']; }
  public function getOrderProcess() { return $this->data['process']; }
  public function getOrderProcessDate() { return $this->data['processDate']; }
//  public function getOrderOeStatus() { return $this->data['oe_status']; }
//  public function getOrderOrderOption() { return $this->data['order_option']; }
  public function getOrderContacted() { return $this->data['contacted']; }
  public function getOrderTypecontact() { return $this->data['typecontact']; }
  public function getOrderQuestion() { return $this->data['question']; }
  public function getOrderAnswer() { return $this->data['answer']; }
//  public function getOrderOrderOrygin() { return $this->data['order_orygin']; }
  public function getOrderOptCanDelete() { return $this->data['optCanDelete']; }
  public function getOrderToken() { return $this->data['token']; }
  public function getOrderValidToken() { return $this->data['validToken']; }  
  public function getOrderTokenSentDate() { return $this->data['tokenSentDate']; }  
  public function getOrderStatus() { return $this->data['orderStatus']; }  
}
/*end class order*/
