// Toggle sidebar slide (klik "=")
document.getElementById('menuToggle')?.addEventListener('click', ()=>{
  document.getElementById('sidebar')?.classList.toggle('open');
});

// Delegated plus/minus controls on pages
document.querySelectorAll('.qty-ctrl').forEach(ctrl=>{
  const input = ctrl.querySelector('input[type=number]');
  ctrl.querySelector('.minus')?.addEventListener('click', ()=>{ input.stepDown(); input.dispatchEvent(new Event('change')); });
  ctrl.querySelector('.plus')?.addEventListener('click', ()=>{ input.stepUp(); input.dispatchEvent(new Event('change')); });
});

