<?php
if(isset($_SESSION['adminuser']))
{
 echo json_encode([
	'date' => date('Y-m-d H:i')
 ]);
}
else
{
	header("Location: ".$pathAdminSlash."index.php");
}