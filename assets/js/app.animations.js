(function(w){
 w.App=w.App||{}; const App=w.App;
 App.animations={ init(){
   if(!window.gsap) return;
   const tl=gsap.timeline({defaults:{duration:.8,ease:'power3.out'}});
   tl.from('header .logo',{y:-20,opacity:0}).from('header nav a',{y:-14,opacity:0,stagger:.05},'<');
   tl.from('.hero .neon-title',{y:20,opacity:0}).from('.hero .lead',{y:20,opacity:0},'<.1');
   gsap.utils.toArray('.service-card').forEach((card,i)=>{
     gsap.from(card,{scrollTrigger:{trigger:card,start:'top 80%'},y:20,opacity:0,delay:i*.05});
   });
 }};
})(window);