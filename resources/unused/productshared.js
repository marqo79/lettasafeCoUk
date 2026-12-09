$(document).ready(function(){

 $('#bt_buy').on('click', function() {
  if($('#robots').val()===""){$('#robots').val('ok');}
  var myForm = $('#addToCartData')[0];
  var form_data = new FormData(myForm); 
  $.ajax({
   url: $('#addToCartData').attr('action'), // <-- point to server-side PHP script 
   cache: false,contentType: false,processData: false,data: form_data,type: 'post',dataType: 'JSON',
   success: function(data){
    
    if(data["cmd"]==="addBasketAdmin"){
     $('#cid',window.opener.document).focus();
     modClose();
     //alert(data["cmd"]+' '+data['returnURL']);
     window.opener.location.replace(data['returnURL']);
     window.location.replace(data['returnURL']);
    }
    else{window.location.replace(data['returnURL']);}
    
   },
   error: function(data)
    {console.log(data); }
  });       
 });
 
}); 