<?php
$sqlQuery["shipping_parcelTypes"] =
"SELECT 
  id_item,parcelType
FROM shipping_parcelTypes";
 
$sqlQuery["shipping_rates"] =
"SELECT 
  id_item,zoneID,parcelID,retailNetPrice,retailAdditional,tradeNetPrice,tradeAdditional
FROM shipping_rates";

$sqlQuery["shipping_zones"] =
"SELECT 
  id_item,zone_name,countryIDs,countries_List,countyList,visible,freeAboveTotalOrder,highestShippingCap
FROM shipping_zones";