(function(w){
 w.App=w.App||{}; const App=w.App;
 App.effects={
  initParticles(){
    if(!window.tsParticles) return;
    tsParticles.load('particles',{
      background:{color:{value:'transparent'}},
      fpsLimit:60,
      particles:{
        number:{value:40},
        color:{value:['#ff2bd6','#00e1ff','#ffe066']},
        links:{enable:true,color:'#6dd6ff',opacity:.3},
        move:{enable:true,speed:1.1},
        size:{value:{min:1,max:3}},
        opacity:{value:.35}
      }
    });
  },
  initTilt(){
    document.querySelectorAll('.tilt .service-card').forEach(card=>{
      card.addEventListener('mousemove',e=>{
        const r=card.getBoundingClientRect(), x=(e.clientX-r.left)/r.width, y=(e.clientY-r.top)/r.height;
        card.style.transform=`perspective(700px) rotateX(${(0.5-y)*6}deg) rotateY(${(x-0.5)*8}deg)`;
      });
      card.addEventListener('mouseleave',()=>{ card.style.transform='translateY(-8px) scale(1.02)'; });
    });
  },
  fireConfetti(){
    if(window.confetti){ confetti({particleCount:60, spread:70, origin:{y:.75}}); }
  }
 };
})(window);