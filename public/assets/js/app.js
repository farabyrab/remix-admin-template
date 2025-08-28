function qs(sel, root=document){return root.querySelector(sel)}
function qsa(sel, root=document){return Array.from(root.querySelectorAll(sel))}

function toggleSidebar(){
  const sidebar = qs('.sidebar');
  if(!sidebar) return;
  sidebar.classList.toggle('collapsed');
}

document.addEventListener('click', (e)=>{
  const btn = e.target.closest('[data-toggle-sidebar]');
  if(btn){
    toggleSidebar();
  }
});

// Simple reactive chart update based on table data in reports
function updateCharts(){
  const table = qs('#orders-table tbody');
  const canvas = qs('#chart');
  if(!table || !canvas) return;
  const counts = {};
  qsa('tr', table).forEach(tr=>{
    const cells = qsa('td', tr);
    if(cells.length === 0) return;
    const menu = cells[2]?.textContent?.trim() || 'Lainnya';
    const qty = parseInt(cells[4]?.textContent||'0',10) || 0;
    counts[menu] = (counts[menu]||0) + qty;
  });
  const labels = Object.keys(counts);
  const values = Object.values(counts);
  const max = Math.max(1, ...values);
  canvas.innerHTML = '';
  const barWrap = document.createElement('div');
  barWrap.style.display='flex';
  barWrap.style.alignItems='flex-end';
  barWrap.style.gap='12px';
  barWrap.style.height='180px';
  labels.forEach((label,i)=>{
    const bar = document.createElement('div');
    bar.style.width='40px';
    bar.style.background='var(--orange)';
    bar.style.height=((values[i]/max)*160+12)+'px';
    bar.title = label+': '+values[i];
    barWrap.appendChild(bar);
  });
  canvas.appendChild(barWrap);
}

document.addEventListener('input', (e)=>{
  if(e.target.closest('#orders-table')){
    updateCharts();
  }
});

document.addEventListener('DOMContentLoaded', updateCharts);

// Questionnaire pie updater
function updatePie(){
  const table = qs('#q-table tbody');
  const pie = qs('#chart-pie');
  if(!table || !pie) return;
  // Sum SS,S,N,TS,STS columns per row
  const totals = {SS:0,S:0,N:0,TS:0,STS:0};
  qsa('tr', table).forEach(tr=>{
    const cells = qsa('td', tr);
    if(cells.length < 9) return;
    totals.SS += parseFloat(cells[2].textContent||'0')||0;
    totals.S  += parseFloat(cells[3].textContent||'0')||0;
    totals.N  += parseFloat(cells[4].textContent||'0')||0;
    totals.TS += parseFloat(cells[5].textContent||'0')||0;
    totals.STS+= parseFloat(cells[6].textContent||'0')||0;
  });
  const sum = Object.values(totals).reduce((a,b)=>a+b,0) || 1;
  const pcts = Object.values(totals).map(v=>v/sum*100);
  // Colors for slices
  const colors = ['#22c55e','#3b82f6','#eab308','#f97316','#ef4444'];
  // Build conic-gradient stops
  let acc = 0; const stops = pcts.map((p,i)=>{
    const s = `${colors[i]} ${acc}% ${acc+=p}%`;
    return s;
  });
  pie.style.background = `conic-gradient(${stops.join(',')})`;
}

document.addEventListener('input',(e)=>{
  if(e.target.closest('#q-table')) updatePie();
});

document.addEventListener('DOMContentLoaded', updatePie);

