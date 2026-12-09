<?php
$fileSystem_SECTION="sections";
$returnURL=$pathAdminSlash.$fileSystem_SECTION.'/carousel.php';
$allSectionsWithCarouselMark=getCarouselSections();

$path_To_Default_Sim_Images_Slash=$pathToShopimages.$fileUploadSetting["sections"]["subfolders"]["normal"]["path"];
$unUsedSec="";
$usedSec="";
foreach($allSectionsWithCarouselMark["UNUSED"] as $mUnUsedSections=>$tUnUsedSecData)
{
 //printR($tUnUsedSecData);
 $imageSec=$tUnUsedSecData["image"];
 $imgDefaultSrc=checkIfFileExists($path_To_Default_Sim_Images_Slash,$imageSec,"placeholder.jpg");
 $unUsedSec.='<div data-pridsim="'.$tUnUsedSecData["id_sec"].'" id="hitemselector'.$tUnUsedSecData["id_sec"].'" class="default'.$tUnUsedSecData["id_sec"].'">';
  $unUsedSec.='<div class="xfHname font11">';
   $unUsedSec.='<img width="70" height="70" id="imgProd'.$tUnUsedSecData["id_sec"].'" src="'.$imgDefaultSrc["fullPath"].'">';
   $unUsedSec.='<div><strong>'.$tUnUsedSecData["name"].'</strong></div>';
   $unUsedSec.='<div class="secdescsmall">'.$tUnUsedSecData["shortDescription"].'</div>';
  $unUsedSec.='</div>';
 $unUsedSec.='</div>';		
}
$sectionsIDs=[];
foreach($allSectionsWithCarouselMark["USED"] as $mUsedSections=>$tUsedSecData)
{
 $imageSec=$tUsedSecData["image"];
 $sectionsIDs[]=$tUsedSecData["id_sec"];
 $imgDefaultSrc=checkIfFileExists($path_To_Default_Sim_Images_Slash,$imageSec,"placeholder.jpg");
 $usedSec.='<div data-pridsim="'.$tUsedSecData["id_sec"].'" id="hitemselector'.$tUsedSecData["id_sec"].'" class="default'.$tUsedSecData["id_sec"].'">';
  $usedSec.='<div class="xfHname font11">';
   $usedSec.='<img width="70" height="70" id="imgProd'.$tUsedSecData["id_sec"].'" src="'.$imgDefaultSrc["fullPath"].'">';
   $usedSec.='<div><strong>'.$tUsedSecData["name"].'</strong></div>';
   $usedSec.='<div class="secdescsmall">'.$tUsedSecData["shortDescription"].'</div>';
  $usedSec.='</div>';
 $usedSec.='</div>';		
}
$usedSecIDs=implode(",",$sectionsIDs);
?>
<div class="view_canvas">
	<div class="viev_canvasTopDiv"><div class="viev_canvas_Header">Sections Carousel</div></div>
 
 <div class="headdisable">REMAINING SECTIONS</div>
 <div id="unSelectedSections" class="connectedxfGroups"><?=$unUsedSec;?></div>
 <div class="headdisable">SELECTED SECTIONS</div>
 <div id="selectedSections" class="connectedxfGroups"><?=$usedSec;?></div>					
</div>
<div class="mainCanvasBottom">
<form id="actionForm">
	<input type="hidden" name="cmd" value="carouselSave">
	<input type="hidden" id="carousel" name="carousel" value="<?=$usedSecIDs;?>">	
	<input name="fileUploadSettingId" id="fileUploadSettingId" value="<?=$fileSystem_SECTION;?>" type="hidden">
	<input name="fileSystem" id="fileSystem" value="<?=$fileSystem_SECTION;?>" type="hidden">
	<input name="pathAdminSlash" id="pathAdminSlash" value="<?=$pathAdminSlash;?>" type="hidden">
	<input type="button" value="Back" class="btn" data-onclick="<?=$returnURL;?>">
	<input type="hidden" name="returnURL" value="<?=$returnURL;?>">	
	<input type="hidden" name="refferalURL" value="<?=$returnURL;?>">	
	<input id="saveData" type="button" value="Save" class="btn btnGreen dn">
</form>	
</div>
<script>
 $('#unSelectedSections,#selectedSections').sortable({
		tolerance: 'pointer',
		connectWith:'#unSelectedSections,#selectedSections',
		//cancel:'.headdisable'
		update: function( event, ui ) 
		{
			var idsInOrder = $("#selectedSections").sortable('toArray', { attribute: 'data-pridsim' });
			$('#carousel').val(idsInOrder);
			//$('#datachange').val("true");saveBtnEnable();
   datachange=true;saveBtnEnable();
		}					
	});
//console.log('INIT SORTABLE', !!unSelectedSections, !!selectedSections, 't=', Date.now());

/*
var unSelectedSections = document.getElementById('unSelectedSections');
var selectedSections   = document.getElementById('selectedSections');

function sortableUpdate(){
 var idsInOrder = [];
 var els = selectedSections.querySelectorAll('[data-pridsim]');
 for (var i=0;i<els.length;i++) {
  idsInOrder.push(els[i].getAttribute('data-pridsim'));
 }
 document.getElementById('carousel').value = idsInOrder.join(',');
 datachange = true;
 saveBtnEnable();
}

var opt={
 group:'both',
 animation:150,
 forceFallback:true,
 fallbackTolerance:3,
 chosenClass:'sortable-chosen',
 onAdd:sortableUpdate,
 onUpdate:sortableUpdate
};

Sortable.create(unSelectedSections, opt);
Sortable.create(selectedSections, opt);
*/

</script>