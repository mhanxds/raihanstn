// ── SWEET ALERT ──
function successAlert(msg){Swal.fire({toast:true,position:"top-end",icon:"success",title:msg,showConfirmButton:false,timer:3000,timerProgressBar:true})}
function errorAlert(msg){Swal.fire({toast:true,position:"top-end",icon:"error",title:msg,showConfirmButton:false,timer:3000,timerProgressBar:true})}

// ── DARK MODE ──
document.addEventListener('DOMContentLoaded',function(){
  const toggle=document.getElementById('darkToggle');
  const icon=document.getElementById('darkIcon');
  function updateIcon(){
    const dark=document.documentElement.getAttribute('data-theme')==='dark';
    if(icon) icon.innerHTML=dark
      ?'<circle cx="12" cy="12" r="5"/><line x1="12" y1="1" x2="12" y2="3"/><line x1="12" y1="21" x2="12" y2="23"/><line x1="4.22" y1="4.22" x2="5.64" y2="5.64"/><line x1="18.36" y1="18.36" x2="19.78" y2="19.78"/><line x1="1" y1="12" x2="3" y2="12"/><line x1="21" y1="12" x2="23" y2="12"/><line x1="4.22" y1="19.78" x2="5.64" y2="18.36"/><line x1="18.36" y1="5.64" x2="19.78" y2="4.22"/>'
      :'<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79z"/>';
  }
  updateIcon();
  if(toggle) toggle.addEventListener('click',function(){
    const isDark=document.documentElement.getAttribute('data-theme')==='dark';
    if(isDark){document.documentElement.removeAttribute('data-theme');localStorage.setItem('theme','light')}
    else{document.documentElement.setAttribute('data-theme','dark');localStorage.setItem('theme','dark')}
    updateIcon();
  });

  // Number input scroll disable
  document.querySelectorAll('input[type="number"]').forEach(function(el){el.addEventListener('wheel',function(e){e.preventDefault()},{passive:false})});
  initConfirmModal();
});

// ── CONFIRM MODAL ──
function initConfirmModal(){var o=document.getElementById('confirmOverlay');if(o)o.addEventListener('click',function(e){if(e.target===this)closeConfirmDialog()})}
let confirmCallback=null;
function showConfirmDialog(msg,onConfirm){
  var o=document.getElementById('confirmOverlay'),m=document.getElementById('confirmMessage'),b=document.getElementById('confirmBtn');
  if(!o||!m){if(confirm(msg))onConfirm();return}
  confirmCallback=onConfirm;m.textContent=msg;o.classList.add('active');
  if(b)setTimeout(function(){b.focus()},100);
}
function closeConfirmDialog(){var o=document.getElementById('confirmOverlay');if(o)o.classList.remove('active');confirmCallback=null}
function confirmAction(){if(confirmCallback&&typeof confirmCallback==='function')confirmCallback();closeConfirmDialog()}
document.addEventListener('keydown',function(e){if(e.key==='Escape'){
  var c=document.getElementById('confirmOverlay');if(c&&c.classList.contains('active'))closeConfirmDialog();
  var f=document.getElementById('floatingOverlay');if(f&&f.classList.contains('active'))toggleFloatingForm();
}});

// ── KATEGORI BUKU ──
function loadCategories(selectedId){
  var s=document.getElementById('categorySelect');if(!s)return;
  var fd=new FormData();fd.append('action','load_categories');
  fetch('add_category.php',{method:'POST',body:fd}).then(r=>r.json()).then(d=>{
    if(d.success&&d.data){while(s.options.length>1)s.remove(1);
      d.data.forEach(c=>{var o=document.createElement('option');o.value=c.id;o.textContent=c.nama;if(selectedId&&c.id===parseInt(selectedId))o.selected=true;s.appendChild(o)})
    }
  }).catch(e=>console.error(e));
}
function toggleFloatingForm(){
  var o=document.getElementById('floatingOverlay');if(!o)return;o.classList.toggle('active');
  if(!o.classList.contains('active')){var m=document.getElementById('floatingMessage'),n=document.getElementById('categoryName'),d=document.getElementById('categoryDesc');if(m)m.innerHTML='';if(n)n.value='';if(d)d.value=''}
}
function tambahKategori(){
  var n=document.getElementById('categoryName'),d=document.getElementById('categoryDesc'),m=document.getElementById('floatingMessage'),b=document.getElementById('submitBtn');
  if(!n||!d||!m||!b)return;var nama=n.value.trim();
  if(!nama){m.innerHTML='<div class="message error">Nama harus diisi!</div>';return}
  b.disabled=true;b.textContent='Menyimpan...';
  var fd=new FormData();fd.append('action','add_category');fd.append('nama',nama);fd.append('deskripsi',d.value.trim());
  fetch('add_category.php',{method:'POST',body:fd}).then(r=>r.json()).then(data=>{
    b.disabled=false;b.textContent='Simpan Kategori';
    if(data.success){m.innerHTML='<div class="message success">✓ Berhasil!</div>';n.value='';d.value='';loadCategories();setTimeout(()=>{toggleFloatingForm();m.innerHTML=''},1200)}
    else m.innerHTML='<div class="message error">✗ '+(data.message||'Gagal')+'</div>'
  }).catch(e=>{b.disabled=false;b.textContent='Simpan Kategori';m.innerHTML='<div class="message error">✗ '+e.message+'</div>'});
}

// ── MULTI-BOOK LOAN ──
let bookCount=1;
function addBookRow(){
  bookCount++;
  var container=document.getElementById('bookRows');if(!container)return;
  var tpl=document.getElementById('bookRowTemplate');if(!tpl)return;
  var clone=tpl.content.cloneNode(true);
  clone.querySelector('.book-select').name='books['+bookCount+'][book_id]';
  clone.querySelector('.book-qty').name='books['+bookCount+'][jumlah]';
  container.appendChild(clone);
}
function removeBookRow(btn){
  var row=btn.closest('.book-row');
  var container=document.getElementById('bookRows');
  if(container&&container.children.length>1) row.remove();
}
