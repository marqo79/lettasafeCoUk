<?
session_start();
//error_reporting(0);
global $pDB,$path,$dr;
//error_reporting(E_ALL);
$admin = false;
$dr = $_SERVER['DOCUMENT_ROOT'];
include_once($dr."/incs/dbconnection.php");
require_once($dr."/incs/function.php");
$ownerid = 1;
$_SESSION['user_owner']=$ownerid;

$gendata=new General($ownerid);
$path=$gendata->url;
$images = $path.'images/';
$path_js = $path.'kernel/';

if(!function_exists("checkParent"))
{
function checkParent($aGlobalParent,$aCurrentParent){
  global $pDB;
    
    $pQuery = "SELECT idparentwww from www WHERE idwww = ".$aCurrentParent;

    $pRes = mysqli_query($pDB,$pQuery);
    $pRow = mysqli_fetch_array($pRes);
    if($pRow[0]==$aGlobalParent)
      return true;
    else
      if($pRow[0]==0)
        return false;
      else
        return checkParent($aGlobalParent,$pRow[0]);
    
}
}
if(isset($name_www))
{
  $sql = "SELECT idwww FROM www WHERE file_name = \"".$name_www."\" and ownerID = \"".$_SESSION['user_owner']."\";";
  $result = mysqli_query($pDB,$sql);
  if($row = mysqli_fetch_row($result))
  {
    $id_www = $row[0];
  }
}
$charset = "charset=UTF-8";
//extract($pRow);
/*$page_title_new = $page_title;
$metakeywords_new = $metakeywords;
$metadescription_new = $metadescription;
if($metakeywords_new != '')
  $metakeywords = $metakeywords_new;

if($metadescription_new != '')
  $metadescription = $metadescription_new;

if($page_title_new != '')
  $page_title = $page_title_new;

$host = parse_url($path);
$url = explode(".",$host['host']);
*/

$feed = new feedGen();


$sql = "SELECT code, name, shortdescription, description, thumbnail, mainimage, 
         price1, rrp1, metaDescription, metaKeywords, keywords,
         showprice, productID, productDetails, technical, prod_gallery, 
         prod_options, prod_dimensions, prod_assembly_instructions, metaTitle  
         FROM products WHERE visible = \"Y\";";
        $result = mysqli_query($pDB,$sql); 
		
        while($row = mysqli_fetch_assoc($result))
        {
          $product = new Product($row);
          
          //echo $product->getName(),' <br>';
          //echo $product->getId(),' <br>';
          //echo $product->getLink(),' <br>';

          $lista = null;
          $lista = getExtrafildListForProduct($product->getId(),'CASE');
		  
          $str = 'A';
          $wsk=0;
		  
          if(is_array($lista)){
            foreach($lista as $m => $case){
              
              $lista3 = null;
              $lista3 = getExtrafildListForProduct($product->getId(),'FEATURE');
        
              $freedelivery = "";
              foreach($lista3 as $m3 => $f){
                if($f[0] == 5){
                  $freedelivery = "Free Delivery";
                  break;
                }
              }
              
              $name = $product->getName();
              $link = $product->getLink();
              $code = $product->getCode();
              $code2 = $code;
              if($wsk >0){
                $code .= $str;
                
                $link = str_replace("/product.php", $str."/product.php", $link);
                
                $str++;
              }
              $wsk++;
              
              $size = $case[2];
              $desc = $code2." - $name. <br>
              High quality letterbox. <br>
              Available in different colours. <br>
              $size. <br>";
              if($freedelivery != "")
                $desc .= "Free Delivery. <br>";
              $desc .= "Made in England.";
              
              $img = $product->getImg();
              $price = 0.00;
              $lista = "";
              $imprint = "";
              $color_list = "";
              
              $lista2 = null;
              $lista2 = getExtrafildListForProduct($product->getId(),'COLOUR');
              
              if(is_array($lista2)){
                foreach($lista2 as $m3 => $color){
                  if($color_list != "")
                    $color_list .= ",";
                  $color_list .= $color[2];
                }
              }
              $price += $product->getPrice();
              $price += $case[1];
              
              $product_type = "Letter Boxes &amp; Post Boxes";


              $feed->InsertProduct($name,$code,$desc,$link,$img,"New",$price,"Lettasafe",$product_type,$color_list,$size);
              //echo "<BR>";
            }
          }

          
        }



$feed_val = $feed->GenerateFeed();
echo $feed_val;


/**
 * Generator XML FEED 1.0
 * By Lukas Koc
 * */
class feedGen
{
  var $feed=null;
  var $args=11;
  var $insert=0;
  function __construct()
  {
$this->feed .= '<?xml version="1.0" encoding="UTF-8"?>'."\n";
$this->feed .= '<rss version="2.0" xmlns:g="http://base.google.com/ns/1.0">'."\n";
$this->feed .= '<channel>'."\n";

  }
  
  function InsertProduct()
  {
	  global $pDB;
	  
    /*if(func_num_args() != $this->args){
      $t = func_get_args();
      foreach ($t as $m => $t)
      {
        echo "args:".$m."<BR>\n";
        echo "value:".$t."<BR>\n";
        echo "-------------------------------------------<BR>\n";
      }
      die("Feed Error insert product number ".$this->insert."<BR>");
    }*/
    
		  
	
    $feed_name = htmlentities(func_get_arg(0));
    $feed_code = htmlentities(func_get_arg(1));
    $feed_description = htmlentities(htmlentities(func_get_arg(2)));
    $feed_link = htmlentities(func_get_arg(3));
    $feed_thumbnail = htmlentities(func_get_arg(4));
    $feed_condition = htmlentities(func_get_arg(5));
    $feed_price = htmlentities(func_get_arg(6));
    $feed_brand = htmlentities(func_get_arg(7));
    $lista = func_get_arg(8);
    $color_list = func_get_arg(9);
    $feed_case = htmlentities(func_get_arg(10));

    $feed_case = str_replace("&", "&amp;", $feed_case);


    $feed_color = $color_list; //do 10 kolorow
    $feed_product_type = $lista;
    
    /*if(!is_null($color_list)){
      $wsk = 0;
      foreach ($color_list as $m => $t){
        if($t != 100){
          if($wsk > 0)
            $feed_color .= ',';
          $feed_color .= htmlentities($m);
          $wsk++;
        }
      }
    }*/
    
    /*foreach ($lista as $m => $t){
      if($m > 0)
        $feed_product_type .= ',';
      $feed_product_type .= htmlentities($t[0]);
    }*/
    
    $feed_price = number_format($feed_price,2).' GBP';

  
    urldecode(str_replace('%99','',urlencode($feed_thumbnail)));
    
    $this->feed .= "  <item>\n";
    $this->feed .= "    <title>".$feed_name."</title>\n";
    $this->feed .= "    <description>".$feed_description."</description>\n";
    $this->feed .= "    <link>".$feed_link."</link>\n";
    $this->feed .= "    <g:image_link>".$feed_thumbnail."</g:image_link>\n";
    $this->feed .= "    <g:price>".$feed_price."</g:price>\n";
    $this->feed .= "    <g:condition>".$feed_condition."</g:condition>\n";
    $this->feed .= "    <g:brand>".$feed_brand."</g:brand>\n";
    $this->feed .= "    <g:id>".$feed_code."</g:id>\n";
    $this->feed .= "    <g:colour>".$feed_color."</g:colour>\n";
    $this->feed .= "    <g:product_type>".$feed_product_type."</g:product_type>\n";
    $this->feed .= "    <g:availability>available for order</g:availability>\n";
    $this->feed .= "    <g:size>".$feed_case."</g:size>\n";
    //$this->feed .= "    <g:shipping>Free Delivery</g:shipping>\n";
    $this->feed .= "    <g:google_product_category>Letter Boxes, Post Boxes</g:google_product_category>\n";
    $this->feed .= "  </item>\n";
    $this->insert++;
  }
  
  function GenerateFeed()
  {
    $this->feed .= '</channel>'."\n";
    $this->feed .= '</rss>'."\n";
    return $this->feed;
  }
}
?>