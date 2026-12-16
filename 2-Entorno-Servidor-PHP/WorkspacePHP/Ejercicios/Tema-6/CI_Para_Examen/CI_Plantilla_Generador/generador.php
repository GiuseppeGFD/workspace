<?php
// PANTALLA DEL GENERADOR.   Desde la raiz del proyecto:   php -S localhost:9000
// y abre  http://localhost:9000/generador.php
// (Es una herramienta local: no la subas a ningun servidor publico.)

$dir = __DIR__;

// Busca el ejecutable php de linea de comandos (bajo Apache/XAMPP, PHP_BINARY es httpd, no php)
function buscarPhp() {
    $win = DIRECTORY_SEPARATOR === '\\';
    $c = [];
    if (preg_match('/php(\.exe)?$/i', PHP_BINARY)) { $c[] = PHP_BINARY; }
    $c[] = PHP_BINDIR . DIRECTORY_SEPARATOR . ($win ? 'php.exe' : 'php');
    $c[] = dirname(PHP_BINARY, 3) . DIRECTORY_SEPARATOR . 'php' . DIRECTORY_SEPARATOR . 'php.exe';   // C:\xampp\apache\bin\httpd.exe -> C:\xampp\php\php.exe
    foreach (['C:\\xampp\\php\\php.exe', 'D:\\xampp\\php\\php.exe', '/Applications/XAMPP/xamppfiles/bin/php', '/opt/lampp/bin/php', '/usr/bin/php', 'php'] as $x) { $c[] = $x; }
    foreach ($c as $x) {
        $o = []; $r = 1;
        @exec(escapeshellarg($x) . ' -v 2>&1', $o, $r);
        if ($r === 0 && stripos(implode(' ', $o), 'PHP') !== false && stripos(implode(' ', $o), '(cli)') !== false) { return $x; }
    }
    return null;
}
$ficheroSpec = $dir . '/examen.php';

// --- ejemplos ---
if (isset($_GET['ejemplo'])) {
    $n = preg_replace('/[^a-z]/', '', $_GET['ejemplo']);
    $f = "$dir/ejemplos_examen/$n.php";
    header('Content-Type: application/json; charset=utf-8');
    echo is_file($f) ? json_encode(require $f) : 'null';
    exit;
}

// --- generar / descargar ---
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    header('Content-Type: application/json; charset=utf-8');
    $in = json_decode(file_get_contents('php://input'), true);
    if (!is_array($in) || !isset($in['spec']) || !is_array($in['spec'])) { echo json_encode(['ok' => false, 'salida' => 'Datos no validos']); exit; }
    $codigo = "<?php\n// Generado desde la pantalla del generador. Puedes editarlo a mano.\nreturn " . var_export($in['spec'], true) . ";\n";
    if (($in['accion'] ?? '') === 'descargar') { echo json_encode(['ok' => true, 'codigo' => $codigo]); exit; }
    file_put_contents($ficheroSpec, $codigo);
    if (!function_exists('exec')) { echo json_encode(['ok' => false, 'salida' => "exec() esta desactivado. Se ha guardado examen.php; ejecuta en la terminal:  php generar.php"]); exit; }
    $php = buscarPhp();
    if ($php === null) { echo json_encode(['ok' => false, 'salida' => "No encuentro el programa php. Se ha guardado examen.php; abre la terminal en la carpeta del proyecto y ejecuta:  php generar.php\n(En XAMPP: Shell del panel de control, o C:\\xampp\\php\\php.exe generar.php)"]); exit; }
    $cmd = escapeshellarg($php) . ' ' . escapeshellarg($dir . '/generar.php') . (!empty($in['forzar']) ? ' --forzar' : '') . ' 2>&1';
    exec($cmd, $salida, $codigoSalida);
    echo json_encode(['ok' => $codigoSalida === 0, 'salida' => implode("\n", $salida)]);
    exit;
}

$inicial = is_file($ficheroSpec) ? require $ficheroSpec : (is_file("$dir/ejemplos_examen/liga.php") ? require "$dir/ejemplos_examen/liga.php" : []);
?><!DOCTYPE html>
<html lang="es">
<head>
<meta charset="utf-8">
<title>Generador de examen</title>
<meta name="viewport" content="width=device-width, initial-scale=1">
<link rel="stylesheet" href="assets/css/bootstrap.min.css">
<style>
 body { background:#f3f4f8; }
 .ent { background:#fff; border:1px solid #d9dce6; border-radius:10px; padding:1rem 1.2rem; margin-bottom:1rem; }
 .ent h2 { font-size:1.15rem; }
 .sec { margin-top:.9rem; }
 .sec > .t { font-weight:600; font-size:.9rem; color:#444; margin-bottom:.3rem; display:flex; justify-content:space-between; align-items:center; }
 .fila { display:flex; gap:.4rem; margin-bottom:.35rem; align-items:center; flex-wrap:wrap; }
 .fila input[type=text], .fila select { width:auto; flex:1 1 130px; min-width:90px; }
 .fila input[type=number] { width:70px; flex:0 0 70px; }
 .ayuda { font-size:.8rem; color:#777; }
 pre#salida { background:#10131c; color:#cfe3ff; padding:1rem; border-radius:8px; white-space:pre-wrap; }
 .barra { position:sticky; bottom:0; background:#fff; border-top:1px solid #d9dce6; padding:.7rem 0; z-index:5; }
</style>
</head>
<body>
<div class="container py-4" style="max-width:980px">
  <h1 class="h3">Generador de examen</h1>
  <p class="ayuda">Describe el modelo de datos del enunciado y pulsa <b>Generar</b>. Después arranca el proyecto (<code>php -S localhost:8000</code>) y abre <code>/</code>.</p>

  <div class="fila mb-3">
    <label class="form-label mb-0">Cargar ejemplo:</label>
    <select id="ejemplo" class="form-select" style="max-width:220px">
      <option value="">— elige —</option><option value="liga">Liga (Equipo, Jornada, Resultado)</option>
      <option value="personas">Personas (países y aficiones)</option><option value="aerolineas">Aerolíneas (vuelos)</option>
    </select>
    <button class="btn btn-outline-secondary btn-sm" id="btnEjemplo">Cargar</button>
  </div>

  <div class="ent">
    <label class="form-label">Título de la home page</label>
    <input type="text" class="form-control" id="homeTitulo" oninput="S.home.titulo=this.value">
  </div>

  <div id="ents"></div>
  <button class="btn btn-outline-primary mb-4" onclick="addEnt()">+ Añadir entidad</button>

  <div class="barra">
    <div class="fila">
      <button class="btn btn-primary" onclick="enviar('generar')">Generar</button>
      <label class="ms-2"><input type="checkbox" id="forzar"> Sobrescribir los ficheros que ya existen</label>
      <button class="btn btn-outline-secondary ms-auto" onclick="enviar('descargar')">Ver / copiar examen.php</button>
    </div>
  </div>
  <h2 class="h6 mt-3">Resultado</h2>
  <pre id="salida">Todavía no has generado nada.</pre>
</div>

<script>
const INICIAL = <?= json_encode($inicial, JSON_UNESCAPED_UNICODE) ?>;
let S = {home:{titulo:''}, ents:[]};

function esc(t){ return String(t==null?'':t).replace(/&/g,'&amp;').replace(/"/g,'&quot;').replace(/</g,'&lt;'); }
function partes(t){ const p=String(t).split('|'); return [p[0].trim(), p.length>1 && p[1].trim()!=='' ? p.slice(1).join('|').trim() : '']; }

function desdeSpec(sp){
  const st={home:{titulo:(sp._home&&sp._home.titulo)||''}, ents:[]};
  Object.keys(sp).forEach(k=>{
    if(k==='_home') return; const e=sp[k];
    const o={k:k, plural:e.plural||'', titulo:e.titulo||'', etiqueta:e.etiqueta||'',
      acciones:{listar:!e.acciones||e.acciones.includes('listar'), crear:!e.acciones||e.acciones.includes('crear')},
      campos:[], uno:[], muchos:[], enlaces:[], listar:{on:false,param:'',por:'',titulo:''}, columnas:[]};
    Object.keys(e.campos||{}).forEach(c=>{ const [t,lab]=partes(e.campos[c]); const tk=t.split(/\s+/);
      let min=''; tk.forEach(x=>{ if(x.startsWith('min=')) min=x.slice(4); });
      o.campos.push({n:c, tipo:tk.includes('entero')?'entero':(tk.includes('fecha')?'fecha':'texto'), unico:tk.includes('unico'), min:min, lab:lab}); });
    ['uno','muchos'].forEach(tp=>Object.keys(e[tp]||{}).forEach(a=>{ const [d,lab]=partes(e[tp][a]); o[tp].push({a:a,dest:d,lab:lab}); }));
    Object.keys(e.enlaces||{}).forEach(t=>o.enlaces.push({texto:t,url:e.enlaces[t]}));
    if(e.listar) o.listar={on:true,param:e.listar.param||'',por:e.listar.por||'',titulo:e.listar.titulo||''};
    Object.keys(e.columnas||{}).forEach(c=>o.columnas.push({cab:c,fmt:e.columnas[c]}));
    st.ents.push(o);
  });
  return st;
}
function aSpec(){
  const sp={}; if(S.home.titulo) sp._home={titulo:S.home.titulo};
  S.ents.forEach(o=>{
    const e={}; if(o.plural) e.plural=o.plural; if(o.titulo) e.titulo=o.titulo; if(o.etiqueta) e.etiqueta=o.etiqueta;
    const ac=[]; if(o.acciones.listar) ac.push('listar'); if(o.acciones.crear) ac.push('crear');
    if(ac.length!==2) e.acciones=ac;
    e.campos={}; o.campos.forEach(c=>{ if(!c.n) return; e.campos[c.n]=c.tipo+(c.unico?' unico':'')+(c.min!==''&&c.tipo==='entero'?' min='+c.min:'')+(c.lab?' | '+c.lab:''); });
    ['uno','muchos'].forEach(tp=>{ if(o[tp].length){ e[tp]={}; o[tp].forEach(r=>{ if(r.a&&r.dest) e[tp][r.a]=r.dest+(r.lab?' | '+r.lab:''); }); } });
    if(o.enlaces.length){ e.enlaces={}; o.enlaces.forEach(r=>{ if(r.texto&&r.url) e.enlaces[r.texto]=r.url; }); }
    if(o.listar.on && o.listar.param && o.listar.por){ e.listar={param:o.listar.param,por:o.listar.por}; if(o.listar.titulo) e.listar.titulo=o.listar.titulo; }
    if(o.columnas.length){ e.columnas={}; o.columnas.forEach(r=>{ if(r.cab&&r.fmt) e.columnas[r.cab]=r.fmt; }); }
    sp[o.k||('entidad'+Math.random())]=e;
  });
  return sp;
}

function set(ruta,val,rerender){ const p=ruta.split('.'); let o=S; for(let i=0;i<p.length-1;i++) o=o[p[i]]; o[p[p.length-1]]=val; if(rerender) render(); }
function add(ruta,obj){ const p=ruta.split('.'); let o=S; p.forEach(x=>o=o[x]); o.push(obj); render(); }
function del(ruta,i){ const p=ruta.split('.'); let o=S; p.forEach(x=>o=o[x]); o.splice(i,1); render(); }
function addEnt(){ S.ents.push({k:'',plural:'',titulo:'',etiqueta:'',acciones:{listar:true,crear:true},campos:[{n:'nombre',tipo:'texto',unico:true,min:'',lab:''}],uno:[],muchos:[],enlaces:[],listar:{on:false,param:'',por:'',titulo:''},columnas:[]}); render(); }

function T(ruta,ph,v,w){ return `<input type="text" class="form-control form-control-sm" placeholder="${esc(ph)}" value="${esc(v)}" ${w?`style="flex:${w}"`:''} oninput="set('${ruta}',this.value)">`; }
function optsEnt(sel){ return '<option value="">— elige —</option>'+S.ents.filter(e=>e.k).map(e=>`<option ${e.k===sel?'selected':''}>${esc(e.k)}</option>`).join(''); }
function X(f){ return `<button class="btn btn-sm btn-outline-danger" onclick="${f}">✕</button>`; }

function render(){
  document.getElementById('homeTitulo').value=S.home.titulo;
  document.getElementById('ents').innerHTML=S.ents.map((o,i)=>{
    const r=`ents.${i}`;
    const porOpts='<option value="">— elige —</option>'+o.uno.filter(u=>u.a).map(u=>`<option ${u.a===o.listar.por?'selected':''}>${esc(u.a)}</option>`).join('');
    return `<div class="ent">
      <div class="fila"><h2 class="mb-0 me-2">Entidad ${i+1}</h2>
        ${T(r+'.k','nombre en minúscula, sin tildes (p.ej. equipo)',o.k,2).replace('oninput="set(\''+r+'.k\',this.value)"','onchange="set(\''+r+'.k\',this.value.toLowerCase().replace(/[^a-z0-9]/g,\'\'),true)"')}
        ${T(r+'.plural','plural (p.ej. equipos)',o.plural)}
        ${T(r+'.titulo','texto visible (p.ej. Equipo)',o.titulo)}
        <button class="btn btn-sm btn-outline-danger ms-auto" onclick="del('ents',${i})">Quitar entidad</button></div>
      <div class="fila ayuda"><span>En la home aparece:</span>
        <label><input type="checkbox" ${o.acciones.listar?'checked':''} onchange="set('${r}.acciones.listar',this.checked)"> Listar</label>
        <label><input type="checkbox" ${o.acciones.crear?'checked':''} onchange="set('${r}.acciones.crear',this.checked)"> Crear</label></div>

      <div class="sec"><div class="t">Campos <button class="btn btn-sm btn-outline-secondary" onclick="add('${r}.campos',{n:'',tipo:'texto',unico:false,min:'',lab:''})">+ campo</button></div>
        ${o.campos.map((c,j)=>`<div class="fila">${T(r+'.campos.'+j+'.n','nombre del campo (p.ej. numero)',c.n)}
          <select class="form-select form-select-sm" onchange="set('${r}.campos.${j}.tipo',this.value,true)">${['texto','entero','fecha'].map(t=>`<option ${c.tipo===t?'selected':''}>${t}</option>`).join('')}</select>
          <label class="ayuda"><input type="checkbox" ${c.unico?'checked':''} onchange="set('${r}.campos.${j}.unico',this.checked)"> único</label>
          ${c.tipo==='entero'?`<input type="number" class="form-control form-control-sm" placeholder="mín" value="${esc(c.min)}" oninput="set('${r}.campos.${j}.min',this.value)">`:''}
          ${T(r+'.campos.'+j+'.lab','texto de la cabecera (opcional)',c.lab)} ${X(`del('${r}.campos',${j})`)}</div>`).join('')}</div>

      <div class="sec"><div class="t">Apunta a otra entidad (select) — el nombre es el alias, p.ej. local, visitante <button class="btn btn-sm btn-outline-secondary" onclick="add('${r}.uno',{a:'',dest:'',lab:''})">+ select</button></div>
        ${o.uno.map((u,j)=>`<div class="fila">${T(r+'.uno.'+j+'.a','alias (p.ej. local)',u.a)}
          <select class="form-select form-select-sm" onchange="set('${r}.uno.${j}.dest',this.value)">${optsEnt(u.dest)}</select>
          ${T(r+'.uno.'+j+'.lab','texto visible (p.ej. Equipo local)',u.lab)} ${X(`del('${r}.uno',${j})`)}</div>`).join('')}</div>

      <div class="sec"><div class="t">Relación muchos a muchos (checkboxes con bean intermedio) <button class="btn btn-sm btn-outline-secondary" onclick="add('${r}.muchos',{a:'',dest:'',lab:''})">+ checkboxes</button></div>
        ${o.muchos.map((u,j)=>`<div class="fila">${T(r+'.muchos.'+j+'.a','nombre del bean (p.ej. gusto)',u.a)}
          <select class="form-select form-select-sm" onchange="set('${r}.muchos.${j}.dest',this.value)">${optsEnt(u.dest)}</select>
          ${T(r+'.muchos.'+j+'.lab','texto visible (p.ej. Aficiones)',u.lab)} ${X(`del('${r}.muchos',${j})`)}</div>`).join('')}</div>

      <div class="sec"><div class="t">Enlaces extra en el listado (icono ojo). En la dirección usa {campo} <button class="btn btn-sm btn-outline-secondary" onclick="add('${r}.enlaces',{texto:'',url:''})">+ enlace</button></div>
        ${o.enlaces.map((u,j)=>`<div class="fila">${T(r+'.enlaces.'+j+'.texto','cabecera (p.ej. Resultados)',u.texto)}
          ${T(r+'.enlaces.'+j+'.url','dirección (p.ej. resultado/listar?j={numero})',u.url,2)} ${X(`del('${r}.enlaces',${j})`)}</div>`).join('')}</div>

      <div class="sec"><div class="t">Listar por parámetro GET (p.ej. /resultado/listar?j=2)</div>
        <div class="fila"><label><input type="checkbox" ${o.listar.on?'checked':''} onchange="set('${r}.listar.on',this.checked,true)"> Activar</label>
        ${o.listar.on?`${T(r+'.listar.param','parámetro (p.ej. j)',o.listar.param)}
          <select class="form-select form-select-sm" onchange="set('${r}.listar.por',this.value)">${porOpts}</select>
          ${T(r+'.listar.titulo','título, usa {padre} (p.ej. Jornada número {padre})',o.listar.titulo,2)}`:''}</div>
        ${o.listar.on?`<div class="ayuda">Se busca el registro del select elegido (arriba) por su primer campo. Columnas de esa tabla (opcional, usa {campo} o {alias}):
          <button class="btn btn-sm btn-outline-secondary" onclick="add('${r}.columnas',{cab:'',fmt:''})">+ columna</button></div>
          ${o.columnas.map((u,j)=>`<div class="fila">${T(r+'.columnas.'+j+'.cab','cabecera (p.ej. Equipos)',u.cab)}
          ${T(r+'.columnas.'+j+'.fmt','contenido (p.ej. {local} - {visitante})',u.fmt,2)} ${X(`del('${r}.columnas',${j})`)}</div>`).join('')}`:''}</div>
    </div>`; }).join('');
}

function validar(){
  const ks=S.ents.map(e=>e.k);
  if(!S.ents.length) return 'Añade al menos una entidad.';
  for(const e of S.ents){
    if(!/^[a-z][a-z0-9]*$/.test(e.k)) return 'Cada entidad necesita un nombre en minúsculas, sin espacios ni tildes.';
    if(ks.filter(x=>x===e.k).length>1) return 'Hay dos entidades con el nombre "'+e.k+'".';
    if(!e.campos.some(c=>c.n)) return 'La entidad "'+e.k+'" no tiene ningún campo.';
    for(const r of e.uno.concat(e.muchos)){ if(!r.a||!ks.includes(r.dest)) return 'En "'+e.k+'" hay una relación sin alias o sin entidad destino.'; }
    if(e.listar.on && !e.uno.some(u=>u.a===e.listar.por)) return 'En "'+e.k+'" elige para "Listar por parámetro" uno de sus selects.';
  }
  return '';
}
async function enviar(accion){
  const out=document.getElementById('salida'); const err=validar();
  if(err){ out.textContent='⚠ '+err; return; }
  out.textContent='Trabajando…';
  try{
    const r=await fetch('generador.php',{method:'POST',headers:{'Content-Type':'application/json'},body:JSON.stringify({accion:accion,spec:aSpec(),forzar:document.getElementById('forzar').checked})});
    const j=await r.json();
    out.textContent = accion==='descargar' ? j.codigo : (j.ok?'✔ ':'✖ ')+j.salida;
  }catch(e){ out.textContent='Error: '+e; }
}
document.getElementById('btnEjemplo').onclick=async()=>{
  const v=document.getElementById('ejemplo').value; if(!v) return;
  const j=await (await fetch('generador.php?ejemplo='+v)).json(); if(j){ S=desdeSpec(j); render(); }
};
S=desdeSpec(INICIAL); if(!S.ents.length) addEnt(); else render();
</script>
</body>
</html>
