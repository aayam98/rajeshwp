<?php exit; // Served only through the logged-in staff portal. ?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"/><meta content="width=device-width,initial-scale=1" name="viewport"/><meta name="robots" content="noindex,nofollow"/><meta name="theme-color" content="#DD1F42"/>
<link rel="icon" href="%%ASSET_ICON%%"/><title>Staff portal</title><link rel="preconnect" href="https://fonts.googleapis.com"/><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/><link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet"/><link rel="stylesheet" href="%%ASSET_PORTALCSS%%"/><!--TTC_CONFIG--><style>
/* Applications / Onboarding — app-specific */
.wrap.page-shell{max-width:var(--tc-page);margin:28px auto;padding:0 20px 40px}
#pageActions button{margin:0}
.sigbox img{max-width:320px;width:100%;border-bottom:1px solid #aabbb0}
.sigtext{font:italic 28px var(--font-display);color:var(--tc-forest)}
#detailBody textarea{width:100%;min-height:90px}
.secret{font-variant-numeric:tabular-nums;letter-spacing:.04em}
.ok{color:var(--tc-ok)}
.cell-ref,.ref-line{color:var(--tc-muted);font-weight:500;font-variant-numeric:tabular-nums;font-size:12px}
.ref-line{margin:0 0 8px}
#invLink{width:100%;margin:10px 0}
@media(max-width:650px){
  .wrap.page-shell{margin:0;padding:56px 12px 28px}
  .form-actions button{flex:1 1 auto}
}
</style></head><body>
<button type="button" id="portalMenuBtn" class="portal-menu-btn hidden" aria-controls="portalBar" aria-expanded="false">Menu</button>
<div id="portalScrim" class="portal-scrim" hidden></div>
<aside id="portalBar" class="portal hidden" aria-label="Staff portal"><div class="portal-brand"><img src="%%ASSET_LOGO%%" data-asset="logo" alt="Theatre Compliance"/></div><div class="portal-in"><nav id="portalNav" aria-label="Tools"></nav><div id="userbar" class="hidden"><span id="userName"></span><span id="userRole"></span><a id="logoutLink" href="#">Sign out</a></div></div></aside>
<div class="wrap page-shell">
<header class="page-head"><div class="titles"><nav class="crumb" aria-label="Breadcrumb"><span class="crumb-root">Hiring</span><span class="crumb-sep" aria-hidden="true">/</span><span class="crumb-current" id="crumbCurrent"></span></nav><h1 id="pageTitle"></h1><p class="page-sub" id="pageSub"></p></div><div class="page-actions" id="pageActions"></div></header>
<section class="tools-panel surface" aria-label="Search list">
<div class="tools"><input type="search" id="search" placeholder="Search by name, email, phone or reference" aria-label="Search"/><select id="filter" aria-label="Filter by status"><option value="">All statuses</option></select><span id="count"></span></div>
</section>
<section class="list-panel surface" aria-label="Records">
<p id="status" class="status" role="status" hidden></p>
<table class="data-table" id="recordsTable">
<thead id="listHead"></thead>
<tbody id="list"></tbody>
</table>
</section>
</div>
<div id="detail" class="overlay hidden" role="dialog" aria-modal="true" aria-labelledby="detailTitle"><div class="box"><div class="box-head"><h2 id="detailTitle"></h2><button type="button" class="secondary" onclick="closeDetail()">Close</button></div><p id="detailStatus" class="status" role="status"></p><div id="detailBody"></div></div></div>
<div id="invite" class="overlay hidden" role="dialog" aria-modal="true" aria-labelledby="inviteTitle"><div class="box"><div class="box-head"><h2 id="inviteTitle">New onboarding link</h2><button type="button" class="secondary" onclick="closeInvite()">Close</button></div>
<form id="invForm" class="form-grid" novalidate=""><label for="invFromApp">Select from application</label><select id="invFromApp" aria-describedby="invFromHint"><option value="">New person (enter details below)</option></select><p id="invFromHint" class="muted" style="font-size:13px;margin:6px 0 0">Choose an applicant to fill name and email, or leave this as “New person”.</p><label for="invName">Employee name</label><input id="invName" type="text" autocomplete="off"/><label for="invEmail">Email address</label><input id="invEmail" type="email" autocomplete="off"/><label for="invPosition">Position (optional)</label><input id="invPosition" type="text"/><fieldset class="method-box"><legend>How will the form be completed?</legend><label class="check"><input type="radio" name="invMethod" value="email" checked=""/> Email a private link to the employee</label><label class="check"><input type="radio" name="invMethod" value="office"/> Fill the form now (office staff)</label><p id="invMethodNote" class="method-note">A private link will be emailed so the employee can complete onboarding themselves.</p></fieldset><div id="invEmailOpts"><label for="invDays">Link works for</label><select id="invDays"><option value="3">3 days</option><option value="7">7 days</option><option value="14">14 days</option><option value="30">30 days</option></select><label class="check"><input id="invSend" type="checkbox" checked=""/> Email the link now</label><label for="invMessage">Short note for the email (optional)</label><textarea id="invMessage" rows="3" placeholder="e.g. Please bring your WWCC to your first shift."></textarea></div><div id="invOfficeOpts" class="hidden"><label for="invDaysOffice">Form link works for</label><select id="invDaysOffice"><option value="3">3 days</option><option value="7">7 days</option><option value="14" selected="">14 days</option><option value="30">30 days</option></select><p class="method-note">After creating, the onboarding form opens here so office staff can fill it for this employee — same idea as opening the job application form.</p></div><div class="form-actions"><button id="invCreate" type="submit">Create and email link</button></div><p id="inviteMsg" class="form-msg" role="status"></p></form>
<div id="invResult" hidden=""><p id="invDone" class="form-msg"></p><input id="invLink" type="text" readonly="" aria-label="Onboarding link"/><div class="form-actions"><button id="invCopy" type="button">Copy link</button><button id="invOpenForm" type="button">Open form to fill</button><button type="button" class="secondary" onclick="closeInvite()">Done</button></div><p class="muted" style="font-size:13px">The link can be used once. Use email for the employee, or open the form yourself to fill it in the office.</p></div>
</div></div>
<script>
/* Job applications and employee onboarding (admins only). */
const CFG=(()=>{try{return JSON.parse(document.getElementById('ttc-config').textContent)}catch(e){return {}}})();
const MODE=CFG.app==='onboarding'?'onboarding':'applications';
const $=id=>document.getElementById(id);
let nonce=CFG.nonce||'',items=[],openId=null;
function el(tag,cls,text){const e=document.createElement(tag);if(cls)e.className=cls;if(text!=null)e.textContent=text;return e}
function btn(parent,text,fn,cls){const b=el('button',cls||'secondary',text);b.type='button';b.onclick=fn;parent.append(b);return b}
function no(n){n=parseInt(n,10)||0;if(!n)return '';return MODE==='onboarding'?('TC-EO-'+n):('TC-JA-'+n)}
function when(ms){if(!ms)return '';try{return new Date(ms).toLocaleString('en-AU',{day:'numeric',month:'short',year:'numeric',hour:'numeric',minute:'2-digit'})}catch(e){return ''}}
function day(sec){if(!sec)return '';try{return new Date(sec*1000).toLocaleDateString('en-AU',{day:'numeric',month:'short',year:'numeric'})}catch(e){return ''}}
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
function say(msg,warn){
  const s=$('status');if(s){s.hidden=true;s.textContent='';s.classList.remove('warn')}
  const d=$('detailStatus');if(d){d.textContent='';d.classList.remove('warn')}
  if(!msg)return;
  if(msg==='Loading'){if(s){s.hidden=false;s.textContent=msg}return}
  const toastMsg=msg==='Status saved'?'Save completed'
    :msg==='Notes saved'?'Save completed'
    :/^Link emailed/.test(msg)?'Email sent'
    :msg==='Link copied'?'Link copied'
    :msg;
  showToast(toastMsg,!!warn);
}

async function refreshNonce(){try{const r=await fetch(CFG.nonceUrl,{credentials:'same-origin',cache:'no-store'});if(!r.ok)return false;const j=await r.json();if(j.nonce){nonce=j.nonce;return true}}catch(e){}return false}
async function api(method,path,body,retry){
  if(retry===undefined)retry=true;
  const h={'X-WP-Nonce':nonce};if(body)h['Content-Type']='application/json';
  const r=await fetch(CFG.hrApi+path,{method,credentials:'same-origin',cache:'no-store',headers:h,body:body?JSON.stringify(body):undefined});
  if((r.status===401||r.status===403)&&retry){let j={};try{j=await r.clone().json()}catch(e){}if(['rest_cookie_invalid_nonce','ttc_login'].includes(j.code)&&await refreshNonce())return api(method,path,body,false);if(j.code==='ttc_login'||j.code==='rest_cookie_invalid_nonce')say('Your sign-in has expired. Reload the page to sign in again.',true)}
  return r;
}
async function jsonOrError(r){let j={};try{j=await r.json()}catch(e){}if(!r.ok)throw new Error(j.message||('Error '+r.status));return j}

/* ---------- Portal side menu ---------- */
function setupPortal(){
  const bar=$('portalBar'),nav=$('portalNav'),btn=$('portalMenuBtn'),scrim=$('portalScrim');
  const groups=Array.isArray(CFG.nav)?CFG.nav:[];
  const closeMenu=()=>{if(bar)bar.classList.remove('open');if(scrim){scrim.classList.remove('open');scrim.hidden=true}if(btn)btn.setAttribute('aria-expanded','false')};
  const openMenu=()=>{if(bar)bar.classList.add('open');if(scrim){scrim.classList.add('open');scrim.hidden=false}if(btn)btn.setAttribute('aria-expanded','true')};
  const CHEV_SVG='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 6 15 12 9 18"></polyline></svg>';
  if(nav){
    nav.textContent='';
    for(const g of groups){
      const items=Array.isArray(g.items)?g.items:(g.key?[g]:[]);
      if(!items.length)continue;
      const wrap=el('div','portal-group');
      if(g.label)wrap.append(el('span','portal-group-label',g.label));
      for(const n of items){
        const isCurrent=n.key===MODE,hasSub=['estimator','report','quotes'].includes(n.key);
        const a=hasSub?el('button','portal-link'+(isCurrent?' on':'')):el('a',isCurrent?'on':'');
        if(hasSub)a.type='button';else a.href=n.url;
        a.append(el('span','portal-label',n.label));
        let sub=null;
        const leave=url=>{closeMenu();location.href=url};
        if(hasSub){
          const chev=el('span','portal-chevron'+(isCurrent?' open':''));chev.innerHTML=CHEV_SVG;chev.setAttribute('aria-hidden','true');a.append(chev);
          a.setAttribute('aria-expanded',isCurrent?'true':'false');
          a.onclick=e=>{e.preventDefault();if(!sub)return;const willOpen=sub.classList.contains('collapsed');sub.classList.toggle('collapsed');chev.classList.toggle('open',willOpen);a.setAttribute('aria-expanded',String(willOpen))};
        }else if(isCurrent){
          a.setAttribute('aria-current','page');
        }else{
          a.onclick=e=>{e.preventDefault();leave(n.url)};
        }
        wrap.append(a);
        const child=(label,url)=>{const b=el('button','portal-link',label);b.type='button';b.onclick=e=>{e.preventDefault();leave(url)};sub.append(b)};
        if(n.key==='estimator'){
          sub=el('div','portal-sub collapsed');child('All jobs',n.url+'#list');child('New job',n.url+'#new');wrap.append(sub);
        }else if(n.key==='report'){
          sub=el('div','portal-sub collapsed');child('All reports',n.url+'#list');child('New report',n.url+'#new');wrap.append(sub);
        }else if(n.key==='quotes'){
          sub=el('div','portal-sub collapsed');child('All requests',n.url);if(CFG.quotePublicUrl)child('New request',CFG.quotePublicUrl);wrap.append(sub);
        }
      }
      nav.append(wrap);
    }
  }
  if(btn)btn.onclick=()=>{bar&&bar.classList.contains('open')?closeMenu():openMenu()};
  if(scrim)scrim.onclick=closeMenu;
  $('userName').textContent=CFG.userName||'';const rl=$('userRole');if(CFG.roleLabel)rl.textContent=CFG.roleLabel;else rl.remove();
  $('logoutLink').href=CFG.logoutUrl||'#';$('userbar').classList.remove('hidden');
  if(bar){bar.classList.remove('hidden');document.body.classList.add('has-portal')}
  if(btn)btn.classList.remove('hidden');
}

/* ---------- List ---------- */
const STATUSES=MODE==='applications'?['New','Contacted','Interview','Hired','Not suitable']:['Link sent','Expired','Submitted','Processed','Revoked'];
function statusClass(s){return {'New':'blue','Link sent':'blue','Submitted':'blue','Contacted':'grey','Interview':'amber','Hired':'green','Processed':'green','Not suitable':'grey','Expired':'red','Revoked':'grey'}[s]||'grey'}
async function load(){
  say('Loading');
  try{items=await jsonOrError(await api('GET',MODE));say('');draw()}catch(e){say('Could not load the list: '+e.message,true)}
}
function drawHead(){
  const head=$('listHead');head.textContent='';
  const tr=el('tr');
  const cols=MODE==='applications'
    ?['Name','Suburb','Experience','Phone','Received','Status','Ref']
    :['Name','Position','Email','Updated','Status','Ref'];
  for(const c of cols){const th=el('th','',c);th.setAttribute('scope','col');tr.append(th)}
  head.append(tr);
}
function draw(){
  const q=($('search').value||'').trim().toLowerCase(),f=$('filter').value,tb=$('list');tb.textContent='';
  drawHead();
  let rows=items.filter(i=>(!f||i.status===f)&&(!q||[no(i.number),String(i.number),i.name,i.email,i.phone,i.suburb,i.position,i.status].join(' ').toLowerCase().includes(q)));
  $('count').textContent=items.length?(rows.length===items.length?items.length+' in total':rows.length+' of '+items.length):'';
  const cols=MODE==='applications'?7:6;
  if(!rows.length){
    const tr=el('tr','empty-row');const td=el('td','',items.length?'Nothing matches.':(MODE==='applications'?'No applications yet. Share the application link to start receiving them.':'No onboarding links yet. Create one for each new employee.'));
    td.colSpan=cols;tr.append(td);tb.append(tr);return;
  }
  for(const i of rows){
    const tr=el('tr','is-clickable');tr.tabIndex=0;
    tr.onclick=()=>openItem(i.id);tr.onkeydown=e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();openItem(i.id)}};
    tr.append(el('td','name',i.name||'No name'));
    if(MODE==='applications'){
      tr.append(el('td','muted',i.suburb||'—'));
      tr.append(el('td','muted',i.experience||'—'));
      tr.append(el('td','muted',i.phone||'—'));
      tr.append(el('td','muted',when(i.submitted||i.created)||'—'));
    }else{
      tr.append(el('td','muted',i.position||'—'));
      tr.append(el('td','muted',i.email||'—'));
      let updated='—';
      if(i.submitted)updated=when(i.submitted);
      else if(i.status==='Link sent'&&i.expires)updated='Expires '+day(i.expires);
      else if(i.emailedAt)updated=when(i.emailedAt);
      tr.append(el('td','muted',updated));
    }
    const st=el('td');st.append(el('span','tag '+statusClass(i.status),i.status||'—'));tr.append(st);
    tr.append(el('td','cell-ref',no(i.number)||'—'));
    tb.append(tr);
  }
}

/* ---------- Detail ---------- */
async function openItem(id){
  openId=id;const box=$('detailBody');box.textContent='';say('');
  $('detail').classList.remove('hidden');document.body.classList.add('panel-open');
  box.append(el('p','muted','Loading'));
  let d;try{d=await jsonOrError(await api('GET',MODE+'/'+encodeURIComponent(id)))}catch(e){box.textContent='';box.append(el('p','warn','Could not open it: '+e.message));return}
  box.textContent='';
  $('detailTitle').textContent=d.name||'Untitled';
  const head=el('div','detail-head');
  const refLine=no(d.number);
  if(refLine)head.append(el('p','muted ref-line',refLine));
  // Status
  const st=el('label','inline','Status ');
  if(MODE==='applications'||['Submitted','Processed'].includes(d.status)){
    const sel=el('select');for(const s of MODE==='applications'?STATUSES:['Submitted','Processed']){const o=el('option','',s);if(s===d.status)o.selected=true;sel.append(o)}
    sel.onchange=async()=>{try{const u=await jsonOrError(await api('PUT',MODE+'/'+id,{status:sel.value}));patch(u);say('Status saved')}catch(e){say(e.message,true)}};st.append(sel);
  }else st.append(el('span','tag '+statusClass(d.status),d.status));
  head.append(st);
  // Actions
  const act=el('div','detail-actions');
  if(d.status!=='Link sent'&&d.status!=='Expired'&&d.status!=='Revoked')btn(act,'Download PDF',()=>{location.href=CFG.pdfUrl+'&kind='+(MODE==='applications'?'application':'onboarding')+'&id='+encodeURIComponent(id)+'&dl=1'},'');
  if(MODE==='applications')btn(act,'Send onboarding link',()=>openInvite({name:d.name,email:d.email,application:d.id}));
  if(MODE==='onboarding'&&(d.status==='Link sent'||d.status==='Expired')){
    if(d.link){
      btn(act,'Open form to fill',()=>window.open(d.link,'_blank','noopener'),'');
      btn(act,'Copy link',()=>copy(d.link));
    }
    btn(act,d.emailedAt?'Email the link again':'Email the link',()=>emailLink(d));
    if(d.status==='Expired')btn(act,'Extend 14 days',()=>linkAction(id,'extend','Link extended'));
    btn(act,'Cancel link',async()=>{if(await askConfirm('Cancel this onboarding link?','It will stop working straight away.','Cancel link'))linkAction(id,'revoke','Link cancelled')},'danger');
  }
  btn(act,'Delete',async()=>{if(!await askConfirm('Delete '+(d.name||'this')+'?','It moves to the WordPress trash, where an administrator can restore it for 30 days.','Delete'))return;try{await jsonOrError(await api('DELETE',MODE+'/'+id));items=items.filter(x=>x.id!==id);draw();closeDetail();say('Deleted')}catch(e){say(e.message,true)}},'danger');
  head.append(act);box.append(head);
  if(MODE==='onboarding'&&(d.status==='Link sent'||d.status==='Expired')){
    const info=el('div','linkbox');
    info.append(el('p','',d.status==='Expired'?'This link has expired. Extend it or email it again (emailing also extends it).':'Waiting for '+(d.name||'the employee')+' to fill in the form. The link expires '+day(d.expires)+'.'));
    if(d.link){const inp=el('input');inp.type='text';inp.readOnly=true;inp.value=d.link;inp.onclick=()=>inp.select();info.append(inp)}
    if(d.emailedAt)info.append(el('p','muted','Emailed to '+(d.email||'')+' on '+when(d.emailedAt)));
    box.append(info);
  }
  if(d.secretError)box.append(el('p','warn',d.secretError));
  // Answers
  for(const sec of d.sections||[]){
    box.append(el('h3','',sec.title));const dl=el('dl');
    for(const r of sec.rows){
      dl.append(el('dt','',r.label));const dd=el('dd');
      if(r.file){const b=btn(dd,'Open '+(r.mime==='application/pdf'?'PDF':'photo'),()=>openFile(id,r.file));dd.append(' ',el('span','muted',r.value))}
      else if(r.secret){const v=el('span','secret','•'.repeat(Math.min(12,String(r.value).length)));dd.append(v,' ');const s=btn(dd,'Show',()=>{const shown=s.textContent==='Hide';v.textContent=shown?'•'.repeat(Math.min(12,String(r.value).length)):r.value;s.textContent=shown?'Show':'Hide'});s.classList.add('small')}
      else if(r.check)dd.append(el('span','ok','✓ Confirmed'));
      else dd.textContent=r.value;
      dl.append(dd);
    }
    box.append(dl);
  }
  if(d.signature){box.append(el('h3','','Signature'));const s=el('div','sigbox');
    if(d.signature.file){const img=el('img');img.alt='Signature';s.append(img);fileUrl(id,'signature').then(u=>{if(u)img.src=u})}
    else s.append(el('div','sigtext',d.signature.text));box.append(s)}
  // Notes
  box.append(el('h3','','Office notes'));const notes=el('textarea');notes.value=d.notes||'';notes.placeholder='Only office staff can see these notes';notes.setAttribute('aria-label','Office notes');
  notes.onchange=async()=>{try{patch(await jsonOrError(await api('PUT',MODE+'/'+id,{notes:notes.value})));say('Notes saved')}catch(e){say(e.message,true)}};box.append(notes);
}
function patch(u){const i=items.findIndex(x=>x.id===u.id);if(i>=0)items[i]=Object.assign(items[i],u);else items.unshift(u);draw()}
function closeDetail(){$('detail').classList.add('hidden');document.body.classList.remove('panel-open');openId=null}
async function fileUrl(id,key){try{const r=await api('GET','onboarding/'+encodeURIComponent(id)+'/file/'+key);if(!r.ok)return '';return URL.createObjectURL(await r.blob())}catch(e){return ''}}
async function openFile(id,key){const w=window.open('','_blank');const u=await fileUrl(id,key);if(!u){if(w)w.close();say('The file could not be opened.',true);return}if(w)w.location=u;else location.href=u}
async function copy(text){try{await navigator.clipboard.writeText(text);say('Link copied')}catch(e){await askText('Copy this link','Select the link, then copy it.',text,'Done')}}
async function linkAction(id,act,done){try{const u=await jsonOrError(await api('POST','onboarding/'+id+'/'+act,{}));patch(u);await openItem(id);say(done)}catch(e){say(e.message,true)}}
async function emailLink(d){
  const to=await askText('Email the onboarding link','Where should the link be sent?',d.email||'');if(to===null)return;
  try{const u=await jsonOrError(await api('POST','onboarding/'+d.id+'/email',{email:to.trim()}));patch(u);await openItem(d.id);say('Link emailed to '+to.trim())}catch(e){say(e.message,true)}
}

/* ---------- New onboarding link ---------- */
let inviteFrom='',applicationOptions=[];
function navUrl(key){
  for(const g of CFG.nav||[]){
    const items=Array.isArray(g.items)?g.items:(g.key?[g]:[]);
    const hit=items.find(n=>n.key===key);if(hit)return hit.url;
  }
  return '';
}
function inviteMethod(){const c=document.querySelector('input[name=invMethod]:checked');return (c&&c.value)==='office'?'office':'email'}
function syncInviteMethod(){
  const office=inviteMethod()==='office';
  const emailOpts=$('invEmailOpts'),officeOpts=$('invOfficeOpts'),note=$('invMethodNote'),b=$('invCreate');
  if(emailOpts)emailOpts.classList.toggle('hidden',office);
  if(officeOpts)officeOpts.classList.toggle('hidden',!office);
  if(note)note.textContent=office?'Office staff will open and complete the onboarding form for this employee.':'A private link will be emailed so the employee can complete onboarding themselves.';
  if(b)b.textContent=office?'Create and open form':($('invSend')&&$('invSend').checked?'Create and email link':'Create link');
}
function syncInviteCreateLabel(){syncInviteMethod()}
function fillAppSelect(selected){
  const sel=$('invFromApp');if(!sel)return;
  const keep=selected||'';
  sel.textContent='';
  const blank=el('option','','New person (enter details below)');blank.value='';sel.append(blank);
  const preferred=['Hired','Interview','Contacted','New'],rest=['Not suitable'];
  const rank=s=>{const i=preferred.indexOf(s);return i>=0?i:(rest.includes(s)?90:50)};
  const rows=[...applicationOptions].sort((a,b)=>{
    const rd=rank(a.status)-rank(b.status);if(rd)return rd;
    return (b.submitted||b.created||0)-(a.submitted||a.created||0);
  }).filter(a=>a.status!=='Not suitable');
  for(const a of rows){
    const label=[no(a.number),a.name||'No name',a.email?('— '+a.email):'',a.status?('('+a.status+')'):''].filter(Boolean).join(' ');
    const o=el('option','',label);o.value=a.id;if(keep&&keep===a.id)o.selected=true;sel.append(o);
  }
  if(keep&&![...sel.options].some(o=>o.value===keep)){
    const missing=applicationOptions.find(a=>a.id===keep);
    if(missing){const o=el('option','',[no(missing.number),missing.name||'No name','(selected)'].filter(Boolean).join(' '));o.value=missing.id;o.selected=true;sel.append(o)}
  }
}
async function loadApplicationOptions(){
  try{applicationOptions=await jsonOrError(await api('GET','applications'))}catch(e){applicationOptions=[]}
}
function applySelectedApplication(){
  const id=($('invFromApp')&&$('invFromApp').value)||'';
  inviteFrom=id||'';
  if(!id)return;
  const a=applicationOptions.find(x=>x.id===id);if(!a)return;
  $('invName').value=a.name||'';
  $('invEmail').value=a.email||'';
  if(a.position)$('invPosition').value=a.position;
  $('invSend').checked=true;syncInviteCreateLabel();
  const hint=$('invFromHint');
  if(hint)hint.textContent='Selected '+((no(a.number)+' '+(a.name||'')).trim())+'. Creating the link will mark this application as Hired and can email the onboarding form to them.';
}
async function openInvite(pre){
  pre=pre||{};inviteFrom=pre.application||'';
  if(MODE!=='onboarding'){
    const url=navUrl('onboarding');
    if(!url){say('Onboarding is not available for this account.',true);return}
    location.href=url+'#invite='+encodeURIComponent(JSON.stringify({name:pre.name||'',email:pre.email||'',position:pre.position||'',application:pre.application||'',method:pre.method||''}));
    return;
  }
  $('invName').value=pre.name||'';$('invEmail').value=pre.email||'';$('invPosition').value=pre.position||'';
  $('invDays').value='14';if($('invDaysOffice'))$('invDaysOffice').value='14';
  $('invSend').checked=true;$('invMessage').value='';
  const method=pre.method==='office'?'office':'email';
  document.querySelectorAll('input[name=invMethod]').forEach(r=>{r.checked=r.value===method});
  $('invResult').hidden=true;$('invForm').hidden=false;$('inviteMsg').textContent='';$('inviteMsg').className='form-msg';
  syncInviteMethod();
  $('invite').classList.remove('hidden');document.body.classList.add('panel-open');
  const hint=$('invFromHint');if(hint)hint.textContent='Choose an applicant to fill name and email, or leave this as “New person”.';
  fillAppSelect(inviteFrom);
  setTimeout(()=>(inviteFrom?$('invEmail'):$('invFromApp')).focus(),50);
  await loadApplicationOptions();
  fillAppSelect(inviteFrom||pre.application||'');
  if(inviteFrom)applySelectedApplication();
}
function closeInvite(){$('invite').classList.add('hidden');document.body.classList.remove('panel-open')}
async function createInvite(e){
  e.preventDefault();const m=$('inviteMsg');
  inviteFrom=($('invFromApp')&&$('invFromApp').value)||inviteFrom||'';
  const office=inviteMethod()==='office';
  const daysEl=office?$('invDaysOffice'):$('invDays');
  const body={
    name:$('invName').value.trim(),
    email:$('invEmail').value.trim(),
    position:$('invPosition').value.trim(),
    days:parseInt((daysEl&&daysEl.value)||'14',10),
    send:!office&&$('invSend').checked,
    message:office?'':$('invMessage').value,
    application:inviteFrom
  };
  if(!body.name){m.textContent='Add the new employee’s name.';m.className='form-msg warn';return}
  if(!office&&body.send&&!body.email){m.textContent='Add an email address, or untick “Email the link now”.';m.className='form-msg warn';return}
  if(office&&!body.email){/* email optional when office fills */}
  const b=$('invCreate');b.disabled=true;m.textContent=office?'Creating the form…':(body.send?'Creating the link and sending the email':'Creating the link');m.className='form-msg';
  try{
    const u=await jsonOrError(await api('POST','onboarding',body));items.unshift(u);draw();
    if(inviteFrom){const ai=applicationOptions.findIndex(x=>x.id===inviteFrom);if(ai>=0)applicationOptions[ai].status='Hired'}
    $('invForm').hidden=true;$('invResult').hidden=false;$('invLink').value=u.link||'';
    const openBtn=$('invOpenForm');
    if(openBtn){openBtn.onclick=()=>{if(u.link)window.open(u.link,'_blank','noopener')};openBtn.hidden=!u.link}
    if(office){
      $('invDone').textContent='Form ready for '+(u.name||'this employee')+'. It will open so office staff can fill it now.';
      $('invDone').className='form-msg';
      if(u.link)window.open(u.link,'_blank','noopener');
    }else{
      $('invDone').textContent=u.emailError?('The link was created, but the email could not be sent: '+u.emailError+' Copy the link and send it yourself.'):(u.emailedAt?'The onboarding link was emailed to '+u.email+'. You can also copy it below, or open the form to fill it in the office.':'Copy the link below and send it to '+u.name+', or open the form to fill it in the office.');
      $('invDone').className=u.emailError?'form-msg warn':'form-msg';
    }
  }catch(err){m.textContent=err.message;m.className='form-msg warn'}finally{b.disabled=false}
}

/* ---------- Start ---------- */
(function init(){
  setupPortal();
  const section=MODE==='applications'?'Applications':'Onboarding';
  const title=MODE==='applications'?'Job applications':'Employee onboarding';
  $('crumbCurrent').textContent=section;
  $('pageTitle').textContent=title;
  document.title=title+' | Staff portal';
  const f=$('filter');for(const s of STATUSES)f.append(el('option','',s));
  $('search').oninput=draw;f.onchange=draw;
  const acts=$('pageActions');
  if(MODE==='applications'){
    $('pageSub').textContent='Applications sent from the public job application form.';
    btn(acts,'Open the public form',()=>window.open(CFG.applyUrl,'_blank'));
    btn(acts,'Copy the form link',()=>copy(CFG.applyUrl),'');
  }else{
    $('pageSub').textContent='Create a private onboarding form for each employee — email them the link, or fill it in the office (same idea as the job application form). Bank and tax details are stored encrypted.';
    btn(acts,'Email onboarding link',()=>openInvite({method:'email'}), '');
    btn(acts,'Fill form for employee',()=>openInvite({method:'office'}),'');
  }
  $('detail').addEventListener('click',e=>{if(e.target.id==='detail')closeDetail()});
  $('invite').addEventListener('click',e=>{if(e.target.id==='invite')closeInvite()});
  document.addEventListener('keydown',e=>{if(e.key==='Escape'){closeDetail();closeInvite()}});
  $('invForm').addEventListener('submit',createInvite);
  if($('invFromApp'))$('invFromApp').addEventListener('change',applySelectedApplication);
  if($('invSend'))$('invSend').addEventListener('change',syncInviteMethod);
  document.querySelectorAll('input[name=invMethod]').forEach(r=>r.addEventListener('change',syncInviteMethod));
  $('invCopy').onclick=()=>copy($('invLink').value);
  syncInviteMethod();
  load().then(()=>{
    const m=location.hash.match(/^#open=([A-Za-z0-9-]{6,64})$/);
    const inv=location.hash.match(/^#invite=(.*)$/);
    history.replaceState(null,'',location.pathname+location.search);
    if(m)openItem(m[1]);
    if(inv&&MODE==='onboarding'){try{openInvite(JSON.parse(decodeURIComponent(inv[1])))}catch(e){}}
  });
})();

</script></body></html>
