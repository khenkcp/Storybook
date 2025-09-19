const textEl       = document.getElementById('text');
const curEl        = document.getElementById('cur');
const totalEl      = document.getElementById('total');
const progEl       = document.getElementById('prog');
const prevBtn      = document.getElementById('prev');
const nextBtn      = document.getElementById('next');
const restartBtn   = document.getElementById('restart');
const toggleTypeBtn= document.getElementById('toggle-animate');

let pageIndex = parseInt(localStorage.getItem('pageIndex')) || 0;
let typing    = true;
let interval  = null;
let autoNext  = false;

const autoNextBtn = document.getElementById('auto-next');
const bgMusic     = document.getElementById('bg-music');
const toggleMusicBtn = document.getElementById('toggle-music');
const endOptions = document.getElementById('end-options');

// ================= Render Page =================
function renderPage() {
  const page = pages[pageIndex];
  curEl.textContent = pageIndex + 1;
  totalEl.textContent = pages.length;
  progEl.style.width = ((pageIndex + 1) / pages.length * 100) + "%";

  if (interval) clearInterval(interval);

  textEl.textContent = "";
  textEl.classList.add("show");

  if (typing) {
    let i = 0;
    interval = setInterval(() => {
      if (i < page.length) {
        textEl.textContent += page[i++];
      } else {
        clearInterval(interval);
        if (autoNext && pageIndex < pages.length - 1) {
          setTimeout(() => { pageIndex++; renderPage(); }, 1500);
        }
      }
    }, 40);
  } else {
    textEl.textContent = page;
    if (autoNext && pageIndex < pages.length - 1) {
      setTimeout(() => { pageIndex++; renderPage(); }, 1500);
    }
  }

  localStorage.setItem('pageIndex', pageIndex);
  stopVoice();
  showEndOptions();
}

// ================= End-of-Story =================
function showEndOptions() {
  if (pageIndex === pages.length - 1) {
    endOptions.style.display = "block";
  } else {
    endOptions.style.display = "none";
  }
}

// ================= Navigation Buttons =================
if (prevBtn) prevBtn.addEventListener('click', () => { if(pageIndex>0){pageIndex--; stopVoice(); renderPage();}});
if (nextBtn) nextBtn.addEventListener('click', () => { if(pageIndex<pages.length-1){pageIndex++; stopVoice(); renderPage();}});
if (restartBtn) restartBtn.addEventListener('click', () => { pageIndex=0; stopVoice(); renderPage();});
if (toggleTypeBtn) toggleTypeBtn.addEventListener('click', () => { typing = !typing; renderPage(); });

// ================= Auto-Next Button =================
if (autoNextBtn) autoNextBtn.addEventListener('click', () => {
  autoNext = !autoNext;
  autoNextBtn.textContent = autoNext ? "⏸ Auto-Next" : "▶ Auto-Next";
});

// ================= Lofi Music =================
if (toggleMusicBtn) toggleMusicBtn.addEventListener('click', () => {
  if (bgMusic.paused) { bgMusic.play(); toggleMusicBtn.textContent="⏸ Pause Lofi"; }
  else { bgMusic.pause(); toggleMusicBtn.textContent="🎵 Play Lofi"; }
});

// ================= Voice Reader =================
let utterance = null;
const playBtn = document.getElementById('play-voice');
const pauseBtn = document.getElementById('pause-voice');
const stopBtn = document.getElementById('stop-voice');

function speakCurrentPage() { 
  stopVoice(); 
  utterance=new SpeechSynthesisUtterance(pages[pageIndex]); 
  utterance.lang='en-US'; 
  utterance.rate=1; 
  utterance.pitch=1; 
  speechSynthesis.speak(utterance);
}

function stopVoice() { 
  if(speechSynthesis.speaking||speechSynthesis.paused){speechSynthesis.cancel();} 
  utterance=null; 
}

if(playBtn) playBtn.addEventListener('click', ()=>{ if(speechSynthesis.paused){speechSynthesis.resume();} else {speakCurrentPage();}});
if(pauseBtn) pauseBtn.addEventListener('click', ()=>{ if(speechSynthesis.speaking) speechSynthesis.pause(); });
if(stopBtn) stopBtn.addEventListener('click', stopVoice);

// Stop audio and music when leaving page/tab
window.addEventListener("beforeunload", () => { stopVoice(); if(bgMusic) bgMusic.pause(); });
document.addEventListener("visibilitychange", () => { if(document.hidden){ stopVoice(); if(bgMusic) bgMusic.pause(); }});

// ================= Meteor Shower =================
const canvas = document.getElementById('rain');
if(canvas){
  const ctx = canvas.getContext('2d');
  let meteors = [];

  function resize(){canvas.width=window.innerWidth; canvas.height=window.innerHeight;}
  window.addEventListener('resize', resize);
  resize();

  function createMeteor(){return {x:Math.random()*canvas.width, y:Math.random()*-200, len:200+Math.random()*200, speed:5+Math.random()*5, angle:Math.PI/4, opacity:Math.random()*0.7+0.3};}
  for(let i=0;i<20;i++){meteors.push(createMeteor());}

  function drawMeteor(m){ 
    const xEnd=m.x+m.len*Math.cos(m.angle); 
    const yEnd=m.y+m.len*Math.sin(m.angle);
    const grad=ctx.createLinearGradient(m.x,m.y,xEnd,yEnd); 
    grad.addColorStop(0,`rgba(255,255,255,${m.opacity})`); 
    grad.addColorStop(1,'rgba(255,255,255,0)'); 
    ctx.strokeStyle=grad; 
    ctx.lineWidth=2; 
    ctx.beginPath(); 
    ctx.moveTo(m.x,m.y); 
    ctx.lineTo(xEnd,yEnd); 
    ctx.stroke();
  }

  function animate(){
    ctx.clearRect(0,0,canvas.width,canvas.height);
    meteors.forEach(m=>{
      drawMeteor(m);
      m.x+=m.speed*Math.cos(m.angle);
      m.y+=m.speed*Math.sin(m.angle);
      if(m.x>canvas.width||m.y>canvas.height){ 
        Object.assign(m, createMeteor()); 
        m.y=-Math.random()*200;
      }
    });
    requestAnimationFrame(animate);
  }
  animate();
}

// ================= Initial Load =================
if(typeof pages !== "undefined") renderPage();
