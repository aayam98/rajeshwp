<?php exit; // Served only through the logged-in staff portal. ?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"/><meta content="width=device-width,initial-scale=1" name="viewport"/><meta name="robots" content="noindex,nofollow"/><meta name="theme-color" content="#143526"/>
<link rel="icon" href="%%ASSET_GFICON%%"/><title>Google Calendar</title><link rel="preconnect" href="https://fonts.googleapis.com"/><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/><link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet"/><link rel="stylesheet" href="%%ASSET_PORTALCSS%%"/><!--TTC_CONFIG--><style>
.wrap.page-shell{max-width:1100px;margin:28px auto;padding:0 20px 40px}
.cal-top{display:flex;justify-content:space-between;gap:12px 20px;align-items:flex-end;flex-wrap:wrap}
#calBoard{padding:20px 24px 18px;overflow:visible}
.cal-head{display:flex;align-items:center;gap:12px 16px;margin:2px 0 14px;flex-wrap:wrap}
.cal-head h2{margin:0;font-size:22px;font-weight:400;color:#3c4043;letter-spacing:0}
.cal-nav{display:flex;align-items:center;gap:8px}
.cal-today,.cal-icon{appearance:none;background:#fff;border:1px solid #dadce0;color:#3c4043;cursor:pointer;font:500 14px/1 var(--font-ui)}
.cal-today{height:36px;padding:0 16px;border-radius:4px}
.cal-today:hover,.cal-icon:hover{background:#f1f3f4}
.cal-icon{width:36px;height:36px;border-radius:50%;font-size:20px;display:grid;place-items:center}
.cal-grid{display:grid;grid-template-columns:repeat(7,minmax(0,1fr));border-top:1px solid #dadce0;border-left:1px solid #dadce0}
.cal-dow{text-align:center;font-size:11px;font-weight:500;letter-spacing:.04em;text-transform:uppercase;color:#70757a;padding:8px 0;border-right:1px solid #dadce0;border-bottom:1px solid #dadce0}
.cal-day{min-height:104px;background:#fff;border-right:1px solid #dadce0;border-bottom:1px solid #dadce0;padding:2px 0 4px;display:flex;flex-direction:column;gap:1px;min-width:0}
.cal-day.out{background:#fff}
.cal-day.out .cal-num{color:#70757a}
.cal-num{width:24px;height:24px;margin:2px auto 2px;border-radius:50%;display:grid;place-items:center;font-size:12px;font-weight:500;color:#3c4043}
.cal-day.today .cal-num{background:#143526;color:#fff}
.cal-slot{appearance:none;border:0;border-radius:4px;background:#0b8043;color:#fff;font:500 12px/20px var(--font-ui);text-align:left;padding:0 6px;margin:0 4px;cursor:pointer;width:calc(100% - 8px);overflow:hidden;text-overflow:ellipsis;white-space:nowrap}
.cal-slot:hover{background:#0a6e39}
.cal-slot.on{background:#143526;box-shadow:inset 0 0 0 1px #143526}
.gpop{position:fixed;z-index:80;width:min(360px,calc(100vw - 24px));background:#fff;border-radius:8px;box-shadow:0 8px 10px 1px rgba(0,0,0,.14),0 3px 14px 2px rgba(0,0,0,.12),0 5px 5px -3px rgba(0,0,0,.2);padding:16px 16px 14px;color:#3c4043}
.gpop-x{position:absolute;top:8px;right:8px;width:40px;height:40px;border:0;border-radius:50%;background:transparent;color:#5f6368;font-size:22px;line-height:1;cursor:pointer}
.gpop-x:hover{background:#f1f3f4}
.gpop-title{display:flex;align-items:flex-start;gap:12px;margin:8px 36px 14px 0}
.gpop-swatch{width:14px;height:14px;border-radius:3px;background:#0b8043;flex:0 0 14px;margin-top:6px}
.gpop-title h3{margin:0;font-size:22px;font-weight:400;line-height:1.3;color:#3c4043}
.gpop-row{display:grid;grid-template-columns:24px 1fr;gap:12px;align-items:start;margin:0 8px 12px 0;font-size:14px;line-height:1.4}
.gpop-row svg{width:20px;height:20px;margin-top:1px;fill:#5f6368}
.gpop-row strong{display:block;font-weight:400}
.gpop-row span{display:block;color:#3c4043}
.gpop-meet{display:inline-flex;align-items:center;gap:8px;margin:4px 0 0 36px;color:#1a73e8;font-weight:500;text-decoration:none}
.gpop-meet svg{width:20px;height:20px;fill:#1a73e8}
.gpop-meet:hover{text-decoration:underline}
.gpop-url{display:block;margin:2px 0 0 36px;color:#5f6368;font-size:12px;word-break:break-all}
#calNote{margin:0 0 0 auto;font-size:13px;text-align:right;line-height:1.35}
[hidden]{display:none !important}
.form-grid label{display:block;font-weight:600;margin:14px 0 5px;font-size:14px}
.form-grid input{width:100%}
.form-actions{display:flex;gap:8px;margin-top:18px;flex-wrap:wrap}
.list-panel.surface.cal-card{padding:28px 32px 26px;margin-bottom:20px;overflow:hidden}
.cal-status{margin:0 0 8px;font-weight:700;color:var(--gf-forest)}
.cal-status.warn{color:var(--gf-danger)}
.redirect{font-family:ui-monospace,SFMono-Regular,Menlo,monospace;font-size:13px;word-break:break-all}
.cal-steps{margin:0 0 16px;padding-left:1.2em;color:var(--gf-ink);line-height:1.55}
.cal-steps a{color:var(--gf-forest);font-weight:700}
@media(max-width:650px){.wrap.page-shell{margin:0;padding:56px 16px 32px}#calBoard,.list-panel.surface.cal-card{padding:20px 18px 18px}#calNote{margin:0;flex-basis:100%;text-align:left}.form-actions button{flex:1 1 auto}}
</style></head><body>
<button type="button" id="portalMenuBtn" class="portal-menu-btn hidden" aria-controls="portalBar" aria-expanded="false">Menu</button>
<div id="portalScrim" class="portal-scrim" hidden></div>
<aside id="portalBar" class="portal hidden" aria-label="Staff portal"><div class="portal-brand"><img src="%%ASSET_GFLOGO%%" data-asset="gflogo" alt="Green Facility"/></div><div class="portal-in"><nav id="portalNav" aria-label="Tools"></nav><div id="userbar" class="hidden"><span id="userMark" aria-hidden="true"></span><span class="user-meta"><span id="userName"></span><span id="userRole"></span></span><a id="logoutLink" href="#">Sign out</a></div></div></aside>
<div class="wrap page-shell">
<div id="calView">
<header class="page-head"><div class="titles cal-top"><div><nav class="crumb" aria-label="Breadcrumb"><span class="crumb-root">Work</span><span class="crumb-sep" aria-hidden="true">/</span><span class="crumb-current">Google Calendar</span></nav><h1>Google Calendar</h1><p class="page-sub">Meetings booked from an estimator appear here when you are invited, or when you booked them.</p></div><p class="page-actions" id="connectLink" hidden><a href="?connect=1">Connection settings</a></p></div></header>
<section id="calBoard" class="list-panel surface cal-card" aria-label="Month calendar">
<div class="cal-head"><div class="cal-nav"><button type="button" class="cal-today" id="calToday">Today</button><button type="button" class="cal-icon" id="calPrev" aria-label="Previous month">‹</button><button type="button" class="cal-icon" id="calNext" aria-label="Next month">›</button></div><h2 id="calTitle">Calendar</h2><p id="calNote" class="muted" role="status"></p></div>
<div id="calGrid" class="cal-grid"></div>
</section>
</div>
<div id="connectView" hidden>
<header class="page-head"><div class="titles"><nav class="crumb" aria-label="Breadcrumb"><a class="crumb-root" href="?">Google Calendar</a><span class="crumb-sep" aria-hidden="true">/</span><span class="crumb-current">Connection</span></nav><h1>Calendar connection</h1><p class="page-sub">Admins connect the company Google account here. This page is not in the menu. Field Staff only see their own meetings.</p></div></header>
<section class="list-panel surface cal-card" aria-labelledby="calStatus">
<p id="calStatus" class="cal-status" role="status">Checking the connection…</p>
<p id="calDetail" class="muted"></p>
</section>
<section class="list-panel surface cal-card" aria-label="Google Calendar connection">
<ol class="cal-steps">
<li>Open <a href="https://console.cloud.google.com/apis/credentials" target="_blank" rel="noopener">Google Cloud → APIs &amp; Services → Credentials</a>.</li>
<li>Turn on the Google Calendar API for the project, and set up the OAuth consent screen if Google asks.</li>
<li>Choose Create credentials → OAuth client ID → Web application.</li>
<li>Paste the redirect URI below into Authorised redirect URIs.</li>
<li>Copy the Client ID and Client secret into this form, then save and connect.</li>
</ol>
<form id="calForm" class="form-grid" novalidate="">
<label for="redirectUri">Redirect URI</label>
<input id="redirectUri" class="redirect" type="text" readonly=""/>
<p class="muted">Add this exact address in the Google Cloud OAuth client as an authorised redirect URI.</p>
<label for="clientId">Client ID</label>
<input id="clientId" type="text" autocomplete="off" spellcheck="false"/>
<label for="clientSecret">Client secret</label>
<input id="clientSecret" type="password" autocomplete="new-password" placeholder="Leave blank to keep the saved secret"/>
<label for="calendarId">Calendar ID</label>
<input id="calendarId" type="text" autocomplete="off" spellcheck="false" placeholder="primary"/>
<div class="form-actions">
<button type="submit">Save credentials</button>
<button type="button" class="secondary" id="connectBtn">Connect Google Calendar</button>
<button type="button" class="secondary" id="disconnectBtn" hidden>Disconnect</button>
</div>
</form>
</section>
</div>
</div>
<div id="calPop" class="gpop" hidden role="dialog" aria-label="Meeting"></div>
<script>
const CFG=(()=>{try{return JSON.parse(document.getElementById('ttc-config').textContent)}catch(e){return {}}})();
const $=id=>document.getElementById(id);
let nonce=CFG.nonce||'',authUrl='',connected=false;
function el(tag,cls,text){const e=document.createElement(tag);if(cls)e.className=cls;if(text!=null)e.textContent=text;return e}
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
async function refreshNonce(){try{const r=await fetch(CFG.nonceUrl,{credentials:'same-origin',cache:'no-store'});if(!r.ok)return false;const j=await r.json();if(j.nonce){nonce=j.nonce;return true}}catch(e){}return false}
async function api(method,path,body,retry){
  if(retry===undefined)retry=true;
  const h={'X-WP-Nonce':nonce};if(body!==undefined)h['Content-Type']='application/json';
  const r=await fetch((CFG.api||'')+path,{method,credentials:'same-origin',cache:'no-store',headers:h,body:body!==undefined?JSON.stringify(body):undefined});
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
        const here=n.key==='schedule';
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
function paint(j){
  connected=!!j.connected;
  authUrl=j.authUrl||'';
  $('redirectUri').value=j.redirectUri||'';
  if(j.clientId)$('clientId').value=j.clientId;
  if(j.calendarId)$('calendarId').value=j.calendarId;
  $('clientSecret').value='';
  $('disconnectBtn').hidden=!connected;
  const status=$('calStatus'),detail=$('calDetail');
  status.classList.toggle('warn',!connected);
  if(connected){
    status.textContent='Connected';
    detail.textContent=j.connectedEmail?('Meet invites are sent from '+j.connectedEmail+'.'):'Meet invites are sent from the connected Google account.';
  }else if(j.hasClient){
    status.textContent='Credentials saved';
    detail.textContent='Connect the Google account that should own the company calendar.';
  }else{
    status.textContent='Not connected';
    detail.textContent='Save the Google client ID and secret, then connect the company account.';
  }
}
async function load(){
  try{paint(await jsonOrError(await api('GET','schedule')))}catch(e){showToast(e.message,true);$('calStatus').textContent='Could not load the connection';$('calStatus').classList.add('warn')}
}
$('calForm').onsubmit=async e=>{
  e.preventDefault();
  const body={clientId:$('clientId').value.trim(),calendarId:$('calendarId').value.trim()||'primary'};
  const secret=$('clientSecret').value.trim();
  if(secret)body.clientSecret=secret;
  try{
    const saved=await jsonOrError(await api('POST','schedule/settings',body));
    authUrl=saved.authUrl||'';
    showToast('Credentials saved');
    await load();
  }catch(err){showToast(err.message,true)}
};
$('connectBtn').onclick=()=>{
  if(!authUrl){showToast('Save the client ID and secret first.',true);return}
  location.href=authUrl;
};
$('disconnectBtn').onclick=async()=>{
  if(!confirm('Disconnect Google Calendar? New estimator saves will keep the meeting details until an Admin connects it again.'))return;
  try{await jsonOrError(await api('POST','schedule/disconnect',{}));showToast('Disconnected');await load()}catch(e){showToast(e.message,true)}
};
let cursor=new Date();cursor.setDate(1);cursor.setHours(0,0,0,0);
let monthEvents=[];
const DOW=['Mon','Tue','Wed','Thu','Fri','Sat','Sun'];
function ymd(d){return d.getFullYear()+'-'+String(d.getMonth()+1).padStart(2,'0')+'-'+String(d.getDate()).padStart(2,'0')}
function parseWhen(s){const d=new Date(s);return Number.isNaN(d.getTime())?null:d}
function clock(d){return d.toLocaleTimeString('en-AU',{hour:'numeric',minute:'2-digit'}).replace(' ','')}
function icon(path){const s=document.createElementNS('http://www.w3.org/2000/svg','svg');s.setAttribute('viewBox','0 0 24 24');s.setAttribute('aria-hidden','true');const p=document.createElementNS('http://www.w3.org/2000/svg','path');p.setAttribute('d',path);s.append(p);return s}
const ICO={
  time:'M11.99 2C6.47 2 2 6.48 2 12s4.47 10 9.99 10C17.52 22 22 17.52 22 12S17.52 2 11.99 2zM12 20c-4.42 0-8-3.58-8-8s3.58-8 8-8 8 3.58 8 8-3.58 8-8 8zm.5-13H11v6l5.25 3.15.75-1.23-4.5-2.67z',
  pin:'M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5a2.5 2.5 0 1 1 0-5 2.5 2.5 0 0 1 0 5z',
  people:'M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5s-3 1.34-3 3 1.34 3 3 3zM8 11c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5C15 14.17 10.33 13 8 13zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z',
  video:'M17 10.5V7a1 1 0 0 0-1-1H4a1 1 0 0 0-1 1v10a1 1 0 0 0 1 1h12a1 1 0 0 0 1-1v-3.5l4 4v-11l-4 4z'
};
let openKey='';
function closePop(){
  const pop=$('calPop');
  if(!pop)return;
  pop.hidden=true;
  pop.replaceChildren();
  openKey='';
  document.querySelectorAll('.cal-slot.on').forEach(x=>x.classList.remove('on'));
}
function placePop(anchor){
  const pop=$('calPop');
  const gap=8;
  const r=anchor.getBoundingClientRect();
  const w=pop.offsetWidth,h=pop.offsetHeight;
  let left=r.right+gap, top=r.top;
  if(left+w>window.innerWidth-12) left=r.left-w-gap;
  if(left<12) left=Math.min(r.left, window.innerWidth-w-12);
  if(left<12) left=12;
  if(top+h>window.innerHeight-12) top=window.innerHeight-h-12;
  if(top<12) top=12;
  pop.style.left=left+'px';
  pop.style.top=top+'px';
}
function showDetail(ev,anchor){
  const pop=$('calPop');if(!pop)return;
  const key=(ev.id||'')+'|'+(ev.start||'')+'|'+(ev.title||'');
  if(openKey===key){closePop();return}
  pop.hidden=false;pop.replaceChildren();openKey=key;
  const x=el('button','gpop-x','×');x.type='button';x.setAttribute('aria-label','Close');x.onclick=closePop;pop.append(x);
  const title=el('div','gpop-title');title.append(el('span','gpop-swatch'));title.append(el('h3','',ev.title||'Meeting'));pop.append(title);
  const start=parseWhen(ev.start),end=parseWhen(ev.end);
  const when=el('div','gpop-row');when.append(icon(ICO.time));
  const whenText=el('div');
  if(start){
    whenText.append(el('strong','',start.toLocaleDateString('en-AU',{weekday:'long',day:'numeric',month:'long'})));
    whenText.append(el('span','',clock(start)+(end?' – '+clock(end):'')));
  }else whenText.append(el('strong','',ev.start||''));
  when.append(whenText);pop.append(when);
  if(ev.location){const row=el('div','gpop-row');row.append(icon(ICO.pin),el('div','',ev.location));pop.append(row)}
  const people=(ev.attendees||[]).filter(Boolean);
  if(people.length){const row=el('div','gpop-row');row.append(icon(ICO.people));const list=el('div');people.forEach(addr=>list.append(el('span','',addr)));row.append(list);pop.append(row)}
  const link=ev.meetUrl||ev.htmlLink;
  if(link){
    const a=el('a','gpop-meet',ev.meetUrl?'Join with Google Meet':'Open in Google Calendar');
    a.href=link;a.target='_blank';a.rel='noopener';
    a.prepend(icon(ev.meetUrl?ICO.video:ICO.time));
    pop.append(a);
    if(ev.meetUrl)pop.append(el('span','gpop-url',ev.meetUrl.replace(/^https?:\/\//,'')));
  }
  placePop(anchor);
  x.focus();
}
function drawGrid(){
  const grid=$('calGrid');grid.replaceChildren();
  DOW.forEach(name=>grid.append(el('div','cal-dow',name)));
  const year=cursor.getFullYear(),month=cursor.getMonth();
  $('calTitle').textContent=cursor.toLocaleDateString('en-AU',{month:'long',year:'numeric'});
  const first=new Date(year,month,1);
  const lead=(first.getDay()+6)%7;
  const today=ymd(new Date());
  for(let i=0;i<42;i++){
    const day=new Date(year,month,1-lead+i);
    const cell=el('div','cal-day'+(day.getMonth()===month?'':' out')+(ymd(day)===today?' today':''));
    cell.append(el('div','cal-num',String(day.getDate())));
    const key=ymd(day);
    monthEvents.filter(ev=>String(ev.start||'').slice(0,10)===key).forEach(ev=>{
      const start=parseWhen(ev.start);
      const b=el('button','cal-slot',(start?clock(start)+' ':'')+(ev.title||'Meeting'));
      b.type='button';
      b.onclick=e=>{e.stopPropagation();document.querySelectorAll('.cal-slot.on').forEach(x=>x.classList.remove('on'));b.classList.add('on');showDetail(ev,b)};
      cell.append(b);
    });
    grid.append(cell);
  }
}
async function loadMonth(){
  const year=cursor.getFullYear(),month=cursor.getMonth();
  const lead=(new Date(year,month,1).getDay()+6)%7;
  const from=new Date(year,month,1-lead);
  const to=new Date(year,month,1-lead+42);
  $('calNote').textContent='Loading your meetings…';
  try{
    const j=await jsonOrError(await api('GET','schedule/agenda?start='+ymd(from)+'&end='+ymd(to)));
    monthEvents=Array.isArray(j.events)?j.events:[];
    drawGrid();
    const note=[];
    if(!j.connected)note.push('Google Calendar is not connected yet, so this shows meetings saved in the portal.');
    if(j.warning)note.push(j.warning);
    if(!monthEvents.length)note.push('No meetings of yours in this month.');
    else note.push(monthEvents.length+(monthEvents.length===1?' meeting':' meetings')+' on this calendar.');
    $('calNote').textContent=note.join(' ');
  }catch(e){
    monthEvents=[];drawGrid();
    $('calNote').textContent=e.message||'Could not load the calendar.';
  }
}
(function init(){
  setupPortal();
  const params=new URLSearchParams(location.search);
  const flag=params.get('gcal');
  if(flag==='connected')showToast('Google Calendar connected');
  if(flag==='error')showToast('Google Calendar could not be connected. Check the client ID, secret, and redirect URI.',true);
  const connect=params.get('connect')==='1'&&!!CFG.canManageStaff;
  if(flag)history.replaceState(null,'',location.pathname+(connect?'?connect=1':''));
  $('calView').hidden=connect;
  $('connectView').hidden=!connect;
  if(CFG.canManageStaff&&$('connectLink'))$('connectLink').hidden=false;
  if(connect)load();
  else{
    $('calPrev').onclick=()=>{closePop();cursor=new Date(cursor.getFullYear(),cursor.getMonth()-1,1);loadMonth()};
    $('calNext').onclick=()=>{closePop();cursor=new Date(cursor.getFullYear(),cursor.getMonth()+1,1);loadMonth()};
    $('calToday').onclick=()=>{closePop();cursor=new Date();cursor.setDate(1);cursor.setHours(0,0,0,0);loadMonth()};
    document.addEventListener('click',e=>{if($('calPop').hidden||$('calPop').contains(e.target)||e.target.closest('.cal-slot'))return;closePop()});
    document.addEventListener('keydown',e=>{if(e.key==='Escape')closePop()});
    window.addEventListener('resize',()=>{const on=document.querySelector('.cal-slot.on');if(on&&!$('calPop').hidden)placePop(on)});
    loadMonth();
  }
})();
</script>
</body></html>
