function showSearch(){
  
  $('.searchbox').css('display','block');
  $('.searchbox a').click(function(){
    $('.searchbox').css('display','none');
  })
  
  return false;
}

$(document).ready(function(){
 function setH(){
  $('.resCounter').each(function(){
   var idel=$(this).get(0).id;
   var divH=100;
   switch(idel)
   {
    case 'resSections':
     divH=181+ +20;
     break;
    case 'resProducts':
     divH=$('.secProduct').height()+ +20;
     break;  
    case 'resArtSections':
     divH=$('.artSecBox').height()+ +20;
     break;
    case 'resArticles':
     divH=$('.artContent').height()+ +20;
     break;    
    case 'resFaq':
     divH=$('.faqContent').height()+ +20;
     break;      
   }
   if($('#d'+idel).height()<=divH)
   {
    $('#'+idel+' .sresarrow').css("display","none");
   }
   else
   {
    $('#d'+idel).height(divH);
    $('#'+idel+' .sresarrow').show();
    $('#'+idel+' .sresarrow').removeClass('srearrowd').addClass('srearrowr');
   }
  });
 }
  $('#resArticles,#resSections,#resProducts,#resArtSections,#resFaq').click(function(){
   var idel=$(this).get(0).id;
   if(!$('#d'+idel).hasClass('h_auto')){
    $('#d'+idel).removeAttr('style');
    $('#d'+idel).addClass('h_auto');
    $('#'+idel+' .sresarrow').removeClass('srearrowr').addClass('srearrowd');
   }
   else
   {
    $('#d'+idel).removeClass('h_auto');
    setH();
    $('#'+idel+' .sresarrow').removeClass('srearrowd').addClass('srearrowr');
   }
  }); 
 setH();
});
