function showToast(msg,type='success'){
  const t=document.createElement('div');
  t.className='toast'+(type==='error'?' err':'');
  t.textContent=msg;
  document.getElementById('tc').appendChild(t);
  setTimeout(()=>t.remove(),3200);
}
