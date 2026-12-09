closeShowAll();
resizeHeight();

var pSign = '£';

var rightPanel = document.querySelector('.right_panel');
var hProdRight = (rightPanel ? rightPanel.offsetHeight : 0) + 67;
// document.querySelector('.halficircle')?.style.height = hProdRight + 'px';

var selectedMap = new Map();
var requiredMap = [];

buildOrderDetails();
var groupTxtMap = new Map();


document.querySelectorAll('.colorsbox').forEach(box=>{
 const type=box.getAttribute('data-grouptype'), group=box.getAttribute('data-group'), txt=box.getAttribute('data-grpdisplay');
 if(type==='RADIO' && group){ requiredMap.push(group); groupTxtMap.set(group,txt); }
});

document.querySelectorAll('.padd').forEach(el=>{
 let raf, to;
 const show=on=>{
  const target=el.dataset.target, tip=document.getElementById('c'+target); if(!tip) return;
  tip.style.transition='opacity .2s ease'; tip.style.display=''; tip.style.opacity=0;
  cancelAnimationFrame(raf); raf=requestAnimationFrame(()=>tip.style.opacity=1);
 };
 const hide=()=>{
  const target=el.dataset.target, tip=document.getElementById('c'+target); if(!tip) return;
  tip.style.transition='opacity .2s ease'; tip.style.opacity=0;
  clearTimeout(to); to=setTimeout(()=>{ tip.style.display='none'; tip.style.opacity=''; },200);
 };
 el.addEventListener('mouseenter',show);
 el.addEventListener('mouseleave',hide);
});

function onWResize(){
 if(window.innerWidth<=889){
  closeShowAllMob();
  document.querySelectorAll('.setxf').forEach(e=>e.style.height='auto');
  document.querySelectorAll('.showmorelabel').forEach(e=>e.style.display='none');
 }else{
  document.querySelectorAll('.colorsbox,.showmorelabel').forEach(e=>e.style.display='block');
  closeShowAll();
 }
}
window.addEventListener('load',onWResize);
window.addEventListener('resize',onWResize);

function closeShowAllMob(){ document.querySelectorAll('.colorsbox').forEach(e=>e.style.display='none'); }

document.querySelectorAll('.moremobop').forEach(el=>el.addEventListener('click',function(){
 const id=this.getAttribute('name'), t=document.getElementById(id); if(!t) return;
 if(getComputedStyle(t).display==='none'){
  t.classList.remove('dn'); t.style.display='block'; t.style.overflow='hidden';
  t.style.maxHeight='0px'; t.style.transition='max-height .25s ease';
  requestAnimationFrame(()=>t.style.maxHeight=t.scrollHeight+'px');
  t.addEventListener('transitionend',function h(){ t.style.maxHeight=''; t.style.overflow=''; t.style.transition=''; t.removeEventListener('transitionend',h); });
 }else{
  t.style.overflow='hidden'; t.style.maxHeight=t.scrollHeight+'px'; t.style.transition='max-height .25s ease';
  requestAnimationFrame(()=>t.style.maxHeight='0px');
  t.addEventListener('transitionend',function h(){ t.style.display='none'; t.style.maxHeight=''; t.style.overflow=''; t.style.transition=''; t.removeEventListener('transitionend',h); });
 }
}));


document.querySelectorAll('.xfield').forEach(e=>e.addEventListener('change',buildOrderDetails));
document.addEventListener('input',e=>{ if(e.target && e.target.id && e.target.id.startsWith('uexfid')) buildOrderDetails(); });

function buildOrderDetails(){
 selectedMap.clear();
 const od=document.getElementById('orderDetails'); if(od) od.innerHTML='';

 document.querySelectorAll('.xfield[data-userenter="Y"]').forEach(x=>{
  const inp=document.getElementById('ue'+x.id);
  if(inp && !x.checked){ inp.removeAttribute('name'); inp.type='hidden'; }
 });

 const basePrice=parseFloat(document.getElementById('base_prod_price')?.value)||0;
 let totalCurrentPrice=0;
 hideAllForms();

 document.querySelectorAll('.colorsbox').forEach(box=>{
  const group=box.getAttribute('data-group');
  let titles=[], addXf='', grpdisplayVal='';

  box.querySelectorAll('.xfield:checked').forEach(x=>{
   const euid=x.id;
   grpdisplayVal=x.getAttribute('data-grpdisplay')||grpdisplayVal;
   const titleVal=x.getAttribute('title')||'';
   const priceVal=parseFloat(x.getAttribute('data-price'))||0;
   const canbuyVal=String(x.getAttribute('data-canbuy')||'').trim().toUpperCase();
   const userenterVal=x.getAttribute('data-userenter');

   totalCurrentPrice+=priceVal;

   let userText='';
   if(userenterVal==='Y'){
    const inp=document.getElementById('ue'+euid);
    if(inp){
     const v=String(inp.value||'').trim();
     if(v) userText=' ['+v+'] ';
     inp.setAttribute('name',inp.getAttribute('data-name')||'');
     inp.type='text';
    }
   }

   titles.push({grpdisplay:grpdisplayVal,title:titleVal,price:priceVal,canbuy:canbuyVal,userenter:userenterVal,type:x.getAttribute('type')});
   const pricetxt=(priceVal&&priceVal>0)?'&nbsp;&nbsp;(&#163;'+priceVal.toFixed(2)+')':'';
   addXf+='<div>'+titleVal+userText+pricetxt+'</div>';
  });

  if(addXf && od) od.insertAdjacentHTML('beforeend','<div id="txt'+group+'" class="c_orange sopts">'+grpdisplayVal+':<span>'+addXf+'</span></div>');
  if(titles.length) selectedMap.set(group,titles);
 });

 const finalTotal=basePrice+totalCurrentPrice;
 document.querySelectorAll('.priceTotal').forEach(e=>e.textContent=finalTotal.toFixed(2));
 const tp=document.getElementById('total_price'); if(tp) tp.value=finalTotal.toFixed(2);

 let canBuyValues=[];
 selectedMap.forEach(items=>items.forEach(i=>{ if(i.canbuy) canBuyValues.push(i.canbuy.toUpperCase()); }));

 const anyIsN=canBuyValues.some(v=>v==='N');
 const allAreY=canBuyValues.length>0 && canBuyValues.every(v=>v==='Y');

 const fb=document.getElementById('formbuy'), fq=document.getElementById('formquote');
 if(!fb||!fq) return;

 if(!canBuyValues.length || allAreY){ fb.classList.remove('dn'); fq.classList.add('dn'); }
 else { fq.classList.remove('dn'); fb.classList.add('dn'); }
}



document.getElementById('formbuy')?.classList.remove('dn');

['formbuy','formquote'].forEach(id=>{
 const el=document.getElementById(id); if(!el) return;
 el.onclick=null;
 el.addEventListener('click',function(){
  const missing=requiredMap.filter(g=>!selectedMap.has(g));
  const missingDisp=missing.map(g=>groupTxtMap.get(g)||g);
  if(missing.length){
   showMessageAlert({notifHeader:'',notifMessage:'Please select options for required groups:<br><br>'+missingDisp.map(g=>`<div class="selGrMsg"><span class="bullet">&bull;</span> ${g}</div>`).join(''),closeStatus:'show',dataReload:'N'},'message','');
   return;
  }

  const missUE=[];
  document.querySelectorAll('.xfield:checked').forEach(x=>{
   if(x.getAttribute('data-userenter')==='Y'){
    const u=document.getElementById('ue'+x.id);
    if(u && !String(u.value||'').trim()){ u.classList.add('errorBorderRed'); missUE.push(x.getAttribute('title')||'an option requiring input'); }
   }
  });
  if(missUE.length){
   showMessageAlert({notifHeader:'',notifMessage:'Please fill in the required details for:<br><br>'+missUE.map(txt=>`<div class="selGrMsg"><span class="bullet">&bull;</span> ${txt}</div>`).join(''),closeStatus:'show',dataReload:'N'},'message','');
   return;
  }

  hideAllForms();
  document.getElementById('form1BuyQuote')?.classList.remove('dn');

  if(this.id==='formbuy'){
   document.getElementById('submitBuy')?.classList.remove('dn');
   document.getElementById('submitQuote')?.classList.add('dn');
  }else{
   document.getElementById('submitBuy')?.classList.add('dn');
   document.getElementById('submitQuote')?.classList.remove('dn');
  }
  resizeHeight();
 });
});



function toggleDeliveryForm(){
 const v=document.querySelector('input[name="diffDelivery"]:checked')?.value, el=document.getElementById('form1BuyQuoteDelivery');
 if(!el) return;
 if(v==='Y'){ el.classList.remove('dn'); el.style.display=''; el.style.maxHeight=''; el.style.overflow=''; }
 else{
  el.style.maxHeight=el.scrollHeight+'px'; el.style.overflow='hidden'; el.style.transition='max-height .25s ease';
  requestAnimationFrame(()=>el.style.maxHeight='0px');
  el.addEventListener('transitionend',function h(){ el.classList.add('dn'); el.style.display='none'; el.style.maxHeight=''; el.style.overflow=''; el.removeEventListener('transitionend',h); });
 }
}
document.addEventListener('change',e=>{ if(e.target && e.target.matches('input[name="diffDelivery"]')) toggleDeliveryForm(); });
toggleDeliveryForm();

function hideAllForms(){
 document.querySelectorAll('*').forEach(e=>e.classList.remove('errorBorderRed'));
 document.querySelectorAll('#form1BuyQuote,#form1BuyQuoteDelivery,#form2,.fAsk,.fSave').forEach(e=>e.classList.add('dn'));
 document.querySelectorAll('input[name="diffDelivery"][value="Y"]').forEach(e=>e.checked=false);
}

function closeShowAll(){
 document.querySelectorAll('.colorsbox').forEach(box=>{
  if(!box.querySelector('.showmorelabel')) return;
  const ileInput=box.querySelector('input[type="hidden"][name="showNumber"]'); if(!ileInput) return;
  const ile=parseInt(ileInput.value,10); if(Number.isNaN(ile)) return;
  const ileH=ile*27+15, ml20=box.querySelector('.ml20'); if(!ml20) return;
  box.style.overflow='hidden';
  ml20.style.height=ileH+'px'; ml20.style.overflow='hidden';
  document.querySelectorAll('.showmorelabel').forEach(e=>e.style.display='');
  const checked=ml20.querySelector('input:checked');
  if(checked) ml20.scrollTop=0-(checked.getBoundingClientRect().top-ml20.getBoundingClientRect().top);
 });
}

 
document.getElementById('contactSend')?.addEventListener('click',function(){
 const f=document.getElementById('actionForm'); if(!f) return;
 sendAjaxAction(new FormData(f));
});

['submitBuy','submitQuote','designToken'].forEach(id=>{
 const el=document.getElementById(id);
 if(!el) return;
 el.onclick=null;
 el.addEventListener('click',function(e){
  e.preventDefault();
  const f=document.getElementById('actionForm'); if(!f) return;
  const fd=new FormData(f); fd.append('cmd',this.id);
  sendAjaxAction(fd);
 });
});

['savefAsk','sendfSave'].forEach(id=>{
 document.getElementById(id)?.addEventListener('click',function(){
  const f=document.getElementById('actionForm'); if(!f) return;
  const fd=new FormData(f);
  fd.append('cmd',this.id);
  fd.append('returnURL',this.getAttribute('data-returnurl')||'');
  sendAjaxAction(fd);
 });
});

 
document.querySelectorAll('.showmorelabel').forEach(el=>el.addEventListener('click',function(){
 closeShowAll();
 const p=this.parentElement; if(!p) return;
 p.style.height='auto';
 p.querySelectorAll('.ml20').forEach(x=>x.style.height='auto');
 p.querySelectorAll('.showmorelabel').forEach(x=>x.style.display='none');
 resizeHeight();
}));

document.querySelectorAll('#tabsMenu .button').forEach(btn=>btn.addEventListener('click',function(){
 document.querySelectorAll('.button').forEach(b=>b.classList.remove('button_act'));
 this.classList.add('button_act');
 const tab=this.getAttribute('data-show'); console.log(tab);
 document.querySelectorAll('.desc').forEach(d=>d.classList.remove('db'));
 const t=document.getElementById(tab); if(t) t.classList.add('db');
}));

function resizeHeight(){
 window.requestAnimationFrame(()=>{ 
  const rp=document.querySelector('.right_panel'), hc=document.querySelector('.halficircle');
  if(rp&&hc) hc.style.height=rp.offsetHeight+'px';
 });
}

document.getElementById('tacShow')?.addEventListener('click',function(){
 const f=document.getElementById('actionForm'); if(!f) return;
 const fd=new FormData(f);
 fd.append('cmd',this.id);
 sendAjaxAction(fd,'message_tac');
});

 /*function resizeHeight()
 {
  var hProdRight=$('.right_panel').height();
  $('.halficircle').css("height",hProdRight);
  console.log("hProdRight",hProdRight);
 }*/

function ScrollIMGBig(){
 const s=document.querySelector('.proddetails'),
       c=document.querySelector('.proddetcanvas'),
       t=20;
 if(!s||!c) return;

 s.style.marginTop='0';

 const sTop=s.getBoundingClientRect().top+window.scrollY,
       sH=s.offsetHeight,
       sBot=sTop+sH,
       cTop=c.getBoundingClientRect().top+window.scrollY,
       cH=c.offsetHeight,
       cBot=cTop+cH,
       dW=window.scrollY;

 if(dW>sTop && cBot>(sH+dW)){
  s.style.marginTop=Math.max(0,dW-sTop+t)+'px';
 }else{
  if(cBot>(sH+dW-t) && cBot>(sH+dW)){
   s.style.marginTop=Math.max(0,dW-sTop-t)+'px';
  }else{
   s.style.marginTop=(cBot-sBot-t)+'px';
  }
 }
}

 
function sendAjaxAction(form_data,nclass='message'){
 fetch(document.getElementById('actionForm').action,{
  method:'POST',body:form_data,cache:'no-store'
 })
 .then(r=>r.json())
 .then(data=>{
  console.log(data);
  if(data.reload==='Y'){
   if(data.returnURL?.length) window.location.replace(data.returnURL);
  }else{
   if(data.removerecordsIDs?.length){
    data.removerecordsIDs.forEach(id=>document.getElementById(id)?.remove());
   }
   showMessageAlert(data,nclass);
   data.firldsRed?.forEach(v=>{
    document.querySelectorAll('input[name="'+v+'"],select[name="'+v+'"],textarea[name="'+v+'"]')
     .forEach(e=>e.classList.add('errorBorderRed'));
   });
  }
 });
}


document.querySelectorAll('.closeX').forEach(e=>e.addEventListener('click',function(){
 const m=document.getElementById('message');
 m.className='dn'; m.style.display='none';
}));

function showMessageAlert(datares,nclass='message',mode=''){
 const m=document.getElementById('message');
 const c=m.querySelector('.closeX');
 if(datares.closeStatus==='hide') c.style.display='none';
 c.dataset.reload=datares.dataReload;
 m.querySelector('.notifHeader').innerHTML=datares.notifHeader;
 m.querySelector('.notifMessage').innerHTML=datares.notifMessage;
 if(mode==='YN') m.querySelector('.notifButtons').style.display='inline-flex';
 m.classList.add(nclass); m.style.display='';
}


document.addEventListener('scroll',ScrollIMGBig);

document.querySelectorAll('input[name="iWantTo"]').forEach(el=>el.addEventListener('change',function(){
 const v=this.value,f2=document.getElementById('form2'); f2?.classList.remove('dn');
 document.querySelectorAll('.fAsk,.fSave').forEach(e=>e.classList.add('dn'));
 document.querySelectorAll('.'+v).forEach(e=>e.classList.remove('dn'));
 resizeHeight();
}));

document.querySelectorAll('#product_details_a,#product_details_amob').forEach(el=>el.addEventListener('click',function(e){
 e.preventDefault();
 const b=document.querySelector('#tabsMenu .button[data-show="descpminfo"]'); b?.click();
 b?.scrollIntoView({behavior:'smooth',block:'start'});
}));


function handleWant2FormsVisibility(){
 const hasSel=document.querySelector('.xfield[type="radio"]:checked,.xfield[type="checkbox"]:checked');
 const act=document.querySelector('input[name="iWantTo"]:checked')?.value;
 const w=document.getElementById('want2forms'), f2=document.getElementById('form2');
 document.querySelectorAll('.fAsk,.fSave').forEach(e=>e.classList.add('dn'));
 if(hasSel){
  w.classList.remove('dn'); w.style.display='';
  if(act){ f2.classList.remove('dn'); document.querySelectorAll('.'+act).forEach(e=>e.classList.remove('dn')); }
 }else{
  w.classList.add('dn'); w.style.display='none'; f2.classList.add('dn');
 }
 resizeHeight();
}

document.querySelectorAll('.xfield[type="radio"],.xfield[type="checkbox"]').forEach(e=>e.addEventListener('change',handleWant2FormsVisibility));
handleWant2FormsVisibility();
document.querySelectorAll('.xfield[type="checkbox"]:checked,.xfield[type="radio"]:checked').forEach(e=>e.dispatchEvent(new Event('change')));
