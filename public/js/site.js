(()=>{
const $=(s,c=document)=>[...c.querySelectorAll(s)],nav=document.getElementById('nav'),b=document.querySelector('.burger');
const shut=()=>{nav.classList.remove('open');b.setAttribute('aria-expanded','false');b.innerHTML='&#9776;'};
b.onclick=()=>{const o=nav.classList.toggle('open');b.setAttribute('aria-expanded',o);b.innerHTML=o?'&#10005;':'&#9776;'};
$('.sub-t').forEach(t=>t.onclick=e=>{e.preventDefault();t.parentElement.classList.toggle('open')});
$('.nav a').forEach(a=>a.addEventListener('click',()=>{if(!(a.nextElementSibling&&a.nextElementSibling.classList.contains('sub-t')))shut()}));
addEventListener('keydown',e=>e.key==='Escape'&&shut());
})();
