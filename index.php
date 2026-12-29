<!doctype html>
<html lang="de"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1">
<title>MUNDPROPAGANDA</title>
<style>
:root{--bg:#2b1b4e;--text:#fff;--karte:#fff;--tinte:#1d1233;--akzent:#ffd23f;color-scheme:dark}
body{margin:0;background:var(--bg);color:var(--text);font:17px/1.45 system-ui,sans-serif}
main{max-width:30rem;margin:auto;padding:1rem}
h1{font-size:2.2rem;margin:.3em 0}
button,input{font:inherit;width:100%;box-sizing:border-box;padding:.8rem 1rem;margin:.3rem 0;border:0;border-radius:.6rem}
input{background:var(--karte);color:var(--tinte)}
button{background:var(--akzent);color:var(--tinte);font-weight:700;cursor:pointer}
button.karte{background:var(--karte);text-align:left;border-radius:1rem 1rem 1rem .2rem}
.msg{background:var(--akzent);color:var(--tinte);padding:1.2rem;border-radius:1.2rem 1.2rem 1.2rem .2rem;font-size:1.35rem;font-weight:700}
button:focus-visible{outline:3px solid var(--text)}
#qr{background:#fff;padding:12px;width:180px;margin:1rem 0}
</style></head><body><main><h1>MUNDPROPAGANDA</h1><div id="app"></div></main>
<script src="https://cdnjs.cloudflare.com/ajax/libs/qrcodejs/1.0.0/qrcode.min.js"></script>
<script>
const app=document.getElementById('app'), code0=(new URLSearchParams(location.search).get('c')||'').toUpperCase();
let code=code0, token=code&&localStorage.getItem('mp_'+code), alt='', timer;
const esc=t=>String(t).replace(/[&<>"']/g,c=>'&#'+c.charCodeAt(0)+';');
const knopf=(a,text,i=-1,cls='')=>`<button class="${cls}" data-a="${a}" data-i="${i}">${esc(text)}</button>`;

function start(){
  app.innerHTML=`<input id="name" maxlength="16" placeholder="Dein Name">`+(code
    ?knopf('beitreten','Runde '+code+' beitreten')
    :knopf('neu','Neue Runde eröffnen')+`<input id="code" maxlength="5" placeholder="Oder Spielcode eingeben">`+knopf('code','Mit Code beitreten'))+`<p id="err"></p>`;
}
async function ruf(aktion,extra={}){
  try{
    const d=await (await fetch('api.php',{method:'POST',body:JSON.stringify({aktion,code,token,...extra})})).json();
    if(d.fehler){const e=document.getElementById('err'); if(e)e.textContent=d.fehler; return;}
    code=d.code; token=d.token; localStorage.setItem('mp_'+code,token);
    history.replaceState(null,'','?c='+code);
    zeige(d);
    clearTimeout(timer); timer=setTimeout(()=>ruf('status'),2500);
  }catch(e){clearTimeout(timer); if(token)timer=setTimeout(()=>ruf('status'),4000);}
}
function zeige(d){
  const neu=JSON.stringify(d); if(neu===alt)return; alt=neu; window.runde=d.runde;
  let h='';
  if(d.phase==='lobby'){
    h=`<p>Spielcode: <b>${d.code}</b></p><div id="qr"></div>`+(d.host?knopf('start','Spiel starten'):'<p>Warte auf den Start.</p>');
  }else{
    h=`<p class="msg">${esc(d.nachricht)}</p>`;
    if(d.phase==='antworten'){
      if(d.imperator)h+='<p>Du bist Imperator. Warte auf die Antworten.</p>';
      else if(d.abgegeben)h+='<p>Antwort abgegeben. Warte auf die anderen.</p>';
      else h+='<p>Wähle deine Antwort:</p>'+d.hand.map((k,i)=>knopf('antwort',k,i,'karte')).join('');
    }else if(d.phase==='wahl'){
      h+=d.imperator?'<p>Welche gewinnt?</p>'+d.offen.map((k,i)=>knopf('wahl',k,i,'karte')).join('')
        :'<p>Der Imperator entscheidet.</p>'+d.offen.map(k=>`<p>${esc(k)}</p>`).join('');
    }else{
      h+=`<h2>${esc(d.gewinner.name)} ${d.phase==='ende'?'gewinnt das Spiel':'bekommt den Punkt'}</h2><p>${esc(d.gewinner.karte)}</p>`;
      if(d.phase==='ergebnis'&&(d.host||d.imperator))h+=knopf('naechste','Nächste Runde');
      if(d.phase==='ende'&&d.host)h+=knopf('start','Noch einmal spielen');
    }
  }
  h+='<ul>'+d.spieler.map(p=>`<li>${esc(p.name)}: ${p.punkte}${p.imperator?' (Imperator)':''}${p.fertig?' ✓':''}</li>`).join('')+'</ul><p id="err"></p>';
  if(d.host&&(d.phase==='antworten'||d.phase==='wahl'))h+=knopf('weiter','Jemand fehlt: weiterschieben');
  app.innerHTML=h;
  if(d.phase==='lobby'&&window.QRCode)new QRCode(document.getElementById('qr'),{text:location.href,width:180,height:180});
}
app.onclick=e=>{
  const b=e.target.closest('button'); if(!b)return;
  const a=b.dataset.a, name=document.getElementById('name')?.value;
  if(a==='code'){code=document.getElementById('code').value.trim().toUpperCase(); token=localStorage.getItem('mp_'+code); return ruf('beitreten',{name});}
  ruf(a,{name,karte:+b.dataset.i,runde:window.runde});
};
start(); if(token)ruf('status');
</script></body></html>
