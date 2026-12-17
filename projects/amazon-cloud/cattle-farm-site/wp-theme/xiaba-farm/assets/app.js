/* 霞拔牛场 · 站点公共脚本 */
(function(){
  var $=function(s,c){return (c||document).querySelector(s)};
  var $$=function(s,c){return Array.prototype.slice.call((c||document).querySelectorAll(s))};

  /* ---------- 顶部滚动 / 进度条 ---------- */
  var hdr=$('#hdr'), burger=$('#burger'), nav=$('#navlinks'), prog=$('#prog');
  function onScroll(){
    var y=window.scrollY;
    if(hdr) hdr.classList.toggle('solid',y>40);
    if(prog){
      var h=document.documentElement.scrollHeight-window.innerHeight;
      prog.style.width=(h>0?(y/h*100):0)+'%';
    }
  }
  onScroll(); window.addEventListener('scroll',onScroll,{passive:true});
  if(burger&&nav) burger.addEventListener('click',function(){nav.classList.toggle('open')});
  if(nav) $$('a',nav).forEach(function(a){a.addEventListener('click',function(){nav.classList.remove('open')})});

  /* ---------- 下拉菜单：支持点击与键盘（触屏必需） ---------- */
  $$('.dd').forEach(function(dd){
    var btn=dd.querySelector(':scope > button'); if(!btn) return;
    btn.setAttribute('aria-expanded','false');
    btn.setAttribute('aria-haspopup','true');
    btn.addEventListener('click',function(e){
      e.stopPropagation();
      var open=dd.classList.contains('open');
      $$('.dd').forEach(function(o){ if(o!==dd){ o.classList.remove('open'); var b=o.querySelector(':scope > button'); if(b) b.setAttribute('aria-expanded','false'); } });
      dd.classList.toggle('open',!open);
      btn.setAttribute('aria-expanded', String(!open));
    });
    btn.addEventListener('keydown',function(e){
      if(e.key==='Enter'||e.key===' '){ e.preventDefault(); btn.click(); }
      if(e.key==='ArrowDown'){ e.preventDefault(); btn.click(); var f=$('.dd-menu a',dd); if(f) f.focus(); }
    });
    $$('.dd-menu a',dd).forEach(function(a){
      a.addEventListener('click',function(){ dd.classList.remove('open'); btn.setAttribute('aria-expanded','false'); });
    });
    dd.addEventListener('focusout',function(e){
      if(!dd.contains(e.relatedTarget)){ dd.classList.remove('open'); btn.setAttribute('aria-expanded','false'); }
    });
  });
  document.addEventListener('click',function(e){
    if(!e.target.closest('.dd')) $$('.dd').forEach(function(o){ o.classList.remove('open'); var b=o.querySelector(':scope > button'); if(b) b.setAttribute('aria-expanded','false'); });
  });

  /* ---------- toast ---------- */
  var toastEl=$('#toast'), tt=null;
  function openToast(m){
    if(!toastEl) return;
    toastEl.textContent=m; toastEl.classList.add('on');
    clearTimeout(tt); tt=setTimeout(function(){toastEl.classList.remove('on')},2600);
  }
  window.openToast=openToast;
  $$('[data-toast]').forEach(function(el){
    el.addEventListener('click',function(){ openToast(el.getAttribute('data-toast')); });
  });

  /* ---------- 弹层焦点管理 ---------- */
  var lastFocus=null;
  function dlgOpen(d){
    if(!d||d.classList.contains('on')) return;
    lastFocus=document.activeElement;
    d.classList.add('on'); document.body.style.overflow='hidden';
    var f=d.querySelector('button,[href],input,select,textarea,[tabindex]:not([tabindex="-1"])');
    if(f) try{f.focus()}catch(e){}
  }
  function dlgClose(d){
    if(!d||!d.classList.contains('on')) return;
    d.classList.remove('on'); document.body.style.overflow='';
    if(lastFocus&&lastFocus.focus) try{lastFocus.focus()}catch(e){}
    lastFocus=null;
  }
  /* 键盘可达：给非原生可聚焦的卡片补 tabindex 与 Enter/Space 触发 */
  function focusable(el, fn){
    if(!el||el.tagName==='A'||el.tagName==='BUTTON') return;
    el.setAttribute('tabindex','0');
    if(el.tagName!=='ARTICLE') el.setAttribute('role','button');
    el.addEventListener('keydown',function(e){
      if(e.key==='Enter'||e.key===' '){ e.preventDefault(); fn(); }
    });
  }

  /* ---------- 通用手风琴 ---------- */
  $$('.acc-h').forEach(function(h){
    h.addEventListener('click',function(){
      var it=h.parentElement, on=it.classList.contains('on');
      $$('.acc-item',it.parentElement).forEach(function(x){x.classList.remove('on')});
      if(!on) it.classList.add('on');
    });
  });

  /* ---------- 问答折叠 ---------- */
  $$('.faq-item').forEach(function(it){
    var q=$('.faq-q',it); if(!q) return;
    q.addEventListener('click',function(){
      var on=it.classList.contains('on');
      $$('.faq-item').forEach(function(x){x.classList.remove('on')});
      if(!on) it.classList.add('on');
    });
  });

  /* ---------- 滚动淡入 ---------- */
  var els=$$('.rv');
  function revealInView(){
    var vh=window.innerHeight||0;
    els.forEach(function(el){
      if(el.classList.contains('in')) return;
      var r=el.getBoundingClientRect();
      if(r.top < vh*0.97 && r.bottom > -40) el.classList.add('in');
    });
  }
  function revealAll(){ els.forEach(function(el){el.classList.add('in')}); }

  if('IntersectionObserver' in window){
    var io=new IntersectionObserver(function(es){
      es.forEach(function(e){ if(e.isIntersecting){ e.target.classList.add('in'); io.unobserve(e.target); } });
    },{threshold:.1,rootMargin:'0px 0px -6% 0px'});
    /* 错峰浮现：按"同一父容器内的序号"排延迟，而不是全局序号取模。
       这样一组卡片会依次浮现（有节奏），而不是东一个西一个地闪。
       已显式写了 --d 的（如天气三条提醒）保留其自定义延迟。 */
    var groupCount=new WeakMap();
    els.forEach(function(el){
      var d=el.style.getPropertyValue('--d');
      if(!d){
        var p=el.parentNode||document.body;
        var n=groupCount.get(p)||0;
        groupCount.set(p,n+1);
        el.style.transitionDelay=Math.min(n,5)*70+'ms';
      }
      io.observe(el);
    });
    window.__xbRv=true;   /* 告知内联兜底：滚动显现已接管，3 秒后不再全量强制显示 */
    /* 兜底：锚点/深链跳转会越过中间元素，导致它们停在透明状态。
       不依赖 load 事件（长页面资源多时 load 可能迟迟不触发）。 */
    setTimeout(revealInView,260);
    setTimeout(revealInView,900);
    var raf=false;
    window.addEventListener('scroll',function(){
      if(raf) return;
      raf=true;
      requestAnimationFrame(function(){ raf=false; revealInView(); });
    },{passive:true});
    window.addEventListener('hashchange',function(){ setTimeout(revealInView,420); });
    if(location.hash) setTimeout(revealInView,420);
  }else{ revealAll(); }

  /* ---------- 数字滚动 ----------
     首屏与信息带里的数字（温度、统计值）从 0 递增到目标值，
     只在首次进入视口时跑一次，600ms 结束，不循环、不打扰阅读。 */
  (function(){
    if(window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches) return;
    var nums=$$('.td-temp b, .trust-in .tc b[data-num]');
    if(!nums.length) return;
    function run(el){
      /* 目标值先存进 dataset：动画过程中 textContent 会被改写，
         若中途重复触发就会把中间值当成新目标，导致数字越滚越小。 */
      var target=parseFloat(el.dataset.num || el.textContent);
      if(isNaN(target)) return;
      if(el.dataset.numDone) return;
      el.dataset.numDone='1';
      el.dataset.num=String(target);
      var t0=null, dur=620;
      function step(ts){
        if(!t0) t0=ts;
        var p=Math.min((ts-t0)/dur,1);
        var eased=1-Math.pow(1-p,3);          /* easeOutCubic：先快后慢，收尾稳 */
        el.textContent=Math.round(target*eased);
        if(p<1) requestAnimationFrame(step);
        else el.textContent=target;
      }
      requestAnimationFrame(step);
    }
    if(!('IntersectionObserver' in window)) return;
    var nio=new IntersectionObserver(function(es){
      es.forEach(function(e){
        if(e.isIntersecting){ run(e.target); nio.unobserve(e.target); }
      });
    },{threshold:.6});
    nums.forEach(function(el){ nio.observe(el); });
  })();

  /* ---------- 产品数据 ---------- */
  var P = window.PDATA || {};
  /* 规格显示名（用于询价单与表单带入） */
  function specLabel(k,sp){ return sp?(' / '+sp):''; }

  /* ---------- PDP ---------- */
  var modal=$('#modal'),curKey=null,curSpec='';
  function openP(k){
    var d=P[k]; if(!d||!modal) return; curKey=k;
    $('#pTag').textContent=d.tag;
    $('#pTitle').textContent=d.t;
    $('#pDesc').innerHTML=d.d.map(function(x){return '<p>'+x+'</p>'}).join('');

    var tg=$('#pTags');
    if(tg) tg.innerHTML=(d.tags||[]).map(function(x,i){return '<span class="p-tag'+(i===0?' hl':'')+'">'+x+'</span>'}).join('');

    var stage=$('#pvStage');
    if(stage) stage.className='pv-stage';
    $$('#pvThumbs button').forEach(function(b){ b.classList.toggle('on', b.getAttribute('data-view')==='1'); });

    var sp=$('#pSpecSel'), note=$('#pSpecNote');
    if(sp&&note){
      if(d.specs&&d.specs.length){
        $('#pSpecWrap').style.display='block';
        sp.innerHTML=d.specs.map(function(x,i){return '<button data-spec="'+i+'"'+(i===0?' class="on"':'')+'>'+x[0]+'</button>'}).join('');
        note.textContent=d.specs[0][1];
        curSpec=d.specs[0][0];
        $$('[data-spec]',sp).forEach(function(b){
          b.addEventListener('click',function(){
            $$('[data-spec]',sp).forEach(function(x){x.classList.remove('on')});
            b.classList.add('on');
            var idx=parseInt(b.getAttribute('data-spec'),10);
            note.textContent=d.specs[idx][1];
            curSpec=d.specs[idx][0];
          });
        });
      } else { $('#pSpecWrap').style.display='none'; curSpec=''; }
    }

    var mt=$('#pMeter');
    if(mt){
      /* 宽度直接内联，不依赖 transition 起始值（避免动画未推进时条形不显示） */
      mt.innerHTML=(d.meters||[]).map(function(x){
        return '<div class="meter-row"><span class="ml">'+x[0]+'</span><span class="meter-bar"><i style="width:'+x[1]+'%" data-w="'+x[1]+'"></i></span><span class="mv">'+(x[2]||x[1])+'</span></div>';
      }).join('');
    }

    /* 刻度是定性描述，不是检测数据，必须当场说清楚（06-需求确认清单 §11.2） */
    var mn=$('#pMeterNote');
    if(mn){
      mn.textContent = /^oil-/.test(k)
        ? '油酸与烟点为产区常见区间，随批次浮动；醇厚度为主观评级。以随货检测报告为准。'
        : '口感为主观评级，非检测数据。同批牛同期分割，批次间会有差异。';
    }

    var ac=$('#pAcc');
    if(ac){
      ac.innerHTML=(d.acc||[]).map(function(x,i){
        return '<div class="ai'+(i===0?' on':'')+'"><button class="ah">'+x[0]+' <i></i></button><div class="ab"><p>'+x[1]+'</p></div></div>';
      }).join('');
      $$('.ah',ac).forEach(function(h){
        h.addEventListener('click',function(){
          var it=h.parentElement, on=it.classList.contains('on');
          $$('.ai',ac).forEach(function(y){y.classList.remove('on')});
          if(!on) it.classList.add('on');
        });
      });
    }

    var cr=$('#pCross');
    if(cr){ if(d.c){ cr.style.display='block'; cr.innerHTML='<div class="ch">搭配推荐</div><p>'+d.c+'</p>'; } else { cr.style.display='none'; } }

    var dl=$('#pDetail'); if(dl) dl.href='/product/'+k+'/';
    var im=$('#pImg');
    if(im){ if(d.img){ im.src=d.img; im.style.display='block'; } else { im.removeAttribute('src'); im.style.display='none'; } }

    dlgOpen(modal);
    var pn=$('.panel',modal); if(pn) pn.scrollTop=0;
  }
  function closeP(){ dlgClose(modal); }

  $$('#pvThumbs button').forEach(function(b){
    b.addEventListener('click',function(){
      $$('#pvThumbs button').forEach(function(x){x.classList.remove('on')});
      b.classList.add('on');
      var v=b.getAttribute('data-view');
      var st=$('#pvStage'); if(st) st.className='pv-stage'+(v==='1'?'':' v'+v);
    });
  });

  $$('[data-item]').forEach(function(el){
    el.addEventListener('click',function(e){
      if(e.target.closest('[data-add]')) return;
      openP(el.getAttribute('data-item'));
    });
    focusable(el, function(){ openP(el.getAttribute('data-item')); });
  });
  if(modal){
    $$('[data-close]',modal).forEach(function(el){el.addEventListener('click',closeP);});
    var pa=$('#pAdd'); if(pa) pa.addEventListener('click',function(){ if(curKey){ addItem(curKey,curSpec); closeP(); } });
    var pa2=$('#pAdd2'); if(pa2) pa2.addEventListener('click',function(){ if(curKey){ addItem(curKey,curSpec); closeP(); } });
  }

  /* ---------- 商品详情页：规格切换 / 手风琴 / 加入按钮同步 ---------- */
  (function(){
    var sel=$('#pSpecSel');
    if(sel){
      var note=$('#pSpecNote'), addBtn=$('[data-add]');
      var btns=$$('[data-spec]',sel);
      function pick(b){
        btns.forEach(function(x){x.classList.remove('on')});
        b.classList.add('on');
        if(note) note.textContent=b.getAttribute('data-note')||'';
        if(addBtn) addBtn.setAttribute('data-add-spec', b.getAttribute('data-spec-name')||b.textContent.trim());
      }
      btns.forEach(function(b){ b.addEventListener('click',function(){pick(b)}); });
      if(btns.length) pick(btns[0]);
    }
    var ac=$('#pAcc');
    if(ac){
      $$('.ah',ac).forEach(function(h){
        h.addEventListener('click',function(){
          var it=h.parentElement, on=it.classList.contains('on');
          $$('.ai',ac).forEach(function(y){y.classList.remove('on')});
          if(!on) it.classList.add('on');
        });
      });
    }
  })();

  /* ---------- 询价单（含规格与数量） ---------- */
  var cart=[];
  try{
    var raw=JSON.parse(localStorage.getItem('xb_cart')||'[]');
    cart=raw.map(function(x){
      if(typeof x==='string') return {k:x,spec:'',qty:1};
      return {k:x.k,spec:x.spec||'',qty:Math.max(1,parseInt(x.qty,10)||1)};
    }).filter(function(x){return !!P[x.k]});
  }catch(e){ cart=[]; }

  function saveCart(){ try{localStorage.setItem('xb_cart',JSON.stringify(cart))}catch(e){} }
  function cartCount(){ return cart.reduce(function(n,x){return n+x.qty},0); }

  function renderCart(){
    var n=cartCount(), cn=$('#cartN'), mn=$('#mCartN');
    if(cn){ cn.textContent=n; cn.style.display=n?'flex':'none'; }
    if(mn){ mn.textContent=n; mn.style.display=n?'flex':'none'; }
    var box=$('#drBody'); if(!box) return;
    if(!cart.length){ box.innerHTML='<div class="dr-empty">询价单还是空的<br>在商品卡片上点「询价」即可加入</div>'; return; }
    box.innerHTML=cart.map(function(it,i){
      var d=P[it.k]||{t:it.k,img:''};
      var sb=it.spec?'<em>'+it.spec+'</em>':'';
      return '<div class="dr-i">'+(d.img?'<img src="'+d.img+'" alt="">':'<div style="width:52px;height:52px;background:#EFEAE0;border-radius:2px;flex:none"></div>')+
        '<div class="n">'+d.t+sb+'</div>'+
        '<div class="qty"><button data-dec="'+i+'" aria-label="减少">−</button><span>'+it.qty+'</span><button data-inc="'+i+'" aria-label="增加">+</button></div>'+
        '<button class="rm" data-rm="'+i+'" aria-label="移除">×</button></div>';
    }).join('');
    $$('[data-rm]',box).forEach(function(b){
      b.addEventListener('click',function(){ cart.splice(parseInt(b.getAttribute('data-rm'),10),1); saveCart(); renderCart(); });
    });
    $$('[data-inc]',box).forEach(function(b){
      b.addEventListener('click',function(){
        var i=parseInt(b.getAttribute('data-inc'),10);
        if(cart[i]){ cart[i].qty=Math.min(99,cart[i].qty+1); saveCart(); renderCart(); }
      });
    });
    $$('[data-dec]',box).forEach(function(b){
      b.addEventListener('click',function(){
        var i=parseInt(b.getAttribute('data-dec'),10);
        if(!cart[i]) return;
        if(cart[i].qty>1){ cart[i].qty-=1; saveCart(); renderCart(); }
        else { cart.splice(i,1); saveCart(); renderCart(); }
      });
    });
  }

  function addItem(k,spec){
    if(!P[k]) return;
    var sp=spec||'';
    var hit=null;
    cart.forEach(function(x){ if(!hit && x.k===k && x.spec===sp) hit=x; });
    if(hit){ hit.qty=Math.min(99,hit.qty+1); saveCart(); renderCart(); openToast('已增加数量：'+P[k].t+specLabel(k,sp)+' ×'+hit.qty); }
    else { cart.push({k:k,spec:sp,qty:1}); saveCart(); renderCart(); openToast('已加入询价单：'+P[k].t+specLabel(k,sp)); }
  }
  window.addItem=addItem;
  $$('[data-add]').forEach(function(b){
    b.addEventListener('click',function(e){
      e.stopPropagation();
      var k=b.getAttribute('data-add'), d=P[k];
      var sp=b.getAttribute('data-add-spec') || ((d&&d.specs&&d.specs.length)?d.specs[0][0]:'');
      addItem(k,sp);
    });
  });
  renderCart();

  var drawer=$('#drawer');
  function openDr(){ dlgOpen(drawer); }
  function closeDr(){ dlgClose(drawer); }
  /* 页头电话即全站唯一显示来源（改号只改 gen.py 的 SITE），不再在脚本里硬编码 */
  var TEL=(function(){ var a=document.querySelector('a.nav-tel'); return a?a.textContent.replace(/\s+/g,' ').trim():''; })();
  var cb=$('#cartBtn'); if(cb) cb.addEventListener('click',openDr);
  var mc=$('#mCart'); if(mc) mc.addEventListener('click',openDr);
  var dc=$('#drClose'); if(dc) dc.addEventListener('click',closeDr);
  function cartToText(){
    return cart.map(function(it,i){
      var d=P[it.k]||{t:it.k};
      return (i+1)+'. '+d.t+(it.spec?'（'+it.spec+'）':'')+' ×'+it.qty;
    }).join('\n');
  }
  var ds=$('#drSubmit'); if(ds) ds.addEventListener('click',function(){
    if(!cart.length){ openToast('询价单是空的，先添加商品'); return; }
    /* 把清单自动填入当前页联系表单的「补充说明」 */
    var ta=$('#bm')||$('#tm')||$('#cm');
    var filled=false;
    if(ta){
      var head='【询价清单】\n'+cartToText();
      var cur=ta.value.trim(), keep='';
      var i=cur.indexOf('【询价清单】');
      if(i>=0){ var j=cur.indexOf('\n\n',i); keep = j>=0? cur.slice(j+2).trim() : ''; }
      else keep=cur;
      ta.value = keep ? head+'\n\n'+keep : head;
      filled=true;
    }
    closeDr();
    if(filled){
      openToast('清单已填入下方表单，补充联系方式后提交');
      var target=$('#contact');
      if(target) setTimeout(function(){ target.scrollIntoView({behavior:'smooth',block:'start'}); },220);
    }else{
      openToast(TEL?('请致电 '+TEL+'，我们按清单报价'):'请拨打页头电话，我们按清单报价');
    }
  });

  /* ---------- 场景筛选 ---------- */
  $$('.filters').forEach(function(box){
    var scope=box.parentElement;
    var cnt=box.querySelector('.f-count');
    function syncCount(){
      if(!cnt) return;
      var all=$$('[data-scene]',scope);
      var shown=all.filter(function(c){return !c.classList.contains('hide')});
      cnt.textContent='共 '+shown.length+' 款';
    }
    $$('[data-f]',box).forEach(function(btn){
      btn.addEventListener('click',function(){
        $$('[data-f]',box).forEach(function(x){x.classList.remove('on')});
        btn.classList.add('on');
        var f=btn.getAttribute('data-f');
        $$('[data-scene]',scope).forEach(function(card){
          card.classList.toggle('hide', !(f==='all'||card.getAttribute('data-scene')===f));
        });
        syncCount();
      });
    });
    syncCount();
  });

  /* ---------- 视频 ---------- */
  var vm=$('#vmodal'), vp=$('#vplayer');
  function closeV(){ if(!vm||!vm.classList.contains('on')) return; if(vp){vp.pause();vp.removeAttribute('src');vp.load();} dlgClose(vm); }
  function openVideo(c){
    if(!vm||!vp) return;
    vp.src=c.getAttribute('data-video');
    dlgOpen(vm);
    var pr=vp.play(); if(pr&&pr.catch) pr.catch(function(){});
  }
  $$('[data-video]').forEach(function(c){
    c.addEventListener('click',function(){ openVideo(c); });
    focusable(c, function(){ openVideo(c); });
  });
  var vc=$('#vclose'); if(vc) vc.addEventListener('click',closeV);
  if(vm) vm.addEventListener('click',function(e){ if(e.target===vm) closeV(); });

  /* ---------- 证书灯箱 ---------- */
  var CERT=[
    {h:'动物检疫合格证明',s:'Animal Quarantine Certificate',biz:'肉牛',
     meta:[['出具单位','属地动物卫生监督机构'],['编号格式','动检（省简称）字 ×××××××× 号'],['出具时点','逐批出栏时出具'],['适用业务','生态肉牛']],
     c:['适用于本场出栏牛只，随货同行，一车一证。','证号可在属地动物卫生监督机构系统核对，采购方可要求提供纸质原件。','若需提前核对，可在洽谈时提供拟出栏批次号，我们代为查询。'],
     img:''},
    {h:'食品生产许可证',s:'Food Production License',biz:'肉牛 / 茶籽',
     meta:[['许可证编号','SC ××××××××××××××（15 位）'],['许可类别','肉制品 / 食用植物油'],['发证机关','属地市场监督管理局'],['有效期','5 年，到期前 6 个月申请延续']],
     c:['编号可在国家企业信用信息公示系统或属地市场监管局网站核验。','许可明细页列明获证产品类别，采购时可索取复印件加盖公章。','证照主体名称须与合同签约主体一致。'],
     img:''},
    {h:'脂肪酸组成检测报告',s:'Fatty Acid Profile Report',biz:'茶籽',
     meta:[['检测项目','脂肪酸组成、酸值、过氧化值'],['检测方法','气相色谱法'],['送检频次','每榨季一次，按批次留样'],['适用业务','霞拔茶山 · 山茶油']],
     c:['报告由第三方检测机构出具，含样品编号与检测日期。','脂肪酸组成以报告实测值为准，页面不列具体数值，避免与批次差异冲突。','可按批次索取报告扫描件，原件留存于场内档案。'],
     img:''},
    {h:'动物疫病净化创建场',s:'Disease-Free Farm Certification',biz:'肉牛',
     meta:[['净化病种','布鲁氏菌病、牛结核病'],['验收方式','年度复验 + 抽样检测'],['复验周期','每年一次'],['适用业务','生态肉牛']],
     c:['由属地动物疫病预防控制机构组织验收。','验收结论以当年度复验文件为准，历史年份文件不再对外提供。','引种、出栏均需与净化要求衔接，相关记录留存可查。'],
     img:''},
    {h:'产地环境检测',s:'Environment Test',biz:'茶籽',
     meta:[['检测对象','土壤、灌溉水'],['检测项目','重金属、农药残留'],['检测频次','每两年一次'],['适用业务','霞拔茶山 · 油茶林']],
     c:['取样点位覆盖主要种植区块，报告附点位图。','检测结论以报告原件为准，页面不转述具体限值。','如采购方有特定指标要求，可提前告知，我们确认是否在检测范围内。'],
     img:''}
  ];
  var lb=$('#lightbox');
  function openCert(c){
    var d=CERT[parseInt(c.getAttribute('data-cert'),10)];
    if(!d||!lb) return;
    $('#lbH').textContent=d.h; $('#lbS').textContent=d.s;
    var mt=$('#lbMeta');
    if(mt){ mt.innerHTML=(d.meta||[]).map(function(x){return '<div><dt>'+x[0]+'</dt><dd>'+x[1]+'</dd></div>'}).join(''); }
    var img=$('#lbImg');
    if(img){ if(d.img){ img.src=d.img; img.style.display='block'; } else { img.removeAttribute('src'); img.style.display='none'; } }
    $('#lbC').innerHTML=d.c.map(function(x){return '<p>'+x+'</p>'}).join('');
    dlgOpen(lb);
  }
  $$('[data-cert]').forEach(function(c){
    c.addEventListener('click',function(){ openCert(c); });
    focusable(c, function(){ openCert(c); });
  });
  var lc=$('#lbClose'); if(lc) lc.addEventListener('click',function(){ dlgClose(lb); });
  if(lb) lb.addEventListener('click',function(e){ if(e.target===lb) dlgClose(lb); });

  /* ---------- 微信客服 ---------- */
  var wxm=$('#wxModal');
  $$('[data-wxopen]').forEach(function(b){ b.addEventListener('click',function(){ dlgOpen(wxm); }); });
  if(wxm){
    $$('[data-wxclose]',wxm).forEach(function(b){ b.addEventListener('click',function(){ dlgClose(wxm); }); });
    var wcp=$('#wxCopy');
    if(wcp) wcp.addEventListener('click',function(){
      var el=$('#wxId');
      var id=(el&&el.textContent?el.textContent:'').trim();
      if(!id) return;
      if(navigator.clipboard&&navigator.clipboard.writeText){
        navigator.clipboard.writeText(id).then(function(){ openToast('已复制微信号：'+id); },function(){ openToast('微信号：'+id); });
      }else openToast('微信号：'+id);
    });
  }

  document.addEventListener('keydown',function(e){
    if(e.key==='Escape'){ closeP(); closeV(); if(lb) dlgClose(lb); if(wxm) dlgClose(wxm); closeDr(); }
  });

  function reqSignal(){
    /* 兜底：无 AbortSignal.timeout 的旧内核改用 AbortController+setTimeout，保证 3 秒超时仍生效 */
    try{
      if(typeof AbortSignal!=='undefined' && AbortSignal.timeout) return AbortSignal.timeout(3000);
      if(typeof AbortController!=='undefined'){
        var c=new AbortController();
        setTimeout(function(){c.abort()},3000);
        return c.signal;
      }
    }catch(e){}
    return undefined;
  }
  /* ---------- 便民条：只补农历 ----------
     天气与位置已由服务端直出（见 header.php / functions.php）。
     这里不再发外网请求：wttr.in 国内 2–4 秒、ipwho.is 也慢，
     原来 3 秒超时会把整条静默隐藏，导致"天气根本没显示"。
     农历用原生 Intl 本地算，零延迟、不依赖网络。 */
  try{
    var de=$('#tb-date');
    if(de){
      var now=new Date();
      var base=de.textContent.trim();
      var pt=new Intl.DateTimeFormat('zh-CN-u-ca-chinese',{month:'long',day:'numeric'}).formatToParts(now);
      var mm='',dd='';
      pt.forEach(function(p){ if(p.type==='month'){mm=p.value} if(p.type==='day'){dd=p.value} });
      if(mm&&dd && base.indexOf('农历')<0) de.textContent=base+' · 农历'+mm+dd;
    }
    // 首页信息带的日期同样补农历
    var td=$('#td-date');
    if(td){
      var n2=new Date();
      var pt2=new Intl.DateTimeFormat('zh-CN-u-ca-chinese',{month:'long',day:'numeric'}).formatToParts(n2);
      var m2='',d2='';
      pt2.forEach(function(p){ if(p.type==='month'){m2=p.value} if(p.type==='day'){d2=p.value} });
      if(m2&&d2 && td.textContent.indexOf('农历')<0) td.textContent=td.textContent.trim()+' · 农历'+m2+d2;
    }
  }catch(e){}

  /* ==================== 表单提交（已移交插件） ====================
     询价/预约/集采/投稿四类表单的收单、蜜罐、限频、nonce 校验，
     统一由 xb-farm-core 插件（assets/xb-forms.js + admin-ajax action=xb_submit）处理。
     主题不再自带提交逻辑，避免与插件双重绑定、双重落库。详见 docs/09 §六。 */

  /* ==================== 英文装饰小字清理 ====================
     06 清单 §13 要求删英文，但已入库的正文里还留着
     "Cross-Selling · 搭配推荐"，改生成器只影响以后重新导入，
     存量内容在这里统一抹掉。 */
  $$('.p-cross .ch').forEach(function(el){
    if(/Cross-Selling/i.test(el.textContent)) el.textContent='搭配推荐';
  });

  /* ==================== 商品详情页：补风味刻度声明 ====================
     声明原先只写在 app.js 的弹层里，而详情页正文来自已入库内容，
     没有这个元素，等于声明不存在。此处按业务线补一个。 */
  (function(){
    var m=$('.pd .meter');
    if(!m||!m.parentNode) return;
    if(m.parentNode.querySelector('.meter-note')) return;
    var isOil=location.pathname.indexOf('/product/oil-')>=0 ||
              ($('.pd .eyebrow')&&/茶/.test($('.pd .eyebrow').textContent));
    var n=document.createElement('p');
    n.className='meter-note';
    n.textContent=isOil
      ? '油酸与烟点为产区常见区间，随批次浮动；醇厚度为主观评级。以随货检测报告为准。'
      : '口感为主观评级，非检测数据。同批牛同期分割，批次间会有差异。';
    m.parentNode.appendChild(n);
  })();
})();
