/* 后台交互：轻提示 / 二次确认 / 表格过滤 / 标签页 */
(function () {
  function toast(msg, type) {
    var el = document.getElementById('toast');
    if (!el) return;
    el.textContent = msg;
    el.className = 'adm-toast show' + (type ? ' ' + type : '');
    clearTimeout(el._t);
    el._t = setTimeout(function () { el.className = 'adm-toast'; }, 2600);
  }
  window.admToast = toast;

  document.addEventListener('click', function (e) {
    var a = e.target.closest('[data-confirm]');
    if (a && !confirm(a.getAttribute('data-confirm'))) { e.preventDefault(); return; }

    var tab = e.target.closest('[data-tab]');
    if (tab) {
      var box = tab.closest('[data-tabs]') || document;
      box.querySelectorAll('[data-tab]').forEach(function (x) { x.classList.remove('on'); });
      box.querySelectorAll('[data-pane]').forEach(function (x) { x.style.display = 'none'; });
      tab.classList.add('on');
      var p = box.querySelector('[data-pane="' + tab.getAttribute('data-tab') + '"]');
      if (p) p.style.display = '';
    }
  });

  document.querySelectorAll('input[data-filter]').forEach(function (inp) {
    var table = document.querySelector(inp.getAttribute('data-filter'));
    if (!table) return;
    inp.addEventListener('input', function () {
      var v = inp.value.trim().toLowerCase();
      table.querySelectorAll('tbody tr').forEach(function (tr) {
        tr.style.display = !v || tr.textContent.toLowerCase().indexOf(v) > -1 ? '' : 'none';
      });
    });
  });

  if (new URLSearchParams(location.search).get('saved')) {
    toast('已保存');
  }
})();