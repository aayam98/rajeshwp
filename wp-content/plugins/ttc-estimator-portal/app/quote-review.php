<?php exit; // Served only through the logged-in staff portal. ?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"/><meta content="width=device-width,initial-scale=1" name="viewport"/><meta name="robots" content="noindex,nofollow"/><meta name="theme-color" content="#DD1F42"/>
<link rel="icon" href="%%ASSET_ICON%%"/><title>Quotation Requests | Staff portal</title><link rel="preconnect" href="https://fonts.googleapis.com"/><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/><link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet"/><link rel="stylesheet" href="%%ASSET_PORTALCSS%%"/><!--TTC_CONFIG--><style>
.wrap.page-shell{max-width:var(--tc-page);margin:28px auto;padding:0 20px 40px}
#pageActions button{margin:0}
#detailBody textarea{width:100%;min-height:90px}
.cell-ref,.ref-line{color:var(--tc-muted);font-weight:500;font-variant-numeric:tabular-nums;font-size:12px}
.ref-line{margin:0 0 8px}
@media(max-width:650px){
  .wrap.page-shell{margin:0;padding:56px 12px 28px}
  .form-actions button{flex:1 1 auto}
}
</style></head><body>
<button type="button" id="portalMenuBtn" class="portal-menu-btn hidden" aria-controls="portalBar" aria-expanded="false">Menu</button>
<div id="portalScrim" class="portal-scrim" hidden></div>
<aside id="portalBar" class="portal hidden" aria-label="Staff portal"><div class="portal-brand"><img src="%%ASSET_LOGO%%" data-asset="logo" alt="Theatre Compliance"/></div><div class="portal-in"><nav id="portalNav" aria-label="Tools"></nav><div id="userbar" class="hidden"><span id="userName"></span><span id="userRole"></span><a id="logoutLink" href="#">Sign out</a></div></div></aside>
<div class="wrap page-shell">
<header class="page-head"><div class="titles"><nav class="crumb" aria-label="Breadcrumb"><span class="crumb-root">Estimator</span><span class="crumb-sep" aria-hidden="true">/</span><span class="crumb-current">Quotation Requests</span></nav><h1>Quotation Requests</h1><p class="page-sub">Requests sent from the public "Request a Quotation" form.</p></div><div class="page-actions" id="pageActions"></div></header>
<section class="tools-panel surface" aria-label="Search list">
<div class="tools"><input type="search" id="search" placeholder="Search by organisation, contact, suburb or reference" aria-label="Search"/><select id="filter" aria-label="Filter by status"><option value="">All statuses</option></select><span id="count"></span></div>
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
<script>
/* Quotation requests (all portal staff with Estimator access). */
const CFG=(()=>{try{return JSON.parse(document.getElementById('ttc-config').textContent)}catch(e){return {}}})();
const $=id=>document.getElementById(id);
let nonce=CFG.nonce||'',items=[],openId=null;
function el(tag,cls,text){const e=document.createElement(tag);if(cls)e.className=cls;if(text!=null)e.textContent=text;return e}
function btn(parent,text,fn,cls){const b=el('button',cls||'secondary',text);b.type='button';b.onclick=fn;parent.append(b);return b}
function no(n){n=parseInt(n,10)||0;return n?('TC-RFQ-'+n):''}
function when(ms){if(!ms)return '';try{return new Date(ms).toLocaleString('en-AU',{day:'numeric',month:'short',year:'numeric',hour:'numeric',minute:'2-digit'})}catch(e){return ''}}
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
  showToast(msg==='Status saved'?'Save completed':msg==='Notes saved'?'Save completed':msg,!!warn);
}
async function refreshNonce(){try{const r=await fetch(CFG.nonceUrl,{credentials:'same-origin',cache:'no-store'});if(!r.ok)return false;const j=await r.json();if(j.nonce){nonce=j.nonce;return true}}catch(e){}return false}
async function api(method,path,body,retry){
  if(retry===undefined)retry=true;
  const h={'X-WP-Nonce':nonce};if(body)h['Content-Type']='application/json';
  const r=await fetch(CFG.quoteApi+(path?'/'+path:''),{method,credentials:'same-origin',cache:'no-store',headers:h,body:body?JSON.stringify(body):undefined});
  if((r.status===401||r.status===403)&&retry){let j={};try{j=await r.clone().json()}catch(e){}if(['rest_cookie_invalid_nonce','ttc_login'].includes(j.code)&&await refreshNonce())return api(method,path,body,false);if(j.code==='ttc_login'||j.code==='rest_cookie_invalid_nonce')say('Your sign-in has expired. Reload the page to sign in again.',true)}
  return r;
}
async function jsonOrError(r){let j={};try{j=await r.json()}catch(e){}if(!r.ok)throw new Error(j.message||('Error '+r.status));return j}

/* ---------- Portal side menu ---------- */
function setupPortal(){
  const bar=$('portalBar'),nav=$('portalNav'),menuBtn=$('portalMenuBtn'),scrim=$('portalScrim');
  const groups=Array.isArray(CFG.nav)?CFG.nav:[];
  const closeMenu=()=>{if(bar)bar.classList.remove('open');if(scrim){scrim.classList.remove('open');scrim.hidden=true}if(menuBtn)menuBtn.setAttribute('aria-expanded','false')};
  const openMenu=()=>{if(bar)bar.classList.add('open');if(scrim){scrim.classList.add('open');scrim.hidden=false}if(menuBtn)menuBtn.setAttribute('aria-expanded','true')};
  const CHEV_SVG='<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round"><polyline points="9 6 15 12 9 18"></polyline></svg>';
  if(nav){
    nav.textContent='';
    for(const g of groups){
      const its=Array.isArray(g.items)?g.items:(g.key?[g]:[]);
      if(!its.length)continue;
      const wrap=el('div','portal-group');
      if(g.label)wrap.append(el('span','portal-group-label',g.label));
      for(const n of its){
        const isCurrent=n.key==='quotes',hasSub=['estimator','report','quotes'].includes(n.key);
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
        if(n.key==='quotes'){
          sub=el('div','portal-sub'+(isCurrent?'':' collapsed'));
          if(!isCurrent)btn(sub,'All requests',()=>leave(n.url),'portal-link');
          if(CFG.quotePublicUrl)btn(sub,'New request',()=>leave(CFG.quotePublicUrl),'portal-link');
          wrap.append(sub);
        }else if(n.key==='estimator'){
          sub=el('div','portal-sub collapsed');
          btn(sub,'All jobs',()=>leave(n.url+'#list'),'portal-link');
          btn(sub,'New job',()=>leave(n.url+'#new'),'portal-link');
          wrap.append(sub);
        }else if(n.key==='report'){
          sub=el('div','portal-sub collapsed');
          btn(sub,'All reports',()=>leave(n.url+'#list'),'portal-link');
          btn(sub,'New report',()=>leave(n.url+'#new'),'portal-link');
          wrap.append(sub);
        }
      }
      nav.append(wrap);
    }
  }
  if(menuBtn)menuBtn.onclick=()=>{bar&&bar.classList.contains('open')?closeMenu():openMenu()};
  if(scrim)scrim.onclick=closeMenu;
  $('userName').textContent=CFG.userName||'';const rl=$('userRole');if(CFG.roleLabel)rl.textContent=CFG.roleLabel;else rl.remove();
  $('logoutLink').href=CFG.logoutUrl||'#';$('userbar').classList.remove('hidden');
  if(bar){bar.classList.remove('hidden');document.body.classList.add('has-portal')}
  if(menuBtn)menuBtn.classList.remove('hidden');
}

/* ---------- List ---------- */
const STATUSES=['New','Contacted','Quoted','Won','Lost'];
function statusClass(s){return {'New':'blue','Contacted':'amber','Quoted':'green','Won':'green','Lost':'grey'}[s]||'grey'}
async function load(){
  say('Loading');
  try{items=await jsonOrError(await api('GET',''));say('');draw()}catch(e){say('Could not load the list: '+e.message,true)}
}
function drawHead(){
  const head=$('listHead');head.textContent='';
  const tr=el('tr');
  for(const c of ['Organisation','Contact','Suburb','Services','Received','Status','Ref']){const th=el('th','',c);th.setAttribute('scope','col');tr.append(th)}
  head.append(tr);
}
function draw(){
  const q=($('search').value||'').trim().toLowerCase(),f=$('filter').value,tb=$('list');tb.textContent='';
  drawHead();
  let rows=items.filter(i=>(!f||i.status===f)&&(!q||[no(i.number),String(i.number),i.name,i.contact,i.suburb,i.status,(i.services||[]).join(' ')].join(' ').toLowerCase().includes(q)));
  $('count').textContent=items.length?(rows.length===items.length?items.length+' in total':rows.length+' of '+items.length):'';
  if(!rows.length){
    const tr=el('tr','empty-row');const td=el('td','',items.length?'Nothing matches.':'No quotation requests yet. Share the public form link to start receiving them.');
    td.colSpan=7;tr.append(td);tb.append(tr);return;
  }
  for(const i of rows){
    const tr=el('tr','is-clickable');tr.tabIndex=0;
    tr.onclick=()=>openItem(i.id);tr.onkeydown=e=>{if(e.key==='Enter'||e.key===' '){e.preventDefault();openItem(i.id)}};
    tr.append(el('td','name',i.name||'No name'));
    tr.append(el('td','muted',i.contact||'—'));
    tr.append(el('td','muted',i.suburb||'—'));
    tr.append(el('td','muted',(i.services||[]).join(', ')||'—'));
    tr.append(el('td','muted',when(i.submitted)||'—'));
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
  let d;try{d=await jsonOrError(await api('GET',encodeURIComponent(id)))}catch(e){box.textContent='';box.append(el('p','warn','Could not open it: '+e.message));return}
  box.textContent='';
  $('detailTitle').textContent=d.name||'Untitled';
  const head=el('div','detail-head');
  const refLine=no(d.number);
  if(refLine)head.append(el('p','muted ref-line',refLine));
  const st=el('label','inline','Status ');
  const sel=el('select');for(const s of STATUSES){const o=el('option','',s);if(s===d.status)o.selected=true;sel.append(o)}
  sel.onchange=async()=>{try{const u=await jsonOrError(await api('PUT',id,{status:sel.value}));patch(u);say('Status saved')}catch(e){say(e.message,true)}};st.append(sel);
  head.append(st);
  const act=el('div','detail-actions');
  btn(act,'Delete',async()=>{if(!await askConfirm('Delete '+(d.name||'this request')+'?','It moves to the WordPress trash, where an administrator can restore it for 30 days.','Delete'))return;try{await jsonOrError(await api('DELETE',id));items=items.filter(x=>x.id!==id);draw();closeDetail();say('Deleted')}catch(e){say(e.message,true)}},'danger');
  head.append(act);box.append(head);
  for(const sec of d.sections||[]){
    box.append(el('h3','',sec.title));const dl=el('dl');
    for(const r of sec.rows){
      dl.append(el('dt','',r.label));const dd=el('dd');
      if(r.file){const b=btn(dd,'Open '+(r.mime==='application/pdf'?'PDF':'photo'),()=>openFile(id,r.file));dd.append(' ',el('span','muted',r.value))}
      else dd.textContent=r.value;
      dl.append(dd);
    }
    box.append(dl);
  }
  box.append(el('h3','','Office notes'));const notes=el('textarea');notes.value=d.notes||'';notes.placeholder='Only office staff can see these notes';notes.setAttribute('aria-label','Office notes');
  notes.onchange=async()=>{try{patch(await jsonOrError(await api('PUT',id,{notes:notes.value})));say('Notes saved')}catch(e){say(e.message,true)}};box.append(notes);
}
function patch(u){const i=items.findIndex(x=>x.id===u.id);if(i>=0)items[i]=Object.assign(items[i],u);else items.unshift(u);draw()}
function closeDetail(){$('detail').classList.add('hidden');document.body.classList.remove('panel-open');openId=null}
async function openFile(id,fid){
  const w=window.open('','_blank');
  try{
    const r=await api('GET',encodeURIComponent(id)+'/file/'+encodeURIComponent(fid));
    if(!r.ok)throw new Error();
    const u=URL.createObjectURL(await r.blob());
    if(w)w.location=u;else location.href=u;
  }catch(e){if(w)w.close();say('The file could not be opened.',true)}
}
async function copy(text){try{await navigator.clipboard.writeText(text);say('Link copied')}catch(e){await askText('Copy this link','Select the link, then copy it.',text,'Done')}}

/* ---------- Start ---------- */
(function init(){
  setupPortal();
  document.title='Quotation Requests | Staff portal';
  const f=$('filter');for(const s of STATUSES)f.append(el('option','',s));
  $('search').oninput=draw;f.onchange=draw;
  const acts=$('pageActions');
  btn(acts,'New request',()=>{location.href=CFG.quotePublicUrl},'primary');
  btn(acts,'Copy the form link',()=>copy(CFG.quotePublicUrl),'');
  $('detail').addEventListener('click',e=>{if(e.target.id==='detail')closeDetail()});
  document.addEventListener('keydown',e=>{if(e.key==='Escape')closeDetail()});
  load().then(()=>{
    const m=location.hash.match(/^#open=([A-Za-z0-9-]{6,64})$/);
    history.replaceState(null,'',location.pathname+location.search);
    if(m)openItem(m[1]);
  });
})();
</script></body></html>
