/*general settings*/
var logenabled = true;
var pSign = '&#163;';
var datachange = false;
var dwidth = 1200;
var dheight = 800;
const path = $('#pathAdminSlash').val() || '/admin_new_new/';
window.generatedEditors = [];

$(document).ajaxSuccess(function (_event, response) {
	const data = response.responseJSON;
	if (data && data.sessionExpired === true && data.returnURL) {
		window.location.replace(data.returnURL);
	}
});
// inicjalizacja głównego edytora z content.php

document.addEventListener('DOMContentLoaded', function () {
	window.datachange = false;
	if (!(window.CKEDITOR && typeof CKEDITOR.replace === 'function')) return;

	function initEditor(ta) {
		if (!ta || !ta.matches('textarea.ckenable')) return;
		if (!ta.id) ta.id = 'cke_' + Date.now() + '_' + Math.random().toString(36).slice(2,8);
		if (CKEDITOR.instances[ta.id]) return;

		var flag = function () {
			window.datachange = true;
			if (typeof saveBtnEnable === 'function') saveBtnEnable();
		};

		var inst = CKEDITOR.replace(ta.id,{
			height: "100px",
			filebrowserImageBrowseUrl: (window.CKEDITOR_IMAGE_BROWSER_URL || ''),
			filebrowserWindowWidth: '1080',
			filebrowserWindowHeight: '800',
			filebrowserBrowseUrl: ''
		});

		inst.addCommand("addPDF",{exec:function(ed){ aPDF(ed.name); }});

		inst.ui.addButton('SuperButton',{label:"Add PDF",command:'addPDF',toolbar:'insert',icon:(window.CKEDITOR_ADMIN_SLASH||'')+'images/pdf.png'});
		inst.removeButtons = 'Image';

		['instanceReady', 'change', 'key', 'paste', 'afterCommandExec'].forEach(function (event) {
			inst.on(event, flag);
		});
	}

	document.querySelectorAll('textarea.ckenable').forEach(initEditor);

	new MutationObserver(function (mutations) {
		mutations.forEach(function (m) {
			m.addedNodes.forEach(function (n) {
				if (n.nodeType !== 1) return;
				if (n.matches && n.matches('textarea.ckenable')) initEditor(n);
				n.querySelectorAll && n.querySelectorAll('textarea.ckenable').forEach(initEditor);
			});
		});
	}).observe(document.body,{childList:true,subtree:true});
});

function logme(tolog) {
	if (logenabled) {
		//console.log(tolog);
	}
}
function saveBtnEnable() {
	//console.log('action7');
	if (datachange === true) {
		$('#saveData').removeClass("dn");
  $('#saveDataEmail').removeClass("dn");
	} else {
		$('#saveData').addClass("dn");
  $('#saveDataEmail').addClass("dn");
	}
}

function aPDF(editorId) {
	const url = window.CKEDITOR_PDF_BROWSER_URL || path + 'pdf_uploader.php';
	window.open(url + '?id=' + encodeURIComponent(editorId), 'Pdf_Browser', 'width=1080,height=800');
}

// wczytaj raz, NA ZEWNĄTRZ $(document).ready)
function showHideProgressOnAction(mode){
  let $el = $('#aiProgressOverlay');
  if(!$el.length){
    $el = $('<div id="aiProgressOverlay" class="progressdiv" style="display: none;"><img src="https://www.lettasafe.co.uk/admin_new_new/images/64x64.gif"></div>');
    $el.appendTo('body');
  }
  if(mode==='show'){ $el.show(); } else { $el.hide(); }
}
window.showHideProgressOnAction = showHideProgressOnAction;

// --- BEGIN: AI helpers ---
function aiClosest(el, sel){ while(el && el!==document && !el.matches(sel)) el = el.parentNode; return el && el.matches(sel) ? el : null; }
function aiFindTextarea(scopeBtn){
  var scopes = ['.editorCard','.editor-wrap','.card','.fieldset','form'];
  for (var i=0;i<scopes.length;i++){
    var wrap = aiClosest(scopeBtn, scopes[i]);
    if(!wrap) continue;
    var ta = wrap.querySelector('textarea.ckenable,textarea[data-editor],textarea[name="content"],textarea[id^="content"]');
    if(ta) return ta;
  }
  return document.querySelector('textarea.ckenable,textarea[name="content"],textarea[id^="content"]');
}
function aiGetEditorValue(ta){
  if(!ta) return '';
  var id = ta.id || null;
  try{
    if (window.CKEDITOR && id && CKEDITOR.instances && CKEDITOR.instances[id]) return (CKEDITOR.instances[id].getData()||'').trim();
    if (window.ClassicEditor && ta._ckeditorInstance) return (ta._ckeditorInstance.getData()||'').trim();
  }catch(_){}
  return (ta.value||'').trim();
}
async function aiPostJSON(url, payload){
  const r = await fetch(url, {method:'POST', headers:{'Content-Type':'application/json'}, body: JSON.stringify(payload)});
  if(!r.ok) throw new Error('HTTP '+r.status);
  return r.json();
}
function aiSetBusy(btn, busy){ if(btn){ btn.disabled = !!busy; btn.dataset.busy = busy ? '1' : '0'; } }
function aiWriteBack(ta, html){
  if(!ta) return;
  var id = ta.id || null;
  if (window.CKEDITOR && id && CKEDITOR.instances && CKEDITOR.instances[id]) { CKEDITOR.instances[id].setData(html); return; }
  if (window.ClassicEditor && ta._ckeditorInstance) { ta._ckeditorInstance.setData(html); return; }
  ta.value = html;
  try{ ta.dispatchEvent(new Event('input',{bubbles:true})); }catch(_){}
}
// --- END: AI helpers ---

// --- BEGIN: AI Correct This wiring ---
document.addEventListener('click', async function(e){
  var btn = e.target.closest('.bt_adminAICorrect, [data-action="ai-correct"]');
  if(!btn) return;
  e.preventDefault();
  var ta = aiFindTextarea(btn);
  var base = aiGetEditorValue(ta);
  // last resort fallback by id/name=content
  if(!base){
    var fb = document.querySelector('#content, textarea[name="content"]');
    if(fb) base = aiGetEditorValue(fb);
  }
  if(!base){ alert('No content to correct. Type or paste content first.'); return; }
  var scope = aiClosest(btn, '.editorCard,.editor-wrap,form') || document;
  var payload = { mode:'correct', base_text: base };
  // optionally include nearby fields if present
  ['name','meta_title','meta_description','prompt','lang','tone','audience','word_count'].forEach(function(k){
    var sel = {name:'input[name="name"],#name',meta_title:'input[name="meta_title"],#meta_title',meta_description:'textarea[name="meta_description"],#meta_description',prompt:'textarea[name="prompt"],#prompt,input[name="prompt"]',lang:'select[name="lang"],#lang,input[name="lang"]',tone:'select[name="tone"],#tone,input[name="tone"]',audience:'input[name="audience"],#audience',word_count:'input[name="word_count"],#word_count'}[k];
    var el = scope.querySelector(sel);
    if(el && (el.value||'').trim()!=='') payload[k] = (el.value||'').trim();
  });
  try{
    aiSetBusy(btn,true);
    var endpoint = btn.getAttribute('data-endpoint') || '/api/generateAI.php';
    var res = await aiPostJSON(endpoint, payload);
    if(res && (res.ok || res.text || res.title || res.result)){
      var out =
        (res.text) ||
        (res.result && (res.result.html || res.result.text)) ||
        '';
      aiWriteBack(ta, out);

      var title = (res.title || (res.result && res.result.title) || '').trim();
      if(!title && out){
        var m = out.match(/<h[1-3][^>]*>(.*?)<\/h[1-3]>/i);
        if(m) title = m[1].replace(/<[^>]*>/g,'').trim();
      }

      var card = aiClosest(btn, '.editorCard');
      if(card){
        var anyTa = card.querySelector('textarea.ckenable');
        var idxM  = (anyTa?.id||'').match(/(\d+)$/);
        var idx   = idxM ? idxM[1] : null;
        if(idx){
          const $titleInp = $(`input[name="name_${idx}"]`);
          const $mtInp    = $(`input[name="metaTitle_${idx}"]`);
          const $mdInp    = $(`input[name="metaDescription_${idx}"]`);
          if($titleInp.length && title){ $titleInp.val(title).trigger('input'); }
          $('#product').val(title).trigger('input');

          // meta opcjonalnie, jeśli backend je zwraca
          const mt = (res.meta_title || res.result?.meta_title || title || '').trim();
          const md = (res.meta_description || res.result?.meta_description || '').trim();
          if($mtInp.length) $mtInp.val(mt).trigger('input');
          if($mdInp.length) $mdInp.val(md).trigger('input');
        }
      }
    } else {
      console.error('AI error:', res); alert((res && res.error) || 'AI correction failed.');
    }
  }catch(err){
    console.error(err); alert('Network or server error while calling AI.');
  }finally{
    aiSetBusy(btn,false);
  }
});
// --- END: AI Correct This wiring ---




window.__receivePickedLink = function(url){
  try{
    input.value = url;
    input.dispatchEvent(new Event('input',{bubbles:true}));
    if (picker && !picker.closed) picker.close();
  }catch(e){}
};

// ➜ DODAJ TO:
window.setLink = function(url){
  if (typeof window.__receivePickedLink === 'function') {
    window.__receivePickedLink(url);
  }
};

window.addImageBlock = function(){
  const wrapper = document.getElementById('imageBlocksWrapper');
  if(!wrapper) return alert("Missing #imageBlocksWrapper!");

  const fieldId = wrapper.children.length + 1;

  const div = document.createElement('div');
  div.className = 'imagesWrapper';
  div.innerHTML = `
    <div class="itemBoxHeadDiv posRel">Image Box</div>
    <div class="closeX closeXcss-Wrapper" data-reload="">
      <div class="closeXcss" onclick="this.closest('.imagesWrapper').remove()"></div>
    </div>
    <div class="image-url-wrapper mB5px">
      <div class="img50">
        <img class="imgAI" id="imagesrc_${fieldId}" name="imagesrc_${fieldId}" src="${path.replace(/\/?$/, '/') }images/addImg.png">
      </div>
      <div>
       <input id="image_${fieldId}_input" type="text" name="image_${fieldId}" placeholder="Image URL" class="formInput font12 mB5px">
       <button type="button" class="bt_searchImgAI imgpick-icon " onclick="openImagePicker(document.getElementById('image_${fieldId}_input'))"></button>
      </div>
      <input type="text" name="alt_${fieldId}" placeholder="Alt text for img" class="formInput font12 mB5px">
    </div>
    <div class="image-url-wrapper mB5px">
     <input type="text" name="anchor_${fieldId}" placeholder="Linking word/phrase" class="formInput font12 mB5px">
     <div>
      <input type="url" name="url_${fieldId}" id="url_${fieldId}_input" placeholder="https://example.com" class="formInput font12 mB5px">
      <button type="button" class="bt_addLinkAI linkpick-icon" onclick="openLinkPicker(document.getElementById('url_${fieldId}_input'))"></button>
     </div>
    </div> 
    
  `;

  wrapper.appendChild(div);

  // live podmiana <img> kiedy user wpisuje URL
  const input = div.querySelector(`#image_${fieldId}_input`);
  const img   = div.querySelector(`#imagesrc_${fieldId}`);
  input.addEventListener('input', () => {
    const base = path.replace(/\/?$/, '/');
    img.src = input.value || `${base}images/addImg.png`;
  });

  // odśwież sortable po dodaniu
  if (typeof jQuery !== 'undefined' && typeof jQuery.fn.sortable === 'function') {
    jQuery('#imageBlocksWrapper').sortable('refresh');
  }
};
function openLinkPicker(target){
  // target może być INPUT-em albo przyciskiem obok
  let input=null;
  if(target.tagName==='INPUT'){ input=target; }
  else{ input=target.parentElement?.querySelector('input[name^="url_"]'); }
  if(!input){ alert('Nie znaleziono pola URL dla linku.'); return; }

  const picker=window.open('/admin_new_new/link_browserAI.php','LinkPicker','width=1000,height=700,scrollbars=yes');

  // globalny callback wołany z pickera
  window.__receivePickedLink=function(url){
    try{
      input.value=url;
      input.dispatchEvent(new Event('input',{bubbles:true}));
      if(picker && !picker.closed) picker.close();
    }catch(e){}
  };
};

function applyDataSetIdVisibility(ctx){
  const list = [ctx, ...ctx.querySelectorAll('div[data-setid]')];
  list.forEach(el=>{
    if(!(el instanceof Element)) return;
    if(!el.matches('div[data-setid]')) return;
    $(el).hide();
    if(el.id === el.getAttribute('data-setid')) $(el).show();
  });
}


function openImagePicker(btn) {
  // złap kontener jednego bloku
  const box = btn.closest('.image-url-wrapper') || btn.parentElement;
  const input = box?.querySelector('input[name^="image_"]');
  const img   = box?.querySelector('img[id^="imagesrc_"]');

  const picker = window.open(
    '/admin_new_new/image_uploader.php?mode=pick',
    'ImagePicker',
    'width=900,height=600,scrollbars=yes'
  );

  // globalny callback wołany z okna pickera
  window.__receivePickedImage = function (url) {
    if (input) input.value = url;
    if (img)   img.src = url || (typeof path !== "undefined" ? `${path}images/addImg.png` : img.src);
    try { picker.close(); } catch (e) {}
  };
}
window.addImageBlock = function(){
  const wrapper = document.getElementById('imageBlocksWrapper');
  if(!wrapper) return alert("Missing #imageBlocksWrapper!");

  const fieldId = wrapper.children.length + 1;

  const div = document.createElement('div');
  div.className = 'imagesWrapper';
  div.innerHTML = `
    <div class="itemBoxHeadDiv posRel">Image Box</div>
    <div class="closeX closeXcss-Wrapper" data-reload="">
      <div class="closeXcss" onclick="this.closest('.imagesWrapper').remove()"></div>
    </div>
    <div class="image-url-wrapper mB5px">
      <div class="img50">
        <img class="imgAI" id="imagesrc_${fieldId}" name="imagesrc_${fieldId}" src="${path.replace(/\/?$/, '/') }images/addImg.png">
      </div>
      <div>
       <input id="image_${fieldId}_input" type="text" name="image_${fieldId}" placeholder="Image URL" class="formInput font12 mB5px">
       <button type="button" class="bt_searchImgAI imgpick-icon " onclick="openImagePicker(document.getElementById('image_${fieldId}_input'))"></button>
      </div>
      <input type="text" name="alt_${fieldId}" placeholder="Alt text for img" class="formInput font12 mB5px">
    </div>
    <div class="image-url-wrapper mB5px">
     <input type="text" name="anchor_${fieldId}" placeholder="Linking word/phrase" class="formInput font12 mB5px">
     <div>
      <input type="url" name="url_${fieldId}" id="url_${fieldId}_input" placeholder="https://example.com" class="formInput font12 mB5px">
      <button type="button" class="bt_addLinkAI linkpick-icon" onclick="openLinkPicker(document.getElementById('url_${fieldId}_input'))"></button>
     </div>
    </div> 
    
  `;

  wrapper.appendChild(div);

  // live podmiana <img> kiedy user wpisuje URL
  const input = div.querySelector(`#image_${fieldId}_input`);
  const img   = div.querySelector(`#imagesrc_${fieldId}`);
  input.addEventListener('input', () => {
    const base = path.replace(/\/?$/, '/');
    img.src = input.value || `${base}images/addImg.png`;
  });

  // odśwież sortable po dodaniu
  if (typeof jQuery !== 'undefined' && typeof jQuery.fn.sortable === 'function') {
    jQuery('#imageBlocksWrapper').sortable('refresh');
  }
};



window.prefillAIModal = function(rq){
  if(!rq) return;
  if (rq.type !== undefined)             $('#type').val(rq.type);
  if (rq.word_count !== undefined)       $('#word_count').val(rq.word_count);
  if (rq.product !== undefined)          $('#product').val(rq.product);
  if (rq.features !== undefined)         $('#features').val(rq.features);
  if (rq.audience !== undefined)         $('#audience').val(rq.audience);
  if (rq.tone !== undefined)             $('#tone').val(rq.tone);
  if (rq.meta_title !== undefined)       $('#meta_title').val(rq.meta_title);
  if (rq.meta_description !== undefined) $('#meta_description').val(rq.meta_description);
  if (rq.title !== undefined && !rq.product) $('#product').val(rq.title);
};
window.generateAITextFromModal = async function () {
  try {
    // 1-szy klik w przycisk edytora (poza modalem) — tylko zapamiętaj kontekst i pokaż modal
    if (!$('#aiModal').is(':visible')) {
      const firstClickMode = (this && this.dataset && this.dataset.mode) ? this.dataset.mode : 'new';
      const targetContener = (this && this.dataset && this.dataset.contener)
        ? this.dataset.contener
        : ($(this).closest('.contentEditors').data('contener') || null);

      // zapamiętaj w #aiModal
      $('#aiModal').data('mode', firstClickMode);
      $('#aiModal').data('contener', targetContener);

      // dla refine zapamiętaj ID aktywnego edytora w tej karcie
      if (firstClickMode === 'refine') {
        const taId = $(this).closest('.editorCard').find('textarea.ckenable').attr('id') || null;
        window.currentEditorId = taId;
      } else {
        window.currentEditorId = null;
      }

      $('#aiModal').css('display','block');
      return; // nic nie generujemy na 1-szy klik
    }

    // klik w guzik WEWNĄTRZ modala → generacja
    const mode = (this?.dataset?.mode) || ($('#aiModal').data('mode')) || 'new';
    const targetContener = this?.dataset?.contener || $('#aiModal').data('contener') || null;
    showHideProgressOnAction('show');

    const data = {
      type: $('#type').val(),
      word_count: $('#word_count').val(),
      product: $('#product').val(),
      features: $('#features').val(),
      audience: $('#audience').val(),
      tone: $('#tone').val(),
      meta_title: $('#meta_title').val(),
      meta_description: $('#meta_description').val(),
      images: [],
      return_request: true,
      origin: targetContener
    };


    // kolejność obrazków (nowe + stare)
    let seq = 1;
    $('#imageBlocksWrapper .imagesWrapper').each(function () {
      const url    = ($(this).find('input[name^="image_"]').val()  || '').trim();
      const alt    = ($(this).find('input[name^="alt_"]').val()    || '').trim();
      const link   = ($(this).find('input[name^="url_"]').val()    || '').trim();
      const anchor = ($(this).find('input[name^="anchor_"]').val() || '').trim();
      if (url || alt || link || anchor) data.images.push({ url, description: alt, link, anchor, seq: seq++ });
    });
    $('#imageBlocks .image-block').each(function () {
      const url = ($(this).find('input[name$="[url]"]').val() || '').trim();
      const description = ($(this).find('input[name$="[description]"]').val() || '').trim();
      const link = ($(this).find('input[name$="[link]"]').val() || '').trim();
      if (url || description || link) data.images.push({ url, description, link, anchor: '', seq: seq++ });
    });

    if (mode === 'refine' && window.currentEditorId) {
      data.base_text = (window.CKEDITOR && CKEDITOR.instances[window.currentEditorId])
        ? CKEDITOR.instances[window.currentEditorId].getData()
        : ($('#' + window.currentEditorId).val() || '');
      data.mode = 'refine';
    } else {
      data.base_text = '';
      data.mode = 'new';
    }

    const path = $('#pathAdminSlash').val() || '/admin_new_new/';
    const resp = await fetch(path + 'generateAI.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json' },
      body: JSON.stringify(data)
    });
    const result = await resp.json();

    // zapamiętaj request do ewentualnego prefillu
    window.lastAIRequest = (result && result.request) ? result.request : data;
    if ($('#aiModal').is(':visible') && typeof window.prefillAIModal === 'function') {
      window.prefillAIModal(window.lastAIRequest);
    }

    // nadpisz pola modala wartościami z requestu (jeśli wróciły z backendu)
    if (result && result.request) {
      const rq = result.request;
      if (rq.type !== undefined)             $('#type').val(rq.type);
      if (rq.word_count !== undefined)       $('#word_count').val(rq.word_count);
      if (rq.product !== undefined)          $('#product').val(rq.product);
      if (rq.features !== undefined)         $('#features').val(rq.features);
      if (rq.audience !== undefined)         $('#audience').val(rq.audience);
      if (rq.tone !== undefined)             $('#tone').val(rq.tone);
      if (rq.meta_title !== undefined)       $('#meta_title').val(rq.meta_title);
      if (rq.meta_description !== undefined) $('#meta_description').val(rq.meta_description);
    }

    //const text = result?.text || '';
    let text = result?.text || '';
    // usuń tytuł <h1>-<h3> z początku
    text = text.replace(/^<h[1-3][^>]*>.*?<\/h[1-3]>/i, '').trim();

    // >>> kluczowe: znajdź właściwy kontener
    //const targetContener = this?.dataset?.contener || $('#aiModal').data('contener') || null;

    // stwórz nowy edytor w wybranym kontenerze
    const newId = (window.addEditor && typeof window.addEditor === 'function') ? window.addEditor(targetContener) : null;
    if (!newId) { $('#aiModal').css('display', 'none'); showHideProgressOnAction('hide'); return; }

    if (window.CKEDITOR && CKEDITOR.instances && CKEDITOR.instances[newId]) {
      CKEDITOR.instances[newId].setData(text);
    } else {
      setTimeout(() => {
        if (window.CKEDITOR && CKEDITOR.instances && CKEDITOR.instances[newId]) {
          CKEDITOR.instances[newId].setData(text);
        } else {
          $('#' + newId).val(text);
        }
      }, 50);
    }

    // autofill meta/title z wyniku
    function stripTags(s){ return (s||'').replace(/<[^>]*>/g,'').trim(); }
    function deriveTitleFrom(html){
      const m = html.match(/<h[1-3][^>]*>(.*?)<\/h[1-3]>/i);
      return m ? stripTags(m[1]) : '';
    }
    const userTitle = (data.product || '').trim();
    const userMT    = (data.meta_title || '').trim();
    const userMD    = (data.meta_description || '').trim();
    const resTitle  = (result.title || '').trim();
    const resMT     = (result.meta_title || '').trim();
    const resMD     = (result.meta_description || '').trim();
    const htmlHeading = deriveTitleFrom(text);
    const finalTitle  = userTitle || resTitle || htmlHeading || '';
    const finalMT     = userMT    || resMT    || finalTitle;
    const finalMD     = userMD    || resMD    || '';

    const idxMatch = (newId.match(/(\d+)$/) || []);
    const idx = idxMatch.length ? idxMatch[1] : null;
    if (idx) {
      const $titleInp = $(`input[name="name_${idx}"]`);
      const $mtInp = $(`input[name="metaTitle_${idx}"]`);
      const $mdInp    = $(`input[name="metaDescription_${idx}"]`);
      if ($titleInp.length) $titleInp.val(finalTitle);
      if ($mtInp.length)    $mtInp.val(finalMT);
      if ($mdInp.length)    $mdInp.val(finalMD);
      $('#product').val(finalTitle).trigger('input');
    }

    $('#aiModal').css('display','none');
    showHideProgressOnAction('hide');
  } catch (e) {
    console.error(e);
    showHideProgressOnAction('hide');
    alert('Generation failed.');
  }
};


$(document).ready(function () {
 window.addEditor = addEditor;

/*$('.menusleftc').on('click', '.toggle-arrow ,.arrow-icon', function () {
  var submenuId = $(this).data('toggle');
  $('#' + submenuId).toggle();
  $(this).find('.arrow-icon').toggleClass('open');
});*/



$(document).on('click', '.contentEditors .editorCard:last-child .bt_adminGenerate', function (e) {
  e.preventDefault();
  const mode = this.dataset.mode || 'new';
  const contener = this.dataset.contener || $(this).closest('.contentEditors').data('contener') || null;

  $('#aiModal').data('mode', mode).data('contener', contener);

  if (mode === 'refine') {
    const taId = $(this).closest('.editorCard').find('textarea.ckenable').attr('id') || null;
    window.currentEditorId = taId;         // ← to zapewnia base_text z istniejącego edytora
  } else {
    window.currentEditorId = null;
  }
  $('#aiModal').css('display','block');
});

function addEditor(txtarname){
  const container = document.querySelector(`.contentEditors[data-contener="${txtarname}"]`);
  if(!container) return null;

  const idx = container.querySelectorAll('textarea.ckenable').length + 1;

  const card = document.createElement('div');
  card.className = 'editorCard';

  const btnBar = document.createElement('div');
  btnBar.className = 'editorBtnBar';

  const radioWrap = document.createElement('label');
  radioWrap.className = 'editorSelectWrap';
  const radio = document.createElement('input');
  radio.type = 'radio';
  radio.name = 'selectedAI' + txtarname;
  radio.value = idx;
  radioWrap.appendChild(radio);
  radioWrap.appendChild(document.createTextNode(' Select this Text'));

  const btnNew = document.createElement('button');
  btnNew.type = 'button';
  btnNew.className = 'bt_adminGenerate bt_onlast ' + txtarname;
  btnNew.textContent = 'AI Generate NEW';
  btnNew.dataset.mode = 'new';
  btnNew.dataset.contener = txtarname;

  const btnRefine = document.createElement('button');
  btnRefine.type = 'button';
  btnRefine.className = 'bt_adminGenerate ' + txtarname;
  btnRefine.textContent = 'AI Improve This';
  btnRefine.dataset.mode = 'refine';
  btnRefine.dataset.contener = txtarname;

  btnBar.appendChild(radioWrap);
  btnBar.appendChild(btnNew);
  btnBar.appendChild(btnRefine);

  const closeWrap = document.createElement('div');
  closeWrap.className = 'closeX closeXcss-Wrapper';
  closeWrap.dataset.reload = '';
  const closeBtn = document.createElement('div');
  closeBtn.className = 'closeXcss';
  closeWrap.appendChild(closeBtn);

  card.appendChild(btnBar);
  card.insertAdjacentHTML("beforeend", `
    
  `);
  card.appendChild(closeWrap);

  const meta = document.createElement('div');
  meta.className = 'itemBox flexbasis50proc metaBlock aicont';
  meta.setAttribute('data-idx', idx);
  meta.innerHTML = `
    <div class="formInputDiv txA_c diflex pc_c selSrc dnn">
      <div class="label txA_r ac_c">Content Source:</div>
      <label>
        <input class="chbradio srcSelector" type="radio" name="${txtarname}Src_${idx}" value="EDITOR" data-set="EDITOR" checked>EDITOR
      </label>
      <label>
        <input class="chbradio srcSelector" type="radio" name="${txtarname}Src_${idx}" value="SNIPPET" data-set="EDITOR">SNIPPET
      </label>
    </div>  
    <div id="${txtarname}Src_SNIPPET_1" class="formInputDiv selSrc"  data-setid="${txtarname}Src_SNIPPET">
     <label for="${txtarname}Snippet_${idx}" class="label txA_r">Snippet :</label>
     <input id="${txtarname}Snippet_${idx}" name="${txtarname}Snippet_${idx}" class="formInput font15 w350 getSippetList" data-snippet="${txtarname}Snippet_${idx}" type="text" value="" readonly>
     <div id="${txtarname}Snippet_List_${idx}" class="multilist txA_l" style="display: none;"></div>
     <div id="${txtarname}Snippet_ShowList_${idx}" class="stogglearrowProdOn arrowListS" data-snippet="${txtarname}Snippet_${idx}"></div>
     <div class="sbtn">
      <div id="${txtarname}Snippet_PrevSnippet_${idx}" class="bt_preview" data-tooltiptop="Preview Snippet" data-snippet="${txtarname}Snippet_${idx}"></div>
     </div>
     <div class="snippetDiv dn" id="${txtarname}Snippet_ContentPreview_${idx}"></div>
    </div> 
    <div class="formInputDiv diflex">
      <div class="label dib txA_l w150 aifields">Title:</div>
      <input name="name_${idx}" autocomplete="off" class="formInput font15" type="text" value="">
    </div>
    <div class="formInputDiv diflex">
      <div class="label dib txA_l w150 aifields">Meta Title:</div>
      <input name="metaTitle_${idx}" id="metaTitle_${idx}" class="formInput font12" type="text" value="">
    </div>
    <div class="formInputDiv diflex">
      <div class="label dib txA_l w150 aifields">Meta Description:</div>
      <input name="metaDescription_${idx}" id="metaDescription_${idx}" class="formInput font12" type="text" value="">
    </div>`;
  card.appendChild(meta);

  const ta = document.createElement('textarea');
  ta.id = txtarname + '_' + idx;
  ta.name = txtarname + 'Editor_' + idx;
  ta.rows = 50;
  ta.style.width = '800px';
  ta.setAttribute('mce_editable','true');
  ta.classList.add('ckenable');
  card.appendChild(ta);

  container.appendChild(card);
  applyDataSetIdVisibility(card);
  closeBtn.addEventListener('click', function(e){
    e.preventDefault();
    if(confirm('Remove this editor?')){
      if (window.CKEDITOR && CKEDITOR.instances[ta.id]) {
        CKEDITOR.instances[ta.id].destroy(true);
      }
      card.remove();
    }
  });

  btnNew.addEventListener('click', function(e){
    e.preventDefault();
    window.currentEditorId = null;
    $('#aiModal').data('mode','new').css('display','block');
  });
  btnRefine.addEventListener('click', function(e){
    e.preventDefault();
    window.currentEditorId = ta.id;
    $('#aiModal').data('mode','refine').css('display','block');
  });

  // Natychmiastowa inicjalizacja CKEditor + hooki datachange
  function initCK(id){
    if (!window.CKEDITOR || typeof CKEDITOR.replace !== 'function') return null;
    if (CKEDITOR.instances[id]) return CKEDITOR.instances[id];

    const inst = CKEDITOR.replace(id);

    const flag = function(src){
      window.datachange = true;
      try { console.log('datachange=true', {editor: id, src}); } catch(_){}
      if (typeof window.saveBtnEnable === 'function') saveBtnEnable();
    };

    inst.on('instanceReady', function(){ flag('ready'); });
    inst.on('change',        function(){ flag('change'); });
    inst.on('key',           function(){ flag('key'); });
    inst.on('paste',         function(){ flag('paste'); });
    inst.on('afterCommandExec', function(){ flag('cmd'); });

    return inst;
  }

  // jeśli CKEditor jeszcze się nie załadował, spróbuj ponownie za chwilę
  (function tryInit(retries=10){
    const ok = initCK(ta.id);
    if (!ok && retries > 0) setTimeout(() => tryInit(retries-1), 100);
  })();

  return ta.id;
}

 
	let priceOrderTotalInit = parseFloat($('#priceOrderTotalInit').val()) || 0;

 function updateTotal() {
  let base = parseFloat($('#productPrice').val()) || 0;
  let customTotal = 0;

  // wszystkie pola orderxf[...] z indeksem [0]
  $('input[name^="orderxf"][name$="[0]"]').each(function () {
   let val = parseFloat($(this).val().replace(',', '.'));
   if (!isNaN(val)) {
    customTotal += val;
   }
  });

  let finalTotal = (base + customTotal).toFixed(2);

  $('#priceTotal').val(finalTotal);
  $('#priceTotal2').text(finalTotal);
 }

 $(document).on('input', 'input[name^="orderxf"][name$="[0]"]', updateTotal);

 $('.toggle-label').css('cursor', 'pointer').on('click', function() {
  const submenuId = $(this).data('toggle');
  const $submenu = $('#' + submenuId);
  const $arrow = $(this).find('.arrow-icon');

  if ($submenu.length) {
   if ($submenu.is(':visible')) {
    $submenu.slideUp(200);
    $arrow.html('&#x25BA;'); // ►
   } else {
    $submenu.slideDown(200);
    $arrow.html('&#x25BC;'); // ▼
   }
  }
 });

	function toggleProcDateDiv() {
		let selectedVal = $('input[name=process]:checked').val();
		if (selectedVal === 'Y') {
		const now = new Date();
		const year = now.getFullYear();
		const month = String(now.getMonth() + 1).padStart(2, '0');
		const day = String(now.getDate()).padStart(2, '0');
		const hours = String(now.getHours()).padStart(2, '0');
		const minutes = String(now.getMinutes()).padStart(2, '0');
		const fullDateTime = `${year}-${month}-${day} ${hours}:${minutes}`;   
   $('input[name="procDate"]').val(fullDateTime);
			$('#procDateDiv').show();
		} else {
			$('#procDateDiv').hide();
		}
	}
	toggleProcDateDiv();
	$('input[name=process]').on('change', toggleProcDateDiv);

 $('[id^=xfimgupload_xf_]').on('click', function() {
  var idel=$(this).get(0).id;
  var restparts = idel.split('xfimgupload_xf_').filter(Boolean);
  var myForm = $('#actionForm')[0];
  var img_maxsize = $('#imageMaxSize'+restparts[0]).val();
  var img_ratio = $('#imageResizeRatio'+restparts[0]).val();
  var img_xfid = $('#pidxf'+restparts[0]).val();
  var fileUploadSettingId = $('#fileUploadSettingId'+restparts[0]).val();
  var file_data = $('#xfFile_xf_'+restparts[0]).prop('files')[0];   
  var form_data = new FormData(myForm);
  form_data.append('pidxf', img_xfid);
  form_data.append('maxSizeImagepx', img_maxsize);
  form_data.append('maxSizeImageRatio', img_ratio);
  form_data.append('fileNamePrefix', $('#fileNamePrefixXF').val()+restparts[0]);
  form_data.append('fileUploadSettingId', fileUploadSettingId);
  form_data.append('returnURL', $(location).attr('href'));    
  form_data.append('cmd', 'xfupload');    
  $('#actionForm').attr('action', $('#pathAdminSlash').val()+'uploadDeleteImage.php');
  form_data.append('file', file_data);
  $.ajax({
   url: $('#actionForm').attr('action'), // <-- point to server-side PHP script 
   cache: false,contentType: false,processData: false,data: form_data,type: 'post',enctype: 'multipart/form-data',dataType: 'JSON',
   success: function(data){
    logme(data); // <-- display response from the PHP script, if any
    $('#xfFile_xf_'+restparts[0]).val('');
    $('#imgProdHint'+data['pidxf']).attr("src", data['imgPath']);
    $('#previewimgProdHint'+data['pidxf']).attr("src", data['imgPath']);
    $('#imageProduct'+data['pidxf']).val(data['imgName']);
    $('#hintimage'+data['pidxf']+'P').removeAttr("disabled");
    $('.xfImageWrapper'+data['pidxf']).hide();
    $('.fileFCustom').css("display","flex");
    $('.fileChosen').css("display","none");
    $('#delXFProdImage'+data['pidxf']).removeClass("dn");
    logme('s');
   },
   error: function(data)
    {logme(data); }
   });    
 });

	$('input[data-set]').each(function () {
		if($(this).val()===$(this).attr('data-set')){$(this).prop('checked',true);}
	}); 

	$('div[data-setid]').each(function () {
		$(this).hide();
		if($(this).get(0).id===$(this).attr('data-setid')){$(this).show();}
	}); 

 $('#bulkSelection').hide();
	
 $('[id^=imagesWrapper_][id$=_0]').hide();
 
 $('[id^=imagesWrapper_]').each(function () {
  if ($(this).attr("data-id") !== '' && $(this).attr("data-mode") === 'single') {
   $(this).show();
  }  
 });

	var basePrice = parseFloat($('#basePriceDisplay').val());
	$('.subProdMenu .paddedMenu').removeClass("pmenuActive");
	$('.pm').hide();
	w = 20;
	$(this).find(".paddedMenu").addClass("pmenuActive");
	$('#prodPriceDisplay').html('<span class="pDetailsPricePound">' + pSign + '</span>' + parseFloat(basePrice).toFixed(2));
	$('[id^=xfd_]').removeClass("db");
	idFirst = $('#firstXFG').val();
	$('#xfd_' + idFirst).addClass("db");
	/*general settings end*/

	/*tabs*/
	$('.artTabLinks,.artTabLinksProd').click(function () {
		$('.artTabLinks,.artTabLinksProd').removeClass("tb_active");
		$(this).addClass("tb_active");
	});
	/*tabs end*/

	var delivered = $('input[name="delivered"]').val();
	if (delivered === 'Y') {
		$('#delDateDiv').show();
	} else {
		$('#delDateDiv').hide();
	}
 
	function toggleDelDateDiv() {
		let selectedVal = $('input[name=delivered]:checked').val();
		if (selectedVal === 'Y') {
		const now = new Date();
		const year = now.getFullYear();
		const month = String(now.getMonth() + 1).padStart(2, '0');
		const day = String(now.getDate()).padStart(2, '0');
		const hours = String(now.getHours()).padStart(2, '0');
		const minutes = String(now.getMinutes()).padStart(2, '0');
		const fullDateTime = `${year}-${month}-${day} ${hours}:${minutes}`;   
   $('input[name="delDate"]').val(fullDateTime);
			$('#delDateDiv').show();
		} else {
			$('#delDateDiv').hide();
		}
	}
	toggleDelDateDiv();
	$('input[name=delivered]').on('change', toggleDelDateDiv);

	$('input[type="button"][value="Back"]').on("click", function (e) {
		backbt = $('input[type="button"][value="Back"]');
		if (datachange) {
			showMessageAlert({closeStatus:'hide',dataReloadURL:'',notifHeader:'Confirm please',notifMessage:'Do you want to SAVE all changes?'},'YN');		
			e.preventDefault();
			$('#bttnY').click(function () {
				$('#message').hide();
				$('#saveData').click();
			});
			$('#bttnN').click(function () {
				$('#message').hide();
				backbt.attr('onClick', "window.location.replace('" + backbt.attr("data-onclick") + "')");
				backbt.unbind(e.type);
				backbt.unbind(e.type);
				backbt.click();
			});
		} else
		{
			window.location.replace(backbt.attr("data-onclick"));
		}
	});

	$(document).mouseup(function (e)
	{
		var container = $('.actionbox');
		if (!container.is(e.target) && container.has(e.target).length === 0) {container.hide();}
	});

	var delay = 1000;
	var setTimeoutConst;
	$('.actionbox').hover(function () {
		clearTimeout(setTimeoutConst);
	},
	function () {
		//$('#qview').addClass("qviewOpen boxWhiteShadow");
		setTimeoutConst = setTimeout(function () {
			$('.actionbox').hide();
		}, delay);
	}
	);

 /*$('#aiGenerateTextBtn').click(function () {
		var myForm = $('#actionForm')[0];		
		var form_data = new FormData(myForm);
  form_data.append('cmd', 'generateAI');
		sendAjaxAction(form_data);
  //enable form
	});*/
 

	$('[id^=sendQReply]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('sendQReply').filter(Boolean);
  const url = window.location.href;
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		//form_data.append('uniqueID', restparts[0]);
		form_data.set('cmd', 'questionReply');
  form_data.set('returnURL', url);
  
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		sendAjaxAction(form_data);
	}); 
 
	$('[id^=convertAnswered]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('convertAnswered').filter(Boolean);
  const url = window.location.href;
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		//form_data.append('uniqueID', restparts[0]);
		form_data.set('cmd', 'convertAnswered');
  form_data.set('returnURL', url);
  
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		sendAjaxAction(form_data);
	});  
 
 $('#requestIP,#verifyIP,#login').click(function () {
  var idClicked=this.id;
		var myForm = $('#actionForm')[0];		
		var form_data = new FormData(myForm);
  form_data.append('cmd', idClicked);
		sendAjaxAction(form_data);
  //enable form
  $('#codeformcontainer').removeClass('dn');
	});
 
 
	$('[id^=saction_]').click(function () {
		$(this).find('.sactionbox').show();
	});

	$('[id^=action_]').click(function () {
		$(this).find('.actionbox').show();
	});

	$('input[name="user_entry"]').change(function () {
		if ($('input[name="user_entry"]:checked').val() === "Y")
		{
			$('#restSettings').show();
		} else
		{
			$('#restSettings').hide();
		}
	});
 
 function hideConfirmButtons(){
  $("#message .notifButtons").css("display","none");
 }

 

	function sendAjaxAction(form_data)
	{
  hideConfirmButtons();
		$.ajax({
			url: $('#actionForm').attr('action'), // <-- point to server-side PHP script
			cache: false, contentType: false, processData: false, data: form_data, type: 'post', dataType: 'JSON',
			success: function (data) {
    console.log(data);
				if (data['reload'] === 'Y')
				{
					if (data['returnURL'].length > 0) {
						window.location.replace(data['returnURL']);
					}
				} 
				else
				{
					if (data['removerecordsIDs'].length > 0)
					{
						$.each(data['removerecordsIDs'], function (index, val) {
							$("#" + val).remove();
						});
					}
					showMessageAlert(data);
     $('.errorBorderRed').removeClass("errorBorderRed");
					$.each(data['firldsRed'], function (index, val) {
						$("#" + val).parent().addClass("errorBorderRed");
					});					

				}
			}
		});
	}

	function showMessageAlert(datares,mode="")
	{
		if (datares['closeStatus'] === 'hide') {
			$("#message .closeX").hide();
		}		
		//$("#message .closeX").attr('data-reload-url',datares['dataReloadURL']);
		$("#message .notifHeader").html(datares['notifHeader']);
		$("#message .notifMessage").html(datares['notifMessage']);
		if(mode==='YN'){$("#message .notifButtons").css("display", "inline-flex");}
		$('#message').show();
	}


	$('#uploadCSVproducts, #uploadCSVxtrafields').click(function () {
		var idel = $(this).get(0).id;
		$('.csvUploadWraper').show();

	});

	$('[id^=ssh]:not([id$=_0])').addClass('dnn');

	$('.upsellArrowS').click(function () {
		var id = $(this).attr('data-ssh');
		//console.log(id);
		if ($('#' + id).hasClass('dnn'))
		{
			$('#' + id).removeClass('dnn');
			$(this).removeClass('upsellArrowOff').addClass('upsellArrowOn');
		} else
		{
			$('#' + id).addClass('dnn');
			$(this).removeClass('upsellArrowOn').addClass('upsellArrowOff');
		}
	});


	$('[id^=fileFCustomImg]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('fileFCustomImg').filter(Boolean);
		$('[class^=xfImageWrapper]').hide();
		$('.xfImageWrapper' + restparts[0]).show();
		//$('#itemselector'+restparts[0]).sortable('cancel');
		//console.log('179 '+restparts);
	});

	$('[id^=xfFile]').change(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('_').filter(Boolean);
		//console.log(restparts);
		var diffsel = restparts[1];
		var dpid = restparts[2];
		var dupsellid = restparts[3];
		var dxfid = restparts[4];
		$('#fileN_' + diffsel + '_' + dpid + '_' + dupsellid + '_' + dxfid).val($(this).get(0).files.item(0).name);
		$('#fileChosen_' + diffsel + '_' + dpid + '_' + dupsellid + '_' + dxfid).css("display", "flex");
		$('#fileFCustom_' + diffsel + '_' + dpid + '_' + dupsellid + '_' + dxfid).css("display", "none");
		//$('#errorMsg').html('');
	});


	$('.closeXF').click(function ()
	{
		$(this).parent().hide();
		$('[id^=file]').val('');
	});

	function updateImgsToSave(diffsel)
	{
		if (diffsel !== 'img' && diffsel !== 'boximg') {
			var imgs = $('[id^=srcHolderFileName_' + diffsel + '_]:not([id^=srcHolderFileName_' + diffsel + '_0])').map(function () {
				return $(this).text() ? $(this).text() : null;
			}).get().join(",");
			if (diffsel === 'prod') {
				$('#imagesSave').val(imgs);
			}
		} 
	}

	$('[id^=srcImageHolder_]').trigger('load');
	$('#srcImageHolder0').trigger('load');

	$('[id^=srcImageHolder_]').on('load', function () {
		//$('#srcImageHolder0').on('load', function() {
		var idel = $(this).get(0).id;
		var restparts = idel.split('_').filter(Boolean);
		var diffsel = restparts[1];
		var diffid = restparts[1];
		updateImgsToSave(diffsel);
		//if(diffsel==='prod'){updateImgsToSave(diffsel);}
		$('#fileFCustom_' + diffsel).css("display", "flex");
		$('#fileChosen_' + diffsel).css("display", "none");
		if ($('#imagesWrapper_' + diffsel + '_0').attr("data-id") !== '' && $('#imagesWrapper_' + diffsel + '_0').attr("data-mode") === 'single') {
			$('#imagesWrapper_' + diffsel + '_0').show();
		}
	});

	$('[id^=delXFProdImage]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('delXFProdImage').filter(Boolean);
		var restparts2 = restparts[0].split('_').filter(Boolean);
		idXF = restparts2[0];
		idProd = restparts2[1];
		img_xfid = restparts[0];
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		form_data.append('pidxf', img_xfid);
		form_data.append('delImageName', $.trim($('#imageProduct' + img_xfid).val()));
		form_data.append('keepImageName', "");
  form_data.append('diffsel',diffsel);
		//form_data.append('keepImageName', $.trim($('#existImgName'+restparts).val()));
		form_data.append('cmd', 'deleteXFImage');
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + 'uploadDeleteImage.php');
		showMessageAlert({closeStatus:'hide',dataReloadURL:'',notifHeader:'Confirm please',notifMessage:'Do you really want to Delete it?'},'YN');
		$('#bttnY').click(function () {
			$('#message').hide();
			$.ajax({
				url: $('#actionForm').attr('action'),
				cache: false, contentType: false, processData: false, data: form_data, type: 'post', dataType: 'JSON',
				success: function (data) {
					//logme(data);
					//logme(data['imgName'].length);
					$('#file').val('');
					$('#hintimage' + data['pidxf'] + 'N').prop('checked', true);
					$('#imageProduct' + data['pidxf']).val('');
					$('#imgProdHint' + data['pidxf']).attr("src", data['imgPath']);
					$('#previewimgProdHint' + data['pidxf']).attr("src", data['imgPath']);
					$('#newImgName' + data['pidxf']).val('').trigger("change");
					$('#existImgName' + data['pidxf']).val('');
					$('#delXFProdImage' + data['pidxf']).addClass("dn");
				},
				error: function (data) {
					logme(data);
				}
			});
		});
		$('#bttnN').click(function () {
			$('#message').hide();
		});
	});

 $('[id^=old_parcelT_]').click(function(){
  var idel=$(this).get(0).id;
  var restparts = idel.split('old_parcelT_').filter(Boolean);
		$('#old_parcelT_'+restparts).hide();
		$('#editparcelT_'+restparts).hide();
		$('#parcelT_'+restparts).css("border","2px solid #00cc00");
		$('#parcelT_'+restparts).show();
		$('#saveparcelT_'+restparts).show();
	});

 $('[id^=editparcelT_]').click(function(){
  var idel=$(this).get(0).id;
  var restparts = idel.split('editparcelT_').filter(Boolean);
		$('#old_parcelT_'+restparts).hide();
		$('#editparcelT_'+restparts).hide();
		$('#parcelT_'+restparts).css("border","2px solid #00cc00");
		$('#parcelT_'+restparts).show();
		$('#saveparcelT_'+restparts).show();
	});
	
	$('[id^=saveparcelT_]').click(function(){
		var idel=$(this).get(0).id;
  var restparts = idel.split('saveparcelT_').filter(Boolean);
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		var myForm = $('#actionForm')[0];		
		var form_data = new FormData(myForm);
		form_data.append('old_parcelType', $('#old_parcelT_'+restparts).val());
		form_data.append('parcelType', $('#parcelT_'+restparts).val());
		form_data.append('cmd', 'saveItem');
		form_data.append('uniqueID', restparts);
		sendAjaxAction(form_data);
	});

	$('#addparcelT_0').click(function(){
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		var myForm = $('#actionForm')[0];		
		var form_data = new FormData(myForm);
		//form_data.append('old_parcelType', $('#old_parcelT_'+restparts).val());
		form_data.append('parcelType', $('#parcelType0').val());
		form_data.append('cmd', 'insertItem');
		sendAjaxAction(form_data);		
	});		

	$('[id^=deleteDefImgName_]').click(function () {
		var idel = $(this).get(0).id;
		//logme(idel);
		//logme('mmmm');
		var restparts = idel.split('_').filter(Boolean);
		var diffsel = restparts[1];
		var diffid = restparts[2];
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
  if($.trim($('#newImgName_' + diffsel + '_' + diffid).val())){form_data.append('delImageName', $.trim($('#newImgName_' + diffsel + '_' + diffid).val()));}
  else{form_data.append('delImageName', $.trim($('#existImgName_' + diffsel + '_' + diffid).val()));}
		//form_data.append('delImageName', $.trim($('#newImgName_' + diffsel + '_' + diffid).val()));
		//form_data.append('keepImageName', $.trim($('#existImgName_' + diffsel + '_' + diffid).val()));
  form_data.append('diffsel',diffsel);
  form_data.append('diffid',diffid);
		form_data.append('cmd', 'delete');

		$('#actionForm').attr('action', $('#pathAdminSlash').val() + 'uploadDeleteImage.php');
		showMessageAlert({closeStatus:'hide',dataReloadURL:'',notifHeader:'Confirm please',notifMessage:'Do you really want to Delete it?'},'YN');
		$('#bttnY').click(function () {
			$('#message').hide();
			$.ajax({
				url: $('#actionForm').attr('action'),
				cache: false, contentType: false, processData: false, data: form_data, type: 'post', dataType: 'JSON',
				success: function (data) {
     $('#srcHolderFileName_' + data['diffsel'] + '_' + diffid).html('');
     $('#srcImageHolder_' + data['diffsel'] + '_' + diffid).attr("src", '').hide();
     $('#newImgName_' + data['diffsel'] + '_' + diffid).val('').trigger("change");
     $('#existImgName_' + data['diffsel'] + '_' + diffid).val('');
     $('#imagesWrapper_' + data['diffsel'] + '_' + diffid).hide();
     $('[id^=imgDefaultHint]').attr("src", data['imgPath']);
					//updateImgsToSave(diffsel);
				},
				error: function (data) {
					logme(data);
				}
			});
		});
		$('#bttnN').click(function () {
			$('#message').hide();
		});

	});


	$('[id^=gr_imagesWrapper_]').on('click', '[id^=deleteImgName_]', function () {
		//$('[id^=gr_imagesWrapper_] [id^=deleteImgName_]').click(function(){
		var idel = $(this).get(0).id;
		logme(idel);
		var restparts = idel.split('_').filter(Boolean);
		var diffsel = restparts[1];
		var diffid = restparts[2];
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
  if($.trim($('#newImgName_' + diffsel + '_' + diffid).val())){form_data.append('delImageName', $.trim($('#newImgName_' + diffsel + '_' + diffid).val()));}
  else{form_data.append('delImageName', $.trim($('#existImgName_' + diffsel + '_' + diffid).val()));}
  form_data.append('diffsel',diffsel);
  form_data.append('diffid',diffid);
		form_data.append('cmd', 'delete');

		$('#actionForm').attr('action', $('#pathAdminSlash').val() + 'uploadDeleteImage.php');
		showMessageAlert({closeStatus:'hide',dataReloadURL:'',notifHeader:'Confirm please',notifMessage:'Do you really want to Delete it?'},'YN');
		$('#bttnY').click(function () {
			$('#message').hide();
			$.ajax({
				url: $('#actionForm').attr('action'),
				cache: false, contentType: false, processData: false, data: form_data, type: 'post', dataType: 'JSON',
				success: function (data) {
					$('#file_' + diffsel).val('');
					{
						$('#srcHolderFileName_' + data['diffsel'] + '_' + data['diffid']).html('');
						$('#srcImageHolder_' + data['diffsel'] + '_' + data['diffid']).attr("src", '').hide();
						$('#newImgName_' + data['diffsel'] + '_' + data['diffid']).val('').trigger("change");
						$('#existImgName_' + data['diffsel'] + '_' + data['diffid']).val('');
						$('#imagesWrapper_' + data['diffsel'] + '_' + data['diffid']).hide();
						$('[id^=imgDefaultHint]').attr("src", data['imgPath']);
					}
					//updateImgsToSave(diffsel);
				},
				error: function (data) {
					logme(data);
				}
			});
		});
		$('#bttnN').click(function () {
			$('#message').hide();
		});

	});

	$('[id^=defaultpay_]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('defaultpay_').filter(Boolean);
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		form_data.append('cmd', 'setDefaultPay');
		form_data.append('uniqueID', restparts[0]);
		sendAjaxAction(form_data);
	});

	$('[id^=removeItem]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('removeItem').filter(Boolean);
		var restparts2 = restparts[0].split('_').filter(Boolean);
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		$('#fileSystem').val($(this).attr("data-fileSystem"));
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		form_data.append('id_sec', restparts2[0]);
		form_data.append('uniqueID', restparts2[1]);
		form_data.append('cmd', 'removeItemFromSection');
		//showMessageAlert(data);
		showMessageAlert({closeStatus:'hide',dataReloadURL:'',notifHeader:'Confirm please',notifMessage:'Do you really want to remove it from this section?'},'YN');
		$('#bttnY').click(function () {
			$('#message').hide();
			sendAjaxAction(form_data);
		});
		$('#bttnN').click(function () {
			$('#message').hide();
		});
	});

	$('[id^=deleteItem]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('deleteItem').filter(Boolean);
  if($(this).attr("data-fileSystem")!== undefined){$('#fileSystem').val($(this).attr("data-fileSystem"));}
//  if($(this).attr("data-xfUploadId")!== undefined){$('#fileUploadSettingId').val($(this).attr("data-xfUploadId"));}  
		if($(this).attr("data-xfUploadId")!== undefined){$('#fileUploadSettingId_img').val($(this).attr("data-xfUploadId"));
		}
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		form_data.append('uniqueID', restparts[0]);
		form_data.append('cmd', 'deleteItem');
  if($(this).attr("data-returnsid")!== undefined){form_data.append('urlTail', $(this).attr("data-returnsid"));}  
  if($(this).attr("data-retpage")!== undefined){form_data.append('returnURL', $(this).attr("data-retpage"));}  
  if($(this).attr("data-checksum")!== undefined){form_data.append('checkSum', $(this).attr("data-checksum"));}  
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		showMessageAlert({closeStatus:'hide',dataReloadURL:'',notifHeader:'Confirm please',notifMessage:'Do you really want to Delete it?'},'YN');
		$('#bttnY').click(function () {
			$('#message').hide();
			sendAjaxAction(form_data);
		});
		$('#bttnN').click(function () {
			$('#message').hide();
		});
	});

	$('[id^=delSection]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('delSection').filter(Boolean);
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		form_data.append('uniqueID', restparts[0]);
		form_data.append('cmd', 'deleteSection');
  if($(this).attr("data-returnsid")!== undefined){form_data.append('urlTail', $(this).attr("data-returnsid"));}
  if($(this).attr("data-checksum")!== undefined){form_data.append('checkSum', $(this).attr("data-checksum"));}  
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		showMessageAlert({closeStatus:'hide',dataReloadURL:'',notifHeader:'Confirm please',notifMessage:'Do you really want to Delete it?'},'YN');
		$('#bttnY').click(function () {
			$('#message').hide();
			sendAjaxAction(form_data);
		});
		$('#bttnN').click(function () {
			$('#message').hide();
		});
	});

	$("#sortable").sortable({
		tolerance: 'pointer',
		update: function (event, ui)
		{
			var idsInOrder = $("#sortable").sortable('toArray', {attribute: 'data-id'});
			$('#saveSortArticles').val(idsInOrder).trigger("change");
			datachange = true;
			saveBtnEnable();
		}
	});

	$('.selectedItemSectionList input[type=checkbox]').change(function () {
		var favorite = [];
		$.each($("input[name='secItemAssoc']:checked"), function () {
			favorite.push($(this).val());
		});
		$('#selectedSectionsItemsIds').val(favorite.join(";")).trigger("change");
	});

	$('.selectedItemSectionList input[type=radio]').change(function () {
		$('#parentid').val($(this).val()).trigger("change");
	});

$('[id^=upload_],[id^=uploadRefresh_],[id^=uploadonly_]').on('click', function () {
	var idel = $(this).get(0).id;
	var restparts = idel.split('_').filter(Boolean);
	var cmd = restparts[0];
	var diffsel = restparts[1];

	var mode = idel.startsWith('uploadonly_') ? 'only' : (idel.startsWith('uploadRefresh_') ? 'refresh' : 'default');

	var myForm = $('#actionForm')[0];
	var file_data = $('#file_' + diffsel).prop('files')[0];
	var form_data = new FormData(myForm);
	form_data.append('file', file_data);
	form_data.append('diffsel', diffsel);
	form_data.append('returnURL', $(location).attr('href'));
	form_data.append('cmd', idel);

	if (mode !== 'only') {
		form_data.append('delImageName', $.trim($('#newImgName_' + diffsel + '_0').val()));
		form_data.append('keepImageName', $.trim($('#existImgName_' + diffsel + '_0').val()));
	}

	$('#actionForm').attr('action', $('#pathAdminSlash').val() + 'uploadDeleteImage.php');
	showHideProgressOnSave('show');

	$.ajax({
		url: $('#actionForm').attr('action'),
		cache: false,
		contentType: false,
		processData: false,
		data: form_data,
		type: 'post',
		enctype: 'multipart/form-data',
		dataType: 'JSON',
		success: function (data) {
			$('#srcImageHolder_' + data['diffsel'] + '_0').attr("src", data['imgPath']).show();
			$('.optionsWrapperXFEdit [id^=userselector] [id^=imgDefaultHint]').attr("src", data['imgPath']);
			$('.optionsWrapperXFEdit [id^=userselector] [id^=previewimgDefaultHint]').attr("src", data['imgPath']);
			$('#srcHolderFileName_' + data['diffsel'] + '_0').html(data['imgName']);
			$('#newImgName_' + data['diffsel'] + '_0').val(data['imgName']).trigger("change");
			$('#file_' + data['diffsel']).val('');

			if (mode === 'refresh' && data['reload'] === 'Y') {
				$('#imagesWrapper_' + data['diffsel'] + '_0').attr("data-id", data['imgName']);
				window.location.replace(data['returnURL']);
			}

			if (data["cmd"] === "upload_prodcsv") {
				if (data['csvNew'].length > 0) {
					$.each(data['csvNew'], function (index, valw) {
						$("input[name='price[" + valw["id_item"] + "][tradeNetPrice]']").val(valw["tradeNetPrice"]);
						$("input[name='price[" + valw["id_item"] + "][retailNetPrice]']").val(valw["retailNetPrice"]);
						$('[id^=retailNetPrice_]').trigger("keyup");
					});
					$('#fileChosen_' + diffsel).css("display", "flex");
					$('#fileFCustom_' + diffsel).css("display", "none");
				}
			}

			if (mode === 'only') {
				// Dynamic append new image block
				var highest = 0;
				$('[id^=multiImgWrapper_' + data['diffsel'] + '] [id^=gr_imagesWrapper_' + data['diffsel'] + ']:not([id$=_X]').each(function () {
					var idWrapper = $(this).get(0).id;
					var restparts_id_wrapper = idWrapper.split('_').filter(Boolean);
					var idCurr = parseInt(restparts_id_wrapper[3]);
					if (idCurr > highest) highest = idCurr;
				});

				grElementsIDs = $('#multiImgWrapper_' + data['diffsel']).find('[id^=gr_imagesWrapper_' + data['diffsel'] + '_]:not([id$=_X])').map(function () {
					return this.id.split('gr_imagesWrapper_' + data['diffsel'] + '_').filter(Boolean);
				}).toArray();

				maxGrId = Math.max.apply(Math, grElementsIDs);
				firstGrId = grElementsIDs[0];
				count2 = $('[id^=multiImgWrapper_' + data['diffsel'] + '] [id^=imagesWrapper_' + data['diffsel'] + '_]:not([id$=_X]').length;
				fieldid = count2 + 1;
				idWrapperNo = highest;

				newAppend = '<div id="imagesWrapper_' + data['diffsel'] + '_' + fieldid + '" class="imagesWrapper" data-id="' + data['imgName'] + '">' +
				'<img src="' + data['imgPath'] + '" id="srcImageHolder_' + data['diffsel'] + '_' + fieldid + '">' +
				'<div class="fileinfo" id="srcHolderFileName_' + data['diffsel'] + '_' + fieldid + '">' + data['imgName'] + '</div>' +
				'<button type="button" class="sbtn" id="deleteImgName_' + data['diffsel'] + '_' + fieldid + '"><div class="delete" data-tooltiptop="Delete"></div></button>';

				if (['misc', 'gallery', 'prod'].includes(data['diffsel'])) {
					newAppend += '<input name="newImgName_' + data['diffsel'] + '[' + fieldid + ']" id="newImgName_' + data['diffsel'] + '_' + fieldid + '" type="hidden">';
					newAppend += '<input name="existImgName_' + data['diffsel'] + '[' + fieldid + ']" id="existImgName_' + data['diffsel'] + '_' + fieldid + '" type="hidden" value="' + data['imgName'] + '">';
					newAppend += '<input name="targetgr_' + data['diffsel'] + '[' + fieldid + ']" id="targetgr_' + data['diffsel'] + '_' + fieldid + '" type="hidden" value="' + firstGrId + '">';
					newAppend += '<textarea name="description_' + data['diffsel'] + '[' + fieldid + ']" class="t_area_b" cols="61" rows="6"></textarea>';
					newAppend += '<div for="alt_' + data['diffsel'] + '_' + fieldid + '" class="label_over txA_l">Image Alt:</div>';
					newAppend += '<textarea id="alt_' + data['diffsel'] + '_' + fieldid + '" name="alt_' + data['diffsel'] + '[' + fieldid + ']" class="t_area_s" cols="61" rows="2"></textarea>';
				} else {
					newAppend += '<input name="newImgName_' + data['diffsel'] + '[' + fieldid + ']" id="newImgName_' + data['diffsel'] + '_' + fieldid + '" type="hidden">';
					newAppend += '<input name="existImgName_' + data['diffsel'] + '[' + fieldid + ']" id="existImgName_' + data['diffsel'] + '_' + fieldid + '" type="hidden" value="' + data['imgName'] + '">';
				}
				newAppend += '</div>';

				$('.multiImgWrapper_' + data['diffsel'] + ' #gr_imagesWrapper_' + data['diffsel'] + '_' + firstGrId).append(newAppend);
				$('#imagesWrapper_' + data['diffsel'] + '_X').hide();
				$('#srcImageHolder_' + data['diffsel'] + '_X').attr("src", data['imgPath']);
				$('#existImgName_' + data['diffsel'] + '_X').val('');
				$('#newImgName_' + data['diffsel'] + '_X').val('').trigger("change");
			}

			$('#imagesWrapper_' + data['diffsel'] + '_0').attr("data-id", data['imgName']);
			showHideProgressOnSave('hide');
		},
		error: function (data) {
			logme(data);
		}
	});
});

/*
	$('[id^=uploadonly_]').on('click', function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('_').filter(Boolean);
		var cmd = restparts[0];
		var diffsel = restparts[1];
		//$('#fileUploadSettingId').val($('#fileUploadSettingId_' + diffsel).val());
		var myForm = $('#actionForm')[0];
		var file_data = $('#file_' + diffsel).prop('files')[0];
		var form_data = new FormData(myForm);
		form_data.append('diffsel', diffsel);
  form_data.append('file', file_data);
		form_data.append('returnURL', $(location).attr('href'));
		form_data.append('cmd', idel);
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + 'uploadDeleteImage.php');
		showHideProgressOnSave('show');
		$.ajax({
			url: $('#actionForm').attr('action'), // <-- point to server-side PHP script
			cache: false, contentType: false, processData: false, data: form_data, type: 'post', enctype: 'multipart/form-data', dataType: 'JSON',
			success: function (data) {
    console.log(data);
				$('#srcImageHolder_' + data['diffsel'] + '_0').attr("src", data['imgPath']).show();
				$('.optionsWrapperXFEdit [id^=userselector] [id^=imgDefaultHint]').attr("src", data['imgPath']);
				$('.optionsWrapperXFEdit [id^=userselector] [id^=previewimgDefaultHint]').attr("src", data['imgPath']);
				//$('[id^=imgDefaultHint]').attr("src", data['imgPath']);
				$('#srcHolderFileName_' + data['diffsel'] + '_0').html(data['imgName']);
				$('#newImgName_' + data['diffsel'] + '_0').val(data['imgName']).trigger("change");
				$('#file_' + data['diffsel']).val('');
				if (data["cmd"] === "uploadRefresh_" + data['diffsel']) {
					if (data['reload'] === 'Y')
					{
						$('#imagesWrapper_' + data['diffsel'] + '_0').attr("data-id", data['imgName']);
					}
					window.location.replace(data['returnURL']);
				}
				//logme(data);
				//$('#progress_'+diffsel).hide();
				showHideProgressOnSave('hide');
				var highest = 0;
				$('[id^=multiImgWrapper_' + data['diffsel'] + '] [id^=gr_imagesWrapper_' + data['diffsel'] + ']:not([id$=_X]').each(function () {
					var idWrapper = $(this).get(0).id;
					//logme("487 idWrapper"+idWrapper);
					var restparts_id_wrapper = idWrapper.split('_').filter(Boolean);
     console.log('restparts_id_wrapper '+restparts_id_wrapper);
					if (restparts_id_wrapper === 'X') {
						restparts_id_wrapper = 0;
					}
					var idCurr = parseInt(restparts_id_wrapper[3]);
					if (idCurr > highest) {
						highest = idCurr;
					}
					//logme("restparts_id_wrapper:"+restparts_id_wrapper+" idCurr:"+idCurr+' highest:'+highest);
				});
    
    
				grElementsIDs = $('#multiImgWrapper_' + data['diffsel']).find('[id^=gr_imagesWrapper_' + data['diffsel'] + '_]:not([id$=_X])').map(function () {
					return this.id.split('gr_imagesWrapper_' + data['diffsel'] + '_').filter(Boolean);
				}).toArray();
				console.log("diffsel:"+data['diffsel']+" grElementsIDs:"+grElementsIDs);
				maxGrId = Math.max.apply(Math, grElementsIDs);
				firstGrId = grElementsIDs[0];
				count2 = $('[id^=multiImgWrapper_' + data['diffsel'] + '] [id^=imagesWrapper_' + data['diffsel'] + '_]:not([id$=_X]').length;
				fieldid = count2 + 1;
				idWrapperNo = highest;
				newAppend = '<div id="imagesWrapper_' + data['diffsel'] + '_' + fieldid + '" class="imagesWrapper" data-id="' + data['imgName'] + '">';
				newAppend += '<img src="' + data['imgPath'] + '" id="srcImageHolder_' + data['diffsel'] + '_' + fieldid + '">';
				newAppend += '<div class="fileinfo" id="srcHolderFileName_' + data['diffsel'] + '_' + fieldid + '">' + data['imgName'] + '</div>';
				newAppend += '<button type="button" class="sbtn" id="deleteImgName_' + data['diffsel'] + '_' + fieldid + '"><div class="delete" data-tooltiptop="Delete"></div></button>';
				if (data['diffsel'] === 'misc' || data['diffsel'] === 'gallery' || data['diffsel'] === 'prod') {
					newAppend += '<input name="newImgName_' + data['diffsel'] + '[' + fieldid + ']" id="newImgName_' + data['diffsel'] + '_' + fieldid + '" type="hidden">';
					newAppend += '<input name="existImgName_' + data['diffsel'] + '[' + fieldid + ']" id="existImgName_' + data['diffsel'] + '_' + fieldid + '" type="hidden" value="' + data['imgName'] + '">';
					newAppend += '<input name="targetgr_' + data['diffsel'] + '[' + fieldid + ']" id="targetgr_' + data['diffsel'] + '_' + fieldid + '" type="hidden" value="' + firstGrId + '">';
					//newAppend+='<input name="posgr_'+data['diffsel']+'['+fieldid+']" id="posgr_'+data['diffsel']+'_'+fieldid+'" type="hidden" value="'+position+'">';
					newAppend += '<textarea name="description_' + data['diffsel'] + '[' + fieldid + ']" class="t_area_b" cols="61" rows="6"></textarea>';
					newAppend += '<div for="alt_' + data['diffsel'] + '_' + fieldid + '" class="label_over txA_l">Image Alt:</div>';
					newAppend += '<textarea id="alt_' + data['diffsel'] + '_' + fieldid + '" name="alt_' + data['diffsel'] + '[' + fieldid + ']" class="t_area_s" cols="61" rows="2"></textarea>';
				} else
				{
					newAppend += '<input name="newImgName_' + data['diffsel'] + '[' + fieldid + ']" id="newImgName_' + data['diffsel'] + '_' + fieldid + '" type="hidden">';
					newAppend += '<input name="existImgName_' + data['diffsel'] + '[' + fieldid + ']" id="existImgName_' + data['diffsel'] + '_' + fieldid + '" type="hidden" value="' + data['imgName'] + '">';
				}
				newAppend += '</div>';
    console.log(' #gr_imagesWrapper_' + data['diffsel'] + '_' + firstGrId);
				$('.multiImgWrapper_' + data['diffsel'] + ' #gr_imagesWrapper_' + data['diffsel'] + '_' + firstGrId).append(newAppend);
				$('#imagesWrapper_' + data['diffsel'] + '_X').hide();
				$('#srcImageHolder_' + data['diffsel'] + '_X').attr("src", data['imgPath']);
				$('#existImgName_' + data['diffsel'] + '_X').val('');
				$('#newImgName_' + data['diffsel'] + '_X').val('').trigger("change");
				//$('.bt_addgr').trigger("click");
				// var options = $('#multiImgWrapper_prod [id^=gr_imagesWrapper_]:not(#gr_imagesWrapper_X)').sortable('option');
				//$('#multiImgWrapper_prod [id^=gr_imagesWrapper_]:not(#gr_imagesWrapper_X)').sortable(options).sortable('refresh').on( "sortcreate", function( event, ui ) {addRemGroup();} );
				//$('#multiImgWrapper_prod #gr_imagesWrapper_1').sortable(options).sortable('refresh');
			},
			error: function (data) {
				logme(data);
			}
		});

	});
*/

	

	$('#csvupload_prod,#csvupload_xf').on('click', function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('_').filter(Boolean);
		var cmd = restparts[0];
		var diffsel = restparts[1];
		var myForm = $('#actionForm')[0];
		var file_data = $('#file_' + diffsel).prop('files')[0];
  
		var form_data = new FormData(myForm);
  form_data.append('diffsel', diffsel);
		form_data.append('file', file_data);
		form_data.append('cmd', idel);
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		//$('#progress_'+diffsel).show();
		showHideProgressOnSave('show');
		$.ajax({
			url: $('#actionForm').attr('action'), // <-- point to server-side PHP script
			cache: false, contentType: false, processData: false, data: form_data, type: 'post', enctype: 'multipart/form-data', dataType: 'JSON',
			success: function (data) {
				if ("csvNew" in data)
				{
					if (data['csvNew'].length > 0) {
						$.each(data['csvNew'], function (index, valw)
						{
							var noerrorfields = false;
							if (data['diffsel'] === "prod")
							{
								if ("tradeNetPrice" in valw)
								{
									$("input[name='price[" + valw["id_item"] + "][tradeNetPrice]']").val(valw["tradeNetPrice"]);
									$("input[name='price[" + valw["id_item"] + "][retailNetPrice]']").val(valw["retailNetPrice"]);
									$('[id^=retailNetPrice_]').trigger("keyup");
									noerrorfields = true;
									//logme(noerrorfields);
								} else
								{
									//$('#progress_'+diffsel).hide();
									showHideProgressOnSave('hide');
									$('#errorMsg').html('Error');
									noerrorfields = false;
									//logme(noerrorfields);
								}
								$('#fileChosen_' + data['diffsel']).css("display", "none");
								$('#fileFCustom_' + data['diffsel']).css("display", "flex");
								if (noerrorfields) {
									$('.csvUploadWraper').hide();
								}
							}
							if (data['diffsel'] === "xf")
							{
								if ("tradeNetPrice_ef" in valw)
								{
									$("input[name='price[" + valw["id_item"] + "][tradeNetPrice_ef]']").val(valw["tradeNetPrice_ef"]);
									$("input[name='price[" + valw["id_item"] + "][retailNetPrice_ef]']").val(valw["retailNetPrice_ef"]);
									$('[id^=retailNetPrice_]').trigger("keyup");
									noerrorfields = true;
								} else
								{
									//$('#progress_'+diffsel).hide();
									showHideProgressOnSave('hide');
									$('#errorMsg').html('Error');
									noerrorfields = false;
								}
								$('#fileChosen_' + diffsel).css("display", "none");
								$('#fileFCustom_' + diffsel).css("display", "flex");
								if (noerrorfields) {
									$('.csvUploadWraper').hide();
								}
							}
						});

					}
					//$('#progress_'+diffsel).hide();
					showHideProgressOnSave('hide');
				} else
				{
					window.location.replace(data['returnURL']);
					//logme(data);
				}
			},
			error: function (data)
			{
				//$('#progress_'+diffsel).hide();
				showHideProgressOnSave('hide');
				$('#fileChosen_' + diffsel).css("display", "none");
				$('#fileFCustom_' + diffsel).css("display", "flex");
				$('#errorMsg').html('Error');
				//logme('error');
			}
		});
	});

	/*$('[id^=upload_],[id^=uploadRefresh_]').on('click', function () {
		//$('#upload,#uploadonly,#uploadRefresh').on('click', function() {
  
		var idel = $(this).get(0).id;
		var restparts = idel.split('_').filter(Boolean);
		var cmd = restparts[0];
		var diffsel = restparts[1];
  //console.log($('#fileUploadSettingId_' + diffsel).val());
  //if($('#fileUploadSettingId_' + diffsel).val().length>0){$('#fileUploadSettingId').val($('#fileUploadSettingId_' + diffsel).val());}
		var myForm = $('#actionForm')[0];
		var file_data = $('#file_' + diffsel).prop('files')[0];
  
		var form_data = new FormData(myForm);
		form_data.append('file', file_data);
		form_data.append('delImageName', $.trim($('#newImgName_' + diffsel + '_0').val()));
		form_data.append('keepImageName', $.trim($('#existImgName_' + diffsel + '_0').val()));
  form_data.append('diffsel',diffsel);
  //form_data.append('fileUploadSettingId',diffsel);
  
		form_data.append('returnURL', $(location).attr('href'));
		form_data.append('cmd', idel);
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + 'uploadDeleteImage.php');
		//$('#progress_'+diffsel).show();
		showHideProgressOnSave('show');
		$.ajax({
			url: $('#actionForm').attr('action'), // <-- point to server-side PHP script
			cache: false, contentType: false, processData: false, data: form_data, type: 'post', enctype: 'multipart/form-data', dataType: 'JSON',
			success: function (data) {
				$('#srcImageHolder_' + data['diffsel'] + '_0').attr("src", data['imgPath']).show();
				$('.optionsWrapperXFEdit [id^=userselector] [id^=imgDefaultHint]').attr("src", data['imgPath']);
				$('.optionsWrapperXFEdit [id^=userselector] [id^=previewimgDefaultHint]').attr("src", data['imgPath']);
				$('#srcHolderFileName_' + data['diffsel'] + '_0').html(data['imgName']);
				$('#newImgName_' + data['diffsel'] + '_0').val(data['imgName']).trigger("change");
				$('#file_' + diffsel).val('');
				if (data["cmd"] === "uploadRefresh_" + diffsel) {
					if (data['reload'] === 'Y')
					{
						$('#imagesWrapper_' + data['diffsel'] + '_0').attr("data-id", data['imgName']);
					}
					window.location.replace(data['returnURL']);
					//logme(data);
				}
				if (data["cmd"] === "upload_prodcsv")
				{
					if (data['csvNew'].length > 0) {
						$.each(data['csvNew'], function (index, valw) {
							//logme(valw["id_item"]);
							$("input[name='price[" + valw["id_item"] + "][tradeNetPrice]']").val(valw["tradeNetPrice"]);
							$("input[name='price[" + valw["id_item"] + "][retailNetPrice]']").val(valw["retailNetPrice"]);
							$('[id^=retailNetPrice_]').trigger("keyup");
						});
						$('#fileChosen_' + diffsel).css("display", "flex");
						$('#fileFCustom_' + diffsel).css("display", "none");
						//fileToUpload_prodcsv
					}
				}
				$('#imagesWrapper_' + data['diffsel'] + '_0').attr("data-id", data['imgName']);
				//$('#progress_'+diffsel).hide();
				showHideProgressOnSave('hide');
			},
			error: function (data) {
				logme(data);
			}
		});
	});*/



	function addTemplatesToDependantView()
	{
		var templateOrder = $("#selectedXFGroups").children("[id^=xfGroup]");
		//logme("sss "+templateOrder.attr("id"));
		var divDep = "";
		$.each(templateOrder, function () {
			var xfGroupT = $(this).attr("data-selector");
			divDep += '<div id="dependantDiv' + xfGroupT + '">';
			divDep += '<div>When any option from ' + xfGroupT + ' is selected prompt for:</div>';
			divDep += '<div class="headdisable">SELECTED DEPENDANT PRODUCT GROUPS</div>';
			divDep += '<div id="selectedDependantXFGroups" class="connectedxfGroups"></div>';
			divDep += '<input type="hidden" name="parentSelected[' + xfGroupT + ']" value="ANYOPTION">';
			divDep += '<input type="hidden" name="prompt[' + xfGroupT + ']" value="TOGETHER">';
			divDep += '</div>';
		});
		$('#dependantAllDivs').html(divDep);
	}

	//$('#ctab0').addClass("db");
	$('[id^=tab]').change(function () {
		$('[id^=ctab]').removeClass("db");
		if ($(this).is(':checked')) {
			var idel = $(this).get(0).id;
			var restparts = idel.split('tab').filter(Boolean);
			//console.log('tab'+restparts);
			$('#c' + idel).addClass("db");
		} else
		{
			$('#c' + idel).removeClass("db");
		}
	});


	$('[id^=linked]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('linked').filter(Boolean);
		$('[id^=dependantDiv]').css("order", "1000");
		$('#dependantDiv' + restparts[0]).css("order", "1");
	});

$(document).on('keypress keydown change', ':input:not([id^="menuCB_"]):not([id^="tab"])', function (e) {
  if (e.which === 8 || e.which === 46) {
    datachange = true;
    saveBtnEnable();
  }
  datachange = true;
  saveBtnEnable();
});

	$(':input:not("[id^=menuCB_]"):not("[id^=tab]")').on("keypress keydown change", function (e) {
		if (e.which === 8 || e.which === 46) {
			datachange = true;
			saveBtnEnable();
		}
		datachange = true;
		saveBtnEnable();
		/*if( typeof CKEDITOR !== "undefined" ){
			for ( instance in CKEDITOR.instances ) {
			logme('ck');
			CKEDITOR.instances[instance].on( 'key', function() {
			datachange=true;saveBtnEnable();
			});
			}
			} */
	});
	//if ( CKEDITOR.instances.editor1.checkDirty() ) alert("Content changed");
	if (typeof CKEDITOR !== "undefined") {
		for (instance in CKEDITOR.instances) {
			//logme('ck:'+instance);
			CKEDITOR.instances[instance].on('key', function () {
				datachange = true;
				saveBtnEnable();
			});
		}
	}


	$('.srcSelector').each(function () {
		var nameDiv = $(this).attr("name");
		$('[id^=' + nameDiv + ']').hide();
		if ($(this).is(':checked'))
		{
			$('#' + $(this).attr("name") + '_' + $(this).val()).show();
			//console.log(nameDiv+$(this).val());
			return false;
		}
	});

	$('.srcSelector').change(function () {
		var nameDiv = $(this).attr("name");
		
		$('[id^=' + nameDiv + ']').hide();
		$('#' + $(this).attr("name") + '_' + $(this).val()).show();
		//console.log(nameDiv+$(this).val());
	});


	$('[id^=ctab]').each(function () {
		var cont = $(this).find('[id^=cke_][id$=_contents]').find('iframe').contents().find('body').html();
	});
	
	$('[id^=ctab] iframe').each(function () {
		var idel = $(this).get(0).id;
	});
	
	$('[id^=ctab] [id^=cke_][id$=_contents]').each(function () {
		var idel = $(this).get(0).id;
	});

	$('#saveXFUPData').click(function () {
		$('#actionForm').submit();
		/*modClose();*/datachange = true;
		saveBtnEnable();
	});
	
	
 $('#saveData').click(function(){$('#actionForm').submit();}); 

 $('#saveDataEmail').click(function()
 {
  document.getElementById('cmd').value='saveItemQuoted';
  $('#actionForm').submit();
 }); 

 $('#saveDataPDF').click(function () {
		$('#actionFormPDF').submit();
	});

	$('#actionForm').on('submit', function (event) {
		event.preventDefault();
		showHideProgressOnSave('show');
		if (typeof CKEDITOR !== "undefined") {
//  if(CKEDITOR.instances){
			for (instance in CKEDITOR.instances) {
				CKEDITOR.instances[instance].updateElement();
			}
		}
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		$.ajax({
			type: 'post',
			url: $(this).attr('action'),
			data: $(this).serialize() + '&' + $("#mainForm").serialize(),
			dataType: 'JSON',
			success: function (data) {
				if (data['reload'] === 'Y')
				{
					window.location.replace(data['returnURL']);
					//logme(data);
				} 
				else
				{
					showMessageAlert(data);
					//logme(data);
					if (data['firldsRed'].length > 0) {
						$.each(data['firldsRed'], function (index, val) {
							$('input[name="' + val + '"]').addClass("errorBorderRed");
							$('.' + val).addClass("errorBorderRed");
							$("#" + val).addClass("errorBorderRed");
							//logme(index, val);
						});
					}
				}
				showHideProgressOnSave('hide');
			},
			error: function (data) {
				logme(data);
			}
		});
	});


	/*countries*/
	function getSelectedCountries()
	{
		var selectedCntries = [];
		$('#sSelectedCountries').children().each(function () {
			selectedCntries.push($(this).data("cntid"));
		});
		$('#selectedItems').val(selectedCntries.join(";")).trigger("change");
	}

	function getStickyCountries()
	{
		var stickyCntries = [];
		$('#sStickyCountries').children().each(function () {
			stickyCntries.push($(this).data("cntid"));
		});
		$('#stickyItems').val(stickyCntries.join(";")).trigger("change");
	}

	function sortDivs(selector) {
		var topel = $(selector);
		topel.children().sort(function (a, b) {
			var upA = $(a).text().toUpperCase();
			var upB = $(b).text().toUpperCase();
			return (upA < upB) ? -1 : (upA > upB) ? 1 : 0;
		}).appendTo(selector).filter(function() {
							
								var id = $(this).attr('data-cntid');
								//console.log($(this).text());console.log(id);
								// return the element if the previous sibling has the same PID
								return $(this).prev('[data-cntid="'+id+'"]').length;
				}).remove();
	};

	function onlysortDivs(selector) {
		var topel = $(selector);
		topel.children().sort(function (a, b) {
			var upA = $(a).text().toUpperCase();
			var upB = $(b).text().toUpperCase();
			return (upA < upB) ? -1 : (upA > upB) ? 1 : 0;
		}).appendTo(selector).filter(function() {
		
								var id = $(this).attr('data-cntid');
								//console.log('1127:'+id);
								// return the element if the previous sibling has the same PID
								return $(this).prev('[data-cntid="'+id+'"]').length;
				});
	};


	$('#sSelectedCountries,#sStickyCountries').on("mouseenter", ".listItemCountry", function () {
		$(this).find('.iconWrap').removeClass('dn');
	});
	$('#sSelectedCountries,#sStickyCountries').on("mouseleave", ".listItemCountry", function () {
		$(this).find('.iconWrap').addClass('dn');
	});

	$('#sAllCountries').on('click','.listItemCountry',function (e) {
		$(this).appendTo('#sSelectedCountries');
		sortDivs('#sSelectedCountries');
		getSelectedCountries();
	});

	$('#sSelectedCountries').on('click','.listItemCountry .makeSticky',function () {
		parentEl=$(this).parents('.listItemCountry');
		var idel = parentEl.data("cntid");
		if($('#sStickyCountries .listItemCountry[data-cntid="'+idel+'"]').length===0){parentEl.clone().appendTo('#sStickyCountries').find('.iconWrap').addClass('dn');}
		onlysortDivs('#sStickyCountries');
		getStickyCountries();
	});

	$('#sStickyCountries').on('click','.listItemCountry .makeUnSticky',function () {
		$(this).parents('.listItemCountry').remove();		
	});

	$('#sSelectedCountries').on('click','.listItemCountry .makeRemove',function () {
		$(this).parents('.listItemCountry').appendTo('#sAllCountries').find('.iconWrap').addClass('dn');		
		parentElid=$(this).parents('.listItemCountry').data("cntid");
		$('#sStickyCountries .listItemCountry[data-cntid="'+parentElid+'"]').remove();
		onlysortDivs('#sAllCountries');
		getSelectedCountries();
		getStickyCountries();
	});


	/*countries end*/

	$('.ic_search, .ic_removesearchkey').click(function () {
		if (this.className === "ic_removesearchkey") {
			$('.skey').val("");
		}
		$('#cmd').val('search');
		$('#actionForm').submit();
	});

	function showHideProgressOnSave(mode)
	{
		if (mode === 'show') {
			$("#saveProgress").removeAttr('class').addClass("progressdiv boxWhiteShadow").show();
		} else {
			$("#saveProgress").removeAttr('class').hide();
		}
	}



	$('#sameAddresses').change(function () {
		if ($(this).is(':checked')) {
			$('.cust_addr').each(function () {
				var oldStr = $(this).attr("name");
				var newString = 'd_' + oldStr;
				$("#" + newString).val($("#" + oldStr).val());
			});
		}
	});

	$('.img300,.imghint').hover(function () {
		var elem = $(this).next('.showImg');
		elem.show();
	}, function () {
		$('.showImg').hide();
	}
	);


	/*file upload form*/
	$('[id^=file_]').change(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('_').filter(Boolean);
		var diffsel = restparts[1];
		$('#fileToUpload_' + diffsel).val($(this).get(0).files.item(0).name);
		$('#fileChosen_' + diffsel).css("display", "flex");
		$('#fileFCustom_' + diffsel).css("display", "none");
		$('#errorMsg').html('');
	});

	$('[id^=fileChosen_] .sbtn .delete').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('_').filter(Boolean);
		var diffsel = restparts[1];
		$('#fileChosen_' + diffsel).css("display", "none");
		$('#fileFCustom_' + diffsel).css("display", "flex");
		$('#fileToUpload_' + diffsel).val('');
	});
	/*file upload form end*/

	/*xf general*/
	$('#filterView').change(function () {
		filter(this.value);
	});

	function filter(thisField)
	{
		if (thisField !== 'ALL') {
			$('.filters').hide();
			$('.' + thisField).show();
		} else {
			$('.filters').show();
		}
	}

	$('#captiontxt').on("input", function () {
		var maxlength = $(this).attr("maxlength");
		var currentLength = $(this).val().length;
		if (currentLength >= maxlength) {
			$('#charNum').html("You have reached the maximum (" + maxlength + ") number of characters.");
		}
		$('#charNum').html(maxlength - currentLength + " chars left");
	});
	/*xf general end*/

	/*xf Product*/
	$('[id^=prodCaptiontxt]').on("input", function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('prodCaptiontxt').filter(Boolean);
		var maxlength = $(this).attr("maxlength");
		var currentLength = $(this).val().length;
		if (currentLength > 0) {
			$('#hintcaption' + restparts + 'P').removeAttr("disabled");
		}
		if (currentLength >= maxlength) {
			$('#pcharNum' + restparts).html("You have reached the maximum (" + maxlength + ") number of characters.");
		}
		$('#pcharNum' + restparts).html(maxlength - currentLength + " chars left");
	});

	$('[class^=xfidelete]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('xfidelete').filter(Boolean);
		alert(idel);
		$('.fileChosen').css("display", "none");
		$('.fileFCustom').css("display", "flex");
		$('#fileN' + restparts[0]).val();
	});
	/*xf Product end*/

	$('td.editSection').click(function () {
		linkToJump = $(this).parent('tr.srec').data('link');
		window.location = linkToJump;
	});

	$('td.openSection').click(function () {
		linkToJump = $(this).parent('tr[id^=srec_]').data('link');
		window.location = linkToJump;
	});

	$('td.editItem').click(function () {
		linkToJump = $(this).parent('tr[id^=rec_]').data('link');
		window.location = linkToJump;
	});
	
	$('td.viewItem').click(function () {
		linkToJump = $(this).parent('tr[id^=rec_]').data('link');
		window.location = linkToJump;
	});

	$('.closeX').click(function () {
		var reloadCond=$(this).data('reload');
		if(reloadCond!=="" && reloadCond!== undefined){$(this).parent().hide();window.location.replace(reloadCond);}
		else{$(this).parent().hide();}
	});

	$('[id^=oneProduct_]').change(function () {
		if ($("[id^=oneProduct_]:checked").length > 0)
		{
			//$('#downloadCSVorders').show();
		} else
		{
			//$('#downloadCSVorders').hide();
		}
	});
	$('#allProducts').change(function () {
		//logme('allprod');
		if ($('#allProducts').is(':checked'))
		{
			$('[id^=oneProduct_').prop('checked', true);
		} 
		else
		{
			$('[id^=oneProduct_]').prop('checked', false);
		}
	});

	$('[id^=oneOrder_]').change(function () {
		if ($("[id^=oneOrder_]:checked").length > 0)
		{
			$('#bulkSelection').show();
		} else
		{
			$('#bulkSelection').hide();
		}
	});
 
 $('#bulkaction').change(function () {
  
  if ($(this).val() !== 'bulkDelete'){return;}
  const $select = $(this);
  showMessageAlert({closeStatus:'hide',dataReloadURL:'',notifHeader:'Confirm please',notifMessage:'Do you really want to Delete selected items?'},'YN');
  $('#bttnY').click(function () {
   $('#message').hide();
   var ordersIDs = $('[id^=oneOrder_]:checked').map(function () {
    return $(this).val();
   }).get().join(",");
   $('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
   var myForm = $('#actionForm')[0];
   var form_data = new FormData(myForm);
   form_data.append('ordersIDs', ordersIDs); 
   $('#ordersIDs').val(ordersIDs);
   form_data.set('cmd', 'deleteBulk');   
   sendAjaxAction(form_data);
   $select.val('0').trigger('change');
  });
  $('#bttnN').click(function () {
   $('#message').hide();
   $select.val('0').trigger('change');
  });  
  
 });

	$('#allOrders').change(function () {
		if ($('#allOrders').is(':checked'))
		{
			$('[id^=oneOrder_]').prop('checked', true);
			$('#bulkSelection').show();
		} else
		{
			$('[id^=oneOrder_]').prop('checked', false);
			$('#bulkSelection').hide();
		}
	});

	var search = document.getElementById("filtrctr");
	var els = document.querySelectorAll(".listItem");
 if (typeof(search) !== 'undefined' && search !== null){
		search.addEventListener("keyup", function () {
			Array.prototype.forEach.call(els, function (el) {
				if (el.textContent.toLowerCase().trim().indexOf(search.value.toLowerCase()) > -1)
				{
					el.style.display = 'block';
				} else {
					el.style.display = 'none';
				}
			});
		});
	}

	/* $('#downloadCSVorders').click(function(){
		var idel=$(this).get(0).id;
		var searchIDs = $('[id^=oneOrder_]:checked').map(function(){
		return $(this).val();
		}).get().join(",");
		logme(searchIDs);
		$('#downloadOrdersNo').val(searchIDs);
		var myForm = $('#dCSV')[0];
		$('<input />').attr('type', 'hidden').attr('name', "cmd").attr('value', idel).appendTo(myForm);
		myForm.submit();
		}); */

	$('#downloadCSVproducts,#downloadCSVxtrafields').click(function () {
		var idel = $(this).get(0).id;
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		var myForm = $('#dCSV')[0];
		var form_data = new FormData(myForm);
		form_data.append('cmd', idel);
		$.ajax({
			url: $('#actionForm').attr('action'), // <-- point to server-side PHP script
			cache: false, contentType: false, processData: false, data: form_data, type: 'post', dataType: 'JSON',
			success: function (data) {
				if (data['reload'] === 'Y')
				{
					window.location.replace(data['returnURL']);
					//logme(data);
				} else
				{
					$('<input />').attr('type', 'hidden').attr('name', "cmd").attr('value', idel).appendTo(myForm);
					myForm.submit();
				}
			}
		});
	});

	/*dbbackup*/
	$('#createDBBackup').click(function () {
		$('#actionForm').submit();
	});


 $(document).on('click','[id^=downloadBackup]',function(e){
  e.preventDefault();
  var myForm = $('#dDB')[0];
  var idel = this.id;
  var restparts = idel.split('downloadBackup').filter(Boolean);
  $('#id_itemDB').val(restparts[0] || '');
  $('#checkSumDB').val($(this).data('checksum') || '');
  //$('#cmdDB').val('downloadBackup');
  //myForm.removeAttribute('target');
  myForm.submit();
 });
	/*end dbbackup*/

	$('#downloadCSVorders').click(function () {
		var idel = $(this).get(0).id;
		var searchIDs = $('[id^=oneOrder_]:checked').map(function () {
			return $(this).val();
		}).get().join(",");
		$('#downloadOrdersNo').val(searchIDs);
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		var myForm = $('#dCSV')[0];
		var form_data = new FormData(myForm);
		form_data.append('cmd', idel);
		$.ajax({
			url: $('#actionForm').attr('action'), // <-- point to server-side PHP script
			cache: false, contentType: false, processData: false, data: form_data, type: 'post', dataType: 'JSON',
			success: function (data) {
				if (data['reload'] === 'Y')
				{
					window.location.replace(data['returnURL']);
					//logme(data);
				} else
				{
					$('<input />').attr('type', 'hidden').attr('name', "cmd").attr('value', idel).appendTo(myForm);
					myForm.submit();
				}
			}
		});
	});

	$('[id^=createOrder_]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('createOrder_').filter(Boolean);
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		form_data.append('cmd', 'createOrder');
		form_data.append('cid', restparts[0]);
		$.ajax({
			url: $('#actionForm').attr('action'), // <-- point to server-side PHP script
			cache: false, contentType: false, processData: false, data: form_data, type: 'post', dataType: 'JSON',
			success: function (data) {
				if (data['reload'] === 'Y')
				{
					window.location.replace(data['returnURL']);
					//logme(data);
				}
			}
		});
	});

	$('[id^=cid_]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('cid_').filter(Boolean);
		//$('#actionForm').attr('action', $('#pathAdminSlash').val()+$('#fileSystem').val()+'/process.php');
		var retURL = $('#returnURL', window.opener.document).val();
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		form_data.append('cmd', 'getCustomerData');
		form_data.append('cid', restparts[0]);
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		$.ajax({
			url: $('#actionForm').attr('action'), // <-- point to server-side PHP script
			cache: false, contentType: false, processData: false, data: form_data, type: 'post', dataType: 'JSON',
			success: function () {
				$('#cid', window.opener.document).focus();
				modClose();
				window.opener.location.replace(retURL);
			}
		});
	});

	$('[id^=pid_]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('pid_').filter(Boolean);
		var retURL = $('#createOrderURL').val() + '?id_item=' + restparts[0];
		window.location.replace(retURL);
	});

	$('#bt_createAdminOrder').on('click', function () {
		if ($('#robots').val() === "") {
			$('#robots').val('ok');
		}
		var myForm = $('#orderData')[0];
		var form_data = new FormData(myForm);
		showHideProgressOnSave('show');
		$.ajax({
			url: $('#orderData').attr('action'), // <-- point to server-side PHP script
			cache: false, contentType: false, processData: false, data: form_data, type: 'post', dataType: 'JSON',
			success: function (data) {
				if (data['reload'] === 'Y')
				{
					window.location.replace(data['returnURL']);
					//logme(data);
				}
				showHideProgressOnSave('hide');
			},
			error: function (data)
			{
				logme(data);
			}
		});
	});

	$('[id^=retailNetPrice_]').keyup(function () {
		var ideln = 'gross' + $(this).get(0).id;
		var gross = $(this).val() * 1.2;
		gross = gross.toFixed(2);
		$('#' + ideln).val(gross);
	});

	$('[id^=grossretailNetPrice_]').keyup(function () {
		var ideln = $(this).get(0).id;
		ideln = ideln.replace('gross', '');
		var net = $(this).val() / 1.2;
		net = net.toFixed(2);
		$('#' + ideln).val(net);
	});

	$('[id^=sendLinkPay]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('sendLinkPay').filter(Boolean);
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		form_data.append('uniqueID', restparts[0]);
		form_data.append('cmd', 'paymentLink');
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		sendAjaxAction(form_data);
	});

	$('[id^=rateOrder]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('rateOrder').filter(Boolean);
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		form_data.append('uniqueID', restparts[0]);
		form_data.append('cmd', 'rateOrderPrompt');
		form_data.append('dataReloadURL', $('#returnURL').val());
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		//sendAjaxActionCallback(form_data,"handleData");
		sendAjaxAction(form_data);
	});

	$('[id^=duplicateOrder]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('duplicateOrder').filter(Boolean);
		$('#returnURL').val($('#pathAdminSlash').val() + 'customers/createorder.php');
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		form_data.append('cmd', 'duplicateOrderBt');
		form_data.append('orderID', restparts[0]);

		$('#actionForm').attr('action', $('#pathAdminSlash').val() + 'customers/process.php');
		$.ajax({
			url: $('#actionForm').attr('action'), // <-- point to server-side PHP script
			cache: false, contentType: false, processData: false, data: form_data, type: 'post', dataType: 'JSON',
			success: function (data) {
				if (data['reload'] === 'Y')
				{
					window.location.replace(data['returnURL']);
					//logme(data);
				}
			}
		});
	});

	$("#newOrderSession").on("click", function () {
		$.ajax({url: document.location.origin + "/sendData.php", data: {"cmd": "delAdminOrderSession", "robots": "ok"}, type: 'post', dataType: 'JSON',
			success: function (data) {
				if (data['reload'] === 'Y')
				{
					window.location.replace(data['returnURL']);
					//logme(data);
				}
			}
		});
	});

	function modClose()
	{
		window.close();
		$("body", window.opener).focus();
	}

	$('#addCustomer, #addProduct').click(function () {
		urlop = $(this).attr("data-url");
		window.open(urlop, 'Modal', 'width=' + dwidth + ',height=' + dheight);
	});

	$('#selectedUpSellP [id^=upsitemselector]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('upsitemselector').filter(Boolean);
		var mainpid = $(this).attr("data-mainpid");
		urlop = $(this).attr("data-url") + '?id_item=' + restparts[0] + '&mpid=' + mainpid;
		window.open(urlop, 'Modal', 'width=' + dwidth + ',height=' + dheight);
	});

	$('#pruneCartsC').click(function () {
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		form_data.append('cmd', 'pruneCartsWithCustomer');
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		$.ajax({
			url: $('#actionForm').attr('action'), // <-- point to server-side PHP script
			cache: false, contentType: false, processData: false, data: form_data, type: 'post', dataType: 'JSON',
			success: function (data) {
				if (data['reload'] === 'Y')
				{
					window.location.replace(data['returnURL']);
				}
			}
		});
	});

	$('#pruneCartsNC').click(function () {
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		form_data.append('cmd', 'pruneCartsWithNoCustomer');
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		$.ajax({
			url: $('#actionForm').attr('action'), // <-- point to server-side PHP script
			cache: false, contentType: false, processData: false, data: form_data, type: 'post', dataType: 'JSON',
			success: function (data) {
				if (data['reload'] === 'Y')
				{
					window.location.replace(data['returnURL']);
					//logme(data);
				}
			}
		});
	});

	$('[id^=replyrev_],[id^=rejectrev_],[id^=acceptrev_]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('_').filter(Boolean);
		//var myForm = $('#rev_'+restparts[0])[0];
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		switch (restparts[0]) {
			case "replyrev":
				form_data.append('cmd', 'replyReview');
				break;
			case "rejectrev":
				form_data.append('cmd', 'rejectReview');
				break;
			case "acceptrev":
				form_data.append('cmd', 'acceptReview');
				break;
		}
		form_data.append('uniqueID', restparts[1]);

		form_data.append('revtxt', $('#revtxt_' + restparts[1]).val());
		//form_data.append('returnURL', $('#returnURL').val());
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		sendAjaxAction(form_data);
	});


	$('[id$=_List]').on('click', '[id$=_ListItem]', function (e) {
		var idel = $(this).get(0).id;
		dataSnippetID = $(this).attr("data-snippetid");
		dataSnippetName = $(this).attr("data-snippetname");
		var restparts = idel.split('_ListItem').filter(Boolean);
		destElement = $('#' + restparts[0]).val(dataSnippetID + ':' + dataSnippetName).trigger('change');
		$('#' + restparts[0] + '_List').hide();
		$('#' + restparts[0] + '_List').html('').hide();
		$('#' + restparts[0] + '_Switch').removeClass('stogglearrowProdOff');
		$('#' + restparts[0] + '_ShowList').removeClass('stogglearrowProdOff');
	});

	$('.arrowListP,.getProductList').click(function () {
		dataSnippet = $(this).attr("data-snippet");
		//console.log('1560 ' + dataSnippet + ' ' + $('#' + dataSnippet + '_List').html().length);
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		form_data.append('cmd', 'getProductList');
		form_data.append('snippetListCont', dataSnippet + '_List');
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		if ($('#' + dataSnippet + '_List').html().length === 0) {//ajax
			showHideProgressOnSave('show');
			$('#' + dataSnippet + '_Switch').addClass('stogglearrowProdOff');
			$.ajax({
				url: $('#actionForm').attr('action'), // <-- point to server-side PHP script
				cache: false, contentType: false, processData: false, data: form_data, type: 'post', dataType: 'JSON',
				success: function (data) {
					elmToAppend = $('#' + data['snippetListCont']);
					elmToAppend.html('');
					liappend = '';
					if (data['snippetList'].length) {
						$.each(data['snippetList'], function (index, valw)
						{
							liappend += '<li class="list-snippets" id="' + data['snippetListCont'] + 'Item" data-snippetid="' + valw['id_item'] + '" data-snippetname="' + valw['code'] + '">ID:' + valw['id_item'] + ': <strong>' + valw['code'] + '</strong></li>';
						});
						elmToAppend.append('<ul class="dropdown">' + liappend + '</ul>');
						elmToAppend.show();
					}
					showHideProgressOnSave('hide');
				}
			});
		} else
		{
			$('#' + dataSnippet + '_List').html('').hide();
			$('#' + dataSnippet + '_Switch').removeClass('stogglearrowProdOff');
		}

	});

	$('[id$=_ShowList],.getSippetList').click(function () {
		dataSnippet = $(this).attr("data-snippet");
		//console.log('1560');
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		form_data.append('cmd', 'showSnippetsList');
		form_data.append('snippetListCont', dataSnippet + '_List');
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		if ($('#' + dataSnippet + '_List').html().length === 0) {//ajax
			showHideProgressOnSave('show');
			$('#' + dataSnippet + '_ShowList').addClass('stogglearrowProdOff');
			$.ajax({
				url: $('#actionForm').attr('action'), // <-- point to server-side PHP script
				cache: false, contentType: false, processData: false, data: form_data, type: 'post', dataType: 'JSON',
				success: function (data) {
					elmToAppend = $('#' + data['snippetListCont']);
					elmToAppend.html('');
					liappend = '';
					if (data['snippetList'].length) {
						$.each(data['snippetList'], function (index, valw)
						{
							liappend += '<li class="list-snippets" id="' + data['snippetListCont'] + 'Item" data-snippetid="' + valw['id_item'] + '" data-snippetname="' + valw['title'] + '">ID:' + valw['id_item'] + ': <strong>' + valw['title'] + '</strong></li>';
						});
						elmToAppend.append('<ul class="dropdown">' + liappend + '</ul>');
						elmToAppend.show();
					}
					showHideProgressOnSave('hide');
				}
			});
		} else
		{
			$('#' + dataSnippet + '_List').html('').hide();
			$('#' + dataSnippet + '_ShowList').removeClass('stogglearrowProdOff');
		}
	});

	$('[id$=_PrevSnippet]').click(function () {
		dataSnippet = $(this).attr("data-snippet");
//  snippetData=$('input[name="'+dataSnippet+'"]').val().split(':').filter(Boolean);
		snippetData = $('#' + dataSnippet).val().split(':').filter(Boolean);

		snippetID = snippetData[0];
		snippetName = snippetData[1];
		//console.log(snippetData);
		if (snippetData.length)
		{
			var myForm = $('#actionForm')[0];
			var form_data = new FormData(myForm);
			form_data.append('snippetID', snippetID);
			form_data.append('snippetName', snippetName);
			form_data.append('snippetFrame', dataSnippet + '_ContentPreview');
			form_data.append('cmd', 'getSnippetContent');
			$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
			showHideProgressOnSave('show');
			$.ajax({
				url: $('#actionForm').attr('action'), // <-- point to server-side PHP script
				cache: false, contentType: false, processData: false, data: form_data, type: 'post', dataType: 'JSON',
				success: function (data) {
					$('#' + data['snippetFrame']).html(data['snippetContent']).show();
					showHideProgressOnSave('hide');
				}
			});
		}
	});


	$('[id^=preview_]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('preview_').filter(Boolean);
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		form_data.append('uniqueID', restparts[0]);
		form_data.append('modalurl', $(this).attr("data-url"));
		form_data.append('cmd', 'getLinkToModal');
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		$.ajax({
			url: $('#actionForm').attr('action'), // <-- point to server-side PHP script
			cache: false, contentType: false, processData: false, data: form_data, type: 'post', dataType: 'JSON',
			success: function (data) {
				urlop = data['urlmodal'];
				modal = window.open(urlop, 'Modal', 'width=' + dwidth + ',height=' + dheight);
			}
		});
	});

	$('[id^=sendemail_]').click(function () {
		var idel = $(this).get(0).id;
		var restparts = idel.split('sendemail_').filter(Boolean);
		var myForm = $('#actionForm')[0];
		var form_data = new FormData(myForm);
		form_data.append('uniqueID', restparts[0]);
		form_data.append('cmd', 'sendEmailtoAdminPreview');
		$('#actionForm').attr('action', $('#pathAdminSlash').val() + $('#fileSystem').val() + '/process.php');
		$.ajax({
			url: $('#actionForm').attr('action'), // <-- point to server-side PHP script
			cache: false, contentType: false, processData: false, data: form_data, type: 'post', dataType: 'JSON',
			success: function (data) {
				showMessageAlert(data);
			}
		});
	});
 

 $('[id^=pdfinsert]').on('focus',function() { 
  var idel=$(this).attr('id');
  var restparts = idel.split('pdfinsert').filter(Boolean);
  var valtoCh=$(this).val();
  editotSel=eval('editor'+restparts[0]);
  editotSel.insertHtml(valtoCh);
  $(this).val('');
 }); 
 
 
});

