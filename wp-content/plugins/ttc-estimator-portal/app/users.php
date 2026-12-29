<?php exit; // Served only through the logged-in staff portal. ?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"/><meta content="width=device-width,initial-scale=1" name="viewport"/><meta name="robots" content="noindex,nofollow"/><meta name="theme-color" content="#143526"/>
<link rel="icon" href="%%ASSET_GFICON%%"/><title>Staff users</title><link rel="preconnect" href="https://fonts.googleapis.com"/><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/><link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet"/><link rel="stylesheet" href="%%ASSET_PORTALCSS%%"/><!--TTC_CONFIG--><style>
.wrap.page-shell{max-width:1430px;margin:28px auto;padding:0 20px 40px}
.access-note{font-size:13px;color:var(--gf-muted);margin:8px 0 0;max-width:62ch}
.form-grid label{display:block;font-weight:600;margin:14px 0 5px;font-size:14px}
.form-grid input,.form-grid select{width:100%}
.form-actions{display:flex;gap:8px;margin-top:18px;flex-wrap:wrap}
.form-msg{font-size:14px;color:var(--gf-muted);margin:10px 0 0}
.form-msg.warn{color:var(--gf-danger);font-weight:600}
.check{display:flex!important;gap:8px;align-items:center;font-weight:500!important}
.check input{width:auto}
@media(max-width:650px){.wrap.page-shell{margin:0;padding:56px 12px 28px}.form-actions button{flex:1 1 auto}}
</style></head><body>
<button type="button" id="portalMenuBtn" class="portal-menu-btn hidden" aria-controls="portalBar" aria-expanded="false">Menu</button>
<div id="portalScrim" class="portal-scrim" hidden></div>
<aside id="portalBar" class="portal hidden" aria-label="Staff portal"><div class="portal-brand"><img src="%%ASSET_GFLOGO%%" data-asset="gflogo" alt="Green Facility"/></div><div class="portal-in"><nav id="portalNav" aria-label="Tools"></nav><div id="userbar" class="hidden"><span id="userMark" aria-hidden="true"></span><span class="user-meta"><span id="userName"></span><span id="userRole"></span></span><a id="logoutLink" href="#">Sign out</a></div></div></aside>
<div class="wrap page-shell">
<header class="page-head"><div class="titles"><nav class="crumb" aria-label="Breadcrumb"><span class="crumb-root">Admin</span><span class="crumb-sep" aria-hidden="true">/</span><span class="crumb-current">Staff users</span></nav><h1>Staff users</h1><p class="page-sub">Admins create Field Staff logins, set passwords, and control access. Field Staff fill the estimator and see only their own forms. Admins see everyone’s work, reports, and hiring.</p></div><div class="page-actions" id="pageActions"></div></header>
<section class="tools-panel surface" aria-label="Search staff">
<div class="tools"><input type="search" id="search" placeholder="Search by name, username or email" aria-label="Search"/><select id="filter" aria-label="Filter by access"><option value="">All access</option><option value="estimator">Field Staff</option><option value="office">Admin</option><option value="disabled">Disabled</option></select><span id="count"></span></div>
</section>
<section class="list-panel surface" aria-label="Staff list">
<p id="status" class="status" role="status" hidden></p>
<table class="data-table" id="staffTable">
<thead><tr><th scope="col">Name</th><th scope="col">Username</th><th scope="col">Email</th><th scope="col">Saved jobs</th><th scope="col">Data access</th><th scope="col">Role</th></tr></thead>
<tbody id="list"></tbody>
</table>
</section>
</div>
<div id="editor" class="overlay hidden" role="dialog" aria-modal="true" aria-labelledby="editorTitle"><div class="box"><div class="box-head"><h2 id="editorTitle">New staff login</h2><button type="button" class="secondary" onclick="closeEditor()">Close</button></div>
<form id="staffForm" class="form-grid" novalidate="">
<label for="fName">Display name</label><input id="fName" type="text" autocomplete="off" required/>
<label for="fUsername">Username</label><input id="fUsername" type="text" autocomplete="off" autocapitalize="off" spellcheck="false" required/>
<label for="fEmail">Email</label><input id="fEmail" type="email" autocomplete="off" required/>
<label for="fAccess">Access</label><select id="fAccess"><option value="estimator">Field Staff — fills the estimator, own forms only</option><option value="office">Admin — sees all jobs, reports, hiring, and can manage staff</option></select>
<p class="access-note" id="accessNote">Field Staff fill the estimator and cannot open another person’s forms. Admin access is for people who manage the portal and need to see everyone’s data.</p>
<label for="fPassword">Password <span id="passHint">(required)</span></label><input id="fPassword" type="password" autocomplete="new-password"/>
<label class="check hidden" id="disableWrap"><input id="fDisabled" type="checkbox"/> Disable this login</label>
<div class="form-actions"><button id="saveBtn" type="submit">Create login</button><button type="button" class="secondary" onclick="closeEditor()">Cancel</button></div>
<p id="formMsg" class="form-msg" role="status"></p>
</form>
</div></div>
<script>
const CFG=(()=>{try{return JSON.parse(document.getElementById('ttc-config').textContent)}catch(e){return {}}})();
const $=id=>document.getElementById(id);
let nonce=CFG.nonce||'',items=[],editingId=null;
function el(tag,cls,text){const e=document.createElement(tag);if(cls)e.className=cls;if(text!=null)e.textContent=text;return e}
function btn(parent,text,fn,cls){const b=el('button',cls||'secondary',text);b.type='button';b.onclick=fn;parent.append(b);return b}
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
  if(!msg)return;
  if(msg==='Loading'){if(s){s.hidden=false;s.textContent=msg}return}
  showToast(msg,!!warn);
}
function formSay(msg,warn){
  const s=$('formMsg');if(s){s.textContent='';s.className='form-msg'}
  if(!msg||msg==='Saving…'){if(s&&msg){s.textContent=msg;s.className='form-msg'}return}
  showToast(msg==='Saved'?'Save completed':msg,!!warn);
}

async function refreshNonce(){try{const r=await fetch(CFG.nonceUrl,{credentials:'same-origin',cache:'no-store'});if(!r.ok)return false;const j=await r.json();if(j.nonce){nonce=j.nonce;return true}}catch(e){}return false}
async function api(method,path,body,retry){
  if(retry===undefined)retry=true;
  const h={'X-WP-Nonce':nonce};if(body!==undefined)h['Content-Type']='application/json';
  const r=await fetch((CFG.api||'')+'staff'+path,{method,credentials:'same-origin',cache:'no-store',headers:h,body:body!==undefined?JSON.stringify(body):undefined});
  if((r.status===401||r.status===403)&&retry){let j={};try{j=await r.clone().json()}catch(e){}if(['rest_cookie_invalid_nonce','ttc_login'].includes(j.code)&&await refreshNonce())return api(method,path,body,false)}
  return r;
}
async function jsonOrError(r){let j={};try{j=await r.json()}catch(e){}if(!r.ok)throw new Error(j.message||('Error '+r.status));return j}

function setupPortal(){
  const bar=$('portalBar'),nav=$('portalNav'),btn=$('portalMenuBtn'),scrim=$('portalScrim');
  const groups=Array.isArray(CFG.nav)?CFG.nav:[];
  const closeMenu=()=>{if(bar)bar.classList.remove('open');if(scrim){scrim.classList.remove('open');scrim.hidden=true}if(btn)btn.setAttribute('aria-expanded','false')};
  const openMenu=()=>{if(bar)bar.classList.add('open');if(scrim){scrim.classList.add('open');scrim.hidden=false}if(btn)btn.setAttribute('aria-expanded','true')};
  const chevron=()=>{const s=document.createElementNS('http://www.w3.org/2000/svg','svg');s.setAttribute('viewBox','0 0 24 24');s.setAttribute('aria-hidden','true');s.classList.add('portal-chevron');const p=document.createElementNS('http://www.w3.org/2000/svg','path');p.setAttribute('fill','currentColor');p.setAttribute('d','M7.41 8.59 12 13.17l4.59-4.58L18 10l-6 6-6-6z');s.appendChild(p);return s};
  const foldable={estimator:{all:'All estimator',neu:'New Estimator'},report:{all:'All reports',neu:'New report'}};
  if(nav){
    nav.textContent='';
    for(const g of groups){
      const list=Array.isArray(g.items)?g.items:(g.key?[g]:[]);
      if(!list.length)continue;
      const wrap=el('div','portal-group');
      if(g.label)wrap.append(el('span','portal-group-label',g.label));
      for(const n of list){
        const here=n.key==='users';
        if(foldable[n.key]){
          const item=el('div','portal-item');
          const tog=el('button','portal-link portal-toggle');tog.type='button';
          tog.setAttribute('aria-expanded','false');
          tog.append(el('span','',n.label),chevron());
          tog.onclick=e=>{e.preventDefault();const next=!item.classList.contains('is-open');item.classList.toggle('is-open',next);tog.setAttribute('aria-expanded',String(next))};
          item.append(tog);
          const sub=el('div','portal-sub');
          const all=el('a','portal-link',foldable[n.key].all);all.href=n.url+'#list';all.onclick=e=>{e.preventDefault();closeMenu();location.href=n.url+'#list'};
          const neu=el('a','portal-link',foldable[n.key].neu);neu.href=n.url+'#new';neu.onclick=e=>{e.preventDefault();closeMenu();location.href=n.url+'#new'};
          sub.append(all,neu);item.append(sub);wrap.append(item);
        }else{
          const a=el('a',here?'on':'',n.label);a.href=n.url;
          if(here)a.setAttribute('aria-current','page');
          else a.onclick=e=>{e.preventDefault();closeMenu();location.href=n.url};
          wrap.append(a);
        }
      }
      nav.append(wrap);
    }
  }
  if(btn)btn.onclick=()=>{bar&&bar.classList.contains('open')?closeMenu():openMenu()};
  if(scrim)scrim.onclick=closeMenu;
  $('userName').textContent=CFG.userName||'';
  const mark=$('userMark');if(mark){const p=String(CFG.userName||'').trim().split(/\s+/).filter(Boolean);mark.textContent=(p.length>1?p[0][0]+p[p.length-1][0]:(p[0]||'').slice(0,2)).toUpperCase()}
  const rl=$('userRole');if(CFG.roleLabel)rl.textContent=CFG.roleLabel;else rl.remove();
  $('logoutLink').href=CFG.logoutUrl||'#';$('userbar').classList.remove('hidden');
  if(bar){bar.classList.remove('hidden');document.body.classList.add('has-portal')}
  if(btn)btn.classList.remove('hidden');
}

async function load(){
  say('Loading');
  try{items=await jsonOrError(await api('GET',''));say('');draw()}catch(e){say('Could not load staff: '+e.message,true)}
}
function draw(){
  const q=($('search').value||'').trim().toLowerCase(),f=$('filter').value,tb=$('list');tb.textContent='';
  let rows=items.slice();
  if(f==='disabled')rows=rows.filter(x=>x.disabled);
  else if(f)rows=rows.filter(x=>x.access===f&&!x.disabled);
  if(q)rows=rows.filter(x=>[x.name,x.username,x.email,x.accessLabel].join(' ').toLowerCase().includes(q));
  $('count').textContent=rows.length+' of '+items.length;
  if(!rows.length){
    const tr=el('tr','empty-row');const td=el('td','',items.length?'Nothing matches.':'No staff logins yet. Create a Field Staff or Admin login.');
    td.colSpan=6;tr.append(td);tb.append(tr);return;
  }
  for(const u of rows){
    const tr=el('tr','is-clickable');tr.tabIndex=0;
    tr.append(el('td','name',u.name||u.username||'—'));
    tr.append(el('td','muted',u.username||'—'));
    tr.append(el('td','muted',u.email||'—'));
    tr.append(el('td','muted',String(u.jobs||0)));
    tr.append(el('td','muted',u.ownDataOnly?'Own data only':'Sees all jobs'));
    const role=el('td');
    role.append(el('span','tag '+(u.disabled?'red':(u.access==='office'||u.access==='admin'?'green':'blue')),u.disabled?'Disabled':(u.accessLabel||'—')));
    tr.append(role);
    tr.onclick=()=>openEditor(u);
    tr.onkeydown=e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();openEditor(u)}};
    tb.append(tr);
  }
}

function openEditor(u){
  editingId=u?u.id:null;
  $('editorTitle').textContent=u?'Edit staff login':'New staff login';
  $('saveBtn').textContent=u?'Save changes':'Create login';
  $('passHint').textContent=u?'(leave blank to keep current)':'(required)';
  $('fName').value=u?u.name:'';
  $('fUsername').value=u?u.username:'';
  $('fUsername').disabled=!!u;
  $('fEmail').value=u?u.email:'';
  $('fAccess').value=u&&u.access==='office'?'office':'estimator';
  $('fPassword').value='';
  $('fDisabled').checked=!!(u&&u.disabled);
  $('disableWrap').classList.toggle('hidden',!u||u.id===CFG.userId);
  formSay('');
  $('editor').classList.remove('hidden');
  document.body.classList.add('panel-open');
  $('fName').focus();
}
function closeEditor(){
  $('editor').classList.add('hidden');
  document.body.classList.remove('panel-open');
  editingId=null;
}
async function saveStaff(e){
  e.preventDefault();
  const body={
    name:$('fName').value.trim(),
    email:$('fEmail').value.trim(),
    access:$('fAccess').value,
  };
  const pwd=$('fPassword').value;
  if(pwd)body.password=pwd;
  const b=$('saveBtn');b.disabled=true;formSay('Saving…');
  try{
    let u;
    if(editingId){
      body.disabled=$('fDisabled').checked;
      u=await jsonOrError(await api('PUT','/'+editingId,body));
      items=items.map(x=>x.id===u.id?u:x);
      formSay('Saved');
    }else{
      body.username=$('fUsername').value.trim();
      body.password=pwd;
      u=await jsonOrError(await api('POST','',body));
      items.push(u);
      formSay('Login created');
      closeEditor();
    }
    draw();
  }catch(err){formSay(err.message,true)}
  finally{b.disabled=false}
}

(function init(){
  if(!CFG.canManageStaff){location.href=CFG.loginUrl||'/';return}
  setupPortal();
  btn($('pageActions'),'New staff login',()=>openEditor(null),'');
  $('search').oninput=draw;$('filter').onchange=draw;
  $('staffForm').onsubmit=saveStaff;
  $('editor').addEventListener('click',e=>{if(e.target.id==='editor')closeEditor()});
  document.addEventListener('keydown',e=>{if(e.key==='Escape')closeEditor()});
  load();
})();
</script>
</body></html>
