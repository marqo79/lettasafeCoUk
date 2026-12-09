<?php
$sqlQuery["tasks"]=
"SELECT 
  id_item,taskCode,taskname,taskDescription,functionName,taskLink,frequency,frequnit,lastrundate,nextrundate,journal
FROM tasks";