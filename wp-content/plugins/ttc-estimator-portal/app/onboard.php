<?php exit; // Served only through the plugin. ?>
<!doctype html><html lang="en-AU"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Green Facility | Employee Onboarding & Declaration</title><meta name="theme-color" content="#143526"/><link rel="preconnect" href="https://fonts.googleapis.com"/><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/><link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet"/><link rel="stylesheet" href="%%ASSET_PORTALCSS%%"/><style>

body.gf-form header img,body.gf-form > main > img{width:min(100%,280px);display:block;margin-bottom:18px}
body.gf-form footer{text-align:center;border-top:1px solid var(--gf-line-soft);margin-top:30px;padding:20px;color:var(--gf-muted);font-size:14px}
body.gf-form button[type=submit]{width:100%}
.sig{border:1px solid var(--gf-line-soft);border-radius:14px;margin:20px 0;padding:16px;min-width:0;background:rgba(255,255,255,.7)}
.sig legend{font-weight:700;color:var(--gf-forest);font-family:var(--font-display);padding:0 6px}
.sigbuttons{display:flex;gap:8px;flex-wrap:wrap}
.sigbuttons button,#clearSignature{margin:0 0 12px;padding:10px 14px;border:1px solid var(--gf-pine);background:#fff;color:var(--gf-pine);border-radius:10px;width:auto;font:650 14px var(--font-ui)}
.sigbuttons button[aria-pressed=true]{background:var(--gf-forest);color:#fff;border-color:var(--gf-forest)}
#signaturePad{display:block;width:100%;height:180px;border:1px solid var(--gf-line);border-radius:10px;touch-action:none;background:#fff}
#clearSignature{margin-top:12px}
#signaturePreview{min-height:70px;font:italic 32px var(--font-display);overflow-wrap:anywhere;color:var(--gf-forest);padding:12px}
#signatureError,.field-error{color:var(--gf-danger);font-size:14px;font-weight:600;margin:6px 0 0}
[aria-invalid=true]{border-color:var(--gf-danger)!important;box-shadow:0 0 0 3px rgba(168,36,31,.12)}
.hp{position:absolute!important;left:-9999px!important;width:1px;height:1px;overflow:hidden}
.thanks{text-align:left;padding:4px 0 0}
body.gf-form .thanks h2{border:0;margin:0 0 12px;padding:0;font-size:clamp(26px,4vw,32px)}
.thanks p{font-size:17px;color:var(--gf-muted);max-width:46ch;margin:0 0 12px}
body.is-sent .lede,body.is-sent .note{display:none}
body.is-sent footer{text-align:left;padding-left:0;padding-right:0}
.upload-note{font-size:14px;color:var(--gf-leaf);margin:6px 0 0}
.upload-note.bad{color:var(--gf-danger);font-weight:600}
.linknote{font-size:14px;color:var(--gf-muted)}
@media(max-width:700px){body.gf-form main{margin:0;border-radius:0;border-left:0;border-right:0}h1{font-size:24px}.grid{grid-template-columns:1fr}input:not([type=checkbox]),select,textarea,button{font-size:16px}#signaturePad{max-width:100%}}
@media print{.thanks{display:none!important}form.print-only{display:block!important}body.gf-form{background:#fff}body.gf-form main{box-shadow:none;border:0}}

</style><meta name="format-detection" content="telephone=no"><!--TTC_FORM_CONFIG--></head><body class="gf-form"><main><img alt="Green Facility" src="%%ASSET_GFLOGO%%"><h1>Employee Onboarding &amp; Declaration Form</h1><p class="lede">For approved employees only. Complete your details for employment and payroll setup.</p><p class="note">Confidential. For authorised employees and HR use only.</p><p class="linknote" id="linkNote"></p><div id="thanks" class="thanks" hidden><h2>Thank you<span id="thanksName"></span></h2><p>Your onboarding form has been sent to Green Facility. Your reference is <strong id="thanksRef"></strong>.</p><p>You can close this page. The office will contact you if anything else is needed.</p></div><form id="f" method="post" autocomplete="off" novalidate=""><h2>1. Personal Details</h2><label for="name">Full legal name *</label><input id="name" name="name" type="text" required ><label for="dob">Date of birth *</label><input id="dob" name="dob" type="date" required ><div class="grid"><div><label for="phone">Mobile number *</label><input id="phone" name="phone" type="tel" required ></div><div><label for="email">Email address *</label><input id="email" name="email" type="email" required ></div></div><label for="address">Residential street address *</label><input id="address" name="address" type="text" required ><div class="grid"><div><label for="suburb">Suburb *</label><input id="suburb" name="suburb" type="text" required ></div><div><label for="state">State / Territory *</label><select id="state" name="state" required><option value="">Select</option><option>NSW</option><option>ACT</option><option>VIC</option><option>QLD</option><option>SA</option><option>WA</option><option>TAS</option><option>NT</option></select></div></div><label for="postcode">Postcode *</label><input id="postcode" name="postcode" type="text" required pattern="[0-9]{4}" inputmode="numeric"><h2>2. Emergency Contact</h2><label for="emergency">Full name *</label><input id="emergency" name="emergency" type="text" required ><label for="relationship">Relationship *</label><input id="relationship" name="relationship" type="text" required ><label for="emergencyPhone">Contact number *</label><input id="emergencyPhone" name="emergencyPhone" type="tel" required ><h2>3. Employment Details</h2><small>As confirmed by HR in your employment agreement.</small><label for="position">Position *</label><input id="position" name="position" type="text" required ><label for="type">Employment type *</label><select id="type" name="type" required><option value="">Select</option><option>Casual</option><option>Part-time</option><option>Full-time</option></select><label for="start">Commencement date *</label><input id="start" name="start" type="date" required ><label for="shirt">Shirt size *</label><select id="shirt" name="shirt" required><option value="">Select</option><option>XS</option><option>S</option><option>M</option><option>L</option><option>XL</option><option>2XL</option><option>3XL</option><option>4XL</option><option>Other</option></select><h2>4. Working Rights & Driving Licence</h2><label for="rights">Working rights status *</label><select id="rights" name="rights" required><option value="">Select</option><option>Australian citizen</option><option>Permanent resident</option><option>Temporary visa</option><option>Other</option></select><div id="visa" hidden><label for="visaDetails">Visa subclass / working restrictions *</label><input id="visaDetails" name="visaDetails" type="text" required ><label for="visaExpiry">Visa expiry date (if applicable)</label><input id="visaExpiry" name="visaExpiry" type="date"  ><label for="visaFile">Working rights evidence (if requested by HR)</label><input id="visaFile" name="visaFile" type="file"  accept="image/*,.pdf"></div><label for="licence">Do you hold a full Australian driving licence? *</label><select id="licence" name="licence" required><option value="">Select</option><option>Yes</option><option>No</option></select><div id="lic" hidden><label for="licNo">Licence number *</label><input id="licNo" name="licNo" type="text" required ><label for="licState">Issuing state / territory *</label><select id="licState" name="licState" required><option value="">Select</option><option>NSW</option><option>ACT</option><option>VIC</option><option>QLD</option><option>SA</option><option>WA</option><option>TAS</option><option>NT</option></select><label for="licExpiry">Expiry date *</label><input id="licExpiry" name="licExpiry" type="date" required ><label for="licFile">Licence copy *</label><input id="licFile" name="licFile" type="file" required accept="image/*,.pdf"></div><h2>5. Bank Details</h2><label for="account">Account holder name *</label><input id="account" name="account" type="text" required autocomplete="off"><label for="bsb">BSB *</label><input id="bsb" name="bsb" type="text" required inputmode="numeric" maxlength="7" placeholder="000-000" autocomplete="off" aria-describedby="bsbHint"><small id="bsbHint">6 digits, e.g. 062-000</small><label for="accountNo">Account number *</label><input id="accountNo" name="accountNo" type="text" required inputmode="numeric" maxlength="12" placeholder="Digits only" autocomplete="off" aria-describedby="accHint"><small id="accHint">Usually 6–10 digits (max 12)</small><h2>6. Tax & Superannuation</h2><label for="tfnStatus">Tax File Number (TFN) status *</label><select id="tfnStatus" name="tfnStatus" required><option value="">Select</option><option>I have a TFN</option><option>I have applied for a TFN</option><option>I am claiming an exemption</option><option>I prefer not to provide my TFN here</option></select><div id="tfnFields" hidden><label for="tfn">Tax File Number *</label><input id="tfn" name="tfn" type="text" inputmode="numeric" pattern="[0-9]{8,9}" maxlength="9" autocomplete="off" required><small>Enter 8 or 9 digits without spaces.</small></div><p><small>Providing your TFN is voluntary. If you do not provide it, higher tax withholding may apply. Your TFN is collected for authorised taxation and payroll purposes. HR will arrange the official TFN declaration separately.</small></p><label for="superChoice">Superannuation choice *</label><select id="superChoice" name="superChoice" required><option value="">Select</option><option>My chosen fund</option><option>Employer to arrange super under applicable rules</option><option>Self-managed super fund</option></select><div id="fund" hidden><label for="fundName">Fund name *</label><input id="fundName" name="fundName" type="text" required ><label for="fundABN">Fund ABN *</label><input id="fundABN" name="fundABN" type="text" required ><label for="usi">USI (APRA-regulated fund)</label><input id="usi" name="usi" type="text"  ><label for="member">Member number (if applicable)</label><input id="member" name="member" type="text"  ></div><p><small>HR will provide the official superannuation choice form and confirm any additional information required.</small></p><h2>7. Compliance Documents</h2><p>Provide documents only where required for your role or client site.</p><label for="doc0">Police check *</label><select id="doc0" name="doc0" required><option value="">Select</option><option>Available</option><option>Pending</option><option>Not available</option><option>Not applicable</option></select><div id="upload0" hidden><label for="file0">Upload police check *</label><input id="file0" name="file0" type="file" required accept="image/*,.pdf"></div><label for="doc1">Current influenza vaccination certificate *</label><select id="doc1" name="doc1" required><option value="">Select</option><option>Available</option><option>Pending</option><option>Not available</option><option>Not applicable</option></select><div id="upload1" hidden><label for="file1">Upload current influenza vaccination certificate *</label><input id="file1" name="file1" type="file" required accept="image/*,.pdf"></div><label for="doc2">COVID-19 vaccination certificate *</label><select id="doc2" name="doc2" required><option value="">Select</option><option>Available</option><option>Pending</option><option>Not available</option><option>Not applicable</option></select><div id="upload2" hidden><label for="file2">Upload covid-19 vaccination certificate *</label><input id="file2" name="file2" type="file" required accept="image/*,.pdf"></div><label for="doc3">Working With Children Check *</label><select id="doc3" name="doc3" required><option value="">Select</option><option>Available</option><option>Pending</option><option>Not available</option><option>Not applicable</option></select><div id="upload3" hidden><label for="file3">Upload working with children check *</label><input id="file3" name="file3" type="file" required accept="image/*,.pdf"></div><h2>8. Employee Declaration</h2><label class="check"><input type="checkbox" name="ack0" required>I confirm that the information provided is accurate and complete.</label><label class="check"><input type="checkbox" name="ack1" required>I will protect confidential company and client information and respect client privacy.</label><label class="check"><input type="checkbox" name="ack2" required>I will follow workplace health and safety requirements and lawful safety instructions.</label><label class="check"><input type="checkbox" name="ack3" required>I will follow company policies and procedures provided to me and seek clarification when required.</label><label class="check"><input type="checkbox" name="ack4" required>I will maintain professional conduct at client facilities.</label><label class="check"><input type="checkbox" name="ack5" required>I will promptly report incidents, injuries and hazards.</label><label class="check"><input type="checkbox" name="ack6" required>I will take reasonable care of company equipment and property.</label><label class="check"><input type="checkbox" name="ack7" required>I will notify HR of changes to my working rights, licence or personal and payroll details.</label><label class="check"><input type="checkbox" name="ack8" required>I acknowledge that my information will be used for employment, payroll and applicable compliance purposes.</label><p><small>This declaration does not replace the employment agreement or waive statutory employment rights.</small></p><fieldset class="sig"><legend>Employee Signature *</legend><div class="sigbuttons"><button type="button" id="drawMode" aria-pressed="true">Draw Signature</button><button type="button" id="typeMode" aria-pressed="false">Type Signature</button></div><div id="drawPanel"><canvas id="signaturePad" width="1200" height="360" aria-label="Draw your signature using a mouse, finger or stylus"></canvas><small>Sign using your finger, mouse or stylus.</small></div><div id="typePanel" hidden><label for="typedName">Full legal name *</label><input id="typedName" autocomplete="off" disabled required><div id="signaturePreview" aria-hidden="true"></div></div><button type="button" id="clearSignature">Clear Signature</button><input type="hidden" name="signature" id="signature"><input type="hidden" name="signatureMethod" id="signatureMethod" value="draw"><p id="signatureError" role="alert" hidden>Please provide your signature.</p><label class="check"><input type="checkbox" name="signatureConsent" required>I confirm that this electronic signature represents my signature and that I agree to the declarations above.</label></fieldset><label for="signed">Date signed *</label><input id="signed" name="signed" type="date" required ><button type="submit">Submit Onboarding Form</button><p id="status" role="status"></p></form><footer>© 2026 Green Facility Pty Ltd. All rights reserved.<br>Quality · Maintenance · Compliance</footer></main><script>const $=id=>document.getElementById(id);function toggle(id,show){const e=$(id);e.hidden=!show;e.querySelectorAll("input,select").forEach(x=>x.disabled=!show)}function update(){toggle("tfnFields",$("tfnStatus").value==="I have a TFN");toggle("visa",["Temporary visa","Other"].includes($("rights").value));toggle("lic",$("licence").value==="Yes");toggle("fund",["My chosen fund","Self-managed super fund"].includes($("superChoice").value));for(let i=0;i<4;i++)toggle("upload"+i,$("doc"+i).value==="Available")}$("f").addEventListener("change",update);update();const pad=$("signaturePad"),ctx=pad.getContext("2d");ctx.lineWidth=4;ctx.lineCap="round";ctx.lineJoin="round";ctx.strokeStyle="#174b32";let active=null,ink=false;function point(e){const r=pad.getBoundingClientRect();return [(e.clientX-r.left)*pad.width/r.width,(e.clientY-r.top)*pad.height/r.height]}pad.addEventListener("pointerdown",e=>{if(active!==null||e.button!==0)return;active=e.pointerId;pad.setPointerCapture(active);ctx.beginPath();ctx.moveTo(...point(e));});pad.addEventListener("pointermove",e=>{if(active!==e.pointerId)return;ctx.lineTo(...point(e));ctx.stroke();ink=true;$("signatureError").hidden=true});for(const ev of ["pointerup","pointercancel","lostpointercapture"])pad.addEventListener(ev,e=>{if(active===e.pointerId)active=null});function mode(m){$("signatureMethod").value=m;$("drawPanel").hidden=m!=="draw";$("typePanel").hidden=m!=="type";$("typedName").disabled=m!=="type";$("drawMode").setAttribute("aria-pressed",m==="draw");$("typeMode").setAttribute("aria-pressed",m==="type");$("signatureError").hidden=true;$("signature").value=""}$("drawMode").onclick=()=>mode("draw");$("typeMode").onclick=()=>mode("type");$("typedName").oninput=()=>{$("signaturePreview").textContent=$("typedName").value;$("signatureError").hidden=true};$("clearSignature").onclick=()=>{ctx.clearRect(0,0,pad.width,pad.height);ink=false;$("typedName").value="";$("signaturePreview").textContent="";$("signature").value=""};const now=new Date();$("signed").value=[now.getFullYear(),String(now.getMonth()+1).padStart(2,"0"),String(now.getDate()).padStart(2,"0")].join("-");function captureSignature(){const draw=$("signatureMethod").value==="draw";const value=draw?(ink?pad.toDataURL("image/png"):""):$("typedName").value.trim();$("signature").value=value;$("signatureError").hidden=!!value;if(!value)$("signatureError").scrollIntoView({block:"center"});return !!value}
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
function rotateDataURL(src){return new Promise((ok,no)=>{const im=new Image();im.onload=()=>{const c=document.createElement('canvas');c.width=im.naturalHeight;c.height=im.naturalWidth;const x=c.getContext('2d');x.fillStyle='#fff';x.fillRect(0,0,c.width,c.height);x.translate(c.width,0);x.rotate(Math.PI/2);x.drawImage(im,0,0);ok(c.toDataURL('image/jpeg',PHOTO_QUALITY))};im.onerror=()=>no(new Error('rotate'));im.src=src})}

/* Sends the onboarding form to Green Facility through the employee's private link. */
(function(){
  const CFG=JSON.parse(document.getElementById('ttc-form-config').textContent||'{}');
  const form=$('f'),status=$('status'),uploads={};let busy=0;
  // Fill in what the office already knows.
  for(const k of ['name','email','position']){const el=$(k),v=(CFG.prefill||{})[k];if(el&&v&&!el.value)el.value=v}
  if(CFG.expires){const n=$('linkNote');if(n)n.textContent='This private link can be used once and expires on '+CFG.expires+'.'}
  async function post(body){
    const r=await fetch(CFG.post,{method:'POST',headers:{'Content-Type':'application/json'},credentials:'same-origin',body:JSON.stringify(Object.assign({t:CFG.token},body))});
    let j={};try{j=await r.json()}catch(e){}
    return {r,j};
  }
  function note(input,text,bad){
    let p=input.nextElementSibling;
    if(!p||!p.classList.contains('upload-note')){p=document.createElement('p');p.className='upload-note';input.after(p)}
    p.textContent=text;p.classList.toggle('bad',!!bad);
  }
  // Each document is sent as soon as it is chosen; photos are made smaller first.
  form.addEventListener('change',async e=>{
    const input=e.target;if(input.type!=='file')return;
    delete uploads[input.name];input.setCustomValidity('');
    const file=input.files[0];if(!file){note(input,'');return}
    if(!/^image\//.test(file.type)&&file.type!=='application/pdf'&&!/\.pdf$/i.test(file.name)){input.setCustomValidity('Please choose a photo or a PDF.');note(input,'Please choose a photo or a PDF.',true);return}
    busy++;note(input,'Uploading '+file.name);input.setCustomValidity('Still uploading. Please wait.');
    try{
      const data=/^image\//.test(file.type)?await compressImage(file):await readAsDataURL(file);
      const {r,j}=await post({action:'upload',key:input.name,name:file.name,data});
      if(!r.ok||!j.ok)throw new Error(j.message||'Upload failed. Please try again.');
      uploads[input.name]=j.id;input.setCustomValidity('');note(input,'Uploaded: '+file.name);
    }catch(err){input.setCustomValidity(err.message);note(input,err.message,true)}
    finally{busy--}
  });
  function collect(){
    const out={};
    for(const el of form.elements){
      if(!el.name||el.disabled||el.type==='file'||el.type==='submit'||el.type==='button'||el.name==='signature'||el.name==='signatureMethod')continue;
      out[el.name]=el.type==='checkbox'?el.checked:el.value;
    }
    return out;
  }
  function clearErrors(){
    form.querySelectorAll('.field-error').forEach(x=>x.remove());
    form.querySelectorAll('[aria-invalid=true]').forEach(el=>el.removeAttribute('aria-invalid'));
  }
  function showErrors(errors){
    let first=null;clearErrors();
    for(const [name,msg] of Object.entries(errors||{})){
      const el=form.querySelector('[name="'+CSS.escape(name)+'"]')||(name==='signature'?$('signatureError'):null);if(!el)continue;
      if(name==='signature'){$('signatureError').hidden=false;$('signatureError').textContent=msg;if(!first)first=el;continue}
      el.setAttribute('aria-invalid','true');
      const p=document.createElement('p');p.className='field-error';p.textContent=msg;(el.closest('label.check')||el).after(p);
      if(!first)first=el;
    }
    if(first)first.scrollIntoView({block:'center'});
  }
  function digits(v){return String(v||'').replace(/\D+/g,'')}
  function formatBsb(v){
    const d=digits(v).slice(0,6);
    return d.length>3?d.slice(0,3)+'-'+d.slice(3):d;
  }
  const bsb=$('bsb'),acc=$('accountNo');
  if(bsb){
    bsb.addEventListener('input',()=>{const c=bsb.selectionStart,before=bsb.value.length;bsb.value=formatBsb(bsb.value);const after=bsb.value.length;try{bsb.setSelectionRange(Math.max(0,c+(after-before)),Math.max(0,c+(after-before)))}catch(e){}});
    bsb.addEventListener('blur',()=>{bsb.value=formatBsb(bsb.value)});
  }
  if(acc)acc.addEventListener('input',()=>{acc.value=digits(acc.value).slice(0,12)});
  function clientValidate(fields){
    const errors={};
    const need=(k,msg)=>{if(!(fields[k]||'').toString().trim()&&!form.querySelector('[name="'+k+'"]').disabled)errors[k]=msg};
    for(const el of form.querySelectorAll('[required]')){
      if(el.disabled||el.type==='file'||el.name==='signature'||el.name==='typedName')continue;
      if(el.type==='checkbox'){if(!el.checked)errors[el.name]=errors[el.name]||'Please tick this box.';continue}
      if(!(el.value||'').trim())errors[el.name]=errors[el.name]||('Please complete this field.');
    }
    if(fields.email&&!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(fields.email))errors.email='Enter a valid email address.';
    if(fields.postcode&&!/^\d{4}$/.test(fields.postcode))errors.postcode='Postcode must be 4 digits.';
    if(fields.phone&&digits(fields.phone).length<8)errors.phone='Enter a valid Australian phone number.';
    if(fields.emergencyPhone&&digits(fields.emergencyPhone).length<8)errors.emergencyPhone='Enter a valid contact number.';
    const bsbDigits=digits(fields.bsb||'');
    if(fields.bsb!==undefined&&!form.querySelector('[name=bsb]').disabled){
      if(bsbDigits.length!==6)errors.bsb='BSB must be 6 digits (e.g. 062-000).';
      else fields.bsb=bsbDigits.slice(0,3)+'-'+bsbDigits.slice(3);
    }
    if(fields.accountNo!==undefined&&!form.querySelector('[name=accountNo]').disabled){
      const a=digits(fields.accountNo);
      if(!/^\d{1,12}$/.test(a)||a.length<4)errors.accountNo='Account number must be 4–12 digits.';
      else fields.accountNo=a;
    }
    if(fields.tfnStatus==='I have a TFN'){
      const t=digits(fields.tfn||'');
      if(!/^\d{8,9}$/.test(t))errors.tfn='Tax File Number must be 8 or 9 digits.';
      else fields.tfn=t;
    }
    if(fields.fundABN&&!form.querySelector('[name=fundABN]').disabled){
      const abn=digits(fields.fundABN);
      if(abn.length!==11)errors.fundABN='Fund ABN must be 11 digits.';
      else fields.fundABN=abn;
    }
    for(const el of form.querySelectorAll('input[type=file][required]')){
      if(el.disabled)continue;
      if(!uploads[el.name])errors[el.name]='Please upload this document.';
    }
    return errors;
  }
  form.addEventListener('submit',async e=>{
    e.preventDefault();
    if(busy){status.textContent='Please wait for your documents to finish uploading.';return}
    if(!CFG.post||!CFG.token){status.textContent='This onboarding link is not valid. Open the private link from your email, or ask the office for a new one.';return}
    if(!captureSignature())return;
    const fields=collect();
    if(bsb)fields.bsb=formatBsb(fields.bsb||'');
    if(acc)fields.accountNo=digits(fields.accountNo||'');
    const localErrors=clientValidate(fields);
    if(Object.keys(localErrors).length){showErrors(localErrors);status.textContent='Please check the highlighted answers.';return}
    clearErrors();
    const btn=form.querySelector('button[type=submit]');btn.disabled=true;status.textContent='Sending your onboarding form…';
    try{
      const files={};for(const [k,id] of Object.entries(uploads)){const el=form.querySelector('[name="'+k+'"]');if(el&&!el.disabled)files[k]=id}
      const {r,j}=await post({action:'submit',fields,files,signature:{method:$('signatureMethod').value,value:$('signature').value}});
      if(r.ok&&j.ok){
        const first=($('name').value||'').trim().split(/\s+/)[0];
        $('thanksName').textContent=first?', '+first:'';$('thanksRef').textContent=j.ref||'';
        form.hidden=true;$('thanks').hidden=false;document.body.classList.add('is-sent');const ln=$('linkNote');if(ln)ln.hidden=true;window.scrollTo(0,0);return;
      }
      status.textContent=j.message||'Your form could not be sent. Please try again.';
      if(j.errors)showErrors(j.errors);
    }catch(err){status.textContent='Your form could not be sent. Check your internet connection and try again.'}
    finally{btn.disabled=false}
  });
})();
</script></body></html>