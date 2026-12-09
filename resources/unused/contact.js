$(document).ready(function(){
  $('#xzname').hide();
  $('#xyname').hide();
 
  $('#contactSend').click(function(){
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		//form_data.append('cmd', this.id);
		//form_data.append('returnURL', $(this).attr('data-returnurl'));
		sendAjaxAction(form_data);
 });

});  