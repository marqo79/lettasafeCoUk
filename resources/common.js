  var zxcTO,azxcTO;
 var autozxcTO=false;
 function Scroll(id,dis,pos){
  autozxcTO = false;
  clearTimeout(azxcTO);
  var obj=document.getElementById(id)
  obj.scrollLeft=obj.scrollLeft+dis;
  if (pos){obj.scrollLeft=pos;}
  else {zxcTO=setTimeout( function(){ Scroll(id,dis); },10); }
 }

$(document).ready(function(){

  $('#xzname').hide();
  $('#xyname').hide();
 
 
 $('#erroraction').click(function(){
     $('#errorpaymsg').show();
 });
 
 function autoscroll(id, step, sleep){
  if(autozxcTO){
   var obj=document.getElementById(id)
   obj.scrollLeft=obj.scrollLeft+step;
   /*if (pos){obj.scrollLeft=pos; }
   else */{azxcTO=setTimeout( function(){ autoscroll(id,step,sleep); },sleep); }
  }
 } 
 
	function validate(form_id) {
  var reg = /^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
  var address = form_id.keyw.value;
  if(reg.test(address) == false) {
   alert('Invalid Email Address');
   return false;
  }
	} 
 

 $('#gototop').on('click', () => {
  $('html, body').animate({ scrollTop: 0 }, 'smooth');
 }); 
 
 
  const backToTop = $('#gototop');
  let backToTopVisible;

  $(window).on('scroll', function() {
    const shouldShow = $(this).scrollTop() > 100;
    if (shouldShow === backToTopVisible) {
      return;
    }

    backToTopVisible = shouldShow;
    if (shouldShow) {
      backToTop.stop(true, true).fadeIn();
    } else {
      backToTop.stop(true, true).fadeOut();
    }
  });
});
