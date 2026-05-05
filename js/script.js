let profile = document.querySelector('.header .profile');
let navbar = document.querySelector('.header .navbar');
document.querySelector('#user-btn')?.addEventListener('click', () => { profile?.classList.toggle('active'); navbar?.classList.remove('active'); });
document.querySelector('#menu-btn')?.addEventListener('click', () => { navbar?.classList.toggle('active'); profile?.classList.remove('active'); });
window.onscroll = () => { profile?.classList.remove('active'); navbar?.classList.remove('active'); };
const toggle = document.querySelector('#dark-toggle');
if(localStorage.getItem('bb_dark') === 'on') document.body.classList.add('dark');
toggle?.addEventListener('click', () => { document.body.classList.toggle('dark'); localStorage.setItem('bb_dark', document.body.classList.contains('dark') ? 'on' : 'off'); });
setTimeout(()=>{ document.querySelectorAll('.toast').forEach(t=>t.remove()); }, 3500);
