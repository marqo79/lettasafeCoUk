function showSearch(){
	document.querySelectorAll('.searchbox').forEach(function(el){el.style.display='block';});
	document.querySelectorAll('.searchbox a').forEach(function(a){
		a.addEventListener('click',function(){
			document.querySelectorAll('.searchbox').forEach(function(el){el.style.display='none';});
		});
	});
	return false;
}

function setH(){
	document.querySelectorAll('.resCounter').forEach(function(el){
		var idel=el.id;
		var divH=100;

		switch(idel){
			case 'resSections': divH=181+20; break;
			case 'resProducts': {
				var x=document.querySelector('.secProduct');
				divH=((x?x.offsetHeight:0))+20;
				break;
			}
			case 'resArtSections': {
				var x=document.querySelector('.artSecBox');
				divH=((x?x.offsetHeight:0))+20;
				break;
			}
			case 'resArticles': {
				var x=document.querySelector('.artContent');
				divH=((x?x.offsetHeight:0))+20;
				break;
			}
			case 'resFaq': {
				var x=document.querySelector('.faqContent');
				divH=((x?x.offsetHeight:0))+20;
				break;
			}
		}

		var d=document.getElementById('d'+idel);
		var arrow=document.querySelector('#'+idel+' .sresarrow');
		if(!d || !arrow)return;

		if(d.offsetHeight<=divH){
			arrow.style.display='none';
		}else{
			d.style.height=divH+'px';
			arrow.style.display='';
			arrow.classList.remove('srearrowd');
			arrow.classList.add('srearrowr');
		}
	});
}

function bindResCounterToggle(){
	document.querySelectorAll('#resArticles,#resSections,#resProducts,#resArtSections,#resFaq').forEach(function(el){
		el.addEventListener('click',function(){
			var idel=el.id;
			var d=document.getElementById('d'+idel);
			var arrow=document.querySelector('#'+idel+' .sresarrow');
			if(!d || !arrow)return;

			if(!d.classList.contains('h_auto')){
				d.style.height='';
				d.classList.add('h_auto');
				arrow.classList.remove('srearrowr');
				arrow.classList.add('srearrowd');
			}else{
				d.classList.remove('h_auto');
				setH();
				arrow.classList.remove('srearrowd');
				arrow.classList.add('srearrowr');
			}
		});
	});
}

document.addEventListener('DOMContentLoaded',function(){
	bindResCounterToggle();
	setH();
});
