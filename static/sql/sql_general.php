<?php
$sqlQuery["general"] = 
"SELECT 
  id_item,company_name,brand,firstname,surname,address_line_1,address_line_2,town_city,county_state,postcode_zip,country,
  telephone,phoneInt,email,url,workHours,facebook,instagram,twitter,pintrest,defaultCountryId,
  reviewsGapPromptDays,reviewsGapPokeDays,reviewsGapLeaveDays,reviewRejectIfNoReply,
  recordsPerPage,
  domain,adminEmail,
  e_senderEmail,e_senderName,e_Host,e_Port,e_Username,e_Password,secretKey,iv,e_SMTPSecure,e_SMTPAuth,e_isHTML,
  token,validToken
FROM general";

$sqlQuery["testimonials"]=
"SELECT 
  id,cname,description,visible,sec_display,author,images,ownerID
FROM testimonials";