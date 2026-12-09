<?php
include($_SERVER['DOCUMENT_ROOT'] . '/static/settings.php');

$rawCode = $_REQUEST['code'] ?? '';
$rawIP = $_REQUEST['ip'] ?? '';
$ip = filter_var($rawIP, FILTER_VALIDATE_IP);
$code    = preg_replace('/\D/', '', $rawCode);
if(!empty($code) && !empty($ip)){
 include($document_root."templates/emails/includes/emailTop.php");
 ?>
 <table cellpadding="0" cellspacing="0" border="0" width="100%">
  <tr>
   <td align="center" style="width:100%">
    <h1 style="padding: 10px; font-size: 24px;">New Request to Enable IP Address</h1>
   </td>
  </tr>
  <tr>
   <td>
    <h2>Please find a CODE to enable IP (<?=$ip;?>).</h2>

    <h2 style="padding: 10px; font-size: 24px;"><?=$code;?></h2>
   </td>
  </tr>
 </table>
 <?php
 include($document_root."templates/emails/includes/emailFooter.php");
}
