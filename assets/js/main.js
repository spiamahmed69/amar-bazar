
/* আমার বাজার — hero slider, mobile nav, FAQ, qty, weight pills, tabs, admin sidebar */
(function(){
  "use strict";
  function $(s,c){return (c||document).querySelector(s)}
  function $$(s,c){return Array.prototype.slice.call((c||document).querySelectorAll(s))}

  /* hero slider */
  var slides=$$('.hero-slide');
  if(slides.length>1){
    var cur=0,timer=null;
    var dots=$$('.hero-dots button');
    function show(n){
      slides[cur].classList.remove('active');
      if(dots[cur])dots[cur].classList.remove('active');
      cur=(n+slides.length)%slides.length;
      slides[cur].classList.add('active');
      if(dots[cur])dots[cur].classList.add('active');
    }
    function auto(){clearInterval(timer);timer=setInterval(function(){show(cur+1)},5000)}
    var prev=$('.hero-arrow.prev'),next=$('.hero-arrow.next');
    if(prev)prev.addEventListener('click',function(){show(cur-1);auto()});
    if(next)next.addEventListener('click',function(){show(cur+1);auto()});
    dots.forEach(function(d,i){d.addEventListener('click',function(){show(i);auto()})});
    auto();
  }

  /* slide-in drawer (mobile) */
  var drawer=$('#drawer'),overlay=$('#drawerOverlay');
  function openDrawer(){if(drawer){drawer.classList.add('open')}if(overlay){overlay.classList.add('open')}document.body.style.overflow='hidden'}
  function closeDrawer(){if(drawer){drawer.classList.remove('open')}if(overlay){overlay.classList.remove('open')}document.body.style.overflow=''}
  var ham=$('#hamburger');
  if(ham){ham.addEventListener('click',openDrawer)}
  var bm=$('#bottomMenuBtn');
  if(bm){bm.addEventListener('click',openDrawer)}
  var dc=$('#drawerClose');
  if(dc){dc.addEventListener('click',closeDrawer)}
  if(overlay){overlay.addEventListener('click',closeDrawer)}
  document.addEventListener('keydown',function(e){if(e.key==='Escape')closeDrawer()});
  if(drawer){$$('.drawer-nav a',drawer).forEach(function(a){a.addEventListener('click',closeDrawer)})}

  /* side-nav Light / Dark toggle */
  var dr=$('#drawer'),tl=$('#themeLight'),td=$('#themeDark');
  function setDrawerTheme(dark){
    if(!dr)return;
    dr.classList.toggle('dark',dark);
    if(tl)tl.classList.toggle('active',!dark);
    if(td)td.classList.toggle('active',dark);
    try{localStorage.setItem('amarbazar-nav-theme',dark?'dark':'light')}catch(e){}
  }
  if(tl)tl.addEventListener('click',function(){setDrawerTheme(false)});
  if(td)td.addEventListener('click',function(){setDrawerTheme(true)});
  try{if(localStorage.getItem('amarbazar-nav-theme')==='dark')setDrawerTheme(true)}catch(e){}
  /* side-nav collapse to icon rail (desktop) */
  var drWrap=$('#drawer');
  document.addEventListener('keydown',function(e){
    if(e.key==='c'&&e.altKey&&drWrap){drWrap.classList.toggle('collapsed')}
  });
  /* filter card collapsible sections */
  $$('.filter-sec-btn').forEach(function(b){
    b.addEventListener('click',function(){
      var body=b.parentElement.querySelector('.sec-body');
      if(!body)return;
      var open=body.style.display!=='none';
      body.style.display=open?'none':'block';
    });
  });

  /* password visibility toggle */
  $$('.pw-toggle').forEach(function(b){
    b.addEventListener('click',function(){
      var inp=b.closest('.pw-wrap').querySelector('input');
      if(!inp)return;
      inp.type=inp.type==='password'?'text':'password';
      b.setAttribute('aria-label',inp.type==='password'?'পাসওয়ার্ড দেখান':'পাসওয়ার্ড লুকান');
    });
  });

  /* shop filter drawer (mobile): black Filter button opens a slide-in
     panel from the left; X / overlay / Escape / Apply Filter closes it.
     On desktop the filter is a normal always-visible sidebar. */
  var ft=$('#filterToggle'),fs=$('#shopSide'),fo=$('#filterOverlay'),fc=$('#filterClose');
  function openFilter(){if(fs)fs.classList.add('open');if(fo)fo.classList.add('open');document.body.style.overflow='hidden'}
  function closeFilter(){if(fs)fs.classList.remove('open');if(fo)fo.classList.remove('open');document.body.style.overflow=''}
  if(ft)ft.addEventListener('click',openFilter);
  if(fc)fc.addEventListener('click',closeFilter);
  if(fo)fo.addEventListener('click',closeFilter);
  document.addEventListener('keydown',function(e){if(e.key==='Escape')closeFilter()});
  window.addEventListener('resize',function(){if(window.innerWidth>=1024)closeFilter()});

  /* shop results auto-update via AJAX: ticking a category (or changing any
     other filter) refreshes just the product grid — no full page reload.
     Falls back to a normal navigation if the request fails. */
  var filterForm=$('#filterForm'),shopResults=$('#shopResults');
  if(filterForm&&shopResults&&window.fetch){
    var shopSeq=0,searchTimer=null;
    function urlWithParams(action,params){
      var base=(action||'shop.php').split('?')[0];
      var qs=params.toString();
      return base+(qs?'?'+qs:'');
    }
    function showLoading(){
      shopResults.classList.add('loading');
      if(!$('#shopLoading')){
        var l=document.createElement('div');
        l.className='shop-loading';l.id='shopLoading';
        l.innerHTML='<span class="spin"></span>লোড হচ্ছে…';
        shopResults.insertBefore(l,shopResults.firstChild);
      }
    }
    function hideLoading(){
      shopResults.classList.remove('loading');
      var l=$('#shopLoading');if(l)l.remove();
    }
    function fetchShop(url,opts){
      opts=opts||{};
      var mySeq=++shopSeq;
      var ajaxUrl=url+(url.indexOf('?')===-1?'?':'&')+'ajax=1';
      showLoading();
      fetch(ajaxUrl,{headers:{'Accept':'text/html'}})
        .then(function(r){if(!r.ok)throw new Error('bad response');return r.text()})
        .then(function(html){
          if(mySeq!==shopSeq)return;
          hideLoading();
          shopResults.innerHTML=html;
          if(!opts.keepUrl){try{history.pushState(null,'',url)}catch(e){}}
          if(opts.scroll)shopResults.scrollIntoView({block:'start'});
          if(opts.closeDrawer&&window.innerWidth<=1023)closeFilter();
        })
        .catch(function(){
          hideLoading();
          window.location.href=url;
        });
    }
    function formUrl(){
      return urlWithParams(filterForm.getAttribute('action'),new URLSearchParams(new FormData(filterForm)));
    }
    filterForm.addEventListener('submit',function(e){
      e.preventDefault();
      fetchShop(formUrl(),{closeDrawer:true});
    });
    filterForm.addEventListener('change',function(e){
      if(e.target&&e.target.name==='q')return; /* search text is debounced below */
      fetchShop(formUrl());
    });
    var shopSearch=filterForm.querySelector('input[name="q"]');
    if(shopSearch){
      shopSearch.addEventListener('input',function(){
        clearTimeout(searchTimer);
        searchTimer=setTimeout(function(){fetchShop(formUrl())},300);
      });
    }
    var resetBtn=$('#filterReset');
    if(resetBtn){
      resetBtn.addEventListener('click',function(e){
        e.preventDefault();
        $$('input[type="checkbox"]',filterForm).forEach(function(c){c.checked=false});
        $$('input[type="search"],input[type="number"],input[type="text"]',filterForm).forEach(function(i){i.value=''});
        var s=filterForm.querySelector('select');if(s)s.selectedIndex=0;
        fetchShop(resetBtn.getAttribute('href'),{closeDrawer:true});
      });
    }
    /* sort form + pagination live inside #shopResults: delegate on the
       document so the handlers survive the innerHTML swap. */
    document.addEventListener('submit',function(e){
      var f=e.target;
      if(f&&f.classList&&f.classList.contains('sort-form')){
        e.preventDefault();
        fetchShop(urlWithParams(f.getAttribute('action'),new URLSearchParams(new FormData(f))));
      }
    });
    document.addEventListener('click',function(e){
      var a=e.target.closest?e.target.closest('.pager a'):null;
      if(a&&shopResults.contains(a)){
        e.preventDefault();
        fetchShop(a.getAttribute('href'),{scroll:true});
      }
    });
    window.addEventListener('popstate',function(){
      fetchShop(window.location.href,{keepUrl:true});
    });
  }

  /* FAQ accordion */
  $$('.faq-q').forEach(function(b){
    b.addEventListener('click',function(){
      var item=b.closest('.faq-item');
      var open=item.classList.contains('open');
      $$('.faq-item.open').forEach(function(x){x.classList.remove('open');var s=x.querySelector('.faq-q span');if(s)s.textContent='+'});
      if(!open){item.classList.add('open');var s2=b.querySelector('span');if(s2)s2.textContent='–'}
    });
  });

  /* qty steppers */
  $$('.qty').forEach(function(q){
    var inp=q.querySelector('input');
    q.querySelectorAll('button').forEach(function(btn){
      btn.addEventListener('click',function(){
        var v=parseInt(inp.value||'1',10);
        v=btn.dataset.act==='minus'?Math.max(1,v-1):Math.min(99,v+1);
        inp.value=v;
        var ev=new Event('change',{bubbles:true});inp.dispatchEvent(ev);
      });
    });
  });

  /* product page weight pills are handled inline on product.php */

  /* product tabs */
  $$('.tab-btns button').forEach(function(b){
    b.addEventListener('click',function(){
      $$('.tab-btns button').forEach(function(x){x.classList.remove('active')});
      $$('.tab-pane').forEach(function(x){x.classList.remove('active')});
      b.classList.add('active');
      var pane=$('#tab-'+b.dataset.tab);
      if(pane)pane.classList.add('active');
    });
  });

  /* product gallery thumbs */
  $$('.thumbs button').forEach(function(b){
    b.addEventListener('click',function(){
      $$('.thumbs button').forEach(function(x){x.classList.remove('active')});
      b.classList.add('active');
      var main=$('#mainImg');
      if(main)main.src=b.dataset.img;
    });
  });

  /* admin sidebar: collapse + dark mode + mobile */
  var col=$('#sideCollapse'),side=$('#adminSide');
  if(col&&side){col.addEventListener('click',function(){side.classList.toggle('collapsed')})}
  var dm=$('#darkToggle');
  if(dm){dm.addEventListener('click',function(){document.body.classList.toggle('dark');try{localStorage.setItem('amarbazar-dark',document.body.classList.contains('dark')?'1':'0')}catch(e){}})}
  try{if(localStorage.getItem('amarbazar-dark')==='1')document.body.classList.add('dark')}catch(e){}
  var hamA=$('#adminHam');
  var admOverlay=$('#adminOverlay');
  function closeAdminSide(){if(side){side.classList.remove('open')}if(admOverlay){admOverlay.classList.remove('open')}document.body.style.overflow=''}
  if(hamA&&side){hamA.addEventListener('click',function(){
    var open=side.classList.toggle('open');
    if(admOverlay){admOverlay.classList.toggle('open',open)}
    document.body.style.overflow=open?'hidden':'';
  })}
  if(admOverlay){admOverlay.addEventListener('click',closeAdminSide)}
  if(side){$$('.admin-menu a',side).forEach(function(a){a.addEventListener('click',function(){if(window.innerWidth<=1023)closeAdminSide()})})}
  document.addEventListener('keydown',function(e){if(e.key==='Escape')closeAdminSide()});

  /* admin submenu toggles */
  $$('.menu-group').forEach(function(btn){
    btn.addEventListener('click',function(){
      var sub=document.getElementById(btn.dataset.submenu);
      if(!sub)return;
      var open=sub.classList.toggle('open');
      btn.classList.toggle('open',open);
      btn.setAttribute('aria-expanded',open?'true':'false');
    });
  });

  /* admin topbar search — live-filter table rows on the current page */
  var aSearch=$('#adminSearch');
  if(aSearch){
    aSearch.addEventListener('input',function(){
      var q=aSearch.value.trim().toLowerCase();
      $$('.admin-table tbody tr').forEach(function(row){
        row.style.display=(!q||row.textContent.toLowerCase().indexOf(q)>-1)?'':'none';
      });
    });
  }

  /* admin compact view toggle (palette icon) */
  var ct=$('#compactToggle');
  if(ct){ct.addEventListener('click',function(){
    var on=document.body.classList.toggle('admin-compact');
    try{localStorage.setItem('amarbazar-compact',on?'1':'0')}catch(e){}
  })}
  try{if(localStorage.getItem('amarbazar-compact')==='1')document.body.classList.add('admin-compact')}catch(e){}

  /* cart qty auto-submit */
  $$('.cart-qty').forEach(function(inp){
    inp.addEventListener('change',function(){var f=inp.closest('form');if(f)f.submit()});
  });

  /* live search suggestions — header (desktop + mobile), drawer + shop filter.
     Typing shows matching products (thumb, name, purple price) and categories
     in a dropdown under the box. Enter with no highlight submits the form. */
  var suggestInputs=$$('input.live-search');
  if(suggestInputs.length&&window.fetch){
    var gridSvg='<svg class="ic-sm" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M4 4h7v7H4zM13 4h7v7h-7zM4 13h7v7H4zM13 13h7v7h-7z"/></svg>';
    suggestInputs.forEach(function(inp){
      var anchor=inp.closest('.suggest-anchor');
      if(!anchor)return;
      var dd=document.createElement('div');
      dd.className='search-suggest';dd.hidden=true;
      anchor.appendChild(dd);
      var timer=null,seq=0,active=-1,items=[];
      function hide(){dd.hidden=true;dd.innerHTML='';active=-1;items=[]}
      function setActive(n){
        items.forEach(function(el,i){el.classList.toggle('active',i===n)});
        active=n;
      }
      function rowEl(it){
        var a=document.createElement('a');
        a.className='sg-item'+(it.type==='category'?' sg-cat':'');
        a.href=it.url;
        if(it.type==='product'){
          var im=document.createElement('img');
          im.src=it.image;im.alt='';im.loading='lazy';
          im.onerror=function(){this.style.display='none'};
          a.appendChild(im);
          var nm=document.createElement('span');nm.className='sg-name';nm.textContent=it.name;a.appendChild(nm);
          var pr=document.createElement('span');pr.className='sg-price';pr.textContent=it.price;a.appendChild(pr);
        }else{
          var ic=document.createElement('span');ic.className='sg-ic';ic.innerHTML=gridSvg;a.appendChild(ic);
          var nm2=document.createElement('span');nm2.className='sg-name';nm2.textContent=it.name;a.appendChild(nm2);
          var ct=document.createElement('span');ct.className='sg-count';ct.textContent=it.count+'টি পণ্য';a.appendChild(ct);
        }
        return a;
      }
      function render(data){
        dd.innerHTML='';items=[];active=-1;
        var cats=data.categories||[],prods=data.products||[];
        if(!cats.length&&!prods.length){
          var em=document.createElement('div');em.className='sg-empty';em.textContent='কোনো ফলাফল পাওয়া যায়নি';dd.appendChild(em);
        }else{
          if(cats.length){
            var h1=document.createElement('div');h1.className='sg-sec';h1.textContent='ক্যাটাগরি';dd.appendChild(h1);
            cats.forEach(function(c){var el=rowEl(c);dd.appendChild(el);items.push(el)});
          }
          if(prods.length){
            var h2=document.createElement('div');h2.className='sg-sec';h2.textContent='পণ্য';dd.appendChild(h2);
            prods.forEach(function(p){var el=rowEl(p);dd.appendChild(el);items.push(el)});
          }
        }
        dd.hidden=false;
      }
      function fetchSuggest(){
        var q=inp.value.trim();
        if(!q){hide();return}
        var mySeq=++seq;
        fetch('ajax/search-suggest.php?q='+encodeURIComponent(q),{headers:{'Accept':'application/json'}})
          .then(function(r){return r.json()})
          .then(function(data){if(mySeq===seq)render(data)})
          .catch(function(){if(mySeq===seq)hide()});
      }
      inp.addEventListener('input',function(){
        clearTimeout(timer);
        timer=setTimeout(fetchSuggest,200);
      });
      inp.addEventListener('focus',function(){
        if(inp.value.trim()&&dd.hidden)fetchSuggest();
      });
      inp.addEventListener('keydown',function(e){
        if(e.key==='Escape'){hide();return}
        if(e.key==='ArrowDown'||e.key==='ArrowUp'){
          if(dd.hidden||!items.length)return;
          e.preventDefault();
          var n=e.key==='ArrowDown'?(active+1)%items.length:(active-1+items.length)%items.length;
          setActive(n);
          if(items[n])items[n].scrollIntoView({block:'nearest'});
        }else if(e.key==='Enter'&&active>=0&&items[active]){
          e.preventDefault();
          window.location.href=items[active].href;
        }
      });
      document.addEventListener('click',function(e){
        if(!anchor.contains(e.target))hide();
      });
    });
  }
})();
