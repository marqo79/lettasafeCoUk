$(document).ready(function(){
 $('#createAccount,#loginAccount,#passwordRecoveryAccount').on('click', function() {
  var id=$(this).attr('id');
  var myForm = $('#orderData')[0];
  var form_data = new FormData(myForm);   
  form_data.append('robots', 'ok');
  switch(id)
  {
   case "createAccount":
    form_data.append('cmd', 'newCustomer'); 
    break;
   case "loginAccount":
    form_data.append('cmd', 'existingCustomer'); 
    break;
   case "passwordRecoveryAccount":
    form_data.append('cmd', 'fpasswdCustomer'); 
    break;
  }
  $.ajax({
   url: $('#orderData').attr('action'), // <-- point to server-side PHP script 
   cache: false,contentType: false,processData: false,data: form_data,type: 'post',dataType: 'JSON',
   success: function(data){
    if(data['reload']==='Y')
    {
     window.location.replace(data['returnURL']);
    }
    else
    {
     $('input[type="radio"][value="'+data['switchValue']+'"]').prop("checked",true).trigger("change");
     $("#message").removeAttr('class');
     $("#message").addClass("message boxWhiteShadow");
     $("#message .notifHeader").html(data['notifHeader']);
     $("#message .notifMessage").html(data['notifMessage']);
     $('#message').show();   
     $.each(data['firldsRed'] , function(index,val) { 
      $("#" + val).parent().addClass("errorBorderRed");    
     });       
    }
    console.log(data); 
   },
   error: function(data)
    {console.log(data);}
  });
 });
    
 $('[id^=postrev_]').on('click', function() {
  var idel=$(this).get(0).id;
  var restparts = idel.split('postrev_').filter(Boolean);
  var myForm = $('#revForm')[0];
  var form_data = new FormData(myForm); 
  form_data.append('cmd', 'postReview'); 
  form_data.append('checkSum', $('#postrev_'+restparts[0]).attr('data-checksum')); 
  form_data.append('orderID', restparts[0]); 
  form_data.append('starrate', $('[id^=star_'+restparts[0]+'_]:checked').val());
  form_data.append('revtxt', $('#revtxt_'+restparts[0]).val()); 
  form_data.append('returnURL', window.location.href); 
  form_data.append('robots', 'ok');
  $.ajax({
   url: document.location.origin+"/sendData.php", // <-- point to server-side PHP script 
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
      $("#"+val).addClass("errorBorderRed");
      console.log(index, val);
     });                    
    }
   },
   error: function(data){console.log(data);}
  });    
 });
 
 $('#custProfileSave,#custPasswdSave,#custNewPasswdSet').on('click', function() {
  var id=$(this).attr('id');
  if($('#robots').val()===""){$('#robots').val('ok');}
  var myForm = $('#custProfileData')[0];
  var form_data = new FormData(myForm); 
  form_data.append('cmd', id);
  $.ajax({
   url: $('#custProfileData').attr('action'), // <-- point to server-side PHP script 
   cache: false,contentType: false,processData: false,data: form_data,type: 'post',dataType: 'JSON',
   success: function(data){
    if(data['closeStatus']==='hide'){$("#message .closeX").hide();}
    $("#message").removeAttr('class');
    $("#message").addClass("message boxWhiteShadow");
    $("#message .notifHeader").html(data['notifHeader']);
    $("#message .notifMessage").html(data['notifMessage']);
    //$('#message').css("top", Math.max(0, (($(window).height() - $('#message').outerHeight()) / 2) + $(window).scrollTop()) + "px");
    $('#message').show();
    //window.location.replace(data);
    //console.log(data); 
   },
   error: function(data)
    {console.log(data);}
  });
 });
  
 $('.custMenuTop a').each(function(){
  var url = window.location.href; 
  str=$(this).attr('href');
  if(url===str){
   $(this).addClass('boxhighlight');
  }
 }); 
  
 $('[id^=labstar_]').hover(
  function(){
   var idel=$(this).get(0).id;
   var restparts = idel.split('_').filter(Boolean);
   var ordid=restparts[1];
   var rateval=restparts[2];
   var labh = ['05','10','15','20','25','30','35','40','45','50'];
   //$('[id^=lab_star]').removeClass('[class^="star_"]');
   $('[id^=labstar_'+ordid+']').removeClass('star_l').removeClass('star_r');
   $.each(labh,function(x,v){
    if($('#labstar_'+ordid+'_'+v).hasClass('star00_l')){$('#labstar_'+ordid+'_'+v).addClass('star_l');}
    if($('#labstar_'+ordid+'_'+v).hasClass('star00_r')){$('#labstar_'+ordid+'_'+v).addClass('star_r');}
    if(v===rateval){return false;} 
   
   });
   //console.log(restparts);
  },
  function(){
   var idel=$(this).get(0).id;
   var restparts = idel.split('_').filter(Boolean);
   var ordid=restparts[1];
   if(!$('input[id^=star_'+ordid+']:checked').val()){$('[id^=labstar_'+ordid+'_]').removeClass('star_l').removeClass('star_r');}
   else{rated($('input[id^=star_'+ordid+']:checked').attr('data-val'),ordid);}
  }
 );
  
 $('input[id^=star_]').on('change', function() {
  var idel=$(this).get(0).id;
  var restparts = idel.split('_').filter(Boolean);   
  var ordid=restparts[1];
  var rClicked = $('input[id^=star_'+ordid+']:checked').attr('data-val'); 
  rated(rClicked,ordid);
 });

 function rated(rate,orderid){
  var labh = ['05','10','15','20','25','30','35','40','45','50'];
  $('[id^=labstar_'+orderid+'_]').removeClass('star_l').removeClass('star_r');
  $.each(labh,function(x,v){
   if($('#labstar_'+orderid+'_'+v).hasClass('star00_l')){$('#labstar_'+orderid+'_'+v).addClass('star_l');}
   if($('#labstar_'+orderid+'_'+v).hasClass('star00_r')){$('#labstar_'+orderid+'_'+v).addClass('star_r');}
   if(v===rate){return false;} 
  });   
 }
 
});

