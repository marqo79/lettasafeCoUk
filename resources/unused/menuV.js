function hideMenus(){
	document.querySelectorAll('._menus').forEach(function(el){el.style.display='none';});
}

function fadeIn(el,dur){
	if(!el)return;
	el.style.display='block';
	el.style.opacity='0';
	el.style.transition='opacity '+dur+'ms';
	requestAnimationFrame(function(){el.style.opacity='1';});
}

function fadeOut(el,dur){
	if(!el)return;
	el.style.opacity='0';
	el.style.transition='opacity '+dur+'ms';
	setTimeout(function(){el.style.display='none';},dur);
}

function bindMenuHover(){
	var hoverTimeout=null;

	document.querySelectorAll('._menu_close_more').forEach(function(trig){
		trig.addEventListener('mouseenter',function(){
			clearTimeout(hoverTimeout);
			var submenu=document.getElementById('s'+trig.id);
			fadeIn(submenu,200);
		});

		trig.addEventListener('mouseleave',function(){
			var submenu=document.getElementById('s'+trig.id);
			hoverTimeout=setTimeout(function(){fadeOut(submenu,200);},400);
		});
	});

	document.querySelectorAll('._menus').forEach(function(menu){
		menu.addEventListener('mouseenter',function(){clearTimeout(hoverTimeout);});
		menu.addEventListener('mouseleave',function(){fadeOut(menu,200);});
	});
}

document.addEventListener('DOMContentLoaded',function(){
	hideMenus();
	bindMenuHover();
});

