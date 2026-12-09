document.addEventListener('DOMContentLoaded',function(){
/*general settings*/
var logenabled = true;
var pSign = '&#163;';
var datachange = false;
var dwidth = 1200;
var dheight = 800;
	const path = ((document.getElementById('pathAdminSlash') || {}).value || '/admin_new_new/');



window.generatedEditors = [];
// inicjalizacja głównego edytora z content.php

document.addEventListener('DOMContentLoaded', function () {
  window.datachange = false;
  console.log(window.datachange);
  if (!(window.CKEDITOR && typeof CKEDITOR.replace === 'function')) return;

  function initEditor(ta) {
    if (!ta || !ta.matches('textarea.ckenable')) return;
    if (!ta.id) ta.id = 'cke_' + Date.now() + '_' + Math.random().toString(36).slice(2,8);
    if (CKEDITOR.instances[ta.id]) return;

    var inst = CKEDITOR.replace(ta.id);

    inst.on('instanceReady', function () {
      var flag = function (src) {
        window.datachange = true;
        console.log('datachange=true', {editor: ta.id, src});
        saveBtnEnable();
      };
      inst.on('change', function(){ flag('change'); });
      inst.on('key',    function(){ flag('key'); });
      inst.on('paste',  function(){ flag('paste'); });
      inst.on('afterCommandExec', function(){ flag('cmd'); });
    });
  }

  // istniejące
  document.querySelectorAll('textarea.ckenable').forEach(initEditor);

  // dynamiczne
  new MutationObserver(function (mutations) {
    mutations.forEach(function (m) {
      m.addedNodes.forEach(function (n) {
        if (n.nodeType !== 1) return;
        if (n.matches && n.matches('textarea.ckenable')) initEditor(n);
        n.querySelectorAll && n.querySelectorAll('textarea.ckenable').forEach(initEditor);
      });
    });
  }).observe(document.body, { childList: true, subtree: true });
});




function logme(tolog) {
	if (logenabled) {
		//console.log(tolog);
	}
}
function saveBtnEnable(){
	var saveData = document.getElementById('saveData');
	var saveDataEmail = document.getElementById('saveDataEmail');

	if (datachange === true) {
		if (saveData && saveData.classList) saveData.classList.remove('dn');
		if (saveDataEmail && saveDataEmail.classList) saveDataEmail.classList.remove('dn');
	} else {
		if (saveData && saveData.classList) saveData.classList.add('dn');
		if (saveDataEmail && saveDataEmail.classList) saveDataEmail.classList.add('dn');
	}
}





function aPDF(edno){//editor1
	var modwin= window.open('<?=$pathAdminSlash;?>pdf_uploader.php?id='+edno,'Pdf_Browser','width=1080,height=800');
}

// wczytaj raz, NA ZEWNĄTRZ $(document).ready)
function showHideProgressOnAction(mode) {
	let el = document.getElementById('aiProgressOverlay');

	if (!el) {
		el = document.createElement('div');
		el.id = 'aiProgressOverlay';
		el.className = 'progressdiv';
		el.style.display = 'none';

		const img = document.createElement('img');
		img.src = 'https://www.lettasafe.co.uk/admin_new_new/images/64x64.gif';

		el.appendChild(img);
		document.body.appendChild(el);
	}

	if (mode === 'show') {
		el.style.display = '';
	} else {
		el.style.display = 'none';
	}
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

      var card=aiClosest(btn,'.editorCard');
      if(card){
       var anyTa=card.querySelector('textarea.ckenable');
       var idxM=((anyTa&&anyTa.id)?anyTa.id:'').match(/(\d+)$/);
       var idx=idxM?idxM[1]:null;

       if(idx){
        var titleInp=document.querySelector('input[name="name_'+idx+'"]');
        var mtInp=document.querySelector('input[name="metaTitle_'+idx+'"]');
        var mdInp=document.querySelector('input[name="metaDescription_'+idx+'"]');

        if(titleInp && title){
         titleInp.value=title;
         titleInp.dispatchEvent(new Event('input',{bubbles:true}));
        }

        var product=document.getElementById('product');
        if(product){
         product.value=title||'';
         product.dispatchEvent(new Event('input',{bubbles:true}));
        }

        var mt=(res.meta_title || (res.result&&res.result.meta_title) || title || '').trim();
        var md=(res.meta_description || (res.result&&res.result.meta_description) || '').trim();

        if(mtInp){
         mtInp.value=mt;
         mtInp.dispatchEvent(new Event('input',{bubbles:true}));
        }
        if(mdInp){
         mdInp.value=md;
         mdInp.dispatchEvent(new Event('input',{bubbles:true}));
        }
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



	function openLinkPicker(target){
		var input = null;

		if (target && target.tagName === 'INPUT') {
			input = target;
		} else if (target && target.parentElement) {
			input = target.parentElement.querySelector('input[name^="url_"]');
		}

		if (!input) { alert('Nie znaleziono pola URL dla linku.'); return; }

		var picker = window.open('/admin_new_new/link_browserAI.php', 'LinkPicker', 'width=1000,height=700,scrollbars=yes');

		window.__receivePickedLink = function (url) {
			try {
				input.value = url;
				input.dispatchEvent(new Event('input', { bubbles: true }));
				if (picker && !picker.closed) picker.close();
			} catch (e) {}
		};
	}


function applyDataSetIdVisibility(ctx){
 const list=[ctx,...ctx.querySelectorAll('div[data-setid]')];
 list.forEach(el=>{
  if(!(el instanceof Element))return;
  if(!el.matches('div[data-setid]'))return;
  el.style.display='none';
  if(el.id===el.getAttribute('data-setid')) el.style.display='block';
 });
}



	function openImagePicker(btn) {
		var box = btn && btn.closest ? btn.closest('.image-url-wrapper') : null;
		if (!box && btn) box = btn.parentElement;

		var input = box ? box.querySelector('input[name^="image_"]') : null;
		var img   = box ? box.querySelector('img[id^="imagesrc_"]') : null;

		var picker = window.open(
			'/admin_new_new/image_uploader.php?mode=pick',
			'ImagePicker',
			'width=900,height=600,scrollbars=yes'
		);

		window.__receivePickedImage = function (url) {
			if (input) input.value = url;
			if (img) img.src = url || (typeof path !== 'undefined' ? path + 'images/addImg.png' : img.src);
			try { if (picker && !picker.closed) picker.close(); } catch (e) {}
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
};



window.prefillAIModal = function (rq) {
 if (!rq) return;

 var el;

 if (rq.type !== undefined) { el=document.getElementById('type'); if(el) el.value=rq.type; }
 if (rq.word_count !== undefined) { el=document.getElementById('word_count'); if(el) el.value=rq.word_count; }
 if (rq.product !== undefined) { el=document.getElementById('product'); if(el) el.value=rq.product; }
 if (rq.features !== undefined) { el=document.getElementById('features'); if(el) el.value=rq.features; }
 if (rq.audience !== undefined) { el=document.getElementById('audience'); if(el) el.value=rq.audience; }
 if (rq.tone !== undefined) { el=document.getElementById('tone'); if(el) el.value=rq.tone; }
 if (rq.meta_title !== undefined) { el=document.getElementById('meta_title'); if(el) el.value=rq.meta_title; }
 if (rq.meta_description !== undefined) { el=document.getElementById('meta_description'); if(el) el.value=rq.meta_description; }
 if (rq.title !== undefined && !rq.product) { el=document.getElementById('product'); if(el) el.value=rq.title; }
};


window.generateAITextFromModal = async function () {
	try {
		const aiModal = document.getElementById('aiModal');
		const isVisible = aiModal && getComputedStyle(aiModal).display !== 'none';

		// 1-szy klik (poza modalem)
		if (!isVisible) {
			const firstClickMode = (this && this.dataset && this.dataset.mode) ? this.dataset.mode : 'new';

			let targetContener = null;
			if (this && this.dataset && this.dataset.contener) {
				targetContener = this.dataset.contener;
			} else {
				const ce = this ? this.closest('.contentEditors') : null;
				targetContener = ce ? (ce.dataset.contener || null) : null;
			}

			if (aiModal) {
				aiModal.dataset.mode = firstClickMode;
				aiModal.dataset.contener = targetContener || '';
				aiModal.style.display = 'block';
			}

	if (firstClickMode === 'refine') {
		var ta = this && this.closest
			? this.closest('.editorCard') && this.closest('.editorCard').querySelector('textarea.ckenable')
			: null;
		window.currentEditorId = ta ? (ta.id || null) : null;
	} else {
		window.currentEditorId = null;
	}


			return;
		}

		// klik wewnątrz modala → generacja
		const mode = (this && this.dataset && this.dataset.mode) ? this.dataset.mode : ((aiModal && aiModal.dataset && aiModal.dataset.mode) ? aiModal.dataset.mode : 'new');
		const targetContener = (this && this.dataset && this.dataset.contener) ? this.dataset.contener : ((aiModal && aiModal.dataset && aiModal.dataset.contener) ? (aiModal.dataset.contener || null) : null);

		showHideProgressOnAction('show');

		const byId = (id) => document.getElementById(id);
		const val = function (id) {
   var el = document.getElementById(id);
   return el && el.value !== undefined && el.value !== null ? el.value : '';
  };

		const strip = (s) => (s || '').trim();

		const data = {
			type: val('type'),
			word_count: val('word_count'),
			product: val('product'),
			features: val('features'),
			audience: val('audience'),
			tone: val('tone'),
			meta_title: val('meta_title'),
			meta_description: val('meta_description'),
			images: [],
			return_request: true,
			origin: targetContener
		};

		// kolejność obrazków (nowe + stare)
	let seq = 1;
	document.querySelectorAll('#imageBlocksWrapper .imagesWrapper').forEach(function (wrap) {
		var url = strip(((wrap.querySelector('input[name^="image_"]') || {}).value) || '');
		var alt = strip(((wrap.querySelector('input[name^="alt_"]') || {}).value) || '');
		var link = strip(((wrap.querySelector('input[name^="url_"]') || {}).value) || '');
		var anchor = strip(((wrap.querySelector('input[name^="anchor_"]') || {}).value) || '');
		if (url || alt || link || anchor) data.images.push({ url: url, description: alt, link: link, anchor: anchor, seq: seq++ });
	});

	document.querySelectorAll('#imageBlocks .image-block').forEach(function (block) {
		var url = strip(((block.querySelector('input[name$="[url]"]') || {}).value) || '');
		var description = strip(((block.querySelector('input[name$="[description]"]') || {}).value) || '');
		var link = strip(((block.querySelector('input[name$="[link]"]') || {}).value) || '');
		if (url || description || link) data.images.push({ url: url, description: description, link: link, anchor: '', seq: seq++ });
	});


	if (mode === 'refine' && window.currentEditorId) {
		if (window.CKEDITOR && CKEDITOR.instances && CKEDITOR.instances[window.currentEditorId]) {
			data.base_text = CKEDITOR.instances[window.currentEditorId].getData();
		} else {
			var el = byId(window.currentEditorId);
			data.base_text = el ? el.value : '';
		}
		data.mode = 'refine';
	} else {
		data.base_text = '';
		data.mode = 'new';
	}


		const path = val('pathAdminSlash') || '/admin_new_new/';
		const resp = await fetch(path + 'generateAI.php', {
			method: 'POST',
			headers: { 'Content-Type': 'application/json' },
			body: JSON.stringify(data)
		});
		const result = await resp.json();

		// zapamiętaj request do ewentualnego prefillu
		window.lastAIRequest = (result && result.request) ? result.request : data;
		if (aiModal && getComputedStyle(aiModal).display !== 'none' && typeof window.prefillAIModal === 'function') {
			window.prefillAIModal(window.lastAIRequest);
		}

		// nadpisz pola modala wartościami z requestu (jeśli wróciły z backendu)
		if (result && result.request) {
			const rq = result.request;
			if (rq.type !== undefined) byId('type') && (byId('type').value = rq.type);
			if (rq.word_count !== undefined) byId('word_count') && (byId('word_count').value = rq.word_count);
			if (rq.product !== undefined) byId('product') && (byId('product').value = rq.product);
			if (rq.features !== undefined) byId('features') && (byId('features').value = rq.features);
			if (rq.audience !== undefined) byId('audience') && (byId('audience').value = rq.audience);
			if (rq.tone !== undefined) byId('tone') && (byId('tone').value = rq.tone);
			if (rq.meta_title !== undefined) byId('meta_title') && (byId('meta_title').value = rq.meta_title);
			if (rq.meta_description !== undefined) byId('meta_description') && (byId('meta_description').value = rq.meta_description);
		}

		let text = (result && result.text) ? result.text : '';
		text = text.replace(/^<h[1-3][^>]*>.*?<\/h[1-3]>/i, '').trim();

		const newId = (window.addEditor && typeof window.addEditor === 'function') ? window.addEditor(targetContener) : null;
		if (!newId) {
			if (aiModal) aiModal.style.display = 'none';
			showHideProgressOnAction('hide');
			return;
		}

		if (window.CKEDITOR && CKEDITOR.instances && CKEDITOR.instances[newId]) {
			CKEDITOR.instances[newId].setData(text);
		} else {
			setTimeout(() => {
				if (window.CKEDITOR && CKEDITOR.instances && CKEDITOR.instances[newId]) {
					CKEDITOR.instances[newId].setData(text);
				} else {
					const ta = byId(newId);
					if (ta) ta.value = text;
				}
			}, 50);
		}

		// autofill meta/title z wyniku
		function stripTags(s) { return (s || '').replace(/<[^>]*>/g, '').trim(); }
		function deriveTitleFrom(html) {
			const m = html.match(/<h[1-3][^>]*>(.*?)<\/h[1-3]>/i);
			return m ? stripTags(m[1]) : '';
		}

		const userTitle = strip(data.product);
		const userMT = strip(data.meta_title);
		const userMD = strip(data.meta_description);
		const resTitle = strip(result && result.title);
		const resMT = strip(result && result.meta_title);
		const resMD = strip(result && result.meta_description);
		const htmlHeading = deriveTitleFrom(text);
		const finalTitle = userTitle || resTitle || htmlHeading || '';
		const finalMT = userMT || resMT || finalTitle;
		const finalMD = userMD || resMD || '';

		const idxMatch = (newId.match(/(\d+)$/) || []);
		const idx = idxMatch.length ? idxMatch[1] : null;
		if (idx) {
			const titleInp = document.querySelector(`input[name="name_${idx}"]`);
			const mtInp = document.querySelector(`input[name="metaTitle_${idx}"]`);
			const mdInp = document.querySelector(`input[name="metaDescription_${idx}"]`);

			if (titleInp) titleInp.value = finalTitle;
			if (mtInp) mtInp.value = finalMT;
			if (mdInp) mdInp.value = finalMD;

			const prod = byId('product');
			if (prod) {
				prod.value = finalTitle;
				prod.dispatchEvent(new Event('input', { bubbles: true }));
			}
		}

		if (aiModal) aiModal.style.display = 'none';
		showHideProgressOnAction('hide');
	} catch (e) {
		console.error(e);
		showHideProgressOnAction('hide');
		alert('Generation failed.');
	}
};



 window.addEditor = addEditor;



 document.addEventListener('click', function (e) {
  const btn = e.target.closest('.contentEditors .editorCard:last-child .bt_adminGenerate');
  if (!btn) return;

  e.preventDefault();

  const mode = btn.dataset.mode || 'new';

  let contener = null;
  if (btn.dataset.contener) {
   contener = btn.dataset.contener;
  } else {
   const ce = btn.closest('.contentEditors');
   contener = ce ? (ce.dataset.contener || null) : null;
  }

  const aiModal = document.getElementById('aiModal');
  if (aiModal) {
   aiModal.dataset.mode = mode;
   aiModal.dataset.contener = contener || '';
   aiModal.style.display = 'block';
  }

  if (mode === 'refine') {
   var card = btn && btn.closest ? btn.closest('.editorCard') : null;
   var ta = card ? card.querySelector('textarea.ckenable') : null;
   window.currentEditorId = ta && ta.id ? ta.id : null;
  } else {
   window.currentEditorId = null;
  }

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

   btnNew.addEventListener('click',function(e){
    e.preventDefault();
    window.currentEditorId=null;

    var modal=document.getElementById('aiModal');
    if(modal){
     modal.dataset.mode='new';
     modal.style.display='block';
    }
   });

   btnRefine.addEventListener('click',function(e){
    e.preventDefault();
    window.currentEditorId=ta.id;

    var modal=document.getElementById('aiModal');
    if(modal){
     modal.dataset.mode='refine';
     modal.style.display='block';
    }
   });


   // Natychmiastowa inicjalizacja CKEditor + hooki datachange
   function initCK(id){
     if (!window.CKEDITOR || typeof CKEDITOR.replace !== 'function') return null;
     if (CKEDITOR.instances[id]) return CKEDITOR.instances[id];

     const inst = CKEDITOR.replace(id);

     const flag = function(src){
       window.datachange = true;
       try { console.log('datachange=true', {editor: id, src}); } catch(_){}
       saveBtnEnable();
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

 
	let priceOrderTotalInit = parseFloat((document.getElementById('priceOrderTotalInit') || {}).value || '0') || 0;


 function updateTotal(){
  let base = parseFloat((document.getElementById('productPrice') || {}).value) || 0;
  let customTotal = 0;

  document.querySelectorAll('input[name^="orderxf"][name$="[0]"]').forEach(function(inp){
   let val = parseFloat((inp.value || '').replace(',', '.'));
   if(!isNaN(val)) customTotal += val;
  });

  let finalTotal = (base + customTotal).toFixed(2);

  var pt = document.getElementById('priceTotal');
  if(pt) pt.value = finalTotal;

  var pt2 = document.getElementById('priceTotal2');
  if(pt2) pt2.textContent = finalTotal;
 }



 document.addEventListener('input', function (e) {
  if (e.target && e.target.matches('input[name^="orderxf"][name$="[0]"]')) {
   updateTotal();
  }
 });


 document.querySelectorAll('.toggle-label').forEach(label => {
  label.style.cursor = 'pointer';

  label.addEventListener('click', function () {
   const submenuId = this.dataset.toggle;
   const submenu = document.getElementById(submenuId);
   const arrow = this.querySelector('.arrow-icon');

   if (!submenu) return;

   const isVisible = getComputedStyle(submenu).display !== 'none';

   if (isVisible) {
    submenu.style.height = submenu.scrollHeight + 'px';
    submenu.offsetHeight; // force reflow
    submenu.style.transition = 'height 200ms';
    submenu.style.height = '0';
    setTimeout(() => {
     submenu.style.display = 'none';
     submenu.style.height = '';
     submenu.style.transition = '';
    }, 200);
    if (arrow) arrow.innerHTML = '&#x25BA;'; // ►
   } else {
    submenu.style.display = 'block';
    const h = submenu.scrollHeight;
    submenu.style.height = '0';
    submenu.offsetHeight;
    submenu.style.transition = 'height 200ms';
    submenu.style.height = h + 'px';
    setTimeout(() => {
     submenu.style.height = '';
     submenu.style.transition = '';
    }, 200);
    if (arrow) arrow.innerHTML = '&#x25BC;'; // ▼
   }
  });
 });


function toggleProcDateDiv(){
 let selEl = document.querySelector('input[name="process"]:checked');
 let selected = selEl ? selEl.value : null;

 if(selected === 'Y'){
  const now = new Date();
  const year = now.getFullYear();
  const month = String(now.getMonth()+1).padStart(2,'0');
  const day = String(now.getDate()).padStart(2,'0');
  const hours = String(now.getHours()).padStart(2,'0');
  const minutes = String(now.getMinutes()).padStart(2,'0');
  const fullDateTime = year+'-'+month+'-'+day+' '+hours+':'+minutes;

  const inp = document.querySelector('input[name="procDate"]');
  if(inp) inp.value = fullDateTime;

  const div = document.getElementById('procDateDiv');
  if(div) div.style.display = 'block';
 }else{
  const div = document.getElementById('procDateDiv');
  if(div) div.style.display = 'none';
 }
}


 
	toggleProcDateDiv();
 
 document.addEventListener('change', function (e) {
  if (e.target && e.target.matches('input[name="process"]')) {
   toggleProcDateDiv();
  }
 });


 document.addEventListener('click', function (e) {
  const btn = e.target.closest('[id^="xfimgupload_xf_"]');
  if (!btn) return;

  const idel = btn.id;
  const restparts = idel.split('xfimgupload_xf_').filter(Boolean);
  const idx = restparts[0];

  const myForm = document.getElementById('actionForm');
  const img_maxsize = (document.getElementById('imageMaxSize' + idx) || {}).value || '';
  const img_ratio = (document.getElementById('imageResizeRatio' + idx) || {}).value || '';
  const img_xfid = (document.getElementById('pidxf' + idx) || {}).value || '';
  const fileUploadSettingId = (document.getElementById('fileUploadSettingId' + idx) || {}).value || '';

  const fileInput = document.getElementById('xfFile_xf_' + idx);
  const file_data = fileInput && fileInput.files ? fileInput.files[0] : null;


  const form_data = new FormData(myForm);
  form_data.append('pidxf', img_xfid);
  form_data.append('maxSizeImagepx', img_maxsize);
  form_data.append('maxSizeImageRatio', img_ratio);
  form_data.append('fileNamePrefix', ((document.getElementById('fileNamePrefixXF') || {}).value || '') + idx);
  form_data.append('fileUploadSettingId', fileUploadSettingId);
  form_data.append('returnURL', window.location.href);
  form_data.append('cmd', 'xfupload');
  form_data.append('file', file_data);

  const action = ((document.getElementById('pathAdminSlash') || {}).value || '') + 'uploadDeleteImage.php';
  myForm.setAttribute('action', action);


  fetch(action, {
   method: 'POST',
   body: form_data
  })
  .then(r => r.json())
  .then(data => {
   logme(data);

   if (fileInput) fileInput.value = '';

   const img1 = document.getElementById('imgProdHint' + data.pidxf);
   const img2 = document.getElementById('previewimgProdHint' + data.pidxf);
   if (img1) img1.src = data.imgPath;
   if (img2) img2.src = data.imgPath;

   const imgInp = document.getElementById('imageProduct' + data.pidxf);
   if (imgInp) imgInp.value = data.imgName;

   const hintBtn = document.getElementById('hintimage' + data.pidxf + 'P');
   if (hintBtn) hintBtn.removeAttribute('disabled');

   document.querySelectorAll('.xfImageWrapper' + data.pidxf).forEach(el => el.style.display = 'none');
   document.querySelectorAll('.fileFCustom').forEach(el => el.style.display = 'flex');
   document.querySelectorAll('.fileChosen').forEach(el => el.style.display = 'none');

   const delBtn = document.getElementById('delXFProdImage' + data.pidxf);
   if (delBtn) delBtn.classList.remove('dn');

   logme('s');
  })
  .catch(err => {
   logme(err);
  });
 });


 document.querySelectorAll('input[data-set]').forEach(inp => {
  if (inp.value === inp.getAttribute('data-set')) inp.checked = true;
 });

 document.querySelectorAll('div[data-setid]').forEach(div => {
  div.style.display = 'none';
  if (div.id === div.getAttribute('data-setid')) div.style.display = 'block';
 });

 const bulk = document.getElementById('bulkSelection');
 if (bulk) bulk.style.display = 'none';

 document.querySelectorAll('[id^="imagesWrapper_"][id$="_0"]').forEach(el => {
  el.style.display = 'none';
 });

 document.querySelectorAll('[id^="imagesWrapper_"]').forEach(el => {
  if ((el.getAttribute('data-id') || '') !== '' && (el.getAttribute('data-mode') || '') === 'single') {
   el.style.display = 'block';
  }
 });

 var basePrice = parseFloat((document.getElementById('basePriceDisplay') || {}).value) || 0;


 document.querySelectorAll('.subProdMenu .paddedMenu').forEach(el => el.classList.remove('pmenuActive'));
 document.querySelectorAll('.pm').forEach(el => el.style.display = 'none');

 w = 20;

 const prodPriceDisplay = document.getElementById('prodPriceDisplay');
 if (prodPriceDisplay) prodPriceDisplay.innerHTML = '<span class="pDetailsPricePound">' + pSign + '</span>' + parseFloat(basePrice).toFixed(2);

 document.querySelectorAll('[id^="xfd_"]').forEach(el => el.classList.remove('db'));

	var idFirst = (document.getElementById('firstXFG') || {}).value;
	if (idFirst !== undefined && idFirst !== null) {
		var el = document.getElementById('xfd_' + idFirst);
		if (el && el.classList) el.classList.add('db');
	}



 /*tabs*/
 document.querySelectorAll('.artTabLinks,.artTabLinksProd').forEach(el => {
  el.addEventListener('click', function () {
   document.querySelectorAll('.artTabLinks,.artTabLinksProd').forEach(x => x.classList.remove('tb_active'));
   this.classList.add('tb_active');
  });
 });
 /*tabs end*/

	var delivered = (document.querySelector('input[name="delivered"]') || {}).value;

 const delDateDiv = document.getElementById('delDateDiv');
 if (delDateDiv) delDateDiv.style.display = (delivered === 'Y') ? 'block' : 'none';
 
 function toggleDelDateDiv() {
  let selectedVal = (document.querySelector('input[name="delivered"]:checked') || {}).value;


  if (selectedVal === 'Y') {
   const now = new Date();
   const year = now.getFullYear();
   const month = String(now.getMonth() + 1).padStart(2, '0');
   const day = String(now.getDate()).padStart(2, '0');
   const hours = String(now.getHours()).padStart(2, '0');
   const minutes = String(now.getMinutes()).padStart(2, '0');
   const fullDateTime = `${year}-${month}-${day} ${hours}:${minutes}`;

   const inp = document.querySelector('input[name="delDate"]');
   if (inp) inp.value = fullDateTime;

   const div = document.getElementById('delDateDiv');
   if (div) div.style.display = 'block';
  } else {
   const div = document.getElementById('delDateDiv');
   if (div) div.style.display = 'none';
  }
 }

 
	toggleDelDateDiv();
 
 document.addEventListener('change', function (e) {
  if (e.target && e.target.matches('input[name="delivered"]')) {
   toggleDelDateDiv();
  }
 });

 document.addEventListener('click', function (e) {
  const backbt = e.target.closest('input[type="button"][value="Back"]');
  if (!backbt) return;

  if (datachange) {
   showMessageAlert(
    {
     closeStatus: 'hide',
     dataReloadURL: '',
     notifHeader: 'Confirm please',
     notifMessage: 'Do you want to SAVE all changes?'
    },
    'YN'
   );

   e.preventDefault();

   const btnY = document.getElementById('bttnY');
   const btnN = document.getElementById('bttnN');

   if (btnY) {
    btnY.onclick = function () {
     const msg = document.getElementById('message');
     if (msg) msg.style.display = 'none';
     var el = document.getElementById('saveData'); if (el) el.click();

    };
   }

   if (btnN) {
    btnN.onclick = function () {
     const msg = document.getElementById('message');
     if (msg) msg.style.display = 'none';

     const url = backbt.getAttribute('data-onclick');
     if (url) window.location.replace(url);
    };
   }
  } else {
   const url = backbt.getAttribute('data-onclick');
   if (url) window.location.replace(url);
  }
 });


	document.addEventListener('mouseup', function (e) {
  const containers = document.querySelectorAll('.actionbox');

  containers.forEach(container => {
   if (container !== e.target && !container.contains(e.target)) {
    container.style.display = 'none';
   }
  });
 });

 var delay = 1000;
 var setTimeoutConst;

 document.querySelectorAll('.actionbox').forEach(box => {
  box.addEventListener('mouseenter', function () {
   clearTimeout(setTimeoutConst);
  });

  box.addEventListener('mouseleave', function () {
   setTimeoutConst = setTimeout(function () {
    document.querySelectorAll('.actionbox').forEach(b => {
     b.style.display = 'none';
    });
   }, delay);
  });
 });
 

 document.addEventListener('click', function (e) {
  const btn = e.target.closest('[id^="sendQReply"]');
  if (!btn) return;

  const idel = btn.id;
  const restparts = idel.split('sendQReply').filter(Boolean);
  const url = window.location.href;

  const myForm = document.getElementById('actionForm');
  const form_data = new FormData(myForm);

  // form_data.append('uniqueID', restparts[0]);
  form_data.set('cmd', 'questionReply');
  form_data.set('returnURL', url);

	const action =
		((document.getElementById('pathAdminSlash') || {}).value || '') +
		((document.getElementById('fileSystem') || {}).value || '') +
		'/process.php';


  myForm.setAttribute('action', action);
  sendAjaxAction(form_data);
 });

 
 document.addEventListener('click', function (e) {
  const btn = e.target.closest('[id^="convertAnswered"]');
  if (!btn) return;

  const idel = btn.id;
  const restparts = idel.split('convertAnswered').filter(Boolean);
  const url = window.location.href;

  const myForm = document.getElementById('actionForm');
  const form_data = new FormData(myForm);

  // form_data.append('uniqueID', restparts[0]);
  form_data.set('cmd', 'convertAnswered');
  form_data.set('returnURL', url);

	const action =
		((document.getElementById('pathAdminSlash') || {}).value || '') +
		((document.getElementById('fileSystem') || {}).value || '') +
		'/process.php';


  myForm.setAttribute('action', action);
  sendAjaxAction(form_data);
 });

 document.addEventListener('click', function (e) {
  const btn = e.target.closest('#requestIP,#verifyIP,#login');
  if (!btn) return;

  const idClicked = btn.id;
  const myForm = document.getElementById('actionForm');
  const form_data = new FormData(myForm);

  form_data.append('cmd', idClicked);
  sendAjaxAction(form_data);

  const cfc = document.getElementById('codeformcontainer');
  if (cfc) cfc.classList.remove('dn');
 });

 
 
 document.addEventListener('click', function (e) {
  const sa = e.target.closest('[id^="saction_"]');
  if (sa) {
   const box = sa.querySelector('.sactionbox');
   if (box) box.style.display = 'block';
  }
 });

 document.addEventListener('click', function (e) {
  const a = e.target.closest('[id^="action_"]');
  if (a) {
   const box = a.querySelector('.actionbox');
   if (box) box.style.display = 'block';
  }
 });

 document.addEventListener('change', function (e) {
  if (e.target && e.target.matches('input[name="user_entry"]')) {
   const checked = (document.querySelector('input[name="user_entry"]:checked') || {}).value;
   const rs = document.getElementById('restSettings');
   if (rs) rs.style.display = (checked === 'Y') ? 'block' : 'none';
  }
 });

 function hideConfirmButtons() {
  const nb = document.querySelector('#message .notifButtons');
  if (nb) nb.style.display = 'none';
 }


 

 function sendAjaxAction(form_data) {
  hideConfirmButtons();

  const el = document.getElementById('actionForm');
  const action = el ? el.getAttribute('action') : '';


  fetch(action, {
   method: 'POST',
   body: form_data
  })
  .then(r => r.json())
  .then(data => {
   console.log(data);

   if (data && data.reload === 'Y') {
    if (data.returnURL && data.returnURL.length > 0) window.location.replace(data.returnURL);
   } else {
    if (data && Array.isArray(data.removerecordsIDs) && data.removerecordsIDs.length > 0) {
     data.removerecordsIDs.forEach(val => {
      var el = document.getElementById(val);
      if (el) el.remove();
     });

    }

    showMessageAlert(data);

    document.querySelectorAll('.errorBorderRed').forEach(el => el.classList.remove('errorBorderRed'));

    if (data && Array.isArray(data.firldsRed)) {
     data.firldsRed.forEach(val => {
      var el = document.getElementById(val);
      if (el && el.parentElement) el.parentElement.classList.add('errorBorderRed');
     });
    }

   }
  })
  .catch(err => {
   console.log(err);
  });
 }


function showMessageAlert(datares, mode = "") {
	const msg = document.getElementById('message');
	if (!msg) return;

	if (datares.closeStatus === 'hide') {
		const closeX = msg.querySelector('.closeX');
		if (closeX) closeX.style.display = 'none';
	}

	const hdr = msg.querySelector('.notifHeader');
	if (hdr) hdr.innerHTML = datares.notifHeader;

	const body = msg.querySelector('.notifMessage');
	if (body) body.innerHTML = datares.notifMessage;

	if (mode === 'YN') {
		const btns = msg.querySelector('.notifButtons');
		if (btns) btns.style.display = 'inline-flex';
	}

	msg.style.display = 'block';
}



document.addEventListener('click', function (e) {
	const btn = e.target.closest('#uploadCSVproducts, #uploadCSVxtrafields');
	if (!btn) return;

	document.querySelectorAll('.csvUploadWraper').forEach(el => {
		el.style.display = 'block';
	});
});

document.querySelectorAll('[id^="ssh"]:not([id$="_0"])').forEach(el => {
	el.classList.add('dnn');
});

document.addEventListener('click', function (e) {
	const arrow = e.target.closest('.upsellArrowS');
	if (!arrow) return;

	const id = arrow.getAttribute('data-ssh');
	const target = document.getElementById(id);
	if (!target) return;

	if (target.classList.contains('dnn')) {
		target.classList.remove('dnn');
		arrow.classList.remove('upsellArrowOff');
		arrow.classList.add('upsellArrowOn');
	} else {
		target.classList.add('dnn');
		arrow.classList.remove('upsellArrowOn');
		arrow.classList.add('upsellArrowOff');
	}
});


document.addEventListener('click', function (e) {
	const btn = e.target.closest('[id^="fileFCustomImg"]');
	if (!btn) return;

	const idel = btn.id;
	const restparts = idel.split('fileFCustomImg').filter(Boolean);

	document.querySelectorAll('[class^="xfImageWrapper"]').forEach(el => {
		el.style.display = 'none';
	});

	document.querySelectorAll('.xfImageWrapper' + restparts[0]).forEach(el => {
		el.style.display = 'block';
	});
});

 document.addEventListener('change', function (e) {
  const inp = e.target.closest('[id^="xfFile"]');
  if (!inp) return;

  const idel = inp.id;
  const restparts = idel.split('_').filter(Boolean);

  const diffsel = restparts[1];
  const dpid = restparts[2];
  const dupsellid = restparts[3];
  const dxfid = restparts[4];

  const file = inp.files && inp.files[0];
  if (!file) return;

  const nameInp = document.getElementById('fileN_' + diffsel + '_' + dpid + '_' + dupsellid + '_' + dxfid);
  if (nameInp) nameInp.value = file.name;

  const chosen = document.getElementById('fileChosen_' + diffsel + '_' + dpid + '_' + dupsellid + '_' + dxfid);
  if (chosen) chosen.style.display = 'flex';

  const custom = document.getElementById('fileFCustom_' + diffsel + '_' + dpid + '_' + dupsellid + '_' + dxfid);
  if (custom) custom.style.display = 'none';
 });


 document.addEventListener('click', function (e) {
  const btn = e.target.closest('.closeXF');
  if (!btn) return;

  const parent = btn.parentElement;
  if (parent) parent.style.display = 'none';

  document.querySelectorAll('[id^="file"]').forEach(inp => {
   if ('value' in inp) inp.value = '';
  });
 });

 function updateImgsToSave(diffsel) {
  if (diffsel !== 'img' && diffsel !== 'boximg') {
   const nodes = document.querySelectorAll(`[id^="srcHolderFileName_${diffsel}_"]:not([id^="srcHolderFileName_${diffsel}_0"])`);
   const imgs = Array.from(nodes).map(n => (n.textContent || '').trim() || null).filter(Boolean).join(',');

   if (diffsel === 'prod') {
    const is = document.getElementById('imagesSave');
    if (is) is.value = imgs;
   }
  }
 }

 document.querySelectorAll('[id^="srcImageHolder_"]').forEach(img => {
  img.dispatchEvent(new Event('load'));
 });

 var el = document.getElementById('srcImageHolder0');
	if (el) el.dispatchEvent(new Event('load'));



 document.addEventListener('load', function (e) {
  const el = e.target;
  if (!el || !el.id || !el.id.startsWith('srcImageHolder_')) return;

  const idel = el.id;
  const restparts = idel.split('_').filter(Boolean);
  const diffsel = restparts[1];
  const diffid = restparts[2];

  updateImgsToSave(diffsel);

  const fileF = document.getElementById('fileFCustom_' + diffsel);
  if (fileF) fileF.style.display = 'flex';

  const fileC = document.getElementById('fileChosen_' + diffsel);
  if (fileC) fileC.style.display = 'none';

  const wrap0 = document.getElementById('imagesWrapper_' + diffsel + '_0');
  if (wrap0 && (wrap0.getAttribute('data-id') || '') !== '' && (wrap0.getAttribute('data-mode') || '') === 'single') {
   wrap0.style.display = 'block';
  }
 }, true);

 document.querySelectorAll('[id^="delXFProdImage"]').forEach((el) => {
  el.addEventListener('click', function () {
   const idel = this.id;
   const restparts = idel.split('delXFProdImage').filter(Boolean);
   const restparts2 = (restparts[0] || '').split('_').filter(Boolean);
   idXF = restparts2[0];
   idProd = restparts2[1];
   img_xfid = restparts[0];

   const myForm = document.querySelector('#actionForm');
   const form_data = new FormData(myForm);
   form_data.append('pidxf', img_xfid);

   const imgInput = document.querySelector('#imageProduct' + img_xfid);
   form_data.append('delImageName', (imgInput ? imgInput.value : '').trim());

   form_data.append('keepImageName', '');
   form_data.append('diffsel', diffsel);
   form_data.append('cmd', 'deleteXFImage');

   document.querySelector('#actionForm').setAttribute(
    'action',
    document.querySelector('#pathAdminSlash').value + 'uploadDeleteImage.php'
   );

   showMessageAlert(
    { closeStatus: 'hide', dataReloadURL: '', notifHeader: 'Confirm please', notifMessage: 'Do you really want to Delete it?' },
    'YN'
   );

   var el = document.querySelector('#bttnY');
   if (el) el.addEventListener('click', async function onY() {
    const msg = document.querySelector('#message');
    if (msg) msg.style.display = 'none';

    try {
     const res = await fetch(document.querySelector('#actionForm').getAttribute('action'), {
      method: 'POST',
      body: form_data,
      credentials: 'same-origin'
     });
     const data = await res.json();

     const fileEl = document.querySelector('#file');
     if (fileEl) fileEl.value = '';

     const hintN = document.querySelector('#hintimage' + data['pidxf'] + 'N');
     if (hintN) hintN.checked = true;

     const imageProd = document.querySelector('#imageProduct' + data['pidxf']);
     if (imageProd) imageProd.value = '';

     const imgProdHint = document.querySelector('#imgProdHint' + data['pidxf']);
     if (imgProdHint) imgProdHint.setAttribute('src', data['imgPath']);

     const previewImg = document.querySelector('#previewimgProdHint' + data['pidxf']);
     if (previewImg) previewImg.setAttribute('src', data['imgPath']);

     const newImgName = document.querySelector('#newImgName' + data['pidxf']);
     if (newImgName) {
      newImgName.value = '';
      newImgName.dispatchEvent(new Event('change', { bubbles: true }));
     }

     const existImgName = document.querySelector('#existImgName' + data['pidxf']);
     if (existImgName) existImgName.value = '';

     const delBtn = document.querySelector('#delXFProdImage' + data['pidxf']);
     if (delBtn) delBtn.classList.add('dn');
    } catch (e) {
     logme(e);
    }
   }, { once: true });

   var el = document.querySelector('#bttnN');
   if (el) el.addEventListener('click', function onN() {
    var msg = document.querySelector('#message');
    if (msg) msg.style.display = 'none';
   }, { once: true });

  });
 });

 document.querySelectorAll('[id^="old_parcelT_"]').forEach((el) => {
  el.addEventListener('click', function () {
   const idel = this.id;
   const restparts = idel.split('old_parcelT_').filter(Boolean);

   const oldEl = document.querySelector('#old_parcelT_' + restparts);
   if (oldEl) oldEl.style.display = 'none';

   const editEl = document.querySelector('#editparcelT_' + restparts);
   if (editEl) editEl.style.display = 'none';

   const parcelEl = document.querySelector('#parcelT_' + restparts);
   if (parcelEl) {
    parcelEl.style.border = '2px solid #00cc00';
    parcelEl.style.display = '';
   }

   const saveEl = document.querySelector('#saveparcelT_' + restparts);
   if (saveEl) saveEl.style.display = '';
  });
 });

 document.querySelectorAll('[id^="editparcelT_"]').forEach((el) => {
  el.addEventListener('click', function () {
   const idel = this.id;
   const restparts = idel.split('editparcelT_').filter(Boolean);

   const oldEl = document.querySelector('#old_parcelT_' + restparts);
   if (oldEl) oldEl.style.display = 'none';

   const editEl = document.querySelector('#editparcelT_' + restparts);
   if (editEl) editEl.style.display = 'none';

   const parcelEl = document.querySelector('#parcelT_' + restparts);
   if (parcelEl) {
    parcelEl.style.border = '2px solid #00cc00';
    parcelEl.style.display = '';
   }

   const saveEl = document.querySelector('#saveparcelT_' + restparts);
   if (saveEl) saveEl.style.display = '';
  });
 });

 document.querySelectorAll('[id^="saveparcelT_"]').forEach((el) => {
  el.addEventListener('click', function () {
   const idel = this.id;
   const restparts = idel.split('saveparcelT_').filter(Boolean);

   document.querySelector('#actionForm').setAttribute(
    'action',
    document.querySelector('#pathAdminSlash').value + document.querySelector('#fileSystem').value + '/process.php'
   );

   const myForm = document.querySelector('#actionForm');
   const form_data = new FormData(myForm);

   const oldVal = (document.querySelector('#old_parcelT_' + restparts) || {}).value || '';
   const newVal = (document.querySelector('#parcelT_' + restparts) || {}).value || '';


   form_data.append('old_parcelType', oldVal);
   form_data.append('parcelType', newVal);
   form_data.append('cmd', 'saveItem');
   form_data.append('uniqueID', restparts);

   sendAjaxAction(form_data);
  });
 });

  var btn = document.querySelector('#addparcelT_0');
  if (btn) btn.addEventListener('click', function () {
   var form = document.querySelector('#actionForm');
   if (form) {
    form.setAttribute(
     'action',
     ((document.querySelector('#pathAdminSlash') || {}).value || '') +
     ((document.querySelector('#fileSystem') || {}).value || '') +
     '/process.php'
    );

    var form_data = new FormData(form);
    form_data.append('parcelType', (document.querySelector('#parcelType0') || {}).value || '');
    form_data.append('cmd', 'insertItem');

    sendAjaxAction(form_data);
   }
  });



 document.querySelectorAll('[id^="deleteDefImgName_"]').forEach(function(btn){
  btn.addEventListener('click',function(){
   var idel=btn.id;
   var restparts=idel.split('_').filter(Boolean);
   var diffsel=restparts[1];
   var diffid=restparts[2];

   var myForm=document.getElementById('actionForm');
   var form_data=new FormData(myForm);

   var newEl=document.getElementById('newImgName_'+diffsel+'_'+diffid);
   var existEl=document.getElementById('existImgName_'+diffsel+'_'+diffid);

   var newVal=newEl ? newEl.value.trim() : '';
   if(newVal) form_data.append('delImageName',newVal);
   else form_data.append('delImageName',existEl ? existEl.value.trim() : '');

   form_data.append('diffsel',diffsel);
   form_data.append('diffid',diffid);
   form_data.append('cmd','delete');

   myForm.setAttribute('action',document.getElementById('pathAdminSlash').value+'uploadDeleteImage.php');

   showMessageAlert({closeStatus:'hide',dataReloadURL:'',notifHeader:'Confirm please',notifMessage:'Do you really want to Delete it?'},'YN');

   var y=document.getElementById('bttnY');
   var n=document.getElementById('bttnN');

   function onY(){
    document.getElementById('message').style.display='none';

    fetch(myForm.getAttribute('action'),{
     method:'POST',
     body:form_data
    })
    .then(function(res){return res.json();})
    .then(function(data){
     var fn=document.getElementById('srcHolderFileName_'+data.diffsel+'_'+diffid); if(fn)fn.innerHTML='';
     var im=document.getElementById('srcImageHolder_'+data.diffsel+'_'+diffid); if(im){ im.setAttribute('src',''); im.style.display='none'; }

     var nn=document.getElementById('newImgName_'+data.diffsel+'_'+diffid);
     if(nn){ nn.value=''; nn.dispatchEvent(new Event('change',{bubbles:true})); }

     var ex=document.getElementById('existImgName_'+data.diffsel+'_'+diffid); if(ex)ex.value='';
     var iw=document.getElementById('imagesWrapper_'+data.diffsel+'_'+diffid); if(iw)iw.style.display='none';

     document.querySelectorAll('[id^="imgDefaultHint"]').forEach(function(el){
      el.setAttribute('src',data.imgPath);
     });
    })
    .catch(function(err){
     logme(err);
    });

    y.removeEventListener('click',onY);
    n.removeEventListener('click',onN);
   }

   function onN(){
    document.getElementById('message').style.display='none';
    y.removeEventListener('click',onY);
    n.removeEventListener('click',onN);
   }

   y.addEventListener('click',onY);
   n.addEventListener('click',onN);
  });
 });



 document.querySelectorAll('[id^="gr_imagesWrapper_"]').forEach(function(box){
  box.addEventListener('click',function(e){
   var btn=e.target.closest('[id^="deleteImgName_"]');
   if(!btn || !box.contains(btn))return;

   var idel=btn.id;
   logme(idel);

   var restparts=idel.split('_').filter(Boolean);
   var diffsel=restparts[1];
   var diffid=restparts[2];

   var myForm=document.getElementById('actionForm');
   var form_data=new FormData(myForm);

   var newEl=document.getElementById('newImgName_'+diffsel+'_'+diffid);
   var existEl=document.getElementById('existImgName_'+diffsel+'_'+diffid);

   var newVal=newEl ? newEl.value.trim() : '';
   if(newVal) form_data.append('delImageName',newVal);
   else form_data.append('delImageName',existEl ? existEl.value.trim() : '');

   form_data.append('diffsel',diffsel);
   form_data.append('diffid',diffid);
   form_data.append('cmd','delete');

   myForm.setAttribute('action',document.getElementById('pathAdminSlash').value+'uploadDeleteImage.php');

   showMessageAlert({closeStatus:'hide',dataReloadURL:'',notifHeader:'Confirm please',notifMessage:'Do you really want to Delete it?'},'YN');

   var y=document.getElementById('bttnY');
   var n=document.getElementById('bttnN');

   function onY(){
    document.getElementById('message').style.display='none';

    fetch(myForm.getAttribute('action'),{
     method:'POST',
     body:form_data
    })
    .then(function(res){return res.json();})
    .then(function(data){
     var f=document.getElementById('file_'+diffsel); if(f)f.value='';

     var fn=document.getElementById('srcHolderFileName_'+data.diffsel+'_'+data.diffid); if(fn)fn.innerHTML='';
     var im=document.getElementById('srcImageHolder_'+data.diffsel+'_'+data.diffid); if(im){ im.setAttribute('src',''); im.style.display='none'; }

     var nn=document.getElementById('newImgName_'+data.diffsel+'_'+data.diffid);
     if(nn){ nn.value=''; nn.dispatchEvent(new Event('change',{bubbles:true})); }

     var ex=document.getElementById('existImgName_'+data.diffsel+'_'+data.diffid); if(ex)ex.value='';

     var iw=document.getElementById('imagesWrapper_'+data.diffsel+'_'+data.diffid); if(iw)iw.style.display='none';

     document.querySelectorAll('[id^="imgDefaultHint"]').forEach(function(el){
      el.setAttribute('src',data.imgPath);
     });
    })
    .catch(function(err){
     logme(err);
    });

    y.removeEventListener('click',onY);
    n.removeEventListener('click',onN);
   }

   function onN(){
    document.getElementById('message').style.display='none';
    y.removeEventListener('click',onY);
    n.removeEventListener('click',onN);
   }

   y.addEventListener('click',onY);
   n.addEventListener('click',onN);
  });
 });

 document.querySelectorAll('[id^="defaultpay_"]').forEach(function(el){
  el.addEventListener('click',function(){
   var idel=el.id;
   var restparts=idel.split('defaultpay_').filter(Boolean);

   var myForm=document.getElementById('actionForm');
   myForm.setAttribute('action',document.getElementById('pathAdminSlash').value+document.getElementById('fileSystem').value+'/process.php');

   var form_data=new FormData(myForm);
   form_data.append('cmd','setDefaultPay');
   form_data.append('uniqueID',restparts[0]);

   sendAjaxAction(form_data);
  });
 });

 document.querySelectorAll('[id^="removeItem"]').forEach(function(el){
  el.addEventListener('click',function(){
   var idel=el.id;
   var restparts=idel.split('removeItem').filter(Boolean);
   var restparts2=restparts[0].split('_').filter(Boolean);

   var myForm=document.getElementById('actionForm');
   myForm.setAttribute('action',document.getElementById('pathAdminSlash').value+document.getElementById('fileSystem').value+'/process.php');

   document.getElementById('fileSystem').value=el.getAttribute('data-fileSystem');

   var form_data=new FormData(myForm);
   form_data.append('id_sec',restparts2[0]);
   form_data.append('uniqueID',restparts2[1]);
   form_data.append('cmd','removeItemFromSection');

   showMessageAlert({closeStatus:'hide',dataReloadURL:'',notifHeader:'Confirm please',notifMessage:'Do you really want to remove it from this section?'},'YN');

   var y=document.getElementById('bttnY');
   var n=document.getElementById('bttnN');

   function onY(){
    document.getElementById('message').style.display='none';
    sendAjaxAction(form_data);
    y.removeEventListener('click',onY);
    n.removeEventListener('click',onN);
   }
   function onN(){
    document.getElementById('message').style.display='none';
    y.removeEventListener('click',onY);
    n.removeEventListener('click',onN);
   }

   y.addEventListener('click',onY);
   n.addEventListener('click',onN);
  });
 });


 document.querySelectorAll('[id^="deleteItem"]').forEach(function(el){
  el.addEventListener('click',function(){
   var idel=el.id;
   var restparts=idel.split('deleteItem').filter(Boolean);

   var fs=el.getAttribute('data-fileSystem');
   if(fs!==null)document.getElementById('fileSystem').value=fs;

   var xf=el.getAttribute('data-xfUploadId');
   if(xf!==null)document.getElementById('fileUploadSettingId_img').value=xf;

   var myForm=document.getElementById('actionForm');
   var form_data=new FormData(myForm);
   form_data.append('uniqueID',restparts[0]);
   form_data.append('cmd','deleteItem');

   var returnsid=el.getAttribute('data-returnsid');
   if(returnsid!==null)form_data.append('urlTail',returnsid);

   var retpage=el.getAttribute('data-retpage');
   if(retpage!==null)form_data.append('returnURL',retpage);

   var checksum=el.getAttribute('data-checksum');
   if(checksum!==null)form_data.append('checkSum',checksum);

   myForm.setAttribute('action',document.getElementById('pathAdminSlash').value+document.getElementById('fileSystem').value+'/process.php');

   showMessageAlert({closeStatus:'hide',dataReloadURL:'',notifHeader:'Confirm please',notifMessage:'Do you really want to Delete it?'},'YN');

   var y=document.getElementById('bttnY');
   var n=document.getElementById('bttnN');

   function onY(){
    document.getElementById('message').style.display='none';
    sendAjaxAction(form_data);
    y.removeEventListener('click',onY);
    n.removeEventListener('click',onN);
   }
   function onN(){
    document.getElementById('message').style.display='none';
    y.removeEventListener('click',onY);
    n.removeEventListener('click',onN);
   }

   y.addEventListener('click',onY);
   n.addEventListener('click',onN);
  });
 });

 document.querySelectorAll('[id^="delSection"]').forEach(function(el){
  el.addEventListener('click',function(){
   var idel=el.id;
   var restparts=idel.split('delSection').filter(Boolean);

   var myForm=document.getElementById('actionForm');
   var form_data=new FormData(myForm);
   form_data.append('uniqueID',restparts[0]);
   form_data.append('cmd','deleteSection');

   var returnsid=el.getAttribute('data-returnsid');
   if(returnsid!==null)form_data.append('urlTail',returnsid);

   var checksum=el.getAttribute('data-checksum');
   if(checksum!==null)form_data.append('checkSum',checksum);

   myForm.setAttribute('action',document.getElementById('pathAdminSlash').value+document.getElementById('fileSystem').value+'/process.php');

   showMessageAlert({closeStatus:'hide',dataReloadURL:'',notifHeader:'Confirm please',notifMessage:'Do you really want to Delete it?'},'YN');

   var y=document.getElementById('bttnY');
   var n=document.getElementById('bttnN');

   function onY(){
    document.getElementById('message').style.display='none';
    sendAjaxAction(form_data);
    y.removeEventListener('click',onY);
    n.removeEventListener('click',onN);
   }
   function onN(){
    document.getElementById('message').style.display='none';
    y.removeEventListener('click',onY);
    n.removeEventListener('click',onN);
   }

   y.addEventListener('click',onY);
   n.addEventListener('click',onN);
  });
 });

 var el=document.getElementById('sortable');
 if(el){
  new Sortable(el,{
   animation:150,
   forceFallback:true,
   fallbackOpacity:1,
   onEnd:function(){
    var ids=[];
    document.querySelectorAll('#sortable > *').forEach(function(x){ ids.push(x.getAttribute('data-id')); });
    var out=document.getElementById('saveSortArticles');
    if(out){ out.value=ids.join(','); out.dispatchEvent(new Event('change',{bubbles:true})); }
    datachange=true; saveBtnEnable();
   }
  });
 }



 document.querySelectorAll('.selectedItemSectionList input[type="checkbox"]').forEach(function(el){
  el.addEventListener('change',function(){
   var favorite=[];
   document.querySelectorAll("input[name='secItemAssoc']:checked").forEach(function(x){
    favorite.push(x.value);
   });
   var out=document.getElementById('selectedSectionsItemsIds');
   out.value=favorite.join(';');
   out.dispatchEvent(new Event('change',{bubbles:true}));
  });
 });

 document.querySelectorAll('.selectedItemSectionList input[type="radio"]').forEach(function(el){
  el.addEventListener('change',function(){
   var p=document.getElementById('parentid');
   p.value=el.value;
   p.dispatchEvent(new Event('change',{bubbles:true}));
  });
 });


 document.querySelectorAll('[id^="upload_"],[id^="uploadRefresh_"],[id^="uploadonly_"]').forEach(function(btn){
  btn.addEventListener('click',function(){
   var idel=btn.id;
   var restparts=idel.split('_').filter(Boolean);
   var cmd=restparts[0];
   var diffsel=restparts[1];

   var mode=idel.indexOf('uploadonly_')===0 ? 'only' : (idel.indexOf('uploadRefresh_')===0 ? 'refresh' : 'default');

   var myForm=document.getElementById('actionForm');
   var fileInput=document.getElementById('file_'+diffsel);
   var file_data=fileInput && fileInput.files ? fileInput.files[0] : null;

   var form_data=new FormData(myForm);
   form_data.append('file',file_data);
   form_data.append('diffsel',diffsel);
   form_data.append('returnURL',window.location.href);
   form_data.append('cmd',idel);

   if(mode!=='only'){
    var delEl=document.getElementById('newImgName_'+diffsel+'_0');
    var keepEl=document.getElementById('existImgName_'+diffsel+'_0');
    form_data.append('delImageName',delEl ? delEl.value.trim() : '');
    form_data.append('keepImageName',keepEl ? keepEl.value.trim() : '');
   }

   myForm.setAttribute('action',document.getElementById('pathAdminSlash').value+'uploadDeleteImage.php');
   showHideProgressOnSave('show');

   fetch(myForm.getAttribute('action'),{
    method:'POST',
    body:form_data
   })
   .then(function(res){return res.json();})
   .then(function(data){
    var img0=document.getElementById('srcImageHolder_'+data.diffsel+'_0');
    if(img0){ img0.setAttribute('src',data.imgPath); img0.style.display=''; }

    document.querySelectorAll('.optionsWrapperXFEdit [id^="userselector"] [id^="imgDefaultHint"]').forEach(function(el){
     el.setAttribute('src',data.imgPath);
    });
    document.querySelectorAll('.optionsWrapperXFEdit [id^="userselector"] [id^="previewimgDefaultHint"]').forEach(function(el){
     el.setAttribute('src',data.imgPath);
    });

    var fn0=document.getElementById('srcHolderFileName_'+data.diffsel+'_0');
    if(fn0)fn0.innerHTML=data.imgName;

    var new0=document.getElementById('newImgName_'+data.diffsel+'_0');
    if(new0){
     new0.value=data.imgName;
     new0.dispatchEvent(new Event('change',{bubbles:true}));
    }

    var finp=document.getElementById('file_'+data.diffsel);
    if(finp)finp.value='';

    if(mode==='refresh' && data.reload==='Y'){
     var iw0=document.getElementById('imagesWrapper_'+data.diffsel+'_0');
     if(iw0)iw0.setAttribute('data-id',data.imgName);
     window.location.replace(data.returnURL);
    }

    if(data.cmd==='upload_prodcsv'){
     if(data.csvNew && data.csvNew.length>0){
      data.csvNew.forEach(function(valw){
       var t=document.querySelector("input[name='price["+valw.id_item+"][tradeNetPrice]']"); if(t)t.value=valw.tradeNetPrice;
       var r=document.querySelector("input[name='price["+valw.id_item+"][retailNetPrice]']"); if(r)r.value=valw.retailNetPrice;
       document.querySelectorAll('[id^="retailNetPrice_"]').forEach(function(el){
        el.dispatchEvent(new Event('keyup',{bubbles:true}));
       });
      });
      var fc=document.getElementById('fileChosen_'+diffsel); if(fc)fc.style.display='flex';
      var fcu=document.getElementById('fileFCustom_'+diffsel); if(fcu)fcu.style.display='none';
     }
    }

    if(mode==='only'){
     var highest=0;
     document.querySelectorAll('[id^="multiImgWrapper_'+data.diffsel+'"] [id^="gr_imagesWrapper_'+data.diffsel+'"]:not([id$="_X"])').forEach(function(w){
      var rest=w.id.split('_').filter(Boolean);
      var idCurr=parseInt(rest[3],10);
      if(idCurr>highest)highest=idCurr;
     });

     var grElementsIDs=Array.prototype.map.call(
      document.querySelectorAll('#multiImgWrapper_'+data.diffsel+' [id^="gr_imagesWrapper_'+data.diffsel+'_"]:not([id$="_X"])'),
      function(el){ return el.id.split('gr_imagesWrapper_'+data.diffsel+'_').filter(Boolean)[0]; }
     );

     var maxGrId=Math.max.apply(Math,grElementsIDs);
     var firstGrId=grElementsIDs[0];

     var count2=document.querySelectorAll('[id^="multiImgWrapper_'+data.diffsel+'"] [id^="imagesWrapper_'+data.diffsel+'_"]:not([id$="_X"])').length;
     var fieldid=count2+1;
     var idWrapperNo=highest;

     var newAppend='<div id="imagesWrapper_'+data.diffsel+'_'+fieldid+'" class="imagesWrapper" data-id="'+data.imgName+'">'+
      '<img src="'+data.imgPath+'" id="srcImageHolder_'+data.diffsel+'_'+fieldid+'">'+
      '<div class="fileinfo" id="srcHolderFileName_'+data.diffsel+'_'+fieldid+'">'+data.imgName+'</div>'+
      '<button type="button" class="sbtn" id="deleteImgName_'+data.diffsel+'_'+fieldid+'"><div class="delete" data-tooltiptop="Delete"></div></button>';

     if(['misc','gallery','prod'].indexOf(data.diffsel)!==-1){
      newAppend+='<input name="newImgName_'+data.diffsel+'['+fieldid+']" id="newImgName_'+data.diffsel+'_'+fieldid+'" type="hidden">';
      newAppend+='<input name="existImgName_'+data.diffsel+'['+fieldid+']" id="existImgName_'+data.diffsel+'_'+fieldid+'" type="hidden" value="'+data.imgName+'">';
      newAppend+='<input name="targetgr_'+data.diffsel+'['+fieldid+']" id="targetgr_'+data.diffsel+'_'+fieldid+'" type="hidden" value="'+firstGrId+'">';
      newAppend+='<textarea name="description_'+data.diffsel+'['+fieldid+']" class="t_area_b" cols="61" rows="6"></textarea>';
      newAppend+='<div for="alt_'+data.diffsel+'_'+fieldid+'" class="label_over txA_l">Image Alt:</div>';
      newAppend+='<textarea id="alt_'+data.diffsel+'_'+fieldid+'" name="alt_'+data.diffsel+'['+fieldid+']" class="t_area_s" cols="61" rows="2"></textarea>';
     }else{
      newAppend+='<input name="newImgName_'+data.diffsel+'['+fieldid+']" id="newImgName_'+data.diffsel+'_'+fieldid+'" type="hidden">';
      newAppend+='<input name="existImgName_'+data.diffsel+'['+fieldid+']" id="existImgName_'+data.diffsel+'_'+fieldid+'" type="hidden" value="'+data.imgName+'">';
     }
     newAppend+='</div>';

     var target=document.querySelector('.multiImgWrapper_'+data.diffsel+' #gr_imagesWrapper_'+data.diffsel+'_'+firstGrId);
     if(target)target.insertAdjacentHTML('beforeend',newAppend);

     var iwX=document.getElementById('imagesWrapper_'+data.diffsel+'_X'); if(iwX)iwX.style.display='none';
     var ihX=document.getElementById('srcImageHolder_'+data.diffsel+'_X'); if(ihX)ihX.setAttribute('src',data.imgPath);
     var exX=document.getElementById('existImgName_'+data.diffsel+'_X'); if(exX)exX.value='';
     var nwX=document.getElementById('newImgName_'+data.diffsel+'_X');
     if(nwX){
      nwX.value='';
      nwX.dispatchEvent(new Event('change',{bubbles:true}));
     }
    }

    var iw0=document.getElementById('imagesWrapper_'+data.diffsel+'_0');
    if(iw0)iw0.setAttribute('data-id',data.imgName);

    showHideProgressOnSave('hide');
   })
   .catch(function(err){
    logme(err);
   });
  });
 });




	

 document.querySelectorAll('#csvupload_prod,#csvupload_xf').forEach(function(btn){
  btn.addEventListener('click',function(){
   var idel=btn.id;
   var restparts=idel.split('_').filter(Boolean);
   var cmd=restparts[0];
   var diffsel=restparts[1];

   var myForm=document.getElementById('actionForm');
   var fileInput=document.getElementById('file_'+diffsel);
   var file_data=fileInput && fileInput.files ? fileInput.files[0] : null;

   var form_data=new FormData(myForm);
   form_data.append('diffsel',diffsel);
   form_data.append('file',file_data);
   form_data.append('cmd',idel);

   myForm.setAttribute('action',document.getElementById('pathAdminSlash').value+document.getElementById('fileSystem').value+'/process.php');

   showHideProgressOnSave('show');

   fetch(myForm.getAttribute('action'),{
    method:'POST',
    body:form_data
   })
   .then(function(res){return res.json();})
   .then(function(data){
    if('csvNew' in data){
     if(data.csvNew.length>0){
      data.csvNew.forEach(function(valw){
       var noerrorfields=false;

       if(data.diffsel==='prod'){
        if('tradeNetPrice' in valw){
         var t=document.querySelector("input[name='price["+valw.id_item+"][tradeNetPrice]']"); if(t)t.value=valw.tradeNetPrice;
         var r=document.querySelector("input[name='price["+valw.id_item+"][retailNetPrice]']"); if(r)r.value=valw.retailNetPrice;

         document.querySelectorAll('[id^="retailNetPrice_"]').forEach(function(el){
          el.dispatchEvent(new Event('keyup',{bubbles:true}));
         });

         noerrorfields=true;
        }else{
         showHideProgressOnSave('hide');
         var err=document.getElementById('errorMsg'); if(err)err.innerHTML='Error';
         noerrorfields=false;
        }

        var fc=document.getElementById('fileChosen_'+data.diffsel); if(fc)fc.style.display='none';
        var fcu=document.getElementById('fileFCustom_'+data.diffsel); if(fcu)fcu.style.display='flex';
        if(noerrorfields)document.querySelectorAll('.csvUploadWraper').forEach(function(el){el.style.display='none';});
       }

       if(data.diffsel==='xf'){
        if('tradeNetPrice_ef' in valw){
         var t=document.querySelector("input[name='price["+valw.id_item+"][tradeNetPrice_ef]']"); if(t)t.value=valw.tradeNetPrice_ef;
         var r=document.querySelector("input[name='price["+valw.id_item+"][retailNetPrice_ef]']"); if(r)r.value=valw.retailNetPrice_ef;

         document.querySelectorAll('[id^="retailNetPrice_"]').forEach(function(el){
          el.dispatchEvent(new Event('keyup',{bubbles:true}));
         });

         noerrorfields=true;
        }else{
         showHideProgressOnSave('hide');
         var err=document.getElementById('errorMsg'); if(err)err.innerHTML='Error';
         noerrorfields=false;
        }

        var fc=document.getElementById('fileChosen_'+diffsel); if(fc)fc.style.display='none';
        var fcu=document.getElementById('fileFCustom_'+diffsel); if(fcu)fcu.style.display='flex';
        if(noerrorfields)document.querySelectorAll('.csvUploadWraper').forEach(function(el){el.style.display='none';});
       }
      });
     }
     showHideProgressOnSave('hide');
    }else{
     window.location.replace(data.returnURL);
    }
   })
   .catch(function(){
    showHideProgressOnSave('hide');
    var fc=document.getElementById('fileChosen_'+diffsel); if(fc)fc.style.display='none';
    var fcu=document.getElementById('fileFCustom_'+diffsel); if(fcu)fcu.style.display='flex';
    var err=document.getElementById('errorMsg'); if(err)err.innerHTML='Error';
   });
  });
 });



 function addTemplatesToDependantView(){
  var templateOrder=document.querySelectorAll('#selectedXFGroups > [id^="xfGroup"]');
  var divDep='';

  Array.prototype.forEach.call(templateOrder,function(el){
   var xfGroupT=el.getAttribute('data-selector');

   divDep+='<div id="dependantDiv'+xfGroupT+'">';
   divDep+='<div>When any option from '+xfGroupT+' is selected prompt for:</div>';
   divDep+='<div class="headdisable">SELECTED DEPENDANT PRODUCT GROUPS</div>';
   divDep+='<div id="selectedDependantXFGroups" class="connectedxfGroups"></div>';
   divDep+='<input type="hidden" name="parentSelected['+xfGroupT+']" value="ANYOPTION">';
   divDep+='<input type="hidden" name="prompt['+xfGroupT+']" value="TOGETHER">';
   divDep+='</div>';
  });

  document.getElementById('dependantAllDivs').innerHTML=divDep;
 }

 document.querySelectorAll('[id^="tab"]').forEach(function(el){
  el.addEventListener('change',function(){
   document.querySelectorAll('[id^="ctab"]').forEach(function(c){ c.classList.remove('db'); });

   var idel=el.id;

   if(el.checked){
    var restparts=idel.split('tab').filter(Boolean);
    var ctab=document.getElementById('c'+idel);
    if(ctab)ctab.classList.add('db');
   }else{
    var ctab=document.getElementById('c'+idel);
    if(ctab)ctab.classList.remove('db');
   }
  });
 });



 document.querySelectorAll('[id^="linked"]').forEach(function(el){
  el.addEventListener('click',function(){
   var idel=el.id;
   var restparts=idel.split('linked').filter(Boolean);

   document.querySelectorAll('[id^="dependantDiv"]').forEach(function(d){
    d.style.order='1000';
   });

   var target=document.getElementById('dependantDiv'+restparts[0]);
   if(target)target.style.order='1';
  });
 });

 document.addEventListener('keypress',function(e){
  var el=e.target;
  if(!el || !el.matches('input, select, textarea, button'))return;
  if(el.id && (el.id.indexOf('menuCB_')===0 || el.id.indexOf('tab')===0))return;

  if(e.keyCode===8 || e.keyCode===46 || e.key==='Backspace' || e.key==='Delete'){
   datachange=true;
   saveBtnEnable();
  }
  datachange=true;
  saveBtnEnable();
 });

 document.addEventListener('keydown',function(e){
  var el=e.target;
  if(!el || !el.matches('input, select, textarea, button'))return;
  if(el.id && (el.id.indexOf('menuCB_')===0 || el.id.indexOf('tab')===0))return;

  if(e.keyCode===8 || e.keyCode===46 || e.key==='Backspace' || e.key==='Delete'){
   datachange=true;
   saveBtnEnable();
  }
  datachange=true;
  saveBtnEnable();
 });

 document.addEventListener('change',function(e){
  var el=e.target;
  if(!el || !el.matches('input, select, textarea, button'))return;
  if(el.id && (el.id.indexOf('menuCB_')===0 || el.id.indexOf('tab')===0))return;

  datachange=true;
  saveBtnEnable();
 });


 document.querySelectorAll('input, select, textarea, button').forEach(function(el){
  if(el.id && (el.id.indexOf('menuCB_')===0 || el.id.indexOf('tab')===0))return;

  ['keypress','keydown','change'].forEach(function(evt){
   el.addEventListener(evt,function(e){
    if(e.key==='Backspace' || e.key==='Delete' || e.keyCode===8 || e.keyCode===46){
     datachange=true;
     saveBtnEnable();
    }
    datachange=true;
    saveBtnEnable();
   });
  });
 });

 if(typeof CKEDITOR!=='undefined'){
  for(var instance in CKEDITOR.instances){
   CKEDITOR.instances[instance].on('key',function(){
    datachange=true;
    saveBtnEnable();
   });
  }
 }



 document.querySelectorAll('.srcSelector').forEach(function(el){
  var nameDiv=el.getAttribute('name');
  document.querySelectorAll('[id^="'+nameDiv+'"]').forEach(function(x){x.style.display='none';});
  if(el.checked){
   var target=document.getElementById(nameDiv+'_'+el.value);
   if(target)target.style.display='';
   return;
  }
 });

 document.querySelectorAll('.srcSelector').forEach(function(el){
  el.addEventListener('change',function(){
   var nameDiv=el.getAttribute('name');
   document.querySelectorAll('[id^="'+nameDiv+'"]').forEach(function(x){x.style.display='none';});
   var target=document.getElementById(nameDiv+'_'+el.value);
   if(target)target.style.display='';
  });
 });

 document.querySelectorAll('[id^="ctab"]').forEach(function(tab){
  var iframe=tab.querySelector('[id^="cke_"][id$="_contents"] iframe');
  if(iframe&&iframe.contentDocument){
   var cont=iframe.contentDocument.body.innerHTML;
  }
 });

 document.querySelectorAll('[id^="ctab"] iframe').forEach(function(fr){
  var idel=fr.id;
 });

 document.querySelectorAll('[id^="ctab"] [id^="cke_"][id$="_contents"]').forEach(function(el){
  var idel=el.id;
 });

document.addEventListener('click',function(e){
 if(!e.target || !e.target.id) return;

 if(e.target.id==='saveXFUPData'){
  document.getElementById('actionForm') && document.getElementById('actionForm').submit();
  datachange=true;
  saveBtnEnable();
 }
 else if(e.target.id==='saveData'){
  document.getElementById('actionForm') && document.getElementById('actionForm').submit();
 }
 else if(e.target.id==='saveDataEmail'){
  document.getElementById('cmd') && (document.getElementById('cmd').value='saveDataEmail');
  document.getElementById('actionForm') && document.getElementById('actionForm').submit();
 }
 else if(e.target.id==='saveDataPDF'){
  document.getElementById('actionFormPDF') && document.getElementById('actionFormPDF').submit();
 }
 else if(e.target && e.target.closest && e.target.closest('#sAllCountries')){
  var item=e.target.closest('.listItemCountry');
  if(!item)return;

  document.getElementById('sSelectedCountries').appendChild(item);
  sortDivs('#sSelectedCountries');
  getSelectedCountries();
 }

 else if(e.target && e.target.matches && e.target.matches('.listItemCountry .makeSticky')){
  var parentEl=e.target.closest('.listItemCountry');
  if(!parentEl)return;

  var idel=parentEl.dataset.cntid;

  if(!document.querySelector('#sStickyCountries .listItemCountry[data-cntid="'+idel+'"]')){
   var clone=parentEl.cloneNode(true);
   var iw=clone.querySelector('.iconWrap');
   if(iw)iw.classList.add('dn');
   document.getElementById('sStickyCountries').appendChild(clone);
  }

  onlysortDivs('#sStickyCountries');
  getStickyCountries();
 }

 else if(e.target && e.target.matches && e.target.matches('.listItemCountry .makeUnSticky')){
  var rem=e.target.closest('.listItemCountry');
  if(rem)rem.remove();
 }

 else if(e.target && e.target.matches && e.target.matches('.listItemCountry .makeRemove')){
  var item2=e.target.closest('.listItemCountry');
  if(!item2)return;

  document.getElementById('sAllCountries').appendChild(item2);
  var iw2=item2.querySelector('.iconWrap');
  if(iw2)iw2.classList.add('dn');

  var parentElid=item2.dataset.cntid;
  var sticky=document.querySelector('#sStickyCountries .listItemCountry[data-cntid="'+parentElid+'"]');
  if(sticky)sticky.remove();

  onlysortDivs('#sAllCountries');
  getSelectedCountries();
  getStickyCountries();
 } 
});


 document.getElementById('actionForm').addEventListener('submit',function(event){
  event.preventDefault();

  showHideProgressOnSave('show');

  if(typeof CKEDITOR!=='undefined'){
   for(var instance in CKEDITOR.instances){
    CKEDITOR.instances[instance].updateElement();
   }
  }

  this.setAttribute('action',document.getElementById('pathAdminSlash').value+document.getElementById('fileSystem').value+'/process.php');

  var actionUrl=this.getAttribute('action');
  var data=new URLSearchParams(new FormData(this)).toString()+'&'+new URLSearchParams(new FormData(document.getElementById('mainForm'))).toString();

  fetch(actionUrl,{
   method:'POST',
   headers:{'Content-Type':'application/x-www-form-urlencoded; charset=UTF-8'},
   body:data
  })
  .then(function(res){return res.json();})
  .then(function(data){
   if(data.reload==='Y'){
    window.location.replace(data.returnURL);
   }else{
    showMessageAlert(data);

    if(data.firldsRed && data.firldsRed.length>0){
     data.firldsRed.forEach(function(val){
      var inp=document.querySelector('input[name="'+val+'"]'); if(inp)inp.classList.add('errorBorderRed');
      document.querySelectorAll('.'+val).forEach(function(el){el.classList.add('errorBorderRed');});
      var byId=document.getElementById(val); if(byId)byId.classList.add('errorBorderRed');
     });
    }
   }
   showHideProgressOnSave('hide');
  })
  .catch(function(err){
   logme(err);
  });
 });



	/*countries*/
 function getSelectedCountries(){
  var selectedCntries=[];
  var box=document.getElementById('sSelectedCountries');

  Array.prototype.forEach.call(box.children,function(el){
   selectedCntries.push(el.dataset.cntid);
  });

  var inp=document.getElementById('selectedItems');
  inp.value=selectedCntries.join(';');
  inp.dispatchEvent(new Event('change',{bubbles:true}));
 }

 function getStickyCountries(){
  var stickyCntries=[];
  var box=document.getElementById('sStickyCountries');

  Array.prototype.forEach.call(box.children,function(el){
   stickyCntries.push(el.dataset.cntid);
  });

  var inp=document.getElementById('stickyItems');
  inp.value=stickyCntries.join(';');
  inp.dispatchEvent(new Event('change',{bubbles:true}));
 }

 function sortDivs(selector){
  var topel=document.querySelector(selector);

  Array.prototype.slice.call(topel.children)
   .sort(function(a,b){
    var upA=a.textContent.toUpperCase();
    var upB=b.textContent.toUpperCase();
    return upA<upB?-1:upA>upB?1:0;
   })
   .forEach(function(el){ topel.appendChild(el); });

  Array.prototype.slice.call(topel.children).forEach(function(el){
   var id=el.getAttribute('data-cntid');
   var prev=el.previousElementSibling;
   if(prev && prev.getAttribute('data-cntid')===id) el.remove();
  });
 }


 function onlysortDivs(selector){
  var topel=document.querySelector(selector);

  Array.prototype.slice.call(topel.children)
   .sort(function(a,b){
    var upA=a.textContent.toUpperCase();
    var upB=b.textContent.toUpperCase();
    return upA<upB?-1:upA>upB?1:0;
   })
   .forEach(function(el){ topel.appendChild(el); });

  Array.prototype.slice.call(topel.children).forEach(function(el){
   var id=el.getAttribute('data-cntid');
   var prev=el.previousElementSibling;
   if(prev && prev.getAttribute('data-cntid')===id) el.remove();
  });
 }



 document.querySelectorAll('#sSelectedCountries,#sStickyCountries').forEach(function(box){
  function toggle(e,add){
   var item=e.target.closest('.listItemCountry');
   if(!item||!box.contains(item))return;
   var iw=item.querySelector('.iconWrap');
   if(iw)iw.classList[add?'add':'remove']('dn');
  }

  box.addEventListener('mouseenter',function(e){toggle(e,false);},true);
  box.addEventListener('mouseleave',function(e){toggle(e,true);},true);
 });


 



	/*countries end*/

 document.querySelectorAll('.ic_search, .ic_removesearchkey').forEach(el=>{
  el.addEventListener('click',()=>{
   if(el.className==='ic_removesearchkey')document.querySelectorAll('.skey').forEach(i=>i.value='');
   document.getElementById('cmd').value='search';
   document.getElementById('actionForm').submit();
  });
 });


 function showHideProgressOnSave(mode)
 {
  var el=document.getElementById('saveProgress');

  if(mode==='show'){
   el.className='';
   el.classList.add('progressdiv','boxWhiteShadow');
   el.style.display='block';
  }else{
   el.className='';
   el.style.display='none';
  }
 }



	var el = document.querySelector('#sameAddresses');
	if (el) el.addEventListener('change', function () {
		if (this.checked) {
			document.querySelectorAll('.cust_addr').forEach(function (el) {
				var oldStr = el.getAttribute('name');
				var newString = 'd_' + oldStr;
				var src = document.querySelector('#' + oldStr);
				var dst = document.querySelector('#' + newString);
				if (src && dst) dst.value = src.value;
			});
		}
	});


 document.querySelectorAll('.img300,.imghint').forEach((el) => {
  el.addEventListener('mouseenter', function () {
   const elem = this.nextElementSibling;
   if (elem && elem.classList.contains('showImg')) elem.style.display = 'block';
  });
  el.addEventListener('mouseleave', function () {
   document.querySelectorAll('.showImg').forEach((x) => x.style.display = 'none');
  });
 });



 /*file upload form*/
 document.querySelectorAll('[id^="file_"]').forEach((el) => {
  el.addEventListener('change', function () {
   const idel = this.id;
   const restparts = idel.split('_').filter(Boolean);
   const diffsel = restparts[1];

   const fileName = this.files && this.files.item(0) ? this.files.item(0).name : '';
   const fileToUpload = document.querySelector('#fileToUpload_' + diffsel);
   if (fileToUpload) fileToUpload.value = fileName;

   const chosen = document.querySelector('#fileChosen_' + diffsel);
   if (chosen) chosen.style.display = 'flex';

   const custom = document.querySelector('#fileFCustom_' + diffsel);
   if (custom) custom.style.display = 'none';

   const err = document.querySelector('#errorMsg');
   if (err) err.innerHTML = '';
  });
 });

 document.querySelectorAll('[id^="fileChosen_"] .sbtn .delete').forEach((el) => {
  el.addEventListener('click', function () {
   const idel = this.id;
   const restparts = idel.split('_').filter(Boolean);
   const diffsel = restparts[1];

   const chosen = document.querySelector('#fileChosen_' + diffsel);
   if (chosen) chosen.style.display = 'none';

   const custom = document.querySelector('#fileFCustom_' + diffsel);
   if (custom) custom.style.display = 'flex';

   const fileToUpload = document.querySelector('#fileToUpload_' + diffsel);
   if (fileToUpload) fileToUpload.value = '';
  });
 });
 /*file upload form end*/

 /*xf general*/
	var el = document.querySelector('#filterView');
	if (el) el.addEventListener('change', function () {
		filter(this.value);
	});


 function filter(thisField) {
  if (thisField !== 'ALL') {
   document.querySelectorAll('.filters').forEach((el) => el.style.display = 'none');
   document.querySelectorAll('.' + thisField).forEach((el) => el.style.display = '');
  } else {
   document.querySelectorAll('.filters').forEach((el) => el.style.display = '');
  }
 }

	var el = document.querySelector('#captiontxt');
	if (el) el.addEventListener('input', function () {
		var maxlength = parseInt(this.getAttribute('maxlength') || '0', 10);
		var currentLength = (this.value || '').length;

		var charNum = document.querySelector('#charNum');
		if (!charNum || maxlength <= 0) return;

		if (currentLength >= maxlength) {
			charNum.innerHTML = 'You have reached the maximum (' + maxlength + ') number of characters.';
		}
		charNum.innerHTML = (maxlength - currentLength) + ' chars left';
	});


	/*xf general end*/

	/*xf Product*/
 document.querySelectorAll('[id^="prodCaptiontxt"]').forEach((el) => {
  el.addEventListener('input', function () {
   const idel = this.id;
   const restparts = idel.split('prodCaptiontxt').filter(Boolean);
   const maxlength = parseInt(this.getAttribute('maxlength') || '0', 10);
   const currentLength = (this.value || '').length;

   if (currentLength > 0) {
    const hint = document.querySelector('#hintcaption' + restparts + 'P');
    if (hint) hint.removeAttribute('disabled');
   }

   const pchar = document.querySelector('#pcharNum' + restparts);
   if (!pchar) return;

   if (maxlength > 0 && currentLength >= maxlength) {
    pchar.innerHTML = 'You have reached the maximum (' + maxlength + ') number of characters.';
   }
   if (maxlength > 0) {
    pchar.innerHTML = (maxlength - currentLength) + ' chars left';
   }
  });
 });

 document.querySelectorAll('[class^="xfidelete"]').forEach((el) => {
  el.addEventListener('click', function () {
   const idel = this.id;
   const restparts = idel.split('xfidelete').filter(Boolean);

   alert(idel);

   document.querySelectorAll('.fileChosen').forEach((x) => x.style.display = 'none');
   document.querySelectorAll('.fileFCustom').forEach((x) => x.style.display = 'flex');

   (document.querySelector('#fileN' + restparts[0]) || {}).value || '';

  });
 });
 /*xf Product end*/

 document.querySelectorAll('td.editSection').forEach((el) => {
  el.addEventListener('click', function () {
   const tr = this.closest('tr.srec');
   const linkToJump = tr ? tr.dataset.link : '';
   if (linkToJump) window.location = linkToJump;
  });
 });

 document.querySelectorAll('td.openSection').forEach((el) => {
  el.addEventListener('click', function () {
   const tr = this.closest('tr[id^="srec_"]');
   const linkToJump = tr ? tr.dataset.link : '';
   if (linkToJump) window.location = linkToJump;
  });
 });

 document.querySelectorAll('td.editItem').forEach((el) => {
  el.addEventListener('click', function () {
   const tr = this.closest('tr[id^="rec_"]');
   const linkToJump = tr ? tr.dataset.link : '';
   if (linkToJump) window.location = linkToJump;
  });
 });

	
 document.querySelectorAll('td.viewItem').forEach((el) => {
  el.addEventListener('click', function () {
   const tr = this.closest('tr[id^="rec_"]');
   const linkToJump = tr ? tr.dataset.link : '';
   if (linkToJump) window.location = linkToJump;
  });
 });

 document.querySelectorAll('.closeX').forEach((el) => {
  el.addEventListener('click', function () {
   const reloadCond = this.dataset.reload;
   const parent = this.parentElement;
   if (parent) parent.style.display = 'none';
   if (reloadCond !== '' && reloadCond !== undefined) window.location.replace(reloadCond);
  });
 });

 document.querySelectorAll('[id^="oneProduct_"]').forEach((el) => {
  el.addEventListener('change', function () {
   if (document.querySelectorAll('[id^="oneProduct_"]:checked').length > 0) {
    //document.querySelector('#downloadCSVorders')?.style.display = '';
   } else {
    //document.querySelector('#downloadCSVorders')?.style.display = 'none';
   }
  });
 });

	var el = document.querySelector('#allProducts');
	if (el) el.addEventListener('change', function () {
		document.querySelectorAll('[id^="oneProduct_"]').forEach(function (x) {
			x.checked = this.checked;
		}, this);
	});


 document.querySelectorAll('[id^="oneOrder_"]').forEach((el) => {
  el.addEventListener('change', function () {
   const bulk = document.querySelector('#bulkSelection');
   if (!bulk) return;
   if (document.querySelectorAll('[id^="oneOrder_"]:checked').length > 0) bulk.style.display = '';
   else bulk.style.display = 'none';
  });
 });

	var el = document.querySelector('#bulkaction');
	if (el) el.addEventListener('change', function () {
		if (this.value !== 'bulkDelete') return;

		var selectEl = this;
		showMessageAlert(
			{ closeStatus: 'hide', dataReloadURL: '', notifHeader: 'Confirm please', notifMessage: 'Do you really want to Delete selected items?' },
			'YN'
		);

		var bttnY = document.querySelector('#bttnY');
		if (bttnY) bttnY.addEventListener('click', function onY() {
			var msg = document.querySelector('#message');
			if (msg && msg.style) msg.style.display = 'none';

			var ordersIDs = Array.from(document.querySelectorAll('[id^="oneOrder_"]:checked'))
				.map(function (el) { return el.value; })
				.join(',');

			var actionForm = document.querySelector('#actionForm');
			if (actionForm) {
				actionForm.setAttribute(
					'action',
					((document.querySelector('#pathAdminSlash') || {}).value || '') +
					((document.querySelector('#fileSystem') || {}).value || '') +
					'/process.php'
				);
			}

			if (!actionForm) return;

			var form_data = new FormData(actionForm);
			form_data.append('ordersIDs', ordersIDs);
			form_data.set('cmd', 'deleteBulk');

			var ordersIDsInput = document.querySelector('#ordersIDs');
			if (ordersIDsInput) ordersIDsInput.value = ordersIDs;

			sendAjaxAction(form_data);

			selectEl.value = '0';
			selectEl.dispatchEvent(new Event('change', { bubbles: true }));
		}, { once: true });

		var bttnN = document.querySelector('#bttnN');
		if (bttnN) bttnN.addEventListener('click', function onN() {
			var msg = document.querySelector('#message');
			if (msg && msg.style) msg.style.display = 'none';

			selectEl.value = '0';
			selectEl.dispatchEvent(new Event('change', { bubbles: true }));
		}, { once: true });
	});



	var el = document.querySelector('#allOrders');
	if (el) el.addEventListener('change', function () {
		var checked = this.checked;

		document.querySelectorAll('[id^="oneOrder_"]').forEach(function (x) {
			x.checked = checked;
		});

		var bulk = document.querySelector('#bulkSelection');
		if (bulk) bulk.style.display = checked ? '' : 'none';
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

 document.querySelectorAll('#downloadCSVproducts,#downloadCSVxtrafields').forEach((el) => {
  el.addEventListener('click', async function () {
   const idel = this.id;
   document.querySelector('#actionForm').setAttribute(
    'action',
    document.querySelector('#pathAdminSlash').value + document.querySelector('#fileSystem').value + '/process.php'
   );
   const myForm = document.querySelector('#dCSV');
   const form_data = new FormData(myForm);
   form_data.append('cmd', idel);

   try {
    const res = await fetch(document.querySelector('#actionForm').getAttribute('action'), {
     method: 'POST',
     body: form_data,
     credentials: 'same-origin'
    });
    const data = await res.json();

    if (data['reload'] === 'Y') {
     window.location.replace(data['returnURL']);
    } else {
     const inp = document.createElement('input');
     inp.type = 'hidden';
     inp.name = 'cmd';
     inp.value = idel;
     myForm.appendChild(inp);
     myForm.submit();
    }
   } catch (e) {}
  });
 });

 /*dbbackup*/
 const createDBBackup = document.querySelector('#createDBBackup');
 if (createDBBackup) {
  createDBBackup.addEventListener('click', function () {
   document.querySelector('#actionForm').submit();
  });
 }

 document.querySelectorAll('[id^="downloadBackup"]').forEach((el) => {
  el.addEventListener('click', function () {
   const myForm = document.querySelector('#dDB');
   const idel = this.id;
   const restparts = idel.split('downloadBackup').filter(Boolean);

   let idInp = document.querySelector('#id_itemDB');
   if (!idInp) {
    idInp = document.createElement('input');
    idInp.type = 'hidden';
    idInp.name = 'id_item';
    idInp.id = 'id_itemDB';
    myForm.appendChild(idInp);
   }
   idInp.value = restparts[0];

   const cmdInp = document.createElement('input');
   cmdInp.type = 'hidden';
   cmdInp.name = 'cmd';
   cmdInp.value = 'downloadBackup';
   myForm.appendChild(cmdInp);

   if (document.querySelector('#id_itemDB')) {
    myForm.submit();
   }
  });
 });
 /*end dbbackup*/

 const downloadCSVorders = document.querySelector('#downloadCSVorders');
 if (downloadCSVorders) {
  downloadCSVorders.addEventListener('click', async function () {
   const idel = this.id;
   const searchIDs = Array.from(document.querySelectorAll('[id^="oneOrder_"]:checked'))
    .map((el) => el.value)
    .join(',');
   document.querySelector('#downloadOrdersNo').value = searchIDs;

   document.querySelector('#actionForm').setAttribute(
    'action',
    document.querySelector('#pathAdminSlash').value + document.querySelector('#fileSystem').value + '/process.php'
   );

   const myForm = document.querySelector('#dCSV');
   const form_data = new FormData(myForm);
   form_data.append('cmd', idel);

   try {
    const res = await fetch(document.querySelector('#actionForm').getAttribute('action'), {
     method: 'POST',
     body: form_data,
     credentials: 'same-origin'
    });
    const data = await res.json();

    if (data['reload'] === 'Y') {
     window.location.replace(data['returnURL']);
    } else {
     const inp = document.createElement('input');
     inp.type = 'hidden';
     inp.name = 'cmd';
     inp.value = idel;
     myForm.appendChild(inp);
     myForm.submit();
    }
   } catch (e) {}
  });
 }

 document.querySelectorAll('[id^="createOrder_"]').forEach((el) => {
  el.addEventListener('click', async function () {
   const idel = this.id;
   const restparts = idel.split('createOrder_').filter(Boolean);

   document.querySelector('#actionForm').setAttribute(
    'action',
    document.querySelector('#pathAdminSlash').value + document.querySelector('#fileSystem').value + '/process.php'
   );

   const myForm = document.querySelector('#actionForm');
   const form_data = new FormData(myForm);
   form_data.append('cmd', 'createOrder');
   form_data.append('cid', restparts[0]);

   try {
    const res = await fetch(document.querySelector('#actionForm').getAttribute('action'), {
     method: 'POST',
     body: form_data,
     credentials: 'same-origin'
    });
    const data = await res.json();
    if (data['reload'] === 'Y') window.location.replace(data['returnURL']);
   } catch (e) {}
  });
 });

 document.querySelectorAll('[id^="cid_"]').forEach((el) => {
  el.addEventListener('click', async function () {
   const idel = this.id;
   const restparts = idel.split('cid_').filter(Boolean);

   const retURL = document.querySelector('#returnURL', window.opener.document).value;
   const myForm = document.querySelector('#actionForm');
   const form_data = new FormData(myForm);
   form_data.append('cmd', 'getCustomerData');
   form_data.append('cid', restparts[0]);

   document.querySelector('#actionForm').setAttribute(
    'action',
    document.querySelector('#pathAdminSlash').value + document.querySelector('#fileSystem').value + '/process.php'
   );

   try {
    await fetch(document.querySelector('#actionForm').getAttribute('action'), {
     method: 'POST',
     body: form_data,
     credentials: 'same-origin'
    });
    document.querySelector('#cid', window.opener.document).focus();
    modClose();
    window.opener.location.replace(retURL);
   } catch (e) {}
  });
 });


	document.addEventListener('click', function (e) {
		var el = e.target.closest('[id^="pid_"]');
		if (!el) return;

		var idel = el.id;
		var restparts = idel.split('pid_').filter(Boolean);
		var retURL = ((document.getElementById('createOrderURL') || {}).value || '') + '?id_item=' + restparts[0];
		window.location.replace(retURL);
	});


 document.addEventListener('click', function (e) {
  const bt = e.target.closest('#bt_createAdminOrder');
  if (!bt) return;

  const robots = document.getElementById('robots');
  if (robots && robots.value === '') robots.value = 'ok';

  var myForm = document.getElementById('orderData');
  var form_data = new FormData(myForm);

  showHideProgressOnSave('show');

  fetch(myForm.getAttribute('action') || '', { method: 'POST', body: form_data })
  .then(r => r.json())
  .then(data => {
   if (data && data.reload === 'Y') window.location.replace(data.returnURL);
   showHideProgressOnSave('hide');
  })
  .catch(err => {
   logme(err);
   showHideProgressOnSave('hide');
  });
 });

 document.addEventListener('keyup', function (e) {
  const inp = e.target.closest('[id^="retailNetPrice_"]');
  if (!inp) return;

  var ideln = 'gross' + inp.id;
  var gross = (parseFloat(inp.value) || 0) * 1.2;
  gross = gross.toFixed(2);

  const out = document.getElementById(ideln);
  if (out) out.value = gross;
 });

 document.addEventListener('keyup', function (e) {
  const inp = e.target.closest('[id^="grossretailNetPrice_"]');
  if (!inp) return;

  var ideln = inp.id.replace('gross', '');
  var net = (parseFloat(inp.value) || 0) / 1.2;
  net = net.toFixed(2);

  const out = document.getElementById(ideln);
  if (out) out.value = net;
 });

 document.addEventListener('click', function (e) {
  const el = e.target.closest('[id^="sendLinkPay"]');
  if (!el) return;

  var idel = el.id;
  var restparts = idel.split('sendLinkPay').filter(Boolean);

  var myForm = document.getElementById('actionForm');
  var form_data = new FormData(myForm);
  form_data.append('uniqueID', restparts[0]);
  form_data.append('cmd', 'paymentLink');

	var action = ((document.getElementById('pathAdminSlash') || {}).value || '') 
         + ((document.getElementById('fileSystem') || {}).value || '') 
         + '/process.php';


  myForm.setAttribute('action', action);
  sendAjaxAction(form_data);
 });

	document.addEventListener('click', function (e) {
		var el = e.target.closest('[id^="rateOrder"]');
		if (!el) return;

		var idel = el.id;
		var restparts = idel.split('rateOrder').filter(Boolean);

		var myForm = document.getElementById('actionForm');
		if (!myForm) return;

		var form_data = new FormData(myForm);
		form_data.append('uniqueID', restparts[0]);
		form_data.append('cmd', 'rateOrderPrompt');
		form_data.append('dataReloadURL', (document.getElementById('returnURL') || {}).value || '');

		var action = ((document.getElementById('pathAdminSlash') || {}).value || '') +
		             ((document.getElementById('fileSystem') || {}).value || '') +
		             '/process.php';

		myForm.setAttribute('action', action);
		sendAjaxAction(form_data);
	});


	document.addEventListener('click', function (e) {
		var el = e.target.closest('[id^="duplicateOrder"]');
		if (!el) return;

		var idel = el.id;
		var restparts = idel.split('duplicateOrder').filter(Boolean);

		var ru = document.getElementById('returnURL');
		if (ru) ru.value = ((document.getElementById('pathAdminSlash') || {}).value || '') + 'customers/createorder.php';

		var myForm = document.getElementById('actionForm');
		if (!myForm) return;

		var form_data = new FormData(myForm);
		form_data.append('cmd', 'duplicateOrderBt');
		form_data.append('orderID', restparts[0]);

		var action = ((document.getElementById('pathAdminSlash') || {}).value || '') + 'customers/process.php';
		myForm.setAttribute('action', action);

		fetch(action, { method: 'POST', body: form_data })
			.then(function (r) { return r.json(); })
			.then(function (data) {
				if (data && data.reload === 'Y') window.location.replace(data.returnURL);
			});
	});


 document.addEventListener('click', function (e) {
  const el = e.target.closest('#newOrderSession');
  if (!el) return;

  fetch(document.location.origin + '/sendData.php', {
   method: 'POST',
   headers: { 'Content-Type': 'application/x-www-form-urlencoded; charset=UTF-8' },
   body: new URLSearchParams({ cmd: 'delAdminOrderSession', robots: 'ok' }).toString()
  })
  .then(r => r.json())
  .then(data => {
   if (data && data.reload === 'Y') window.location.replace(data.returnURL);
  });
 });

 function modClose() {
  window.close();
  if (window.opener) window.opener.focus();
 }

 document.addEventListener('click', function (e) {
  const el = e.target.closest('#addCustomer, #addProduct');
  if (!el) return;

  urlop = el.getAttribute('data-url');
  window.open(urlop, 'Modal', 'width=' + dwidth + ',height=' + dheight);
 });

 document.addEventListener('click', function (e) {
  const el = e.target.closest('#selectedUpSellP [id^="upsitemselector"]');
  if (!el) return;

  var idel = el.id;
  var restparts = idel.split('upsitemselector').filter(Boolean);
  var mainpid = el.getAttribute('data-mainpid');
  urlop = el.getAttribute('data-url') + '?id_item=' + restparts[0] + '&mpid=' + mainpid;

  window.open(urlop, 'Modal', 'width=' + dwidth + ',height=' + dheight);
 });

 document.addEventListener('click', function (e) {
  const el = e.target.closest('#pruneCartsC');
  if (!el) return;

  var myForm = document.getElementById('actionForm');
  var form_data = new FormData(myForm);
  form_data.append('cmd', 'pruneCartsWithCustomer');

  var action = 
         ((document.getElementById('pathAdminSlash') || {}).value || '') + 
         ((document.getElementById('fileSystem') || {}).value || '') + 
         '/process.php';

  myForm.setAttribute('action', action);

  fetch(action, { method: 'POST', body: form_data })
  .then(r => r.json())
  .then(data => {
   if (data && data.reload === 'Y') window.location.replace(data.returnURL);
  });
 });

 document.addEventListener('click', function (e) {
  const el = e.target.closest('#pruneCartsNC');
  if (!el) return;

  var myForm = document.getElementById('actionForm');
  var form_data = new FormData(myForm);
  form_data.append('cmd', 'pruneCartsWithNoCustomer');


  var action = 
         ((document.getElementById('pathAdminSlash') || {}).value || '') + 
         ((document.getElementById('fileSystem') || {}).value || '') + 
         '/process.php';
   

  myForm.setAttribute('action', action);

  fetch(action, { method: 'POST', body: form_data })
  .then(r => r.json())
  .then(data => {
   if (data && data.reload === 'Y') window.location.replace(data.returnURL);
  });
 });

 document.addEventListener('click', function (e) {
  const el = e.target.closest('[id^="replyrev_"],[id^="rejectrev_"],[id^="acceptrev_"]');
  if (!el) return;

  var idel = el.id;
  var restparts = idel.split('_').filter(Boolean);

  var myForm = document.getElementById('actionForm');
  var form_data = new FormData(myForm);

  switch (restparts[0]) {
   case 'replyrev':
    form_data.append('cmd', 'replyReview');
    break;
   case 'rejectrev':
    form_data.append('cmd', 'rejectReview');
    break;
   case 'acceptrev':
    form_data.append('cmd', 'acceptReview');
    break;
  }

  form_data.append('uniqueID', restparts[1]);
  form_data.append('revtxt', ((document.getElementById('revtxt_' + restparts[1]) || {}).value) || '');


  var action = 
         ((document.getElementById('pathAdminSlash') || {}).value || '') + 
         ((document.getElementById('fileSystem') || {}).value || '') + 
         '/process.php';

  myForm.setAttribute('action', action);
  sendAjaxAction(form_data);
 });

 document.addEventListener('click', function (e) {
  const item = e.target.closest('[id$="_ListItem"]');
  if (!item) return;

  const list = item.closest('[id$="_List"]');
  if (!list) return;

  var idel = item.id;
  dataSnippetID = item.getAttribute('data-snippetid');
  dataSnippetName = item.getAttribute('data-snippetname');

  var restparts = idel.split('_ListItem').filter(Boolean);

  const dest = document.getElementById(restparts[0]);
  if (dest) {
   dest.value = dataSnippetID + ':' + dataSnippetName;
   dest.dispatchEvent(new Event('change', { bubbles: true }));
  }

  const listEl = document.getElementById(restparts[0] + '_List');
  if (listEl) { listEl.style.display = 'none'; listEl.innerHTML = ''; }

	var el1 = document.getElementById(restparts[0] + '_Switch');
	if (el1 && el1.classList) el1.classList.remove('stogglearrowProdOff');

	var el2 = document.getElementById(restparts[0] + '_ShowList');
	if (el2 && el2.classList) el2.classList.remove('stogglearrowProdOff');

 });


 document.addEventListener('click', function (e) {
  const trg = e.target.closest('.arrowListP,.getProductList');
  if (!trg) return;

  dataSnippet = trg.getAttribute('data-snippet');

  var myForm = document.getElementById('actionForm');
  var form_data = new FormData(myForm);
  form_data.append('cmd', 'getProductList');
  form_data.append('snippetListCont', dataSnippet + '_List');

  var action = 
         ((document.getElementById('pathAdminSlash') || {}).value || '') + 
         ((document.getElementById('fileSystem') || {}).value || '') + 
         '/process.php';

  myForm.setAttribute('action', action);

  const listEl = document.getElementById(dataSnippet + '_List');
  const switchEl = document.getElementById(dataSnippet + '_Switch');

  if (listEl && listEl.innerHTML.length === 0) {
   showHideProgressOnSave('show');
   if (switchEl) switchEl.classList.add('stogglearrowProdOff');

   fetch(action, { method: 'POST', body: form_data })
   .then(r => r.json())
   .then(data => {
    const elmToAppend = document.getElementById(data.snippetListCont);
    if (!elmToAppend) { showHideProgressOnSave('hide'); return; }

    elmToAppend.innerHTML = '';

    let liappend = '';
    if (data.snippetList && data.snippetList.length) {
     data.snippetList.forEach(valw => {
      liappend += '<li class="list-snippets" id="' + data.snippetListCont + 'Item" data-snippetid="' + valw.id_item + '" data-snippetname="' + valw.code + '">ID:' + valw.id_item + ': <strong>' + valw.code + '</strong></li>';
     });
     elmToAppend.insertAdjacentHTML('beforeend', '<ul class="dropdown">' + liappend + '</ul>');
     elmToAppend.style.display = 'block';
    }

    showHideProgressOnSave('hide');
   });
  } else {
   if (listEl) { listEl.innerHTML = ''; listEl.style.display = 'none'; }
   if (switchEl) switchEl.classList.remove('stogglearrowProdOff');
  }
 });

 document.addEventListener('click', function (e) {
  const trg = e.target.closest('[id$="_ShowList"],.getSippetList');
  if (!trg) return;

  dataSnippet = trg.getAttribute('data-snippet');

  var myForm = document.getElementById('actionForm');
  var form_data = new FormData(myForm);
  form_data.append('cmd', 'showSnippetsList');
  form_data.append('snippetListCont', dataSnippet + '_List');

  var action = 
         ((document.getElementById('pathAdminSlash') || {}).value || '') + 
         ((document.getElementById('fileSystem') || {}).value || '') + 
         '/process.php';

  myForm.setAttribute('action', action);

  const listEl = document.getElementById(dataSnippet + '_List');
  const showEl = document.getElementById(dataSnippet + '_ShowList');

  if (listEl && listEl.innerHTML.length === 0) {
   showHideProgressOnSave('show');
   if (showEl) showEl.classList.add('stogglearrowProdOff');

   fetch(action, { method: 'POST', body: form_data })
   .then(r => r.json())
   .then(data => {
    const elmToAppend = document.getElementById(data.snippetListCont);
    if (!elmToAppend) { showHideProgressOnSave('hide'); return; }

    elmToAppend.innerHTML = '';

    let liappend = '';
    if (data.snippetList && data.snippetList.length) {
     data.snippetList.forEach(valw => {
      liappend += '<li class="list-snippets" id="' + data.snippetListCont + 'Item" data-snippetid="' + valw.id_item + '" data-snippetname="' + valw.title + '">ID:' + valw.id_item + ': <strong>' + valw.title + '</strong></li>';
     });
     elmToAppend.insertAdjacentHTML('beforeend', '<ul class="dropdown">' + liappend + '</ul>');
     elmToAppend.style.display = 'block';
    }

    showHideProgressOnSave('hide');
   });
  } else {
   if (listEl) { listEl.innerHTML = ''; listEl.style.display = 'none'; }
   if (showEl) showEl.classList.remove('stogglearrowProdOff');
  }
 });

 document.addEventListener('click', function (e) {
  const trg = e.target.closest('[id$="_PrevSnippet"]');
  if (!trg) return;

  dataSnippet = trg.getAttribute('data-snippet');

  const srcInp = document.getElementById(dataSnippet);
  if (!srcInp) return;

  snippetData = (srcInp.value || '').split(':').filter(Boolean);
  snippetID = snippetData[0];
  snippetName = snippetData[1];

  if (snippetData.length) {
   var myForm = document.getElementById('actionForm');
   var form_data = new FormData(myForm);
   form_data.append('snippetID', snippetID);
   form_data.append('snippetName', snippetName);
   form_data.append('snippetFrame', dataSnippet + '_ContentPreview');
   form_data.append('cmd', 'getSnippetContent');

  var action = 
         ((document.getElementById('pathAdminSlash') || {}).value || '') + 
         ((document.getElementById('fileSystem') || {}).value || '') + 
         '/process.php';

   myForm.setAttribute('action', action);

   showHideProgressOnSave('show');

   fetch(action, { method: 'POST', body: form_data })
   .then(r => r.json())
   .then(data => {
    const frame = document.getElementById(data.snippetFrame);
    if (frame) {
     frame.innerHTML = data.snippetContent;
     frame.style.display = 'block';
    }
    showHideProgressOnSave('hide');
   });
  }
 });

 document.addEventListener('click', function (e) {
  const trg = e.target.closest('[id^="preview_"]');
  if (!trg) return;

  const idel = trg.id;
  const restparts = idel.split('preview_').filter(Boolean);

  var myForm = document.getElementById('actionForm');
  var form_data = new FormData(myForm);
  form_data.append('uniqueID', restparts[0]);
  form_data.append('modalurl', trg.getAttribute('data-url'));
  form_data.append('cmd', 'getLinkToModal');

  var action = 
         ((document.getElementById('pathAdminSlash') || {}).value || '') + 
         ((document.getElementById('fileSystem') || {}).value || '') + 
         '/process.php';

  myForm.setAttribute('action', action);

  fetch(action, { method: 'POST', body: form_data })
  .then(r => r.json())
  .then(data => {
   urlop = data.urlmodal;
   modal = window.open(urlop, 'Modal', 'width=' + dwidth + ',height=' + dheight);
  });
 });


 document.addEventListener('click', function (e) {
  const btn = e.target.closest('[id^="sendemail_"]');
  if (!btn) return;

  const idel = btn.id;
  const restparts = idel.split('sendemail_').filter(Boolean);

  const myForm = document.getElementById('actionForm');
  const form_data = new FormData(myForm);

  form_data.append('uniqueID', restparts[0]);
  form_data.append('cmd', 'sendEmailtoAdminPreview');

  var action = 
         ((document.getElementById('pathAdminSlash') || {}).value || '') + 
         ((document.getElementById('fileSystem') || {}).value || '') + 
         '/process.php';

  myForm.setAttribute('action', action);

  fetch(action, {
   method: 'POST',
   body: form_data
  })
  .then(r => r.json())
  .then(data => {
   showMessageAlert(data);
  });
 });

 

 document.addEventListener('focus', function (e) {
  const inp = e.target.closest('[id^="pdfinsert"]');
  if (!inp) return;

  const idel = inp.id;
  const restparts = idel.split('pdfinsert').filter(Boolean);
  const valtoCh = inp.value;

  editotSel = eval('editor' + restparts[0]);
  if (editotSel && typeof editotSel.insertHtml === 'function') {
   editotSel.insertHtml(valtoCh);
  }

  inp.value = '';
 }, true);
});