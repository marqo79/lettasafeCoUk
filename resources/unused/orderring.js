$(document).ready(function(){
 if($("input[name='payGateway']").is(':checked')){$('#orderPaySelected').show();}
 
 $('input[name=createAccountBasket]').on('change', function() {
  $("label").removeClass("formChoiceSingleActive");
  switch($(this).val())
  {
   case "NEW":
    $('#newCustDiv').show();
    $('#existingCustDiv').hide();
    $('#fpCustDiv').hide();  
    $('#guestCustDiv').hide(); 
    $(this).parent().addClass('formChoiceSingleActive');
    break;
   case "EXISTING":
    $('#newCustDiv').hide();
    $('#existingCustDiv').show();
    $('#nEmail').val($('#cEmail').val());
    $('#fpCustDiv').hide();
    $('#guestCustDiv').hide();
    $(this).parent().addClass('formChoiceSingleActive');
    break;
   case "GUEST":
    $('#newCustDiv').hide();
    $('#existingCustDiv').hide();
    $('#fpCustDiv').hide();
    $('#guestCustDiv').show(); 
    $(this).parent().addClass('formChoiceSingleActive');
    break;    
  }
 
 });
 
 $('#passRecoverForm').click(function(){
  $('#newCustDiv').hide();
  $('#existingCustDiv').hide();  
  $('#fpCustDiv').show();
  $('#fpEmail').val($('#cEmail').val());
  $('#guestCustDiv').hide(); 
 });
 
 $('#loginForm').click(function(){
  $('#nEmail').val($('#cEmail').val());
  $('#fpDiv').hide();
  $('#newCustDiv').hide();
  $('#existingCustDiv').show();  
  $('#fpCustDiv').hide();
  $('#guestCustDiv').hide();   
 });
 
 
 $('#custCheckoutProcess,#custCheckoutProcessGuest').on('click', function() {
  var id=$(this).attr('id');
  if($('#robots').val()===""){$('#robots').val('ok');}
  var myForm = $('#orderData')[0];
  var form_data = new FormData(myForm); 
  if(id==='custCheckoutProcessGuest'){form_data.append('cmd', 'orderCustDetailsSaveSession'); }
  $.ajax({
   url: $('#orderData').attr('action'), // <-- point to server-side PHP script 
   cache: false,contentType: false,processData: false,data: form_data,type: 'post',dataType: 'JSON',
   success: function(data){
    if(data['reload']==='Y')
    {
     window.location.replace(data['returnURL']);
     console.log(data); 
    }
    else
    {
     if(data['closeStatus']==='hide'){$("#message .closeX").hide();}
     $("#message").removeAttr('class');
     $("#message").addClass("message boxWhiteShadow");
     $("#message .notifHeader").html(data['notifHeader']);
     $("#message .notifMessage").html(data['notifMessage']);
     //$('#message').css("top", Math.max(0, (($(window).height() - $('#message').outerHeight()) / 2) + $(window).scrollTop()) + "px");
     $('#message').show(); 

     $.each(data['firldsRed'] , function(index,val) { 
      $("#"+val).parent().addClass("errorBorderRed");
      console.log(index, val);
     });                    
    }
   },
   error: function(data)
    {console.log(data); }
  });       
 });

 $('#bt_paymentselection').on('click', function() {
  if($('#robots').val()===""){$('#robots').val('ok');}
  var myForm = $('#deliveryData')[0];
  var form_data = new FormData(myForm);   
  $.ajax({
   url: $('#deliveryData').attr('action'), // <-- point to server-side PHP script 
   cache: false,contentType: false,processData: false,data: form_data,type: 'post',dataType: 'JSON',
   success: function(data){
    window.location.replace(data['returnURL']);
    console.log(data); 
   },
   error: function(data)
    {console.log(data); }
  });  
 });

 $('#orderPaymentProcess,#orderPaySelected').on('click', function() {
  if($('#robots').val()===""){$('#robots').val('ok');}
  var myForm = $('#paymentData')[0];
  var form_data = new FormData(myForm); 
  $.ajax({
   url: $('#paymentData').attr('action'), // <-- point to server-side PHP script 
   cache: false,contentType: false,processData: false,data: form_data,type: 'post',dataType: 'JSON',
   success: function(data){
    if(data['reload']==='Y')
    {
     window.location.replace(data['returnURL']);
     console.log(data); 
    }
    else
    {
     if(data['closeStatus']==='hide'){$("#message .closeX").hide();}
     $("#message").removeAttr('class');
     $("#message").addClass("message boxWhiteShadow");
     $("#message .notifHeader").html(data['notifHeader']);
     $("#message .notifMessage").html(data['notifMessage']);
     //$('#message').css("top", Math.max(0, (($(window).height() - $('#message').outerHeight()) / 2) + $(window).scrollTop()) + "px");
     $('#message').show(); 
    }
    console.log(data); 
   },
   error: function(data)
    {console.log(data); }
  });       
 });

 $('.tablePayRowDiv').click(function(){
  if($("input[name='payGateway']").is(':checked')){$('#orderPaySelected').show();}
 });

 $('[id^=viewOrder]').click(function(){
  $('[id^=pviewOrder]').hide();
  $('[id^=prateOrder]').hide();
  var idel='p'+$(this).get(0).id;
  $('#'+idel).show();
 });

 $('[id^=rateOrder]').click(function(){
  $('[id^=pviewOrder]').hide();
  $('[id^=prateOrder]').hide();
  var idel='p'+$(this).get(0).id;
  $('#'+idel).show();
 }); 
 
 $('[id^=linkPay]').click(function(){
  var idel=$(this).get(0).id;
  var restparts = idel.split('linkPay').filter(Boolean);
   $.ajax({url: document.location.origin+"/sendData.php", data: {"cmd":"payAgainCreateToken","robots": "ok","uniqueID":restparts[0]}, type: 'post', dataType: 'JSON',
   success: function(data){
    if(data['reload']==='Y')
    {
     window.location.replace(data['returnURL']);
     console.log(data); 
    }
   }   
  });     
 });

 $('[id^=reOrder]').click(function(){
  var idel=$(this).get(0).id;
  var restparts = idel.split('reOrder').filter(Boolean);
   $("#progress").show();
   $.ajax({url: document.location.origin+"/sendData.php", data: {"cmd":"reOrder","robots": "ok","uniqueID":restparts[0]}, type: 'post', dataType: 'JSON',
   success: function(data){
    if(data['reload']==='Y')
    {
     $("#progress").hide();
     window.location.replace(data['returnURL']);
     console.log(data); 
    }
   }   
  });   
 }); 

 
});