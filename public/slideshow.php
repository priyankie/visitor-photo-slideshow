<?php
require_once __DIR__ . '/../app/includes/functions.php';
$pageTitle = 'Live slideshow';
?>
<!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Live slideshow</title><link rel="stylesheet" href="<?= e(BASE_URL) ?>/assets/style.css"></head>
<body class="slideshow">
<div class="slide-top">Visitor Moments · Live display</div>
<div id="stage"><div class="slide-empty"><h1>Welcome!</h1><p>Approved visitor photos will appear here.</p></div></div>
<div class="slide-overlay" id="counter">Waiting for approved photos…</div>
<script>
const feedUrl = <?= json_encode(BASE_URL . '/slideshow-feed.php') ?>;
let photos = [], index = 0, lastIdSet = '';
const stage = document.getElementById('stage');
const counter = document.getElementById('counter');
function renderEmpty(){
  stage.innerHTML = '<div class="slide-empty"><h1>Welcome!</h1><p>Approved visitor photos will appear here.</p></div>';
  counter.textContent = 'Waiting for approved photos…';
}
function showSlide(){
  if(!photos.length){renderEmpty();return;}
  const p=photos[index];
  stage.innerHTML='';
  const img=document.createElement('img');
  img.className='slide-image active'; img.alt='Approved visitor photograph'; img.src=p.url;
  stage.appendChild(img);
  counter.textContent=(index+1)+' / '+photos.length;
}
async function refreshQueue(){
  try{
    const response=await fetch(feedUrl,{cache:'no-store'});
    if(!response.ok) throw new Error('feed unavailable');
    const data=await response.json();
    const incoming=Array.isArray(data.photos)?data.photos:[];
    const key=incoming.map(p=>p.id).join(',');
    if(key!==lastIdSet){
      const currentId=photos[index]?.id;
      photos=incoming; lastIdSet=key;
      const found=photos.findIndex(p=>p.id===currentId);
      index=found>=0?found:0;
      showSlide();
    }
  }catch(e){counter.textContent='Connection interrupted · reconnecting…';}
}
refreshQueue(); setInterval(refreshQueue,10000);
setInterval(()=>{if(photos.length){index=(index+1)%photos.length;showSlide();}},5000);
document.addEventListener('click',()=>{if(document.documentElement.requestFullscreen&&!document.fullscreenElement)document.documentElement.requestFullscreen().catch(()=>{});});
</script></body></html>
