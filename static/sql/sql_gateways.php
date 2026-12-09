<?php
$sqlQuery["gateways"]=
"SELECT 
  id_item,gateway_code,name,enabled,description_admin,description_cust,folder,position,defaultpay,gateway_fields,logo_file
FROM gateways";