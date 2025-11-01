(function(win){
  win.App=win.App||{}; const App=win.App;
  App.main={ init(){
    if(App.effects){ App.effects.initParticles(); App.effects.initTilt(); }
    if(App.animations) App.animations.init();
    if(App.chatbot) App.chatbot.init();

    document.querySelectorAll('a[href^="#"]').forEach(a=>{
      a.addEventListener('click',e=>{
        const id=a.getAttribute('href').slice(1), el=document.getElementById(id);
        if(el){ e.preventDefault(); el.scrollIntoView({behavior:'smooth'}); }
      });
    });

    const serviceSelect=document.getElementById('service');
    document.querySelectorAll('.service-card').forEach(card=>{
      card.addEventListener('click',()=>{
        document.querySelectorAll('.service-card').forEach(c=>c.classList.remove('active'));
        card.classList.add('active');
        const s=card.dataset.service;
        if(serviceSelect){ serviceSelect.value=s; document.getElementById('contacto').scrollIntoView({behavior:'smooth'}); }
        if(App.audio && App.audio.beep) App.audio.beep();
      });
    });

    const filterButtons=document.querySelectorAll('.filters .chip');
    const items=[...document.querySelectorAll('.masonry .item')];
    filterButtons.forEach(btn=>btn.addEventListener('click',()=>{
      filterButtons.forEach(b=>b.classList.remove('active')); btn.classList.add('active');
      const f=btn.dataset.filter;
      if(f==='all'){ items.forEach(it=>it.style.display='inline-block'); }
      else { items.forEach(it=>{ it.style.display=(it.dataset.cat===f)?'inline-block':'none'; }); }
    }));

    const width_cm=document.getElementById('width_cm'),
          height_cm=document.getElementById('height_cm'),
          qty=document.getElementById('qty'),
          vinylOpts=document.getElementById('vinyl-opts'),
          vinylVariant=document.getElementById('vinyl_variant'),
          estimateSpan=document.getElementById('quote-estimate'),
          totalPenInput=document.getElementById('total_pen');

    const toggleVinyl=()=>{ if(!serviceSelect||!vinylOpts) return; vinylOpts.style.display=(serviceSelect.value.toLowerCase()==='vinil')?'flex':'none'; };
    const computePrice=()=>{
      const s=(serviceSelect&&serviceSelect.value||'').toLowerCase(),
            w=parseFloat(width_cm&&width_cm.value||'0')||0,
            h=parseFloat(height_cm&&height_cm.value||'0')||0,
            q=Math.max(1,parseInt(qty&&qty.value||'1',10));
      let total=0;
      if(s==='vinil'){
        const vv=(vinylVariant&&vinylVariant.value||'normal').toLowerCase();
        const unit=(vv==='laminado'||vv==='troquelado')?50:40;
        const sheetW=(vv==='troquelado')?145:150, sheetH=60;
        let sheetsPerUnit = 1;
        if(w>0 && h>0){
          const area_cm = (w)*(h);
          const sheetArea = (sheetW*sheetH);
          sheetsPerUnit = Math.max(1, Math.ceil(area_cm / sheetArea));
        }
        total = unit * sheetsPerUnit * q;
      } else{
        const area=(w/100)*(h/100);
        if(area>0){ const base=(area<1)?10:area*15; total=base*q; }
      }
      total=Math.round(total*100)/100;
      if(estimateSpan) estimateSpan.textContent=total.toFixed(2);
      if(totalPenInput) totalPenInput.value=total.toFixed(2);
      return total;
    };
    [serviceSelect,width_cm,height_cm,qty,vinylVariant].forEach(el=>{
      if(el) el.addEventListener('input',()=>{ toggleVinyl(); computePrice(); });
    });
    toggleVinyl(); computePrice();

    const quoteForm=document.getElementById('quote-form');
    if(quoteForm){
      quoteForm.addEventListener('submit',async e=>{
        e.preventDefault(); computePrice();
        const fd=new FormData(quoteForm);
        const btn=quoteForm.querySelector('button[type="submit"]');
        const original=btn.textContent; btn.disabled=true; btn.textContent='Enviando...';
        try{
          const res=await fetch('../api/quote_create.php',{method:'POST',body:fd});
          const data=await res.json();
          if(data.ok){ alert('¡Solicitud enviada! Precio estimado S/ '+(data.total_pen??fd.get('total_pen'))); if(App.effects) App.effects.fireConfetti(); quoteForm.reset(); toggleVinyl(); computePrice(); }
          else { alert('Error: '+(data.error||'No se pudo enviar')); }
        }catch(err){ alert('Error de red.'); }
        finally{ btn.disabled=false; btn.textContent=original; }
      });
    }

    const contactForm=document.getElementById('contact-form');
    if(contactForm){
      contactForm.addEventListener('submit',async e=>{
        e.preventDefault();
        const fd=new FormData(contactForm);
        const btn=contactForm.querySelector('button[type="submit"]');
        const original=btn.textContent; btn.disabled=true; btn.textContent='Enviando...';
        try{
          const res=await fetch('../api/contact_create.php',{method:'POST',body:fd});
          const data=await res.json();
          if(data.ok){ alert('¡Mensaje enviado! ID #'+data.id); contactForm.reset(); }
          else { alert('Error: '+(data.error||'No se pudo enviar')); }
        }catch(err){ alert('Error de red.'); }
        finally{ btn.disabled=false; btn.textContent=original; }
      });
    }
  }};
})(window);

const commentForm=document.getElementById('comment-form');
if(commentForm){
  commentForm.addEventListener('submit',async e=>{
    e.preventDefault();
    const fd=new FormData(commentForm);
    const res=await fetch('api/comments_create.php',{method:'POST',body:fd});
    const data=await res.json();
    if(data.ok){ alert('¡Gracias por tu opinión!'); commentForm.reset(); loadComments(); }
    else alert('Error al enviar comentario');
  });
}
async function loadComments(){
  const list=document.getElementById('comments-list');
  const res=await fetch('api/comments_list.php');
  const data=await res.json();
  if(data.ok){
    list.innerHTML=data.data.map(c=>`
      <div class="comment glass">
        <strong>${c.name}</strong> — <span>${'★'.repeat(c.stars)}</span>
        <p>${c.message}</p>
        <small>${c.fecha}</small>
      </div>
    `).join('');
  }
}
loadComments();
