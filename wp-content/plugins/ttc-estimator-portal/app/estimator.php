<?php exit; // Served only through the logged-in /estimator/ page. ?>
<!DOCTYPE html>

<html lang="en"><head><meta charset="utf-8"/><meta content="width=device-width,initial-scale=1" name="viewport"/><meta name="robots" content="noindex,nofollow"/><meta name="theme-color" content="#143526"/><meta name="format-detection" content="telephone=no"/><link rel="apple-touch-icon" href="%%ASSET_GFICON%%"/><link rel="icon" href="%%ASSET_GFICON%%"/><title>Green Facility Site Assessment</title><link rel="preconnect" href="https://fonts.googleapis.com"/><link rel="preconnect" href="https://fonts.gstatic.com" crossorigin/><link href="https://fonts.googleapis.com/css2?family=Source+Sans+3:wght@400;500;600;700&display=swap" rel="stylesheet"/><link rel="stylesheet" href="%%ASSET_PORTALCSS%%"/><!--TTC_CONFIG--><style>
/* Estimator form — match job-report edit-block chrome */
main.page-shell{max-width:1274px;margin:28px auto;padding:0 20px 40px}
#jobClient{font-weight:700;color:var(--gf-ink)}
body.list-mode .job-state{display:none!important}
body.list-mode #form{display:none!important}
.job-state{display:flex;flex-wrap:wrap;gap:6px;margin-top:10px;align-items:center}
.list-view{max-width:1274px;width:100%;margin:8px auto 40px;padding:0 20px;box-sizing:border-box}
.list-view .tools-panel.surface,
.list-view .list-panel.surface{max-width:100%;box-sizing:border-box}
.list-view .list-panel.surface{overflow-x:auto}
.list-tools{display:flex;gap:8px;flex-wrap:wrap;align-items:center;margin:0 0 8px}
.list-tools input[type=search]{flex:1;min-width:200px}
#saveStatus:empty,.sync:empty,.panel-status:empty{display:none}
.titles{min-width:0;flex:1 1 280px}

#form.v15-form{
  display:flex;flex-direction:column;gap:18px;
  max-width:1274px;margin:0;padding:0;background:transparent;border:0;box-shadow:none
}
.v15-form > section,
.v15-form > article,
.v15-form > .form-end{
  background:rgba(252,253,251,.9);
  border:1px solid rgba(197,212,201,.7);
  border-radius:var(--gf-radius);
  box-shadow:var(--gf-shadow-sm);
  padding:18px 20px;
  margin:0
}
.v15-form h2{
  margin:0 0 14px;padding:0;border:0;
  font:700 20px/1.25 var(--font-display);
  letter-spacing:-.02em;color:var(--gf-forest)
}
.v15-form h3{
  margin:18px 0 10px;padding:0;border:0;
  font:700 16px/1.3 var(--font-display);color:var(--gf-pine)
}
.v15-form .muted{color:var(--gf-muted);font-size:13px;margin:0 0 12px}
.v15-form .grid{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px 16px;align-items:start}
.v15-form .grid > .field-span{grid-column:1/-1}
.v15-form .other-field,.v15-form .conditional-fields{display:flex;flex-direction:column;gap:4px;margin-top:8px;min-width:0}
.v15-form .other-field[hidden],.v15-form .conditional-fields[hidden]{display:none!important}
.v15-form .compactChoices{margin-top:0}
.v15-form details.compactChoices > summary{
  cursor:pointer;list-style:none;font-weight:500;color:var(--gf-ink);
  padding:11px 13px;border:1px solid #b7c8bc;border-radius:10px;background:#fff
}
.v15-form details.compactChoices > summary::-webkit-details-marker{display:none}
.v15-form details.compactChoices[open] > summary{border-bottom-left-radius:0;border-bottom-right-radius:0;border-bottom-color:var(--gf-line-soft)}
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
  color:var(--gf-ink);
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
  border:1px solid var(--gf-line-soft);border-radius:8px;
  display:flex;gap:8px;align-items:flex-start;background:#fff
}
.v15-form .checks input{width:auto;margin-top:2px}
.v15-form .photos{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:10px;margin-top:8px}
.v15-form .photos figure{margin:0;background:#fff;border:1px solid var(--gf-line-soft);border-radius:10px;padding:8px}
.v15-form .photos img{width:100%;height:160px;object-fit:contain;display:block}
.v15-form .serviceHead{
  display:flex;justify-content:space-between;align-items:center;gap:8px;
  margin:0;padding:2px 0;cursor:pointer;user-select:none
}
.v15-form .serviceHead h3{margin:0;flex:1 1 auto;min-width:0}
.v15-form .serviceBody{margin-top:12px}
.v15-form article.is-collapsed{padding:8px 12px}
.v15-form article.is-collapsed .serviceBody{display:none!important;margin:0}
.v15-form #items{display:flex;flex-direction:column;gap:8px;margin-top:12px}
.v15-form #items article{margin:0}
.v15-form #addAnother{display:block;width:max-content;margin:8px 0 0}
.v15-form .serviceToggle{
  color:var(--gf-pine);border-color:var(--gf-line);background:#fff
}
.v15-form .serviceToggle svg{transition:transform .18s ease}
.v15-form article.is-collapsed .serviceToggle svg{transform:rotate(-90deg)}
.v15-form .serviceHead .icon-btn.danger{cursor:pointer}

.v15-form .total{font-size:18px;font-weight:700;color:var(--gf-forest);margin:0 0 10px}
.v15-form .icon-btn{
  padding:8px;min-width:38px;height:38px;flex:none;
  display:inline-flex;align-items:center;justify-content:center
}
.v15-form .icon-btn svg{display:block;width:18px;height:18px}
.v15-form .icon-btn.danger{
  color:var(--gf-danger);border-color:rgba(176,42,55,.35);background:rgba(255,248,248,.96)
}
.v15-form .icon-btn.danger:hover{background:var(--gf-danger-soft)}
.v15-form .photo-remove{position:absolute;top:8px;right:8px}
.v15-form .photos figure{position:relative}
#gfConfirm{
  position:fixed;inset:0;z-index:120;
  display:flex;align-items:center;justify-content:center;
  padding:20px;background:rgba(12,28,20,.52);backdrop-filter:blur(3px)
}
#gfConfirm .box{
  width:100%;max-width:420px;margin:0;
  background:var(--gf-paper);border:1px solid var(--gf-line-soft);
  border-radius:16px;padding:22px 24px;
  box-shadow:0 24px 70px rgba(10,24,16,.28)
}
#gfConfirm .box h2{margin:0;font-size:20px;color:var(--gf-forest);font-family:var(--font-display)}
#gfConfirm .box p{margin:12px 0 0;color:var(--gf-muted);font-size:14px;line-height:1.45}
#gfConfirm .form-actions{justify-content:flex-end;margin-top:18px}
#gfConfirm button.remove{background:var(--gf-danger-soft);color:var(--gf-danger);border-color:#e6c4c1}
/* compactChoices chrome handled above */
.v15-form article{
  background:#fff;border:1px solid var(--gf-line-soft);border-radius:10px;
  box-shadow:none;padding:14px 16px;margin:12px 0 0
}
.v15-form #pricingToggle{
  width:100%;display:flex;align-items:center;justify-content:space-between;gap:10px;
  background:#fff;color:var(--gf-pine);border:1px solid var(--gf-line);
  text-align:left;font-weight:600
}
.v15-form #pricingToggle:hover{background:#f3f8f4;border-color:#b5c7ba}
.v15-form #pricingToggle .pricing-chevron{width:18px;height:18px;flex:none;transition:transform .18s ease}
#pricingSection.pricing-open #pricingToggle .pricing-chevron{transform:rotate(180deg)}
.v15-form #pricingCollapse{margin-top:16px}
.v15-form .printval{display:none}
.v15-form .form-end{display:flex;flex-wrap:wrap;gap:8px;align-items:center}
.v15-form button.remove{background:var(--gf-danger-soft);color:var(--gf-danger)}
.v15-form .admin-note{
  border:1px solid #b9d3c4;background:#edf6f0;padding:12px;border-radius:10px;color:#174c32;margin:12px 0
}
#meetSection{display:none!important}
#meetSection > .muted{max-width:68ch;margin-bottom:16px}
.meet-form{display:flex;flex-direction:column;gap:18px}
.meet-when{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:12px 16px}
.meet-who{display:flex;flex-direction:column;gap:14px}
.meet-pair{display:grid;grid-template-columns:repeat(2,minmax(0,1fr));gap:12px 16px;position:relative;z-index:6}
.meet-when .fld > label,.meet-who .fld > label{margin-top:0}
.meet-pick{position:relative}
.meet-combo{position:relative;padding-right:36px}
.v15-form .meet-combo-chev{
  position:absolute;right:6px;top:50%;transform:translateY(-50%);
  width:28px;height:28px;padding:0;border:0;border-radius:8px;
  background:transparent;box-shadow:none
}
.v15-form .meet-combo-chev:hover{background:#f3faf5}
.meet-pick-chev{display:block;width:10px;height:10px;margin:0 auto;border-right:2px solid #5c6f64;border-bottom:2px solid #5c6f64;transform:translateY(-2px) rotate(45deg)}
#meetPeople .meet-pick-menu{
  position:absolute;z-index:8;left:0;right:0;top:calc(100% + 4px);
  display:flex;flex-direction:column;gap:2px;margin:0;padding:6px;
  background:#fff;border:1px solid #b7c8bc;border-radius:10px;
  box-shadow:0 10px 28px rgba(20,53,38,.14);max-height:280px;overflow:auto
}
#meetPeople .meet-pick-menu[hidden]{display:none!important}
#meetPeople .meet-pick-menu label{
  margin:0;padding:8px 10px;border:0;border-radius:8px;background:transparent;
  font-weight:500;align-items:flex-start
}
#meetPeople .meet-pick-menu label[hidden]{display:none!important}
#meetPeople .meet-pick-menu label:hover,#meetPeople .meet-pick-menu label.is-on{background:#f3faf5}
#meetPeople .meet-pick-menu label.is-on{background:#e7f3ea}
#meetPeople .meet-pick-empty{margin:0;padding:8px 10px}
.v15-form .meet-add-mail{
  width:100%;text-align:left;background:transparent;color:var(--gf-forest);
  font-weight:600;border:0;border-radius:8px;padding:8px 10px;box-shadow:none
}
.v15-form .meet-add-mail:hover{background:#f3faf5;color:var(--gf-forest)}
.v15-form .meet-add-mail[hidden]{display:none!important}
.v15-form .meet-combo .mail-pill-input{flex-basis:80px;min-width:80px}
.meet-person-name{display:block;font-weight:600;line-height:1.3}
.meet-person-mail{display:block;margin-top:1px;font-weight:400;color:var(--gf-muted);font-size:12.5px;line-height:1.35;overflow-wrap:anywhere}
.mail-pills{
  display:flex;flex-wrap:wrap;align-items:center;gap:6px;width:100%;
  min-height:46px;padding:6px 8px;box-sizing:border-box;
  background:#fff;border:1px solid #b7c8bc;border-radius:10px
}
.mail-pills:focus-within{border-color:var(--gf-leaf);box-shadow:0 0 0 3px rgba(71,132,59,.18)}
.mail-pill{
  display:inline-flex;align-items:center;gap:4px;max-width:100%;
  padding:4px 4px 4px 10px;border-radius:999px;
  background:#e7f3ea;color:var(--gf-forest);font-size:13.5px;font-weight:600;line-height:1.3
}
.mail-pill>span{overflow-wrap:anywhere}
.v15-form .mail-pill-x{
  width:20px;height:20px;padding:0;border:0;border-radius:50%;
  background:transparent;color:var(--gf-pine);font:600 15px/1 var(--font-ui);box-shadow:none
}
.v15-form .mail-pill-x:hover{background:#d3e8d8;color:var(--gf-forest)}
.v15-form .mail-pill-input{
  flex:1 1 180px;min-width:160px;width:auto;max-width:none;
  border:0!important;box-shadow:none!important;background:transparent!important;
  border-radius:0!important;padding:6px 4px!important
}
.v15-form .mail-pill-input:focus{outline:0;box-shadow:none!important}
.v15-form .meet-preview{
  display:grid;grid-template-columns:minmax(0,1.15fr) minmax(220px,.85fr);
  gap:4px 28px;margin:0;padding:18px 20px 14px;
  border:1px solid #d3e4d8;border-radius:12px;background:#f4faf6
}
.meet-kicker{margin:0 0 4px;font-size:13px;font-weight:600;color:var(--gf-muted)}
.v15-form .meet-preview .meet-title{margin:0 0 8px;font-size:20px;line-height:1.3;color:var(--gf-forest);font-family:var(--font-display)}
.meet-line{margin:0 0 4px;font-size:14px;line-height:1.45}
.meet-invited{margin:0;padding:0;list-style:none;display:flex;flex-direction:column;gap:10px}
.meet-invited li{display:flex;align-items:flex-start;justify-content:space-between;gap:10px;font-size:14px;line-height:1.35}
.meet-invited li>div{min-width:0}
.meet-invited span{display:block;margin-top:1px;color:var(--gf-muted);font-size:12.5px;overflow-wrap:anywhere}
.v15-form .meet-invited-x{
  flex:0 0 auto;width:22px;height:22px;margin-top:1px;padding:0;border:0;border-radius:50%;
  background:transparent;color:var(--gf-pine);font:600 16px/1 var(--font-ui);box-shadow:none
}
.v15-form .meet-invited-x:hover{background:#d3e8d8;color:var(--gf-forest)}
.v15-form .meet-preview .meet-ready{
  grid-column:1/-1;margin:8px 0 0;padding-top:12px;
  border-top:1px solid #d3e4d8;font-size:13px;font-weight:600;color:var(--gf-pine)
}
@media(max-width:980px){
  .v15-form .meet-preview{grid-template-columns:1fr}
}
@media(max-width:650px){
  main.page-shell{margin:0;padding:56px 12px 28px}
  #form.v15-form{gap:14px}
  .v15-form > section,.v15-form > article,.v15-form > .form-end{padding:14px 16px;border-radius:12px}
  .v15-form .grid,.v15-form .photos,.meet-when,.meet-pair,.v15-form .meet-preview{grid-template-columns:1fr}
}
.print-mast,.print-foot{display:none}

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
  border:1px solid var(--gf-line);border-radius:999px;overflow:hidden;background:#fff
}
.view-switch button{
  appearance:none;margin:0;border:0;border-radius:0;padding:6px 12px;
  font:600 12px/1.2 var(--font-ui);letter-spacing:.04em;text-transform:uppercase;
  background:transparent;color:var(--gf-muted);cursor:pointer;min-width:44px
}
.view-switch button.on{background:var(--gf-forest);color:#fff}
.view-switch button:not(.on):hover{background:rgba(20,53,38,.06);color:var(--gf-pine)}
body.list-mode .view-switch{display:none!important}
body.list-mode #stepperBar,body.list-mode #stepNav{display:none!important}

/* V2 stepper */
#stepperBar{
  display:none;gap:8px;flex-wrap:wrap;align-items:center;
  padding:14px 16px;margin:0 0 14px;
  background:rgba(252,253,251,.9);border:1px solid rgba(197,212,201,.7);
  border-radius:var(--gf-radius);box-shadow:var(--gf-shadow-sm)
}
body.form-v2:not(.list-mode) #stepperBar{display:flex}
.step-pill{
  appearance:none;border:1px solid var(--gf-line);background:#fff;color:var(--gf-muted);
  border-radius:999px;padding:7px 12px;font:600 12.5px/1.2 var(--font-ui);cursor:pointer
}
.step-pill:hover{border-color:#b5c7ba;color:var(--gf-pine)}
.step-pill.on{background:var(--gf-forest);border-color:var(--gf-forest);color:#fff}
.step-pill.done{color:var(--gf-pine);border-color:#b5c7ba;background:#f3f8f4}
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
@media print{
  @page{size:A4;margin:12mm 14mm 16mm}
  .portal,.portal-menu-btn,.portal-scrim,.page-head,.noprint,#savedPanel,#stepperBar,#stepNav,#gfToasts,#gfConfirm,
  button,input,textarea,select,.muted,.checks,.mail-pills,.compactChoices>summary,.serviceHead .icon-btn{display:none!important}
  body{background:#fff!important;color:#1a2b22}
  main.page-shell{margin:0;padding:0;max-width:none}
  #form.v15-form{display:block!important;gap:0;max-width:none;padding-bottom:10mm}
  body.form-v2 #form.v15-form>section[data-step]{display:block!important}
  .v15-form article.is-collapsed .serviceBody{display:block!important}
  .print-mast{
    display:flex!important;align-items:center;justify-content:space-between;gap:8mm;
    margin:0 0 5mm;padding:0 0 3mm;border-bottom:2pt solid #47843b
  }
  .print-mast img{width:64mm;height:auto}
  .print-mast-meta{text-align:right}
  .print-mast .kicker{margin:0;font-size:8pt;font-weight:700;letter-spacing:.14em;text-transform:uppercase;color:#47843b}
  #printJob{margin:1mm 0 0;font-size:14pt;font-weight:700;color:#143526}
  #printClient,#printWhen{margin:1mm 0 0;font-size:10pt;color:#1c4632}
  #printClient:empty,#printWhen:empty{display:none}
  .v15-form>section,.v15-form>article,.v15-form>.form-end,.v15-form article{
    background:transparent!important;border:0!important;box-shadow:none!important;border-radius:0!important
  }
  .v15-form>section{padding:0!important;margin:0 0 2mm!important}
  .v15-form h2{
    font-size:13pt!important;line-height:1.2;color:#143526!important;
    margin:5mm 0 2mm!important;padding:0 0 1.4mm!important;border-bottom:1.25pt solid #143526!important;
    page-break-after:avoid
  }
  .v15-form h3{font-size:11pt!important;color:#1c4632!important;margin:3mm 0 1.5mm!important;page-break-after:avoid}
  .v15-form .grid{display:block!important}
  .v15-form .fld{
    display:grid!important;grid-template-columns:52mm 1fr;column-gap:4mm;align-items:start;
    border-bottom:0.4pt solid #e3ece6;padding:1.5mm 0;break-inside:avoid
  }
  .v15-form .fld.print-empty{display:none!important}
  .v15-form .fld>.other-field,.v15-form .fld>.conditional-fields{grid-column:1/-1;margin:0}
  .v15-form .fld>label{margin:0;font-size:8pt;font-weight:700;color:#1c4632}
  .v15-form .printval{display:block;margin:0;font-size:10pt;line-height:1.4;color:#1a2b22;white-space:pre-wrap}
  .v15-form #items{display:block;margin:0}
  .v15-form #items article{margin:3mm 0 0!important;padding:0!important}
  .v15-form .serviceHead{padding:0;cursor:default}
  .v15-form .serviceBody{margin-top:1mm}
  .v15-form .total{font-size:10pt!important;font-weight:700;color:#143526;margin:2mm 0}
  #summary p{margin:1mm 0;font-size:10pt}
  #summary .total{border-top:1pt solid #143526;padding-top:2mm;margin-top:2mm}
  .v15-form .photos{display:grid!important;grid-template-columns:1fr 1fr;gap:4mm;margin-top:2mm}
  .v15-form .photos figure{border:0.6pt solid #d3e0d6;border-radius:0;padding:2mm;break-inside:avoid;background:#fff}
  .v15-form .photos img{height:46mm;object-fit:contain}
  .v15-form .photos .printval{margin-top:1.5mm;font-size:8.5pt}
  .admin-note{border:0.6pt solid #d3e0d6;background:#f4f7f5;color:#1a2b22;font-size:9pt;padding:3mm;margin:3mm 0}
  .print-foot{
    display:flex!important;justify-content:space-between;gap:8mm;
    position:fixed;left:0;right:0;bottom:0;
    border-top:0.6pt solid #d3e0d6;padding-top:2mm;
    font-size:8pt;color:#5c6f64
  }
}
</style></head><body><button type="button" id="portalMenuBtn" class="portal-menu-btn hidden" aria-controls="portalBar" aria-expanded="false">Menu</button><div id="portalScrim" class="portal-scrim" hidden></div><aside id="portalBar" class="portal hidden" aria-label="Staff portal"><div class="portal-brand"><img src="%%ASSET_GFLOGO%%" data-asset="gflogo" alt="Green Facility"/></div><div class="portal-in"><nav id="portalNav" aria-label="Tools"></nav><div id="userbar" class="hidden"><span id="userMark" aria-hidden="true"></span><span class="user-meta"><span id="userName"></span><span id="userRole"></span></span><a id="logoutLink" href="#">Sign out</a></div></div></aside><main class="page-shell">
<header class="page-head"><div class="titles"><div class="crumb-row"><nav class="crumb" aria-label="Breadcrumb"><button type="button" class="crumb-link" id="crumbParent">Estimator</button><span class="crumb-sep" aria-hidden="true">/</span><span class="crumb-current" id="crumbCurrent">New Estimator</span></nav><div class="view-switch noprint" role="group" aria-label="Form layout version"><button type="button" id="viewV1" data-view="v1" class="on" aria-pressed="true">V1</button><button type="button" id="viewV2" data-view="v2" aria-pressed="false">V2</button></div></div><h1 id="jobNo">New Estimator</h1><p class="jobline" id="pageSub"><span id="jobClient"></span><span id="jobSite"></span></p><div class="job-state"><p id="saveStatus" role="status"></p><p id="syncState" class="sync" role="status"></p></div></div><div class="page-actions" id="pageActions"></div></header>
<section id="savedPanel" class="list-view hidden" aria-labelledby="jobNo"><section class="tools-panel surface" aria-label="Search saved jobs"><div class="tools list-tools"><input type="search" id="savedSearch" placeholder="Search by job number, client or site" aria-label="Search saved jobs"/></div></section><section class="list-panel surface" aria-label="Saved jobs"><p id="panelStatus" class="panel-status" role="status" hidden></p><table class="data-table"><thead><tr><th scope="col">No.</th><th scope="col">Client</th><th scope="col">Site</th><th scope="col">Date</th><th scope="col" id="filledByHead" hidden>Filled by</th><th scope="col">Actions</th></tr></thead><tbody id="savedList"></tbody></table></section></section>
<div id="stepperBar" class="noprint" role="tablist" aria-label="Form steps" hidden></div><div id="form" class="v15-form"><header id="printMast" class="print-mast"><img src="%%ASSET_GFLOGO%%" alt="Green Facility"/><div class="print-mast-meta"><p class="kicker">Site assessment</p><p id="printJob"></p><p id="printClient"></p><p id="printWhen"></p></div></header><section data-step="1" class="step-active"><h2>1. Client &amp; site details</h2><div id="client" class="grid"></div></section><section data-step="2"><h2>2. Add services / separate quotation items</h2><p class="muted">Choose the first service below. Use + Add Another Service to create a separate assessment for the same client.</p><div class="noprint"><select id="pick"><option value="">Choose a service to add...</option></select></div><div id="items"></div><button id="addAnother" class="noprint" type="button" hidden>+ Add Another Service</button></section><section data-step="3"><h2>3. Site-wide requirements</h2><div id="site" class="grid"></div><div id="docs"></div></section><section data-step="4"><h2>4. Office summary</h2><div id="summary"></div><p class="muted">Labour hours are person-hours, not elapsed job duration. Each service is assessed separately.</p><div id="office"></div></section><section id="pricingSection" class="noprint" data-step="5"><h2>5. Office use only  -  pricing</h2><button id="pricingToggle" type="button" aria-expanded="false" aria-controls="pricingBody"><span>Office pricing</span><svg class="pricing-chevron" viewBox="0 0 24 24" aria-hidden="true"><path fill="currentColor" d="M7.41 8.59 12 13.17l4.59-4.58L18 10l-6 6-6-6z"/></svg></button><div id="pricingBody" hidden><div id="pricingMeta" class="grid"></div><p>Include travel hours and accommodation in the service price. Select whether machine hire is required and whether it is included or charged separately. </p><p class="admin-note"><strong>Important Note for Admin:</strong> All prices provided in this form are exclusive of GST. Admin must add the applicable GST when preparing the official client quotation or proposal. Ensure any separately charged equipment hire is also included before calculating GST.</p><div id="pricing"></div><button type="button" class="secondary" id="pricingCollapse">Collapse</button></div></section><section data-step="6" id="meetSection"><h2>6. Schedule meeting</h2><p class="muted">Saving this form books the meeting and emails the invite to the people below.</p><div id="meet" class="grid"></div><div id="meetPreview" class="meet-preview noprint" aria-live="polite"></div><p id="meetResult" class="note" hidden></p></section><div id="endActions" class="form-end noprint">
<button type="button" class="primary" onclick="saveNow()">Save</button>
<button type="button" class="secondary" onclick="clearForm()">Clear form</button>
</div><div id="stepNav" class="noprint" hidden><button type="button" class="secondary" id="stepBack">Back</button><button type="button" class="primary" id="stepNext">Next</button></div>
<footer class="print-foot"><span>Green Facility Pty Ltd · Quality · Maintenance · Compliance</span><span>Site assessment</span></footer>
</div>
</main>

<script>
let pending=0;var restoring=false;

const VIEW_KEY='ttc-estimator-form-view';
const MEET_ON=false;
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
function setPricingOpen(open){
  const body=document.getElementById('pricingBody');
  const tog=document.getElementById('pricingToggle');
  const sec=document.getElementById('pricingSection');
  if(body)body.hidden=!open;
  if(tog)tog.setAttribute('aria-expanded',String(!!open));
  if(sec)sec.classList.toggle('pricing-open',!!open);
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
  if(formStep===5)setPricingOpen(true);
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
function askConfirm(title,message,yes){
  let old=document.getElementById('gfConfirm');if(old)old.remove();
  let ov=document.createElement('div');ov.id='gfConfirm';ov.className='overlay';ov.setAttribute('role','dialog');ov.setAttribute('aria-modal','true');ov.setAttribute('aria-labelledby','gfConfirmTitle');
  let box=document.createElement('div');box.className='box';
  let head=document.createElement('div');head.className='box-head';
  let h=document.createElement('h2');h.id='gfConfirmTitle';h.textContent=title||'Confirm';
  head.append(h);
  let p=document.createElement('p');p.textContent=message;
  let acts=document.createElement('div');acts.className='form-actions';
  let y=document.createElement('button');y.type='button';y.className='remove';y.textContent='Remove';
  let n=document.createElement('button');n.type='button';n.className='secondary';n.textContent='Cancel';
  const close=()=>ov.remove();
  y.onclick=()=>{close();yes()};n.onclick=close;ov.addEventListener('click',e=>{if(e.target===ov)close()});
  acts.append(n,y);box.append(head,p,acts);ov.append(box);document.body.append(ov);y.focus();
}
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
function removeService(a){
  const go=()=>{delete prices[a.dataset.key];a.remove();summary();markDirty()};
  if(!serviceHasData(a)){go();return}
  askConfirm('Remove service','Remove this service and its office pricing? This cannot be undone.',go);
}
let activeStatus='In Progress';
let meetingBooked=null,meetingStaffWanted=null,meetStaff=[],meetConnected=null;

/* ---------- V15 Internal Quotation Form (form builders only) ---------- */
const catalog={"Window Cleaning": {"options": {"Service": ["External only", "Internal only", "Both"], "Scope suggestions": ["Flyscreens", "Balcony glass", "Balustrades", "Frames and tracks", "Cobweb removal"]}, "fields": []}, "Carpet Cleaning": {"options": {"Method": ["Hot water extraction", "Low moisture", "Spot treatment"]}, "fields": []}, "Kitchen Cleaning": {"options": {"Service": ["Kitchen deep cleaning", "Kitchen high cleaning"], "Scope": ["Ceiling", "Walls", "Floors", "Benchtops", "External equipment surfaces", "Stainless steel", "High-level surfaces", "Hood exterior", "Filters"]}, "fields": []}, "Laundry Duct Cleaning": {"options": {"Scope": ["Dryer ducts", "Lint removal", "External vents", "Accessible duct sections"]}, "fields": []}, "Kitchen Exhaust Cleaning": {"options": {"Scope": ["Canopy", "Filters", "Accessible ductwork", "Exhaust fan", "Discharge point"]}, "fields": []}, "Hard Floor Deep Cleaning": {"options": {"Floor type": ["Timber", "Tile", "Vinyl", "Concrete", "Stone", "Other"], "Scope": ["Machine scrub", "Grout cleaning", "Polishing", "Deep cleaning"]}, "fields": []}, "Strip and Seal": {"options": {"Floor type": ["Vinyl sheet", "Vinyl composition tile (VCT)", "Linoleum", "Timber", "Terrazzo", "Sealed concrete", "Rubber", "Other / verify suitability"], "Condition": ["Worn coating", "Heavy buildup", "Scratches", "Uneven finish"]}, "fields": []}, "Gutter Cleaning": {"options": {"Scope": ["Gutters", "Downpipe clearing", "Debris removal"], "Access": ["Ladder", "EWP", "Ground-based vacuum", "Roof access assessment"]}, "fields": []}, "Building Wash": {"options": {"Scope": ["External walls", "External windows", "Eaves", "Cladding", "Cobweb removal"], "Method": ["Soft wash", "Pressure wash", "Manual cleaning"]}, "fields": []}, "Chair Cleaning": {"options": {"Type": ["Fabric", "Vinyl", "Leather", "Other"], "Scope": ["Seat", "Back", "Armrests", "Spot treatment", "Fabric protection"]}, "fields": []}, "Curtain Cleaning": {"options": {"Method": ["On-site", "Off-site", "To be assessed"], "Fabric": ["Wool", "Velvet", "Cotton", "Polyester", "Unknown"]}, "fields": []}, "Pressure Washing": {"options": {"Surface": ["Concrete", "Pavers", "Tiles", "Walls", "Other"], "Condition": ["Moss", "Algae", "Oil", "General dirt"]}, "fields": []}, "Car Park Cleaning": {"options": {"Location": ["External", "Internal basement", "Both"], "Scope": ["Sweeping", "Machine scrubbing", "Pressure washing", "Oil spot treatment"], "Equipment": ["Ride-on scrubber", "Rotary scrubber", "Sweeper", "Pressure washer"]}, "fields": []}, "Solar Panel Cleaning": {"options": {"Access": ["Ground mounted", "Roof mounted", "EWP", "Water-fed pole"]}, "fields": []}, "Regular Commercial Cleaning": {"options": {"Frequency": ["Daily", "Weekly", "Fortnightly", "Monthly", "Other"], "Areas": ["Amenities", "Offices", "Common areas", "Kitchenettes", "Floors", "Bins"]}, "fields": []}, "Other Service": {"options": {}, "fields": ["Service name"]}}; const $=x=>document.getElementById(x);let seq=0;let prices={};function el(t,txt){let n=document.createElement(t);if(txt)n.textContent=txt;return n}function currency(i){i.classList.add('currencyInput');i.parentElement.classList.add('currencyField')}function field(parent,name,type='text',opts=[]){let w=el('div'),l=el('label',name),i=el(type==='textarea'?'textarea':type==='select'?'select':'input');w.classList.add('fld');i.dataset.name=name;if(type==='select'){['',...opts].forEach(x=>{let o=el('option',x||'Select / not assessed');o.value=x;i.append(o)})}else if(type!=='textarea'){i.type=type;if(type==='number'){i.min=0;i.step='any'}}if(type==='textarea')w.classList.add('field-span');w.append(l,i);parent.append(w);i.addEventListener('input',summary);return i}function checks(parent,name,opts){let w=el('div'),g=el('div');w.classList.add('fld');g.className='checks';w.append(el('label',name),g);opts.forEach(x=>{let l=el('label'),i=el('input');i.type='checkbox';i.dataset.name=name+' | '+x;l.append(i,document.createTextNode(' '+x));g.append(l)});if(parent.classList.contains('grid')||parent.id==='site'||parent.id==='docs')w.classList.add('field-span');parent.append(w);if(parent.id==='site'||parent.id==='docs'){let d=el('details'),sm=el('summary','Select applicable options');d.className='compactChoices';g.replaceWith(d);d.append(sm,g);let update=()=>{let selected=[...g.querySelectorAll('input:checked')].map(i=>i.dataset.name.split(' | ')[1]);sm.textContent=selected.length?selected.join(', '):'Select applicable options'};g.addEventListener('change',update);}return w}function fields(parent,names){names.forEach(x=>field(parent,x))}fields($('client'),['Client / Facility','Site address','Contact person']);const position=field($('client'),'Contact Person Position','select',['General Manager','Facility Manager','Maintenance Manager','Maintenance Officer','Operations Manager','Site Manager','Building Manager','Property Manager','Village Manager','Clinical Manager','Administration Officer','Business Manager','School Principal','Other']);let positionOther=el('div');positionOther.className='other-field';position.parentElement.append(positionOther);const otherPosition=field(positionOther,'Specify Position');function positionVisibility(){positionOther.hidden=position.value!=='Other';}position.addEventListener('change',positionVisibility);positionVisibility();fields($('client'),['Phone','Email','Estimator','Reference / job number']);field($('client'),'Inspection date','date');field($('client'),'Preferred service date / frequency').parentElement.classList.add('field-span');function conditional(parent,control,allowed,build){let host=control.parentElement||parent;host.classList.add('field-span');let w=el('div');w.className='conditional-fields';host.append(w);build(w);let update=()=>w.hidden=!allowed.includes(control.value);control.addEventListener('change',update);control.addEventListener('input',update);update();return w}function otherCheck(parent,title,opts){let wrap=checks(parent,title,[...opts,'Other']);let c=[...wrap.querySelectorAll('[data-name]')].find(i=>i.dataset.name===title+' | Other');let w=el('div');w.className='other-field';wrap.append(w);field(w,title+'  -  specify other');let update=()=>w.hidden=!c.checked;c.addEventListener('change',update);update()}
for(let n of ['Site access available','Parking / loading available','Water available','Power available'])field($('site'),n,'select',['Yes','No','Restricted','To be confirmed']);otherCheck($('site'),'Working hours',['Business hours','After hours','Weekends','Restricted hours']);otherCheck($('site'),'Resident restrictions',['Occupied areas','Resident movement','Noise restrictions','Infection control','None']);let tr=field($('site'),'Additional travel required','select',['Yes','No','To be confirmed']);conditional($('site'),tr,['Yes'],w=>field(w,'Total combined staff travel hours','number'));let ac=field($('site'),'Accommodation required','select',['Yes','No','To be confirmed']);conditional($('site'),ac,['Yes'],w=>{field(w,'Accommodation days','number');field(w,'Accommodation nights','number')});otherCheck($('site'),'Site hazards / controls',['Working at heights','Slips / trips','Electrical hazards','Chemicals','Suspected asbestos','Residents / public access','Manual handling','Isolation / barricades','PPE','Traffic control']);otherCheck($('site'),'Client responsibilities',['Provide access','Move furniture','Clear work areas','Provide water / power','Notify residents','Arrange shutdown','Provide parking']);field($('site'),'Additional site-wide notes','textarea');$('docs').append(el('h3','Company documents  -  send with proposal'));otherCheck($('docs'),'Company documents',['SWMS','SOP','Public Liability','Workers Compensation','ISO 9001','ISO 45001']);$('docs').append(el('h3','Field staff documents'));otherCheck($('docs'),'Staff documents',['Site Induction','Police Check','Working With Children Check','Updated Flu Vaccine Certificate','COVID Vaccine Certificate']);otherCheck($('docs'),'Site Induction / Does the Client Use a Compliance System?',['Rapid Global','Smartek','Cm3','Conserve','LinkSafe','Avetta','Site-specific induction','Coupa','Task flo','Programmed Facility Management','FM Clarity','Ideagen']);field($('office'),'Management notes / follow-up','textarea');fields($('pricingMeta'),['Pricing completed by','Position']);field($('pricingMeta'),'Pricing date','date');$('pricingToggle').onclick=()=>setPricingOpen($('pricingBody').hidden);
$('pricingCollapse').onclick=()=>{setPricingOpen(false);$('pricingToggle').scrollIntoView({block:'nearest',behavior:'smooth'})};Object.keys(catalog).forEach(x=>{let o=el('option',x);o.value=x;$('pick').append(o)});function setServiceCollapsed(a,collapsed){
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
let g=el('div');g.className='grid';body.append(g);if(name==='Other Service')field(body,'Service name').placeholder='Enter custom service name';field(body,'Areas','textarea').placeholder='List the areas included in this quotation';field(g,'Overall condition','select',['Light','Moderate','Heavy','Severe','Not assessed']);let c=catalog[name];Object.entries(c.options).forEach(([k,v])=>{if(['Service','Location','Frequency'].includes(k)||(name==='Curtain Cleaning'&&k==='Method'))field(body,k,'select',v);else checks(body,k,v)});if(name==='Curtain Cleaning'){let m=body.querySelector('[data-name=Method]');conditional(body,m,['On-site','Off-site'],w=>{field(w,'Number of rooms','number');field(w,'Number of curtains','number')})}if(name==='Gutter Cleaning'){field(body,'Gutter guards installed','select',['Yes','No','Partial','Not verified']);field(body,'Anchor points installed','select',['Yes','No','Not verified']);field(body,'Anchor point inspection status','select',['Current','Expired','Not available','Not verified']);field(body,'Anchor inspection date / evidence')}field(body,'Scope of Work','textarea').placeholder='Describe exactly what needs to be cleaned and the work required';field(body,'Additional Site Notes','textarea').placeholder='Any notes related to the site, access, client requirements or restrictions';let labor=el('div');labor.className='grid';body.append(labor);field(labor,'Estimated Total Job Hours','number');if(['Window Cleaning','Kitchen Cleaning','Laundry Duct Cleaning','Kitchen Exhaust Cleaning','Gutter Cleaning','Building Wash','Curtain Cleaning','Pressure Washing','Solar Panel Cleaning','Other Service'].includes(name)){let e=field(labor,'EWP required','select',['Yes','No','To be confirmed']);conditional(body,e,['Yes'],w=>{field(w,'EWP type','select',['Scissor lift','Boom lift','Vertical mast lift','Other']);field(w,'EWP size / working height');field(w,'EWP quantity','number');field(w,'EWP hire duration');field(w,'EWP other details')})}let eq=field(labor,'Equipment hire required','select',['Yes','No']);conditional(body,eq,['Yes'],w=>otherCheck(w,'Equipment required',['Boom Lift','Scissor Lift','Ride-on Scrubber','Cherry Picker']));let t=el('p');t.className='total';body.append(t);let f=el('input');f.type='file';f.accept='image/*';f.multiple=true;let ph=el('div');ph.className='photos';body.append(el('label','Site photographs'),f,ph);function render(){ph.replaceChildren();a.photos.forEach((x,i)=>{let fig=el('figure'),im=el('img');im.src=x.src;let cap=el('input');cap.value=x.caption||'';cap.placeholder='Photo caption';cap.oninput=()=>x.caption=cap.value;let b=document.createElement('button');b.type='button';b.className='secondary icon-btn danger photo-remove';b.title='Remove photo';b.setAttribute('aria-label','Remove photo');b.innerHTML=ICO_TRASH;b.onclick=()=>{a.photos.splice(i,1);render();markDirty()};fig.append(im,cap,b);ph.append(fig)})}f.onchange=async()=>{for(let file of f.files){let src=await new Promise((resolve,reject)=>{let reader=new FileReader();reader.onload=()=>resolve(reader.result);reader.onerror=reject;reader.readAsDataURL(file)});a.photos.push({src,caption:file.name})}f.value='';render();markDirty()};$('items').append(a);if(data){let v={...data.values};for(let [old,key] of [['Areas / rooms / buildings','Areas'],['Estimator scope of work / inclusions','Scope of Work'],['Exclusions / assumptions / notes','Additional Site Notes']])if(!(key in v))v[key]=v[old]||'';if(!('Estimated Total Job Hours' in v))v['Estimated Total Job Hours']=(+v['Number of technicians']||0)*(+v['Hours per technician']||0)+(+v['Additional person-hours']||0);restore(a,v);a.photos=data.photos||[];render()}summary()}function values(p){return Object.fromEntries([...p.querySelectorAll('[data-name]')].map(i=>[i.dataset.name,i.type==='checkbox'?i.checked:i.value]))}function restore(p,v){p.querySelectorAll('[data-name]').forEach(i=>{if(v&&i.dataset.name in v){if(i.type==='checkbox')i.checked=!!v[i.dataset.name];else i.value=v[i.dataset.name]}});p.querySelectorAll('select,input[type=checkbox]').forEach(i=>i.dispatchEvent(new Event('change',{bubbles:true})))}function summary(){let s=$('summary');s.replaceChildren();let total=0;let articles=[...document.querySelectorAll('#items article')];articles.forEach((a,index)=>{let v=values(a),n=Math.max(0,+v['Estimated Total Job Hours']||0),name=a.dataset.service==='Other Service'?(v['Service name']||'Other Service'):a.dataset.service;a.querySelector('h3').textContent='Service '+(index+1)+'  -  '+name;a.querySelector('.total').textContent=n.toFixed(2)+' labour hours';s.append(el('p','Service '+(index+1)+'  -  '+name+': '+n.toFixed(2)+' labour hours'));total+=n});let t=el('p','Combined labour: '+total.toFixed(2)+' hours');t.className='total';s.append(t);$('addAnother').hidden=!articles.length;renderPricing(articles);}function renderPricing(articles){let p=$('pricing');let keys=articles.map(a=>a.dataset.key).join(',');if(p.dataset.keys===keys){articles.forEach((a,i)=>{let h=p.children[i]?.querySelector('h3');if(h)h.textContent=a.querySelector('h3').textContent});return}p.dataset.keys=keys;p.replaceChildren();articles.forEach(a=>{let k=a.dataset.key,v=prices[k]||(prices[k]={}),w=el('article');w.append(el('h3',a.querySelector('h3').textContent));let g=el('div');g.className='grid';w.append(g);let total=el('p');if(!v['Machine hire required']&&(v['Separate machine hire description']||+v['Separate machine hire price'])){v['Machine hire required']='Yes';v['Machine hire charging']='Charged separately'}function bind(parent,n,t,opts=[]){let i=field(parent,n,t,opts);i.value=v[n]||'';i.addEventListener('input',()=>{v[n]=i.value;calc()});i.addEventListener('change',()=>{v[n]=i.value;calc()});return i}let servicePrice=bind(g,'Service price','number');currency(servicePrice);servicePrice.parentElement.querySelector('label').textContent='Service price ($)';let required=bind(g,'Machine hire required','select',['Yes','No']);let machine=bind(g,'Separate machine hire description','text');machine.parentElement.querySelector('label').textContent='Machine required (type / size / quantity)';let charging=bind(g,'Machine hire charging','select',['Included in service price','Charged separately']);let hire=bind(g,'Separate machine hire price','number');hire.parentElement.querySelector('label').textContent='Additional machine hire price ($, excluding GST)';currency(hire);bind(g,'Office pricing notes','textarea');function calc(){let yes=required.value==='Yes',extra=yes&&charging.value==='Charged separately';machine.parentElement.hidden=!yes;charging.parentElement.hidden=!yes;hire.parentElement.hidden=!extra;let amount=(+v['Service price']||0)+(extra?(+v['Separate machine hire price']||0):0);total.textContent='Final price (excluding GST): $'+amount.toFixed(2)}w.append(total);p.append(w);calc()})}function state(){return {version:1,assessmentStatus:activeStatus,prices,pricingMeta:values($('pricingMeta')),client:values($('client')),site:values($('site')),docs:values($('docs')),office:values($('office')),meeting:values($('meet')),meetingBooked,items:[...document.querySelectorAll('#items article')].map(a=>({service:a.dataset.service,key:a.dataset.key,values:values(a),photos:a.photos}))}}function save(){const a=el('a');a.href=URL.createObjectURL(new Blob([JSON.stringify(state())],{type:'application/json'}));a.download='GF Estimator - '+(values($('client'))['Client / Facility']||'Draft')+'.json';a.click();setTimeout(()=>URL.revokeObjectURL(a.href),1000);notice('Download completed')}async function load(i){try{if(!i.files[0])return;const d=JSON.parse(await i.files[0].text());if(d.version!==1||!Array.isArray(d.items))throw Error('Invalid draft');applyDraft(d);markDirty();notice('Imported draft')}catch(e){notice('Unable to open draft: '+e.message,true)}finally{i.value=''}}function printDate(v){const m=/^(\d{4})-(\d{2})-(\d{2})$/.exec(v||'');if(!m)return v||'';const months=['January','February','March','April','May','June','July','August','September','October','November','December'];return (+m[3])+' '+months[+m[2]-1]+' '+m[1]}
function printCopy(includePricing=false){
  const wasHidden=$('pricingBody').hidden;
  if(includePricing)$('pricingBody').hidden=false;
  const closed=[...document.querySelectorAll('.compactChoices:not([open])')];
  closed.forEach(d=>d.open=true);
  const folded=[...document.querySelectorAll('#items article.is-collapsed')];
  folded.forEach(a=>a.classList.remove('is-collapsed'));
  $('pricingSection').classList.toggle('noprint',!includePricing);
  const renamed=[];
  document.querySelectorAll('#form > section > h2').forEach(h=>{
    const t=h.textContent;
    const next=t.startsWith('2.')?'2. Services':t.startsWith('5.')?'5. Pricing':t;
    if(next!==t){renamed.push([h,t]);h.textContent=next;}
  });
  const cv=values($('client'));
  const client=(cv['Client / Facility']||'').trim();
  const site=(cv['Site address']||'').trim();
  const job=($('jobNo').textContent||'').trim();
  const numbered=job&&job!=='New Estimator';
  $('printJob').textContent=numbered?job:(client||'Site assessment');
  $('printClient').textContent=numbered?[client,site].filter(Boolean).join('  ·  '):site;
  const when=printDate(cv['Inspection date']||'');
  $('printWhen').textContent=when?('Inspected '+when):'';
  document.querySelectorAll('.printval').forEach(x=>x.remove());
  document.querySelectorAll('.fld').forEach(w=>{
    w.classList.remove('print-empty');
    if(w.closest('.noprint')||w.closest('[hidden]')){w.classList.add('print-empty');return;}
    const boxes=[...w.querySelectorAll(':scope > .checks input[type=checkbox], :scope > details input[type=checkbox], :scope .meet-pick-menu input[type=checkbox]')];
    if(boxes.length){
      const picked=boxes.filter(i=>i.checked).map(i=>i.dataset.name.split(' | ').slice(1).join(' | '));
      const extraInput=w.querySelector('[data-name="Other email addresses"]');
      const extra=extraInput?String(extraInput.value||'').split(/[,;\s]+/).map(s=>s.trim()).filter(s=>s&&!picked.some(p=>p.toLowerCase()===s.toLowerCase())):[];
      const d=el('div',[...picked,...extra].join(', '));d.className='printval';w.append(d);
      if(!picked.length&&!extra.length)w.classList.add('print-empty');
      return;
    }
    const i=w.querySelector(':scope > input, :scope > textarea, :scope > select');
    if(!i)return;
    let val=(i.value||'').trim();
    if(i.type==='date')val=printDate(val);
    const d=el('div',val);d.className='printval';i.after(d);
    if(!val)w.classList.add('print-empty');
  });
  document.querySelectorAll('.photos figure').forEach(fig=>{
    const cap=fig.querySelector('input');
    if(!cap)return;
    const d=el('div',(cap.value||'').trim());
    d.className='printval';
    fig.append(d);
  });
  window.print();
  document.querySelectorAll('.printval').forEach(x=>x.remove());
  document.querySelectorAll('.fld.print-empty').forEach(w=>w.classList.remove('print-empty'));
  renamed.forEach(([h,t])=>h.textContent=t);
  folded.forEach(a=>a.classList.add('is-collapsed'));
  closed.forEach(d=>d.open=false);
  $('pricingBody').hidden=wasHidden;
  $('pricingSection').classList.add('noprint');
}function send(){let v=values($('client'));location.href='mailto:info@greenfacility.com.au?subject='+encodeURIComponent('Internal estimate - '+v['Client / Facility'])+'&body='+encodeURIComponent('Please review the attached site assessment.\n\n'+$('summary').innerText+'\n\nAttach the saved PDF or draft before sending.')}$('pick').addEventListener('change',()=>{const name=$('pick').value;if(!name)return;addServiceItem(name);$('pick').value='';$('items').lastElementChild.scrollIntoView({block:'start'});});$('addAnother').onclick=()=>{let w=el('div');w.className='noprint';let l=el('label','Choose another service'),p=$('pick').cloneNode(true);p.removeAttribute('id');p.value='';w.append(l,p);$('addAnother').before(w);$('addAnother').disabled=true;p.onchange=()=>{if(!p.value)return;addServiceItem(p.value);w.remove();$('addAnother').disabled=false;$('items').lastElementChild.scrollIntoView({block:'start'});};let cancel=el('button','Cancel');cancel.className='secondary';cancel.onclick=()=>{w.remove();$('addAnother').disabled=false;};w.append(cancel);p.focus();};summary();
function looksLikeEmail(value){return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(String(value||'').trim())}
function staffChoices(){
  return [...document.querySelectorAll('#meetPeople .meet-pick-menu input[type=checkbox]')].map(i=>({
    input:i,
    email:i.dataset.name.slice(9).trim(),
    name:(i.parentElement.querySelector('.meet-person-name')?.textContent||'').trim()
  }));
}
function otherEmails(){
  const store=document.querySelector('#meet [data-name="Other email addresses"]');
  const seen=new Set();
  return String(store&&store.value||'').split(/[,;\s]+/).map(s=>s.trim()).filter(email=>{
    if(!looksLikeEmail(email))return false;
    const k=email.toLowerCase();
    if(seen.has(k))return false;
    seen.add(k);
    return true;
  });
}
function writeOtherEmails(list){
  const store=document.querySelector('#meet [data-name="Other email addresses"]');
  if(!store)return;
  store.value=list.join(', ');
  store.dispatchEvent(new Event('input',{bubbles:true}));
}
function setMenuOpen(open){
  const menu=document.querySelector('#meetPeople .meet-pick-menu');
  const type=document.getElementById('meetStaffPick');
  if(!menu)return;
  menu.hidden=!open;
  if(type)type.setAttribute('aria-expanded',open?'true':'false');
}
function filterInviteMenu(){
  const type=document.getElementById('meetStaffPick');
  const menu=document.querySelector('#meetPeople .meet-pick-menu');
  if(!type||!menu)return;
  const q=type.value.trim().toLowerCase();
  let shown=0;
  menu.querySelectorAll('label').forEach(l=>{
    const name=(l.querySelector('.meet-person-name')?.textContent||'').toLowerCase();
    const mail=(l.querySelector('.meet-person-mail')?.textContent||'').toLowerCase();
    const on=!q||name.includes(q)||mail.includes(q);
    l.hidden=!on;
    if(on)shown++;
  });
  const wait=menu.querySelector('.meet-staff-wait');
  if(wait)wait.hidden=!!q;
  let addRow=menu.querySelector('.meet-add-mail');
  if(!addRow){
    addRow=el('button');addRow.type='button';addRow.className='meet-add-mail';addRow.hidden=true;
    addRow.onclick=ev=>{ev.preventDefault();ev.stopPropagation();commitInviteTyped()};
    menu.append(addRow);
  }
  const exact=staffChoices().some(p=>p.email.toLowerCase()===q);
  const canAdd=looksLikeEmail(type.value.trim())&&!exact;
  let empty=menu.querySelector('.meet-pick-empty');
  if(!shown&&q&&!wait){
    if(!empty){empty=el('p');empty.className='muted meet-pick-empty';menu.insertBefore(empty,addRow)}
    empty.hidden=false;
    empty.textContent=canAdd?'Not on the list. Press Tab or Space to add it.':'No matches';
  }else if(empty)empty.hidden=true;
  addRow.hidden=!canAdd;
  if(canAdd)addRow.textContent='Add '+type.value.trim();
}
function paintInvitePills(){
  const box=document.querySelector('#meetPeople .meet-combo');
  const type=document.getElementById('meetStaffPick');
  if(!box||!type)return;
  box.querySelectorAll('.mail-pill').forEach(n=>n.remove());
  const taken=new Set();
  function pill(label,email,onRemove){
    const node=el('span');node.className='mail-pill';
    const text=el('span',label);
    const x=el('button','×');x.type='button';x.className='mail-pill-x';x.setAttribute('aria-label','Remove '+label);
    x.onclick=ev=>{ev.preventDefault();ev.stopPropagation();onRemove()};
    node.append(text,x);
    box.insertBefore(node,type);
    taken.add(String(email||label).toLowerCase());
  }
  staffChoices().filter(p=>p.input.checked).forEach(p=>{
    pill(p.name||p.email,p.email,()=>{
      p.input.checked=false;
      p.input.parentElement.classList.remove('is-on');
      p.input.dispatchEvent(new Event('change',{bubbles:true}));
      type.focus();
    });
  });
  otherEmails().forEach(email=>{
    if(taken.has(email.toLowerCase()))return;
    pill(email,email,()=>{
      writeOtherEmails(otherEmails().filter(e=>e.toLowerCase()!==email.toLowerCase()));
      type.focus();
    });
  });
  type.placeholder=box.querySelector('.mail-pill')?'Add another':'Select a person or type an email';
}
function commitInviteTyped(){
  const type=document.getElementById('meetStaffPick');
  if(!type)return false;
  const raw=type.value.trim();
  if(!raw)return false;
  const q=raw.toLowerCase();
  const people=staffChoices();
  const exact=people.find(p=>p.email.toLowerCase()===q||(p.name||'').toLowerCase()===q);
  const visible=people.filter(p=>!p.input.parentElement.hidden&&((p.name||'').toLowerCase().includes(q)||p.email.toLowerCase().includes(q)));
  const pick=exact||(!looksLikeEmail(raw)&&visible.length===1?visible[0]:null);
  if(pick){
    pick.input.checked=true;
    pick.input.parentElement.classList.add('is-on');
    pick.input.dispatchEvent(new Event('change',{bubbles:true}));
    if(otherEmails().some(e=>e.toLowerCase()===pick.email.toLowerCase()))writeOtherEmails(otherEmails().filter(e=>e.toLowerCase()!==pick.email.toLowerCase()));
    type.value='';
    filterInviteMenu();
    setMenuOpen(true);
    return true;
  }
  if(!looksLikeEmail(raw))return false;
  const list=otherEmails();
  if(!list.some(e=>e.toLowerCase()===q))list.push(raw);
  writeOtherEmails(list);
  type.value='';
  filterInviteMenu();
  setMenuOpen(true);
  return true;
}
function setupInviteField(){
  const host=$('meetPeople');
  if(!host||host.dataset.ready)return;
  host.dataset.ready='1';
  host.className='fld';
  const label=el('label','People to invite');label.htmlFor='meetStaffPick';
  const pick=el('div');pick.className='meet-pick';
  const box=el('div');box.className='mail-pills meet-combo';
  const type=el('input');type.type='text';type.id='meetStaffPick';type.className='mail-pill-input';
  type.autocomplete='off';type.spellcheck=false;
  type.placeholder='Select a person or type an email';
  type.setAttribute('role','combobox');
  type.setAttribute('aria-autocomplete','list');
  type.setAttribute('aria-expanded','false');
  type.setAttribute('aria-label','People to invite');
  const chev=el('button');chev.type='button';chev.className='meet-combo-chev';chev.setAttribute('aria-label','Show people');
  const mark=el('span');mark.className='meet-pick-chev';mark.setAttribute('aria-hidden','true');chev.append(mark);
  box.append(type,chev);
  const menu=el('div');menu.className='checks meet-pick-menu';menu.hidden=true;menu.id='meetStaffList';menu.setAttribute('role','listbox');
  type.setAttribute('aria-controls','meetStaffList');
  const store=el('input');store.type='hidden';store.dataset.name='Other email addresses';
  store._readMail=()=>{type.value='';paintInvitePills();filterInviteMenu()};
  pick.append(box,menu);
  host.append(label,pick,store);
  menu.addEventListener('mousedown',e=>e.preventDefault());
  chev.addEventListener('mousedown',e=>e.preventDefault());
  chev.onclick=e=>{e.stopPropagation();const open=menu.hidden;setMenuOpen(open);type.focus();if(open)filterInviteMenu()};
  box.addEventListener('click',e=>{
    if(e.target.closest('.mail-pill-x')||e.target.closest('.meet-combo-chev'))return;
    type.focus();setMenuOpen(true);
  });
  type.addEventListener('focus',()=>{setMenuOpen(true);filterInviteMenu()});
  type.addEventListener('input',()=>{setMenuOpen(true);filterInviteMenu()});
  type.addEventListener('keydown',e=>{
    if(e.key==='Escape'){setMenuOpen(false);return}
    if((e.key===' '||e.key==='Tab'||e.key===','||e.key==='Enter')&&type.value.trim()){
      if(commitInviteTyped()){e.preventDefault();return}
      if(e.key===' '||e.key===',')e.preventDefault();
    }else if(e.key==='Backspace'&&!type.value){
      const extras=otherEmails();
      if(extras.length){writeOtherEmails(extras.slice(0,-1));e.preventDefault();return}
      const last=staffChoices().filter(p=>p.input.checked).pop();
      if(last){last.input.checked=false;last.input.parentElement.classList.remove('is-on');last.input.dispatchEvent(new Event('change',{bubbles:true}));e.preventDefault()}
    }
  });
  type.addEventListener('blur',()=>{
    if(type.value.trim())commitInviteTyped();
    setTimeout(()=>{
      const wrap=document.querySelector('#meetPeople .meet-pick');
      if(wrap&&wrap.contains(document.activeElement))return;
      setMenuOpen(false);
    },0);
  });
  type.addEventListener('paste',e=>{
    const text=(e.clipboardData&&e.clipboardData.getData('text'))||'';
    if(!/[,\s;]/.test(text))return;
    e.preventDefault();
    const bits=text.split(/[,;\s]+/).map(s=>s.trim()).filter(Boolean);
    const rest=[];
    bits.forEach(bit=>{type.value=bit;if(!commitInviteTyped())rest.push(bit)});
    type.value=rest.join(' ');
    filterInviteMenu();
  });
}
function setupMeetFields(){
  const root=$('meet');if(!root)return;
  root.className='meet-form';
  const when=el('div');when.className='meet-when';
  field(when,'Meeting date','date');
  field(when,'Start time','time');
  field(when,'Length (minutes)','select',['30','45','60','90','120']);
  const who=el('div');who.className='meet-who';
  const pair=el('div');pair.className='meet-pair';
  const people=el('div');people.id='meetPeople';
  field(pair,'Invite client contact','select',['Yes','No']);
  pair.insertBefore(people,pair.firstChild);
  who.append(pair);
  const notes=field(root,'Notes for the invite','textarea');notes.placeholder='Anything the people invited should know';
  root.insertBefore(who,root.firstChild);
  root.insertBefore(when,root.firstChild);
  setupInviteField();
}
function applyMeetDefaults(){
  const root=$('meet');if(!root)return;
  const len=root.querySelector('[data-name="Length (minutes)"]');if(len&&!len.value)len.value='60';
  const inv=root.querySelector('[data-name="Invite client contact"]');if(inv&&!inv.value)inv.value='Yes';
}
function syncMeetPickLabel(){paintInvitePills()}
function renderMeetStaff(){
  setupInviteField();
  const menu=document.querySelector('#meetPeople .meet-pick-menu');
  if(!menu)return;
  menu.replaceChildren();
  if(!meetStaff.length){
    const p=el('p','Staff names load when you are signed in.');p.className='muted meet-staff-wait';
    menu.append(p);
    paintInvitePills();
    return;
  }
  const saved=meetingStaffWanted&&Object.keys(meetingStaffWanted).some(k=>k.indexOf('Invite | ')===0);
  meetStaff.forEach(person=>{
    const l=el('label'),i=el('input');
    i.type='checkbox';i.dataset.name='Invite | '+person.email;
    i.checked=saved?!!meetingStaffWanted['Invite | '+person.email]:String(person.email).toLowerCase()===String(TTC_CFG.userEmail||'').toLowerCase();
    l.classList.toggle('is-on',i.checked);
    const name=el('span',person.name||person.email);name.className='meet-person-name';
    const mail=el('span',person.email);mail.className='meet-person-mail';
    const text=el('span');text.append(name,mail);
    l.append(i,text);
    i.addEventListener('change',()=>l.classList.toggle('is-on',i.checked));
    menu.append(l);
  });
  filterInviteMenu();
  paintInvitePills();
  if(!restoring)paintMeetPreview();
}
function calendarConnectLink(){
  if(!TTC_CFG.canManageStaff)return null;
  const groups=Array.isArray(TTC_CFG.nav)?TTC_CFG.nav:[];
  let url='';
  for(const g of groups){
    const hit=(Array.isArray(g.items)?g.items:[]).find(n=>n&&n.key==='schedule'&&n.url);
    if(hit){url=hit.url;break}
  }
  if(!url)return null;
  const a=document.createElement('a');a.href=url+(url.indexOf('?')>=0?'&':'?')+'connect=1';a.textContent='Connect Google Calendar';return a;
}
function paintMeetResult(){
  const el=$('meetResult');if(!el)return;
  el.replaceChildren();
  if(meetingBooked&&meetingBooked.mode==='api'){
    el.hidden=false;
    el.append(document.createTextNode('Meeting booked'+(meetingBooked.when?' for '+meetingBooked.when:'')+'. '));
    if(meetingBooked.meetUrl){const a=document.createElement('a');a.href=meetingBooked.meetUrl;a.target='_blank';a.rel='noopener';a.textContent='Open Google Meet';el.append(a)}
    else if(meetingBooked.htmlLink){const a=document.createElement('a');a.href=meetingBooked.htmlLink;a.target='_blank';a.rel='noopener';a.textContent='Open in Google Calendar';el.append(a)}
    return;
  }
  if(meetConnected===false){
    el.hidden=false;
    el.append(document.createTextNode('Google Calendar is not connected yet. Fill this in now. '));
    const a=calendarConnectLink();
    if(a){el.append(a);el.append(document.createTextNode(' so Save can email the invite.'))}
    else el.append(document.createTextNode('An Admin connects it under Admin → Google Calendar, then Save sends the invite.'));
    return;
  }
  el.hidden=true;
}
function meetingAttendees(v){
  const emails=new Set();
  document.querySelectorAll('#meet [data-name^="Invite | "]').forEach(i=>{if(i.checked){const e=i.dataset.name.slice(9).trim().toLowerCase();if(e.includes('@'))emails.add(e)}});
  if((v['Invite client contact']||'Yes')==='Yes'){const em=String(values($('client')).Email||'').trim().toLowerCase();if(em.includes('@'))emails.add(em)}
  String(v['Other email addresses']||'').split(/[,;\s]+/).forEach(e=>{e=e.trim().toLowerCase();if(e.includes('@'))emails.add(e)});
  return [...emails];
}
function meetingNotes(extra){
  const c=values($('client')),lines=[];
  if(extra)lines.push(extra);
  const position=c['Contact Person Position']==='Other'?(c['Specify Position']||''):c['Contact Person Position'];
  const who=[c['Contact person'],position].filter(Boolean).join(', ');
  if(who)lines.push('Contact: '+who);
  if(c.Phone)lines.push('Phone: '+c.Phone);
  if(c.Email)lines.push('Email: '+c.Email);
  const services=[...document.querySelectorAll('#items article')].map(a=>a.dataset.service).filter(Boolean);
  if(services.length)lines.push('Services: '+services.join(', '));
  return lines.join('\n');
}
function meetingInvitees(v){
  const people=[];
  document.querySelectorAll('#meet [data-name^="Invite | "]').forEach(i=>{
    if(!i.checked)return;
    const email=i.dataset.name.slice(9).trim();
    const name=(i.parentElement.querySelector('.meet-person-name')?.textContent||'').trim();
    people.push(name&&name.toLowerCase()!==email.toLowerCase()?name+' · '+email:email);
  });
  if((v['Invite client contact']||'Yes')==='Yes'){
    const c=values($('client'));
    const em=String(c.Email||'').trim();
    if(em.includes('@'))people.push((String(c['Contact person']||'').trim()?String(c['Contact person']).trim()+' · ':'')+em);
  }
  String(v['Other email addresses']||'').split(/[,;\s]+/).forEach(e=>{e=e.trim();if(e.includes('@')&&!people.some(p=>p.toLowerCase().includes(e.toLowerCase())))people.push(e)});
  return people;
}
function meetClock(h,min){const am=h<12?'am':'pm';return (h%12||12)+':'+String(min).padStart(2,'0')+' '+am}
function meetRange(time,minutes){
  const m=/^(\d{2}):(\d{2})$/.exec(time||'');if(!m)return '';
  const sh=+m[1],sm=+m[2],total=sh*60+sm+(minutes||60);
  return meetClock(sh,sm)+' – '+meetClock(Math.floor(total/60)%24,total%60);
}
function meetDay(date){
  const m=/^(\d{4})-(\d{2})-(\d{2})$/.exec(date||'');if(!m)return '';
  const d=new Date(+m[1],+m[2]-1,+m[3]);if(Number.isNaN(d.getTime()))return '';
  return d.toLocaleDateString('en-AU',{weekday:'long',day:'numeric',month:'long',year:'numeric'});
}
function meetingPlan(){
  if(!$('meet'))return null;
  const v=values($('meet'));
  const date=String(v['Meeting date']||'').trim();
  const time=String(v['Start time']||'').trim();
  const notes=String(v['Notes for the invite']||'').trim();
  const duration=parseInt(v['Length (minutes)']||'60',10)||60;
  const addMeet=true;
  const attendees=meetingAttendees(v);
  const client=values($('client'));
  const clientName=String(client['Client / Facility']||'').trim();
  const num=jobNo(currentNumber);
  const title='Site meeting'+(clientName?' — '+clientName:'')+(num?' ('+num+')':'');
  const fp=[date,time,String(duration),attendees.slice().sort().join(','),addMeet?'1':'0'].join('|');
  return {v,date,time,notes,duration,addMeet,attendees,invitees:meetingInvitees(v),title,location:String(client['Site address']||'').trim(),body:meetingNotes(notes),fp,ready:/^\d{4}-\d{2}-\d{2}$/.test(date)&&/^\d{2}:\d{2}$/.test(time)};
}
function inviteeEmail(person){
  const parts=String(person).split(' · ');
  return (parts.length>1?parts[parts.length-1]:parts[0]).trim().toLowerCase();
}
function removeInvitee(person){
  const email=inviteeEmail(person);
  if(!email)return;
  document.querySelectorAll('#meet [data-name^="Invite | "]').forEach(i=>{
    if(!i.checked)return;
    if(i.dataset.name.slice(9).trim().toLowerCase()!==email)return;
    i.checked=false;
    i.dispatchEvent(new Event('change',{bubbles:true}));
  });
  const clientEmail=String(values($('client')).Email||'').trim().toLowerCase();
  const inv=document.querySelector('#meet [data-name="Invite client contact"]');
  if(inv&&clientEmail===email&&(inv.value||'Yes')!=='No'){
    inv.value='No';
    inv.dispatchEvent(new Event('input',{bubbles:true}));
  }
  const store=document.querySelector('#meet [data-name="Other email addresses"]');
  if(store){
    const next=String(store.value||'').split(/[,;\s]+/).map(s=>s.trim()).filter(e=>e&&e.toLowerCase()!==email);
    if(next.join(', ')!==String(store.value||'').trim()){
      store.value=next.join(', ');
      if(store._readMail)store._readMail();
      store.dispatchEvent(new Event('input',{bubbles:true}));
    }
  }
  syncMeetPickLabel();
}
function paintMeetPreview(){
  const box=$('meetPreview');if(!box)return;
  const plan=meetingPlan();
  box.replaceChildren();
  if(!plan){box.hidden=true;return}
  box.hidden=false;
  const main=el('div');
  const kicker=el('p','Invite');kicker.className='meet-kicker';
  const title=el('p',plan.title||'Site meeting');title.className='meet-title';
  const whenText=[meetDay(plan.date),meetRange(plan.time,plan.duration)].filter(Boolean).join(', ');
  const when=el('p',whenText||'Date and start time not set');when.className='meet-line';
  const where=el('p',plan.location||'Site address not set yet');where.className='meet-line';
  const meetLine=el('p','A Google Meet link will be on the invite');meetLine.className='meet-line';
  main.append(kicker,title,when,where,meetLine);
  if(plan.notes){const n=el('p',plan.notes);n.className='meet-line';main.append(n)}
  const side=el('div');
  const invitedKicker=el('p','Invited');invitedKicker.className='meet-kicker';
  const list=document.createElement('ul');list.className='meet-invited';
  if(!plan.invitees.length){const li=document.createElement('li');li.textContent='No one selected yet';list.append(li)}
  else plan.invitees.forEach(person=>{
    const li=document.createElement('li');
    const body=document.createElement('div');
    const parts=String(person).split(' · ');
    if(parts.length>1){const name=el('strong',parts[0]);const mail=el('span',parts.slice(1).join(' · '));body.append(name,mail)}
    else body.textContent=person;
    const x=el('button','×');x.type='button';x.className='meet-invited-x';x.setAttribute('aria-label','Remove '+(parts[0]||person));
    x.onclick=ev=>{ev.preventDefault();removeInvitee(person)};
    li.append(body,x);
    list.append(li);
  });
  side.append(invitedKicker,list);
  const ready=el('p');ready.className='meet-ready';
  if(meetingBooked&&meetingBooked.mode==='api'&&meetingBooked.fp===plan.fp)ready.textContent='This invite is already booked. Change the date, time, or people to send a new one.';
  else if(!plan.ready)ready.textContent='Add a date and start time. Save sends this invite.';
  else if(meetConnected===false){
    ready.append(document.createTextNode('Save keeps this invite. '));
    const a=calendarConnectLink();
    if(a){ready.append(a);ready.append(document.createTextNode(', then save again to email it.'))}
    else ready.append(document.createTextNode('An Admin connects it under Admin → Google Calendar, then the next Save emails it.'));
  }
  else ready.textContent='Save books this meeting and emails this invite.';
  box.append(main,side,ready);
  syncMeetPickLabel();
}
setupMeetFields();applyMeetDefaults();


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
  const m=d.meeting||{};
  if(String(m['Meeting date']||'').trim()||String(m['Start time']||'').trim()||String(m['Notes for the invite']||'').trim()||String(m['Other email addresses']||'').trim())return true;
  if(Object.entries(m).some(([k,v])=>k.indexOf('Invite | ')===0&&v))return true;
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
    for(const id of ['client','site','docs','office','pricingMeta','meet']){
      const p=$(id);if(!p)continue;
      p.querySelectorAll('[data-name]').forEach(i=>{if(i.type==='checkbox')i.checked=false;else i.value=''});
      restore(p,d[id]||{});
    }
    const mailStore=document.querySelector('#meet [data-name="Other email addresses"]');
    if(mailStore&&mailStore._readMail)mailStore._readMail();
    meetingStaffWanted=d.meeting||null;
    meetingBooked=d.meetingBooked&&typeof d.meetingBooked==='object'?d.meetingBooked:null;
    applyMeetDefaults();
    renderMeetStaff();
    paintMeetResult();
    prices=d.prices||{};
    (Array.isArray(d.items)?d.items:[]).forEach(x=>addServiceItem(x.service,x));
    if(typeof positionVisibility==='function')positionVisibility();
    setPricingOpen(false);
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
    paintMeetPreview();
  }finally{restoring=false}
}

function captureState(){const st=state();st.v=3;return st}
function estApply(st){
  st=st||{};
  if(st.version===1||st.v===3||(st.client&&Array.isArray(st.items))){
    activeStatus=st.assessmentStatus||'In Progress';
    applyDraft({client:st.client||{},site:st.site||{},docs:st.docs||{},office:st.office||{},pricingMeta:st.pricingMeta||{},prices:st.prices||{},items:Array.isArray(st.items)?st.items:[],assessmentStatus:activeStatus,meeting:st.meeting||{},meetingBooked:st.meetingBooked||null});
    return;
  }
  applyDraft({items:[]});
  if(typeof setStatus==='function')setStatus('This saved job used the previous form layout and could not be loaded into the new quotation form.',true);
}
function resetAssessment(silent){activeStatus='In Progress';applyDraft({items:[]});if(!silent&&typeof setStatus==='function')setStatus('');if(!silent)window.scrollTo(0,0)}
function estIsBlank(){return !meaningful(state())}
function calendarShareUrl(st){
  if(!st)return '';
  const link=st.meetingBooked&&st.meetingBooked.htmlLink;
  if(typeof link==='string'&&/^https:\/\/((www|calendar)\.)?google\.com\//.test(link))return link;
  const m=st.meeting||{};
  const date=String(m['Meeting date']||'').trim();
  const time=String(m['Start time']||'').trim();
  const dm=/^(\d{4})-(\d{2})-(\d{2})$/.exec(date);
  const tm=/^(\d{2}):(\d{2})$/.exec(time);
  if(!dm||!tm)return '';
  const dur=parseInt(m['Length (minutes)']||'60',10)||60;
  const start=Date.UTC(+dm[1],+dm[2]-1,+dm[3],+tm[1],+tm[2]);
  const stamp=ms=>new Date(ms).toISOString().replace(/[-:]/g,'').replace(/\.\d{3}Z$/,'Z');
  const client=String((st.client&&st.client['Client / Facility'])||'').trim();
  const loc=String((st.client&&st.client['Site address'])||'').trim();
  const q=new URLSearchParams({action:'TEMPLATE',text:'Site meeting'+(client?' — '+client:''),dates:stamp(start)+'/'+stamp(start+dur*60000)});
  if(loc)q.set('location',loc);
  return 'https://calendar.google.com/calendar/render?'+q.toString();
}
function formMeta(st){
  const c=(st&&st.client)||{};
  const items=Array.isArray(st&&st.items)?st.items:[];
  let photos=0;items.forEach(it=>{photos+=(it.photos||[]).length});
  return {client:c['Client / Facility']||'',site:c['Site address']||'',estimator:c['Estimator']||'',date:c['Inspection date']||'',status:st.assessmentStatus||activeStatus||'',photos,calendar:calendarShareUrl(st)};
}
const APP={
  key:'estimator',endpoint:'assessments',
  words:{one:'job',many:'jobs',mine:'Saved jobs',all:'All estimator',newTitle:'New Estimator',pageTitle:'Green Facility Site Assessment',dateLabel:'Assessed',
    empty:'No saved jobs yet. A job appears here as soon as you start filling in the form.',saveFail:' Use Save to keep a copy on this device.'},
  capture:()=>captureState(),
  apply:st=>estApply(st),
  reset:silent=>resetAssessment(silent),
  isBlank:()=>estIsBlank(),
  meta:st=>formMeta(st),
  beforeSave:()=>{try{summary()}catch(e){}},
  headerLine:()=>{const c=values($('client'));return {client:c['Client / Facility']||'',site:''}},
  rowActions(r,btn){
    const url=r.m&&r.m.calendar;
    if(url)btn('Copy link','secondary',ev=>copyCalendarLink(url,ev.currentTarget));
    btn('Print','secondary',async()=>{await openRecord(r.id);if(currentId===r.id)printCopy(false)});
  },
  init(){loadMeetStaff()},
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
function jobNo(n){n=parseInt(n,10)||0;return n?'GF-E-'+n:''}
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
document.addEventListener('click',e=>{
  const pick=document.querySelector('.meet-pick');if(!pick||pick.contains(e.target))return;
  setMenuOpen(false);
});
document.addEventListener('keydown',e=>{
  if(e.key!=='Escape')return;
  const menu=document.querySelector('.meet-pick-menu');
  if(!menu||menu.hidden)return;
  setMenuOpen(false);
});
document.addEventListener('input',e=>{if(!restoring&&e.target.closest&&e.target.closest('#form')){markDirty();paintMeetPreview()}});
document.addEventListener('change',e=>{if(!restoring&&e.target.closest&&e.target.closest('#form')&&e.target.type!=='file'){markDirty();paintMeetPreview()}});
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
async function loadMeetStaff(){
  if(!SERVER)return;
  try{
    const r=await api('GET','schedule');if(!r.ok)return;
    const j=await r.json();
    meetStaff=Array.isArray(j.staff)?j.staff:[];
    meetConnected=!!j.connected;
    if(!restoring){renderMeetStaff();paintMeetResult();paintMeetPreview()}
  }catch(e){}
}
async function scheduleMeetingIfReady(){
  if(!MEET_ON||!SERVER||!$('meet'))return null;
  const plan=meetingPlan();if(!plan)return null;
  const invited=[...document.querySelectorAll('#meet [data-name^="Invite | "]')].some(i=>i.checked);
  const extra=String(plan.v['Other email addresses']||'').trim();
  if(!(plan.date||plan.time||invited||extra||plan.notes))return null;
  if(!plan.ready)return {warn:true,msg:'Saved. Add a meeting date and start time to send the invite.'};
  if(meetingBooked&&meetingBooked.fp===plan.fp&&meetingBooked.mode==='api')return {warn:false,msg:'Saved. This meeting is already booked.'};
  if(meetConnected===false)return {warn:true,msg:'Saved. The meeting details are kept. An Admin connects Google Calendar under Admin → Google Calendar, then save again to send the invite.'};
  const had=!!(meetingBooked&&meetingBooked.mode==='api');
  let res,body;
  try{
    res=await api('POST','schedule/events',{title:plan.title,date:plan.date,time:plan.time,duration:plan.duration,location:plan.location,notes:plan.body,attendees:plan.attendees,addMeet:plan.addMeet});
    try{body=await res.json()}catch(e){body={}}
  }catch(e){return {warn:true,msg:'Saved. The meeting could not be booked. Check the connection and save again.'}}
  if(!res.ok)return {warn:true,msg:'Saved. '+((body&&body.message)||'The meeting could not be booked.')};
  if(body.mode!=='api')return {warn:true,msg:'Saved. Google Calendar is not connected, so the invite was not sent. An Admin can connect it, then save this form again.'};
  const ev=body.event||{};
  meetingBooked={fp:plan.fp,mode:'api',meetUrl:ev.meetUrl||'',htmlLink:ev.htmlLink||'',when:plan.date+' '+plan.time,title:plan.title};
  paintMeetResult();
  paintMeetPreview();
  markDirty();
  await saveCurrent({force:true});
  await syncAll(true);
  const who=plan.attendees.length?' Invites sent to '+plan.attendees.length+(plan.attendees.length===1?' person.':' people.'):'';
  return {warn:false,msg:'Saved.'+(had?' A new meeting was booked. The earlier one is still on the calendar.':' Meeting booked.'+who)};
}
async function saveNow(){
  try{
    if(pending){setStatus('Wait for photos to finish loading.',true);return}
    if(isBlank()&&!currentId){setStatus('Nothing to save yet. Fill in a field first.',true);return}
    const ok=await saveCurrent({force:true});
    if(ok&&SERVER)await syncAll(true);
    const booked=ok?await scheduleMeetingIfReady():null;
    if(ok){setStatus(booked?booked.msg:'Saved',!!(booked&&booked.warn));await openSaved()}
    else if(!storageOK)setStatus('Could not save on this device.',true);
  }catch(e){setStatus('Save failed: '+(e&&e.message?e.message:e),true)}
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
function serverMetaToLocal(j){return {id:j.id,created:j.created||Date.now(),updated:j.updated||Date.now(),client:j.client||'',site:j.site||'',estimator:j.estimator||'',date:j.date||'',status:j.status||'',photos:j.photos||0,number:j.number||0,sent:j.sent||null,serverRev:j.rev||0,sync:'synced',owner:j.author||'',conflictCopy:!!j.conflictCopy,calendar:j.calendar||'',v:APP_VERSION}}
async function copyCalendarLink(url,btn){
  let copied=false;
  try{await navigator.clipboard.writeText(url);copied=true}catch(e){
    try{
      const t=document.createElement('textarea');t.value=url;t.setAttribute('readonly','');t.style.position='fixed';t.style.left='-9999px';
      document.body.append(t);t.select();copied=!!document.execCommand('copy');t.remove();
    }catch(err){}
  }
  if(btn){const old=btn.textContent;btn.textContent=copied?'Copied':'Copy failed';setTimeout(()=>{btn.textContent=old},1600)}
  setStatus(copied?'Google Calendar link copied. Paste it anywhere to share.':'Could not copy the calendar link.',!copied);
}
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
  const ps=document.getElementById('panelStatus');if(ps){ps.textContent='';ps.classList.remove('warn')}
  document.getElementById('savedPanel').classList.remove('hidden');
  document.body.classList.add('list-mode');
  document.body.classList.remove('panel-open');
  const label=savedName();
  const crumb=document.getElementById('crumbCurrent');if(crumb){crumb.textContent=label;crumb.classList.remove('editable-no');crumb.title='';crumb.onclick=null}
  const h=document.getElementById('jobNo');if(h){h.textContent=label;h.classList.remove('editable-no');h.title='';h.onclick=null}
  const sub=document.getElementById('pageSub');if(sub){sub.textContent='Open a job to edit it, or start a new one from here.';const jc=document.getElementById('jobClient'),js=document.getElementById('jobSite');if(jc)jc.textContent='';if(js)js.textContent=''}
  const acts=document.getElementById('pageActions');
  if(acts){acts.textContent='';const b=document.createElement('button');b.type='button';b.className='primary';b.textContent='New Estimator';b.onclick=()=>newAssessment();acts.append(b)}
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
  const all=document.getElementById('portalAllJobs');
  if(all)all.classList.toggle('on',!!on);
  const tog=document.querySelector('#portalNav .portal-toggle[aria-controls="portal-sub-estimator"]');
  if(tog)tog.classList.toggle('on',!on);
}
let renderToken=0;
async function renderSaved(fetchServer){
  const token=++renderToken;const ul=document.getElementById('savedList');
  let local=[];try{local=await dbAllMeta()}catch(e){}
  await Promise.all(local.map(async m=>{
    if(m.calendar)return;
    const data=await dbGet('data',m.id).catch(()=>null);
    const url=calendarShareUrl(data&&data.state);
    if(url)m.calendar=url;
  }));
  if(fetchServer&&SERVER){drawSaved(local,serverList,true);await loadServerList();if(token!==renderToken)return}
  drawSaved(local,serverList,false);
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
  const showFilled=!!TTC_CFG.canViewAll;
  if(!rows.length){if(!loading){const tr=ui('tr','empty-row');const td=ui('td','',q?'Nothing matches that search.':APP.words.empty);td.colSpan=showFilled?6:5;tr.append(td);tb.append(tr)}return}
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
    if(showFilled){
      const who=(r.server&&r.server.author)||m.owner||(!r.server&&r.local?(TTC_CFG.userName||''):'');
      tr.append(ui('td','cell-strong',String(who||'').trim()||'—'));
    }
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
  if(!SERVER){alert('Sign in through the staff portal to change the job number.');return}
  if(!navigator.onLine){alert('Connect to the internet to change the job number.');return}
  const id=r.id;if(!validId(id))return;
  const raw=prompt('Job number digits only (e.g. 3201 for GF-E-3201):',current?String(current):'');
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
  paintMeetPreview();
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
  const actionBtn=(label,fn)=>{
    const b=ui('button','portal-link',label);b.type='button';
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
      const wrap=ui('div','portal-group');
      if(g.label){const lab=ui('span','portal-group-label',g.label);wrap.append(lab)}
      for(const n of items){
        const here=n.key===APP.key;
        if(foldableKeys[n.key]){
          const item=ui('div','portal-item'+(here?' is-open':''));
          const tog=ui('button','portal-link portal-toggle'+(here?' on':''));
          tog.type='button';
          tog.setAttribute('aria-expanded',String(here));
          tog.setAttribute('aria-controls','portal-sub-'+n.key);
          tog.append(ui('span','',n.label),chevron());
          tog.onclick=e=>{
            e.preventDefault();
            const next=!item.classList.contains('is-open');
            item.classList.toggle('is-open',next);
            tog.setAttribute('aria-expanded',String(next));
          };
          item.append(tog);
          const sub=ui('div','portal-sub');
          sub.id='portal-sub-'+n.key;
          if(n.key==='estimator'){
            const allBtn=ui('button','portal-link');allBtn.type='button';allBtn.id='portalAllJobs';
            const lab=ui('span','');lab.id='savedLabel';lab.textContent='All estimator';
            const cnt=ui('span','');cnt.id='savedCount';
            allBtn.append(lab,' ',cnt);
            allBtn.onclick=async e=>{e.preventDefault();closeMenu();if(here)await openSaved();else{await saveCurrent();location.href=n.url+'#list'}};
            sub.append(allBtn);
            sub.append(actionBtn('New Estimator',async()=>{if(here)await newAssessment();else{await saveCurrent();location.href=n.url+'#new'}}));
          }else{
            sub.append(actionBtn('All reports',async()=>{await saveCurrent();location.href=n.url+'#list'}));
            sub.append(actionBtn('New report',async()=>{await saveCurrent();location.href=n.url+'#new'}));
          }
          item.append(sub);
          wrap.append(item);
        }else{
          const a=ui('a',here?'on':'',n.label);a.href=n.url;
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
  setupFormViewSwitcher();
  const crumbParent=document.getElementById('crumbParent');
  if(crumbParent)crumbParent.onclick=()=>openSaved();
  const filledHead=document.getElementById('filledByHead');
  if(filledHead&&TTC_CFG.canViewAll)filledHead.hidden=false;
  const savedSearch=document.getElementById('savedSearch');
  if(savedSearch&&TTC_CFG.canViewAll)savedSearch.placeholder='Search by job number, client, site or who filled it';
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
