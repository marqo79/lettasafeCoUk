$(document).ready(function(){
	$('._menus').hide();
	let hoverTimeout;

	$('._menu_close_more').hover(
		function() {
			clearTimeout(hoverTimeout);
			$('#s'+$(this).attr('id')).stop(true,true).fadeIn(200);
		},
		function() {
			const submenu = $('#s'+$(this).attr('id'));
			hoverTimeout = setTimeout(function(){
				submenu.fadeOut(200);
			}, 400);
		}
	);

	$('._menus').hover(
		function(){ clearTimeout(hoverTimeout); },
		function(){ $(this).fadeOut(200); }
	);
});

