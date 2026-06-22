/* اكسترا جول — Laravel front (app.js) */
(function () {
  'use strict';
  var root = document.documentElement;
  var CSRF = (document.querySelector('meta[name="csrf-token"]') || {}).content || '';

  /* theme */
  try { if (localStorage.getItem('eg-theme') === 'light') root.setAttribute('data-theme', 'light'); } catch (e) {}
  document.querySelectorAll('.theme-toggle').forEach(function (b) {
    b.addEventListener('click', function () {
      var light = root.getAttribute('data-theme') === 'light';
      if (light) { root.removeAttribute('data-theme'); try { localStorage.setItem('eg-theme','dark'); } catch(e){} }
      else { root.setAttribute('data-theme','light'); try { localStorage.setItem('eg-theme','light'); } catch(e){} }
    });
  });

  /* drawer */
  var drawer = document.getElementById('drawer');
  document.querySelectorAll('.menu-toggle').forEach(function (b) { b.addEventListener('click', function(){ if(drawer) drawer.classList.add('open'); }); });
  if (drawer) drawer.querySelectorAll('.drawer-bg, .drawer-close').forEach(function (el) { el.addEventListener('click', function(){ drawer.classList.remove('open'); }); });

  /* search (server-side) */
  var search = document.getElementById('search');
  document.querySelectorAll('.search-trigger').forEach(function (b) { b.addEventListener('click', function(){ if(search){ search.classList.add('open'); var i=search.querySelector('input'); if(i) setTimeout(function(){i.focus();},120);} }); });
  if (search) {
    var inp = search.querySelector('input'); var res = search.querySelector('#searchResults'); var t;
    function run(q){
      q=(q||'').trim();
      if(!q){ res.innerHTML=''; return; }
      fetch('/search?q='+encodeURIComponent(q),{headers:{'Accept':'application/json'}})
        .then(function(r){return r.json();})
        .then(function(list){
          if(!list.length){ res.innerHTML='<div class="sr-empty">لا توجد نتائج مطابقة لـ «'+q+'»</div>'; return; }
          res.innerHTML=list.map(function(a){
            return '<a href="'+a.url+'"><span class="sr-cat" style="background:'+a.color+';color:'+a.text+'">'+a.category+'</span><span class="sr-tx">'+a.title+'</span></a>';
          }).join('');
        }).catch(function(){ res.innerHTML='<div class="sr-empty">تعذّر تنفيذ البحث الآن</div>'; });
    }
    if(inp) inp.addEventListener('input', function(){ clearTimeout(t); var v=this.value; t=setTimeout(function(){run(v);},220); });
    search.querySelectorAll('.search-close').forEach(function (el){ el.addEventListener('click', function(){ search.classList.remove('open'); }); });
    search.addEventListener('click', function(e){ if(e.target===search) search.classList.remove('open'); });
  }
  document.addEventListener('keydown', function(e){ if(e.key==='Escape'){ if(search) search.classList.remove('open'); if(drawer) drawer.classList.remove('open'); } });

  /* tabs + hash routing */
  document.querySelectorAll('[data-tabs]').forEach(function (group) {
    var btns = group.querySelectorAll('[data-tab]');
    function activate(key){
      btns.forEach(function(b){ b.classList.toggle('active', b.getAttribute('data-tab')===key); });
      group.querySelectorAll('[data-panel]').forEach(function(p){ p.style.display = (p.getAttribute('data-panel')===key)?'':'none'; });
    }
    btns.forEach(function(btn){ btn.addEventListener('click', function(){ activate(btn.getAttribute('data-tab')); }); });
    var hash=(location.hash||'').replace('#','');
    if(hash && group.querySelector('[data-tab="'+hash+'"]')) activate(hash);
  });

  /* filter chips */
  document.querySelectorAll('[data-filter-group]').forEach(function (group) {
    var chips = group.querySelectorAll('[data-filter]');
    var scope = document.querySelector(group.getAttribute('data-filter-group'));
    chips.forEach(function (chip){ chip.addEventListener('click', function(){
      var f=chip.getAttribute('data-filter');
      chips.forEach(function(c){ c.classList.toggle('active', c===chip); });
      if(!scope) return;
      scope.querySelectorAll('[data-cat]').forEach(function(it){ it.style.display=(f==='all'||it.getAttribute('data-cat')===f)?'':'none'; });
    }); });
  });

  /* breaking */
  var bItems = document.querySelectorAll('.breaking-item');
  if (bItems.length > 1) { var bi=0; setInterval(function(){ bItems[bi].classList.remove('show'); bi=(bi+1)%bItems.length; bItems[bi].classList.add('show'); }, 4200); }

  /* poll (server-side) */
  document.querySelectorAll('.poll').forEach(function (poll) {
    var opts = poll.querySelectorAll('.poll-opt button');
    opts.forEach(function (opt) {
      opt.addEventListener('click', function () {
        if (poll.classList.contains('voted')) return;
        var id = opt.getAttribute('data-option');
        if(!id) return;
        poll.classList.add('voted');
        fetch('/poll/'+id+'/vote',{method:'POST',headers:{'X-CSRF-TOKEN':CSRF,'Accept':'application/json'}})
          .then(function(r){return r.json();})
          .then(function(data){
            (data.options||[]).forEach(function(o){
              var btn = poll.querySelector('.poll-opt button[data-option="'+o.id+'"]');
              if(btn){ var f=btn.querySelector('.fill'), l=btn.querySelector('.pct'); if(f) f.style.width=o.percent+'%'; if(l) l.textContent=o.percent+'%'; }
            });
          }).catch(function(){});
      });
    });
  });

  /* newsletter (server-side) */
  document.querySelectorAll('.nl-form').forEach(function (form) {
    var btn = form.querySelector('button'); var input = form.querySelector('input');
    if(!btn) return;
    btn.addEventListener('click', function () {
      var v=(input&&input.value||'').trim();
      if(!/^[^@\s]+@[^@\s]+\.[^@\s]+$/.test(v)){ if(input){ input.style.borderColor='var(--live)'; input.focus(); } return; }
      fetch('/subscribe',{method:'POST',headers:{'Content-Type':'application/json','X-CSRF-TOKEN':CSRF,'Accept':'application/json'},body:JSON.stringify({email:v})})
        .then(function(){ form.innerHTML='<div class="nl-done"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4"><path d="M20 6L9 17l-5-5"/></svg> تم اشتراكك بنجاح، شكرًا لك!</div>'; })
        .catch(function(){ form.innerHTML='<div class="nl-done">تم استلام طلبك</div>'; });
    });
  });

  /* image fallback */
  document.querySelectorAll('img.ph-img').forEach(function (im){ im.addEventListener('error', function(){ im.style.display='none'; }); });

  /* reveal */
  if ('IntersectionObserver' in window) {
    var io = new IntersectionObserver(function (es){ es.forEach(function(en){ if(en.isIntersecting){ en.target.classList.add('in'); io.unobserve(en.target);} }); }, { threshold: 0.1 });
    document.querySelectorAll('.reveal').forEach(function(el){ io.observe(el); });
  } else { document.querySelectorAll('.reveal').forEach(function(el){ el.classList.add('in'); }); }
})();
