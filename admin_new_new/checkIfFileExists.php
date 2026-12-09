<?php
//$pathinclude='/home/u384056229/domains/lettasafe.com/public_html/m.lettasafe.com/';
include("static/settings.php");
global $pathslash,$pDB;
$cmd=$_REQUEST['cmd'];
$fileName=$_REQUEST['file_name'];
$filePath=$pathslash.$_REQUEST['file_name'];
if($cmd	==	"saveItem")
{
	echo 'true';
}
else
{
	$sql= "SELECT id_item from www where file_name='$fileName'";
	$result = mysqli_query($pDB,$sql);
	if(mysqli_num_rows($result)==0 && !file_exists($filePath)){
		echo 'true';
	}
	else 
	{
		echo 'false';
	}
}