<?php
$sqlQuery["emailTmpl"]= 
"SELECT 
  id_item,visible,emailTmplName,subject,replaceStringSubject,defaultParamSubject,
  emailTmplFile,replaceStringLink,emailTmplFilePreview,defaultParamLInk,replaceStringBody,defaultParamBody,emailTmplDescription
FROM emailTmpl";  