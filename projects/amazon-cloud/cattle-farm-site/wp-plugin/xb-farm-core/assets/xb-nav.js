/* 二级导航：桌面悬停直达（60ms 意图延迟 + 220ms 收起宽限），触屏点击保留，键盘增强 */
(function () {
  var fine = window.matchMedia && matchMedia('(hover:hover) and (pointer:fine)').matches;
  var dds = document.querySelectorAll('.nav-links .dd');
  Array.prototype.forEach.call(dds, function (dd) {
    var btn = dd.querySelector(':scope > button');
    if (!btn) return;
    if (fine) {
      var openT, closeT;
      dd.addEventListener('mouseenter', function () {
        clearTimeout(closeT);
        openT = setTimeout(function () {
          dd.classList.add('open');
          btn.setAttribute('aria-expanded', 'true');
        }, 60);
      });
      dd.addEventListener('mouseleave', function () {
        clearTimeout(openT);
        closeT = setTimeout(function () {
          if (dd.contains(document.activeElement)) return; // 键盘正在菜单里，不收起
          dd.classList.remove('open');
          btn.setAttribute('aria-expanded', 'false');
        }, 220);
      });
      /* 桌面点击按钮：展开并聚焦首项（捕获阶段拦截主题 app.js 的 toggle，避免 hover 已展开时点击反而收起） */
      dd.addEventListener('click', function (e) {
        var t = e.target;
        var hitBtn = (t === btn) || (t.closest && t.closest('button') === btn);
        if (hitBtn) {
          e.stopPropagation();
          dd.classList.add('open');
          btn.setAttribute('aria-expanded', 'true');
          var first = dd.querySelector('.dd-menu a');
          if (first) first.focus();
        }
      }, true);
    }
    dd.addEventListener('keydown', function (e) {
      if (e.key === 'Escape') {
        dd.classList.remove('open');
        btn.setAttribute('aria-expanded', 'false');
        btn.focus();
      }
    });
  });
})();