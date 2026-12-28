document.addEventListener('DOMContentLoaded',()=>{document.querySelectorAll('[data-confirm]').forEach(el=>el.addEventListener('click',e=>{if(!confirm(el.dataset.confirm))e.preventDefault()}));});
document.addEventListener('click',event=>{
  const toggle=event.target.closest('[data-password-toggle]');
  if(!toggle)return;
  const input=document.getElementById(toggle.getAttribute('aria-controls'));
  if(!(input instanceof HTMLInputElement))return;
  const showPassword=input.type==='password';
  input.type=showPassword?'text':'password';
  toggle.setAttribute('aria-pressed',String(showPassword));
  toggle.setAttribute('aria-label',showPassword?'Sembunyikan password':'Tampilkan password');
  const icon=toggle.querySelector('i');
  if(icon){
    icon.classList.toggle('bi-eye',showPassword);
    icon.classList.toggle('bi-eye-slash',!showPassword);
  }
});
