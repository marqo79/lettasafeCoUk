<div class="view_canvas">
<?php
$mode="";
//$mode="xfieldsdefault";
switch($mode)
{
 case "xfieldsdefault":
 {
  $sql="select id_item,hintimage from extrafields where targetplace!='HIGHLIGHT' order by id_item";
  $allRecs=getAllRecords($sql);
  foreach($allRecs as $m=>$t)
  {
   $output=[];
   $newImgName="";
   if(!empty($t["hintimage"])){
    $imgname=$t["hintimage"];
    echo $imgname.'<br>';
    $pos = strpos($imgname, '_', 1); 
    $firstPart= substr($imgname, 0,$pos);
    $secondPart= substr($imgname, $pos);
    //echo $firstPart.' '.$secondPart.'<br><br><br>';
    preg_match("/(dXF)(\d+)/", $firstPart,$output);
    printR($output);
    $prefImgName=$output[1];
    if($output[2]==$t["id_item"]){$output[2]=($t["id_item"]+1000);$newImgName=$prefImgName.$output[2].$secondPart;}
    $folder='productsXFields/';

    if(is_file($document_root.$pathToShopimages.$folder.$imgname)){
    echo $t["hintimage"].'<br>'
    .$document_root.$pathToShopimages.$folder.$imgname.'<br>'
    .$document_root.$pathToShopimages.$folder.$newImgName.'<br>';      
     rename($document_root.$pathToShopimages.$folder.$imgname,$document_root.$pathToShopimages.$folder.$newImgName);
    }
    if(!empty($newImgName) && is_file($document_root.$pathToShopimages.$folder.$newImgName)){
     $sqlup="update extrafields set  hintimage='".$newImgName."' where id_item=".$t["id_item"].";";
     mysqli_query($pDB,$sqlup);
     echo $sqlup.'<br><br><br>';    
    }
    
   }

  }
  break;
 }
 case "products":
 {
  $sql="select id_item,code,name,visible,image from products order by code";
  $allRecs=getAllRecords($sql);
  $fileUploadSettingId="products";

  $dir_Normal_Img=$fileUploadSetting[$fileUploadSettingId]["subfolders"]["normal"]["path"];
  $img_Normal_maxWH=$fileUploadSetting[$fileUploadSettingId]["subfolders"]["normal"]["maxSizeImagepx"];
  $img_Normal_Ratio=$fileUploadSetting[$fileUploadSettingId]["subfolders"]["normal"]["maxSizeImageRatio"];

  $dir_Thumb_Img=$fileUploadSetting[$fileUploadSettingId]["subfolders"]["thumbnails"]["path"];
  $img_Thumb_maxWH=$fileUploadSetting[$fileUploadSettingId]["subfolders"]["thumbnails"]["maxSizeImagepx"];
  $img_Thumb_Ratio=$fileUploadSetting[$fileUploadSettingId]["subfolders"]["thumbnails"]["maxSizeImageRatio"];
  foreach($allRecs as $m=>$t)
  {
   $images=[];
   $images=explode(",",$t["image"]);		
   $fileNamePrefix=$fileUploadSetting[$fileUploadSettingId]["fileNamePrefix"].$t["id_item"].'_';
   $imgToSave=[];
   foreach($images as $mm=>$tt)
   {
    $imageNameToUpload = $fileNamePrefix.preg_replace('/[^\w.-]/', '-', $tt);
    $imgToSave[]=$imageNameToUpload;
    $imgtmp= $document_root.$pathToShopimages."prodZapas/".$tt;

    ?>
    <?php
    //uploadFiles($imgtmp,$imageNameToUpload, $dir_Normal_Img, $img_Normal_maxWH, $img_Normal_Ratio, $dir_Thumb_Img,  $img_Thumb_maxWH, $img_Thumb_Ratio,'R');		
   }
   $sql="update products set image='".implode(",",$imgToSave)."' where id_item=".$t["id_item"].";";
   echo $sql.'<br>';

  }  
  break;
 }
 default:
 {
  echo 'Choose mode first.';
 }
}


?>
</div>