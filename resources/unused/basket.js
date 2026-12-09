$(document).ready(function(){
  $('[id^=basketDeleteItem]').click(function(){
    var myForm = $('#basketData')[0];
    var form_data = new FormData(myForm); 
    id=$(this).attr('id').replace("basketDeleteItem", "");
    form_data.append('cmd', "delete1Basket");
    form_data.append('returnURL', $('#returnURL').val());
    form_data.append('robots', 'ok');
    form_data.append('id_cartline',id);
    $.ajax({
      url: document.location.origin+"/sendData.php", // <-- point to server-side PHP script 
      cache: false,contentType: false,processData: false,data: form_data,type: 'post',dataType: 'JSON',
      success: function(data){
      if(data['reload']==='Y')
      {
        window.location.replace(data['returnURL']);
        //console.log(data); 
      }
      else
      {
        if(data['closeStatus']==='hide'){$("#message .closeX").hide();}
        $("#message").removeAttr('class');
        $("#message").addClass("message boxWhiteShadow");
        $("#message .notifHeader").html(data['notifHeader']);
        $("#message .notifMessage").html(data['notifMessage']);
       // $('#message').css("top", Math.max(0, (($(window).height() - $('#message').outerHeight()) / 2) + $(window).scrollTop()) + "px");
        $('#message').show(); 
      }
      },
      error: function(data){
        console.log(data); 
      }
    });           
  });
  
  $('.buttons_added').on("click", "#plus, #minus", function() {
    id=$(this).attr('id');
    if(id==="minus"){this1=$(this).first().next(".input-text");qval=parseInt(this1.val()); if(qval>1){this1.val(qval-1);} this1.trigger('change');}
    else{this2=$(this).first().prev(".input-text");qval=parseInt(this2.val());this2.val(qval+1); this2.trigger('change');}
  }); 
    

  $('[id^=qty]').change(function(){
    $("#progress").show();
    pid= $(this).attr("data-pid");
    id_cartline= $(this).attr("data-id");
    qty= $(this).val();
    var myForm = $('#basketData')[0];
    var form_data = new FormData(myForm); 
    form_data.append('qty', qty);
    form_data.append('pid', pid);
    form_data.append('id_cartline', id_cartline);
    form_data.append('returnURL', $('#returnURL').val());
    form_data.append('robots', 'ok');
    form_data.append('cmd', "updateBasket");
    $.ajax({
      url: document.location.origin+"/sendData.php", // <-- point to server-side PHP script 
      cache: false,contentType: false,processData: false,data: form_data,type: 'post',dataType: 'JSON',
      success: function(data){
        if(data['reload']==='Y')
        {
          window.location.replace(data['returnURL']);
          //console.log(data); 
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
        },
        error: function(data){
          console.log(data); 
        }        
    });       
  });  
});