<?php
$revCounters=[
 "cntr_ReviewsAsk"=>0,
 "cntr_ReviewsNew"=>0,
 "cntr_ReviewsReply"=>0,
 "cntr_ReviewsAccepted"=>0,
 "cntr_ReviewsRejected"=>0,
 "cntr_ReviewsRequested"=>0,
 "cntr_ReviewsExpired"=>0,
 "cntr_ReviewsToDo"=>0,
];
$revOrders=[
 "cntr_PaidOrders"=>0,
 "cntr_UnPaidOrders"=>0,
 "cntr_QuotePrice"=>0,
 "cntr_SavedSelection"=>0,
 "cntr_AskedQuestion"=>0,
];
if(isset($_SESSION['basket']["cartID"])){$cntr_InBasket=getCountInBasket($_SESSION['basket']["cartID"]);}
if($cntr_InBasket>0){$cntr_InBasketL='<div class="cntBasket">'.$cntr_InBasket.'</div>';}
$generalData=getGeneralDataAll();
//$datesReqRev=getReviewDates();
//$revCounters=getRevCounters();
$jsonitemListOrg=[
 "@context"=> "https://schema.org",
 "@id"=>"#store-organization",
 "@type"=>"Organization",
 "name"=>$generalData["brand"],
 "url"=>$generalData["url"],
 "email"=>"mailto:".$generalData["email"],
 "telephone"=>$generalData["phoneInt"],
 "logo"=>
  ["@type"=>"ImageObject","url"=>$pathslash."images/logolight.png"]
];

$clearedGenData=array_values(array_filter([$generalData["company_name"],$generalData["address_line_1"],$generalData["address_line_2"],$generalData["town_city"],$generalData["county_state"],$generalData["postcode_zip"],$generalData["telephone"]]));

/*$msgArrTemplate=
[
	"reload"=>"",
	"dataReload"=>"",
	"removerecordsIDs"=>[],
	"returnURL"=>"",
	"notifHeader"=>"",
	"notifMessage"=>"",
	"firldsRed"=>"",
	"closeStatus"=>"",
];*/