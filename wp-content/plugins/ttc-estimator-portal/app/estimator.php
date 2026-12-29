<?php exit; // Served only through the logged-in /estimator/ page. ?>
<!DOCTYPE html>

<html lang="en"><head><meta charset="utf-8"/><meta content="width=device-width,initial-scale=1" name="viewport"/><meta name="robots" content="noindex,nofollow"/><meta name="theme-color" content="#DD1F42"/><meta name="format-detection" content="telephone=no"/><link rel="apple-touch-icon" href="%%ASSET_ICON%%"/><link rel="icon" href="%%ASSET_ICON%%"/><title>Theatre Compliance Site Assessment</title><link rel="preconnect" href="https://fonts.googleapis.com"/><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/><link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet"/><link rel="stylesheet" href="%%ASSET_PORTALCSS%%"/><!--TTC_CONFIG--><style>
/* Estimator form — match job-report edit-block chrome */
main.page-shell{max-width:var(--tc-page);margin:28px auto;padding:0 20px 40px}
#jobClient{font-weight:700;color:var(--tc-ink)}
body.list-mode .job-state{display:none!important}
body.list-mode #form{display:none!important}
html.boot-list #form,html.boot-list .job-state,html.boot-list .view-switch,html.boot-list #stepperBar,html.boot-list #stepNav{display:none!important}
.job-state{display:flex;flex-wrap:wrap;gap:6px;margin-top:10px;align-items:center}
.list-view{margin-top:8px}
.list-tools{display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin:0 0 8px}
.list-tools input[type=search]{flex:1;min-width:200px}
#saveStatus:empty,.sync:empty,.panel-status:empty{display:none}
.titles{min-width:0;flex:1 1 280px}

#form.v15-form{
  display:flex;flex-direction:column;gap:18px;
  max-width:var(--tc-page);margin:0;padding:0;background:transparent;border:0;box-shadow:none
}
.v15-form > section,
.v15-form > article,
.v15-form > .form-end{
  background:rgba(252,253,251,.9);
  border:1px solid rgba(197,212,201,.7);
  border-radius:var(--tc-radius);
  box-shadow:var(--tc-shadow-sm);
  padding:18px 20px;
  margin:0
}
.v15-form h2{
  margin:0 0 14px;padding:0;border:0;
  font:700 20px/1.25 var(--font-display);
  letter-spacing:-.02em;color:var(--tc-forest)
}
.v15-form h3{
  margin:18px 0 10px;padding:0;border:0;
  font:700 16px/1.3 var(--font-display);color:var(--tc-pine)
}
.v15-form .muted{color:var(--tc-muted);font-size:13px;margin:0 0 12px}
.v15-form .grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px 16px;align-items:start}
.v15-form .grid > .field-span{grid-column:1/-1}
.v15-form .other-field,.v15-form .conditional-fields{display:flex;flex-direction:column;gap:4px;margin-top:8px;min-width:0}
.v15-form .other-field[hidden],.v15-form .conditional-fields[hidden]{display:none!important}
.v15-form .compactChoices{margin-top:0}
.v15-form details.compactChoices > summary{
  cursor:pointer;list-style:none;font-weight:500;color:var(--tc-ink);
  padding:11px 13px;border:1px solid #b7c8bc;border-radius:10px;background:#fff
}
.v15-form details.compactChoices > summary::-webkit-details-marker{display:none}
.v15-form details.compactChoices[open] > summary{border-bottom-left-radius:0;border-bottom-right-radius:0;border-bottom-color:var(--tc-line-soft)}
.v15-form details.compactChoices .checks{padding:10px;border:1px solid #b7c8bc;border-top:0;border-radius:0 0 10px 10px;background:#fff}

.v15-form .grid > div,
.v15-form #docs > div,
.v15-form #office > div,
.v15-form #pricingMeta > div,
.v15-form article .grid > div{
  display:flex;flex-direction:column;align-items:stretch;min-width:0
}
.v15-form label{
  display:block;
  font-weight:600;font-size:13.5px;line-height:1.35;
  color:var(--tc-ink);
  margin:14px 0 6px;padding:0
}
.v15-form .grid > div > label:first-child,
.v15-form #docs > div > label:first-child,
.v15-form #office > div > label:first-child,
.v15-form #pricingMeta > div > label:first-child,
.v15-form article .grid > div > label:first-child{margin-top:0}
.v15-form input,.v15-form select,.v15-form textarea{width:100%;max-width:100%}
.v15-form .checks{display:flex;flex-wrap:wrap;gap:8px;margin-top:2px}
.v15-form .checks label{
  font-weight:500;margin:0;padding:8px 10px;
  border:1px solid var(--tc-line-soft);border-radius:8px;
  display:flex;gap:8px;align-items:flex-start;background:#fff
}
.v15-form .checks input{width:auto;margin-top:2px}
.v15-form .photos{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-top:8px}
.v15-form .photos figure{margin:0;background:#fff;border:1px solid var(--tc-line-soft);border-radius:10px;padding:8px}
.v15-form .photos img{width:100%;height:160px;object-fit:contain;display:block}
.v15-form .serviceHead{
  display:flex;justify-content:space-between;align-items:center;gap:8px;
  margin:0;padding:2px 0;cursor:pointer;user-select:none
}
.v15-form .serviceHead h3{margin:0;flex:1 1 auto;min-width:0}
.v15-form .serviceBody{margin-top:12px}
.v15-form article.is-collapsed .serviceBody{display:none}
.v15-form .serviceToggle{
  color:var(--tc-pine);border-color:var(--tc-line);background:#fff
}
.v15-form .serviceToggle svg{transition:transform .18s ease}
.v15-form article.is-collapsed .serviceToggle svg{transform:rotate(-90deg)}
.v15-form .serviceHead .icon-btn.danger{cursor:pointer}

.v15-form .total{font-size:18px;font-weight:700;color:var(--tc-forest);margin:0 0 10px}
.v15-form .icon-btn{
  padding:8px;min-width:38px;height:38px;flex:none;
  display:inline-flex;align-items:center;justify-content:center
}
.v15-form .icon-btn svg{display:block;width:18px;height:18px}
.v15-form .icon-btn.danger{
  color:var(--tc-danger);border-color:rgba(176,42,55,.35);background:rgba(255,248,248,.96)
}
.v15-form .icon-btn.danger:hover{background:var(--tc-danger-soft)}
.v15-form .photo-remove{position:absolute;top:8px;right:8px}
.v15-form .photos figure{position:relative}
#tcConfirm{
  position:fixed;inset:0;z-index:120;
  display:flex;align-items:center;justify-content:center;
  padding:20px;background:rgba(12,28,20,.52);backdrop-filter:blur(3px)
}
#tcConfirm .box{
  width:100%;max-width:420px;margin:0;
  background:var(--tc-paper);border:1px solid var(--tc-line-soft);
  border-radius:16px;padding:22px 24px;
  box-shadow:0 24px 70px rgba(10,24,16,.28)
}
#tcConfirm .box h2{margin:0;font-size:20px;color:var(--tc-forest);font-family:var(--font-display)}
#tcConfirm .box p{margin:12px 0 0;color:var(--tc-muted);font-size:14px;line-height:1.45}
#tcConfirm .form-actions{justify-content:flex-end;margin-top:18px}
#tcConfirm button.remove{background:var(--tc-danger-soft);color:var(--tc-danger);border-color:#e6c4c1}
/* compactChoices chrome handled above */
.v15-form article{
  background:#fff;border:1px solid var(--tc-line-soft);border-radius:10px;
  box-shadow:none;padding:14px 16px;margin:12px 0 0
}
.v15-form #pricingToggle{width:100%}
.v15-form .printval{display:none}
.v15-form .form-end{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
.v15-form button.remove{background:var(--tc-danger-soft);color:var(--tc-danger)}
.v15-form .admin-note{
  border:1px solid #b9d3c4;background:#edf6f0;padding:12px;border-radius:10px;color:#174c32;margin:12px 0
}
@media(max-width:650px){
  main.page-shell{margin:0;padding:56px 12px 28px}
  #form.v15-form{gap:14px}
  .v15-form > section,.v15-form > article,.v15-form > .form-end{padding:14px 16px;border-radius:12px}
  .v15-form .grid,.v15-form .photos{grid-template-columns:1fr}
}
@media print{
  .portal,.portal-menu-btn,.portal-scrim,.page-head,.noprint,input[type=file],button{display:none!important}
  body{background:#fff!important}
  main.page-shell{margin:0;padding:0;max-width:none}
  #form.v15-form{gap:0}
  .v15-form input:not([type=checkbox]):not([type=file]),.v15-form textarea,.v15-form select{display:none!important}
  .v15-form .printval{display:block;white-space:pre-wrap;margin:4px 0 10px}
  .v15-form .checks label{display:none}
  .v15-form .checks label:has(input:checked){display:inline-flex}
  .v15-form > section,.v15-form > article,.v15-form > .form-end,
  .v15-form article{border:0;box-shadow:none;padding:8px 0;background:transparent}
  @page{size:A4;margin:12mm}
}

/* Breadcrumb row + layout switcher */
.crumb-row{
  display:flex;align-items:center;justify-content:space-between;gap:12px;
  margin:0 0 8px;padding:0;background:transparent;border:0;box-shadow:none
}
.crumb-row .crumb{
  margin:0;padding:0;background:transparent!important;border:0;box-shadow:none
}
.crumb,.crumb-link,.crumb-current,.crumb-sep{background:transparent!important;box-shadow:none}
.view-switch{
  display:inline-flex;align-items:center;gap:0;flex:none;
  border:1px solid var(--tc-line);border-radius:999px;overflow:hidden;background:#fff
}
.view-switch button{
  appearance:none;margin:0;border:0;border-radius:0;padding:6px 12px;
  font:600 12px/1.2 var(--font-ui);letter-spacing:.04em;text-transform:uppercase;
  background:transparent;color:var(--tc-muted);cursor:pointer;min-width:44px
}
.view-switch button.on{background:var(--tc-forest);color:#fff}
.view-switch button:not(.on):hover{background:rgba(20,53,38,.06);color:var(--tc-pine)}
body.list-mode .view-switch{display:none!important}
body.list-mode #stepperBar,body.list-mode #stepNav{display:none!important}

/* V2 stepper */
#stepperBar{
  display:none;gap:8px;flex-wrap:wrap;align-items:center;
  padding:14px 16px;margin:0 0 14px;
  background:rgba(252,253,251,.9);border:1px solid rgba(197,212,201,.7);
  border-radius:var(--tc-radius);box-shadow:var(--tc-shadow-sm)
}
body.form-v2:not(.list-mode) #stepperBar{display:flex}
.step-pill{
  appearance:none;border:1px solid var(--tc-line);background:#fff;color:var(--tc-muted);
  border-radius:999px;padding:7px 12px;font:600 12.5px/1.2 var(--font-ui);cursor:pointer
}
.step-pill:hover{border-color:#b5c7ba;color:var(--tc-pine)}
.step-pill.on{background:var(--tc-forest);border-color:var(--tc-forest);color:#fff}
.step-pill.done{color:var(--tc-pine);border-color:#b5c7ba;background:#f3f8f4}
#stepNav{
  display:none;gap:8px;flex-wrap:wrap;align-items:center;justify-content:flex-end;
  margin-top:0
}
body.form-v2:not(.list-mode) #stepNav{display:flex}
#stepNav .step-actions{display:flex;gap:8px;flex-wrap:wrap}
body.form-v2:not(.list-mode) #form.v15-form > section[data-step]{display:none}
body.form-v2:not(.list-mode) #form.v15-form > section[data-step].step-active{display:block}
body.form-v1 #stepperBar,body.form-v1 #stepNav{display:none!important}
@media(max-width:650px){
  .crumb-row{align-items:flex-start}
  .view-switch button{padding:6px 10px}
  #stepperBar{gap:6px;padding:12px}
  .step-pill{padding:6px 10px;font-size:12px}
}
</style><script>if(location.hash!=='#new'&&!/^#(open|pdf)=/.test(location.hash))document.documentElement.classList.add('boot-list');</script></head><body><button type="button" id="portalMenuBtn" class="portal-menu-btn hidden" aria-controls="portalBar" aria-expanded="false">Menu</button><div id="portalScrim" class="portal-scrim" hidden></div><aside id="portalBar" class="portal hidden" aria-label="Staff portal"><div class="portal-brand"><img src="%%ASSET_LOGO%%" data-asset="logo" alt="Theatre Compliance"/></div><div class="portal-in"><nav id="portalNav" aria-label="Tools"></nav><div id="userbar" class="hidden"><span id="userName"></span><span id="userRole"></span><a id="logoutLink" href="#">Sign out</a></div></div></aside><main class="page-shell">
<header class="page-head"><div class="titles"><div class="crumb-row"><nav class="crumb" aria-label="Breadcrumb"><button type="button" class="crumb-link" id="crumbParent">Estimator</button><span class="crumb-sep" aria-hidden="true">/</span><span class="crumb-current" id="crumbCurrent">New job</span></nav><div class="view-switch noprint" role="group" aria-label="Form layout version"><button type="button" id="viewV1" data-view="v1" class="on" aria-pressed="true">V1</button><button type="button" id="viewV2" data-view="v2" aria-pressed="false">V2</button></div></div><h1 id="jobNo">New job</h1><p class="jobline" id="pageSub"><span id="jobClient"></span><span id="jobSite"></span></p><div class="job-state"><p id="saveStatus" role="status"></p><p id="syncState" class="sync" role="status"></p></div></div><div class="page-actions" id="pageActions"></div></header>
<section id="savedPanel" class="list-view hidden" aria-labelledby="jobNo"><section class="tools-panel surface" aria-label="Search saved jobs"><div class="tools list-tools"><input type="search" id="savedSearch" placeholder="Search by job number, client or site" aria-label="Search saved jobs"/></div></section><section class="list-panel surface" aria-label="Saved jobs"><p id="panelStatus" class="panel-status" role="status" hidden></p><table class="data-table"><thead><tr><th scope="col">No.</th><th scope="col">Client</th><th scope="col">Site</th><th scope="col">Date</th><th scope="col">Estimator</th><th scope="col">Status</th><th scope="col">Updated</th><th scope="col">Actions</th></tr></thead><tbody id="savedList"></tbody></table></section></section>
<div id="stepperBar" class="noprint" role="tablist" aria-label="Form steps" hidden></div><div id="form" class="v15-form"><section data-step="1" class="step-active"><h2>1. Client &amp; site details</h2><div id="client" class="grid"></div></section><section data-step="2"><h2>2. Add services / separate quotation items</h2><p class="muted">Choose the first service below. Use + Add Another Service to create a separate assessment for the same client.</p><div class="noprint"><select id="pick"><option value="">Choose a service to add...</option></select></div><div id="items"></div><button id="addAnother" class="noprint" type="button" hidden>+ Add Another Service</button></section><section data-step="3"><h2>3. Site-wide requirements</h2><div id="site" class="grid"></div><div id="docs"></div></section><section data-step="4"><h2>4. Office summary</h2><div id="summary"></div><p class="muted">Labour hours are person-hours, not elapsed job duration. Each service is assessed separately.</p><div id="office"></div><button class="secondary" onclick="printCopy()">Save assessment PDF / share</button><p class="muted">Save PDF using the print dialog, then share the saved file via Teams, WhatsApp, message or email.</p></section><section id="pricingSection" class="noprint" data-step="5"><h2>5. Office use only  -  pricing</h2><button id="pricingToggle" type="button" aria-expanded="false">Open Office Pricing ▾</button><div id="pricingBody" hidden><div id="pricingMeta" class="grid"></div><p>Include travel hours and accommodation in the service price. Select whether machine hire is required and whether it is included or charged separately. </p><p class="admin-note"><strong>Important Note for Admin:</strong> All prices provided in this form are exclusive of GST. Admin must add the applicable GST when preparing the official client quotation or proposal. Ensure any separately charged equipment hire is also included before calculating GST.</p><div id="pricing"></div><button onclick="printCopy(true)">Print office copy with pricing</button><p class="muted">This offline file does not enforce staff permissions.</p><button onclick="send()">Prepare email to office</button><p class="muted">Attach the saved draft or PDF manually. This offline form does not send email automatically.</p></div></section><div id="endActions" class="form-end noprint">
<button type="button" class="primary" onclick="saveNow()">Save</button>
<button type="button" class="secondary" onclick="clearForm()">Clear form</button>
<button type="button" class="secondary" onclick="printCopy(false)">Print / Save PDF</button>
</div><div id="stepNav" class="noprint" hidden><button type="button" class="secondary" id="stepBack">Back</button><button type="button" class="primary" id="stepNext">Next</button></div>
</div>
</main>

<script>
let pending=0;var restoring=false;

const VIEW_KEY='ttc-estimator-form-view';
const STEP_LABELS=['Client','Services','Site','Summary','Pricing'];
let formView='v1', formStep=1;
function readStoredView(){
  try{const v=localStorage.getItem(VIEW_KEY);if(v==='v1'||v==='v2')return v}catch(e){}
  return 'v1';
}
function setFormView(view,persist){
  formView=(view==='v2')?'v2':'v1';
  document.body.classList.toggle('form-v1',formView==='v1');
  document.body.classList.toggle('form-v2',formView==='v2');
  const b1=document.getElementById('viewV1'),b2=document.getElementById('viewV2');
  if(b1){b1.classList.toggle('on',formView==='v1');b1.setAttribute('aria-pressed',String(formView==='v1'))}
  if(b2){b2.classList.toggle('on',formView==='v2');b2.setAttribute('aria-pressed',String(formView==='v2'))}
  const bar=document.getElementById('stepperBar'),nav=document.getElementById('stepNav');
  if(bar)bar.hidden=formView!=='v2';
  if(nav)nav.hidden=formView!=='v2';
  if(formView==='v2'){renderStepper();showStep(formStep)}
  else{
    document.querySelectorAll('#form > section[data-step]').forEach(s=>{s.classList.add('step-active');s.hidden=false});
  }
  if(persist!==false){try{localStorage.setItem(VIEW_KEY,formView)}catch(e){}}
}
function renderStepper(){
  const bar=document.getElementById('stepperBar');if(!bar)return;
  bar.replaceChildren();
  STEP_LABELS.forEach((label,i)=>{
    const n=i+1;
    const b=document.createElement('button');
    b.type='button';b.className='step-pill'+(n===formStep?' on':'')+(n<formStep?' done':'');
    b.textContent=n+'. '+label;b.setAttribute('role','tab');b.setAttribute('aria-selected',String(n===formStep));
    b.onclick=()=>showStep(n);
    bar.append(b);
  });
}
function showStep(n){
  formStep=Math.max(1,Math.min(STEP_LABELS.length,n|0));
  document.querySelectorAll('#form > section[data-step]').forEach(s=>{
    const sn=parseInt(s.getAttribute('data-step'),10)||0;
    const on=sn===formStep;
    s.classList.toggle('step-active',on);
    if(formView==='v2')s.hidden=!on; else s.hidden=false;
  });
  // In stepper, open pricing body when on pricing step
  if(formStep===5){
    const body=document.getElementById('pricingBody'),tog=document.getElementById('pricingToggle');
    if(body){body.hidden=false}
    if(tog){tog.textContent='Close Office Pricing ▴';tog.setAttribute('aria-expanded','true')}
  }
  const back=document.getElementById('stepBack'),next=document.getElementById('stepNext');
  if(back)back.disabled=formStep<=1;
  if(next)next.textContent=formStep>=STEP_LABELS.length?'Done':'Next';
  renderStepper();
  if(formView==='v2'){
    const active=document.querySelector('#form > section.step-active');
    if(active)active.scrollIntoView({block:'start',behavior:'smooth'});
  }
}
function setupFormViewSwitcher(){
  formView=readStoredView();
  document.body.classList.add('form-'+formView);
  const b1=document.getElementById('viewV1'),b2=document.getElementById('viewV2');
  if(b1)b1.onclick=()=>setFormView('v1');
  if(b2)b2.onclick=()=>setFormView('v2');
  const back=document.getElementById('stepBack'),next=document.getElementById('stepNext');
  if(back)back.onclick=()=>showStep(formStep-1);
  if(next)next.onclick=()=>{if(formStep>=STEP_LABELS.length){document.getElementById('endActions')?.scrollIntoView({block:'nearest',behavior:'smooth'});return}showStep(formStep+1)};
  setFormView(formView,false);
}
function notice(msg,warn){if(typeof setStatus==='function')setStatus(msg,!!warn)}
const ICO_TRASH='<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6 19a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V7H6zm3-8h1.5v8H9zm4.5 0H15v8h-1.5zM15.5 4l-1-1h-5l-1 1H5v2h14V4z"/></svg>';
const ICO_CHEVRON='<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7.41 8.59 12 13.17l4.59-4.58L18 10l-6 6-6-6z"/></svg>';
function serviceHasData(a){
  const v=values(a);
  for(const k in v){
    const x=v[k];
    if(typeof x==='boolean'){if(x)return true;continue}
    if(String(x==null?'':x).trim()!=='')return true;
  }
  if(a.photos&&a.photos.length)return true;
  const pr=prices[a.dataset.key];
  if(pr&&Object.keys(pr).some(k=>String(pr[k]==null?'':pr[k]).trim()!==''))return true;
  return false;
}
async function removeService(a){
  const go=()=>{delete prices[a.dataset.key];a.remove();summary();markDirty()};
  if(!serviceHasData(a)){go();return}
  if(await askConfirm('Remove this service?','Its office pricing will be removed with it. This cannot be undone.','Remove'))go();
}
let activeStatus='In Progress';

/* ---------- V15 Internal Quotation Form (form builders only) ---------- */
const catalog={"Curtain Dry Cleaning": {"options": {"Method": ["On-site", "Off-site", "To be assessed"], "Fabric": ["Wool", "Velvet", "Cotton", "Polyester", "Unknown"]}, "fields": []}, "Fire Retardant Treatment": {"options": {"Application method": ["Spray", "Dip / immersion", "To be assessed"], "Treatment type": ["Permanent (chemical bonding)", "Temporary / topical", "Re-treatment of existing fabric"], "Fabric": ["Wool", "Velvet", "Cotton", "Polyester", "Unknown"]}, "fields": []}, "Flame Testing & Certification": {"options": {"Scope": ["Flame test sampling", "Certificate of Compliance issue", "Re-test of previously treated fabric"]}, "fields": []}, "Inspection & Maintenance": {"options": {"Scope": ["Condition inspection", "Compliance / certification check", "Fitting and track maintenance", "Anchor point inspection"]}, "fields": []}, "Repairs & Alterations": {"options": {"Scope": ["Hemming / resizing", "Patch repair", "Reline", "Track / rigging repair"], "Fabric": ["Wool", "Velvet", "Cotton", "Polyester", "Unknown"]}, "fields": []}, "Chair / Seating Cleaning": {"options": {"Type": ["Fabric", "Vinyl", "Leather", "Other"], "Scope": ["Seat", "Back", "Armrests", "Spot treatment", "Fabric protection"]}, "fields": []}, "Consultation": {"options": {"Purpose": ["Pre-purchase advice", "Compliance audit", "Venue fit-out advice", "Other"]}, "fields": []}, "Other Service": {"options": {}, "fields": ["Service name"]}}; const $=x=>document.getElementById(x);let seq=0;let prices={};function el(t,txt){let n=document.createElement(t);if(txt)n.textContent=txt;return n}function currency(i){i.classList.add('currencyInput');i.parentElement.classList.add('currencyField')}function field(parent,name,type='text',opts=[]){let w=el('div'),l=el('label',name),i=el(type==='textarea'?'textarea':type==='select'?'select':'input');i.dataset.name=name;if(type==='select'){['',...opts].forEach(x=>{let o=el('option',x||'Select / not assessed');o.value=x;i.append(o)})}else if(type!=='textarea'){i.type=type;if(type==='number'){i.min=0;i.step='any'}}if(type==='textarea')w.classList.add('field-span');w.append(l,i);parent.append(w);i.addEventListener('input',summary);return i}function checks(parent,name,opts){let w=el('div'),g=el('div');g.className='checks';w.append(el('label',name),g);opts.forEach(x=>{let l=el('label'),i=el('input');i.type='checkbox';i.dataset.name=name+' | '+x;l.append(i,document.createTextNode(' '+x));g.append(l)});if(parent.classList.contains('grid')||parent.id==='site'||parent.id==='docs')w.classList.add('field-span');parent.append(w);if(parent.id==='site'||parent.id==='docs'){let d=el('details'),sm=el('summary','Select applicable options');d.className='compactChoices';g.replaceWith(d);d.append(sm,g);let update=()=>{let selected=[...g.querySelectorAll('input:checked')].map(i=>i.dataset.name.split(' | ')[1]);sm.textContent=selected.length?selected.join(', '):'Select applicable options'};g.addEventListener('change',update);}return w}function fields(parent,names){names.forEach(x=>field(parent,x))}fields($('client'),['Client / Facility','Site address','Contact person']);const position=field($('client'),'Contact Person Position','select',['General Manager','Facility Manager','Maintenance Manager','Maintenance Officer','Operations Manager','Site Manager','Building Manager','Property Manager','Village Manager','Clinical Manager','Administration Officer','Business Manager','School Principal','Other']);let positionOther=el('div');positionOther.className='other-field';position.parentElement.append(positionOther);const otherPosition=field(positionOther,'Specify Position');function positionVisibility(){positionOther.hidden=position.value!=='Other';}position.addEventListener('change',positionVisibility);positionVisibility();fields($('client'),['Phone','Email','Estimator','Reference / job number']);field($('client'),'Inspection date','date');field($('client'),'Preferred service date / frequency').parentElement.classList.add('field-span');function conditional(parent,control,allowed,build){let host=control.parentElement||parent;host.classList.add('field-span');let w=el('div');w.className='conditional-fields';host.append(w);build(w);let update=()=>w.hidden=!allowed.includes(control.value);control.addEventListener('change',update);control.addEventListener('input',update);update();return w}function otherCheck(parent,title,opts){let wrap=checks(parent,title,[...opts,'Other']);let c=[...wrap.querySelectorAll('[data-name]')].find(i=>i.dataset.name===title+' | Other');let w=el('div');w.className='other-field';wrap.append(w);field(w,title+'  -  specify other');let update=()=>w.hidden=!c.checked;c.addEventListener('change',update);update()}
for(let n of ['Site access available','Parking / loading available','Water available','Power available'])field($('site'),n,'select',['Yes','No','Restricted','To be confirmed']);otherCheck($('site'),'Working hours',['Business hours','After hours','Weekends','Restricted hours']);otherCheck($('site'),'Resident restrictions',['Occupied areas','Resident movement','Noise restrictions','Infection control','None']);let tr=field($('site'),'Additional travel required','select',['Yes','No','To be confirmed']);conditional($('site'),tr,['Yes'],w=>field(w,'Total combined staff travel hours','number'));let ac=field($('site'),'Accommodation required','select',['Yes','No','To be confirmed']);conditional($('site'),ac,['Yes'],w=>{field(w,'Accommodation days','number');field(w,'Accommodation nights','number')});otherCheck($('site'),'Site hazards / controls',['Working at heights','Slips / trips','Electrical hazards','Chemicals','Suspected asbestos','Residents / public access','Manual handling','Isolation / barricades','PPE','Traffic control']);otherCheck($('site'),'Client responsibilities',['Provide access','Move furniture','Clear work areas','Provide water / power','Notify residents','Arrange shutdown','Provide parking']);field($('site'),'Additional site-wide notes','textarea');$('docs').append(el('h3','Company documents  -  send with proposal'));otherCheck($('docs'),'Company documents',['SWMS','SOP','Public Liability','Workers Compensation','ISO 9001','ISO 45001']);$('docs').append(el('h3','Field staff documents'));otherCheck($('docs'),'Staff documents',['Site Induction','Police Check','Working With Children Check','Updated Flu Vaccine Certificate','COVID Vaccine Certificate']);otherCheck($('docs'),'Site Induction / Does the Client Use a Compliance System?',['Rapid Global','Smartek','Cm3','Conserve','LinkSafe','Avetta','Site-specific induction','Coupa','Task flo','Programmed Facility Management','FM Clarity','Ideagen']);field($('office'),'Management notes / follow-up','textarea');fields($('pricingMeta'),['Pricing completed by','Position']);field($('pricingMeta'),'Pricing date','date');$('pricingToggle').onclick=()=>{let b=$('pricingBody');b.hidden=!b.hidden;$('pricingToggle').textContent=b.hidden?'Open Office Pricing ▾':'Close Office Pricing ▴';$('pricingToggle').setAttribute('aria-expanded',String(!b.hidden))};Object.keys(catalog).forEach(x=>{let o=el('option',x);o.value=x;$('pick').append(o)});function setServiceCollapsed(a,collapsed){
  a.classList.toggle('is-collapsed',!!collapsed);
  const tog=a.querySelector('.serviceToggle');
  if(tog){tog.setAttribute('aria-expanded',String(!collapsed));tog.title=collapsed?'Expand service':'Collapse service'}
}
function addServiceItem(name,data){if(!catalog[name])return;
document.querySelectorAll('#items article').forEach(x=>setServiceCollapsed(x,true));
let a=el('article');a.dataset.service=name;a.dataset.key=data?.key||String(++seq);seq=Math.max(seq,Number(a.dataset.key)||0);a.photos=[];
let body=el('div');body.className='serviceBody';
let h=el('h3',name);
let tog=document.createElement('button');tog.type='button';tog.className='secondary icon-btn serviceToggle';tog.setAttribute('aria-expanded','true');tog.title='Collapse service';tog.innerHTML=ICO_CHEVRON;
let r=document.createElement('button');r.type='button';r.className='secondary icon-btn danger';r.title='Remove service';r.setAttribute('aria-label','Remove service');r.innerHTML=ICO_TRASH;r.onclick=ev=>{ev.stopPropagation();removeService(a)};
let head=el('div');head.className='serviceHead';head.append(tog,h,r);
head.addEventListener('click',ev=>{if(ev.target.closest('button.danger'))return;setServiceCollapsed(a,!a.classList.contains('is-collapsed'))});
a.append(head,body);
let g=el('div');g.className='grid';body.append(g);if(name==='Other Service')field(body,'Service name').placeholder='Enter custom service name';field(body,'Areas','textarea').placeholder='List the areas included in this quotation';field(g,'Overall condition','select',['Light','Moderate','Heavy','Severe','Not assessed']);let c=catalog[name];Object.entries(c.options).forEach(([k,v])=>{if(['Service','Location','Frequency'].includes(k)||(name==='Curtain Dry Cleaning'&&k==='Method'))field(body,k,'select',v);else checks(body,k,v)});if(name==='Curtain Dry Cleaning'){let m=body.querySelector('[data-name=Method]');conditional(body,m,['On-site','Off-site'],w=>{field(w,'Number of rooms','number');field(w,'Number of curtains','number')})}field(body,'Scope of Work','textarea').placeholder='Describe exactly what work is required';field(body,'Additional Site Notes','textarea').placeholder='Any notes related to the site, access, client requirements or restrictions';let labor=el('div');labor.className='grid';body.append(labor);field(labor,'Estimated Total Job Hours','number');if(['Curtain Dry Cleaning','Fire Retardant Treatment','Inspection & Maintenance','Repairs & Alterations','Other Service'].includes(name)){let e=field(labor,'EWP required','select',['Yes','No','To be confirmed']);conditional(body,e,['Yes'],w=>{field(w,'EWP type','select',['Scissor lift','Boom lift','Vertical mast lift','Other']);field(w,'EWP size / working height');field(w,'EWP quantity','number');field(w,'EWP hire duration');field(w,'EWP other details')})}let eq=field(labor,'Equipment hire required','select',['Yes','No']);conditional(body,eq,['Yes'],w=>otherCheck(w,'Equipment required',['Boom Lift','Scissor Lift','Spray Rig','Cherry Picker']));let t=el('p');t.className='total';body.append(t);let f=el('input');f.type='file';f.accept='image/*';f.multiple=true;let ph=el('div');ph.className='photos';body.append(el('label','Site photographs'),f,ph);function render(){ph.replaceChildren();a.photos.forEach((x,i)=>{let fig=el('figure'),im=el('img');im.src=x.src;let cap=el('input');cap.value=x.caption||'';cap.placeholder='Photo caption';cap.oninput=()=>x.caption=cap.value;let b=document.createElement('button');b.type='button';b.className='secondary icon-btn danger photo-remove';b.title='Remove photo';b.setAttribute('aria-label','Remove photo');b.innerHTML=ICO_TRASH;b.onclick=()=>{a.photos.splice(i,1);render();markDirty()};fig.append(im,cap,b);ph.append(fig)})}f.onchange=async()=>{for(let file of f.files){let src=await new Promise((resolve,reject)=>{let reader=new FileReader();reader.onload=()=>resolve(reader.result);reader.onerror=reject;reader.readAsDataURL(file)});a.photos.push({src,caption:file.name})}f.value='';render();markDirty()};$('items').append(a);if(data){let v={...data.values};for(let [old,key] of [['Areas / rooms / buildings','Areas'],['Estimator scope of work / inclusions','Scope of Work'],['Exclusions / assumptions / notes','Additional Site Notes']])if(!(key in v))v[key]=v[old]||'';if(!('Estimated Total Job Hours' in v))v['Estimated Total Job Hours']=(+v['Number of technicians']||0)*(+v['Hours per technician']||0)+(+v['Additional person-hours']||0);restore(a,v);a.photos=data.photos||[];render()}summary()}function values(p){return Object.fromEntries([...p.querySelectorAll('[data-name]')].map(i=>[i.dataset.name,i.type==='checkbox'?i.checked:i.value]))}function restore(p,v){p.querySelectorAll('[data-name]').forEach(i=>{if(v&&i.dataset.name in v){if(i.type==='checkbox')i.checked=!!v[i.dataset.name];else i.value=v[i.dataset.name]}});p.querySelectorAll('select,input[type=checkbox]').forEach(i=>i.dispatchEvent(new Event('change',{bubbles:true})))}function summary(){let s=$('summary');s.replaceChildren();let total=0;let articles=[...document.querySelectorAll('#items article')];articles.forEach((a,index)=>{let v=values(a),n=Math.max(0,+v['Estimated Total Job Hours']||0),name=a.dataset.service==='Other Service'?(v['Service name']||'Other Service'):a.dataset.service;a.querySelector('h3').textContent='Service '+(index+1)+'  -  '+name;a.querySelector('.total').textContent=n.toFixed(2)+' labour hours';s.append(el('p','Service '+(index+1)+'  -  '+name+': '+n.toFixed(2)+' labour hours'));total+=n});let t=el('p','Combined labour: '+total.toFixed(2)+' hours');t.className='total';s.append(t);$('addAnother').hidden=!articles.length;renderPricing(articles);}function renderPricing(articles){let p=$('pricing');let keys=articles.map(a=>a.dataset.key).join(',');if(p.dataset.keys===keys){articles.forEach((a,i)=>{let h=p.children[i]?.querySelector('h3');if(h)h.textContent=a.querySelector('h3').textContent});return}p.dataset.keys=keys;p.replaceChildren();articles.forEach(a=>{let k=a.dataset.key,v=prices[k]||(prices[k]={}),w=el('article');w.append(el('h3',a.querySelector('h3').textContent));let g=el('div');g.className='grid';w.append(g);let total=el('p');if(!v['Machine hire required']&&(v['Separate machine hire description']||+v['Separate machine hire price'])){v['Machine hire required']='Yes';v['Machine hire charging']='Charged separately'}function bind(parent,n,t,opts=[]){let i=field(parent,n,t,opts);i.value=v[n]||'';i.addEventListener('input',()=>{v[n]=i.value;calc()});i.addEventListener('change',()=>{v[n]=i.value;calc()});return i}let servicePrice=bind(g,'Service price','number');currency(servicePrice);servicePrice.parentElement.querySelector('label').textContent='Service price ($)';let required=bind(g,'Machine hire required','select',['Yes','No']);let machine=bind(g,'Separate machine hire description','text');machine.parentElement.querySelector('label').textContent='Machine required (type / size / quantity)';let charging=bind(g,'Machine hire charging','select',['Included in service price','Charged separately']);let hire=bind(g,'Separate machine hire price','number');hire.parentElement.querySelector('label').textContent='Additional machine hire price ($, excluding GST)';currency(hire);bind(g,'Office pricing notes','textarea');function calc(){let yes=required.value==='Yes',extra=yes&&charging.value==='Charged separately';machine.parentElement.hidden=!yes;charging.parentElement.hidden=!yes;hire.parentElement.hidden=!extra;let amount=(+v['Service price']||0)+(extra?(+v['Separate machine hire price']||0):0);total.textContent='Final price (excluding GST): $'+amount.toFixed(2)}w.append(total);p.append(w);calc()})}function state(){return {version:1,assessmentStatus:activeStatus,prices,pricingMeta:values($('pricingMeta')),client:values($('client')),site:values($('site')),docs:values($('docs')),office:values($('office')),items:[...document.querySelectorAll('#items article')].map(a=>({service:a.dataset.service,key:a.dataset.key,values:values(a),photos:a.photos}))}}function save(){const a=el('a');a.href=URL.createObjectURL(new Blob([JSON.stringify(state())],{type:'application/json'}));a.download='Theatre Compliance Estimator - '+(values($('client'))['Client / Facility']||'Draft')+'.json';a.click();setTimeout(()=>URL.revokeObjectURL(a.href),1000);notice('Download completed')}async function load(i){try{if(!i.files[0])return;const d=JSON.parse(await i.files[0].text());if(d.version!==1||!Array.isArray(d.items))throw Error('Invalid draft');applyDraft(d);markDirty();notice('Imported draft')}catch(e){notice('Unable to open draft: '+e.message,true)}finally{i.value=''}}function printCopy(includePricing=false){let wasHidden=$('pricingBody').hidden;if(includePricing)$('pricingBody').hidden=false;let closed=[...document.querySelectorAll('.compactChoices:not([open])')];closed.forEach(d=>d.open=true);$('pricingSection').classList.toggle('noprint',!includePricing);document.querySelectorAll('.printval').forEach(x=>x.remove());document.querySelectorAll('input:not([type=checkbox]):not([type=file]),textarea,select').forEach(i=>{if(i.closest('.noprint')||i.closest('[hidden]'))return;let d=el('div',i.value||' - ');d.className='printval';i.after(d)});window.print();closed.forEach(d=>d.open=false);$('pricingBody').hidden=wasHidden;$('pricingSection').classList.add('noprint')}function send(){let v=values($('client'));location.href='mailto:info@theatrecompliance.com.au?subject='+encodeURIComponent('Internal estimate - '+v['Client / Facility'])+'&body='+encodeURIComponent('Please review the attached site assessment.\n\n'+$('summary').innerText+'\n\nAttach the saved PDF or draft before sending.')}$('pick').addEventListener('change',()=>{const name=$('pick').value;if(!name)return;addServiceItem(name);$('pick').value='';$('items').lastElementChild.scrollIntoView({block:'start'});});$('addAnother').onclick=()=>{let w=el('div');w.className='noprint';let l=el('label','Choose another service'),p=$('pick').cloneNode(true);p.removeAttribute('id');p.value='';w.append(l,p);$('addAnother').before(w);$('addAnother').disabled=true;p.onchange=()=>{if(!p.value)return;addServiceItem(p.value);w.remove();$('addAnother').disabled=false;$('items').lastElementChild.scrollIntoView({block:'start'});};let cancel=el('button','Cancel');cancel.className='secondary';cancel.onclick=()=>{w.remove();$('addAnother').disabled=false;};w.append(cancel);p.focus();};summary();


function meaningful(d){
  if(!d)return false;
  if(Array.isArray(d.items)&&d.items.length)return true;
  const filled=o=>{
    if(!o||typeof o!=='object')return false;
    return Object.values(o).some(v=>{
      if(typeof v==='boolean')return v;
      if(v&&typeof v==='object')return filled(v);
      return String(v==null?'':v).trim()!=='';
    });
  };
  if(filled(d.client)||filled(d.site)||filled(d.docs)||filled(d.office)||filled(d.pricingMeta)||filled(d.prices))return true;
  return false;
}
function applyDraft(d){
  d=d||{};
  restoring=true;
  try{
    $('items').replaceChildren();
    $('pricing').replaceChildren();
    $('pricing').dataset.keys='';
    prices={};seq=0;
    for(const id of ['client','site','docs','office','pricingMeta']){
      const p=$(id);if(!p)continue;
      p.querySelectorAll('[data-name]').forEach(i=>{if(i.type==='checkbox')i.checked=false;else i.value=''});
      restore(p,d[id]||{});
    }
    prices=d.prices||{};
    (Array.isArray(d.items)?d.items:[]).forEach(x=>addServiceItem(x.service,x));
    if(typeof positionVisibility==='function')positionVisibility();
    $('pricingBody').hidden=true;
    $('pricingToggle').textContent='Open Office Pricing ▾';
    $('pricingToggle').setAttribute('aria-expanded','false');
    $('pick').value='';
    $('addAnother').disabled=false;
    document.querySelectorAll('#addAnother ~ .noprint, #items + .noprint:not(button)').forEach(x=>{if(x.id!=='addAnother'){/* keep */}});
    document.querySelectorAll('#form .noprint').forEach(x=>{
      if(x.id==='addAnother'||x.id==='pricingSection'||x.id==='endActions'||x.querySelector&&x.querySelector('#pick'))return;
      if(x.tagName==='DIV'&&x.querySelector('select')&&!x.querySelector('#pick')&&x.previousElementSibling&&x.previousElementSibling.id==='addAnother')x.remove();
    });
    // remove temporary "choose another service" rows
    [...document.querySelectorAll('#form .noprint')].forEach(x=>{
      if(x.id||x.contains($('pick'))||x.contains($('addAnother'))||x.id==='pricingSection'||x.classList.contains('form-end'))return;
      if(x.querySelector('label')&&/Choose another service/i.test(x.textContent||''))x.remove();
    });
    summary();
  }finally{restoring=false}
}

function captureState(){const st=state();st.v=3;return st}
function estApply(st){
  st=st||{};
  if(st.version===1||st.v===3||(st.client&&Array.isArray(st.items))){
    activeStatus=st.assessmentStatus||'In Progress';
    applyDraft({client:st.client||{},site:st.site||{},docs:st.docs||{},office:st.office||{},pricingMeta:st.pricingMeta||{},prices:st.prices||{},items:Array.isArray(st.items)?st.items:[],assessmentStatus:activeStatus});
    return;
  }
  applyDraft({items:[]});
  if(typeof setStatus==='function')setStatus('This saved job used the previous form layout and could not be loaded into the new quotation form.',true);
}
function resetAssessment(silent){activeStatus='In Progress';applyDraft({items:[]});if(!silent&&typeof setStatus==='function')setStatus('');if(!silent)window.scrollTo(0,0)}
function estIsBlank(){return !meaningful(state())}
function formMeta(st){
  const c=(st&&st.client)||{};
  const items=Array.isArray(st&&st.items)?st.items:[];
  let photos=0;items.forEach(it=>{photos+=(it.photos||[]).length});
  return {client:c['Client / Facility']||'',site:c['Site address']||'',estimator:c['Estimator']||'',date:c['Inspection date']||'',status:st.assessmentStatus||activeStatus||'',photos};
}
const APP={
  key:'estimator',endpoint:'assessments',
  words:{one:'job',many:'jobs',mine:'Saved jobs',all:'All jobs',newTitle:'New job',pageTitle:'Theatre Compliance Site Assessment',dateLabel:'Assessed',
    empty:'No saved jobs yet. A job appears here as soon as you start filling in the form.',saveFail:' Use Save to keep a copy on this device.'},
  capture:()=>captureState(),
  apply:st=>estApply(st),
  reset:silent=>resetAssessment(silent),
  isBlank:()=>estIsBlank(),
  meta:st=>formMeta(st),
  beforeSave:()=>{try{summary()}catch(e){}},
  headerLine:()=>{const c=values($('client'));return {client:c['Client / Facility']||'',site:''}},
  rowActions(r,btn){btn('Print','secondary',async()=>{await openRecord(r.id);if(currentId===r.id)printCopy(false)})},
  init(){},
  afterInit(){}
};

const TTC_CFG=(()=>{try{const s=document.getElementById('ttc-config');return s?JSON.parse(s.textContent):{}}catch(e){return {}}})()||{};
const APP_VERSION=2;
const SERVER=!!TTC_CFG.api;
const USER_KEY=String(TTC_CFG.userKey||'local').replace(/[^\w-]/g,'');
const DB_NAME='ttc-'+APP.key+'-'+USER_KEY;
const LS_CURRENT='ttc-current-'+(APP.key==='estimator'?'':APP.key+'-')+USER_KEY;
const EP=APP.endpoint;
let currentId=null,saveTimer=null,syncTimer=null,changeSeq=0,savedSeq=0,storageOK=true,dbPromise=null;
let nonce=TTC_CFG.nonce||'',loginLost=false,syncing=false,syncAgain=false,lastSyncError='',serverList=null;
const assetCache={},hashCache=new Map();

function lsGet(k){try{return localStorage.getItem(k)}catch(e){return null}}
function lsSet(k,v){try{if(v==null)localStorage.removeItem(k);else localStorage.setItem(k,v)}catch(e){}}
function newId(){try{if(crypto.randomUUID)return crypto.randomUUID()}catch(e){}return 'a'+Date.now().toString(36)+Math.random().toString(36).slice(2,10)+Math.random().toString(36).slice(2,10)}
function validId(id){return typeof id==='string'&&/^[A-Za-z0-9-]{6,64}$/.test(id)}
function fmtTime(t){try{return new Date(t).toLocaleString('en-AU',{day:'numeric',month:'short',year:'numeric',hour:'numeric',minute:'2-digit'})}catch(e){return String(t)}}
function clock(){return new Date().toLocaleTimeString('en-AU',{hour:'numeric',minute:'2-digit'})}
function showToast(msg,warn){
  if(!msg)return;
  let host=document.getElementById('gfToasts');
  if(!host){host=document.createElement('div');host.id='gfToasts';host.setAttribute('aria-live','polite');document.body.append(host)}
  const t=document.createElement('div');
  t.className='gf-toast '+(warn?'warn':'ok');
  t.textContent=msg;
  host.append(t);
  requestAnimationFrame(()=>t.classList.add('show'));
  setTimeout(()=>{t.classList.remove('show');setTimeout(()=>t.remove(),280)},3200);
}
function clearStatusChips(){
  for(const id of ['saveStatus','endStatus']){const s=document.getElementById(id);if(s){s.textContent='';s.classList.remove('warn')}}
}
function setStatus(msg,warn,opts){
  opts=opts||{};
  clearStatusChips();
  const panel=document.getElementById('panelStatus');
  if(panel){
    const listBusy=!!(msg&&document.body.classList.contains('list-mode')&&/^(Loading|Checking|Downloading)/.test(msg));
    if(listBusy){panel.hidden=false;panel.textContent=msg;panel.classList.toggle('warn',!!warn);return}
    panel.hidden=true;panel.textContent='';panel.classList.remove('warn');
  }
  if(!msg)return;
  if(opts.quiet)return;
  showToast(msg,!!warn);
}
function validImg(s){return typeof s==='string'&&s.length<30e6&&/^data:image\/(jpeg|jpg|png|webp|gif);base64,/.test(s)}
function titleOf(m){m=m||{};const t=[m.client,m.site].filter(Boolean).join(', ');return (t||'Untitled '+APP.words.one)+(m.conflictCopy?' (conflict copy)':'')}
let currentNumber=0,shareSupported=false;
function jobNo(n){n=parseInt(n,10)||0;return n?'TC-E-'+n:''}
let lockChain=Promise.resolve();
function withLock(fn){const p=lockChain.then(fn,fn);lockChain=p.catch(()=>{});return p}

/* ---------- IndexedDB ---------- */
function openDB(){if(dbPromise)return dbPromise;dbPromise=new Promise((ok,no)=>{if(!window.indexedDB)return no(new Error('IndexedDB not available'));let r;try{r=indexedDB.open(DB_NAME,1)}catch(e){return no(e)}r.onupgradeneeded=()=>{const d=r.result;if(!d.objectStoreNames.contains('meta'))d.createObjectStore('meta',{keyPath:'id'});if(!d.objectStoreNames.contains('data'))d.createObjectStore('data',{keyPath:'id'})};r.onsuccess=()=>ok(r.result);r.onerror=()=>no(r.error);r.onblocked=()=>no(new Error('blocked'))});dbPromise.catch(()=>{dbPromise=null});return dbPromise}
function reqP(r){return new Promise((ok,no)=>{r.onsuccess=()=>ok(r.result);r.onerror=()=>no(r.error)})}
function txDone(tx){return new Promise((ok,no)=>{tx.oncomplete=()=>ok();tx.onerror=()=>no(tx.error);tx.onabort=()=>no(tx.error||new Error('Save was cancelled by the browser'))})}
async function dbPut(meta,data){const d=await openDB();const tx=d.transaction(data?['meta','data']:['meta'],'readwrite');tx.objectStore('meta').put(meta);if(data)tx.objectStore('data').put(data);return txDone(tx)}
async function dbGet(store,id){const d=await openDB();return reqP(d.transaction(store).objectStore(store).get(id))}
async function dbAllMeta(){const d=await openDB();return reqP(d.transaction('meta').objectStore('meta').getAll())}
async function dbDelete(id){const d=await openDB();const tx=d.transaction(['meta','data'],'readwrite');tx.objectStore('meta').delete(id);tx.objectStore('data').delete(id);return txDone(tx)}

/* ---------- Form state (the form-specific part lives in APP) ---------- */
function applyState(st){
  restoring=true;
  try{APP.apply(st)}finally{restoring=false}
  savedSeq=changeSeq;
  updateJobBar();
}
function isBlank(){return APP.isBlank()}

/* ---------- Local saving ---------- */
function markDirty(){if(restoring)return;changeSeq++;clearTimeout(saveTimer);saveTimer=setTimeout(()=>saveCurrent(),1200)}
document.addEventListener('input',e=>{if(!restoring&&e.target.closest&&e.target.closest('#form'))markDirty()});
document.addEventListener('change',e=>{if(!restoring&&e.target.closest&&e.target.closest('#form')&&e.target.type!=='file')markDirty()});
function saveCurrent(opts){return withLock(()=>doSave(opts||{}))}
async function doSave(opts){
  clearTimeout(saveTimer);saveTimer=null;
  if(pending){saveTimer=setTimeout(()=>saveCurrent(opts),800);return false}
  if(changeSeq===savedSeq&&!opts.force)return true;
  const seq=changeSeq;
  if(!currentId){if(isBlank()){savedSeq=seq;return true}currentId=newId();lsSet(LS_CURRENT,currentId)}
  if(APP.beforeSave)APP.beforeSave();
  const st=APP.capture();
  let old=null;try{old=await dbGet('meta',currentId)}catch(e){}
  const meta=Object.assign({id:currentId,created:Date.now(),serverRev:0,owner:TTC_CFG.userName||''},old||{},APP.meta(st),{updated:Date.now(),sync:'pending',v:APP_VERSION});
  try{
    await dbPut(meta,{id:currentId,state:st});savedSeq=seq;storageOK=true;
    // Autosave stays quiet  -  explicit Save / Download use toasts.
    refreshCount();scheduleSync(2500);
    if(changeSeq!==savedSeq){clearTimeout(saveTimer);saveTimer=setTimeout(()=>saveCurrent(),1200)}
    return true;
  }catch(err){storageOK=false;setStatus('Not saved on this device'+(err&&err.name==='QuotaExceededError'?' (storage full)':'')+'.'+APP.words.saveFail,true);return false}
}
async function saveNow(){
  try{
    if(pending){setStatus('Wait for photos to finish loading.',true);return}
    if(isBlank()&&!currentId){setStatus('Nothing to save yet. Fill in a field first.',true);return}
    const ok=await saveCurrent({force:true});
    if(ok&&SERVER)await syncAll(true);
    if(ok)setStatus('Saved');
    else if(!storageOK)setStatus('Could not save on this device.',true);
  }catch(e){setStatus('Save failed: '+(e&&e.message?e.message:e),true)}
}
document.addEventListener('visibilitychange',()=>{if(document.visibilityState==='hidden'){saveCurrent()}else if(SERVER){if(loginLost)refreshNonce().then(ok=>{if(ok)syncAll()});else syncAll()}});
window.addEventListener('pagehide',()=>saveCurrent());
function listedTotal(local,server){
  const ids=new Set();
  (local||[]).forEach(m=>{if(m&&m.id)ids.add(m.id)});
  if(server)server.forEach((row,id)=>ids.add(id));
  return ids.size;
}
function setSavedCount(n){const c=document.getElementById('savedCount');if(c)c.textContent=n?'('+n+')':''}
async function refreshCount(){try{const all=await dbAllMeta();setSavedCount(listedTotal(all,serverList))}catch(e){setSavedCount(0)}}

/* ---------- Server sync (WordPress) ---------- */
async function api(method,path,body,retry){
  if(retry===undefined)retry=true;
  const h={'X-WP-Nonce':nonce};if(body)h['Content-Type']='application/json';
  const r=await fetch(TTC_CFG.api+path,{method,credentials:'same-origin',cache:'no-store',headers:h,body:body?JSON.stringify(body):undefined});
  if(r.status===401||r.status===403){
    let j=null;try{j=await r.clone().json()}catch(e){}
    const code=j&&j.code||'';
    if(retry&&(code==='rest_cookie_invalid_nonce'||code==='ttc_login'||code==='rest_forbidden')){if(await refreshNonce())return api(method,path,body,false)}
    if(code==='rest_cookie_invalid_nonce'||code==='ttc_login')setLoginLost(true);
  }
  return r;
}
async function refreshNonce(){
  try{const r=await fetch(TTC_CFG.nonceUrl,{credentials:'same-origin',cache:'no-store'});if(!r.ok)throw new Error(r.status);const j=await r.json();
    if(j.userKey&&String(j.userKey)!==USER_KEY){location.reload();return false}
    if(!j.nonce)throw new Error('no nonce');nonce=j.nonce;setLoginLost(false);return true}
  catch(e){if(navigator.onLine)setLoginLost(true);return false}
}
function setLoginLost(v){loginLost=v;updateSyncLabel()}
function scheduleSync(ms){if(!SERVER)return;clearTimeout(syncTimer);syncTimer=setTimeout(()=>syncAll(),ms||0)}
async function photoHash(src){
  if(hashCache.has(src))return hashCache.get(src);
  const bin=atob(src.slice(src.indexOf(',')+1));const bytes=new Uint8Array(bin.length);for(let i=0;i<bin.length;i++)bytes[i]=bin.charCodeAt(i);
  const d=await crypto.subtle.digest('SHA-256',bytes);const h=[...new Uint8Array(d)].map(x=>x.toString(16).padStart(2,'0')).join('');
  hashCache.set(src,h);return h;
}
// Any object in the saved data with a "src" photo is a photo. On the server it is stored by its hash.
function photoObjects(st){const out=[];(function walk(o){if(Array.isArray(o)){o.forEach(walk);return}if(!o||typeof o!=='object')return;if('src' in o||'hash' in o)out.push(o);for(const k in o)if(k!=='src'&&o[k]&&typeof o[k]==='object')walk(o[k])})(st);return out}
async function toServerState(st){
  const copy=JSON.parse(JSON.stringify(st)),photoMap=new Map();
  for(const ph of photoObjects(copy)){const src=ph.src;delete ph.src;if(!validImg(src))continue;const h=await photoHash(src);photoMap.set(h,src);ph.hash=h}
  return {state:copy,photoMap};
}
function serverMetaToLocal(j){return {id:j.id,created:j.created||Date.now(),updated:j.updated||Date.now(),client:j.client||'',site:j.site||'',estimator:j.estimator||'',date:j.date||'',status:j.status||'',photos:j.photos||0,number:j.number||0,sent:j.sent||null,serverRev:j.rev||0,sync:'synced',owner:j.author||'',conflictCopy:!!j.conflictCopy,v:APP_VERSION}}
async function fetchServerRecord(id){
  const r=await api('GET',EP+'/'+encodeURIComponent(id));if(!r.ok)throw new Error('download '+r.status);
  const j=await r.json();const st=j.state||{};
  for(const ph of photoObjects(st)){const h=ph.hash;delete ph.hash;if(!/^[a-f0-9]{64}$/.test(h||''))continue;
    try{const pr=await api('GET',EP+'/'+encodeURIComponent(id)+'/photos/'+h);if(!pr.ok)continue;const b=await pr.blob();if(!/^image\//.test(b.type))continue;
    ph.src=await readAsDataURL(b);hashCache.set(ph.src,h)}catch(e){}}
  return {meta:serverMetaToLocal(j),state:st,updatedBy:j.updatedBy||''};
}
async function syncAll(manual){
  if(!SERVER)return;
  if(!navigator.onLine){updateSyncLabel();return}
  if(syncing){syncAgain=true;return}
  syncing=true;lastSyncError='';updateSyncLabel();
  try{
    if(loginLost&&!(await refreshNonce()))return;
    let metas=[];try{metas=await dbAllMeta()}catch(e){}
    for(const m of metas.filter(m=>m.sync==='pending')){try{await syncOne(m.id)}catch(e){lastSyncError=e.message||'error';if(loginLost)break}}
  }finally{syncing=false;updateSyncLabel();refreshCount();if(syncAgain){syncAgain=false;scheduleSync(500)}}
}
// One sync at a time per job, so a manual sync and the background sync never upload the same job twice at once.
const syncLocks=new Map();
function syncOne(id){const prev=syncLocks.get(id)||Promise.resolve();const p=prev.catch(()=>{}).then(()=>syncOneNow(id));syncLocks.set(id,p);p.finally(()=>{if(syncLocks.get(id)===p)syncLocks.delete(id)}).catch(()=>{});return p}
async function syncOneNow(id){
  const meta=await dbGet('meta',id),rec=await dbGet('data',id);if(!meta||!rec)return;
  const stamp=meta.updated;const {state,photoMap}=await toServerState(rec.state);
  const r=await api('PUT',EP+'/'+encodeURIComponent(id),{baseRev:meta.serverRev||0,state,meta:{client:meta.client,site:meta.site,estimator:meta.estimator,date:meta.date,status:meta.status},conflictCopy:!!meta.conflictCopy});
  if(r.status===409){let j={};try{j=await r.json()}catch(e){}return handleConflict(id,(j.data&&j.data.updatedBy)||'someone else')}
  if(!r.ok){let j={};try{j=await r.json()}catch(e){}throw new Error((j&&j.message)||('Server error '+r.status))}
  const j=await r.json();
  await withLock(async()=>{const cur=await dbGet('meta',id);if(cur){cur.serverRev=j.rev;cur.number=j.number||cur.number||0;cur.sent=j.sent||cur.sent||null;cur.owner=cur.owner||j.author||'';await dbPut(cur)}});
  if(id===currentId&&j.number&&j.number!==currentNumber){currentNumber=j.number;updateJobBar()}
  for(const h of (j.missing||[])){const src=photoMap.get(h);if(!src)continue;const pr=await api('POST',EP+'/'+encodeURIComponent(id)+'/photos',{hash:h,data:src});if(!pr.ok){let e={};try{e=await pr.json()}catch(x){}throw new Error(e.message||('Photo upload failed ('+pr.status+')'))}}
  await withLock(async()=>{const cur=await dbGet('meta',id);if(cur&&cur.updated===stamp){cur.sync='synced';await dbPut(cur)}});
}
async function handleConflict(id,who){
  // Both versions are kept: the server version replaces this one, and the local edits become a separate copy.
  const latest=await fetchServerRecord(id);
  await withLock(async()=>{
    const meta=await dbGet('meta',id),rec=await dbGet('data',id);
    if(meta&&rec){const copyId=newId();await dbPut(Object.assign({},meta,{id:copyId,created:Date.now(),updated:Date.now(),serverRev:0,sync:'pending',conflictCopy:true,owner:TTC_CFG.userName||''}),{id:copyId,state:rec.state})}
    await dbPut(latest.meta,{id,state:latest.state});
    if(id===currentId){currentNumber=latest.meta.number||currentNumber;applyState(latest.state);window.scrollTo(0,0)}
  });
  setStatus((latest.updatedBy||who)+' also changed '+titleOf(latest.meta)+'. Their version is '+(id===currentId?'open now':'saved')+'. Your changes are kept as a conflict copy in '+savedName()+'.',true);
  syncAgain=true;
}
function updateSyncLabel(){
  const el=document.getElementById('syncState');if(!el||!SERVER)return;
  el.className='sync';el.textContent='';
  if(loginLost){el.classList.add('warn');el.append('Sign-in expired. Work is safe on this device. ');const a=document.createElement('a');a.href=TTC_CFG.loginUrl||'.';a.target='_blank';a.rel='noopener';a.textContent='Sign in again';el.append(a);return}
  if(!navigator.onLine){el.classList.add('warn');el.textContent='Offline. Will sync when connected';return}
  // When everything is fine, say nothing. Only problems are shown.
  if(lastSyncError&&!syncing){el.classList.add('warn');el.textContent='Not synced: '+lastSyncError+'. Retrying'}
}
window.addEventListener('online',()=>{updateSyncLabel();syncAll()});
window.addEventListener('offline',updateSyncLabel);
async function loadServerList(){
  if(!SERVER||!navigator.onLine)return null;
  try{const r=await api('GET',EP);if(!r.ok)return null;const list=await r.json();serverList=new Map(list.map(x=>[x.id,x]));return serverList}catch(e){return null}
}
async function pullIfNewer(id,quiet){
  // If the office (or another device) saved a newer version and nothing is waiting to sync here, load it.
  if(!SERVER||!navigator.onLine||!id)return false;
  const list=await loadServerList();if(!list)return false;
  const head=list.get(id);if(!head)return false;
  const local=await dbGet('meta',id).catch(()=>null);
  if(local&&(local.sync==='pending'||head.rev<=(local.serverRev||0)))return false;
  const latest=await fetchServerRecord(id);
  await withLock(async()=>{await dbPut(latest.meta,{id,state:latest.state});if(id===currentId&&changeSeq===savedSeq){currentNumber=latest.meta.number||currentNumber;applyState(latest.state)}});
  if(!quiet&&id===currentId)setStatus('Updated with the latest version'+(latest.updatedBy?' from '+latest.updatedBy:''));
  return true;
}

/* ---------- Saved list page (not a popup) ---------- */
async function openSaved(){
  if(pending){tell('Wait for photos to finish loading.');return}
  await saveCurrent();
  const ps=document.getElementById('panelStatus');if(ps){ps.textContent='';ps.classList.remove('warn')}
  document.getElementById('savedPanel').classList.remove('hidden');
  document.body.classList.add('list-mode');
  document.documentElement.classList.remove('boot-list');
  document.body.classList.remove('panel-open');
  const label=savedName();
  const crumb=document.getElementById('crumbCurrent');if(crumb){crumb.textContent=label;crumb.classList.remove('editable-no');crumb.title='';crumb.onclick=null}
  const h=document.getElementById('jobNo');if(h){h.textContent=label;h.classList.remove('editable-no');h.title='';h.onclick=null}
  const sub=document.getElementById('pageSub');if(sub){sub.textContent='Open a job to edit it, or start a new one from here.';const jc=document.getElementById('jobClient'),js=document.getElementById('jobSite');if(jc)jc.textContent='';if(js)js.textContent=''}
  const acts=document.getElementById('pageActions');
  if(acts){acts.textContent='';const b=document.createElement('button');b.type='button';b.className='primary';b.textContent='New job';b.onclick=()=>newAssessment();acts.append(b)}
  document.title=label+' | '+APP.words.pageTitle;
  await renderSaved(true);
  const s=document.getElementById('savedSearch');if(s&&window.matchMedia('(min-width:651px)').matches)s.focus();
  window.scrollTo(0,0);
  markPortalList(true);
}
function closeSaved(){
  document.documentElement.classList.remove('boot-list');
  document.getElementById('savedPanel').classList.add('hidden');
  document.body.classList.remove('list-mode');
  updateJobBar();
  markPortalList(false);
}
function markPortalList(on){
  const all=document.getElementById('portalAllJobs');
  if(all)all.classList.toggle('on',!!on);
  document.querySelectorAll('#portalNav a[aria-current="page"]').forEach(a=>a.classList.toggle('on',!on));
}
let renderToken=0;
async function renderSaved(fetchServer){
  const token=++renderToken;
  let local=[];try{local=await dbAllMeta()}catch(e){}
  if(fetchServer&&SERVER){drawSaved(local,serverList,true);await loadServerList();if(token!==renderToken)return}
  drawSaved(local,serverList,false);
  setSavedCount(listedTotal(local,serverList));
}
function ui(tag,cls,text){const e=document.createElement(tag);if(cls)e.className=cls;if(text!=null)e.textContent=text;return e}
function drawSaved(local,server,loading){
  const tb=document.getElementById('savedList');tb.textContent='';
  const panelStatus=document.getElementById('panelStatus');
  if(panelStatus){panelStatus.hidden=!loading;panelStatus.textContent=loading?'Checking the office for '+APP.words.many:''}
  const q=(document.getElementById('savedSearch').value||'').trim().toLowerCase();
  const map=new Map();local.forEach(m=>map.set(m.id,{id:m.id,local:m,server:null}));
  if(server)server.forEach((s,id)=>{const e=map.get(id)||{id,local:null,server:null};e.server=s;map.set(id,e)});
  let rows=[...map.values()].map(e=>{const m=Object.assign({},e.server?serverMetaToLocal(e.server):{},e.local||{});if(e.server&&e.server.author)m.owner=e.server.author;if(e.server&&!m.number)m.number=e.server.number;return Object.assign(e,{m})});
  rows.sort((a,b)=>Math.max(b.m.updated||0,b.server&&b.server.updated||0)-Math.max(a.m.updated||0,a.server&&a.server.updated||0));
  if(q)rows=rows.filter(r=>[jobNo(r.m.number),r.m.number?String(r.m.number):'',r.m.client,r.m.site,r.m.estimator,r.m.status,r.m.date,r.m.owner].join(' ').toLowerCase().includes(q));
  if(!rows.length){if(!loading){const tr=ui('tr','empty-row');const td=ui('td','',q?'Nothing matches that search.':APP.words.empty);td.colSpan=8;tr.append(td);tb.append(tr)}return}
  for(const r of rows){
    const m=r.m;const tr=ui('tr',r.id===currentId?'current':'');
    const num=m.number||(r.server&&r.server.number)||0;const n=jobNo(num);
    const numTd=ui('td');
    if(n||SERVER){const nb=ui('button','row-no',n||'—');nb.type='button';nb.title=n?'Change job number':'Set job number';nb.onclick=ev=>{ev.stopPropagation();editNumber(r,num||0)};numTd.append(nb)}
    else numTd.append(document.createTextNode(' - '));
    tr.append(numTd);
    tr.append(ui('td','cell-strong',(m.client||'No client yet')+(m.conflictCopy?' (conflict copy)':'')));
    tr.append(ui('td','muted',m.site||' - '));
    tr.append(ui('td','muted',m.date||' - '));
    const estTd=ui('td','muted');
    const estName=(m.estimator||'').trim(),ownerName=(m.owner||'').trim();
    const estBlank=!estName||estName==='-'||estName==='—'||estName===' - ';
    if(!estBlank){
      estTd.append(ui('div','',estName));
      if(TTC_CFG.canViewAll&&ownerName&&ownerName!==estName)estTd.append(ui('div','cell-muted',ownerName));
    }else estTd.append(ui('div','',ownerName||' - '));
    tr.append(estTd);
    const statusTd=ui('td','muted');
    let statusBits=[];
    if(m.status)statusBits.push(m.status);
    const sent=(r.server&&r.server.sent)||m.sent;if(sent&&sent.at){const s=ui('span','sent-text','Sent '+fmtTime(sent.at)+(sent.to?' to '+sent.to:''));statusTd.append(s)}
    else if(statusBits.length)statusTd.textContent=statusBits.join(' · ');
    else statusTd.textContent=' - ';
    if(SERVER){let label='';
      if(r.local&&r.local.sync==='pending')label='Waiting to sync';
      else if(r.local&&r.server&&r.server.rev>(r.local.serverRev||0))label='Newer version at the office';
      else if(r.local&&!r.server&&server&&(r.local.serverRev||0)>0)label='Only on this device';
      if(label){if(statusTd.textContent&&statusTd.textContent!==' - ')statusTd.append(document.createTextNode(' · '));statusTd.append(ui('span','flag-text',label))}
    }
    tr.append(statusTd);
    tr.append(ui('td','muted',fmtTime(Math.max(m.updated||0,r.server&&r.server.updated||0))||' - '));
    const actTd=ui('td','actions');const act=ui('div','row-actions');
    const btn=(text,cls,fn)=>{const b=ui('button',(cls?cls+' ':'')+'small',text);b.type='button';b.onclick=ev=>{ev.stopPropagation();fn(ev)};act.append(b)};
    btn(r.id===currentId?'Continue':'Open','',()=>openRecord(r.id));
    APP.rowActions(r,btn);
    btn('Delete','danger',()=>deleteRecord(r));
    actTd.append(act);tr.append(actTd);
    tb.append(tr);
  }
}
async function editNumber(r,current){
  if(!SERVER){tell('Sign in through the staff portal to change the job number.');return}
  if(!navigator.onLine){tell('Connect to the internet to change the job number.');return}
  const id=r.id;if(!validId(id))return;
  const raw=await askText('Change job number','Digits only. For example, 3201 becomes TC-E-3201.',current?String(current):'');
  if(raw===null)return;
  const n=parseInt(String(raw).replace(/\D+/g,''),10);
  if(!n||n<1||n>999999){tell('Enter a number from 1 to 999999.');return}
  if(n===current)return;
  try{
    if(id===currentId)await saveCurrent();
    const res=await api('POST',EP+'/'+encodeURIComponent(id)+'/number',{number:n});
    let j={};try{j=await res.json()}catch(e){}
    if(!res.ok){tell(j.message||'That number could not be saved.');return}
    const num=j.number||n;
    await withLock(async()=>{const m=await dbGet('meta',id).catch(()=>null);if(m){m.number=num;await dbPut(m)}});
    if(serverList&&serverList.has(id)){const s=serverList.get(id);s.number=num;serverList.set(id,s)}
    if(id===currentId){currentNumber=num;updateJobBar()}
    renderSaved(false);refreshCount();
    setStatus('Number set to '+jobNo(num));
  }catch(e){tell('The number could not be saved. Check the internet connection.')}
}
async function editCurrentNumber(){
  if(!currentId||!SERVER)return;
  await editNumber({id:currentId},currentNumber||0);
}
async function openRecord(id,opts){
  opts=opts||{};if(!validId(id))return;
  if(id===currentId&&changeSeq===savedSeq){if(!opts.stay)closeSaved();pullIfNewer(id).catch(()=>{});return}
  await saveCurrent();
  let meta=await dbGet('meta',id).catch(()=>null);
  if(SERVER&&navigator.onLine){
    try{
      if(meta&&meta.sync==='pending'){await syncOne(id).catch(()=>{});meta=await dbGet('meta',id).catch(()=>null)}
      const head=(serverList&&serverList.get(id))||null;
      if(!meta||(head&&meta.sync!=='pending'&&head.rev>(meta.serverRev||0))){
        setStatus('Downloading '+APP.words.one);
        const latest=await fetchServerRecord(id);
        await withLock(()=>dbPut(latest.meta,{id,state:latest.state}));meta=latest.meta;
      }
    }catch(e){if(!meta){tell('This '+APP.words.one+' could not be downloaded. Check the internet connection and try again.');setStatus('');return}}
  }
  const rec=await dbGet('data',id).catch(()=>null);
  if(!rec||!rec.state){tell('This '+APP.words.one+' could not be found.');renderSaved(false);return}
  currentId=id;currentNumber=(meta&&meta.number)||0;lsSet(LS_CURRENT,id);
  applyState(rec.state);
  if(!opts.stay){closeSaved();window.scrollTo(0,0)}setStatus('');
}
async function deleteRecord(r){
  const m=r.m,onServer=SERVER&&(!!r.server||((r.local&&r.local.serverRev)||0)>0);
  if(!await askConfirm('Delete '+titleOf(m)+'?',onServer?'This removes it from this device and the office. An admin can restore it from the WordPress trash.':'This cannot be undone.','Delete'))return;
  if(onServer){
    if(!navigator.onLine){tell('Connect to the internet to delete something saved at the office.');return}
    try{const res=await api('DELETE',EP+'/'+encodeURIComponent(r.id));if(!res.ok&&res.status!==404){let j={};try{j=await res.json()}catch(e){}tell(j.message||'The office copy could not be deleted.');return}}catch(e){tell('It could not be deleted. Check the internet connection.');return}
    if(serverList)serverList.delete(r.id);
  }
  try{await withLock(()=>dbDelete(r.id))}catch(e){}
  if(r.id===currentId){currentId=null;currentNumber=0;lsSet(LS_CURRENT,null);APP.reset(true);savedSeq=changeSeq;updateJobBar();setStatus('Deleted')}
  renderSaved(false);refreshCount();updateSyncLabel();
}
async function newAssessment(){
  if(pending){tell('Wait for photos to finish loading.');return}
  const onList=document.body.classList.contains('list-mode');
  if(!onList){
    const ok=await askConfirm('Start a new '+APP.words.one+'?',storageOK?'This one stays in '+savedName()+'.':'This browser is not saving, so anything not yet synced will be lost.','Start new');
    if(!ok)return;
  }
  await saveCurrent();
  currentId=null;currentNumber=0;lsSet(LS_CURRENT,null);APP.reset(false);savedSeq=changeSeq;closeSaved();updateJobBar();window.scrollTo(0,0);
}

/* ---------- Title area ---------- */
function savedName(){return TTC_CFG.canViewAll?APP.words.all:APP.words.mine}
let barTimer=null;
function updateJobBar(){
  clearTimeout(barTimer);barTimer=null;
  if(document.body.classList.contains('list-mode'))return;
  const no=jobNo(currentNumber);
  const label=no||APP.words.newTitle;
  const line=APP.headerLine();
  const title=line.client||label;
  const crumb=document.getElementById('crumbCurrent');
  const h=document.getElementById('jobNo');
  if(crumb){
    crumb.textContent=label;
    const canEdit=!!(SERVER&&currentId&&!document.body.classList.contains('list-mode')&&no);
    crumb.classList.toggle('editable-no',canEdit);
    crumb.title=canEdit?'Click to change job number':'';
    crumb.onclick=canEdit?()=>editCurrentNumber():null;
  }
  if(h){
    h.textContent=title;
    h.classList.remove('editable-no');
    h.title='';
    h.onclick=null;
  }
  document.title=(no?no+' | ':'')+(line.client?line.client+' | ':'')+APP.words.pageTitle;
  const c=document.getElementById('jobClient'),s=document.getElementById('jobSite');
  if(line.client){
    if(c)c.textContent=no||'';
    if(s)s.textContent=line.site?(no?' · '+line.site:line.site):'';
  }else{
    if(c)c.textContent='';
    if(s)s.textContent=line.site||'';
  }
  const acts=document.getElementById('pageActions');if(acts&&!document.body.classList.contains('list-mode'))acts.textContent='';
}
document.addEventListener('input',e=>{if(e.target.closest&&e.target.closest('#form')){clearTimeout(barTimer);barTimer=setTimeout(updateJobBar,250)}});

async function clearForm(){
  if(pending){tell('Wait for photos to finish loading.');return}
  if(isBlank())return;
  if(!await askConfirm('Clear the form?','Every field and photo in '+(jobNo(currentNumber)||'this '+APP.words.one)+' will be emptied. This cannot be undone.','Clear'))return;
  APP.reset(true);updateJobBar();
  window.scrollTo(0,0);
  if(currentId){changeSeq++;await saveCurrent({force:true})}else{savedSeq=changeSeq;setStatus('')}
}

/* ---------- Portal side menu and user ---------- */
function setupPortal(){
  const bar=document.getElementById('portalBar');
  const nav=document.getElementById('portalNav');
  const btn=document.getElementById('portalMenuBtn');
  const scrim=document.getElementById('portalScrim');
  const groups=Array.isArray(TTC_CFG.nav)?TTC_CFG.nav:[];
  const flat=groups.flatMap(g=>Array.isArray(g.items)?g.items:(g.key?[g]:[]));
  const closeMenu=()=>{if(bar)bar.classList.remove('open');if(scrim){scrim.classList.remove('open');scrim.hidden=true}if(btn)btn.setAttribute('aria-expanded','false')};
  const openMenu=()=>{if(bar)bar.classList.add('open');if(scrim){scrim.classList.add('open');scrim.hidden=false}if(btn)btn.setAttribute('aria-expanded','true')};
  const actionBtn=(label,fn)=>{
    const b=ui('button','portal-link',label);b.type='button';
    b.onclick=async e=>{e.preventDefault();closeMenu();await fn()};
    return b;
  };
  const CHEV_SVG='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 6 15 12 9 18"></polyline></svg>';
  if(nav&&(flat.length||TTC_CFG.userName)){
    nav.textContent='';
    for(const g of groups){
      const items=Array.isArray(g.items)?g.items:(g.key?[g]:[]);
      if(!items.length)continue;
      const wrap=ui('div','portal-group');
      if(g.label){const lab=ui('span','portal-group-label',g.label);wrap.append(lab)}
      for(const n of items){
        const isCurrent=n.key===APP.key,hasSub=['estimator','report','quotes'].includes(n.key);
        const a=hasSub?ui('button','portal-link'+(isCurrent?' on':'')):ui('a',isCurrent?'on':'');
        if(hasSub)a.type='button';else a.href=n.url;
        a.append(ui('span','portal-label',n.label));
        let sub=null;
        if(hasSub){
          const chev=ui('span','portal-chevron'+(isCurrent?' open':''));chev.innerHTML=CHEV_SVG;chev.setAttribute('aria-hidden','true');a.append(chev);
          a.setAttribute('aria-expanded',isCurrent?'true':'false');
          a.onclick=e=>{e.preventDefault();if(!sub)return;const willOpen=sub.classList.contains('collapsed');sub.classList.toggle('collapsed');chev.classList.toggle('open',willOpen);a.setAttribute('aria-expanded',String(willOpen))};
        }else if(isCurrent){
          a.setAttribute('aria-current','page');
        }else{
          a.onclick=async e=>{e.preventDefault();closeMenu();await saveCurrent();location.href=n.url};
        }
        wrap.append(a);
        if(n.key==='estimator'){
          sub=ui('div','portal-sub'+(isCurrent?'':' collapsed'));
          const allBtn=ui('button','portal-link');allBtn.type='button';allBtn.id='portalAllJobs';
          const lab=ui('span','');lab.id='savedLabel';lab.textContent='All jobs';
          const cnt=ui('span','');cnt.id='savedCount';
          allBtn.append(lab,' ',cnt);
          allBtn.onclick=async e=>{e.preventDefault();closeMenu();await openSaved()};
          sub.append(allBtn);
          sub.append(actionBtn('New job',()=>newAssessment()));
          wrap.append(sub);
        }else if(n.key==='report'){
          sub=ui('div','portal-sub collapsed');
          sub.append(actionBtn('All reports',async()=>{await saveCurrent();location.href=n.url+'#list'}));
          sub.append(actionBtn('New report',async()=>{await saveCurrent();location.href=n.url+'#new'}));
          wrap.append(sub);
        }else if(n.key==='quotes'){
          sub=ui('div','portal-sub collapsed');
          sub.append(actionBtn('All requests',async()=>{await saveCurrent();location.href=n.url}));
          if(TTC_CFG.quotePublicUrl)sub.append(actionBtn('New request',async()=>{await saveCurrent();location.href=TTC_CFG.quotePublicUrl}));
          wrap.append(sub);
        }
      }
      nav.append(wrap);
    }
    if(bar){bar.classList.remove('hidden');document.body.classList.add('has-portal')}
    if(btn)btn.classList.remove('hidden');
  }
  if(btn)btn.onclick=()=>{bar&&bar.classList.contains('open')?closeMenu():openMenu()};
  if(scrim)scrim.onclick=closeMenu;
  const ub=document.getElementById('userbar');
  if(ub&&TTC_CFG.userName){
    document.getElementById('userName').textContent=TTC_CFG.userName;
    const rl=document.getElementById('userRole');if(TTC_CFG.roleLabel)rl.textContent=TTC_CFG.roleLabel;else rl.remove();
    const lo=document.getElementById('logoutLink');if(TTC_CFG.logoutUrl){lo.href=TTC_CFG.logoutUrl;lo.onclick=async e=>{e.preventDefault();await saveCurrent();location.href=TTC_CFG.logoutUrl}}else lo.remove();
    ub.classList.remove('hidden');if(bar){bar.classList.remove('hidden');document.body.classList.add('has-portal')}if(btn)btn.classList.remove('hidden');
  }
}

/* ---------- Start-up ---------- */
let initDone;const initReady=new Promise(r=>initDone=r);
window.addEventListener('hashchange',async()=>{const m=location.hash.match(/^#(open|pdf)=([A-Za-z0-9-]{6,64})$/);if(!m)return;history.replaceState(null,'',location.pathname+location.search);await initReady;if(SERVER)await loadServerList();if(m[1]==='pdf'&&APP.pdfRecord)await APP.pdfRecord(m[2]);else await openRecord(m[2])});
(async function init(){
  setupPortal();
  setupFormViewSwitcher();
  const crumbParent=document.getElementById('crumbParent');
  if(crumbParent)crumbParent.onclick=()=>showSaved();
  const savedLab=document.getElementById('savedLabel');if(savedLab)savedLab.textContent=savedName();
  const savedTitle=document.getElementById('savedTitle');if(savedTitle)savedTitle.textContent=savedName();
  const syncEl=document.getElementById('syncState');if(syncEl&&!SERVER)syncEl.remove();
  try{shareSupported=!!(navigator.canShare&&navigator.canShare({files:[new File(['x'],'x.html',{type:'text/html'})]}))}catch(e){}
  if(APP.init)APP.init();
  document.getElementById('savedSearch').addEventListener('input',()=>renderSaved(false));
  try{if(navigator.storage&&navigator.storage.persist)navigator.storage.persist().catch(()=>{})}catch(e){}
  let dbOK=true;try{await openDB()}catch(e){dbOK=false;storageOK=false}
  const rawHash=location.hash;
  const intent=rawHash==='#new'||rawHash==='#list'?rawHash.slice(1):'';
  const hm=(intent?'':rawHash).match(/^#(open|pdf)=([A-Za-z0-9-]{6,64})$/)||[];const want=hm[2],wantPdf=hm[1]==='pdf';
  if(intent)history.replaceState(null,'',location.pathname+location.search);
  if(APP.startup&&await APP.startup(dbOK)){
    // handled by the form (for example, a downloaded estimator file)
  }else if(want){
    history.replaceState(null,'',location.pathname+location.search);
    if(SERVER)await loadServerList();
    if(wantPdf&&APP.pdfRecord)await APP.pdfRecord(want);else await openRecord(want);
  }else if(intent==='new'){
    document.documentElement.classList.remove('boot-list');
    currentId=null;currentNumber=0;lsSet(LS_CURRENT,null);if(APP.reset)APP.reset(true);savedSeq=changeSeq;
  }else{
    await openSaved();
  }
  if(!dbOK)setStatus('This browser is blocking saving, for example in a private window.'+APP.words.saveFail,true);
  refreshCount();updateJobBar();
  if(SERVER){updateSyncLabel();await syncAll();if(currentId)pullIfNewer(currentId).catch(()=>{});setInterval(()=>{if(document.visibilityState==='visible')syncAll()},60000)}
  if(APP.afterInit)APP.afterInit();
})().finally(()=>initDone());
</script></body></html>
