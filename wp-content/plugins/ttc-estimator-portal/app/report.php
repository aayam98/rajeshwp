<?php exit; // Served only through the logged-in staff portal. ?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"/><meta content="width=device-width,initial-scale=1" name="viewport"/><meta name="robots" content="noindex,nofollow"/><meta name="theme-color" content="#143526"/><meta name="format-detection" content="telephone=no"/>
<link rel="apple-touch-icon" href="%%ASSET_GFICON%%"/><link rel="icon" href="%%ASSET_GFICON%%"/>
<title>Green Facility Job Report</title><link rel="preconnect" href="https://fonts.googleapis.com"/><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/><link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet"/><link rel="stylesheet" href="%%ASSET_PORTALCSS%%"/><!--TTC_CONFIG--><style>
/* Job report — match estimator form chrome; PDF keeps .page document layout */
main.bare{max-width:1170px}
.page{background:rgba(255,255,255,.94);padding:42px 48px;margin:18px 0;border:1px solid var(--gf-line-soft);border-radius:16px;box-shadow:var(--gf-shadow-sm)}
.cover{min-height:950px;display:flex;flex-direction:column;justify-content:center;text-align:center;gap:18px}
.brand{width:515px;max-width:100%;height:auto;object-fit:contain;align-self:center;display:block}
.hero{height:350px;background:linear-gradient(180deg,#edf3ef,#e6eee8);display:grid;place-items:center;cursor:pointer;border:1px dashed #a6b9ab;border-radius:12px}
.hero img,.photo img{width:100%;height:100%;object-fit:contain}
.cover h1{font-size:32px;margin:0;color:var(--gf-forest);font-family:var(--font-display)}
.kicker{font-size:12px;letter-spacing:.14em;color:var(--gf-moss);font-weight:700;text-transform:uppercase}
.cover .kicker{font-size:22px;letter-spacing:.06em;text-transform:none}
.line{border-top:3px solid var(--gf-moss);padding-top:15px}
.field-span{grid-column:1/-1}
.section{margin:24px 0;padding-top:15px;border:0}
.section h2:not(.block-title),.page h2:not(.block-title),.doc-h{font-size:19px;margin:0 0 10px;color:var(--gf-pine);font-family:var(--font-display)}
.section .heading{font-weight:700;font-size:19px}
.editor{min-height:100px;border:1px solid #b7c8bc;padding:12px;line-height:1.55;overflow-wrap:anywhere;border-radius:10px;background:#fff}
.tools{display:flex;flex-wrap:wrap;gap:6px;margin:8px 0}
.tools button{padding:5px 9px;font-size:13px}
.photo{min-width:0}
.pic-wrap{position:relative}
.pic{height:290px;background:#f0f4f1;cursor:grab;border-radius:10px}
.photo-acts{position:absolute;top:8px;right:8px;display:flex;gap:4px;z-index:2}
.photo-acts .icon-btn{
  padding:6px;min-width:32px;height:32px;
  display:inline-flex;align-items:center;justify-content:center;
  background:rgba(255,255,255,.94);border-color:rgba(20,53,38,.18);box-shadow:0 1px 3px rgba(20,53,38,.12)
}
.photo-acts .icon-btn svg{display:block;width:16px;height:16px}
.photo-acts .icon-btn.danger{color:var(--gf-danger);border-color:rgba(176,42,55,.35);background:rgba(255,248,248,.96)}
.photo textarea{margin-top:5px}
.foot{border-top:1px solid var(--gf-line);padding-top:10px;color:var(--gf-muted);font-size:11px;margin-top:24px;display:flex;justify-content:space-between;gap:12px}
.printval{display:none}
.mini{width:190px;float:right}
.clear{clear:both}
.edit-group{display:flex;flex-direction:column;gap:8px;margin:0;padding:0;border:0}
.sec-head{display:flex;justify-content:space-between;align-items:center;gap:12px;flex-wrap:wrap;margin:0;padding:0;border:0}
.sec-head .block-title,
.block-title{
  margin:0;padding:0;border:0!important;
  color:var(--gf-forest);font-size:20px;font-family:var(--font-display);font-weight:700;letter-spacing:-.02em
}
.sec-head .block-title{flex:1 1 auto}
.edit-block .grid label{margin-top:0}
.edit-block .grid>div{min-width:0}
.prepared{margin:0;padding:0;border:0}
#photoTools.drop{outline:3px dashed var(--gf-moss);outline-offset:4px;border-radius:var(--gf-radius)}
.form-end{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin:0;padding:0;border:0}
.topwrap.page-head{max-width:1274px;margin:22px auto 14px;padding:0 20px;display:flex;justify-content:space-between;align-items:flex-start;gap:14px 20px;flex-wrap:wrap}
.job-state{display:flex;flex-wrap:wrap;gap:6px;margin-top:8px;align-items:center}
#jobSite.ref-muted{color:var(--gf-muted);font-weight:500;font-variant-numeric:tabular-nums;font-size:13px}
#jobSite.editable-ref{cursor:pointer}
#jobSite.editable-ref:hover{text-decoration:underline;color:var(--gf-pine)}
body.list-mode #form,body.list-mode #previewBar,body.list-mode #afterSave{display:none!important}
body.list-mode .job-state{display:none!important}
body:not(.preview) .topwrap{margin-top:18px}
body.preview .topwrap{display:none}
.list-view.hidden{display:none!important}
body.list-mode .list-view{display:block}

/* Edit mode: separate surface block per section */
@media screen{
  body:not(.preview) .page.cover{display:none!important}
  body:not(.preview) .doc-page{display:contents}
  body:not(.preview) .doc-page>.mini,
  body:not(.preview) .doc-page>.kicker,
  body:not(.preview) .doc-page>.foot,
  body:not(.preview) .doc-page>.clear{display:none!important}
  body:not(.preview) #form.bare{
    max-width:1274px;margin:0 auto;padding:0 20px 40px;
    display:flex;flex-direction:column;gap:18px
  }
  body:not(.preview) .edit-group{gap:8px}
  body:not(.preview) .edit-block{
    background:rgba(252,253,251,.9);
    border:1px solid rgba(197,212,201,.7);
    border-radius:var(--gf-radius);
    box-shadow:var(--gf-shadow-sm);
    padding:18px 20px;
    margin:0
  }
  body:not(.preview) #sections{display:flex;flex-direction:column;gap:10px;margin:0}
  body:not(.preview) .section{
    margin:0;padding:12px;border:1px solid var(--gf-line-soft);border-radius:10px;background:#fff
  }
  body:not(.preview) .section-head{display:flex;gap:8px;align-items:center;margin:0 0 8px}
  body:not(.preview) .section .heading{
    flex:1 1 auto;min-width:0;width:auto;font:600 15px/1.3 var(--font-ui);padding:10px 12px;margin:0;
    border:1px solid #b7c8bc;border-radius:10px;color:var(--gf-ink);background:#fff
  }
  body:not(.preview) .section-acts{display:flex;gap:4px;flex:none}
  body:not(.preview) .icon-btn{
    padding:8px;min-width:36px;height:38px;
    display:inline-flex;align-items:center;justify-content:center
  }
  body:not(.preview) .icon-btn svg{display:block;width:18px;height:18px}
  body:not(.preview) .section .editor{min-height:88px;margin:0}
  body:not(.preview) .section .tools{margin:0 0 8px}
  body:not(.preview) .photo-edit-grid{
    display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px;
    margin:0;padding:14px 16px;
    background:rgba(252,253,251,.9);
    border:1px solid rgba(197,212,201,.7);
    border-radius:var(--gf-radius);
    box-shadow:var(--gf-shadow-sm)
  }
  body:not(.preview) .pic{height:150px}
  body:not(.preview) #photos{display:block}
  body:not(.preview) .photo textarea{min-height:56px;font-size:13px}
}
@media screen and (max-width:900px){
  body:not(.preview) .photo-edit-grid{grid-template-columns:repeat(2,minmax(0,1fr))}
}
@media screen and (max-width:650px){
  body:not(.preview) .photo-edit-grid{grid-template-columns:1fr;padding:12px}
}
.preview .editonly,.preview .tools,.preview .fields,.preview .heading,.preview .section-head,.preview .section-acts,.preview .photo-acts,.preview .block-title,.preview .sec-head,.preview .edit-group>.sec-head{display:none}
.preview .printval{display:block}
.preview .editor{border:0;padding:0;background:transparent}
.preview .hero{border:0}
.preview .section{border:0;border-top:1px solid var(--gf-line-soft);margin:24px 0;padding-top:15px}
.preview .section.empty{display:none}
.preview .edit-block,.preview .edit-group{background:transparent;border:0;box-shadow:none;padding:0;margin:0;gap:0}
.preview .doc-page{display:block}
.preview .prepared{border:0;border-top:2px solid var(--gf-moss);margin-top:30px;padding-top:12px}
.previewbar{position:sticky;top:0;z-index:20;background:var(--gf-forest);color:#fff;display:flex;flex-wrap:wrap;gap:8px;align-items:center;padding:12px 16px;border-radius:0 0 14px 14px;box-shadow:var(--gf-shadow-sm)}
.previewbar button{background:rgba(255,255,255,.12);color:#fff;border-color:rgba(255,255,255,.2)}
.previewbar button:hover{background:rgba(255,255,255,.2)}
.previewbar button.primary{background:#a9d48f;color:var(--gf-forest);border-color:#a9d48f}
.send-note{font-size:13px;color:var(--gf-muted);margin:12px 0 0}
.send-result{font-size:14px;color:var(--gf-muted)}
.send-result.warn{color:var(--gf-danger);font-weight:600}
.overlay-head{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-bottom:8px}
.overlay-head h2{margin:0;color:var(--gf-forest);font-size:22px}
#afterSave{display:flex;flex-wrap:wrap;gap:8px;align-items:center;margin:0;padding:0;border:0;background:transparent;border-radius:0}
@media(max-width:650px){
  main.bare{margin:0;padding:56px 0 24px}
  body:not(.preview) #form.bare{padding:0 12px 28px;gap:14px}
  body:not(.preview) .edit-block{padding:14px 16px;border-radius:12px}
  .page{padding:22px;border-radius:0;border-left:0;border-right:0}
  .pic{height:180px}.cover{min-height:0}.hero{height:240px}
  body:not(.preview) .pic{height:130px}
}
@page{size:A4;margin:13mm}
@media print{
  body{background:#fff!important;font-size:11pt}
  header,.status,.editonly,.tools,.fields,.heading,.block-title,.sec-head,.previewbar,.portal,.portal-menu-btn,.portal-scrim,#afterSave,.form-end,.topwrap,.overlay{display:none!important}
  main.bare{margin:0;max-width:none;padding:0;display:block}
  .page,.doc-page{display:block;padding:0;margin:0;box-shadow:none;border:0;border-radius:0;background:#fff}
  .edit-block,.edit-group{background:transparent;border:0;box-shadow:none;padding:0;margin:0;gap:0}
  .cover{min-height:271mm;page-break-after:always;display:flex;flex-direction:column;justify-content:center;align-items:center;text-align:center}
  .printval{display:block}.editor{border:0;padding:0}
  .hero{border:0}.section{border:0;border-top:1px solid var(--gf-line-soft);margin:24px 0;padding-top:15px}.mini{width:140px}
  .prepared{border:0;border-top:2px solid var(--gf-moss);margin-top:30px;padding-top:12px}
}

.titles{min-width:0;flex:1 1 300px}
.title-actions{display:flex;gap:8px;flex-wrap:wrap;align-items:flex-start}
.after-save{display:flex;align-items:center;gap:8px;flex-wrap:wrap;margin-top:12px}
.after-save.hidden{display:none!important}
.list-view{max-width:1274px;width:100%;margin:0 auto 40px;padding:0 20px;box-sizing:border-box}
.list-view .tools-panel.surface,
.list-view .list-panel.surface{max-width:100%;box-sizing:border-box}
.list-view .list-panel.surface{overflow-x:auto}
.list-view.surface{margin-top:0}
.list-view.hidden{display:none!important}
body.list-mode .list-view{display:block}
.list-tools{display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin:0 0 8px}
.list-tools input[type=search]{flex:1;min-width:200px;width:auto}
.previewbar-in{max-width:1170px;margin:0 auto;display:flex;justify-content:space-between;align-items:center;gap:10px;flex-wrap:wrap;padding:10px 0}
.previewbar-in div{display:flex;gap:8px;flex-wrap:wrap}
.overlay-box{background:var(--gf-paper);border-radius:16px;max-width:780px;width:100%;padding:22px;box-shadow:0 24px 70px rgba(10,24,16,.28);box-sizing:border-box;border:1px solid var(--gf-line-soft)}
#sendMessage{min-height:220px}
.send-message-wrap{display:flex;flex-direction:column;gap:8px}
.send-default-row{display:none;justify-content:flex-end}
.send-default-row.is-on{display:flex}
.send-actions{display:flex;gap:10px;align-items:center;flex-wrap:wrap;margin-top:16px}
.send-copy{display:flex!important;gap:8px;align-items:center;font-weight:500!important;color:var(--gf-ink)!important;font-size:14px!important}
.send-copy input{width:auto}
#sendFrom[readonly]{background:#f3f7f4;color:var(--gf-muted);cursor:default}
#saveStatus:empty,.sync:empty,.end-status:empty,.panel-status:empty{display:none}
.panel-status{display:inline-block;margin:10px 0 0}
@media(max-width:650px){
  .title-actions{width:100%}
  .title-actions button,.after-save{width:100%}
  .after-save{display:grid;grid-template-columns:1fr;gap:8px}
  .previewbar-in{padding:10px 12px}
  .overlay-box{padding:16px 14px}
  .titlebar h1{font-size:22px}
}

</style></head><body>
<button type="button" id="portalMenuBtn" class="portal-menu-btn hidden" aria-controls="portalBar" aria-expanded="false">Menu</button>
<div id="portalScrim" class="portal-scrim" hidden></div>
<aside id="portalBar" class="portal hidden" aria-label="Staff portal"><div class="portal-brand"><img src="%%ASSET_GFLOGO%%" data-asset="gflogo" alt="Green Facility"/></div><div class="portal-in"><nav id="portalNav" aria-label="Tools"></nav><div id="userbar" class="hidden"><span id="userMark" aria-hidden="true"></span><span class="user-meta"><span id="userName"></span><span id="userRole"></span></span><a id="logoutLink" href="#">Sign out</a></div></div></aside>
<header class="topwrap page-head"><div class="titles"><nav class="crumb" aria-label="Breadcrumb"><button type="button" class="crumb-link" id="crumbParent">Job reports</button><span class="crumb-sep" aria-hidden="true">/</span><span class="crumb-current" id="crumbCurrent">New report</span></nav><h1 id="jobNo">New report</h1><p class="jobline" id="pageSub"><span id="jobClient"></span><span id="jobSite"></span></p><div class="job-state"><p id="saveStatus" role="status"></p><p id="syncState" class="sync" role="status"></p></div></div><div class="page-actions"><div id="afterSave" class="title-actions after-save hidden"><button type="button" onclick="togglePreview()">Preview</button><button type="button" class="primary needs-server" onclick="downloadPdf(1)">PDF v1</button><button type="button" class="primary needs-server" onclick="downloadPdf(2)">PDF v2</button><button type="button" class="primary needs-server" onclick="openSend()">Send via email</button></div><div id="pageActions"></div></div></header>
<div id="previewBar" class="previewbar hidden"><div class="previewbar-in"><span>Preview of the report</span><div><button type="button" onclick="setPreview(false)">Back to editing</button><button type="button" class="primary needs-server" onclick="downloadPdf(1)">PDF v1</button><button type="button" class="primary needs-server" onclick="downloadPdf(2)">PDF v2</button><button type="button" class="primary needs-server" onclick="openSend()">Send</button></div></div></div>
<input accept="image/*" hidden="" id="upload" multiple="" type="file"/>
<main id="form" class="bare">
<section class="page cover"><img alt="Green Facility and ISO certification branding" class="brand" src="%%ASSET_GFLOGO%%" data-asset="gflogo"/><div class="kicker">JOB REPORT by GREEN FACILITY</div><h1 id="coverClient"></h1><h2 id="coverTitle"></h2><div id="coverAddress"></div></section>
<section class="page doc-page">
<img alt="Green Facility and ISO certification branding" class="mini" src="%%ASSET_GFLOGO%%"/><div class="kicker">JOB REPORT</div><div class="clear"></div>

<div class="edit-group" aria-labelledby="detailsTitle">
<div class="sec-head editonly"><h2 class="block-title" id="detailsTitle">1. Client &amp; job details</h2></div>
<section class="edit-block">
<h2 class="printval doc-h">Client &amp; job details</h2>
<div class="grid fields" id="fields"></div>
<div class="printval" id="details"></div>
</section>
</div>

<div class="edit-group" aria-labelledby="sectionsTitle">
<div class="sec-head editonly">
<h2 class="block-title" id="sectionsTitle">2. Report sections</h2>
<button type="button" class="secondary" onclick="addSection()">+ Add section</button>
</div>
<section class="edit-block"><div id="sections"></div></section>
</div>

<div class="edit-group" aria-labelledby="preparedTitle">
<div class="sec-head editonly"><h2 class="block-title" id="preparedTitle">3. Prepared by</h2></div>
<section class="edit-block prepared">
<h2 class="printval doc-h">Prepared by</h2>
<div class="grid fields" id="preparedFields"></div>
<div class="printval" id="preparedDetails"></div>
</section>
</div>

<div class="edit-group editonly" id="photoTools" aria-labelledby="photosTitle">
<div class="sec-head">
<h2 class="block-title" id="photosTitle">4. Photos</h2>
<button type="button" class="primary" onclick="pick('bulk')">Add photos</button>
</div>
<div id="photos"></div>
</div>

<section class="edit-block editonly form-end-block">
<div class="form-end"><button type="button" class="primary" onclick="saveNow()">Save report</button><button type="button" class="secondary" onclick="clearForm()">Clear form</button></div>
</section>

<div class="foot"><span class="coFooter">Green Facility Pty Ltd · Quality · Maintenance · Compliance</span><span class="foot-right">Job Report</span></div>
</section>
</main>
<section id="savedPanel" class="list-view hidden" aria-labelledby="jobNo"><section class="tools-panel surface" aria-label="Search saved reports"><div class="tools list-tools"><input type="search" id="savedSearch" placeholder="Search by client, service or GF-JR reference" aria-label="Search reports"/><button type="button" class="secondary" onclick="document.getElementById('importFile').click()">Import draft</button><input type="file" id="importFile" accept=".json,application/json" class="hidden"/></div></section><section class="list-panel surface" aria-label="Saved reports"><p id="panelStatus" class="panel-status" role="status" hidden></p><table class="data-table"><thead><tr><th scope="col">Client</th><th scope="col">Site</th><th scope="col">Date</th><th scope="col">Estimator</th><th scope="col">Status</th><th scope="col">Updated</th><th scope="col">Ref</th><th scope="col">Actions</th></tr></thead><tbody id="savedList"></tbody></table></section></section>
<div id="sendPanel" class="overlay hidden" role="dialog" aria-modal="true" aria-labelledby="sendTitle"><div class="overlay-box"><div class="overlay-head"><h2 id="sendTitle">Send report</h2><button type="button" onclick="closeSend()">Close</button></div>
<form id="sendForm" novalidate=""><label for="sendFrom">From</label><input id="sendFrom" type="text" readonly=""/><label for="sendTo">To</label><input id="sendTo" type="text" inputmode="email" autocomplete="email" placeholder="client@example.com"/><label for="sendCc">CC (optional)</label><input id="sendCc" type="text" inputmode="email" placeholder="Separate addresses with commas"/><label for="sendSubject">Subject</label><input id="sendSubject" type="text"/><label for="sendMessage">Message</label><div class="send-message-wrap"><textarea id="sendMessage"></textarea><div id="sendDefaultRow" class="send-default-row"><button type="button" class="secondary" id="saveDefaultMsg">Save as default</button></div></div><label class="send-copy"><input id="sendCopy" type="checkbox" checked=""/> Send me a copy</label><p class="send-note">Sending from here attaches the job report PDF automatically. Or open your mail app with the same subject and body — the PDF downloads so you can attach it there.</p><div class="send-actions"><button id="sendBtn" type="submit" class="primary">Send report</button><button id="composeMailBtn" type="button" onclick="composeInMailApp()">Open in Mail app</button><span id="sendResult" class="send-result" role="status"></span></div></form></div></div>
<script>
/* ---------- Photos: shared by both forms ---------- */
let pending=0;
const PHOTO_MAX_SIDE=1600, PHOTO_QUALITY=0.78;
function readAsDataURL(file){return new Promise((ok,no)=>{let r=new FileReader();r.onload=()=>ok(r.result);r.onerror=()=>no(r.error);r.readAsDataURL(file)})}
function loadImage(file){return new Promise((ok,no)=>{const u=URL.createObjectURL(file);const im=new Image();im.onload=()=>{URL.revokeObjectURL(u);ok(im)};im.onerror=()=>{URL.revokeObjectURL(u);no(new Error('decode'))};im.src=u})}
async function compressImage(file){
  // Small JPEG/PNG files are kept as they are.
  if(file.size<350*1024&&/^image\/(jpeg|png)$/.test(file.type))return readAsDataURL(file);
  try{
    let src=null;
    if(window.createImageBitmap){try{src=await createImageBitmap(file,{imageOrientation:'from-image'})}catch(e){src=null}}
    if(!src)src=await loadImage(file);
    const w=src.width||src.naturalWidth,h=src.height||src.naturalHeight;
    if(!w||!h)throw new Error('size');
    const scale=Math.min(1,PHOTO_MAX_SIDE/Math.max(w,h));
    const c=document.createElement('canvas');c.width=Math.round(w*scale);c.height=Math.round(h*scale);
    const ctx=c.getContext('2d');ctx.fillStyle='#fff';ctx.fillRect(0,0,c.width,c.height);ctx.drawImage(src,0,0,c.width,c.height);
    if(src.close)src.close();
    const out=c.toDataURL('image/jpeg',PHOTO_QUALITY);
    if(!/^data:image\/jpeg/.test(out))throw new Error('encode');
    return out;
  }catch(err){
    // Could not shrink (e.g. unsupported format) – keep the original if the browser can show it.
    return readAsDataURL(file);
  }
}
// Turns a photo a quarter turn clockwise (the saved photo itself is rotated, so PDFs need no extra work).
/* ============================================================
   Green Facility job report: the form itself.
   Saving, syncing, numbering and the reports list come from the
   shared core (core.js) through the APP settings at the bottom.
   ============================================================ */
const $=id=>document.getElementById(id);
const keys=[['client','Client / Facility'],['title','Service Description'],['address','Property address'],['contact','Contact person'],['phone','Client phone'],['email','Client email'],['job','Job number'],['start','Start date'],['end','Completion date'],['prepared','Prepared by'],['role','Position'],['direct','Direct phone'],['office','Email']];
const FIELD_LABELS={client:'Client / Facility',title:'Service Description',address:'Property Address',contact:'Contact Person',phone:'Phone',email:'Email',job:'Job Number',start:'Start Date',end:'Completion Date'};
const PREPARED=['prepared','role','direct','office'];
const SECTION_DEFAULTS=['Scope of work completed','Materials and Equipment Used','Cleaning process','Outcome','Recommendations for future services'];
const preparedDefaults=()=>Object.assign({prepared:'Maria Sanchez',role:'Documentation Officer',direct:'02 8213 6395 (Direct)',office:'info@greenfacility.com.au'},(window.TTC_REPORT_DEFAULTS||{}));
const defaults=()=>({v:1,fields:Object.assign({title:''},preparedDefaults()),sections:SECTION_DEFAULTS.map(title=>({title,html:''})),photos:[]});
let state=defaults(),target=null,drag=-1,view=false;

function e(tag,cls,text){let a=document.createElement(tag);if(cls)a.className=cls;if(text!==undefined)a.textContent=text;return a}
function b(parent,text,fn,cls){let a=e('button',cls||'',text);a.type='button';a.onclick=fn;parent.append(a);return a}
function changed(){markDirty()}
// Keeps only simple formatting in the written sections.
function clean(html){let t=document.createElement('template');t.innerHTML=html;for(let n of [...t.content.querySelectorAll('*')]){if(!['B','STRONG','I','EM','U','P','DIV','BR','UL','OL','LI','H3','H4','SPAN'].includes(n.tagName)){n.replaceWith(document.createTextNode(n.textContent));continue}let size=n.tagName==='SPAN'?n.style.fontSize:'';for(let a of [...n.attributes])n.removeAttribute(a.name);if(/^(?:[89]|1[0-9]|2[0-9]|3[0-6])px$/.test(size))n.style.fontSize=size}return t.innerHTML}
function dateText(v){return /^\d{4}-\d{2}-\d{2}$/.test(v)?v.split('-').reverse().join('/'):v}

/* ---------- Cover and details ---------- */
function sync(){
  let f=state.fields;
  $('coverTitle').textContent=String(f.title||'').replace(/\s*[—–-]\s*Job Progress Report\s*$/u,'').trim();
  $('coverClient').textContent=f.client||'Client / Facility name';
  $('coverAddress').textContent=f.address||'';
  $('details').replaceChildren();
  for(let [k,l] of keys)if(f[k]&&!PREPARED.includes(k)){let p=e('p');p.append(e('strong','',l+': '),document.createTextNode(['start','end'].includes(k)?dateText(f[k]):f[k]));$('details').append(p)}
  $('preparedDetails').replaceChildren();
  for(let k of PREPARED)if(f[k])$('preparedDetails').append(e('div','',f[k]));
}
function renderFields(){
  $('fields').replaceChildren();$('preparedFields').replaceChildren();
  for(let [k,l] of keys){
    let box=e('div',['address','title'].includes(k)?'field-span':''),lab=e('label','',(FIELD_LABELS[k]||l)),i=e('input');
    i.id='field-'+k;lab.htmlFor=i.id;
    if(['start','end'].includes(k))i.type='date';else if(k==='email'||k==='office')i.type='email';else if(k==='phone'||k==='direct')i.type='tel';else i.type='text';
    i.value=state.fields[k]||'';
    i.oninput=()=>{state.fields[k]=i.value;sync();changed()};
    box.append(lab,i);$(PREPARED.includes(k)?'preparedFields':'fields').append(box);
  }
  sync();
}

/* ---------- Written sections ---------- */
function iconBtn(parent,label,svg,fn,cls){
  const a=e('button',(cls||'secondary')+' icon-btn');
  a.type='button';a.title=label;a.setAttribute('aria-label',label);a.innerHTML=svg;a.onclick=fn;parent.append(a);return a;
}
const ICO={
  up:'<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7.41 15.41 12 10.83l4.59 4.58L18 14l-6-6-6 6z"/></svg>',
  down:'<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7.41 8.59 12 13.17l4.59-4.58L18 10l-6 6-6-6z"/></svg>',
  replace:'<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M12 6V3L8 7l4 4V8c2.76 0 5 2.24 5 5a5 5 0 0 1-1.14 3.17l1.46 1.46A7 7 0 0 0 19 13c0-3.87-3.13-7-7-7zm-5.86.83L4.68 5.37A7 7 0 0 0 5 13c0 3.87 3.13 7 7 7v3l4-4-4-4v3a5 5 0 0 1-5-5c0-1.4.58-2.67 1.51-3.57z"/></svg>',
  trash:'<svg viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M6 19a2 2 0 0 0 2 2h8a2 2 0 0 0 2-2V7H6zm3-8h1.5v8H9zm4.5 0H15v8h-1.5zM15.5 4l-1-1h-5l-1 1H5v2h14V4z"/></svg>'
};
function renderSections(){
  $('sections').replaceChildren();
  state.sections.forEach((s,i)=>{
    let box=e('div','section'),head=e('div','section-head'),acts=e('div','section-acts');
    let title=e('input','heading'),h=e('h2','printval',s.title),ed=e('div','editor'),tools=e('div','tools');
    title.type='text';title.value=s.title;title.setAttribute('aria-label','Section title');title.placeholder='Section title';
    title.oninput=()=>{s.title=title.value;h.textContent=s.title;changed()};
    ed.contentEditable=!view;ed.setAttribute('role','textbox');ed.setAttribute('aria-multiline','true');ed.setAttribute('aria-label',s.title||'Section text');
    ed.innerHTML=clean(s.html);
    function update(){s.html=clean(ed.innerHTML);box.classList.toggle('empty',!ed.textContent.trim())}
    ed.oninput=update;
    ed.onpaste=ev=>{ev.preventDefault();document.execCommand('insertText',false,ev.clipboardData.getData('text/plain'));update()};
    for(let [label,cmd,val] of [['Bold','bold'],['Italic','italic'],['Underline','underline'],['Bullets','insertUnorderedList'],['Numbered','insertOrderedList'],['Heading','formatBlock','h3']]){
      let a=b(tools,label,()=>{ed.focus();document.execCommand(cmd,false,val);update();changed()});a.onmousedown=ev=>ev.preventDefault()}
    for(let [label,delta] of [['A-',-2],['A+',2]]){
      let a=b(tools,label,()=>{let sel=window.getSelection();if(!sel.rangeCount||sel.isCollapsed||!ed.contains(sel.anchorNode)||!ed.contains(sel.focusNode)){setStatus('Select some text in this section first');return}
        let r=sel.getRangeAt(0),node=r.startContainer,base=parseFloat(getComputedStyle(node.nodeType===1?node:node.parentElement).fontSize)||15;
        let size=Math.max(8,Math.min(36,Math.round(base+delta)));ed.focus();document.execCommand('fontSize',false,'7');
        for(let f of ed.querySelectorAll('font[size="7"]')){let span=e('span');span.style.fontSize=size+'px';while(f.firstChild)span.append(f.firstChild);f.replaceWith(span)}update();changed()});
      a.title=delta>0?'Make selected text larger':'Make selected text smaller';a.onmousedown=ev=>ev.preventDefault()}
    iconBtn(acts,'Move up',ICO.up,()=>sectionMove(i,-1));
    iconBtn(acts,'Move down',ICO.down,()=>sectionMove(i,1));
    iconBtn(acts,'Remove section',ICO.trash,()=>{if(confirm('Remove the section "'+(s.title||'Untitled')+'"?')){state.sections.splice(i,1);renderSections();changed()}},'danger');
    head.append(title,acts);
    box.append(head,h,tools,ed);$('sections').append(box);update();
  });
}
function sectionMove(i,d){let j=i+d;if(j<0||j>=state.sections.length)return;[state.sections[i],state.sections[j]]=[state.sections[j],state.sections[i]];renderSections();changed()}
function addSection(){state.sections.push({title:'New section',html:''});renderSections();changed();const all=document.querySelectorAll('#sections .heading');const last=all[all.length-1];if(last){last.focus();last.select()}}

/* ---------- Photos ---------- */
function pick(t){if(view)return;target=t;$('upload').multiple=t==='bulk';$('upload').click()}
function image(box,src){box.replaceChildren();if(validImg(src)){let im=e('img');im.src=src;im.alt='';box.append(im)}else box.append(e('span','',src?'Photo not available':'Tap to add a photo'))}
function move(i,j){if(j<0||j>=state.photos.length||i===j)return;[state.photos[i],state.photos[j]]=[state.photos[j],state.photos[i]];renderPhotos();changed()}
function photoCard(p,i){
  let card=e('div','photo'),wrap=e('div','pic-wrap'),pic=e('div','pic'),acts=e('div','photo-acts editonly'),cap=e('textarea','editonly'),out=e('div','printval',p.caption||'');
  image(pic,p.src);pic.draggable=!view;
  pic.ondragstart=ev=>{drag=i;ev.dataTransfer.setData('text/plain',String(i))};
  card.ondragover=ev=>ev.preventDefault();card.ondrop=ev=>{ev.preventDefault();if(drag>=0)move(drag,i);drag=-1};
  cap.value=p.caption||'';cap.placeholder='Caption, for example Before or After';cap.setAttribute('aria-label','Photo '+(i+1)+' caption');
  cap.oninput=()=>{p.caption=cap.value;out.textContent=p.caption};
  iconBtn(acts,'Replace photo',ICO.replace,()=>pick(i));
  iconBtn(acts,'Remove photo',ICO.trash,()=>{if(confirm('Remove this photo?')){state.photos.splice(i,1);renderPhotos();changed()}},'danger');
  wrap.append(pic,acts);card.append(wrap,cap,out);
  return card;
}
function renderPhotos(){
  $('photos').replaceChildren();
  // Edit: one continuous 3-column grid (no print page breaks / orphan half-row).
  if(!document.body.classList.contains('preview')){
    if(!state.photos.length)return;
    const grid=e('div','photo-edit-grid');
    state.photos.forEach((p,i)=>grid.append(photoCard(p,i)));
    $('photos').append(grid);
    return;
  }
  // Preview/print: keep A4 photo pages (2×2).
  for(let n=0;n<state.photos.length;n+=4){
    let page=e('section','page photoPage'),grid=e('div','grid');
    let logo=e('img','photo-brand');logo.src=document.querySelector('.brand').src;logo.alt='Green Facility';
    page.append(logo,e('div','kicker','GREEN FACILITY'),e('h2','','Photographic documentation'),grid);
    state.photos.slice(n,n+4).forEach((p,k)=>grid.append(photoCard(p,n+k)));
    const foot=e('div','foot',COMPANY.footer);foot.append(e('span','foot-right','Job Report'));page.append(foot);
    $('photos').append(page);
  }
}
async function addFiles(files){
  const list=[...files];if(!list.length)return;
  setStatus(list.length>1?'Adding '+list.length+' photos':'Adding photo');
  for(const f of list){
    pending++;
    try{const src=await compressImage(f);if(!validImg(src)){setStatus('Unsupported image. Use JPG, PNG or WebP.',true);continue}
      if(target==='bulk'||typeof target!=='number')state.photos.push({src,caption:''});else if(state.photos[target])state.photos[target].src=src}
    catch(err){setStatus('A photo could not be added',true)}
    finally{pending--}
  }
  renderPhotos();changed();
}

/* ---------- Whole report ---------- */
function render(){renderFields();renderSections();renderPhotos()}
function setPreview(on){
  view=!!on;document.body.classList.toggle('preview',view);
  $('previewBar').classList.toggle('hidden',!view);
  renderSections();renderPhotos();window.scrollTo(0,0);
}
function reportIsSaved(){return !!(currentId&&changeSeq===savedSeq&&!isBlank())}
function updateShareActions(){
  const box=$('afterSave');if(!box)return;
  const ready=reportIsSaved();
  box.classList.toggle('hidden',!ready);
  if(!ready&&view)setPreview(false);
}
function togglePreview(){
  if(!view&&!reportIsSaved()){alert('Save the report first, then you can preview it.');return}
  setPreview(!view);
}
function reportCapture(){
  return {v:1,fields:Object.assign({},state.fields),sections:state.sections.map(s=>({title:s.title,html:s.html})),photos:state.photos.map(p=>({src:p.src,caption:p.caption||''}))};
}
function reportApply(st){
  st=st||{};const f=st.fields&&typeof st.fields==='object'?st.fields:{};
  state={v:1,fields:Object.fromEntries(keys.map(([k])=>[k,String(f[k]==null?'':f[k])])),
    sections:Array.isArray(st.sections)?st.sections.map(s=>({title:String((s&&s.title)||''),html:clean(String((s&&s.html)||''))})):defaults().sections,
    photos:Array.isArray(st.photos)?st.photos.filter(p=>p&&typeof p==='object').map(p=>({src:validImg(p.src)?p.src:'',caption:String(p.caption||'')})):[]};
  if(view)setPreview(false);
  render();
}
function reportIsBlank(){
  const f=state.fields,d=preparedDefaults();
  if(state.photos.length)return false;
  if(keys.some(([k])=>!PREPARED.includes(k)&&String(f[k]||'').trim()))return false;
  if(PREPARED.some(k=>String(f[k]||'')!==String(d[k]||'')))return false;
  const tmp=document.createElement('div');
  return !state.sections.some(s=>{tmp.innerHTML=clean(s.html);return tmp.textContent.trim()});
}
function reportMeta(st){const f=st.fields||{};return {client:f.client||'',site:f.title||'',estimator:f.prepared||'',date:dateText(f.end||f.start||''),status:'',photos:(st.photos||[]).filter(p=>validImg(p.src)).length}}

/* ---------- PDF and sending (the website builds the PDF) ---------- */
async function syncedNow(){
  if(!SERVER){alert('The PDF and sending are available when you use the report through the staff portal.');return false}
  if(pending){alert('Wait for photos to finish loading.');return false}
  if(!currentId&&isBlank()){alert('Fill in the report first.');return false}
  if(!navigator.onLine){alert('Connect to the internet to create the PDF.');return false}
  await saveCurrent({force:!currentId});
  if(!currentId)return false;
  for(let tries=0;tries<3;tries++){
    try{await syncOne(currentId)}catch(err){setStatus('Could not reach the office: '+(err.message||'error'),true);return false}
    const m=await dbGet('meta',currentId).catch(()=>null);
    if(m&&m.sync==='synced')return true;
    await saveCurrent();
  }
  setStatus('Still saving. Try again in a moment',true);return false;
}
function pdfName(version){const part=s=>(s||'').replace(/[^a-z0-9 _-]+/gi,'').trim().replace(/\s+/g,' ').slice(0,50);return ['Green Facility Job Report',part(state.fields.client)].filter(Boolean).join(' - ')+(2===version?' (v2)':'')+'.pdf'}
let pdfBusy=false;
async function fetchReportPdfBlob(version){
  if(!await syncedNow())return null;
  setStatus('Creating PDF');
  const r=await fetch(TTC_CFG.reportPdfUrl+'&id='+encodeURIComponent(currentId)+'&v='+(2===version?2:1)+'&t='+Date.now(),{credentials:'same-origin',cache:'no-store'});
  if(r.status===401){setLoginLost(true);setStatus('Sign in again to create the PDF',true);return null}
  if(!r.ok||!/pdf/.test(r.headers.get('Content-Type')||'')){let msg='';try{msg=(await r.json()).message}catch(e){}setStatus('The PDF could not be created'+(msg?': '+msg:''),true);return null}
  return r.blob();
}
async function downloadPdf(version){
  version=2===version?2:1;
  if(!reportIsSaved()){alert('Save the report first, then you can download the PDF.');return}
  if(pdfBusy)return;pdfBusy=true;
  try{
    const blob=await fetchReportPdfBlob(version);if(!blob)return;
    const url=URL.createObjectURL(blob),a=document.createElement('a');
    a.href=url;a.download=pdfName(version);document.body.append(a);a.click();a.remove();setTimeout(()=>URL.revokeObjectURL(url),60000);
    setStatus('Download completed');
  }finally{pdfBusy=false}
}
const MSG_DEFAULT_KEY='ttc-report-email-body-default';
function defaultEmailSubject(){
  const f=state.fields;
  return 'Job report: '+[f.title,f.client].filter(Boolean).join(', ');
}
function builtInEmailBody(){
  const f=state.fields,lines=[];
  lines.push('Hi'+(f.contact?' '+f.contact:'')+',');
  lines.push('');
  lines.push('Please find attached our completed job report'+(f.address?' for '+f.address:'')+'.');
  lines.push('');
  if(f.title)lines.push('Service description: '+f.title);
  if(f.client)lines.push('Client / facility: '+f.client);
  if(f.address)lines.push('Property address: '+f.address);
  if(f.start||f.end)lines.push('Dates: '+[f.start?('start '+dateText(f.start)):null,f.end?('completed '+dateText(f.end)):null].filter(Boolean).join(', '));
  const tmp=document.createElement('div');
  const notes=state.sections.map(s=>{tmp.innerHTML=clean(s.html);const t=tmp.textContent.replace(/\s+/g,' ').trim();return t?(s.title?s.title+': '+t:t):''}).filter(Boolean).slice(0,2);
  if(notes.length){lines.push('');lines.push('Summary:');notes.forEach(n=>lines.push('- '+(n.length>220?n.slice(0,217)+'...':n)))}
  lines.push('');
  lines.push('The PDF is attached. Each photo in it opens a full-size copy when clicked.');
  lines.push('');
  lines.push('Kind regards,');
  if(f.prepared)lines.push(f.prepared);
  lines.push(COMPANY.name);
  return lines.join('\n');
}
function savedDefaultBody(){try{return localStorage.getItem(MSG_DEFAULT_KEY)||''}catch(e){return ''}}
function defaultEmailBody(){return savedDefaultBody()||builtInEmailBody()}
function syncDefaultSaveBtn(){
  const row=$('sendDefaultRow'),msg=$('sendMessage');
  if(!row||!msg)return;
  const base=defaultEmailBody();
  row.classList.toggle('is-on',msg.value!==base);
}
function openSend(){
  if(!reportIsSaved()){alert('Save the report first, then you can send it by email.');return}
  const f=state.fields;
  $('sendFrom').value='Green Facility <noreply@greenfacility.com.au>';
  $('sendTo').value=f.email||'';$('sendCc').value='';
  $('sendSubject').value=defaultEmailSubject();
  $('sendMessage').value=defaultEmailBody();
  $('sendCopy').checked=true;$('sendResult').textContent='';$('sendResult').className='send-result';
  syncDefaultSaveBtn();
  $('sendPanel').classList.remove('hidden');document.body.classList.add('panel-open');
  setTimeout(()=>($('sendTo').value?$('sendSubject'):$('sendTo')).focus(),50);
}
function closeSend(){$('sendPanel').classList.add('hidden');document.body.classList.remove('panel-open')}
function emailList(v){return String(v||'').split(/[,;\s]+/).map(x=>x.trim()).filter(Boolean)}
const EMAIL_RE=/^[^\s@<>()",;:]+@[^\s@<>()",;:]+\.[^\s@<>()",;:]+$/;
async function composeInMailApp(){
  const res=$('sendResult');
  if(!reportIsSaved()){res.textContent='Save the report first.';res.className='send-result warn';return}
  const to=emailList($('sendTo').value),cc=emailList($('sendCc').value);
  const bad=[...to,...cc].filter(x=>!EMAIL_RE.test(x));
  if(bad.length){res.textContent='Check this address: '+bad[0];res.className='send-result warn';return}
  const btn=$('composeMailBtn');if(btn)btn.disabled=true;res.textContent='Preparing PDF for your mail app';res.className='send-result';
  try{
    const blob=await fetchReportPdfBlob();if(!blob){res.textContent='The PDF could not be created.';res.className='send-result warn';return}
    const file=new File([blob],pdfName(),{type:'application/pdf'});
    if(navigator.canShare&&navigator.canShare({files:[file]})){
      try{await navigator.share({files:[file],title:$('sendSubject').value||'Job report',text:$('sendMessage').value||''});res.textContent='Opened share sheet with the PDF.';return}catch(err){if(err&&err.name==='AbortError'){res.textContent='';return}}
    }
    const url=URL.createObjectURL(blob),a=document.createElement('a');
    a.href=url;a.download=pdfName();document.body.append(a);a.click();a.remove();setTimeout(()=>URL.revokeObjectURL(url),60000);
    const q=[];
    if(to.length)q.push('to='+encodeURIComponent(to.join(',')));
    if(cc.length)q.push('cc='+encodeURIComponent(cc.join(',')));
    q.push('subject='+encodeURIComponent($('sendSubject').value||defaultEmailSubject()));
    q.push('body='+encodeURIComponent(($('sendMessage').value||defaultEmailBody())+'\n\n(PDF downloaded — please attach '+pdfName()+')'));
    location.href='mailto:'+(to[0]||'')+(q.length?'?'+q.join('&'):'');
    res.textContent='Mail app opened. Attach the downloaded PDF if it is not already included.';
  }catch(err){res.textContent='Could not open the mail app.';res.className='send-result warn'}
  finally{if(btn)btn.disabled=false}
}
async function sendReport(ev){
  ev.preventDefault();
  if(!reportIsSaved()){alert('Save the report first, then you can send it by email.');return}
  const to=emailList($('sendTo').value),cc=emailList($('sendCc').value),res=$('sendResult');
  const bad=[...to,...cc].filter(x=>!EMAIL_RE.test(x));
  if(!to.length){res.textContent='Add at least one email address.';res.className='send-result warn';$('sendTo').focus();return}
  if(bad.length){res.textContent='Check this address: '+bad[0];res.className='send-result warn';return}
  const btn=$('sendBtn');btn.disabled=true;res.textContent='Sending';res.className='send-result';
  try{
    if(!await syncedNow()){res.textContent='The report could not be saved to the office, so it was not sent.';res.className='send-result warn';return}
    const r=await api('POST',EP+'/'+encodeURIComponent(currentId)+'/send',{to,cc,subject:$('sendSubject').value,message:$('sendMessage').value,copyMe:$('sendCopy').checked});
    let j={};try{j=await r.json()}catch(e){}
    if(!r.ok){res.textContent=j.message||'The email could not be sent.';res.className='send-result warn';return}
    await withLock(async()=>{const m=await dbGet('meta',currentId);if(m){m.sent=j.sent||null;await dbPut(m)}});
    closeSend();setStatus('Email sent to '+to.join(', '));
  }catch(err){res.textContent='The email could not be sent. Check the internet connection.';res.className='send-result warn'}
  finally{btn.disabled=false}
}
async function rowPdf(id,version){if(id!==currentId||changeSeq!==savedSeq){await openRecord(id,{stay:true});if(currentId!==id)return}await downloadPdf(version);renderSaved(false)}
async function rowSend(id){if(id!==currentId||changeSeq!==savedSeq){await openRecord(id);if(currentId!==id)return}closeSaved();openSend()}
async function rowDuplicate(id){if(id!==currentId||changeSeq!==savedSeq){await openRecord(id,{stay:true});if(currentId!==id)return}closeSaved();duplicateReport()}
async function duplicateReport(){
  if(pending){alert('Wait for photos to finish loading.');return}
  if(!confirm('Start a new report from this one?\n\nThe service description, written sections and Prepared by details are kept. Client details and photos are cleared.'))return;
  await saveCurrent();
  const keep=Object.fromEntries(['title',...PREPARED].map(k=>[k,state.fields[k]||'']));
  const st={v:1,fields:keep,sections:state.sections.map(s=>({title:s.title,html:s.html})),photos:[]};
  currentId=null;currentNumber=0;lsSet(LS_CURRENT,null);
  applyState(st);changeSeq++;await saveCurrent({force:true});
  window.scrollTo(0,0);setStatus('New report started from the copy. Check every section for the new job.');
}

/* ---------- Old draft files (.json from the earlier Report Studio) ---------- */
async function importDraft(file){
  if(!file)return;
  try{
    const d=JSON.parse(await file.text());
    if(!d||!d.fields||!Array.isArray(d.sections)||!Array.isArray(d.photos))throw new Error('format');
    const st={v:1,fields:d.fields,sections:d.sections.filter(s=>!['exclusions','important notes','important note'].includes(String(s.title).trim().toLowerCase())),photos:d.photos.filter(p=>validImg(p.src)).map(p=>({src:p.src,caption:String(p.caption||'')}))};
    await saveCurrent();
    currentId=null;currentNumber=0;lsSet(LS_CURRENT,null);
    applyState(st);changeSeq++;await saveCurrent({force:true});
    closeSaved();window.scrollTo(0,0);setStatus('Imported '+file.name);
  }catch(err){alert('This file could not be imported.\n\nChoose a report draft (.json) saved from the Green Facility Report Studio.')}
}

const COMPANY=Object.assign({name:'Green Facility Pty Ltd',address:'Head Office: Ground Floor, 465 Victoria Avenue, Chatswood NSW 2067',contact:'1800 112 708 · customer@greenfacility.com.au',footer:'Green Facility Pty Ltd · Quality · Maintenance · Compliance'},(TTC_CFG_EARLY().company||{}));
function TTC_CFG_EARLY(){try{const s=document.getElementById('ttc-config');return s?JSON.parse(s.textContent):{}}catch(e){return {}}}

/* ---------- Report settings for the shared core ---------- */
const APP={
  key:'report',endpoint:'reports',
  words:{one:'report',many:'reports',mine:'My reports',all:'All reports',newTitle:'New report',pageTitle:'Green Facility Job Report',dateLabel:'Completed',
    empty:'No reports yet. A report appears here as soon as you start filling it in.',saveFail:''},
  capture:()=>reportCapture(),
  apply:st=>reportApply(st),
  reset(silent){state=defaults();if(view)setPreview(false);render();if(!silent)setStatus('')},
  isBlank:()=>reportIsBlank(),
  meta:st=>reportMeta(st),
  headerLine:()=>({client:state.fields.client||'',site:''}),
  rowActions(r,btn){
    btn('PDF v1','secondary',()=>rowPdf(r.id,1));
    btn('PDF v2','secondary',()=>rowPdf(r.id,2));
    if(SERVER)btn('Send','secondary',()=>rowSend(r.id));
    btn('Copy','secondary',()=>rowDuplicate(r.id));
  },
  pdfRecord:async id=>{await openRecord(id);if(currentId===id)await downloadPdf(1)},
  init(){
    $('upload').onchange=async ev=>{const files=ev.target.files;await addFiles(files);ev.target.value=''};
    $('importFile').addEventListener('change',ev=>{const f=ev.target.files[0];ev.target.value='';importDraft(f)});
    $('sendForm').addEventListener('submit',sendReport);
    $('sendPanel').addEventListener('click',ev=>{if(ev.target.id==='sendPanel')closeSend()});
    document.addEventListener('keydown',ev=>{if(ev.key==='Escape'&&!$('sendPanel').classList.contains('hidden'))closeSend()});
    $('sendMessage').addEventListener('input',syncDefaultSaveBtn);
    $('saveDefaultMsg').addEventListener('click',()=>{
      try{localStorage.setItem(MSG_DEFAULT_KEY,$('sendMessage').value)}catch(e){}
      syncDefaultSaveBtn();
      $('sendResult').textContent='Default message saved for next time.';
      $('sendResult').className='send-result';
    });
    // Photos can also be dropped onto the photo area.
    const zone=$('photoTools');zone.addEventListener('dragover',ev=>{if(ev.dataTransfer&&[...ev.dataTransfer.types].includes('Files')){ev.preventDefault();zone.classList.add('drop')}});
    zone.addEventListener('dragleave',()=>zone.classList.remove('drop'));
    zone.addEventListener('drop',ev=>{zone.classList.remove('drop');if(ev.dataTransfer&&ev.dataTransfer.files.length){ev.preventDefault();target='bulk';addFiles(ev.dataTransfer.files)}});
    if(!SERVER)document.querySelectorAll('.needs-server').forEach(x=>x.remove());
    document.querySelectorAll('.coFooter').forEach(x=>x.textContent=COMPANY.footer);
    render();
  }
};
/* ============================================================
   Saving: on this device first (IndexedDB), then synced to the
   WordPress site when online. The page never stores or injects
   HTML from saved data – only plain values are restored.
   ============================================================ */
const TTC_CFG=(()=>{try{const s=document.getElementById('ttc-config');return s?JSON.parse(s.textContent):{}}catch(e){return {}}})()||{};
const APP_VERSION=2;
const SERVER=!!TTC_CFG.api;
const USER_KEY=String(TTC_CFG.userKey||'local').replace(/[^\w-]/g,'');
const DB_NAME='ttc-'+APP.key+'-'+USER_KEY;
const LS_CURRENT='ttc-current-'+(APP.key==='estimator'?'':APP.key+'-')+USER_KEY;
const EP=APP.endpoint;
let currentId=null,saveTimer=null,syncTimer=null,restoring=false,changeSeq=0,savedSeq=0,storageOK=true,dbPromise=null;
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
function jobNo(n){n=parseInt(n,10)||0;return n?'GF-JR-'+n:''}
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
function markDirty(){if(restoring)return;changeSeq++;clearTimeout(saveTimer);saveTimer=setTimeout(()=>saveCurrent(),1200);updateShareActions()}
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
    // Autosave stays quiet — explicit Save / Download / Email use toasts.
    refreshCount();scheduleSync(2500);updateShareActions();
    if(changeSeq!==savedSeq){clearTimeout(saveTimer);saveTimer=setTimeout(()=>saveCurrent(),1200)}
    return true;
  }catch(err){storageOK=false;setStatus('Not saved on this device'+(err&&err.name==='QuotaExceededError'?' (storage full)':'')+'.'+APP.words.saveFail,true);updateShareActions();return false}
}
async function saveNow(){
  if(pending){alert('Wait for photos to finish loading.');return}
  if(isBlank()&&!currentId){setStatus('Nothing to save yet',true);updateShareActions();return}
  const ok=await saveCurrent({force:true});
  if(ok&&SERVER)await syncAll(true);
  updateShareActions();
  if(ok)setStatus('Save completed');
}
document.addEventListener('visibilitychange',()=>{if(document.visibilityState==='hidden'){saveCurrent()}else if(SERVER){if(loginLost)refreshNonce().then(ok=>{if(ok)syncAll()});else syncAll()}});
window.addEventListener('pagehide',()=>saveCurrent());
async function refreshCount(){const c=document.getElementById('savedCount');if(!c)return;try{const all=await dbAllMeta();c.textContent=all.length?'('+all.length+')':''}catch(e){c.textContent=''}}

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
  if(pending){alert('Wait for photos to finish loading.');return}
  await saveCurrent();
  if(view)setPreview(false);
  const ps=document.getElementById('panelStatus');if(ps){ps.textContent='';ps.classList.remove('warn')}
  document.getElementById('savedPanel').classList.remove('hidden');
  document.body.classList.add('list-mode');
  document.body.classList.remove('panel-open');
  const label=savedName();
  const crumb=document.getElementById('crumbCurrent');if(crumb){crumb.textContent=label;crumb.classList.remove('editable-no');crumb.title='';crumb.onclick=null}
  const h=document.getElementById('jobNo');if(h){h.textContent=label;h.classList.remove('editable-no');h.title='';h.onclick=null}
  const sub=document.getElementById('pageSub');if(sub){sub.textContent='Open a report to edit it, or start a new one from here.';const jc=document.getElementById('jobClient'),js=document.getElementById('jobSite');if(jc)jc.textContent='';if(js)js.textContent=''}
  const acts=document.getElementById('pageActions');
  if(acts){acts.textContent='';const b=document.createElement('button');b.type='button';b.className='primary';b.textContent='New report';b.onclick=()=>newAssessment();acts.append(b)}
  document.title=label+' | '+APP.words.pageTitle;
  renderSaved(true);
  const s=document.getElementById('savedSearch');if(s&&window.matchMedia('(min-width:651px)').matches)s.focus();
  window.scrollTo(0,0);
  markPortalList(true);
}
function closeSaved(){
  document.getElementById('savedPanel').classList.add('hidden');
  document.body.classList.remove('list-mode');
  updateJobBar();
  markPortalList(false);
}
function markPortalList(on){
  const all=document.getElementById('portalAllReports');
  if(all)all.classList.toggle('on',!!on);
  const tog=document.querySelector('#portalNav .portal-toggle[aria-controls="portal-sub-report"]');
  if(tog)tog.classList.toggle('on',!on);
}
document.addEventListener('keydown',e=>{if(e.key==='Escape'&&document.body.classList.contains('list-mode')&&document.getElementById('sendPanel').classList.contains('hidden')){/* stay on list; Escape does not force form */}});
let renderToken=0;
async function renderSaved(fetchServer){
  const token=++renderToken;const ul=document.getElementById('savedList');
  let local=[];try{local=await dbAllMeta()}catch(e){}
  if(fetchServer&&SERVER){drawSaved(local,serverList,true);await loadServerList();if(token!==renderToken)return}
  drawSaved(local,serverList,false);
}
function el(tag,cls,text){const e=document.createElement(tag);if(cls)e.className=cls;if(text!=null)e.textContent=text;return e}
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
  if(!rows.length){if(!loading){const tr=el('tr','empty-row');const td=el('td','',q?'Nothing matches that search.':APP.words.empty);td.colSpan=8;tr.append(td);tb.append(tr)}return}
  for(const r of rows){
    const m=r.m;const tr=el('tr',r.id===currentId?'current':'');
    const num=m.number||(r.server&&r.server.number)||0;const n=jobNo(num);
    tr.append(el('td','cell-strong',(m.client||'No client yet')+(m.conflictCopy?' (conflict copy)':'')));
    tr.append(el('td','muted',m.site||'—'));
    tr.append(el('td','muted',m.date||'—'));
    const estTd=el('td','muted');
    estTd.append(el('div','',m.estimator||'—'));
    if(TTC_CFG.canViewAll&&m.owner)estTd.append(el('div','cell-muted',m.owner));
    tr.append(estTd);
    const statusTd=el('td','muted');
    let statusBits=[];
    if(m.status)statusBits.push(m.status);
    const sent=(r.server&&r.server.sent)||m.sent;if(sent&&sent.at){const s=el('span','sent-text','Sent '+fmtTime(sent.at)+(sent.to?' to '+sent.to:''));statusTd.append(s)}
    else if(statusBits.length)statusTd.textContent=statusBits.join(' · ');
    else statusTd.textContent='—';
    if(SERVER){let label='';
      if(r.local&&r.local.sync==='pending')label='Waiting to sync';
      else if(r.local&&r.server&&r.server.rev>(r.local.serverRev||0))label='Newer version at the office';
      else if(r.local&&!r.server&&server&&(r.local.serverRev||0)>0)label='Only on this device';
      if(label){if(statusTd.textContent&&statusTd.textContent!=='—')statusTd.append(document.createTextNode(' · '));statusTd.append(el('span','flag-text',label))}
    }
    tr.append(statusTd);
    tr.append(el('td','muted',fmtTime(Math.max(m.updated||0,r.server&&r.server.updated||0))||'—'));
    const numTd=el('td','cell-ref');
    if(n||SERVER){const nb=el('button','row-no',n||'—');nb.type='button';nb.title=n?'Change internal reference':'Set internal reference';nb.onclick=ev=>{ev.stopPropagation();editNumber(r,num||0)};numTd.append(nb)}
    else numTd.append(document.createTextNode('—'));
    tr.append(numTd);
    const actTd=el('td','actions');const act=el('div','row-actions');
    const btn=(text,cls,fn)=>{const b=el('button',(cls?cls+' ':'')+'small',text);b.type='button';b.onclick=ev=>{ev.stopPropagation();fn(ev)};act.append(b)};
    btn(r.id===currentId?'Continue':'Open','',()=>openRecord(r.id));
    APP.rowActions(r,btn);
    btn('Delete','danger',()=>deleteRecord(r));
    actTd.append(act);tr.append(actTd);
    tb.append(tr);
  }
}
async function editNumber(r,current){
  if(!SERVER){alert('Sign in through the staff portal to change the report number.');return}
  if(!navigator.onLine){alert('Connect to the internet to change the report number.');return}
  const id=r.id;if(!validId(id))return;
  const raw=prompt('Internal reference digits only (e.g. 2140 for GF-JR-2140):',current?String(current):'');
  if(raw===null)return;
  const n=parseInt(String(raw).replace(/\D+/g,''),10);
  if(!n||n<1||n>999999){alert('Enter a number from 1 to 999999.');return}
  if(n===current)return;
  try{
    if(id===currentId)await saveCurrent();
    const res=await api('POST',EP+'/'+encodeURIComponent(id)+'/number',{number:n});
    let j={};try{j=await res.json()}catch(e){}
    if(!res.ok){alert(j.message||'That number could not be saved.');return}
    const num=j.number||n;
    await withLock(async()=>{const m=await dbGet('meta',id).catch(()=>null);if(m){m.number=num;await dbPut(m)}});
    if(serverList&&serverList.has(id)){const s=serverList.get(id);s.number=num;serverList.set(id,s)}
    if(id===currentId){currentNumber=num;updateJobBar()}
    renderSaved(false);refreshCount();
    setStatus('Number set to '+jobNo(num));
  }catch(e){alert('The number could not be saved. Check the internet connection.')}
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
    }catch(e){if(!meta){alert('This '+APP.words.one+' could not be downloaded. Check the internet connection and try again.');setStatus('');return}}
  }
  const rec=await dbGet('data',id).catch(()=>null);
  if(!rec||!rec.state){alert('This '+APP.words.one+' could not be found.');renderSaved(false);return}
  currentId=id;currentNumber=(meta&&meta.number)||0;lsSet(LS_CURRENT,id);
  applyState(rec.state);
  if(!opts.stay){closeSaved();window.scrollTo(0,0)}setStatus('');
}
async function deleteRecord(r){
  const m=r.m,onServer=SERVER&&(!!r.server||((r.local&&r.local.serverRev)||0)>0);
  if(!confirm('Delete '+titleOf(m)+'?\n\n'+(onServer?'This removes it from this device and the office. An admin can restore it from the WordPress trash.':'This cannot be undone.')))return;
  if(onServer){
    if(!navigator.onLine){alert('Connect to the internet to delete something saved at the office.');return}
    try{const res=await api('DELETE',EP+'/'+encodeURIComponent(r.id));if(!res.ok&&res.status!==404){let j={};try{j=await res.json()}catch(e){}alert(j.message||'The office copy could not be deleted.');return}}catch(e){alert('It could not be deleted. Check the internet connection.');return}
    if(serverList)serverList.delete(r.id);
  }
  try{await withLock(()=>dbDelete(r.id))}catch(e){}
  if(r.id===currentId){currentId=null;currentNumber=0;lsSet(LS_CURRENT,null);APP.reset(true);savedSeq=changeSeq;updateJobBar();setStatus('Deleted')}
  renderSaved(false);refreshCount();updateSyncLabel();
}
async function newAssessment(skipConfirm){
  if(pending){alert('Wait for photos to finish loading.');return}
  const onList=document.body.classList.contains('list-mode');
  if(!onList&&!skipConfirm){
  const ok=storageOK?confirm('Start a new '+APP.words.one+'?\n\nThis one stays in '+savedName()+'.'):confirm('Start a new '+APP.words.one+'?\n\nThis browser is not saving, so anything not yet synced will be lost.');
  if(!ok)return;
  }
  await saveCurrent();
  currentId=null;currentNumber=0;lsSet(LS_CURRENT,null);APP.reset(false);savedSeq=changeSeq;closeSaved();updateJobBar();window.scrollTo(0,0);
}

/* ---------- Title area ---------- */
function savedName(){return TTC_CFG.canViewAll?APP.words.all:APP.words.mine}
let barTimer=null;
function updateJobBar(){
  if(document.body.classList.contains('list-mode'))return;
  clearTimeout(barTimer);barTimer=null;
  const no=jobNo(currentNumber);
  const line=APP.headerLine();
  const title=line.client||APP.words.newTitle;
  const crumb=document.getElementById('crumbCurrent');
  const h=document.getElementById('jobNo');
  if(crumb){
    crumb.textContent=title;
    crumb.classList.remove('editable-no');
    crumb.title='';
    crumb.onclick=null;
  }
  if(h){
    h.textContent=title;
    h.classList.remove('editable-no');
    h.title='';
    h.onclick=null;
  }
  document.title=(line.client?line.client+' | ':'')+APP.words.pageTitle;
  const c=document.getElementById('jobClient'),s=document.getElementById('jobSite');
  // Below the title: staff-only muted GF-JR ref (no service / address clutter).
  if(c)c.textContent='';
  if(s){
    const canEdit=!!(no&&SERVER&&currentId&&!document.body.classList.contains('list-mode'));
    s.textContent=no||'';
    s.classList.toggle('ref-muted',!!no);
    s.classList.toggle('editable-ref',canEdit);
    s.title=canEdit?'Internal reference — click to change':'';
    s.onclick=canEdit?()=>editCurrentNumber():null;
  }
  const acts=document.getElementById('pageActions');if(acts&&!document.body.classList.contains('list-mode'))acts.textContent='';
  updateShareActions();
}
document.addEventListener('input',e=>{if(e.target.closest&&e.target.closest('#form')){clearTimeout(barTimer);barTimer=setTimeout(updateJobBar,250)}});

async function clearForm(){
  if(pending){alert('Wait for photos to finish loading.');return}
  if(isBlank())return;
  if(!confirm('Clear the form?\n\nEvery field and photo in '+(jobNo(currentNumber)||'this '+APP.words.one)+' will be emptied. This cannot be undone.'))return;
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
  const actionBtn=(label,fn,id)=>{
    const b=el('button','portal-link',label);b.type='button';if(id)b.id=id;
    b.onclick=async e=>{e.preventDefault();closeMenu();await fn()};
    return b;
  };
  const chevron=()=>{const s=document.createElementNS('http://www.w3.org/2000/svg','svg');s.setAttribute('viewBox','0 0 24 24');s.setAttribute('aria-hidden','true');s.classList.add('portal-chevron');const p=document.createElementNS('http://www.w3.org/2000/svg','path');p.setAttribute('fill','currentColor');p.setAttribute('d','M7.41 8.59 12 13.17l4.59-4.58L18 10l-6 6-6-6z');s.appendChild(p);return s};
  const foldableKeys={estimator:true,report:true};
  if(nav&&(flat.length||TTC_CFG.userName)){
    nav.textContent='';
    for(const g of groups){
      const items=Array.isArray(g.items)?g.items:(g.key?[g]:[]);
      if(!items.length)continue;
      const wrap=el('div','portal-group');
      if(g.label){const lab=el('span','portal-group-label',g.label);wrap.append(lab)}
      for(const n of items){
        const here=n.key===APP.key;
        if(foldableKeys[n.key]){
          const item=el('div','portal-item'+(here?' is-open':''));
          const tog=el('button','portal-link portal-toggle'+(here?' on':''));
          tog.type='button';
          tog.setAttribute('aria-expanded',String(here));
          tog.setAttribute('aria-controls','portal-sub-'+n.key);
          tog.append(el('span','',n.label),chevron());
          tog.onclick=e=>{
            e.preventDefault();
            const next=!item.classList.contains('is-open');
            item.classList.toggle('is-open',next);
            tog.setAttribute('aria-expanded',String(next));
          };
          item.append(tog);
          const sub=el('div','portal-sub');
          sub.id='portal-sub-'+n.key;
          if(n.key==='report'){
            const allBtn=el('button','portal-link');allBtn.type='button';allBtn.id='portalAllReports';
            const lab=el('span','');lab.id='savedLabel';lab.textContent='All reports';
            const cnt=el('span','');cnt.id='savedCount';
            allBtn.append(lab,' ',cnt);
            allBtn.onclick=async e=>{e.preventDefault();closeMenu();if(here)await openSaved();else{await saveCurrent();location.href=n.url+'#list'}};
            sub.append(allBtn);
            sub.append(actionBtn('New report',async()=>{if(here)await newAssessment();else{await saveCurrent();location.href=n.url+'#new'}}));
          }else{
            sub.append(actionBtn('All estimator',async()=>{await saveCurrent();location.href=n.url+'#list'}));
            sub.append(actionBtn('New Estimator',async()=>{await saveCurrent();location.href=n.url+'#new'}));
          }
          item.append(sub);
          wrap.append(item);
        }else{
          const a=el('a',here?'on':'',n.label);a.href=n.url;
          if(here)a.setAttribute('aria-current','page');
          else a.onclick=async e=>{e.preventDefault();closeMenu();await saveCurrent();location.href=n.url};
          wrap.append(a);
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
    const mark=document.getElementById('userMark');
    if(mark){const p=String(TTC_CFG.userName).trim().split(/\s+/).filter(Boolean);mark.textContent=(p.length>1?p[0][0]+p[p.length-1][0]:(p[0]||'').slice(0,2)).toUpperCase()}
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
  const crumbParent=document.getElementById('crumbParent');
  if(crumbParent)crumbParent.onclick=()=>openSaved();
  const savedLab=document.getElementById('savedLabel');if(savedLab)savedLab.textContent=savedName();
  const savedTitle=document.getElementById('savedTitle');if(savedTitle)savedTitle.textContent=savedName();
  const syncEl=document.getElementById('syncState');if(syncEl&&!SERVER)syncEl.remove();
  try{shareSupported=!!(navigator.canShare&&navigator.canShare({files:[new File(['x'],'x.html',{type:'text/html'})]}))}catch(e){}
  if(APP.init)APP.init();
  document.getElementById('savedSearch').addEventListener('input',()=>renderSaved(false));
  try{if(navigator.storage&&navigator.storage.persist)navigator.storage.persist().catch(()=>{})}catch(e){}
  let dbOK=true;try{await openDB()}catch(e){dbOK=false;storageOK=false}
  const hash=location.hash||'';
  const hm=hash.match(/^#(open|pdf)=([A-Za-z0-9-]{6,64})$/)||[];const want=hm[2],wantPdf=hm[1]==='pdf';
  const wantList=hash==='#list',wantNew=hash==='#new';
  if(wantList||wantNew)history.replaceState(null,'',location.pathname+location.search);
  if(APP.startup&&await APP.startup(dbOK)){
    // handled by the form (for example, a downloaded estimator file)
  }else if(want){
    history.replaceState(null,'',location.pathname+location.search);
    if(SERVER)await loadServerList();
    if(wantPdf&&APP.pdfRecord)await APP.pdfRecord(want);else await openRecord(want);
  }else if(wantNew){
    await newAssessment(true);
  }else{
    await openSaved();
  }
  if(!dbOK)setStatus('This browser is blocking saving, for example in a private window.'+APP.words.saveFail,true);
  refreshCount();updateJobBar();
  if(SERVER){updateSyncLabel();await syncAll();if(currentId)pullIfNewer(currentId).catch(()=>{});setInterval(()=>{if(document.visibilityState==='visible')syncAll()},60000)}
  if(APP.afterInit)APP.afterInit();
})().finally(()=>initDone());

</script></body></html>
