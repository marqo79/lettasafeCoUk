<?php

/* function normalize_only($s)
 * function safe_content($key)
 * function getHomeRotator()
 * function getSnippetContentForID($id, $name) 
 * function getReviewDates() 
 * function getSerialisedDataProd($pid) 
 * function getAllXFforID($xfid) 
 * function getCountInBasket($basketID) 
 * function getRevCounters() 
 * function getLastRecReviewData($orderID) 
 * function getReviewData($orderID, $where, $limit = 0) 
 * function getCustomerData($id_item) 
 * function getCustomerDataFromSession() 
 * function uniqueCustomerEmail($id_item, $cEmail) 
 * function getEmailTemplate($id_item, $templateName, array $fields) 
 * function formWantTo($pid) 
 * function getBasketBasicData($pid) 
 * function rettieveOrderHeaderFromToken($token) 
 * function rettieveOrderHeader($idOrder) 
 * function rettieveOrderNewInfo($idOrder,$token)
 * function retrieveOrderLines($idOrder) 
 * function getCountries($selected = true) 
 * function IsPostcode($postcode) 
 * function calculateCaseSize($size) 
 * function getTrailParentTreeFromID($xsql, $whereX, $equalsTo, $fieldParentID, &$trailData = array()) 
 * function getArticlesforSecID($aSid, $arttxt = false) 
 * function toDIVItemSections(array $array) 
 * function getDependantforParentID($aParent, $select) 
 * function getDefaultVat($id) 
 * function getReviewSettings() 
 * function getGeneralDataAll() 
 * function getGeneralData() 
 * function getArticlesOptions($code) 
 * function carouselArticles($id, $max = 0) 
 * function carouselArticlesSec($maxw, $maxh) 
 * function createLinkGetArticleSecParent($sid) 
 * function convertStringToPath($string) 
 * function createLinkForArticleSection($name, $id, $prefixlink) 
 * function w3canchor($anchor) 
 * function replacechar($name)
 * function showShortText($text, $char = 0, $textcode = false) 
 * function shortText($text, $limit = 0) 
 * function create_product_link($name, $pcode) 
 * function sectionBoxProduct($pdata) 
 * function gallerySection() 
 * function scrollServicesSmall() 
 * function create_section_link($name, $id) 
 * function createLinkForSectionArticle($name, $id, $prefixlink) 
 * function createLinkForArt($title, $ait, $sid, $prefix) 
 * function buildTreeSections(array &$allSections, $parentId = 0, $trimID = "", $sub = true) 
 * function userEmailFromSession() 
 * function isMe()
 * function validateForm($array) 
 * function getDBbackupDownload($id) 
 * function formatPrice($value, $xcRate = 1) 
 * function encrypt_id($id) 
 * function decrypt_id($encryptedId) 
 */

function normalize_only(string $s): string {
    $s = (string)$s;
    $s = stripcslashes($s);           // "\r\n" → prawdziwe CR/LF
    return str_replace(["\r\n","\r"], "\n", $s); // CRLF/CR → LF
}


function safe_content($key): string 
{
 global $pDB;
 return mysqli_real_escape_string($pDB, str_replace(["\\r\\n", "\\n"], "\n", $key ?? ''));
}

function getHomeRotator(){
 global $pDB;
 $lista = [];
 $sql = "SELECT p.id_item, p.code, p.name, p.image, p.productIndexDescriptionEditor
  FROM homeRotator as pf
  JOIN products as p ON p.id_item = pf.pid and p.visible = \"Y\"
  ORDER BY pf.position ASC;";
 $result = mysqli_query($pDB,$sql);
 while($row = mysqli_fetch_assoc($result)){
  $lista[] = $row;
 }
 return $lista;
}

function getSnippetContentForID($id, $name) {
 global $pDB;
 $list = [];
 $where = "";
 if (!empty($id)) {
  $where = "id_item=" . $id;
 }
 if (!empty($name)) {
  $where = "title='" . $name . "'";
 }
 $sql = "SELECT id_item,title,content FROM snippets where " . $where . " ORDER BY title ASC;";
 //echo $sql;
 $result = mysqli_query($pDB, $sql);
 if (mysqli_num_rows($result) > 0) {
  $row = mysqli_fetch_assoc($result);
  $list = $row;
 }
 return $list;
}

function getReviewDates() {
 $allGeneralData = getReviewSettings();
 $todayNow = date("Y-m-d");
 $subtrGapPrompt = "-" . $allGeneralData["reviewsGapPromptDays"] . " days";
 $subtrGapPromptAgain = "-" . $allGeneralData["reviewsGapPokeDays"] . " days";
 $subtrGapPromptStop = "-" . $allGeneralData["reviewsGapLeaveDays"] . " days";
 $todayNowTS = strtotime($todayNow);

 $reqFirstAfter = date("Y-m-d", strtotime("$subtrGapPrompt", $todayNowTS));

 $reqAgainAfter = date("Y-m-d", strtotime("$subtrGapPromptAgain", $todayNowTS));

 $reqStop = date("Y-m-d", strtotime("$subtrGapPromptStop", $todayNowTS));
 return $dates = [
 "firstRequestAfterOrOn" => $reqFirstAfter, "firstRequestAfterOrOnDays" => $allGeneralData["reviewsGapPromptDays"],
 "nextRequestAfterOrOn" => $reqAgainAfter, "nextRequestAfterOrOnDays" => $allGeneralData["reviewsGapPokeDays"],
 "stopRequestBeforeOrOn" => $reqStop, "stopRequestBeforeOrOnDays" => $allGeneralData["reviewsGapLeaveDays"],
 ];
}

function getSerialisedDataProd($pid)
{
 $divXFAr=[];
 $allXFGroups=getAllRecwithIDasKey("select selector_efg,selectionmode_efg,selecetxt_efg,name_efg,efg_xtrainfo,imageMaxSize,imageResizeRatio,efield,standalone_efg,howManyShow from extrafield_groups order by efield desc,id_sec asc","selector_efg");
 $productAr=getBasketBasicData($pid);
 if(!empty($productAr["templateComponents"])){$tmplWithDep= json_decode($productAr["templateComponents"],true);}
 foreach($tmplWithDep as $m=>$t)
 {
  $dependantOptions=[];
  if($allXFGroups[$m]["efield"]=='Y'){
   $divXFAr[]=["selector_efg"=>$m,"selecetxt_efg"=>$allXFGroups[$m]["selecetxt_efg"],"name_efg"=>strtoupper($allXFGroups[$m]["name_efg"]),"efg_xtrainfo"=>$allXFGroups[$m]["efg_xtrainfo"],"selectionmode_efg"=>$allXFGroups[$m]["selectionmode_efg"],"standalone_efg"=>$allXFGroups[$m]["standalone_efg"],"depGroups"=>$dependantOptions,"howManyShow"=>$allXFGroups[$m]["howManyShow"]];
  }
 }
 return $divXFAr;

}

function getAllXFforID($xfid)
{
 global $pDB,$sqlQuery;
 $list=[];
 
 //$sql = $sqlQuery["extrafields"]." where id_item=$xfid;";
 $sql = "SELECT id_item, name_ef, price_ef, colour_code, targetplace, user_entry, canbuy FROM extrafields where id_item=$xfid;";
 $result = mysqli_query($pDB, $sql);
 if (mysqli_num_rows($result) > 0) {
  $row = mysqli_fetch_assoc($result);
  $list = $row;
 }
 return $list;
}

function getCountInBasket($basketID) {
 global $pDB;
 $cnt = 0;
 if (!empty($basketID)) {
  $sql = "SELECT sum(qty) as cnt from basket_contents where cartID=$basketID";
  $result = mysqli_query($pDB, $sql);
  if (mysqli_num_rows($result) > 0) {
   $row = mysqli_fetch_assoc($result);
   $cnt = $row["cnt"];
  }
 }
 return $cnt;
}



function getRevCounters() {
 global $revCounters, $datesReqRev;

 //=["cntr_ReviewsAsk","cntr_ReviewsNew","cntr_ReviewsReply","cntr_ReviewsAccepted","cntr_ReviewsRejected","cntr_ReviewsRequested","cntr_ReviewsExpired","cntr_ReviewsToDo"];

 $sql = "SELECT oh.id_item,r.orderID,r.status,oh.date,oh.customer_add_info,
  oh.priceTotalNet,oh.deliveryCost,oh.vat,oh.totalToPay,
  oh.title,oh.forename,oh.surname,
  oh.customerID,oh.accType,
  oh.address,oh.address2,oh.city,oh.country,oh.postcode,
  oh.daddress,oh.daddress2,oh.dcity,oh.dcountry,oh.dpostcode,
  oh.companyname,oh.email,oh.phone,
  oh.pay,oh.delivered,oh.deliveryDate,oh.reviewPromptDate,oh.noteAdmin,oh.process,oh.order_origin from orders_headers as oh left join reviews  as r on r.orderID=oh.id_item

  where
  oh.delivered='Y' and oh.deliveryDate!=''
  and ((oh.deliveryDate>='" . $datesReqRev["stopRequestBeforeOrOn"] . "') || (oh.deliveryDate<'" . $datesReqRev["stopRequestBeforeOrOn"] . "' and oh.reviewPromptDate!='')) group by IFNULL(r.orderID,oh.id_item)";
 //echo $sql;
 $arrOrdersCntrs = getAllRecords($sql);
 //printR($arrOrdersCntrs);
 foreach ($arrOrdersCntrs as $m => $t) {
  if (!empty($t["orderID"]) && $t["status"] == 'NEW') {
   $revCounters["cntr_ReviewsNew"]++;
  }
  if (!empty($t["orderID"]) && $t["status"] == 'PUBLISHED') {
   $revCounters["cntr_ReviewsAccepted"]++;
  }
  if (!empty($t["orderID"]) && $t["status"] == 'REJECTED') {
   $revCounters["cntr_ReviewsRejected"]++;
  }
  if (!empty($t["orderID"]) && $t["status"] == 'REPLIED') {
   $revCounters["cntr_ReviewsReply"]++;
  }
  if (empty($t["orderID"]) && $t["deliveryDate"] < $datesReqRev["stopRequestBeforeOrOn"] && $t["reviewPromptDate"] != '') {
   $revCounters["cntr_ReviewsExpired"]++;
  }
  if (empty($t["orderID"]) && $t["deliveryDate"] >= $datesReqRev["stopRequestBeforeOrOn"] && $t["reviewPromptDate"] != '') {
   $revCounters["cntr_ReviewsRequested"]++;
  }
  if (empty($t["orderID"]) && $t["deliveryDate"] >= $datesReqRev["stopRequestBeforeOrOn"] && $t["reviewPromptDate"] == '') {
   $revCounters["cntr_ReviewsAsk"]++;
  }

 }
 return $revCounters;
}

function getLastRecReviewData($orderID) {
 global $pDB;
 $rev = [];
 $sql = "SELECT id_item,parentID,date,revFrom,revTo,orderID,customerID,cTitle,cFName,cSName,cEmail,cTown,cCountry,txtbody,status,rating,review_origin	FROM reviews WHERE orderID =$orderID order by id_item desc limit 1";
 $result = mysqli_query($pDB, $sql);
 if (mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
   $rev = $row;
  }
 }
 return $rev;
}

function getReviewData($orderID, $where, $limit = 0) {
 global $pDB;
 $rev = [];
 $limitSql = "";
 if (!empty($limit)) {
  $limitSql = "limit " . $limit;
 }
 $sql = "SELECT id_item,parentID,date,revFrom,revTo,orderID,customerID,cTitle,cFName,cSName,cEmail,cTown,cCountry,txtbody,status,rating,review_origin	FROM reviews WHERE orderID =$orderID $where order by id_item asc $limitSql";
 $result = mysqli_query($pDB, $sql);
 if (mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
   $rev[] = $row;
  }
 }
 return $rev;
}

function getCustomerData($id_item) {
 global $pDB;
 $sql = "SELECT id_item,email,accType,discountPCent,accNrKevin,title,forename,surname,address1,address2,town,county,country,postcode,telephone,email,company,date,newsletter,d_address1,d_address2,d_town,d_county,d_country,d_postcode FROM customers WHERE id_item = $id_item";
 $result = mysqli_query($pDB, $sql);
 if (mysqli_num_rows($result) > 0) {
  $row = mysqli_fetch_assoc($result);
  return $row;
 }
}

function getCustomerDataFromSession() {
 foreach ($_SESSION['temp'] as $m => $t) {
  $arr[$m] = $t;
 }
 return $arr;
}

function uniqueCustomerEmail($id_item, $cEmail) {
 global $pDB;
 $notExistsEmail = false;
 $sql = "SELECT id_item,email FROM customers WHERE email = '$cEmail'";
 $result = mysqli_query($pDB, $sql);
 //echo $sql;
 if (mysqli_num_rows($result) == 1) {
  $row = mysqli_fetch_assoc($result);
  if ($row["id_item"] == $id_item && !empty($id_item)) {
   $notExistsEmail = true;
  }
 } else {
  $notExistsEmail = true;
 }
 return $notExistsEmail;
}

function getEmailTemplate($id_item, $templateName, array $fields) {
 global $pDB,$sqlQuery;
 $resFields = [];
 if (!empty($id_item)) {
  $where = " id_item=" . $id_item;
 } else {
  $where = "emailTmplName=" . $templateName;
 }
 $sql = $sqlQuery["emailTmpl"]." where" . $where;
  //"SELECT id_item,visible,emailTmplName,subject,replaceStringSubject,defaultParamSubject,emailTmplFile,replaceStringLink,emailTmplFilePreview,defaultParamLInk,emailTmplDescription FROM  emailTmpl where" . $where;
 $result = mysqli_query($pDB, $sql);
 if (mysqli_num_rows($result) > 0) {
  $row = mysqli_fetch_assoc($result);
  foreach ($fields as $t) {
   $resFields[$t] = $row[$t];
  }
  return $resFields;
 }
}

function formWantTo($pid)
{
global $pDB,$pathslash,$imagesPath;
?>
<div>
 <br>

 <div class="formquote">
  <input class="dn" type="radio" name="formradio" value="0">
  <input class="dn" type="radio" name="formradio" value="1">
 <div class="selectoption">
  <div class="formselect divradio"><input type="radio" name="formradio" value="2" id="fr2"></div>
  <div class="formselecttext"><span class="titlemenuleft_products3"><label for="fr2">ask more questions</label></span></div>
 </div>
 <div class="selectoption">
  <div class="formselect divradio"><input type="radio" name="formradio" value="4" id="fr4"></div>
  <div class="formselecttext"><span class="titlemenuleft_products3"><label for="fr4">save my selection</label></span></div>
 </div>    
 <div class="dn" id="form2">
  <div class="dflex fp0 dn" id="sssxzname">
   <div class="qf_lab">Title:</div>
   <div class="qf_textd"><input type="text" maxlength="55" value="" name="cTitle" class="qf_text"></div>
  </div>  
  <div class="dflex fp0 dn">
   <div class="qf_lab">Name:</div>
   <div class="qf_textd"><input type="text" maxlength="55" value="" name="Name" class="qf_text"></div>
  </div>
  <div class="dflex fp0 dn">
   <div class="qf_lab">Email*:</div>
   <div class="qf_textd"><input type="text" maxlength="50" value="" name="EmailAddress" class="qf_text"></div>
  </div>
  <div class="dflex fp0 dn">
   <div class="qf_lab">Phone:</div>
   <div class="qf_textd"><input type="text" maxlength="50" value="" name="phone" class="qf_text"></div>
  </div>
  <div class="dflex fp1 dn">
   <div class="qf_lab"><input type="checkbox" name="contacted" value="Y"></div>
   <div class="qf_textdd">Please contact me</div>
  </div>
  <div class="dflex fp2 dn">
   <div class="qf_lab">Question:</div>
   <div class="qf_textd"><textarea rows="5" name="comment" class="qf_textarea"></textarea></div>
  </div>
  <div class="dflex fp2 dn">
   <div class="qf_lab">Contact me via:</div>
   <div class="qf_textd">
    <select name="typecontact" class="qf_text">
     <option value="Email">Email</option>
     <option value="Phone">Phone</option>
    </select>
   </div>
  </div> 
  <div class="dflex fp0 dn">
   <div class="qf_submit"><input type="image" src="<?=$pathslash.$imagesPath;?>bt_submit.png" name="button"></div>    
  </div>
 </div>
 </div> <?/*end border contact*/?>
 <br>
 <div class="c2a"><img src="<?=$pathslash.$imagesPath;?>prod_call2action.png" alt="Call Us"></div>
 <br>
</div>
<?php
}

function getBasketBasicData($pid) {//stays here
 global $pDB, $discount, $accType;
 $sql = "SELECT p.price1,p.retailNetPrice,p.tradeNetPrice,p.parcelType,p.name,p.code, p.image,p.templateComponents FROM products as p where p.id_item=$pid";

 //echo $sql;
 $result = mysqli_query($pDB, $sql);
 if (mysqli_num_rows($result) > 0) {
  $row = mysqli_fetch_assoc($result);
 }
 $priceType = "";
 //$retailNetPrice = number_format($row["retailNetPrice"], 2, '.', '');
 //$tradeNetPrice = number_format($row["tradeNetPrice"], 2, '.', '');
 $image = $row["image"];
//	$price= number_format($row[$accType.'NetPrice']*(1+$defaultVatRate/100),2, '.', '');
 //$price = number_format($row[$accType . 'NetPrice'], 2, '.', '');
 /*if ($accType == "trade") {
  $price = number_format($row[$accType . 'NetPrice'] * (1 - $discount / 100), 2, '.', '');
  $priceType = "NET with " . $discount . "% discount";
 }*/
 $arr = [
 //"accountType" => $accType,
 //"retailNetPrice" => $retailNetPrice,
 //"tradeNetPrice" => $tradeNetPrice,
 "price" => $row["price1"],
 //"priceType" => $priceType,
 //"parcelType" => $row["parcelType"],
 "prodName" => $row["name"],
 "prodCode" => $row["code"],
 "prodImage" => $image,
 "templateComponents" => $row["templateComponents"],
 ];
 return $arr;
}

function rettieveOrderHeaderFromToken($token) {//
 global $pDB;
 $rowLines = [];
 $theQuery = "SELECT id_item,date,customerID,title,forename,surname,city,country,email,priceTotalNet,totalToPay FROM orders_headers where token=$token";
 $resultLines = mysqli_query($pDB, $theQuery);
 if (mysqli_num_rows($resultLines) > 0) {
  while ($row = mysqli_fetch_assoc($resultLines)) {
   $rowLines = $row;
  }
 }
 return $rowLines;
}

function rettieveOrderHeader($idOrder) {//
 global $pDB;
 $rowLines = [];
 $theQuery = "SELECT id_item,date,customerID,title,forename,surname,city,country,email,priceTotalNet,totalToPay FROM orders_headers where id_item=$idOrder";
 //echo $theQuery;
 $resultLines = mysqli_query($pDB, $theQuery);
 if (mysqli_num_rows($resultLines) > 0) {
  while ($row = mysqli_fetch_assoc($resultLines)) {
   $rowLines = $row;
  }
 }
 return $rowLines;
}

function rettieveOrderNewInfo($idOrder,$token) {//
 global $pDB;
 $rowLines = [];
 $where="";
 if(!empty($idOrder)){$where = "where id_invoice=".$idOrder;}
 else if(!empty($token)){$where = "where token='".$token."'";}
 /*$theQuery = "SELECT id_invoice,id_oe,date,order_date,inv_data,designToken,additional_info,price,vat,name,address,address2,city,country,postcode,dname,daddress,daddress2,dcity,dcountry,dpostcode,
  productID,companyname,dcompanyname,email,phone,dphone,pay,productprice,productinfo,delivered,deliveryDate,post_raport,noteAdmin,process,processDate,oe_status,order_option,contacted,
typecontact,question,order_orygin,optCanDelete,token,validToken,tokenSentDate
 FROM ordersNEW ".$where;*/
 $theQuery = "SELECT id_invoice,id_oe,date,order_date,inv_data,designToken,additional_info,price,vat,name,address,address2,city,country,postcode,dname,daddress,daddress2,dcity,dcountry,dpostcode,
  productID,companyname,dcompanyname,email,phone,dphone,pay,productprice,productinfo,delivered,deliveryDate,post_raport,noteAdmin,process,processDate,contacted,
typecontact,question,answer,optCanDelete,token,validToken,tokenSentDate,orderStatus
 FROM ordersNEW ".$where; 
 //echo $theQuery;
 $resultLines = mysqli_query($pDB, $theQuery);
 if (mysqli_num_rows($resultLines) > 0) {
  while ($row = mysqli_fetch_assoc($resultLines)) {
   $rowLines = $row;
  }
 }
 return $rowLines;
}

function retrieveOrderLines($idOrder) {//stays here
 global $pDB;
 $rowLines = [];
 $theQuery = "SELECT id_item,productID,productCode,qty,productName,priceUnitRetailNet,priceUnitTradeNet,sellPriceNet,xfTotalNet,priceSubTotalNet,productComponents FROM orders_lines where id_order=$idOrder order by id_item";
 $resultLines = mysqli_query($pDB, $theQuery);
 if (mysqli_num_rows($resultLines) > 0) {
  while ($row = mysqli_fetch_assoc($resultLines)) {
   $rowLines[] = $row;
  }
 }
 return $rowLines;
}

function getCountries($selected = true) {//stays here
 global $pDB,$sqlQuery;
 $where = "";
 if ($selected) {
  $where = " where selected='Y'";
 }
 $sql = $sqlQuery["country"]. $where;
  //"SELECT cname,id_item,vatrate from country" . $where;
 $result = mysqli_query($pDB, $sql);
 while ($row = mysqli_fetch_assoc($result)) {
  $listRecords[] = $row;
 }
 return $listRecords;
}

function IsPostcode($postcode) {
 $postcode = strtoupper(str_replace(' ', '', $postcode));
 if (preg_match("/(^[A-Z]{1,2}[0-9R][0-9A-Z]?[\s]?[0-9][ABD-HJLNP-UW-Z]{2}$)/i", $postcode) || preg_match("/(^[A-Z]{1,2}[0-9R][0-9A-Z]$)/i", $postcode)) {
  return true;
 } else {
  return false;
 }
}

function calculateCaseSize($size) {//??
 global $pDB;
 $listRecords = [];
 $sql = "SELECT retailNetPrice,tradeNetPrice from casesize where $size between rFrom and rTo";
 $result = mysqli_query($pDB, $sql);
 if (mysqli_num_rows($result) > 0) {
  $row = mysqli_fetch_assoc($result);
  $listRecords = ["retailNetPrice" => $row["retailNetPrice"], "tradeNetPrice" => $row["tradeNetPrice"]];
 }
 return $listRecords;
}





function getTrailParentTreeFromID($xsql, $whereX, $equalsTo, $fieldParentID, &$trailData = array()) {/* ok */
 global $pDB;
 if (empty($equalsTo)) {
  $equalsTo = 1;
 }
 $parent = mysqli_query($pDB, $xsql . " where " . $whereX . "=" . $equalsTo);
 if (mysqli_num_rows($parent) > 0) {
  $parent_query = mysqli_fetch_assoc($parent);
  if ($parent_query[$fieldParentID] > 0) {
   $trailData[] = $parent_query;
   getTrailParentTreeFromID($xsql, $whereX, $parent_query[$fieldParentID], $fieldParentID, $trailData);
  } else {
   $trailData[] = $parent_query;
   $trailData = array_reverse($trailData);
  }
 }
 return $trailData;
}

function getArticlesforSecID($aSid, $arttxt = false) {/* ok */
 global $pDB;
 $txtContent = '';
 if ($arttxt) {
  $txtContent = 'a.content,';
 }
 $listArticles = array();
 $sql = "SELECT a.id_item, a.name, " . $txtContent . " a.date, a.visible,a.metaTitle,a.metaDescription,a.prefixlink,a.image
	FROM articles as a
	JOIN articles_relations as ar ON ar.id_sec = '$aSid' and a.id_item = ar.id_item where a.visible='Y'
	ORDER BY position ASC;";
 $result = mysqli_query($pDB, $sql);
 while ($row = mysqli_fetch_assoc($result)) {
  $listArticles[] = $row;
 }
 return $listArticles;
}



function toDIVItemSections(array $array) {/* ok */
 global $pathslash, $pathToShopimages;
 $html = "";
 foreach ($array as $value) {
  $html .= '<div class="naviRec">' . PHP_EOL;
  $html .= '<a href="' . create_section_link($value['name'], $value['id_sec']) . '" class="naviHeader">' . $value['name'] . '</a>';
  $html .= '<a href="' . create_section_link($value['name'], $value['id_sec']) . '" class="naviImgWrap">';
  $html .= '<img class="naviImg" src="' . $pathslash . $pathToShopimages . "sections/thumbnails/" . $value['image'] . '" alt="' . $value['name'] . '">';
  $html .= '</a>' . PHP_EOL;
  if (count($value['subSections']) > 0) {
   $html .= '<div class="navilist fnt13">' . PHP_EOL;
   foreach ($value['subSections'] as $value1) {
    $html .= '<a href="' . create_section_link($value1['name'], $value1['id_sec']) . '" class="fnt13">' . $value1['name'] . '</a>' . PHP_EOL;
    if (count($value1['subSections']) > 0) {
     $html .= '<div class="navilist fnt11">' . PHP_EOL;
     foreach ($value1['subSections'] as $value2) {
      $html .= '<a href="' . create_section_link($value2['name'], $value2['id_sec']) . '" class="fnt13">' . $value2['name'] . '</a>' . PHP_EOL;
     }
     $html .= '</div>' . PHP_EOL;
    }
   }
   $html .= '</div>' . PHP_EOL;
  }
  $html .= '</div>' . PHP_EOL;
 }

 return $html;
}

function getDependantforParentID($aParent, $select) {/* ok stays here */
 global $pDB;
 if (empty($aParent)) {
  $aParent = 1;
 }
 $listSections = [];
 $sql = str_replace('{?}', $aParent, $select);
 $result = mysqli_query($pDB, $sql);
 while ($row = mysqli_fetch_assoc($result)) {
  $listSections[] = $row;
 }
 return $listSections;
}



function getDefaultVat($id) {//stays here
 global $pDB,$sqlQuery;
 $sql = $sqlQuery["country"]." where id_item=$id";
  //"select vatrate from country where id_item=$id";
 $result = mysqli_query($pDB, $sql);
 if (mysqli_num_rows($result) > 0) {
  $row = mysqli_fetch_assoc($result);
  return $row[0];
 } else {
  return 0;
 }
}

function getReviewSettings() {//stays here
 global $pDB;
 $sql = "SELECT reviewsGapPromptDays,reviewsGapPokeDays,reviewsGapLeaveDays,reviewRejectIfNoReply FROM general limit 1";
 $result = mysqli_query($pDB, $sql);
 if (mysqli_num_rows($result) > 0) {
  return $row = mysqli_fetch_assoc($result);
 } else {
  return 0;
 }
}

function getGeneralDataAll() {//stays here
 global $pDB,$sqlQuery;
 //$sql = $sqlQuery["general"]." limit 1";
 $sql = "SELECT id_item,company_name,brand,firstname,surname,address_line_1,address_line_2,town_city,county_state,postcode_zip,country,telephone,phoneInt,email,url,workHours,facebook,instagram,twitter,pintrest,defaultCountryId,adminEmail,e_senderEmail,e_senderName,e_Host,e_Port,e_Username,e_Password,secretKey,iv,e_SMTPSecure,e_SMTPAuth,e_isHTML,token,validToken FROM general limit 1";
 $result = mysqli_query($pDB, $sql);
 if (mysqli_num_rows($result) > 0) {
  return $row = mysqli_fetch_assoc($result);
 } else {
  return 0;
 }
}

function getGeneralData() {//stays here
 global $pDB;
 $sql = "SELECT id_item,company_name,brand,firstname,surname,address_line_1,address_line_2,town_city,county_state,postcode_zip,country,telephone,phoneInt,email,url,workHours,facebook,instagram,twitter,pintrest,defaultCountryId,adminEmail,e_senderEmail,e_senderName,token,validToken FROM general limit 1";
 $result = mysqli_query($pDB, $sql);
 if (mysqli_num_rows($result) > 0) {
  return $row = mysqli_fetch_assoc($result);
 } else {
  return 0;
 }
}

function getArticlesOptions($code){
 global $options_show,$pDB,$sqlQuery;
 if(isset($options_show[$code])){
  return $options_show[$code];
 }
 else{
  //$sql = $sqlQuery["articles_options"];
  $sql = "SELECT value, code FROM articles_options;";
  $result = mysqli_query($pDB,$sql);
  while ($row = mysqli_fetch_row($result)){
   $options_show[$row[1]] = $row[0];
  }
  return $options_show[$code];  
 }
}

/*function carouselArticles($id) {//stays here
 global $pDB, $path;
 $carouselArticles = [];
 $sql = "SELECT ar.id_item,a.name,a.date,a.visible,a.metaTitle,a.metaDescription,a.prefixlink FROM articles_relations as ar,articles as a WHERE ar.id_item=a.id_item and ar.id_sec='$id' and a.visible='Y' ORDER BY ar.position ASC;";
 $result = mysqli_query($pDB, $sql);
 if (mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
   $carouselArticles[] = $row;
  }
 }
 return $carouselArticles;
}*/

function carouselArticles($id,$max=0) {//stays here
 global $pDB,$idwww;
 $carouselArticles = [];
 $orderSQL="";
 $limitSQL="";
 if (!empty($idwww)) {$orderSQL = ' ORDER BY rand(' . $idwww . ')';} 
 if (!empty($max)) {$limitSQL = ' LIMIT ' . $max ;} 
 $sql = "SELECT ar.id_item,a.name,a.date,a.visible,a.metaTitle,a.metaDescription,a.prefixlink,null as link FROM articles_relations as ar,articles as a "
  . "WHERE ar.id_item=a.id_item and ar.id_sec='$id' and a.visible='Y'". $orderSQL .$limitSQL.";";
 $result = mysqli_query($pDB, $sql);
 if (mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
   $row["link"]=createLinkForArt($row["name"], $row["id_item"], $id,$row["prefixlink"]);
   $carouselArticles[] = $row;
  }
 }
 return $carouselArticles;
}


function carouselArticlesSec($maxw,$maxh) {//stays here
 global $pDB, $idwww;
 $carouselArticlesSec = [];
 $orderSQL = 'ORDER BY id_parent,position ASC';
 if (!empty($idwww)) {
  $orderSQL = 'ORDER BY rand(' . $idwww . ')';
 }
 $sql = "SELECT id_sec,name,position,id_parent,visible,metaTitle,metaDescription,prefixlink,null as link FROM articles_sections WHERE visible='Y' and id_parent=1 " . $orderSQL . " limit ".$maxw.";";
 //echo $sql;
 $result = mysqli_query($pDB, $sql);
 if (mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
   $row["link"]=createLinkForArticleSection($row["name"], $row["id_sec"], $row["prefixlink"]);
   if (count(carouselArticles($row['id_sec'],$maxh)) > 0) {
    $carouselArticlesSec[] = array_merge($row, ['articles' => carouselArticles($row['id_sec'],$maxh)]);
   }
  }
  return $carouselArticlesSec;
 }
}

/*function carouselArticlesSec() {//stays here
 global $pDB, $idwww;
 $carouselArticlesSec = [];
 $orderSQL = 'ORDER BY id_parent,position ASC';
 if (!empty($idwww)) {
  $orderSQL = 'ORDER BY rand(' . $idwww . ')';
 }
 $sql = "SELECT id_sec,name,position,id_parent,visible,metaTitle,metaDescription,prefixlink FROM articles_sections WHERE visible='Y' and id_parent=1 " . $orderSQL . " limit 4;";
 //echo $sql;
 $result = mysqli_query($pDB, $sql);
 if (mysqli_num_rows($result) > 0) {
  while ($row = mysqli_fetch_assoc($result)) {
   if (count(carouselArticles($row['id_sec'])) > 0) {
    $carouselArticlesSec[] = array_merge($row, ['articles' => carouselArticles($row['id_sec'])]);
   }
  }
  return $carouselArticlesSec;
 }
}*/

function createLinkGetArticleSecParent($sid){
	global $pDB,$sqlQuery;
 $name = "";
 //$sql = $sqlQuery["articles_sections"]." WHERE id_sec = \"$sid\";";
 $sql = "SELECT id_parent, name FROM articles_sections WHERE id_sec = \"$sid\";";
 $result = mysqli_query($pDB,$sql);
 while ($row = mysqli_fetch_row($result)){
  if($row[0] > 0){$name .= createLinkGetArticleSecParent($row[0])."/";}
  $name .= $row[1];
 }
 return $name;
}

function convertStringToPath($string){
 $cleanedStr = strtolower(trim(preg_replace('/[^a-zA-Z0-9]+/', '-', $string), '-'));
 return $cleanedStr;
}
function createLinkForArticleSection($name, $id, $prefixlink,$nodomain=false){
 global $pathslash;
 if($nodomain){$pathslash="/";}
 $link = createLinkGetArticleSecParent($id);
 $link = strtolower($link);
 return $pathslash.$prefixlink.'/'.convertStringToPath($link).'_'.$id;
}



function w3canchor($anchor){
	$n = preg_replace("/&([a-z0-9]+);/si", "entities_$1_entities", $anchor);
	$n = preg_replace("/&([^a])/si", "&amp;$1", $n);
	return preg_replace("/entities_([a-z0-9]+)_entities/si", "&$1;", $n);
}


function replacechar($name) {//stays here
 $lista = array("/[^a-zA-Z0-9]/", "/---/", "/--/"); /**/
 $name = trim($name);
 $name = preg_replace("/&#38;/", "-", $name);
 $name = strtolower(preg_replace($lista, "-", $name));
 return $name;
}

function showShortText($text, $char=0, $textcode=false){
 if($char == 0){return $text;}
 else{
  if($char > 0){
   if($textcode){$text = strip_tags($text);}
   $text = substr($text,0,$char);
   $position = strrpos($text, ' ');
   $text = substr($text,0,$position).'&nbsp;...';
   return $text;
  }
 }
}

function shortText($text,$limit = 0){
 if($limit > 0 && strlen($text) > $limit){return substr($text,0,$limit-3).'...';}
 else{return $text;}
}

/*function getSearchProduct($key){
	global $pDB;
 $pQuery = "SELECT id_item,min_keywords_length,excluded_words,
  search_metaTitle,
  search_metaDescription,
  search_code,
  search_name,
  search_shortdescription,
  search_description,
  search_productHelpSnippet,
  search_productTechnicalSnippet,
  search_productDimensionsSnippet,
  search_productAssemblyInstructionsSnippet
  from search_engine_settings order by id_item ASC limit 1";
 $pRes = mysqli_query($pDB,$pQuery);
 $pRow = mysqli_fetch_assoc($pRes);
 printR($pRow);
 
 
 
 $pMetaTitle = $pRow["metaTitle"];
 $pMetaDescription = $pRow["metaDescription"];
 $pShortDescContent = $pRow["shortdescription"];
 $pDescContent = $pRow["description"];
 
 $pHelpSnippet = $pRow["productHelpSnippet"];
 $pTechnicalSnippet = $pRow["productTechnicalSnippet"]; 
 $pDimensionsSnippet = $pRow["productDimensionsSnippet"];
 $pAssemblyInstructionsSnippet = $pRow["productAssemblyInstructionsSnippet"];

 $min_phrase_length = $pRow[6];

 $pExcludedWordsArray = explode(";",$pRow[5]);
 $pCompletePhraseArray = Array();

 $pPhraseArray = explode(" ",strtolower($key));

 foreach($pPhraseArray as $p){
  $pResult=0;
  foreach($pExcludedWordsArray as $a){
   if($p==$a){$pResult=1;}
  }
  if($pResult == 0){
   $pCompletePhraseArray[$p] = $p; 
  }
 }//foreach
 $lista = [];
 foreach($pCompletePhraseArray as $m => $pPhrase){
  $key = $m;
  $key = strtolower($key);

  $sql = "SELECT p.code, p.name, p.image, p.price1, p.showprice, 
    p.shortdescription, p.description, p.metaDescription
    FROM products_tree as pf 
    LEFT JOIN products as p ON p.id_item = pf.productID and p.visible = \"Y\" 
    WHERE pf.sectionID = 2 and ( LCASE(code) LIKE \"%$key%\" or LCASE(name) LIKE \"%$key%\" or 
  LCASE(shortdescription) LIKE \"%$key%\" or LCASE(description) LIKE \"%$key%\" ";
  if($pMetaTitle == 1){$sql.= " OR LCASE(keywords) like '%".$key."%' ";}
  if($pMetaDescription == 1){$sql.= " OR LCASE(metaDescription) like '%".$key."%' ";}
  if($pContent == 1){$sql .= " OR LCASE(productHelpSnippet) like '%".$key."%' ";}
  if($pFileName == 1){$sql.= " OR LCASE(productTechnicalSnippet) like '%".$key."%' ";}
  if($pdime == 1){$sql.= " OR LCASE(productDimensionsSnippet) like '%".$key."%' ";}
  if($passe == 1){$sql.= " OR LCASE(productAssemblyInstructionsSnippet) like '%".$key."%' ";}

  $sql.= ")  
  ORDER BY pf.position ASC;";
  $result = mysqli_query($pDB,$sql);
  while($row = mysqli_fetch_assoc($result)){
   $lista[] = $row;
  }
 }
 return $lista;
}
*/

function create_product_link($name, $pcode,$nodomain=false) {//stays here
 global $pathslash;
 if($nodomain){$pathslash="/";}
 return $pathslash.$pcode . "/" . convertStringToPath($name)."/product.php";
}

function sectionBoxProduct($pdata)
{
 global $pathslash,$imagesPath,$pathToShopimages;
 $prodCode=$pdata["code"];
 $prodName=$pdata["name"];
 $prodPrice=$pdata["price1"];
 $prodShortDesc=$pdata["shortdescriptionEditor"];
 $prodImage=$pdata["image"];
 $prodLink=create_product_link($prodName,$prodCode);
 ?>
 <div class="boxSecProd">
  <div class="imgboxSecProd"><a href="<?=$prodLink;?>"><img src="<?=$pathslash.$pathToShopimages."products/thumbnails/".$prodImage;?>" class="imgborder1" alt="<?=$prodName;?>"></a></div>
  <div class="dflexcol flex1">
   <div class="infoboxSecProd">
    <a href="<?=$prodLink;?>" class="name"><h1><?=$prodName;?></h1></a>
    <a href="<?=$prodLink;?>"><span class="pcode">Product code: <?=$prodCode;?></span></a>
    <p><?=stripslashes($prodShortDesc);?></p>
   </div>
   <div class="secmoreprice dinflex">
    <div class="morebt"><a href="<?=$prodLink;?>"><img src="<?=$pathslash.$imagesPath;?>bt_home_more.png" class="btimg" alt="More"></a></div>
    <div class="buyPriceSection">from <span>£</span><span class="priceTotal"><?=$prodPrice;?></span></div>
   </div>
  </div>
 </div>
<?php
}

function gallerySection()
{
global $pDB,$sqlQuery,$pathslash,$fileUploadSetting,$pathToShopimages;
?>
<div class="gallsec">
  <?php
  //$sql = $sqlQuery["sections"]." WHERE thumbnail!=\"\" and carouselVisible = \"Y\" ORDER BY carouselPosition ASC;";
  $sql = "SELECT id_sec, image, name, shortDescription FROM sections WHERE image!=\"\" and carouselVisible = \"Y\" ORDER BY carouselPosition ASC;";
  $result = mysqli_query($pDB,$sql);
  while($row = mysqli_fetch_assoc($result)){
   $link = create_section_link($row["name"],$row["id_sec"]);
   $sdesc = $row["shortDescription"];
   ?>
   <div class="secobj">
    <div class="title"><h1>&nbsp;<a href="<?=$link;?>" style="font-family:arial;"><?=$row["name"];?></a></h1></div>
    <a href="<?=$link;?>"><img src="<?=$pathslash.$pathToShopimages.$fileUploadSetting["sections"]["subfolders"]["thumbnails"]["path"].$row["image"];?>" width="210" class="imgseccar" title="<?=stripslashes($row["name"]);?>" alt="<?=stripslashes($row["name"]);?>"></a>
    <div class="isec" style="position: absolute;"><?=$sdesc;?></div>
   </div>
  <?php
  }
  ?>
</div>
<?php }

function scrollServicesSmall(){
 global $pathslash, $imagesPath,$pathToShopimages;
 ?>
 <div class="scroll_wrap">
  <div class="bt_scroll">
   <img onmouseout="clearTimeout(zxcTO);" onmouseover="Scroll('scroll',-5);" src="<?=$pathslash.$imagesPath;?>arrow_left2.png" border="0">
  </div>
  <div>
   <div id="scroll" class="scrollsmall">
    <?php
    $lista = getHomeRotator();
    $width_div = count($lista)*(116);
    ?>
    <div style="display:flex;width:<?=$width_div;?>px;">
     <?php
     $x=0;
     foreach($lista as $m => $rotatorPrData){
      $rotatorProdLink=create_product_link($rotatorPrData["name"],$rotatorPrData['code']);
      $x++;
      ?>
      <a href="<?=$rotatorProdLink;?>"><img width="100" src="<?=$pathslash.$pathToShopimages."products/thumbnails/".$rotatorPrData["image"];?>"></a>
      <?php
     }//foreach
     ?>
    </div>
   </div>
  </div>
  <div class="bt_scroll">
   <img onmouseout="clearTimeout(zxcTO);" onmouseover="Scroll('scroll',5);" src="<?=$pathslash.$imagesPath;?>arrow_right2.png" border="0">
  </div>
 </div>
<?php
}




function create_section_link($name,$id,$nodomain=false)
{
	global $pathslash;
 if($nodomain){$pathslash="/";}
 return $pathslash."s/".$id."/".convertStringToPath($name)."/section.php";
}

function createLinkForSectionArticle($name, $id, $prefixlink = 'letterbox',$nodomain=false) {//stays here
 global $pathslash;
 if($nodomain){$pathslash="/";}
 if ($id == 1) {
  return $pathslash . convertStringToPath($name);
 } else {
  return $pathslash . 'blogsec/' . $prefixlink . '/' . $id . '/' . convertStringToPath($name);
 }
}

function createLinkForArt($title, $ait, $sid,$prefix='letterbox',$nodomain=false){
 global $pathslash;
 if($nodomain){$pathslash="/";}
 return $pathslash.$prefix.'/'.convertStringToPath(strtolower($title)).'_'.$ait.'_'.$sid;
}


function buildTreeSections(array &$allSections, $parentId = 0, $trimID = "", $sub = true) {
 /* ok stays here */
 $branch = [];
 $subSections = [];
 foreach ($allSections as $element) {
  if ($element['id_parent'] == $parentId && $element['id_sec'] != $trimID) {
   if ($sub) {
    $subSections = buildTreeSections($allSections, $element['id_sec'], $trimID, $sub);
   }
   $element['subSections'] = $subSections;
   $branch[$element['id_sec']] = $element;
  }
 }
 return $branch;

}

function userEmailFromSession()
{
	if(isset($_SESSION['user_email'])){return $_SESSION['user_email'];}
	else{return false;}
}


function isMe() {return ($_SERVER['REMOTE_ADDR'] === DEV_IP && DEV_TOOLS);}

function validateForm($array) {
 $error = [];
 //if(isMe()){printR($array);}
 foreach ($array as $m => $t) {
  $value=trim($t["value"]);
  if (empty($value)) {
   $error[] = $t["field"];
  }
 }
 return array_unique($error);
}



function getDBbackupDownload($id) {
 global $pDB,$sqlQuery;
 $rowLines = "";
 if (is_numeric($id) && $id > 0) {
  $theQuery = $sqlQuery["db_backup"]." where id_item=$id";
   //"SELECT db_folder FROM db_backup where id_item=$id";
  $resultLines = mysqli_query($pDB, $theQuery);
  if (mysqli_num_rows($resultLines) > 0) {
   $row = mysqli_fetch_assoc($resultLines);
   $rowLines = $row["db_folder"];
  }
 }
 return $rowLines;
}

function formatPrice($value, $xcRate = 1) {
 if ($value > 0) {
  return number_format((float) ($value / $xcRate), 2, '.', '');
 } else {
  return number_format(0, 2, '.', '');
 }
}


function encrypt_id($id) {
 $iv = openssl_random_pseudo_bytes(openssl_cipher_iv_length(CIPHER_METHOD));
 $encrypted = openssl_encrypt($id, CIPHER_METHOD, ENCRYPTION_KEY, 0, $iv);
 return base64_encode($encrypted . '::' . base64_encode($iv));
}

function decrypt_id($encryptedId) {
 $data = base64_decode($encryptedId);
 if (!$data || strpos($data, '::') === false) return false;

 list($encrypted, $iv_encoded) = explode('::', $data, 2);
 $iv = base64_decode($iv_encoded);
 return openssl_decrypt($encrypted, CIPHER_METHOD, ENCRYPTION_KEY, 0, $iv);
}
