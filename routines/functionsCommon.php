<?php
use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;


/* function decryptSMTP($encodedPasswd,$secretKey,$iv)
 * function checkIfFileExists($pathToFileAfterRoot, $fileName, $placeholder)
 * function checksIfIDExists($table, $id, $value)
 * function sendMailSMTPFromTemplate($toEmail, $toEmailName, array $EmailListCC, array $EmailListBCC, array $Attachments, $emailTemplate, $replaceSubject, $replaceLink, $replaceBody)
 * function getTestimonoials($id=0)
 * function getAllSectionsVisible4Parent($xParent=2)
 * function MenuGen()
 * function unsetCookie($cookieArr)
 * function printR($arr)
 * 
 * 
 */

function decryptSMTP($encodedPasswd,$secretKey,$iv)
{
 $data = base64_decode($encodedPasswd);
 list($encrypted_data, $iv_encoded) = explode('::', $data, 2);
 $iv = base64_decode($iv_encoded);
 $decrypted = openssl_decrypt($encrypted_data, 'aes-256-cbc', $secretKey, 0, $iv); 
 return $decrypted;
}

function checkIfFileExists($pathToFileAfterRoot, $fileName, $placeholder) {
 global $pathslash, $document_root, $pathToShopimages;
 //printR(func_get_args());
 $imgData = [];
	if(!empty($fileName))
	{
		$path = $document_root . $pathToFileAfterRoot . $fileName;

		if (is_file($path)) {
			switch (mime_content_type($path)) {
    case "image/webp":
				case "image/jpeg":
				case "image/png": {
					return $imgData = ["status" => "Y", "fName" => $fileName, "fPath" => $pathToFileAfterRoot,"fpathNoRoot"=>$pathToFileAfterRoot.$fileName, "fullPath" => $pathslash . $pathToFileAfterRoot . $fileName, "rootPath" => $path, "case" => "jpgpng"];
					break;
				}
				case "application/pdf": {
					return $imgData = ["status" => "Y", "fName" => $fileName, "fPath" => $pathToFileAfterRoot,"fpathNoRoot"=>$pathToFileAfterRoot.$fileName, "fullPath" => $pathslash . "images/pdfico.png", "rootPath" => $path];
					break;
				}

			}
		} else {
			return $imgData = ["status" => "N", "fName" => $placeholder, "fPath" => $pathToShopimages,"fpathNoRoot"=>$pathToFileAfterRoot.$fileName, "fullPath" => $pathslash . $pathToShopimages . $placeholder, "rootPath" => ""];
		}		
	}
	else
	{
		return $imgData = ["status" => "N", "fName" => $placeholder, "fPath" => $pathToShopimages,"fpathNoRoot"=>$pathToFileAfterRoot.$fileName, "fullPath" => $pathslash . $pathToShopimages . $placeholder, "rootPath" => ""];
	}
}

function checksIfIDExists($table, $id, $value) {
 global $pDB;
 if (!empty((int) $value)) {
  $sql = "select " . $id . " from " . $table . " where " . $id . "=" . $value;
  $result = mysqli_query($pDB, $sql);
  if (mysqli_num_rows($result) > 0) {
   return true;
  } else {
   return false;
  }
 } else {
  return false;
 }
}

function sendMailSMTPFromTemplate($toEmail, $toEmailName, array $EmailListCC, array $EmailListBCC, array $Attachments, $emailTemplate, $replaceSubject, $replaceLink, $replaceBody) {
 global $pDB, $pathslash, $templateSetPath, $document_root_to_public_html;
 
 $getGeneralDataEmail = getGeneralDataAll();
// /printR($getGeneralDataEmail);
 //printR(func_get_args());
//echo decryptSMTP($getGeneralDataEmail['e_Password'],$getGeneralDataEmail['secretKey'],$getGeneralDataEmail['iv']);
 //$EmailListCC=[["emailCC"=>$email,"nameCC"=>$name],["emailCC"=>$email,"nameCC"=>$name],];
 //$EmailListBCC=[["emailBCC"=>$email,"nameBCC"=>$name],["emailBCC"=>$email,"nameBCC"=>$name],];
 //$Attachments=[["path"=>$path,"name"=>$name],["path"=>$path,"name"=>$name]];
 $sql = "SELECT id_item,visible,emailTmplName,subject,replaceStringSubject,defaultParamSubject,emailTmplFile,replaceStringLink,emailTmplFilePreview,defaultParamLInk,replaceStringBody,defaultParamBody,emailTmplDescription FROM  emailTmpl where emailTmplName='" . $emailTemplate . "'";
 $result = mysqli_query($pDB, $sql);
 if (mysqli_num_rows($result) > 0) {
  $row = mysqli_fetch_assoc($result);
  $replaceStringSubject = $row["replaceStringSubject"];
  $subject = $row["subject"];
  if (!empty($replaceStringSubject)) {
   $subject = str_replace($replaceStringSubject, $replaceSubject, $subject);
  }

  $replaceStringLink = $row["replaceStringLink"];
  $emailTemplateFile = $row["emailTmplFile"];
  if (!empty($replaceStringLink)) {
   $emailTemplateFile = str_replace($replaceStringLink, $replaceLink, $emailTemplateFile);
  }

  $messageTemplate = file_get_contents($pathslash . $templateSetPath . 'emails/' . $emailTemplateFile);
  $replaceStringBody = $row["replaceStringBody"];
  //echo 'replaceStringBody='.$replaceStringBody.'END';
  if (!empty($replaceStringBody)) {
   $messageTemplate = str_replace($replaceStringBody, $replaceBody, $messageTemplate);
  }
  //printR($messageTemplate);exit;
  require_once($document_root_to_public_html . 'vendor/autoload.php');
  //echo $document_root_to_public_html . 'vendor/autoload.php';
  //$mail = new PHPMailer\PHPMailer\PHPMailer();
  $mail = new PHPMailer();
  $mail->isSMTP(); // Set mailer to use SMTP
  $mail->SMTPDebug = 0;
  $mail->Host = $getGeneralDataEmail['e_Host']; // Specify main and backup SMTP servers
  $mail->Port = $getGeneralDataEmail['e_Port']; // TCP port to connect to
  $mail->SMTPAuth = $getGeneralDataEmail['e_SMTPAuth']; // Enable SMTP authentication
  $mail->Username = $getGeneralDataEmail['e_Username']; // SMTP username or mail
  $mail->Password = decryptSMTP($getGeneralDataEmail['e_Password'],$getGeneralDataEmail['secretKey'],$getGeneralDataEmail['iv']); // SMTP password
  $mail->setFrom($getGeneralDataEmail['e_senderEmail'], $getGeneralDataEmail['e_senderName']);
  $mail->addReplyTo($getGeneralDataEmail['e_senderEmail'], $getGeneralDataEmail['e_senderName']);
  $mail->addAddress($toEmail, $toEmailName); // Add a recipient
  if (count($EmailListCC) > 0) {
   foreach ($EmailListCC as $emailCC) {
    $mail->addCC($emailCC['emailCC'], $emailCC['nameCC']);
   }
  }
  if (count($EmailListBCC) > 0) {
   foreach ($EmailListBCC as $emailCCC) {
    $mail->addBCC(v['emailCC'], $emailCCC['nameCC']);
   }
  }

  if (count($Attachments) > 0) {
   foreach ($Attachments as $attachment) {
    $mail->addAttachment($attachment['path'], $attachment['name']);
   }
  }

  $mail->Subject = $subject;
  $mail->Body = $messageTemplate;
  $mail->isHTML($getGeneralDataEmail['e_isHTML']); // Set email format to HTML
  $mail->SMTPSecure = $getGeneralDataEmail['e_SMTPSecure']; // Enable TLS encryption, `ssl` also accepted
  $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
  $mail->CharSet = 'utf-8';
  //printR($mail);
  if (!$mail->send()) {
   echo 'Mailer Error: ' . $mail->ErrorInfo;exit;
   $mail->clearAttachments();
   $mail->clearAllRecipients();
   return false;
  } else {
   $mail->clearAttachments();
   $mail->clearAllRecipients();
   return true;
  }
 } else {
  return false;
 }
}
function getTestimonoials($id=0)
{
 global $pDB;
 if($id==0)
 {
  $sql = "SELECT description, author FROM testimonials WHERE visible = \"Y\" ORDER BY rand() LIMIT 1;";
 }
 else
 {
  $sql = "SELECT description, author FROM testimonials WHERE id = \"$id\" and visible = \"Y\";";
 }
 $result = mysqli_query($pDB, $sql);
 if(mysqli_num_rows($result) > 0) {
  return $row = mysqli_fetch_assoc($result);
 }
 else
 {
  return 0;
 }
}//end getTestimonoials

function getAllSectionsVisible4Parent($xParent=2){
	global $pDB;
	$lista = [];
	$sql = "SELECT id_sec, name, id_parent FROM sections	WHERE id_parent = ".$xParent." and visible = 'Y' order by position ASC"; //ORDER by position,title;
 //echo $sql;
	$result = mysqli_query($pDB,$sql);
	while($row = mysqli_fetch_assoc($result)){
		$lista[] = $row;
	}
	return $lista;
}

function MenuGen()
{
 $allMenuSections=getAllSectionsVisible4Parent(1);
 //printR($allMenuSections);
 //$xParent='';
 //if(!isset($xSec)) $xSec=2;
 //if($xSec>2)	$xParent=getParentFront($xSec);
 $classSec='menu-section-links'; $classLI='_menu_close_more';	
 ?>
 <div class="_indexmenu">
  <ul class="_menu">
  <?php
  foreach($allMenuSections as $m=>$t)
  {
   //printR($t);
   $link_sekcja=create_section_link($t["name"],$t["id_sec"]);//name,id/
   ?>
   <li id="sec<?=$t["id_sec"];?>" class="<?=$classLI;?>"><a href="<?=$link_sekcja;?>" title="<?=w3canchor($t["name"]);?>"><?=w3canchor($t["name"]);?></a>
   <?php
   $allMenuSectionsSub=getAllSectionsVisible4Parent($t["id_sec"]);
   if(is_array($allMenuSectionsSub))
   { 
   ?>
    <ul id="ssec<?=$t["id_sec"];?>" class="_menus">
    <?php 
    foreach($allMenuSectionsSub as $ms=>$ts)
    {
     $link_subsekcja = create_section_link($ts["name"], $ts["id_sec"]);
     $classSubSec='menu-subsection-links'; $classLIsub='_sub_menu_close_more';
     ?>
      <li class="<?=$classLIsub;?>"><a href="<?=$link_subsekcja;?>" title="<?=w3canchor($ts["name"]);?>"><?=w3canchor($ts["name"]);?></a></li>
     <?php		
    }
    ?> 
    </ul>
   <?php
   }
   ?>
   </li>
  <?php
  }
  ?>		
   <li class="lastopt"></li>
  </ul>
  
 </div>
<?php
}

function unsetCookie($cookieArr)
{
 foreach($cookieArr as $val)
 {
  setcookie($val, "", time() - 3600, "/");unset($_COOKIE[$val]);
 }
 
}

function printR($arr) {
 echo sprintf('<pre>%s</pre>', print_r($arr, true));
}
