/* showcase.js — 滚动渐入。独立文件，删掉引用就回到原来的样子。
   元素默认可见，只有这里跑起来了才先藏再显，脚本挂了也不会白屏。 */
(function () {
  var reduce = window.matchMedia &&
    window.matchMedia('(prefers-reduced-motion: reduce)').matches;
  if (reduce || !('IntersectionObserver' in window)) return;

  var targets = document.querySelectorAll(
    '.sec-h, .pc, .j-card, .cert-card, .duo-card, .dual, .b-num, .sc, .rel-card'
  );
  if (!targets.length) return;

  // 同一组卡片依次错开一点，别整排同时蹦出来
  var seen = {};
  targets.forEach(function (el) {
    var key = el.className.split(' ')[0];
    seen[key] = (seen[key] || 0) + 1;
    if (seen[key] > 1 && seen[key] <= 4) {
      el.setAttribute('data-sc-delay', String(seen[key] - 1));
    }
    el.classList.add('sc-reveal');
  });

  var io = new IntersectionObserver(function (entries) {
    entries.forEach(function (e) {
      if (e.isIntersecting) {
        e.target.classList.add('sc-in');
        io.unobserve(e.target);
      }
    });
  }, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

  targets.forEach(function (el) { io.observe(el); });

  // 兜底：三秒后还没显的直接显，别让内容卡在透明状态
  setTimeout(function () {
    document.querySelectorAll('.sc-reveal:not(.sc-in)').forEach(function (el) {
      var r = el.getBoundingClientRect();
      if (r.top < window.innerHeight) el.classList.add('sc-in');
    });
  }, 3000);
})();
