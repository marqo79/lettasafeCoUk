<?php
$sqlMode=0;
if(isset($_SESSION['adminuser']))
{
 //printR($_REQUEST);exit;
	foreach($_REQUEST as $m => $t){$$m=$t;}
 //$fileNamePrefix=@$fileUploadSetting[$fileUploadSettingId]["fileNamePrefix"].$uniqueID.'_';
	$arrayXFItemsUsed=[];
	$arrayXFItemsNotUsed=[];
	switch($cmd){
  case "saveOrInsert": {
   if((!empty($uniqueID) && $uniqueID==decrypt_id($checkSum)) || (!empty($randkey) && $randkey==decrypt_id($checkSum)))
   {
    $isInsert = empty($uniqueID);
    $validate = [];
    if($isInsert){ $validate[] = ["field"=>"code","value"=>@$code]; }
    //$validate[] = ["field"=>"name","value"=>@$name];
    //$validate[] = ["field"=>"metaTitle","value"=>@$metaTitle];
    //$validate[] = ["field"=>"metaDescription","value"=>@$metaDescription];
    $selectedAIcontentEditor=1;
    $varName = "name_" . $selectedAIcontentEditor;
    $validate[] = ["field"=>"name_$selectedAIcontentEditor","value"=>@${"name_$selectedAIcontentEditor"}];
    $validate[] = ["field"=>"metaTitle_$selectedAIcontentEditor","value"=>@${"metaTitle_$selectedAIcontentEditor"}];
    $validate[] = ["field"=>"metaDescription_$selectedAIcontentEditor","value"=>@${"metaDescription_$selectedAIcontentEditor"}];    
    $error_msg = validateForm($validate);
    if(count($error_msg) == 0)
    {
     $usedEF = $usedEFDep = $tmplCompWithDependant = [];
     if(isset($itemsave) && is_array($itemsave) && count($itemsave) > 0)
     {
      $k = $isInsert ? array_key_first($itemsave) : $id_item;
      foreach($itemsave[$k] as $m=>$t)
      {
       foreach($t as $mm=>$tt)
       {
        if($tt["used"]=="true")
        {
         $depArr = !empty($tt["dependancy"]) ? explode(",", $tt["dependancy"]) : [];
         if($tt["stand"]=="STANDALONE")
         {
          $tmplCompWithDependant[$tt["targetplace"]] = [
           "dependant"=> $depArr,
           "rule"=>["parentSelected"=>$depArr?"ANYOPTION":"", "prompt"=>$depArr?"TOGETHER":""]
          ];
          $usedEF[$tt["targetplace"]][$m][] = [
           "dependancy"=>$depArr,
           "id_item"=>$tt["idxf"],
           "upsell_prod_id"=>$tt["pidus"],
           "xfselected"=>@$tt["xfselected"],
           "xclde"=>@$tt["xclde"],
           "xfSnippet"=>@$tt["xfSnippet"],
           "prodHintImage"=>$tt["imageProduct"],
           "hintimage_show"=>(($tt["hintimage_show"]??"")!=="")?$tt["hintimage_show"]:"N",
           "prodCaptiontxt"=>$tt["prodCaptiontxt"],
           "captiontxt_show"=>(($tt["captiontxt_show"]??"")!=="")?$tt["captiontxt_show"]:"N", 
          ];
         }
         elseif($tt["stand"]=="DEPENDANT")
         {
          $usedEFDep[$tt["targetplace"]][$m][] = [
           "dependancy"=>[],
           "id_item"=>$tt["idxf"],
           "upsell_prod_id"=>$tt["pidus"],
           "xfselected"=>@$tt["xfselected"],
           "xclde"=>@$tt["xclde"],
           "xfSnippet"=>@$tt["xfSnippet"],
           "prodHintImage"=>$tt["imageProduct"],
           "hintimage_show"=>(($tt["hintimage_show"]??"")!=="")?$tt["hintimage_show"]:"N",
           "prodCaptiontxt"=>$tt["prodCaptiontxt"],
           "captiontxt_show"=>(($tt["captiontxt_show"]??"")!=="")?$tt["captiontxt_show"]:"N", 
          ];
         }
        }
       }
      }
     }

     $usedEFComb = array_merge($usedEF, $usedEFDep);

     $imgToSave_img = !empty($newImgName_img_0) ? $newImgName_img_0 : ($existImgName_img_0 ?? '');
     $recordArray = [];

     if($isInsert){ $recordArray[] = ["field"=>"id_item","value"=>"","type"=>"E"]; }
     $recordArray[] = ["field"=>"code","value"=>$code,"type"=>"S"];
     $recordArray[] = ["field"=>"name","value"=>${"name_$selectedAIcontentEditor"},"type"=>"S"];
     $recordArray[] = ["field"=>"image","value"=>$imgToSave_img,"type"=>"C"];
     $recordArray[] = ["field"=>"price1","value"=>$price1,"type"=>"D"];
     $recordArray[] = ["field"=>"visible","value"=>$visible,"type"=>"YN"];
     $recordArray[] = ["field"=>"onlyUpsell","value"=>"N","type"=>"YN"];
     $recordArray[] = ["field"=>"metaTitle","value"=>${"name_$selectedAIcontentEditor"},"type"=>"S"];
     $recordArray[] = ["field"=>"metaDescription","value"=>${"name_$selectedAIcontentEditor"},"type"=>"S"];
     $recordArray[] = ["field"=>"admin_note","value"=>$admin_note,"type"=>"C"];
     $recordArray[] = ["field"=>"templateComponents","value"=>json_encode($tmplCompWithDependant),"type"=>"C"];
     $recordArray[] = ["field"=>"parcelType","value"=>1,"type"=>"C"];
     $descriptionSourceTypes = [
      "productIndexDescription" => "C",
      "shortdescription" => "S",
      "productDetails" => "S",
      "productDimensions" => "C",
      "productTechnical" => "C",
      "productAssemblyInstructions" => "C",
     ];
     foreach ($descriptionSourceTypes as $prefix => $sourceType) {
      $version = $_POST["selectedAI".$prefix] ?? "1";
      if (!is_string($version) && !is_int($version)) {
       $version = "1";
      }

      $snippet = $_POST[$prefix."Snippet_".$version] ?? "";
      $source = empty($snippet) ? "EDITOR" : ($_POST[$prefix."Src_".$version] ?? "");
      $editor = $_POST[$prefix."Editor_".$version] ?? "";

      $recordArray[] = ["field"=>$prefix."Src", "value"=>$source, "type"=>$sourceType];
      $recordArray[] = ["field"=>$prefix."Snippet", "value"=>$snippet, "type"=>"C"];
      $recordArray[] = ["field"=>$prefix."Editor", "value"=>$editor, "type"=>"C"];
     }
     if($isInsert)
     {
      $id_item = insertRecord("products", $recordArray, $sqlMode);
      if(!empty($newImgName_img_0))
      {
       $key = $fileUploadSettingId["img"];
       $fileNamePrefix = $fileUploadSetting[$key]["fileNamePrefix"].$uniqueID.'_';
       $imgRenamed = str_replace($fileNamePrefix, $fileUploadSetting[$key]["fileNamePrefix"].$id_item.'_', $newImgName_img_0);
       $recordArrayImg[] = ["field"=>"image","value"=>$imgRenamed,"type"=>"X"];
       updateRecord("products","id_item=".$id_item,$recordArrayImg,0);
       foreach($fileUploadSetting[$key]["subfolders"] as $val)
       {
        $src = $document_root.$pathToShopimages.$val["path"].$newImgName_img_0;
        $dst = $document_root.$pathToShopimages.$val["path"].$imgRenamed;
        if(is_file($src)){ rename($src,$dst); }
       }
      }
     }
     else
     {
      updateRecord("products", "id_item=".$id_item, $recordArray, $sqlMode);
     }

     deleteRecord("products_extrafields","id_prod",$id_item,$sqlMode);
     if(!empty($usedEFComb))
     {
      foreach($usedEFComb as $u_m=>$u_t)
      {
       foreach($u_t as $mmut=>$ttut)
       {
        foreach($ttut as $mmmut=>$tttut)
        {
         //$prodHintImg=@$tttut["prodHintImage"];
         //$prodHintCaption=@$tttut["prodCaptiontxt"];
         $prodHintImg = (($tttut["prodHintImage"] ?? "") !== "") ? $tttut["prodHintImage"] : "N"; // changed Jason
         $prodHintCaption = (($tttut["prodCaptiontxt"] ?? "") !== "") ? $tttut["prodCaptiontxt"] : "N";         
         $recordArrayXF=[];
         $recordArrayXF[] = ["field"=>"id_item","value"=>$tttut["id_item"],"type"=>"S"];
         $recordArrayXF[] = ["field"=>"id_prod","value"=>$id_item,"type"=>"S"];
         $recordArrayXF[] = ["field"=>"upsell_prod_id","value"=>$tttut["upsell_prod_id"],"type"=>"N"];
         $recordArrayXF[] = ["field"=>"dependant_excluded","value"=>@$tttut["xclde"],"type"=>"S"];
         $recordArrayXF[] = ["field"=>"moreInfoSnippet","value"=>@$tttut["xfSnippet"],"type"=>"C"];
         $recordArrayXF[] = ["field"=>"xfselected","value"=>@$tttut["xfselected"],"type"=>"YN"];
         $recordArrayXF[] = ["field"=>"position","value"=>$mmmut,"type"=>"N"];
         $recordArrayXF[] = ["field"=>"hintimage","value"=>$prodHintImg,"type"=>"C"];
         $recordArrayXF[] = ["field"=>"hintimage_show","value"=>$tttut["hintimage_show"],"type"=>"S"];
         $recordArrayXF[] = ["field"=>"captiontxt","value"=>$prodHintCaption,"type"=>"C"];
         $recordArrayXF[] = ["field"=>"captiontxt_show","value"=>$tttut["captiontxt_show"],"type"=>"S"];
         insertRecord("products_extrafields",$recordArrayXF,$sqlMode);
        }
       }
      }
     }

     // GALLERY
     if(isset($existImgName_gallery))
     {
      $gallery=[];
      foreach($existImgName_gallery as $m=>$t)
      {
       $gallery[]=["image"=>$t,"image_info"=>$description_gallery[$m],"altImg"=>$alt_gallery[$m]];
      }
      deleteRecord("products_gallery","id_prod",$id_item,$sqlMode);
      foreach($gallery as $gm=>$gt)
      {
       if(!empty($gt["image"]))
       {
        $recordArrayGallery=[];
        $recordArrayGallery[] = ["field"=>"id_item","value"=>"","type"=>"E"];
        $recordArrayGallery[] = ["field"=>"id_prod","value"=>$id_item,"type"=>"N"];
        $recordArrayGallery[] = ["field"=>"image","value"=>$gt["image"],"type"=>"C"];
        $recordArrayGallery[] = ["field"=>"image_info","value"=>$gt["image_info"],"type"=>"C"];
        $recordArrayGallery[] = ["field"=>"altImg","value"=>$gt["altImg"],"type"=>"S"];
        $recordArrayGallery[] = ["field"=>"position","value"=>($gm+1),"type"=>"N"];
        insertRecord("products_gallery",$recordArrayGallery,$sqlMode);
       }
      }
     }

     // MISC
     if(isset($existImgName_misc))
     {
      $misc=[];
      foreach($existImgName_misc as $mp=>$tp)
      {
       $misc[]=["image"=>$tp,"image_info"=>$description_misc[$mp],"altImg"=>$alt_misc[$mp]];
      }
      deleteRecord("products_misc","id_prod",$id_item,$sqlMode);
      foreach($misc as $om=>$ot)
      {
       if(!empty($ot["image"]))
       {
        $recordArrayMisc=[];
        $recordArrayMisc[] = ["field"=>"id_item","value"=>"","type"=>"E"];
        $recordArrayMisc[] = ["field"=>"id_prod","value"=>$id_item,"type"=>"N"];
        $recordArrayMisc[] = ["field"=>"image","value"=>$ot["image"],"type"=>"C"];
        $recordArrayMisc[] = ["field"=>"image_info","value"=>$ot["image_info"],"type"=>"C"];
        $recordArrayMisc[] = ["field"=>"altImg","value"=>$ot["altImg"],"type"=>"S"];
        $recordArrayMisc[] = ["field"=>"position","value"=>$om,"type"=>"N"];
        insertRecord("products_misc",$recordArrayMisc,$sqlMode);
       }
      }
     }

     // TREE
     $secIDs=[];
     
     if(!empty($selectedSectionsItemsIds))
     {
      deleteRecord("products_tree","id_item",$id_item);
      $secIDs=explode(";",$selectedSectionsItemsIds);
      //printR($secIDs);
      //printR($selectedSectionsItemsIds);
      foreach($secIDs as $mm=>$tt)
      {
       $data=explode("|",$tt);
       $recordArray2=[];
       $recordArray2[] = ["field"=>"id_item","value"=>$id_item,"type"=>"N"];
       $recordArray2[] = ["field"=>"id_sec","value"=>$data[1],"type"=>"N"];
       $recordArray2[] = ["field"=>"position","value"=>$data[2],"type"=>"N"];
       insertRecord("products_tree",$recordArray2,$sqlMode);//$sqlMode
      }
     }

     // SIMILAR
     deleteRecord("products_similar","pid",$id_item,$sqlMode);
     if(!empty($similar))
     {
      $assocIDs=explode(",",$similar);
      foreach($assocIDs as $mm=>$tt)
      {
       $recordArray2=[];
       $recordArray2[] = ["field"=>"pid","value"=>$id_item,"type"=>"N"];
       $recordArray2[] = ["field"=>"pidsim","value"=>$tt,"type"=>"N"];
       $recordArray2[] = ["field"=>"pos","value"=>$mm,"type"=>"N"];
       insertRecord("products_similar",$recordArray2,$sqlMode);
      }
     }

     // UPSELL
     deleteRecord("products_upsell","pid",$id_item,$sqlMode);
     if(!empty($upsell))
     {
      $upsellIDs=explode(",",$upsell);
      foreach($upsellIDs as $mm=>$tt)
      {
       $recordArray2=[];
       $recordArray2[] = ["field"=>"pid","value"=>$id_item,"type"=>"N"];
       $recordArray2[] = ["field"=>"pidupsell","value"=>$tt,"type"=>"N"];
       $recordArray2[] = ["field"=>"pos","value"=>$mm,"type"=>"N"];
       insertRecord("products_upsell",$recordArray2,$sqlMode);
      }
     }

     $returnURL = (str_contains($refferalURL, 'abcview')) ? $refferalURL : ((in_array($sid, explode(";", $selectedSectionsItemsIds))) ? $returnURL.'?sid='.$sid : $returnURL.'?sid='.explode(";",$selectedSectionsItemsIds)[0]);

     $msgArr = [
      "reload" => "Y",
      "reloadafter" => "",
      "removerecordsIDs" => [],
      "returnURL" => $returnURL,
      "notifHeader" => "",
      "notifMessage" => "",
      "firldsRed" => "",
      "closeStatus" => ""
     ];
    }
    else
    {
     $msgArr = [
      "reload" => "N",
      "reloadafter" => "",
      "removerecordsIDs" => [],
      "returnURL" => $returnURL,
      "notifHeader" => "Form Error",
      "notifMessage" => "Please enter required values.",
      "firldsRed" => $error_msg,
      "closeStatus" => "show"
     ];
    }
   }
   else
   {
    $msgArr = [
     "reload"=>"N",
     "reloadafter"=>"Y",
     "removerecordsIDs"=>[],
     "returnURL"=>$returnURL,
     "notifHeader"=>"Oooops. Something went wrong.",
     "notifMessage"=>"Please refresh the page.",
     "firldsRed"=>"",
     "closeStatus"=>"show"
    ];
   }

   echo json_encode($msgArr);
   break;
  }


		case "saveSortedItems":{
   if(!empty($sOrder) && !empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
				$itemIDs=explode(",",$sOrder);
				foreach($itemIDs as $pos => $itemid)
				{
					$sql= "UPDATE products_tree SET position = ".$pos." WHERE id_sec = ".$uniqueID." and id_item = ".$itemid.";";
					mysqli_query($pDB,$sql);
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
  case "insertItem":
		{
   if(empty($uniqueID) && !empty($randkey) && $randkey==decrypt_id($checkSum))
   {
    $validate=[];
    $validate[]=["field"=>"code","value"=>@$code];
    $validate[]=["field"=>"name","value"=>@$name];
    $validate[]=["field"=>"metaTitle","value"=>@$metaTitle];
    $validate[]=["field"=>"metaDescription","value"=>@$metaDescription];
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct	
     $usedEF=[];
     $usedEFDep=[];
     $tmplCompWithDependant=[];
     if (isset($itemsave) && is_array($itemsave) && count($itemsave) > 0)
     {
      foreach($itemsave[0] as $m=>$t)
      {
       //printR($t);
       foreach($t as $mm=>$tt)
       {
       // printR($tt);
        if($tt["used"]=="true" && $tt["stand"]=="STANDALONE")
        {
         $depArr=[];
         if(!empty($tt["dependancy"])){
          $depArr=explode(",",$tt["dependancy"]);
          $tmplCompWithDependant[$tt["targetplace"]]=["dependant"=> $depArr,"rule"=>["parentSelected"=>"ANYOPTION","prompt"=>"TOGETHER"]];
         }
         else
         {
          $tmplCompWithDependant[$tt["targetplace"]]=["dependant"=> $depArr,"rule"=>["parentSelected"=>"","prompt"=>""]];
         }
         $usedEF[$tt["targetplace"]][]=["dependancy"=>$depArr,"id_item"=>$tt["idxf"],"upsell_prod_id"=>$tt["pidus"],"xfselected"=>@$tt["xfselected"],"xclde"=>@$tt["xclde"],"xfSnippet"=>@$tt["xfSnippet"],"prodHintImage"=>@$tt["imageProduct"],"hintimage_show"=>@$tt["hintimage_show"],"prodCaptiontxt"=>$tt["prodCaptiontxt"],"captiontxt_show"=>@$tt["captiontxt_show"]];

        }
        if($tt["used"]=="true" && $tt["stand"]=="DEPENDANT")
        {
         $usedEFDep[$tt["targetplace"]][]=["dependancy"=>[],"id_item"=>$tt["idxf"],"upsell_prod_id"=>$tt["pidus"],"xfselected"=>@$tt["xfselected"],"xclde"=>@$tt["xclde"],"xfSnippet"=>@$tt["xfSnippet"],"prodHintImage"=>$tt["imageProduct"],"hintimage_show"=>@$tt["hintimage_show"],"prodCaptiontxt"=>$tt["prodCaptiontxt"],"captiontxt_show"=>@$tt["captiontxt_show"]];
        }
       }
      }
      $usedEFComb= array_merge($usedEF,$usedEFDep);
     }
     $tmplComponents=[];
          


     $recordArray=[];
     $recordArray[] = array("field"=>"id_item","value"=>"","type"=>"E");
     $recordArray[] = array("field"=>"code","value"=>$code,"type"=>"S");
     $recordArray[] = array("field"=>"name","value"=>$name,"type"=>"S");
     //$recordArray[] = array("field"=>"description","value"=>$content,"type"=>"C");
     //$recordArray[] = array("field"=>"retailNetPrice","value"=>$retailNetPrice,"type"=>"D");
     //$recordArray[] = array("field"=>"tradeNetPrice","value"=>$tradeNetPrice,"type"=>"D");
     $recordArray[] = array("field"=>"price1","value"=>$price1,"type"=>"D");
     //$recordArray[] = array("field"=>"codeSKU","value"=>$arttext,"type"=>"S");
     $recordArray[] = array("field"=>"visible","value"=>$visible,"type"=>"YN");
     $recordArray[] = array("field"=>"onlyUpsell","value"=>$onlyUpsell,"type"=>"YN");
     $recordArray[] = array("field"=>"metaTitle","value"=>$metaTitle,"type"=>"S");
     $recordArray[] = array("field"=>"metaDescription","value"=>$metaDescription,"type"=>"S");
     $recordArray[] = array("field"=>"admin_note","value"=>$admin_note,"type"=>"C");
     //$recordArray[] = array("field"=>"keywords","value"=>$arttext,"type"=>"C");

     if(empty($productIndexDescriptionSnippet)){$productIndexDescriptionSrc='EDITOR';}
     $recordArray[] = array("field"=>"productIndexDescriptionSrc","value"=>$productIndexDescriptionSrc,"type"=>"C");
     $recordArray[] = array("field"=>"productIndexDescriptionSnippet","value"=>$productIndexDescriptionSnippet,"type"=>"C");
     $recordArray[] = array("field"=>"productIndexDescriptionEditor","value"=>$productIndexDescriptionEditor,"type"=>"C");     
     
     if(empty($shortdescriptionSnippet)){$shortdescriptionSrc='EDITOR';}
     $recordArray[] = array("field"=>"shortdescriptionSrc","value"=>$shortdescriptionSrc,"type"=>"S");
     $recordArray[] = array("field"=>"shortdescriptionSnippet","value"=>$shortdescriptionSnippet,"type"=>"C");     
     $recordArray[] = array("field"=>"shortdescriptionEditor","value"=>$shortdescriptionEditor,"type"=>"C");

     if(empty($productDetailsSnippet)){$productDetailsSrc='EDITOR';}
     $recordArray[] = array("field"=>"productDetailsSrc","value"=>$productDetailsSrc,"type"=>"S");
     $recordArray[] = array("field"=>"productDetailsSnippet","value"=>$productDetailsSnippet,"type"=>"C");     
     $recordArray[] = array("field"=>"productDetailsEditor","value"=>$productDetailsEditor,"type"=>"C");

     if(empty($productDimensionsSnippet)){$productDimensionsSrc='EDITOR';}
     $recordArray[] = array("field"=>"productDimensionsSrc","value"=>$productDimensionsSrc,"type"=>"C");
     $recordArray[] = array("field"=>"productDimensionsSnippet","value"=>$productDimensionsSnippet,"type"=>"C");
     $recordArray[] = array("field"=>"productDimensionsEditor","value"=>$productDimensionsEditor,"type"=>"C");

     if(empty($productTechnicalSnippet)){$productTechnicalSrc='EDITOR';}
     $recordArray[] = array("field"=>"productTechnicalSrc","value"=>$productTechnicalSrc,"type"=>"C");
     $recordArray[] = array("field"=>"productTechnicalSnippet","value"=>$productTechnicalSnippet,"type"=>"C");
     $recordArray[] = array("field"=>"productTechnicalEditor","value"=>$productTechnicalEditor,"type"=>"C");

     if(empty($productAssemblyInstructionsSnippet)){$productAssemblyInstructionsSrc='EDITOR';}
     $recordArray[] = array("field"=>"productAssemblyInstructionsSrc","value"=>$productAssemblyInstructionsSrc,"type"=>"C");   
     $recordArray[] = array("field"=>"productAssemblyInstructionsSnippet","value"=>$productAssemblyInstructionsSnippet,"type"=>"C");   
     $recordArray[] = array("field"=>"productAssemblyInstructionsEditor","value"=>$productAssemblyInstructionsEditor,"type"=>"C");   

     if(empty($productLetteringSnippet)){$productLetteringSrc='EDITOR';}
     //$recordArray[] = array("field"=>"productLetteringSrc","value"=>$productLetteringSrc,"type"=>"C");   
     //$recordArray[] = array("field"=>"productLetteringSnippet","value"=>$productLetteringSnippet,"type"=>"C");   
     //$recordArray[] = array("field"=>"productLetteringEditor","value"=>$productLetteringEditor,"type"=>"C");   

     if(empty($productFixingKitsSnippet)){$productFixingKitsSrc='EDITOR';}
     //$recordArray[] = array("field"=>"productFixingKitsSrc","value"=>$productFixingKitsSrc,"type"=>"C");   
     //$recordArray[] = array("field"=>"productFixingKitsSnippet","value"=>$productFixingKitsSnippet,"type"=>"C");   
     //$recordArray[] = array("field"=>"productFixingKitsEditor","value"=>$productFixingKitsEditor,"type"=>"C");      


     //$recordArray[] = array("field"=>"template_components","value"=>implode(",",array_keys($tmplComponents)),"type"=>"C");
     $recordArray[] = array("field"=>"templateComponents","value"=> json_encode($tmplCompWithDependant),"type"=>"C");
     $parcelType=1;
     $recordArray[] = array("field"=>"parcelType","value"=>$parcelType,"type"=>"C");
     $idrec=insertRecord("products",$recordArray,0);//$sqlMode
     $imgRenamed=[];
     //printR($usedEFComb);
     $imgToRename = !empty($newImgName_img_0) ? $newImgName_img_0 : ($existImgName_img_0 ?? '');
     if(!empty($imgToRename))
     {
      $key=$fileUploadSettingId["img"];
      $fileNamePrefix=$fileUploadSetting[$key]["fileNamePrefix"].$uniqueID.'_';     
      $imgRenamed=str_replace($fileNamePrefix, $fileUploadSetting[$key]["fileNamePrefix"].$idrec."_", $imgToRename);
      $recordArrayImg[] = array("field"=>"image","value"=>$imgRenamed,"type"=>"X");
      $theTable="products";
      $whereClause="id_item=".$idrec;
      updateRecord($theTable,$whereClause,$recordArrayImg,0);
      //echo $imgToRename.' '.$imgRenamed;
      foreach($fileUploadSetting[$key]["subfolders"] as $val)
      {
       //printR($val);

       if(is_file($document_root.$pathToShopimages.$val["path"].$imgToRename)){rename($document_root.$pathToShopimages.$val["path"].$imgToRename,$document_root.$pathToShopimages.$val["path"].$imgRenamed);}
      }
     }
  

     deleteRecord("products_extrafields","$idrec",$sqlMode);
     if(!empty($usedEFComb))
     {

      foreach($usedEFComb as $u_m=>$u_t)
      {
       foreach($u_t as $mmut=>$ttut){
        //$prodHintImg=@$ttut["prodHintImage"];
        //$prodHintCaption=@$ttut["prodCaptiontxt"];
        $prodHintImg = (($tttut["prodHintImage"] ?? "") !== "") ? $tttut["prodHintImage"] : "N"; // changed Jason
        $prodHintCaption = (($tttut["prodCaptiontxt"] ?? "") !== "") ? $tttut["prodCaptiontxt"] : "N";         
        $recordArrayXF=[];
        $recordArrayXF[] = array("field"=>"id_item","value"=>$ttut["id_item"],"type"=>"S");
        $recordArrayXF[] = array("field"=>"id_prod","value"=>$idrec,"type"=>"S");
        $recordArrayXF[] = array("field"=>"upsell_prod_id","value"=>$ttut["upsell_prod_id"],"type"=>"N");
        //$recordArrayXF[] = array("field"=>"targetplace","value"=>$u_m,"type"=>"S");
        $recordArrayXF[] = array("field"=>"dependant_excluded","value"=>@$ttut["xclde"],"type"=>"S");
        $recordArrayXF[] = array("field"=>"moreInfoSnippet","value"=>@$ttut["xfSnippet"],"type"=>"C");
        $recordArrayXF[] = array("field"=>"xfselected","value"=>@$ttut["xfselected"],"type"=>"YN");
        $recordArrayXF[] = array("field"=>"position","value"=>$mmut,"type"=>"S");
        $recordArrayXF[] = array("field"=>"hintimage","value"=>$prodHintImg,"type"=>"C");
        $recordArrayXF[] = array("field"=>"hintimage_show","value"=>$ttut["hintimage_show"],"type"=>"S");
        $recordArrayXF[] = array("field"=>"captiontxt","value"=>$prodHintCaption,"type"=>"C");
        $recordArrayXF[] = array("field"=>"captiontxt_show","value"=>$ttut["captiontxt_show"],"type"=>"S");
        insertRecord("products_extrafields",$recordArrayXF,0);
        //$sqlMode
       }
      }
      //if($stop){printR($tmplCompWithDependant);}
     }      

     /*insert Gallery Images*/
     if(isset($existImgName_gallery))
     {
      $key=$fileUploadSettingId["gallery"];
      $fileNamePrefix=$fileUploadSetting[$key]["fileNamePrefix"].$uniqueID.'_';	

      $gallery=[];      
      foreach($existImgName_gallery as $m=>$t)
      {
       $imgRenamedTmp=str_replace($fileNamePrefix, $fileUploadSetting[$key]["fileNamePrefix"].$idrec."_", $t);
       foreach($fileUploadSetting[$key]["subfolders"] as $val)
       {
        if(is_file($document_root.$pathToShopimages.$val["path"].$t)){rename($document_root.$pathToShopimages.$val["path"].$t,$document_root.$pathToShopimages.$val["path"].$imgRenamedTmp);}
       }      
       $gallery[]=["image"=>$imgRenamedTmp,"image_info"=>$description_gallery[$m],"altImg"=>$alt_gallery[$m]];
      }
      deleteRecord("products_gallery","id_prod",$idrec,$sqlMode);
      foreach($gallery as $gm=>$gt)
      {
       $recordArrayGallery=[];
       $recordArrayGallery[] = array("field"=>"id_item","value"=>"","type"=>"E");
       $recordArrayGallery[] = array("field"=>"id_prod","value"=>$idrec,"type"=>"N");
       $recordArrayGallery[] = array("field"=>"image","value"=>$gt["image"],"type"=>"C");
       $recordArrayGallery[] = array("field"=>"image_info","value"=>$gt["image_info"],"type"=>"C");
       $recordArrayGallery[] = array("field"=>"altImg","value"=>$gt["altImg"],"type"=>"S");
       $recordArrayGallery[] = array("field"=>"position","value"=>($gm+1),"type"=>"N");
       insertRecord("products_gallery",$recordArrayGallery,$sqlMode);     
      }
     }

     /*insert Misc Images*/
     if(isset($existImgName_misc))
     {
      $key=$fileUploadSettingId["misc"];
      $fileNamePrefix=$fileUploadSetting[$key]["fileNamePrefix"].$uniqueID.'_';	     
      $misc=[];      
      foreach($existImgName_misc as $mp=>$tp)
      {
       $imgRenamedTmp=str_replace($fileNamePrefix, $fileUploadSetting[$key]["fileNamePrefix"].$idrec."_", $tp);
       foreach($fileUploadSetting[$key]["subfolders"] as $val)
       {
        if(is_file($document_root.$pathToShopimages.$val["path"].$tp)){rename($document_root.$pathToShopimages.$val["path"].$tp,$document_root.$pathToShopimages.$val["path"].$imgRenamedTmp);}
       }        
       $misc[]=["image"=>$imgRenamedTmp,"image_info"=>$description_misc[$mp],"altImg"=>$alt_misc[$mp]];
      } 
      deleteRecord("products_misc","id_prod",$idrec,$sqlMode);
      foreach($misc as $om=>$ot)
      {
       $recordArrayMisc=[];
       $recordArrayMisc[] = array("field"=>"id_item","value"=>"","type"=>"E");
       $recordArrayMisc[] = array("field"=>"id_prod","value"=>$idrec,"type"=>"N");
       $recordArrayMisc[] = array("field"=>"image","value"=>$ot["image"],"type"=>"C");
       $recordArrayMisc[] = array("field"=>"image_info","value"=>$ot["image_info"],"type"=>"C");
       $recordArrayMisc[] = array("field"=>"altImg","value"=>$ot["altImg"],"type"=>"S");
       $recordArrayMisc[] = array("field"=>"position","value"=>$om,"type"=>"N");
       insertRecord("products_misc",$recordArrayMisc,$sqlMode);     
      } 
     }

     $secIDs=[];
     deleteRecord("products_tree","id_item",$idrec);
     if(!empty($selectedSectionsItemsIds))
     {

      $secIDs=explode(";",$selectedSectionsItemsIds);
      foreach($secIDs as $mm=>$tt)
      {
       $data=explode("|",$tt);
       $recordArray2=[];
       $recordArray2[] = array("field"=>"id_item","value"=>$idrec,"type"=>"N");
       $recordArray2[] = array("field"=>"id_sec","value"=>$data[0],"type"=>"N");
       $recordArray2[] = array("field"=>"position","value"=>$data[1],"type"=>"N");
       insertRecord("products_tree",$recordArray2,$sqlMode);
      }
     }
     /*save products_similar*/
     deleteRecord("products_similar","pid",$idrec);
     if(!empty($similar))
     {

      $assocIDs=explode(",",$similar);
      foreach($assocIDs as $mm=>$tt)
      {
       $recordArray2=[];
       $recordArray2[] = array("field"=>"pid","value"=>$idrec,"type"=>"N");
       $recordArray2[] = array("field"=>"pidsim","value"=>$tt,"type"=>"N");
       $recordArray2[] = array("field"=>"pos","value"=>$mm,"type"=>"N");
       insertRecord("products_similar",$recordArray2,$sqlMode);
      }
     }
     /*save products_upsell*/
     deleteRecord("products_upsell","pid",$idrec);
     if(!empty($upsell))
     {

      $upsellIDs=explode(",",$upsell);
      foreach($upsellIDs as $mm=>$tt)
      {
       $recordArray2=[];
       $recordArray2[] = array("field"=>"pid","value"=>$idrec,"type"=>"N");
       $recordArray2[] = array("field"=>"pidupsell","value"=>$tt,"type"=>"N");
       $recordArray2[] = array("field"=>"pos","value"=>$mm,"type"=>"N");
       insertRecord("products_upsell",$recordArray2,$sqlMode);
      }
     }    

     /*save products_extrafields*/
     /*insert new XF*/


     if(str_contains($refferalURL, 'abcview')){$returnURL=$refferalURL;}
     else
     {
      if(is_array($secIDs) && count($secIDs)>0)
      {
       if(in_array($sid,$secIDs)){$returnURL.='?sid='.$sid;}else{$returnURL.='?sid='.$secIDs[0];}
      }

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
     if(str_contains($refferalURL, 'abcview')){$returnURL=$refferalURL;}else{$returnURL.='?sid='.$sid;}  
     $msgArr=
     [
      "reload"=>"N",
      "reloadafter"=>"",
      "removerecordsIDs"=>[],
      "returnURL"=>$returnURL,
      "notifHeader"=>"Form Error",
      "notifMessage"=>"Please enter required values.",
      "firldsRed"=>$error_msg,
      "closeStatus"=>"show"
     ];				
    }
   }
   else
   {
    $msgArr=["reload"=>"N","reloadafter"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];				
   }
   echo json_encode($msgArr);	
   break;    
  //printR($_REQUEST);exit;
  }
  
  case "saveItem":
		{
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    
    //$sqlMode=1;
    $validate=[];
    $validate[]=["field"=>"name","value"=>@$name];
    $validate[]=["field"=>"metaTitle","value"=>@$metaTitle];
    $validate[]=["field"=>"metaDescription","value"=>@$metaDescription];
    $error_msg=validateForm($validate);
    if(count($error_msg)==0)
    {//all correct		
    /*save products_extrafields*/
     /*insert new XF*/
     $usedEF=[];
     $usedEFDep=[];
     $tmplCompWithDependant=[];
     //printR($itemsave);
//printR($itemsave[$id_item]);
     if (isset($itemsave) && is_array($itemsave) && count($itemsave) > 0)
     {
      foreach($itemsave[$id_item] as $m=>$t)
      {
       //printR($m);
       //printR($t);
       foreach($t as $mm=>$tt)
       {
        //printR($tt);
        //printR($tt["used"]);
        //printR($tt["idxf"]);
        //printR($ttt);
        if(isset($tt["used"]) && $tt["used"]=="true" && $tt["stand"]=="STANDALONE")
        {
         //echo 'okif';printR($tt);
         $depArr=[];
         if(!empty($tt["dependancy"])){
          $depArr=explode(",",$tt["dependancy"]);
          $tmplCompWithDependant[$tt["targetplace"]]=["dependant"=> $depArr,"rule"=>["parentSelected"=>"ANYOPTION","prompt"=>"TOGETHER"]];
         }
         else
         {
          $tmplCompWithDependant[$tt["targetplace"]]=["dependant"=> $depArr,"rule"=>["parentSelected"=>"","prompt"=>""]];
         }
         //printR($tt["pidus"]);
         $usedEF[$tt["targetplace"]][$m][]=["dependancy"=>$depArr,"id_item"=>$tt["idxf"],"upsell_prod_id"=>$tt["pidus"],"xfselected"=>@$tt["xfselected"],"xclde"=>@$tt["xclde"],"xfSnippet"=>@$tt["xfSnippet"],"prodHintImage"=>@$tt["imageProduct"],"hintimage_show"=>@$tt["hintimage_show"],"prodCaptiontxt"=>$tt["prodCaptiontxt"],"captiontxt_show"=>@$tt["captiontxt_show"]];

        }
        if(isset($tt["used"]) && $tt["used"]=="true" && $tt["stand"]=="DEPENDANT")
        {
         //printR($tt["stand"]);       printR($tt["targetplace"]);
         $usedEFDep[$tt["targetplace"]][$m][]=["dependancy"=>[],"id_item"=>$tt["idxf"],"upsell_prod_id"=>$tt["pidus"],"xfselected"=>@$tt["xfselected"],"xclde"=>@$tt["xclde"],"xfSnippet"=>@$tt["xfSnippet"],"prodHintImage"=>$tt["imageProduct"],"hintimage_show"=>@$tt["hintimage_show"],"prodCaptiontxt"=>$tt["prodCaptiontxt"],"captiontxt_show"=>@$tt["captiontxt_show"]];
        }
       } 
      }
      $usedEFComb= array_merge($usedEF,$usedEFDep);
     }
     $tmplComponents=[];
     deleteRecord("products_extrafields","id_prod",$id_item,$sqlMode);
     if(!empty($usedEFComb))
     {
      foreach($usedEFComb as $u_m=>$u_t)
      {
       foreach($u_t as $mmut=>$ttut){
        foreach($ttut as $mmmut=>$tttut){
         //$prodHintImg=@$tttut["prodHintImage"];
         //$prodHintCaption=@$tttut["prodCaptiontxt"];
         $prodHintImg = (($tttut["prodHintImage"] ?? "") !== "") ? $tttut["prodHintImage"] : "N"; // changed Jason
         $prodHintCaption = (($tttut["prodCaptiontxt"] ?? "") !== "") ? $tttut["prodCaptiontxt"] : "N";          
         $recordArrayXF=[];
         $recordArrayXF[] = array("field"=>"id_item","value"=>$tttut["id_item"],"type"=>"S");
         $recordArrayXF[] = array("field"=>"id_prod","value"=>$id_item,"type"=>"S");
         $recordArrayXF[] = array("field"=>"upsell_prod_id","value"=>$tttut["upsell_prod_id"],"type"=>"N");
         $recordArrayXF[] = array("field"=>"dependant_excluded","value"=>@$tttut["xclde"],"type"=>"S");
         $recordArrayXF[] = array("field"=>"moreInfoSnippet","value"=>@$tttut["xfSnippet"],"type"=>"C");
         $recordArrayXF[] = array("field"=>"xfselected","value"=>@$tttut["xfselected"],"type"=>"YN");
         $recordArrayXF[] = array("field"=>"position","value"=>$mmmut,"type"=>"N");
         $recordArrayXF[] = array("field"=>"hintimage","value"=>$prodHintImg,"type"=>"C");
         $recordArrayXF[] = array("field"=>"hintimage_show","value"=>$tttut["hintimage_show"],"type"=>"S");
         $recordArrayXF[] = array("field"=>"captiontxt","value"=>$prodHintCaption,"type"=>"C");
         $recordArrayXF[] = array("field"=>"captiontxt_show","value"=>$tttut["captiontxt_show"],"type"=>"S");
         //$sqlMode=1;
         insertRecord("products_extrafields",$recordArrayXF,$sqlMode);
        }
       }
      }
     }     
     
     /*update Prod Gallery Imagaes*/
     if(isset($existImgName_gallery)){
      $gallery=[];
      foreach($existImgName_gallery as $m=>$t)
      {
       $gallery[]=["image"=>$t,"image_info"=>$description_gallery[$m],"altImg"=>$alt_gallery[$m]];
      }
      deleteRecord("products_gallery","id_prod",$id_item,$sqlMode);
      foreach($gallery as $gm=>$gt)
      {
       if(!empty($gt["image"])){
        $recordArrayGallery=[];
        $recordArrayGallery[] = array("field"=>"id_item","value"=>"","type"=>"E");
        $recordArrayGallery[] = array("field"=>"id_prod","value"=>$id_item,"type"=>"N");
        $recordArrayGallery[] = array("field"=>"image","value"=>$gt["image"],"type"=>"C");
        $recordArrayGallery[] = array("field"=>"image_info","value"=>$gt["image_info"],"type"=>"C");
        $recordArrayGallery[] = array("field"=>"altImg","value"=>$gt["altImg"],"type"=>"S");       
        $recordArrayGallery[] = array("field"=>"position","value"=>($gm+1),"type"=>"N");
        insertRecord("products_gallery",$recordArrayGallery,$sqlMode);     
       }
      }
     }
     
     /*update Prod Misc Imagaes*/
     if(isset($existImgName_misc)){
      $misc=[];
      foreach($existImgName_misc as $mp=>$tp)
      {
       $misc[]=["image"=>$tp,"image_info"=>$description_misc[$mp],"altImg"=>$alt_misc[$mp]];
      } 
      deleteRecord("products_misc","id_prod",$id_item,$sqlMode);
      foreach($misc as $om=>$ot)
      {
       if(!empty($gt["image"])){
        $recordArrayMisc=[];
        $recordArrayMisc[] = array("field"=>"id_item","value"=>"","type"=>"E");
        $recordArrayMisc[] = array("field"=>"id_prod","value"=>$id_item,"type"=>"N");
        $recordArrayMisc[] = array("field"=>"image","value"=>$ot["image"],"type"=>"C");
        $recordArrayMisc[] = array("field"=>"image_info","value"=>$ot["image_info"],"type"=>"C");
        $recordArrayMisc[] = array("field"=>"altImg","value"=>$ot["altImg"],"type"=>"S");  
        $recordArrayMisc[] = array("field"=>"position","value"=>($om+1),"type"=>"N");
        insertRecord("products_misc",$recordArrayMisc,$sqlMode);   
       }
      }  
     }

     $secIDs=[];
     deleteRecord("products_tree","id_item",$id_item);
     if(!empty($selectedSectionsItemsIds))
     {

      $secIDs=explode(";",$selectedSectionsItemsIds);
      foreach($secIDs as $mm=>$tt)
      {
       $data=explode("|",$tt);
       $recordArray2=[];
       $recordArray2[] = array("field"=>"id_item","value"=>$id_item,"type"=>"N");
       $recordArray2[] = array("field"=>"id_sec","value"=>$data[0],"type"=>"N");
       $recordArray2[] = array("field"=>"position","value"=>$data[1],"type"=>"N");
       insertRecord("products_tree",$recordArray2,$sqlMode);
      }
     }


     /*save products_similar*/
     deleteRecord("products_similar","pid",$id_item,$sqlMode);
     if(!empty($similar))
     {
      $assocIDs=explode(",",$similar);
      foreach($assocIDs as $mm=>$tt)
      {
       $recordArray2=[];
       $recordArray2[] = array("field"=>"pid","value"=>$id_item,"type"=>"N");
       $recordArray2[] = array("field"=>"pidsim","value"=>$tt,"type"=>"N");
       $recordArray2[] = array("field"=>"pos","value"=>$mm,"type"=>"N");
       insertRecord("products_similar",$recordArray2,$sqlMode);
      }
     }				

     /*save products_upsell*/
     deleteRecord("products_upsell","pid",$id_item,$sqlMode);
     if(!empty($upsell))
     {
      $upsellIDs=explode(",",$upsell);
      foreach($upsellIDs as $mm=>$tt)
      {
       $recordArray2=[];
       $recordArray2[] = array("field"=>"pid","value"=>$id_item,"type"=>"N");
       $recordArray2[] = array("field"=>"pidupsell","value"=>$tt,"type"=>"N");
       $recordArray2[] = array("field"=>"pos","value"=>$mm,"type"=>"N");
       insertRecord("products_upsell",$recordArray2,$sqlMode);
      }
     }     

     /*update product basic data*/
     $recordArray=[];
     $recordArray[] = array("field"=>"code","value"=>$code,"type"=>"S");
     $recordArray[] = array("field"=>"name","value"=>$name,"type"=>"S");
    //$recordArray[] = array("field"=>"description","value"=>$content,"type"=>"C");
    $imgToSave_img = !empty($newImgName_img_0) ? $newImgName_img_0 : ($existImgName_img_0 ?? '');
    $recordArray[] = array("field"=>"image","value"=>$imgToSave_img,"type"=>"C");
     $recordArray[] = array("field"=>"retailNetPrice","value"=>$retailNetPrice,"type"=>"D");
     $recordArray[] = array("field"=>"tradeNetPrice","value"=>$tradeNetPrice,"type"=>"D");
     $recordArray[] = array("field"=>"price1","value"=>$price1,"type"=>"D");
    //$recordArray[] = array("field"=>"codeSKU","value"=>$arttext,"type"=>"S");
     $recordArray[] = array("field"=>"visible","value"=>$visible,"type"=>"YN");
     $recordArray[] = array("field"=>"onlyUpsell","value"=>$onlyUpsell,"type"=>"YN");

     $recordArray[] = array("field"=>"metaTitle","value"=>$metaTitle,"type"=>"S");
     $recordArray[] = array("field"=>"metaDescription","value"=>$metaDescription,"type"=>"S");
     $recordArray[] = array("field"=>"admin_note","value"=>$admin_note,"type"=>"C");
    //$recordArray[] = array("field"=>"keywords","value"=>$arttext,"type"=>"C");

     if(empty($productIndexDescriptionSnippet)){$productIndexDescriptionSrc='EDITOR';}
     $recordArray[] = array("field"=>"productIndexDescriptionSrc","value"=>$productIndexDescriptionSrc,"type"=>"C");
     $recordArray[] = array("field"=>"productIndexDescriptionSnippet","value"=>$productIndexDescriptionSnippet,"type"=>"C");
     $recordArray[] = array("field"=>"productIndexDescriptionEditor","value"=>$productIndexDescriptionEditor,"type"=>"C");    

     if(empty($shortdescriptionSnippet)){$shortdescriptionSrc='EDITOR';}
     $recordArray[] = array("field"=>"shortdescriptionSrc","value"=>$shortdescriptionSrc,"type"=>"S");
     $recordArray[] = array("field"=>"shortdescriptionSnippet","value"=>$shortdescriptionSnippet,"type"=>"C");     
     $recordArray[] = array("field"=>"shortdescriptionEditor","value"=>$shortdescriptionEditor,"type"=>"C");

     if(empty($productDetailsSnippet)){$productDetailsSrc='EDITOR';}
     $recordArray[] = array("field"=>"productDetailsSrc","value"=>$productDetailsSrc,"type"=>"S");
     $recordArray[] = array("field"=>"productDetailsSnippet","value"=>$productDetailsSnippet,"type"=>"C");     
     $recordArray[] = array("field"=>"productDetailsEditor","value"=>$productDetailsEditor,"type"=>"C");

     if(empty($productDimensionsSnippet)){$productDimensionsSrc='EDITOR';}
     $recordArray[] = array("field"=>"productDimensionsSrc","value"=>$productDimensionsSrc,"type"=>"C");
     $recordArray[] = array("field"=>"productDimensionsSnippet","value"=>$productDimensionsSnippet,"type"=>"C");
     $recordArray[] = array("field"=>"productDimensionsEditor","value"=>$productDimensionsEditor,"type"=>"C");

     if(empty($productTechnicalSnippet)){$productTechnicalSrc='EDITOR';}
     $recordArray[] = array("field"=>"productTechnicalSrc","value"=>$productTechnicalSrc,"type"=>"C");
     $recordArray[] = array("field"=>"productTechnicalSnippet","value"=>$productTechnicalSnippet,"type"=>"C");
     $recordArray[] = array("field"=>"productTechnicalEditor","value"=>$productTechnicalEditor,"type"=>"C");

     if(empty($productAssemblyInstructionsSnippet)){$productAssemblyInstructionsSrc='EDITOR';}
     $recordArray[] = array("field"=>"productAssemblyInstructionsSrc","value"=>$productAssemblyInstructionsSrc,"type"=>"C");   
     $recordArray[] = array("field"=>"productAssemblyInstructionsSnippet","value"=>$productAssemblyInstructionsSnippet,"type"=>"C");   
     $recordArray[] = array("field"=>"productAssemblyInstructionsEditor","value"=>$productAssemblyInstructionsEditor,"type"=>"C");   

     /*if(empty($productLetteringSnippet)){$productLetteringSrc='EDITOR';}
     $recordArray[] = array("field"=>"productLetteringSrc","value"=>$productLetteringSrc,"type"=>"C");   
     $recordArray[] = array("field"=>"productLetteringSnippet","value"=>$productLetteringSnippet,"type"=>"C");   
     $recordArray[] = array("field"=>"productLetteringEditor","value"=>$productLetteringEditor,"type"=>"C");   */

     /*if(empty($productFixingKitsSnippet)){$productFixingKitsSrc='EDITOR';}
     $recordArray[] = array("field"=>"productFixingKitsSrc","value"=>$productFixingKitsSrc,"type"=>"C");   
     $recordArray[] = array("field"=>"productFixingKitsSnippet","value"=>$productFixingKitsSnippet,"type"=>"C");   
     $recordArray[] = array("field"=>"productFixingKitsEditor","value"=>$productFixingKitsEditor,"type"=>"C");       */  

     $recordArray[] = array("field"=>"templateComponents","value"=> json_encode($tmplCompWithDependant),"type"=>"C");
     $parcelType=1;
     $recordArray[] = array("field"=>"parcelType","value"=>$parcelType,"type"=>"C");			
     $whereClause="id_item=".$id_item;
     updateRecord("products",$whereClause,$recordArray,$sqlMode); 

     if(str_contains($refferalURL, 'abcview')){$returnURL=$refferalURL;}
     else{
      if(in_array($sid,$secIDs)){$returnURL.='?sid='.$sid;}else{$returnURL.='?sid='.$secIDs[0];}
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
     if(str_contains($refferalURL, 'abcview')){$returnURL=$refferalURL;}else{$returnURL.='?sid='.$sid;}  
     $msgArr=
     [
      "reload"=>"N",
      "reloadafter"=>"",
      "removerecordsIDs"=>[],
      "returnURL"=>$returnURL,
      "notifHeader"=>"Form Error",
      "notifMessage"=>"Please enter required values.",
      "firldsRed"=>$error_msg,
      "closeStatus"=>"show"
     ];				
    }
   }
   else
   {
    $msgArr=["reload"=>"N","reloadafter"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];				
   }
   echo json_encode($msgArr);	
   break; 

		}
		
		case "deleteItem":{
   if(!empty($urlTail)){$returnURL.='?sid='.$urlTail;}
   if(!empty($uniqueID) && $uniqueID==decrypt_id($checkSum))
   {
    $delFileDirectories=["products","productsGallery","productsMisc","pxf"];
    $filesImg=[];
    $filesImgTmp=[];
    $imgGallery=[];
    $imgMisc=[];
    foreach($delFileDirectories as $m=>$t)
    {
     if(array_key_exists($t, $fileUploadSetting))
     {
      $fileNamePrefix=$fileUploadSetting[$t]["fileNamePrefix"].$uniqueID.'_';
      foreach($fileUploadSetting[$t]["subfolders"] as $mf=>$tf)
      {
       if(!empty($tf["path"]))
       {
        $filesImgTmp = array_map('basename', glob($document_root.$pathToShopimages.$tf["path"].$fileNamePrefix.'*', GLOB_BRACE));
        foreach($filesImgTmp as $dm=>$dfile)
        {
         if(!empty($dfile))
         {
          $filesImg[]=["dir"=>$tf["path"],"nfile"=>$dfile];
         }
        }
        if($t=="productsGallery")
        {
         $sql="select image from products_gallery where id_prod=$uniqueID";
         $result = mysqli_query($pDB,$sql);
         if(mysqli_num_rows($result)>0){
          while ($row = mysqli_fetch_assoc($result))
          {
           $filesImg[]=["dir"=>$tf["path"],"nfile"=>$row["image"]];
          }
         }  
        }
        if($t=="productsMisc")
        {
         $sql="select image from products_misc where id_prod=$uniqueID";
         $result = mysqli_query($pDB,$sql);
         if(mysqli_num_rows($result)>0){
          while ($row = mysqli_fetch_assoc($result))
          {
           $filesImg[]=["dir"=>$tf["path"],"nfile"=>$row["image"]];
          }
         }
        }
       }
      }
     }
    }
    foreach($filesImg as $fm=>$ffile)
    {
     $path=$document_root.$pathToShopimages.$ffile["dir"].$ffile["nfile"];
     if(is_file($path) && file_exists($path)){unlink($path);}
    }   
    $urlTail="";
    $recordsPerPage=20;
    $newMaxPage=ceil(($prodCnt-1)/$recordsPerPage);
    if(!empty($page))
    {
     if($page>$newMaxPage){$page=$newMaxPage;}
     $urlTail="?page=".$page."&skey=".@$skey;
    }


    if(!empty($skey)){$urlTail="?page=".@$page."&skey=".$skey;}
    deleteRecord("products_tree","id_item",$uniqueID,$sqlMode);			
    deleteRecord("products","id_item",$uniqueID,$sqlMode);
    deleteRecord("products_similar","pid",$uniqueID,$sqlMode);
    deleteRecord("products_upsell","pid",$uniqueID,$sqlMode);
    deleteRecord("products_extrafields","id_prod",$uniqueID,$sqlMode);
    deleteRecord("products_misc","id_prod",$uniqueID,$sqlMode);
    deleteRecord("products_gallery","id_prod",$uniqueID,$sqlMode);
    deleteRecord("products_mainpx","id_prod",$uniqueID,$sqlMode);
    if(!empty($sid)){$urlTail="?sid=".$sid;}
    //echo $returnURL.$urlTail;
    $msgArr=
    [
     "reload"=>"Y",
     "reloadafter"=>"",
     "removerecordsIDs"=>[],
     "returnURL"=>$returnURL.$urlTail,
     "notifHeader"=>"",
     "notifMessage"=>"",
     "firldsRed"=>"",
     "closeStatus"=>"",
    ];	
   }
   else
   {//!chsum
    $msgArr=["reload"=>"N","reloadafter"=>"Y","removerecordsIDs"=>[],"returnURL"=>$returnURL,"notifHeader"=>"Oooops. Something went wrong.","notifMessage"=>"Please refresh the page.","firldsRed"=>"",	"closeStatus"=>"show"];	
   }
   echo json_encode($msgArr);	
   break; 
		}	
  case "showSnippetsList":{
   $sql="SELECT id_item,title,note,content FROM snippets order by title";
   $allItems=getAllRecords($sql);
   if(count($allItems)>0){$msgArr=["reload"=>"Y","snippetList"=>$allItems,"snippetListCont"=>$snippetListCont,"returnURL"=>$returnURL];}
   else{$msgArr=["reload"=>"Y","snippetList"=>$snippetContent['content'],"returnURL"=>$returnURL];}
   echo json_encode($msgArr);
   break;
  }
  
  case "getProductList":{
   $sql="SELECT id_item,code FROM products order by code";
   $allItems=getAllRecords($sql);
   if(count($allItems)>0){$msgArr=["reload"=>"Y","snippetList"=>$allItems,"snippetListCont"=>$snippetListCont,"returnURL"=>$returnURL];}
   else{$msgArr=["reload"=>"Y","snippetList"=>$snippetContent['content'],"returnURL"=>$returnURL];}
   echo json_encode($msgArr);
   break;
  }  
   
  case "getSnippetContent":{
  //snippet', 'snippetFrame
   $snippetContent= getSnippetContentForID($snippetID,$snippetName);
   if(count($snippetContent)>0)
   {
    $msgArr=["reload"=>"Y","snippetContent"=>$snippetContent['content'],"snippetFrame"=>$snippetFrame,"returnURL"=>$returnURL];
   }
   else{$msgArr=["reload"=>"Y","snippetContent"=>'Snippet is not on the database.',"snippetFrame"=>$snippetFrame,"returnURL"=>$returnURL];}
			echo json_encode($msgArr);   
   break;
  }
		case "search":{
			if(!empty($skey)){$urlTail="?page=1&skey=".$skey;}
	
			$msgArr=
			[
				"reload"=>"Y",
				"reloadafter"=>"",
				"removerecordsIDs"=>[],
				"returnURL"=>$returnURL.$urlTail,
				"notifHeader"=>"",
				"notifMessage"=>"",
				"firldsRed"=>"",
				"closeStatus"=>"",
			];			
   //printR($msgArr);
			echo json_encode($msgArr);
			break;
		}
  case "saveXFUpsel":{
    $usedEF=[];
    //$sqlMode=1;
    $usedEFDep=[];
    $tmplCompWithDependant=[];
    foreach($itemsave[$id_item] as $m=>$t)
    {
     //printR($m);
     //printR($t);
     foreach($t as $mm=>$tt)
     { 
      //printR($tt["pidus"]);
      //printR($tt);
      if($tt["used"]=="true" && $tt["stand"]=="STANDALONE")
      {
       //echo 'okif';printR($tt);
       $depArr=[];
       if(!empty($tt["dependancy"])){
        $depArr=explode(",",$tt["dependancy"]);
        $tmplCompWithDependant[$tt["targetplace"]]=["dependant"=> $depArr,"rule"=>["parentSelected"=>"ANYOPTION","prompt"=>"TOGETHER"]];
       }
       else
       {
        $tmplCompWithDependant[$tt["targetplace"]]=["dependant"=> [],"rule"=>["parentSelected"=>"","prompt"=>""]];
       }
       //printR($tt["pidus"]);
       $usedEF[$tt["targetplace"]][$m][]=["dependancy"=>$depArr,"id_item"=>$tt["idxf"],"upsell_prod_id"=>$tt["pidus"],"prodHintImage"=>@$tt["imageProduct"],"hintimage_show"=>@$tt["hintimage_show"],"prodCaptiontxt"=>$tt["prodCaptiontxt"],"captiontxt_show"=>@$tt["captiontxt_show"]];

      }
      if($tt["used"]=="true" && $tt["stand"]=="DEPENDANT")
      {
       $usedEFDep[$tt["targetplace"]][$m][]=["dependancy"=>[],"id_item"=>$tt["idxf"],"upsell_prod_id"=>$tt["pidus"],"prodHintImage"=>$tt["imageProduct"],"hintimage_show"=>@$tt["hintimage_show"],"prodCaptiontxt"=>$tt["prodCaptiontxt"],"captiontxt_show"=>@$tt["captiontxt_show"]];
      }
     } 
    }
    $tmplComponents=[];
    $usedEFComb= array_merge($usedEF,$usedEFDep);
    //printR($usedEFComb);
    //exit;   
    foreach($usedEFComb as $u_m=>$u_t)
    {
     //printR($u_t);
     foreach($u_t as $mmut=>$ttut){
//printR($mmut);
      $where="id_prod=$id_item and upsell_prod_id=$mmut";
      deleteRecordWhereQuery("products_extrafields",$where,$sqlMode);
      foreach($ttut as $mmmut=>$tttut){
       //printR($ttut);
       //printR($mmut);t
       //$prodHintImg=@$tttut["prodHintImage"];
       //$prodHintCaption=@$tttut["prodCaptiontxt"];
       $prodHintImg = (($tttut["prodHintImage"] ?? "") !== "") ? $tttut["prodHintImage"] : "N"; // changed Jason
       $prodHintCaption = (($tttut["prodCaptiontxt"] ?? "") !== "") ? $tttut["prodCaptiontxt"] : "N";        
       $recordArrayXF=[];
       $recordArrayXF[] = array("field"=>"id_item","value"=>$tttut["id_item"],"type"=>"S");
       $recordArrayXF[] = array("field"=>"id_prod","value"=>$id_item,"type"=>"S");
       $recordArrayXF[] = array("field"=>"upsell_prod_id","value"=>$tttut["upsell_prod_id"],"type"=>"N");
       $recordArrayXF[] = array("field"=>"dependant_excluded","value"=>@$tttut["xclde"],"type"=>"S");
       //$recordArrayXF[] = array("field"=>"targetplace","value"=>$u_m,"type"=>"S");
       $recordArrayXF[] = array("field"=>"position","value"=>$mmmut,"type"=>"S");
       $recordArrayXF[] = array("field"=>"hintimage","value"=>$prodHintImg,"type"=>"C");
       $recordArrayXF[] = array("field"=>"hintimage_show","value"=>$tttut["hintimage_show"],"type"=>"S");
       $recordArrayXF[] = array("field"=>"captiontxt","value"=>$prodHintCaption,"type"=>"C");
       $recordArrayXF[] = array("field"=>"captiontxt_show","value"=>$tttut["captiontxt_show"],"type"=>"S");
       //$sqlMode=1;
       insertRecord("products_extrafields",$recordArrayXF,$sqlMode);
      }
     }
    }    
    //
    //printR($_REQUEST);
			$msgArr=["reload"=>"N"];
    updateRecord($theTable,$whereClause,$recordArray,0);
				$msgArr=
				[
					"reload"=>"N",
					"reloadafter"=>"",
					"removerecordsIDs"=>[],
					"returnURL"=>"",
					"notifHeader"=>"",
					"notifMessage"=>"",
					"firldsRed"=>"",
					"closeStatus"=>"",
				];   //printR($msgArr);
			echo json_encode($msgArr);
   break;
  }
	}
}

