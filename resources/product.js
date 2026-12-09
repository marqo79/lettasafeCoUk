$(document).ready(function(){
 closeShowAll();
 resizeHeight();

 
 var selectedMap = new Map();
 var requiredMap = [];
 
 buildOrderDetails(); 
 var groupTxtMap = new Map();
 // Initialize requiredMap once on page load (no action needed)
 $('.colorsbox').each(function() {
  var type = $(this).attr('data-grouptype');
  var group = $(this).attr('data-group');
  var groupTxt = $(this).attr('data-grpdisplay');
  if (type === 'RADIO' && group) {
   requiredMap.push(group);
   groupTxtMap.set(group, groupTxt);
  }
 });

$('.padd').hover(function(){
	const target = $(this).data('target');
	const selector = '#c' + target;
	$(selector).stop(true, true).fadeIn(200);
}, function(){
	const target = $(this).data('target');
	const selector = '#c' + target;
	$(selector).stop(true, true).fadeOut(200);
});


 $(window).on('load resize', function() {
  if ($(window).width() <= 889) {
   closeShowAllMob();
   $('.setxf').css('height', 'auto');
   $('.showmorelabel').hide();
  } else {
   $('.colorsbox, .showmorelabel').css('display', 'block');
   closeShowAll();
  }
 });

 function closeShowAllMob()
 {
  $('.colorsbox').each(function(){
   $(this).css('display','none');
  });
 }

 $('.moremobop').on('click', function(){
  var targetId = $(this).attr('name');
  $('#' + targetId).slideToggle(); // or .show() if you want instant display
 });

$('.xfield').change(function () {
	buildOrderDetails();
});

$(document).on('input', '[id^="uexfid"]', function () {
	buildOrderDetails();
});

function buildOrderDetails() {
	selectedMap.clear();
	$('#orderDetails').empty();

	// Ukryj wszystkie user-enter inputy i zdeaktywuj ich name
$('.xfield[data-userenter="Y"]').each(function () {
	const euid = this.id;
	const $input = $('#ue' + euid);
	if ($input.length) {
		if (!$(this).is(':checked')) {
			$input.removeAttr('name').attr('type', 'hidden');
		}
	}
});


	var basePrice = parseFloat($('#base_prod_price').val()) || 0;
	var totalCurrentPrice = 0;
	hideAllForms();

	$('.colorsbox').each(function () {
		var group = $(this).attr('data-group');
		var titles = [];
		var addXf = '';
		var grpdisplayVal = '';

		$(this).find('.xfield:checked').each(function () {
			var euid = $(this).get(0).id;
			grpdisplayVal = $(this).attr('data-grpdisplay');
			var titleVal = $(this).attr('title');
			var priceVal = parseFloat($(this).attr('data-price')) || 0;
			var canbuyVal = ($(this).attr('data-canbuy') || '').trim().toUpperCase();
			var userenterVal = $(this).attr('data-userenter');

			totalCurrentPrice += priceVal;

			let userText = '';
			if (userenterVal === "Y") {
				const $input = $('#ue' + euid);
				if ($input.length) {
					const val = $input.val().trim();
					if (val) {
						userText = ' [' + val + '] ';
					}
					$input.attr('name', $input.attr('data-name')).attr('type', 'text');
				}
			}

			var obj = {
				grpdisplay: grpdisplayVal,
				title: titleVal,
				price: priceVal,
				canbuy: canbuyVal,
				userenter: userenterVal,
				type: $(this).attr('type')
			};
			titles.push(obj);

			var pricetxt = (priceVal && priceVal > 0) ? '&nbsp;&nbsp;(&#163;' + priceVal.toFixed(2) + ')' : '';
			addXf += '<div>' + titleVal + userText + pricetxt + '</div>';
		});

		if (addXf) {
			var addTxt = '<div id="txt' + group + '" class="c_orange sopts">' + grpdisplayVal + ':<span>' + addXf + '</span></div>';
			$('#orderDetails').append(addTxt);
		}

		if (titles.length > 0) {
			selectedMap.set(group, titles);
		}
	});

	var finalTotal = basePrice + totalCurrentPrice;
	$('.priceTotal').text(finalTotal.toFixed(2));
	$('#total_price').val(finalTotal.toFixed(2));

	let canBuyValues = [];
	selectedMap.forEach((items) => {
		items.forEach(item => {
			if (item.canbuy) canBuyValues.push(item.canbuy.toUpperCase());
		});
	});

	const canBuy = canBuyValues.every(value => value === "Y");
	$("#formbuy").toggleClass('dn', !canBuy);
	$("#formquote").toggleClass('dn', canBuy);
}




 // Show buy button from start
 $('#formbuy').removeClass('dn');


 $('#formbuy, #formquote').off('click').on('click', function () {
  const missingGroups = requiredMap.filter(group => !selectedMap.has(group));
  const missingGroupsDisplay = missingGroups.map(g => groupTxtMap.get(g) || g);

  if (missingGroups.length > 0) {
   showMessageAlert({
    notifHeader: '',
    notifMessage: "Please select options for required groups:<br><br>" +
     missingGroupsDisplay.map(g => `<div class="selGrMsg"><span class="bullet">&bull;</span> ${g}</div>`).join(''),
    closeStatus: 'show',
    dataReload: 'N'
   }, 'message', '');
   return;
  }

  // ✅ NEW BLOCK: Validate user-enter fields if required
  let missingUserEntries = [];

  $('.xfield:checked').each(function () {
   const $el = $(this);
   const userenterVal = $el.attr('data-userenter');
   const id = $el.attr('id');
   if (userenterVal === 'Y') {
    const $userInput = $('#ue' + id);
    if ($userInput.length && !$userInput.val().trim()) {
     $userInput.addClass('errorBorderRed');
     missingUserEntries.push($el.attr('title') || 'an option requiring input');
    }
   }
  });

  if (missingUserEntries.length > 0) {
   showMessageAlert({
    notifHeader: '',
    notifMessage: "Please fill in the required details for:<br><br>" +
     missingUserEntries.map(txt => `<div class="selGrMsg"><span class="bullet">&bull;</span> ${txt}</div>`).join(''),
    closeStatus: 'show',
    dataReload: 'N'
   }, 'message', '');
   return;
  }

  // Continue with showing the form
  hideAllForms();
  $('#form1BuyQuote').removeClass('dn');

  if ($(this).attr('id') === 'formbuy') {
   $('#submitBuy').removeClass('dn');
   $('#submitQuote').addClass('dn');
  } else if ($(this).attr('id') === 'formquote') {
   $('#submitBuy').addClass('dn');
   $('#submitQuote').removeClass('dn');
  }

  resizeHeight();
 });


	function toggleDeliveryForm() {
		if ($('input[name="diffDelivery"]:checked').val() === 'Y') {
			$('#form1BuyQuoteDelivery').slideDown().removeClass('dn');
		} else {
			$('#form1BuyQuoteDelivery').slideUp(function() {
				$(this).addClass('dn');
			});
		}
	}

	// Bind to checkbox change
	$(document).on('change', 'input[name="diffDelivery"]', toggleDeliveryForm);

	// Trigger once on load in case it's pre-checked
	toggleDeliveryForm();

 function hideAllForms()
 {
  $('*').removeClass('errorBorderRed');
  $('#form1BuyQuote, #form1BuyQuoteDelivery, #form2, .fAsk, .fSave').addClass('dn');
  $('input[name="diffDelivery"][value="Y"]').prop('checked', false);
 }
 
 function closeShowAll()
 {
  $('.colorsbox').each(function(){
   if ($(this).find('.showmorelabel').length){
    let ileInput = $(this).find('input:hidden[name=showNumber]');
    if (ileInput.length === 0) return;
    let ile = parseInt(ileInput.val());
    if (isNaN(ile)) return;
    let ileH = ile * 27 + 15;
    var elem1 = $(this).find('.ml20');
    if (elem1.length === 0) return;
    $(this).css('overflow','hidden');
    elem1.css('height',ileH).css('overflow','hidden');
    $('.showmorelabel').show();
    var inpt = elem1.find("input:checked");
    inpt.each(function(){
     if (inpt.is(":checked")){
      elem1.scrollTop(0 - inpt.position().top);
     }
    }); 
   }
  });
 }
 
 $('#contactSend').click(function(){
  var myForm = $('#actionForm')[0];
  var form_data = new FormData(myForm);
  //form_data.append('cmd', this.id);
  //form_data.append('returnURL', $(this).attr('data-returnurl'));
  sendAjaxAction(form_data);
 });

 $('#submitBuy,#submitQuote,#designToken').off('click').on('click', function(e) {
  e.preventDefault();
  var myForm = $('#actionForm')[0];
  var form_data = new FormData(myForm);
  form_data.append('cmd', this.id);
  sendAjaxAction(form_data);
 }); 
 
 $('#savefAsk, #sendfSave').click(function(){
  var myForm = $('#actionForm')[0];
  var form_data = new FormData(myForm);
  form_data.append('cmd', this.id);
  form_data.append('returnURL', $(this).attr('data-returnurl'));
  sendAjaxAction(form_data);
 });
 
 $('.showmorelabel').click(function(){
  closeShowAll();
  $(this).parent().css('height','auto');
  $(this).parent().find('.ml20').css('height','auto');
  $(this).parent().find('.showmorelabel').hide();
  resizeHeight();  
 });

 $('#tabsMenu .button').click(function(){
  $('.button').removeClass('button_act');
  $(this).addClass("button_act");
  var tab = $(this).attr('data-show');
  console.log(tab);
  $('.desc').removeClass('db');
  $('#' + tab).addClass("db");
 });

 function resizeHeight() {
  window.requestAnimationFrame(() => {
   var hProdRight = $('.right_panel').height();
   $('.halficircle').css("height", hProdRight);
   //console.log("hProdRight", hProdRight);
  });
 }
 
 $('#tacShow').click(function(){
  var myForm = $('#actionForm')[0];
  var form_data = new FormData(myForm);
  form_data.append('cmd', this.id);
  //form_data.append('returnURL', $(this).attr('data-returnurl'));
  sendAjaxAction(form_data,"message_tac");  
 });

 /*function resizeHeight()
 {
  var hProdRight=$('.right_panel').height();
  $('.halficircle').css("height",hProdRight);
  console.log("hProdRight",hProdRight);
 }*/

 function ScrollIMGBig()
 {
  var $self = $(".proddetails");
  var tolerance=20;
  $self.css('margin-top', 0);
  var fixedDivTop = $self.offset().top;
  var fixedDivHeight = $self.outerHeight(true);
  var fixedDivBottom = fixedDivTop+fixedDivHeight;

  var canvasTop = $(".proddetcanvas").offset().top;
  var canvasHeight = $(".proddetcanvas").outerHeight(true);
  var canvasBottom = canvasTop+canvasHeight;
  var canvasscrollTop = $(".proddetcanvas").position().top;
  var documentW=$(document).scrollTop();
  var documentHeight = $(document).outerHeight(true);
  var documentBottom = documentW+documentHeight;

  var fixedDivOffset = $self.offset().top + $self.outerHeight(true);
  // if reaches footer

  if(documentW>fixedDivTop  && (canvasBottom)>(fixedDivHeight+documentW)){$self.css('margin-top', ((documentW-fixedDivTop)<0)?0:(documentW-fixedDivTop+tolerance)+'px');}
  else {
   if(canvasBottom>(fixedDivHeight+documentW-tolerance) && (canvasBottom)>(fixedDivHeight+documentW)){$self.css('margin-top', ((documentW-fixedDivTop)<0)?0:(documentW-fixedDivTop-tolerance)+'px');}
   else {$self.css('margin-top', (canvasBottom-fixedDivBottom-tolerance)+'px');}
  }  
 }
 
 function sendAjaxAction(form_data,nclass="message")
 {
  $.ajax({
   url: $('#actionForm').attr('action'), // <-- point to server-side PHP script
   cache: false, contentType: false, processData: false, data: form_data, type: 'post', dataType: 'JSON',
   success: function (data) {
    console.log(data);
    if (data['reload'] === 'Y')
    {
     if (data['returnURL'].length > 0) {
      window.location.replace(data['returnURL']);
     }
    } 
    else
    {
     if (data['removerecordsIDs'].length > 0)
     {
      $.each(data['removerecordsIDs'], function (index, val) {
       $("#" + val).remove();
      });
     }
     showMessageAlert(data,nclass);
     $.each(data['firldsRed'], function (index, val) {
      if ($('input[name="'+val+'"], select[name="'+val+'"], textarea[name="'+val+'"]').length) {
       $('input[name="'+val+'"], select[name="'+val+'"], textarea[name="'+val+'"]').addClass("errorBorderRed");
      }
     });          
    }
   }
  });
 }

 $('.closeX').click(function () {
  $('#message').removeClass().addClass('dn');
  $('#message').hide();
 });

 function showMessageAlert(datares,nclass="message",mode="")
 {
  if (datares['closeStatus'] === 'hide') {
   $("#message .closeX").hide();
  }   
  $("#message .closeX").attr('data-reload',datares['dataReload']);
  $("#message .notifHeader").html(datares['notifHeader']);
  $("#message .notifMessage").html(datares['notifMessage']);
  if(mode==='YN'){$("#message .notifButtons").css("display", "inline-flex");}
  $('#message').addClass(nclass);
  $('#message').show();
 } 
 
 $(document).scroll(function() {
  ScrollIMGBig();
 });
 
 $('input[name="iWantTo"]').on('change', function() {
  var selectedVal = $(this).val(); // "fAsk" or "fSave"

  $('#form2').removeClass('dn');     // Show the whole form container
  $('.fAsk, .fSave').addClass('dn'); // Hide both sections initially
  $('.' + selectedVal).removeClass('dn'); // Show selected section

  resizeHeight(); // Your existing function to adjust layout if needed
 });
 
 $('#product_details_a,#product_details_amob').on('click', function(e) {
  e.preventDefault();
  const $tabBtn = $('#tabsMenu .button[data-show="descpminfo"]');
  $tabBtn.click();
  // Scroll smoothly to the tab button
  $('html, body').animate({
   scrollTop: $tabBtn.offset().top
  }, 600); // 600ms animation, adjust if you want faster/slower
 });

 function handleWant2FormsVisibility() {
  const hasSelection = $('.xfield[type="radio"]:checked, .xfield[type="checkbox"]:checked').length > 0;
  const selectedAction = $('input[name="iWantTo"]:checked').val(); // "fAsk" or "fSave"

  if (hasSelection) {
   $('#want2forms').removeClass('dn').show();

   if (selectedAction) {
    $('#form2').removeClass('dn');
    $('.fAsk, .fSave').addClass('dn');
    $('.' + selectedAction).removeClass('dn');
   }
  } else {
   $('#want2forms').addClass('dn').hide();
   $('#form2').addClass('dn');
   $('.fAsk, .fSave').addClass('dn');
  }
  resizeHeight();
 }

 $('.xfield[type="radio"], .xfield[type="checkbox"]').on('change', handleWant2FormsVisibility);
 handleWant2FormsVisibility();
 
 $('.xfield[type="checkbox"]:checked, .xfield[type="radio"]:checked').trigger('change'); 
});
