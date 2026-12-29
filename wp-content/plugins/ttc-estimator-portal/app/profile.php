<?php exit; // Served only through the logged-in staff portal. ?>
<!DOCTYPE html>
<html lang="en"><head><meta charset="utf-8"/><meta content="width=device-width,initial-scale=1" name="viewport"/><meta name="robots" content="noindex,nofollow"/><meta name="theme-color" content="#143526"/>
<link rel="icon" href="%%ASSET_GFICON%%"/><title>Profile</title><link rel="preconnect" href="https://fonts.googleapis.com"/><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/><link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet"/><link rel="stylesheet" href="%%ASSET_PORTALCSS%%"/><!--TTC_CONFIG--><style>
.wrap.page-shell{max-width:760px;margin:28px auto;padding:0 24px 48px}
.list-panel.surface.profile-card{padding:28px 32px 26px;margin-bottom:20px;overflow:hidden}
.profile-card h2{margin:0 0 6px;font-size:18px;color:var(--gf-forest)}
.profile-card .muted{display:block;margin:0 0 4px;line-height:1.5;max-width:58ch}
.profile-dl{display:flex;flex-direction:column;margin:8px 0 0}
.profile-dl>div{display:grid;grid-template-columns:148px minmax(0,1fr);gap:6px 20px;align-items:center;width:100%;padding:14px 2px;border-bottom:1px solid var(--gf-line-soft)}
.profile-dl>div:first-child{padding-top:10px}
.profile-dl>div:last-child{border-bottom:0;padding-bottom:2px}
.profile-dl dt{margin:0;color:var(--gf-muted);font-weight:600}
.profile-dl dd{margin:0;overflow-wrap:anywhere}
.profile-card .form-grid label{display:block;font-weight:600;margin:16px 0 8px;font-size:14px}
.profile-card .form-grid input{width:100%;box-sizing:border-box}
.profile-card .form-actions{display:flex;gap:8px;margin:22px 0 2px;flex-wrap:wrap}
[hidden]{display:none !important}
@media(max-width:650px){
  .wrap.page-shell{margin:0;padding:56px 16px 32px}
  .list-panel.surface.profile-card{padding:22px 18px 20px}
  .profile-dl>div{grid-template-columns:1fr;gap:2px;align-items:start;padding:12px 0}
  .profile-card .form-actions button{flex:1 1 auto}
}
</style></head><body>
<button type="button" id="portalMenuBtn" class="portal-menu-btn hidden" aria-controls="portalBar" aria-expanded="false">Menu</button>
<div id="portalScrim" class="portal-scrim" hidden></div>
<aside id="portalBar" class="portal hidden" aria-label="Staff portal"><div class="portal-brand"><img src="%%ASSET_GFLOGO%%" data-asset="gflogo" alt="Green Facility"/></div><div class="portal-in"><nav id="portalNav" aria-label="Tools"></nav><div id="userbar" class="hidden"><span id="userMark" aria-hidden="true"></span><span class="user-meta"><span id="userName"></span><span id="userRole"></span></span><a id="logoutLink" href="#">Sign out</a></div></div></aside>
<div class="wrap page-shell">
<header class="page-head"><div class="titles"><nav class="crumb" aria-label="Breadcrumb"><span class="crumb-root">Account</span><span class="crumb-sep" aria-hidden="true">/</span><span class="crumb-current">Profile</span></nav><h1>Profile</h1><p class="page-sub">Your sign-in details. A password change here applies only to this account.</p></div></header>
<section class="list-panel surface profile-card" aria-labelledby="detailsTitle">
<h2 id="detailsTitle">Your details</h2>
<dl class="profile-dl">
<div><dt>Name</dt><dd id="dName">Loading…</dd></div>
<div><dt>Username</dt><dd id="dUser">Loading…</dd></div>
<div><dt>Email</dt><dd id="dEmail">Loading…</dd></div>
<div><dt>Role</dt><dd id="dRole">Loading…</dd></div>
</dl>
</section>
<section class="list-panel surface profile-card" aria-labelledby="passTitle">
<h2 id="passTitle">Change password</h2>
<p class="muted">Use at least 8 characters. You stay signed in on this browser. The new password is the one to use next time.</p>
<form id="passForm" class="form-grid" novalidate="">
<label for="current">Current password</label>
<input id="current" type="password" autocomplete="current-password" required=""/>
<label for="next">New password</label>
<input id="next" type="password" autocomplete="new-password" required="" minlength="8"/>
<label for="confirm">Confirm new password</label>
<input id="confirm" type="password" autocomplete="new-password" required="" minlength="8"/>
<div class="form-actions"><button type="submit">Change password</button></div>
</form>
</section>
</div>
<script>
const CFG=(()=>{try{return JSON.parse(document.getElementById('ttc-config').textContent)}catch(e){return {}}})();
const $=id=>document.getElementById(id);
let nonce=CFG.nonce||'';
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
        const here=n.key==='profile';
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
  $('dName').textContent=j.name||'';
  $('dUser').textContent=j.username||'';
  $('dEmail').textContent=j.email||'';
  $('dRole').textContent=j.role||'';
}
$('passForm').onsubmit=async e=>{
  e.preventDefault();
  const current=$('current').value,password=$('next').value,confirm=$('confirm').value;
  if(password!==confirm){showToast('New password and confirmation do not match.',true);return}
  try{
    const saved=await jsonOrError(await api('POST','profile/password',{current,password,confirm}));
    if(saved.nonce)nonce=saved.nonce;
    $('passForm').reset();
    showToast('Password changed');
  }catch(err){showToast(err.message,true)}
};
(async function init(){
  setupPortal();
  try{paint(await jsonOrError(await api('GET','profile')))}catch(e){showToast(e.message,true)}
})();
</script>
</body></html>
