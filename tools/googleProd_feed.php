<?php
header("X-Robots-Tag: noindex, follow, noarchive, nosnippet", true); 
global $pDB,$path,$document_root_slash,$pathdomain,$pathToShopimages,$fileUploadSetting,$ipadmin,$ownerid,$canonical,$checkedR;
$document_root_slash = $_SERVER['DOCUMENT_ROOT']."/";
$pathslash="https://www.lettasafe.co.uk/";
$pathToShopimages="shopimages/";
$brand="Lettasafe";

include_once($document_root_slash."incs/dbconnection.php");
//include_once($document_root_slash."incs/settings.php");
//require_once($document_root_slash."incs/function.php");
require_once($document_root_slash."routines/filesUploadSizes.php");
$today = date("Y-m-d");
echo $today;exit;
$exdatetoday = date('Y-m-d\TH:i:s.000',strtotime($today. ' + 3 months'));
echo("<"."?"."xml version=\"1.0\""."?".">\r\n");
echo("<rss version=\"2.0\" xmlns:g=\"http://base.google.com/ns/1.0\">\r\n");
echo("<channel>\r\n");
echo("<title>Letterboxes | Letterbox Manufacturer | Secure Postboxes  | Mailboxes | Letter Boxes UK from ".$brand."</title>\r\n");
//echo("<link>".$path."</link>\r\n");
echo("<description>Secure Cast Aluminum Letterboxes, High Quality Bespoke letterbox solutions for Homes from ".$brand."</description>\r\n");
echo google_prodFeed_Output();
echo("</channel>\r\n");
echo("</rss>");	





function google_prodFeed_Output() {
 global $pDB,$pathslash,$brand,$today,$exdatetoday;
 $entry='';
 $newDate = date('Y-m-01',strtotime($today. ' + 3 months'));   
 $result = mysqli_query($pDB,"SELECT code, name, shortdescription, description,image, thumbnail, mainimage, 
         price1, rrp1, metaDescription, keywords,
         showprice, productID, productDetails, technical, prod_gallery, 
         prod_options, prod_dimensions, prod_assembly_instructions, metaTitle  
         FROM products WHERE visible = \"Y\";");
 echo mysqli_num_rows($result);
 if(mysqli_num_rows($result)>0)
 {
		while($row = mysqli_fetch_array($result))
		{
   $product = new Product($row);
   $colors=[];
   $newName=str_replace(',','',$product->getName());
   $newTitle=str_replace('[name]',$newName,$product->getName());
   //$colors=productColoursStock($row["suppliercode"]);
   //print_r($colors);
   $colors2= array_slice($colors, 0,3);
   //print_r($colors);
   
     $desc=$product->getCode()." - $newName. <br>";
     $desc.=$product->getDescShort()."<br>";
     $desc.="High quality letterbox. <br>Available in different colours. <br>Free Delivery. <br>Made in England.";   
   //echo $desc;
   $valtF=implode('/',$colors2);
   //echo $valtF.'<br>';
   $images=[];
   //$url = $pathslash.productLinkFromPIDCodeName(0,$row["code"],$row['name'],true);
   $url=$pathslash.$product->getLink();
   $images=explode(",",$product->getImages2023());
//echo '>>>'.$pathslash.$pathToShopimages.$fileUploadSetting["products"]["subfolders"]["normal"]["path"].$images[0].'<<<';
   $descfeed=$newTitle;
   $priceProdMin=$product->getPrice();
   $entry.="<item>\r\n";
   $entry.="<g:id>".$row["code"]."</g:id>\r\n";
   $entry.="<g:title><![CDATA[".strip_tags($product->getName())."]]></g:title>\r\n";
   $entry.="<g:description><![CDATA[".$desc."]]></g:description>\r\n";
   $entry.="<g:link>".$url."</g:link>\r\n";
   $entry.="<g:image_link>".$pathslash.$images[0]."</g:image_link>\r\n";
   $entry.="<g:condition>new</g:condition>\r\n";
   $entry.="<g:availability>in stock</g:availability>\r\n";
   $entry.="<g:expiration_date>".$exdatetoday."</g:expiration_date>\r\n";
   if(!empty($priceProdMin) && $priceProdMin>0)
   {$entry.="<g:price>".$priceProdMin." GBP</g:price>\r\n";}
   else
   {$entry.="<g:price>3.99 GBP</g:price>\r\n";}
   $entry.="<g:shipping>\r\n";
   $entry.="<g:country>GB</g:country>\r\n";
   $entry.="<g:service>Standard</g:service>\r\n";
   $entry.="<g:price>0.00 GBP</g:price>\r\n";
   $entry.="</g:shipping>\r\n";
   $entry.="<g:brand>".$brand."</g:brand>\r\n";
   $entry.="<g:mpn>".$product->getCode()."</g:mpn>\r\n";
   $entry.="<g:google_product_category>7436</g:google_product_category>\n";
   $entry.="<g:product_type>Letter Boxes &amp; Post Boxes</g:product_type>\n";
   if(count($images)>1){
    foreach($images as $m=> $t)
    {if($m>0 && $m<5){$entry.="<g:additional_image_link>".$pathslash.'n/'.$t."</g:additional_image_link>\r\n";}}
   }
   if($valtF!=''){$entry.="<g:color>".$valtF."</g:color>\r\n";}
   $entry.="</item>\r\n";
		}
 }
 return $entry;
} 
