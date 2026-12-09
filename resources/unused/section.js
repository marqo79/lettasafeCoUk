$(document).ready(function(){
  $(".secProdProp").hover(function () {
    var dimsX = $(".secProdProps").width();
    var dimsXx = $(this).children('.secProdPropTool').width();
    //alert("secProdProps: "+dimsX+" secProdProp:"+this.offsetLeft+" secProdPropTool"+dimsXx);
    var left = this.offsetLeft;   
    var half = left -4 + ($(this).width()/2);
    if((left+dimsXx)>dimsX)
    {
    //alert(left+dimsXx-dimsX+" left:"+left+" dimsXx:"+dimsXx+" dimsX"+dimsX);
    left=dimsX-dimsXx;
    }
    $(this).children('.secProdPropTool').css("left",left + "px");
    $(this).children('.secProdPropToolAfter').css("left",half + "px");
  });

  $('.moretxt').on("click",function(){
    $('.sDetails_Descflow').toggleClass("h100pc");
    if($('.moretxt:contains("Read More")').length > 0){$('.moretxt').html("Read Less");}
    else{$('.moretxt').html("Read More");}
  });
  
 $('.togglearrowSectionOn, togglearrowSectionOff').click(function(){
  var classID=$(this).attr("class");
  if(classID==='togglearrowSectionOn'){
   //$('.articleslist').hide();
   $(this).addClass('togglearrowSectionOff');
   $(this).removeClass('togglearrowSectionOn');
   $(this).parent().find(".labelmoreless").html("Less Info");
   $(this).parent().next(".secProductDesc").show();
  }
  else{
   //$('.articleslist').hide();
   $(this).addClass('togglearrowSectionOn');
   $(this).removeClass('togglearrowSectionOff');
   $(this).parent().find(".labelmoreless").html("More Info");
   $(this).parent().next(".secProductDesc").hide();
  }  
 });  
});