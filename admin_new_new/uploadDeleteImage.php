<?php
include($_SERVER['DOCUMENT_ROOT']."/static/settings.php");
include($document_root.$adminSetPath."static/admin_settings.php");

/* ;safe session + json header */
if(session_status()===PHP_SESSION_NONE){session_start();}
if(!headers_sent()){header('Content-Type: application/json; charset=utf-8');}

/* ;short-circuit auth */
if(empty($_SESSION['adminuser'])||empty($_SESSION['adminuser']['logged'])){
	http_response_code(401);
	echo json_encode(['error'=>'unauthorized']);exit;
}

/* ;fallback map if not provided by includes */
if(!isset($fileUploadSettingId)||!is_array($fileUploadSettingId)){
	$fileUploadSettingId=[
		'img'=>'img',
		'boximg'=>'boximg',
		'dXF'=>'dXF',
		'prod'=>'prod',
		'gallery'=>'gallery',
		'misc'=>'misc',
		'pdf'=>'pdf'
	];
}

/* ;merge POST map into local map (priority: POST) */
/* changed Jason */
if(isset($_REQUEST['fileUploadSettingId'])&&is_array($_REQUEST['fileUploadSettingId'])){
	foreach($_REQUEST['fileUploadSettingId'] as $want=>$alias){
		if(is_string($want)&&$want!==''&&is_string($alias)&&$alias!==''){
			$fileUploadSettingId[$want]=$alias;
		}
	}
}

/* ;allow-lists */
$allowedImgExt=['jpg','jpeg','png','webp','gif'];
$allowedPdfExt=['pdf'];

/* ;helpers */
function j_send($arr,$code=200){http_response_code($code);echo json_encode($arr,JSON_UNESCAPED_SLASHES|JSON_UNESCAPED_UNICODE);exit;}
function j_fail($msg,$code=400,$ctx=[]){j_send(['error'=>$msg]+$ctx,$code);}
function get_param($name,$default=''){return isset($_POST[$name])?$_POST[$name]:(isset($_GET[$name])?$_GET[$name]:$default);}
function safe_name($name){$n=basename($name);return preg_replace('/[^\w.-]/','-',$n);}
function build_prefix($base,$uniqueID,$pidxf){$id=!empty($pidxf)?$pidxf:$uniqueID;return $base.($id!==''?$id.'_':'');}
function ensure_unique($absDir,$name){
	$full=$absDir.$name;
	if(!file_exists($full))return $name;
	$dot=strrpos($name,'.');
	if($dot===false){$base=$name;$ext='';}
	else{$base=substr($name,0,$dot);$ext=substr($name,$dot);}
	$i=1;
	do{$try=$base.$i.$ext;$i++;}while(file_exists($absDir.$try));
	return $try;
}
function delete_list($docroot,$basePath,$dirN,$dirT,$list,$keep=''){
	foreach($list as $f){
		if($f===$keep)continue;
		$bn=basename($f);
		if(!empty($dirN)){
			$p=$docroot.$basePath.$dirN.$bn;
			if(is_file($p)&&file_exists($p))@unlink($p);
		}
		if(!empty($dirT)){
			/* changed Jason (fix + -> .) */
			$p=$docroot.$basePath.$dirT.$bn;
			if(is_file($p)&&file_exists($p))@unlink($p);
		}
	}
}
/* ;ensure_dir for target paths */
/* changed Jason */
function ensure_dir($abs){if(!is_dir($abs)){@mkdir($abs,0775,true);}}

/* ;resolve_key — POST alias > local map > explicit hints */
function resolve_key($cmd,$fileUploadSetting,$fileUploadSettingId){
	$map=[
		'upload_img'=>'img',
		'upload_boximg'=>'boximg',
		'upload_dXF'=>'dXF',
		'uploadonly_prod'=>'prod',
		'uploadonly_gallery'=>'gallery',
		'uploadonly_misc'=>'misc',
		'uploadonly_dXF'=>'dXF',
		'upload_pdf'=>'pdf',
		'xfupload'=>null,
		'uploadRefresh_img'=>null
	];
	$want=isset($map[$cmd])?$map[$cmd]:null;
	$key='';

	if($want!==null){
		if(isset($fileUploadSettingId[$want])&&is_string($fileUploadSettingId[$want])&&$fileUploadSettingId[$want]!==''){
			$key=$fileUploadSettingId[$want];
		}else{
			$key=$want;
		}
	}else{
		if(isset($_REQUEST['fileUploadSettingId'])&&is_string($_REQUEST['fileUploadSettingId'])){
			$key=$_REQUEST['fileUploadSettingId'];
		}else if(isset($_REQUEST['type'])&&is_string($_REQUEST['type'])&&$_REQUEST['type']!==''){
			$t=$_REQUEST['type'];
			if(isset($fileUploadSettingId[$t]))$key=$fileUploadSettingId[$t];
		}else if(isset($_REQUEST['diffsel'])&&is_string($_REQUEST['diffsel'])&&$_REQUEST['diffsel']!==''){
			$d=$_REQUEST['diffsel'];
			if(isset($fileUploadSettingId[$d]))$key=$fileUploadSettingId[$d];
		}
	}
	return $key;
}

/* ;sanitize inputs */
$cmd=get_param('cmd','');
$uniqueID=preg_replace('/[^\w-]/','',get_param('uniqueID',''));
$pidxf=preg_replace('/[^\w-]/','',get_param('pidxf',''));
$idxf=preg_replace('/[^\w-]/','',get_param('idxf',''));
$delImageName=basename(get_param('delImageName',''));
$keepImageName=basename(get_param('keepImageName',''));
$pdfDescText=trim(get_param('pdfDescText',''));
$fileEXT=strtolower(preg_replace('/[^\w]/','',get_param('fileEXT','')));
$returnURL=get_param('returnURL',''); /* changed Jason */
$diffsel=preg_replace('/[^\w-]/','',get_param('diffsel','')); /* changed Jason */
$diffid=preg_replace('/[^\w-]/','',get_param('diffid','')); /* changed Jason */

/* ;route */
switch($cmd){
	case'xfupload':
	case'upload_img':
	case'upload_boximg':
	case'upload_dXF':
	case'uploadonly_prod':
	case'uploadonly_gallery':
	case'uploadonly_misc':
	case'uploadonly_dXF':
	case'upload_pdf':
	case'uploadRefresh_img':
		if(empty($_FILES['file']['tmp_name'])||!is_uploaded_file($_FILES['file']['tmp_name'])){
			j_fail('no_file',400);
		}

		$key=resolve_key($cmd,$fileUploadSetting,$fileUploadSettingId);
		if($key===''||!isset($fileUploadSetting[$key])){
			j_fail('bad_config',500,['key'=>$key,'keys'=>array_keys($fileUploadSetting)]); /* changed Jason */
		}
		$cfg=$fileUploadSetting[$key];

		$tmp=$_FILES['file']['tmp_name'];
		$orig=safe_name($_FILES['file']['name']);
		$ext=strtolower(pathinfo($orig,PATHINFO_EXTENSION));

		$isPdf=($cmd==='upload_pdf'||$ext==='pdf');
		if($isPdf){
			if(!in_array($ext,$allowedPdfExt,true))j_fail('ext_not_allowed',415,['ext'=>$ext]);
		}else{
			if(!in_array($ext,$allowedImgExt,true))j_fail('ext_not_allowed',415,['ext'=>$ext]);
		}

		$prefix=build_prefix($cfg['fileNamePrefix'],$uniqueID,$pidxf);
		$imageNameToUpload=$prefix.$orig;

		$absNormal=$document_root.$pathToShopimages.$cfg['subfolders']['normal']['path']; /* changed Jason */
		$absThumbs=$document_root.$pathToShopimages.$cfg['subfolders']['thumbnails']['path']; /* changed Jason */
		ensure_dir($absNormal); /* changed Jason */
		ensure_dir($absThumbs); /* changed Jason */

		$needsUnique=in_array($cmd,['uploadonly_prod','uploadonly_gallery','uploadonly_misc','uploadonly_dXF','upload_pdf','uploadRefresh_img','xfupload'],true);
		if($needsUnique){$imageNameToUpload=ensure_unique($absNormal,$imageNameToUpload);}

		uploadFiles(
			$tmp,
			$imageNameToUpload,
			$cfg['subfolders']['normal']['path'],
			$cfg['subfolders']['normal']['maxSizeImagepx'],
			$cfg['subfolders']['normal']['maxSizeImageRatio'],
			$cfg['subfolders']['thumbnails']['path'],
			$cfg['subfolders']['thumbnails']['maxSizeImagepx'],
			$cfg['subfolders']['thumbnails']['maxSizeImageRatio'],
			$isPdf?'pdf':''
		);

		/* ;verify write */
		/* changed Jason */
		$absFile=$absNormal.$imageNameToUpload;
		if(!file_exists($absFile)){
			j_fail('write_failed',500,['expected_abs'=>$absFile,'key'=>$key,'cmd'=>$cmd]);
		}

		$img=checkIfFileExists($pathToShopimages.$cfg['subfolders']['normal']['path'],$imageNameToUpload,"placeholderwhite.jpg");

		/* ;optional deletions (no self-delete of fresh upload) */
		$toDelete=[];
		if(!empty($delImageName)&&basename($delImageName)!==$imageNameToUpload){$toDelete[]=basename($delImageName);}
		$toDelete=array_values(array_unique(array_filter($toDelete)));
		if(count($toDelete)>0){
			delete_list(
				$document_root,
				$pathToShopimages,
				$cfg['subfolders']['normal']['path'],
				$cfg['subfolders']['thumbnails']['path'],
				$toDelete,
				$keepImageName
			);
		}

		$finalPath=(isset($img['fullPath'])&&$img['fullPath']!=='')?$img['fullPath']:$pathToShopimages.$cfg['subfolders']['normal']['path'].$imageNameToUpload;
		$out=[
			'cmd'=>$cmd,
			'idxf'=>$idxf,
			'pidxf'=>$pidxf,
			'diffsel'=>$diffsel, /* changed Jason */
			'diffid'=>$diffid,   /* changed Jason */
			'key'=>$key,
			'imgName'=>$imageNameToUpload,
			'imgPath'=>$finalPath,
			'imgUrl'=>$finalPath.'?cb='.time() /* changed Jason: cache-bust */
		];

		if($cmd==='uploadRefresh_img'){
			$out['reload']='Y';
			$out['returnURL']=$returnURL;
		}

		j_send($out);
	break;

	case'delete':
	case'deleteXFImage':
		$type=get_param('type','');
		if($type===''&&isset($_REQUEST['diffsel'])){$type=$_REQUEST['diffsel'];}
		if($type===''||!isset($fileUploadSettingId[$type])){j_fail('missing_type',400);}
		$key=$fileUploadSettingId[$type];
		if(!isset($fileUploadSetting[$key])){j_fail('bad_type',400);}
		$cfg=$fileUploadSetting[$key];

		$diffsel=$type;
		$diffid=get_param('diffid','');

		$del=[];
		if(!empty($delImageName)){$del[]=basename($delImageName);}
		if(count($del)>0){
			delete_list(
				$document_root,
				$pathToShopimages,
				$cfg['subfolders']['normal']['path'],
				$cfg['subfolders']['thumbnails']['path'],
				$del,
				''
			);
		}

		$placeholder=($cmd==='deleteXFImage')?'Y':'N';
		$imgPath=$pathToShopimages.$cfg['subfolders']['normal']['path'].$delImageName;

		j_send([
			'placeholder'=>$placeholder,
			'imgName'=>$delImageName,
			'diffsel'=>$diffsel,
			'diffid'=>$diffid,
			'imgPath'=>$imgPath,
			'idxf'=>$idxf,
			'pidxf'=>$pidxf,
			'cmd'=>$cmd
		]);
	break;

	case'uploadImPdf':
		if(empty($_FILES['file']['tmp_name'])||!is_uploaded_file($_FILES['file']['tmp_name'])){j_fail('no_file',400);}
		$name=safe_name($_FILES['file']['name']);
		$ext=strtolower(pathinfo($name,PATHINFO_EXTENSION));
		if($ext!=='pdf'){j_fail('not_pdf',415);}

		$key=$fileUploadSettingId['pdf'];
		if(!isset($fileUploadSetting[$key])){j_fail('pdf_cfg_missing',500);}
		$cfg=$fileUploadSetting[$key];

		$fileNameToUpload=build_prefix($cfg['fileNamePrefix'],$uniqueID,$pidxf).$name;

		$absNormal=$document_root.$pathToShopimages.$cfg['subfolders']['normal']['path']; /* changed Jason */
		ensure_dir($absNormal); /* changed Jason */
		$fileNameToUpload=ensure_unique($absNormal,$fileNameToUpload); /* changed Jason */

		uploadFiles(
			$_FILES['file']['tmp_name'],
			$fileNameToUpload,
			$cfg['subfolders']['normal']['path'],
			$cfg['subfolders']['normal']['maxSizeImagepx'],
			$cfg['subfolders']['normal']['maxSizeImageRatio'],
			"",
			0,
			0,
			"pdf"
		);

		$absFile=$absNormal.$fileNameToUpload; /* changed Jason */
		if(!file_exists($absFile)){j_fail('write_failed',500,['expected_abs'=>$absFile,'key'=>$key,'cmd'=>$cmd]);} /* changed Jason */

		if(!empty($pDB)){
			$stmt=mysqli_prepare($pDB,"INSERT INTO pdfs(pdf_file,pdf_desc) VALUES(?,?)");
			if($stmt){
				mysqli_stmt_bind_param($stmt,'ss',$fileNameToUpload,$pdfDescText);
				mysqli_stmt_execute($stmt);
				mysqli_stmt_close($stmt);
			}
		}

		j_send([
			'ok'=>1,
			'pdf'=>$fileNameToUpload,
			'path'=>$pathToShopimages.$cfg['subfolders']['normal']['path'].$fileNameToUpload
		]);
	break;

	default:
		j_fail('unknown_cmd',400);
}
