document.addEventListener('DOMContentLoaded',()=>{
 const toggle=document.querySelector('.menu-toggle');
 const nav=document.querySelector('.main-nav');
 if(toggle&&nav){toggle.addEventListener('click',()=>{const open=nav.classList.toggle('is-open');toggle.setAttribute('aria-expanded',open?'true':'false');});}
 const slider=document.querySelector('[data-slider]');
 if(!slider)return;
 const slides=[...slider.querySelectorAll('[data-slide]')];
 const dots=[...slider.querySelectorAll('[data-go]')];
 if(slides.length<2)return;
 let active=0,timer=null;
 const show=(index)=>{
  active=(index+slides.length)%slides.length;
  slides.forEach((slide,i)=>{const selected=i===active;slide.classList.toggle('is-active',selected);slide.setAttribute('aria-hidden',selected?'false':'true');const link=slide.querySelector('.slide-image');if(link)link.tabIndex=selected?0:-1;});
  dots.forEach((dot,i)=>{const selected=i===active;dot.classList.toggle('is-active',selected);dot.setAttribute('aria-current',selected?'true':'false');});
 };
 const stop=()=>{if(timer){clearInterval(timer);timer=null;}};
 const start=()=>{stop();if(!window.matchMedia('(prefers-reduced-motion: reduce)').matches)timer=setInterval(()=>show(active+1),6500);};
 slider.querySelector('.slider-prev')?.addEventListener('click',()=>{show(active-1);start();});
 slider.querySelector('.slider-next')?.addEventListener('click',()=>{show(active+1);start();});
 dots.forEach(dot=>dot.addEventListener('click',()=>{show(Number(dot.dataset.go));start();}));
 slider.addEventListener('mouseenter',stop);slider.addEventListener('mouseleave',start);
 slider.addEventListener('focusin',stop);slider.addEventListener('focusout',start);
 document.addEventListener('visibilitychange',()=>document.hidden?stop():start());
 start();
});
