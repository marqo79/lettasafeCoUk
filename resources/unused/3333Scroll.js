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
function autoscroll(id, step, sleep){
  if(autozxcTO){

    var obj=document.getElementById(id)
    obj.scrollLeft=obj.scrollLeft+step;
    azxcTO=setTimeout( function(){ autoscroll(id,step,sleep); },sleep);
  }
}
$('img').each(function() {
    if ( ! $(this).attr('alt'))
    {$(this).attr('alt','');}
});

  var $scroll = $('#scroll');
  var scrollSpeed = 1; // pixels per interval
  var scrollInterval = 20; // milliseconds
  var scrollWidth = $scroll[0].scrollWidth;
  var clientWidth = $scroll[0].clientWidth;

  function autoScroll() {
    $scroll.scrollLeft($scroll.scrollLeft() + scrollSpeed);
    if ($scroll.scrollLeft() >= (scrollWidth - clientWidth)) {
      $scroll.scrollLeft(0); // Reset to start
    }
  }

  var scrollTimer = setInterval(autoScroll, scrollInterval);

  // Optional: Pause on hover
  $scroll.hover(
    function() { clearInterval(scrollTimer); },
    function() { scrollTimer = setInterval(autoScroll, scrollInterval); }
  );