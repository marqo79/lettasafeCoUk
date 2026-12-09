<?php
include($_SERVER['DOCUMENT_ROOT'] . '/static/settings.php');
include($document_root."templates/emails/includes/emailTop.php");
?>
<!-- Message Content -->
<table cellpadding="10" cellspacing="0" border="0" width="100%">
 <tr>
  <td align="center" style="padding: 20px 0;">
   <h1 style="margin: 0; font-size: 24px;">Contact from Website</h1>
  </td>
 </tr>
 <tr>
  <td>
   [content]
  </td>
 </tr>
</table>
<?php
include($document_root."templates/emails/includes/emailFooter.php");
