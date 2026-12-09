<?php
//$pathinclude='/home/u384056229/domains/lettasafe.com/public_html/m.lettasafe.com/';
include("./static/vars.php");
include($document_root."static/settings.php");
include($document_root.$adminSetPath."static/admin_settings.php");
$metaDat["title"]='Administration';
$metaDat["description"]='Administration for Lettasafe';
if(isset($_SESSION['adminuser']))
{
	$uID=$_SESSION['adminuser']['userID'];
	$uLStatus=$_SESSION['adminuser']['logged'];
	$uType=$_SESSION['adminuser']['userType'];

	$fileNamePrefix=@$_REQUEST["fileNamePrefix"];
	if(!empty($fileNamePrefix)||$fileNamePrefix==0){$fileNamePrefix=$fileNamePrefix.'_';}	
	$pdf_dir=$document_root.$_REQUEST['directoryDestinationImage'];
	$pathToPDFDir=@$_REQUEST['directoryDestinationImage'];
	$cmd=@$_REQUEST['cmd'];
	$pdfDescText=@$_REQUEST['pdfDescText'];
	$delImageName=@$_REQUEST["delImageName"];
	$keepImageName=@$_REQUEST["keepImageName"];
	switch($cmd)
	{
		case "upload":
		{
			if(is_array($_FILES) && count($_FILES)>0){
				$tempFilePath=$_FILES['file']['tmp_name'];
				$pdfName=$_FILES['file']['name'];
				$pdfName = $fileNamePrefix.preg_replace('/[^\w.-]/', '-', $pdfName);
				move_uploaded_file($tempFilePath, $pdf_dir.$pdfName);	
				if($keepImageName!=""){
					$path='';
					if($pdf_dir!=''){$path=$pdf_dir.$keepImageName;if(file_exists($path)){unlink($path);}}
				}
			}
			$return_arr=['imgName'=>$pdfName,'imgPath'=>$pathslash."images/pdfico.png"];
			echo json_encode($return_arr);
			break;
		}
	
		case "delete":
		{
			$path='';
			if($delImageName!=''){$path=$pdf_dir.$delImageName;if(file_exists($path)){unlink($path);echo $path;}}
			else
				{
					if($keepImageName!=''){$path=$pdf_dir.$keepImageName;if(file_exists($path)){unlink($path);echo $path;}}
					$keepImageName="";
				}
			$return_arr=['imgName'=>$keepImageName,'imgPath'=>$pathslash."images/pdfico.png"];
			echo json_encode($return_arr);						
			break;
		}
		default:
		{
			header("Location: ".$pathAdminSlash."index.php");
			break;
		}	
	}
}
else
{
	header("Location: ".$pathAdminSlash."index.php");
}


