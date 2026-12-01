(() => {
 const toggle=document.querySelector('.menu-toggle');
 const nav=document.querySelector('.nav');
 toggle?.addEventListener('click',()=>{const open=nav.classList.toggle('open');toggle.setAttribute('aria-expanded',String(open));toggle.setAttribute('aria-label',open?'Close navigation':'Open navigation')});
 nav?.querySelectorAll('a').forEach(a=>a.addEventListener('click',()=>{nav.classList.remove('open');toggle?.setAttribute('aria-expanded','false')}));
 const revealItems=document.querySelectorAll('.reveal');
 if('IntersectionObserver' in window){const observer=new IntersectionObserver(entries=>entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('visible');observer.unobserve(entry.target)}}),{threshold:.12});revealItems.forEach(el=>observer.observe(el))}
 else revealItems.forEach(el=>el.classList.add('visible'));
 const form=document.getElementById('contactForm'), feedback=document.getElementById('formFeedback');
 form?.addEventListener('submit',async e=>{
  e.preventDefault();feedback.className='form-feedback';
  if(!form.reportValidity()){feedback.textContent='Please complete all required fields using valid details.';feedback.classList.add('error');return}
  const button=form.querySelector('button[type=submit]');button.disabled=true;button.textContent='Sending…';
  try{
   const response=await fetch(form.action,{method:'POST',body:new FormData(form),headers:{'Accept':'application/json'}});
   const result=await response.json();
   if(!response.ok||!result.success)throw new Error(result.message||'Message could not be sent.');
   feedback.textContent=result.message||'Your message was sent successfully.';feedback.classList.add('success');form.reset();
  }catch(err){feedback.textContent=err.message==='Failed to fetch'?'Could not reach the server. Please email directly instead.':err.message;feedback.classList.add('error')}
  finally{button.disabled=false;button.innerHTML='Send message <span>↗</span>'}
 });
})();