<?php exit; // Served only through the plugin. ?>
<!doctype html><html lang="en-AU"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Employment Application | Green Facility</title><meta name="theme-color" content="#143526"/><link rel="preconnect" href="https://fonts.googleapis.com"/><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/><link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet"/><link rel="stylesheet" href="%%ASSET_PORTALCSS%%"/><style>

.travel-note{background:linear-gradient(90deg,#eef5f0,#f5f8f5);border-left:3px solid var(--gf-moss);padding:13px 15px;border-radius:10px;font-size:14px;margin:12px 0}
.field-error{color:var(--gf-danger);font-size:14px;font-weight:600;margin:6px 0 0}
[aria-invalid=true]{border-color:var(--gf-danger)!important;box-shadow:0 0 0 3px rgba(168,36,31,.12)}
.hp{position:absolute!important;left:-9999px!important;width:1px;height:1px;overflow:hidden}
.thanks{text-align:left;padding:4px 0 0}
body.gf-form .thanks h2{border:0;margin:0 0 12px;padding:0;font-size:clamp(26px,4vw,32px)}
.thanks p{font-size:17px;color:var(--gf-muted);max-width:46ch;margin:0 0 12px}
.thanks-actions{display:flex;flex-wrap:wrap;gap:10px;justify-content:flex-start;margin-top:18px}
.thanks-actions button{min-width:0}
body.is-sent header .lede,body.is-sent header small{display:none}
.upload-note{font-size:14px;color:var(--gf-leaf);margin:6px 0 0}
.upload-note.bad{color:var(--gf-danger);font-weight:600}
.linknote{font-size:14px;color:var(--gf-muted)}
.declare{display:flex;align-items:flex-start;gap:10px;margin:16px 0 0;font-weight:500;line-height:1.45}
.declare input{width:18px;height:18px;margin:2px 0 0;padding:0;flex:none}
.declare span{min-width:0}
.apply-actions{display:flex;flex-wrap:wrap;gap:10px;align-items:center;margin-top:18px}
body.gf-form .apply-actions button{margin:0}
.apply-actions .secondary{background:#fff;color:var(--gf-pine);border:1px solid var(--gf-line)}
.apply-actions .secondary:hover{background:#f3f8f4;border-color:#b5c7ba}
body.gf-form footer{margin-top:28px;padding-top:16px;border-top:1px solid var(--gf-line-soft);color:var(--gf-muted);font-size:13px;line-height:1.5}
body.gf-form fieldset{border:0;margin:14px 0 0;padding:0;min-width:0}
body.gf-form legend{display:block;width:100%;float:none;padding:0;margin:0 0 6px;font:600 13.5px/1.35 var(--font-ui);color:var(--gf-ink)}
body.gf-form fieldset details{margin:0}
body.gf-form fieldset summary{
  list-style:none;cursor:pointer;
  display:flex;align-items:center;justify-content:space-between;gap:12px;
  padding:11px 13px;border:1px solid #b7c8bc;border-radius:10px;background:#fff;
  font-weight:500;color:var(--gf-ink)
}
body.gf-form fieldset summary::-webkit-details-marker{display:none}
body.gf-form fieldset summary::after{
  content:"";width:8px;height:8px;flex:none;margin-top:-4px;
  border-right:2px solid #5a7162;border-bottom:2px solid #5a7162;
  transform:rotate(45deg)
}
body.gf-form fieldset details[open] summary{border-bottom-left-radius:0;border-bottom-right-radius:0;border-bottom-color:var(--gf-line-soft)}
body.gf-form fieldset details[open] summary::after{transform:rotate(-135deg);margin-top:4px}
body.gf-form fieldset details .check{
  margin:0;padding:9px 12px;font-weight:500;
  background:#fff;border-left:1px solid #b7c8bc;border-right:1px solid #b7c8bc
}
body.gf-form fieldset details .check:last-of-type{border-bottom:1px solid #b7c8bc;border-radius:0 0 10px 10px}
body.gf-form fieldset .check input{width:16px;height:16px;margin-top:2px;padding:0;flex:none}
@media print{.thanks{display:none!important}form.print-only{display:block!important}body.gf-form{background:#fff}body.gf-form main{box-shadow:none;border:0}}

</style><meta name="format-detection" content="telephone=no"><!--TTC_FORM_CONFIG--></head><body class="gf-form"><main><header><img alt="Green Facility Pty Ltd" src="%%ASSET_GFLOGO%%"><h1>Employment Application Form</h1><p class="lede">Thank you for your interest in joining Green Facility. Complete the form below — our recruitment team reviews every application and contacts suitable candidates.</p><small>* Required fields</small></header><div id="thanks" class="thanks" hidden><h2>Thank you<span id="thanksName"></span></h2><p>Your application has been received. Your reference is <strong id="thanksRef"></strong>.</p><p>Our recruitment team will review it and contact suitable candidates.</p><div class="thanks-actions"><button type="button" id="printCopy">Print a copy of my answers</button><button type="button" id="downloadCopy">Download a copy of my answers</button></div></div><form id="application"><div class="hp" aria-hidden="true"><label>Leave this empty<input name="website" type="text" tabindex="-1" autocomplete="off"></label></div><section><h2>1. Personal Details</h2><label>Full Name *<input name="name" type="text" required autocomplete="name"></label><label>Mobile Number *<input name="phone" type="tel" required autocomplete="tel"></label><label>Email Address *<input name="email" type="email" required autocomplete="email"></label><div class="grid"><label>Suburb *<input name="suburb" type="text" required autocomplete="address-level2"></label><label>Postcode *<input name="postcode" type="text" required inputmode="numeric" pattern="[0-9]{4}" autocomplete="postal-code"></label></div></section><section><h2>2. Employment Eligibility</h2><label>Australian Working Rights *<select name="rights" required><option value="">Please select</option><option>Australian citizen</option><option>Permanent resident</option><option>Student visa</option><option>Other visa with work rights</option><option>No current work rights</option></select></label><div id="visa" hidden><label>Visa work restrictions / permitted hours<input name="restrictions" type="text" disabled placeholder="If applicable"></label></div><label>Do you hold a full Australian driving licence? *<select name="licence" required><option value="">Please select</option><option>Yes</option><option>No</option></select></label><label>Do you have your own vehicle? *<select name="vehicle" required><option value="">Please select</option><option>Yes</option><option>No</option></select></label><small>Owning a vehicle is not mandatory.</small></section><section><h2>3. Cleaning Experience</h2><label>How much cleaning experience do you have? *<select name="experience" required><option value="">Please select</option><option>No experience</option><option>Less than 1 year</option><option>1–2 years</option><option>2–5 years</option><option>More than 5 years</option></select></label><fieldset><legend>Previous Cleaning Experience</legend><details><summary>Select all that apply</summary><label class="check"><input type="checkbox" name="services" value="Commercial cleaning">Commercial cleaning</label><label class="check"><input type="checkbox" name="services" value="Aged care cleaning">Aged care cleaning</label><label class="check"><input type="checkbox" name="services" value="Hospital / healthcare cleaning">Hospital / healthcare cleaning</label><label class="check"><input type="checkbox" name="services" value="Window cleaning">Window cleaning</label><label class="check"><input type="checkbox" name="services" value="Carpet cleaning">Carpet cleaning</label><label class="check"><input type="checkbox" name="services" value="Hard floor cleaning">Hard floor cleaning</label><label class="check"><input type="checkbox" name="services" value="Strip and seal">Strip and seal</label><label class="check"><input type="checkbox" name="services" value="Kitchen deep cleaning">Kitchen deep cleaning</label><label class="check"><input type="checkbox" name="services" value="Pressure washing">Pressure washing</label><label class="check"><input type="checkbox" name="services" value="Other">Other</label></details></fieldset><div id="other" hidden><label>Other cleaning experience<input name="other_experience" type="text" disabled></label></div></section><section><h2>4. Availability &amp; Travel Requirements</h2><p>Our usual working hours are 8:00 am to 5:00 pm. Working hours may vary depending on client requirements and job locations.</p><fieldset><legend>Available Working Days *</legend><details><summary>Select all that apply</summary><label class="check"><input type="checkbox" name="days" value="Monday">Monday</label><label class="check"><input type="checkbox" name="days" value="Tuesday">Tuesday</label><label class="check"><input type="checkbox" name="days" value="Wednesday">Wednesday</label><label class="check"><input type="checkbox" name="days" value="Thursday">Thursday</label><label class="check"><input type="checkbox" name="days" value="Friday">Friday</label><label class="check"><input type="checkbox" name="days" value="Saturday">Saturday</label><label class="check"><input type="checkbox" name="days" value="Sunday">Sunday</label></details></fieldset><label>Are you available to work between 8:00 am and 5:00 pm? *<select name="hours" required><option value="">Please select</option><option>Yes</option><option>No</option><option>Partially available</option></select></label><div id="hoursOther" hidden><label>Please specify your available working hours *<input name="available_hours" type="text" disabled placeholder="e.g. 9:00 am to 3:00 pm"></label></div><h3>Travel Requirements</h3><p>Our work occasionally requires travel to regional areas and interstate locations, with assignments ranging from one day to one week.</p><label>Can you travel to different work locations across Sydney? *<select name="travel_sydney" required><option value="">Please select</option><option>Yes</option><option>No</option></select></label><label>Are you willing to travel outside Sydney for work? *<select name="travel_regional" required><option value="">Please select</option><option>Yes – regional and interstate travel</option><option>Yes – day trips only</option><option>No – Sydney metropolitan areas only</option></select></label><p class="travel-note"><strong>Note:</strong> Applicable travel allowances will be paid, and accommodation will be provided by Green Facility when overnight stays are required.</p><label>When can you start? *<select name="start" required><option value="">Please select</option><option>Immediately</option><option>Within 1 week</option><option>Within 2 weeks</option><option>Other</option></select></label><div id="startOther" hidden><label>Available Start Date<input name="start_date" type="date" disabled></label></div></section><section><h2>5. Compliance Requirements</h2><p class="muted">Please indicate whether you currently hold the following. Documents are not required at this stage.</p><label>Current Police Check *<select name="police" required><option value="">Please select</option><option>Yes</option><option>No</option><option>In progress</option><option>Not sure</option></select></label><label>Current Flu Vaccination Certificate *<select name="flu" required><option value="">Please select</option><option>Yes</option><option>No</option><option>In progress</option><option>Not sure</option></select></label><label>COVID-19 Vaccination Certificate *<select name="covid" required><option value="">Please select</option><option>Yes</option><option>No</option><option>In progress</option><option>Not sure</option></select></label><label>Working With Children Check *<select name="wwcc" required><option value="">Please select</option><option>Yes</option><option>No</option><option>In progress</option><option>Not sure</option></select></label></section><section><h2>6. Additional Information</h2><label>Tell us about your previous work experience or anything else relevant to your application.<textarea name="notes" rows="4"></textarea></label><label>How did you hear about us?<select name="source" ><option value="">Please select</option><option>Facebook</option><option>WhatsApp</option><option>Friend / employee referral</option><option>Website</option><option>Other</option></select></label></section><section><h2>7. Declaration</h2><p class="muted">Your information will be used to assess your application and contact you about employment opportunities with Green Facility. Please do not include bank details, TFN or identity documents.</p><label class="check declare"><input type="checkbox" name="declaration" value="Confirmed" required><span>I confirm that the information provided is accurate and consent to Green Facility contacting me regarding employment opportunities. *</span></label></section><div class="apply-actions"><button class="primary" type="submit">Submit Employment Application</button><button type="button" class="secondary" id="print">Save / Print a Copy</button></div><p id="status" role="status" aria-live="polite"></p></form><footer>© 2026 Green Facility Pty Ltd. All rights reserved.<br>Quality · Maintenance · Compliance</footer></main><script>
const form=document.querySelector('#application'), status=document.querySelector('#status');
function toggle(id,show){const el=document.getElementById(id);el.hidden=!show;el.querySelectorAll('input').forEach(x=>{x.disabled=!show;x.required=show&&['startOther','hoursOther'].includes(id);});}
function sync(){toggle('hoursOther',['No','Partially available'].includes(form.elements.hours.value));toggle('visa',['Student visa','Other visa with work rights'].includes(form.elements.rights.value));toggle('other',!!form.querySelector('[name=services][value=Other]:checked'));toggle('startOther',form.elements.start.value==='Other');document.querySelectorAll('details').forEach(d=>{const picked=[...d.querySelectorAll('input:checked')].map(i=>i.value);const s=d.querySelector('summary');s.textContent=!picked.length?'Select all that apply':picked.length<=2?picked.join(', '):picked.length+' selected';});}form.addEventListener('change',sync);sync();
const SUBMISSION_ENDPOINT=''; // IT: configure secure HTTPS endpoint before publishing.
form.addEventListener('submit',async e=>{e.preventDefault();for(const n of ['days']){if(!form.querySelector(`[name=${n}]:checked`)){const d=form.querySelector(`[name=${n}]`).closest('details');d.open=true;d.scrollIntoView({block:'center'});status.textContent='Please select your available working '+n+'.';return;}}if(!SUBMISSION_ENDPOINT){status.textContent='Online submission is not connected yet. No application has been sent. You can save or print a copy.';return;}const b=form.querySelector('[type=submit]');b.disabled=true;try{const r=await fetch(SUBMISSION_ENDPOINT,{method:'POST',body:new FormData(form)});if(!r.ok)throw Error();status.textContent='Thank you. Your application has been received.';}catch{status.textContent='Submission failed. Please try again.';}finally{b.disabled=false;}});
document.getElementById('print').onclick=()=>{const closed=[...document.querySelectorAll('details:not([open])')];closed.forEach(d=>d.open=true);window.print();closed.forEach(d=>d.open=false);};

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

/* Sends the application to Green Facility (replaces the old "not connected" message). */
(function(){
  const CFG=JSON.parse(document.getElementById('ttc-form-config').textContent||'{}');
  const MULTI=['services','days'];
  function collect(){
    const out={};
    for(const el of form.elements){
      if(!el.name||el.disabled||el.name==='website'||el.type==='submit'||el.type==='button')continue;
      if(el.type==='checkbox'){
        if(MULTI.includes(el.name)){out[el.name]=out[el.name]||[];if(el.checked)out[el.name].push(el.value)}
        else out[el.name]=el.checked;
      }else out[el.name]=el.value;
    }
    return out;
  }
  function clearErrors(){form.querySelectorAll('[aria-invalid]').forEach(x=>x.removeAttribute('aria-invalid'));form.querySelectorAll('.field-error').forEach(x=>x.remove())}
  function showErrors(errors){
    let first=null;
    for(const [name,msg] of Object.entries(errors||{})){
      const el=form.querySelector('[name="'+name+'"]');if(!el)continue;
      el.setAttribute('aria-invalid','true');
      const p=document.createElement('p');p.className='field-error';p.textContent=msg;
      (el.closest('label')||el).after(p);
      if(!first)first=el;
    }
    if(first){const d=first.closest('details');if(d)d.open=true;first.scrollIntoView({block:'center'});try{first.focus({preventScroll:true})}catch(e){}}
  }
  form.addEventListener('submit',async e=>{
    e.preventDefault();e.stopImmediatePropagation();
    if(!form.querySelector('[name=days]:checked')){const d=form.querySelector('[name=days]').closest('details');d.open=true;d.scrollIntoView({block:'center'});status.textContent='Please select your available working days.';return}
    clearErrors();
    const b=form.querySelector('[type=submit]');b.disabled=true;status.textContent='Sending your application';
    try{
      const r=await fetch(CFG.post,{method:'POST',headers:{'Content-Type':'application/json'},credentials:'same-origin',body:JSON.stringify({fields:collect(),stamp:CFG.stamp,website:(form.elements.website||{}).value||''})});
      let j={};try{j=await r.json()}catch(x){}
      if(r.ok&&j.ok){
        const first=(form.elements.name.value||'').trim().split(/\s+/)[0];
        document.getElementById('thanksName').textContent=first?', '+first:'';
        document.getElementById('thanksRef').textContent=j.ref||'';
        form.hidden=true;document.getElementById('thanks').hidden=false;document.body.classList.add('is-sent');window.scrollTo(0,0);
        return;
      }
      status.textContent=j.message||'Your application could not be sent. Please try again.';
      if(j.errors)showErrors(j.errors);
    }catch(x){status.textContent='Your application could not be sent. Check your internet connection and try again.'}
    finally{b.disabled=false}
  },true);
  function answersText(){
    const lines=['Green Facility – Employment Application','Reference: '+(document.getElementById('thanksRef').textContent||''),'Submitted: '+new Date().toLocaleString(),''];
    const labels={};
    form.querySelectorAll('label').forEach(lab=>{
      const el=lab.querySelector('input,select,textarea');
      if(!el||!el.name)return;
      const t=(lab.childNodes[0]&&lab.childNodes[0].textContent||lab.textContent||'').replace(/\*/g,'').trim();
      if(t)labels[el.name]=t.split('\n')[0].trim();
    });
    form.querySelectorAll('fieldset legend').forEach(leg=>{
      const box=leg.closest('fieldset');
      const el=box&&box.querySelector('input[type=checkbox]');
      if(el&&el.name&&!labels[el.name])labels[el.name]=leg.textContent.trim();
    });
    const data=collect();
    for(const [k,v] of Object.entries(data)){
      if(v===false||v===''||(Array.isArray(v)&&!v.length))continue;
      const label=labels[k]||k;
      lines.push(label+': '+(Array.isArray(v)?v.join(', '):String(v)));
    }
    return lines.join('\n');
  }
  document.getElementById('printCopy').onclick=()=>{form.hidden=false;form.classList.add('print-only');const closed=[...document.querySelectorAll('details:not([open])')];closed.forEach(d=>d.open=true);window.print();closed.forEach(d=>d.open=false);form.hidden=true;form.classList.remove('print-only')};
  document.getElementById('downloadCopy').onclick=()=>{
    const ref=(document.getElementById('thanksRef').textContent||'application').replace(/[^A-Za-z0-9_-]+/g,'');
    const blob=new Blob([answersText()],{type:'text/plain;charset=utf-8'});
    const a=document.createElement('a');
    a.href=URL.createObjectURL(blob);
    a.download='Green-Facility-Employment-Application-'+(ref||'copy')+'.txt';
    document.body.appendChild(a);a.click();a.remove();
    setTimeout(()=>URL.revokeObjectURL(a.href),1000);
  };
})();
</script></body></html>