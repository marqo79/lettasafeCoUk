<?php
if(isset($_SESSION['adminuser']))
{				
 foreach($_REQUEST as $m => $t){$$m=$t;}
 switch ($cmd){
  case "createDBBackup":{
   $dbhostLs13we = $databaseHost;
   $dbuserLs13we = $databaseUsername;
   $dbpassLs13we = $databasePassword;
   $dbnameLs13we = $databaseName;
   $connection = mysqli_connect($dbhostLs13we, $dbuserLs13we, $dbpassLs13we, $dbnameLs13we);
   $backupAlert = '';
   $tables = array();
   $result = mysqli_query($connection, "SHOW TABLES");
   if (!$result) {
    $backupAlert = 'Error found.<br/>ERROR : ' . mysqli_error($connection) . 'ERROR NO :' . mysqli_errno($connection);
   } else {
    while ($row = mysqli_fetch_row($result)) {
     $tables[] = $row[0];
    }
    $dateK=date("Y-m-d H:i:s");
    $dateL=date("YmdHis");
    //$DIR="LettasafeCom_db_".$dateL."_".$databaseName;
    $DIR="LettasafeCoUk_db_".$dateL;
    if (!file_exists($dirBackup.$DIR)) {
     mkdir($dirBackup.$DIR, 0777, true);
    }								
    foreach ($tables as $table) {
     $cmd="mysqldump  -u{$dbuserLs13we} -p{$dbpassLs13we} -h{$dbhostLs13we} --skip-triggers --compact --no-create-info {$dbnameLs13we} {$table} > ".$dirBackup.$DIR."/".$table.".sql";
     exec($cmd, $output, $exitCode);
    }
    $recordArray=[];
    $recordArray[] = array("field"=>"id_item","value"=>"","type"=>"E");
    $recordArray[] = array("field"=>"db_folder","value"=>$DIR,"type"=>"S");
    $recordArray[] = array("field"=>"db_date","value"=>$dateK,"type"=>"C");
    $theTable="db_backup";
    $idrec=insertRecord($theTable,$recordArray,0);
    $journalMsg="DB Backup Created";
    updateTasks("DBBackup",$journalMsg);
				$msgArr=
				[
					"reload"=>"Y",
					"reloadafter"=>"",
					"removerecordsIDs"=>[],
					"returnURL"=>$returnURL,
					"notifHeader"=>"",
					"notifMessage"=>"",
					"firldsRed"=>"",
					"closeStatus"=>"",
				];	
    echo json_encode($msgArr);
   }						
   break;
  }

  case "downloadBackup":{
   //if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   if(!empty($id_item) && $id_item==decrypt_id($checkSum)) 
   {
    $id=@$_REQUEST["id_item"];
    $folder=getDBbackupDownload($id);
    //$pathDirRoot="/home/u384056229/.db_backup/".$folder."/";
    $pathDirRoot=$dirBackup.$folder."/";
    
    $zip_file = $folder.'.zip';
    if(isset($_SESSION['adminuser']))
    {
     $theTable="db_backup";
     $date=date("Y-m-d H:i:s");
     $recordArray[] = array("field"=>"download_date","value"=>$date,"type"=>"C");
     $whereClause="id_item=".$id;   
     updateRecord($theTable,$whereClause,$recordArray,0);
     $rootPath=$pathDirRoot;
     $zip=new ZipArchive();
     $zip->open($zip_file,ZipArchive::CREATE | ZipArchive::OVERWRITE);
     $list_files=[];
     $list_dir=[];
     $pHandle = opendir($pathDirRoot);
     while (false !== ($pFile = readdir($pHandle))){
      if(is_dir($pathDirRoot.$pFile)){$list_dir[]=$pFile;}
      else{$files_to_zip[]=$pathDirRoot.$pFile;}
     }
     foreach ($files_to_zip as $name=>$file)
     {
      $filePath = $file;
      $relativePath = substr($filePath,strlen($rootPath));
      $zip->addFile($filePath, $relativePath);
     }
     $zip->close();
     header('Content-Description: File Transfer');
     header('Content-Type: application/octet-stream');
     header('Content-Disposition: attachment; filename='.$zip_file);
     header('Content-Transfer-Encoding: binary');
     header('Expires: 0');
     header('Cache-Control: must-revalidate, post-check=0, pre-check=0');
     header('Cache-Control: public');
     header('Pragma: public');
     header('Content-Length: '.filesize($zip_file));
     readfile($zip_file);
     $journalMsg=$zip_file." DB Backup Downloaded";
     updateTasks("DBBackup",$journalMsg);  
    }
   }
   else
   {
    $msgArr=["reload"=>"N","reloadafter"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];				
    echo json_encode($msgArr);	
   }
   
   break; 
  }
  case "deleteItem":{
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    $folder=getDBbackupDownload($uniqueID);
    if(file_exists($dirBackup.$folder))
    {
     deleteRecord("db_backup",	"id_item",	$uniqueID,0);
     array_map('unlink', glob($dirBackup.$folder.'/*.*', GLOB_BRACE));
     rmdir($dirBackup.$folder);
    }
    else
    {
     deleteRecord("db_backup",	"id_item",	$uniqueID,0);
    }
    $msgArr=
    [
     "reload"=>"Y",
     "reloadafter"=>"",
     "removerecordsIDs"=>[],
     "returnURL"=>$returnURL,
     "notifHeader"=>"",
     "notifMessage"=>"",
     "firldsRed"=>"",
     "closeStatus"=>"",
    ];
   }
   else
   {
    $msgArr=["reload"=>"N","reloadafter"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];
   }
   echo json_encode($msgArr);	
   break; 
  }
 }
}