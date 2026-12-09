var zxcTO, azxcTO;
var autozxcTO=false;

function hideEl(id){
	var el=document.getElementById(id);
	if(el)el.style.display='none';
}

function Scroll(id,dis,pos){
	autozxcTO=false;
	clearTimeout(azxcTO);
	var obj=document.getElementById(id);
	if(!obj)return;
	obj.scrollLeft=obj.scrollLeft+dis;
	if(pos!==undefined)obj.scrollLeft=pos;
	else zxcTO=setTimeout(function(){Scroll(id,dis);},10);
}

function autoscroll(id,step,sleep){
	if(!autozxcTO)return;
	var obj=document.getElementById(id);
	if(!obj)return;
	obj.scrollLeft=obj.scrollLeft+step;
	azxcTO=setTimeout(function(){autoscroll(id,step,sleep);},sleep);
}

function validate(form_id){
	var reg=/^([A-Za-z0-9_\-\.])+\@([A-Za-z0-9_\-\.])+\.([A-Za-z]{2,4})$/;
	var address=form_id.keyw.value;
	if(!reg.test(address)){alert('Invalid Email Address');return false;}
}

function bindGoToTopClick(){
	var goto=document.getElementById('gototop');
	if(!goto)return;
	goto.addEventListener('click',function(){
		window.scrollTo({top:0,behavior:'smooth'});
	});
}

function bindGoToTopOnScroll(){
	var goto=document.getElementById('gototop');
	if(!goto)return;
	window.addEventListener('scroll',function(){
		goto.style.display=(window.scrollY>100?'block':'none');
	});
}

// init (zamiast $(document).ready)
document.addEventListener('DOMContentLoaded',function(){
	hideEl('xzname');
	hideEl('xyname');
	bindGoToTopClick();
	bindGoToTopOnScroll();
});
