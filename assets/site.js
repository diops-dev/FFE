// FFE — interactions légères
document.addEventListener('click', function(e){
  // nav mobile toggle
  var t = e.target.closest('[data-nav-toggle]');
  if(t){ document.querySelector('.nav')?.classList.toggle('open'); }

  // dropdown toggle
  var dd = e.target.closest('[data-dropdown-toggle]');
  if(dd){
    var parent = dd.closest('.nav-dropdown');
    // close others
    document.querySelectorAll('.nav-dropdown.open').forEach(function(el){
      if(el !== parent) el.classList.remove('open');
    });
    if(parent) parent.classList.toggle('open');
    return;
  }

  // close dropdown on outside click
  if(!e.target.closest('.nav-dropdown')){
    document.querySelectorAll('.nav-dropdown.open').forEach(function(el){
      el.classList.remove('open');
    });
  }
});
// année dynamique
document.querySelectorAll('[data-year]').forEach(function(el){
  el.textContent = new Date().getFullYear();
});
// formulaire contact : envoi direct depuis le site (envoi-contact.php), sans ouvrir de messagerie
var form = document.getElementById('contact-form');
if(form){
  var okBox = document.getElementById('form-success');
  var errBox = document.getElementById('form-error');
  var btn = form.querySelector('button[type="submit"]');
  var btnTexte = btn ? btn.textContent : '';
  var montrer = function(el, texte){
    if(!el) return;
    if(texte){ var sp = el.querySelector('span'); if(sp) sp.textContent = texte; }
    el.style.display = 'flex';
    el.scrollIntoView({behavior:'smooth', block:'center'});
  };
  form.addEventListener('submit', function(e){
    e.preventDefault();
    if(okBox) okBox.style.display = 'none';
    if(errBox) errBox.style.display = 'none';
    var v = function(id){ var el=document.getElementById(id); return el ? el.value.trim() : ''; };
    if(!v('nom') || !v('tel')){
      montrer(errBox, 'Merci d\'indiquer au moins votre nom et votre téléphone.');
      return;
    }
    if(btn){ btn.disabled = true; btn.textContent = 'Envoi en cours…'; }
    fetch('envoi-contact.php', { method:'POST', body:new FormData(form), headers:{'Accept':'application/json'} })
      .then(function(r){ return r.json().catch(function(){ return {ok:false}; }); })
      .then(function(rep){
        if(rep && rep.ok){
          form.reset();
          montrer(okBox);
        } else {
          montrer(errBox, (rep && rep.erreur) || 'L\'envoi a échoué. Appelez-nous au 06 63 46 73 65.');
        }
      })
      .catch(function(){
        montrer(errBox, 'L\'envoi a échoué (connexion). Appelez-nous au 06 63 46 73 65.');
      })
      .then(function(){
        if(btn){ btn.disabled = false; btn.textContent = btnTexte; }
      });
  });
}
