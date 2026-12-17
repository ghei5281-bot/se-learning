/* 表单真提交：绑定 data-xbform 表单，fetch 到 admin-ajax，复用全站 toast */
(function () {
  if (typeof XB_CORE === 'undefined') return;
  function toast(m) {
    var t = document.getElementById('toast');
    if (!t) { return; }
    t.textContent = m;
    t.classList.add('on');
    clearTimeout(t._xbT);
    t._xbT = setTimeout(function () { t.classList.remove('on'); }, 3200);
  }
  var forms = document.querySelectorAll('form[data-xbform]');
  Array.prototype.forEach.call(forms, function (f) {
    f.addEventListener('submit', function (e) {
      e.preventDefault();
      if (!f.checkValidity()) { f.reportValidity(); return; }
      var fi = f.querySelector('input[type="file"]');
      if (fi && fi.files && fi.files.length) {
        if (fi.files.length > 3) { toast('最多 3 张照片'); return; }
        for (var i = 0; i < fi.files.length; i++) {
          if (fi.files[i].size > 5 * 1024 * 1024) { toast('单张照片不能超过 5MB'); return; }
          if (!/^image\/(jpeg|png|webp)$/.test(fi.files[i].type)) { toast('仅支持 jpg / png / webp 图片'); return; }
        }
      }
      var btn = f.querySelector('button[type="submit"]');
      var fd = new FormData(f);
      fd.append('action', 'xb_submit');
      fd.append('nonce', XB_CORE.nonce);
      fd.append('form_type', f.getAttribute('data-xbform'));
      fd.append('source', f.getAttribute('data-source') || '');
      if (btn) { btn.disabled = true; btn.setAttribute('data-xb-txt', btn.textContent); btn.textContent = '提交中…'; }
      fetch(XB_CORE.ajax, { method: 'POST', credentials: 'same-origin', body: fd })
        .then(function (r) { return r.json(); })
        .then(function (j) {
          if (j && j.success) { toast((j.data && j.data.msg) || '已收到'); f.reset(); }
          else { toast((j && j.data && j.data.msg) || '提交失败，请稍后再试或直接打电话'); }
        })
        .catch(function () { toast('网络异常，请直接打电话联系我们'); })
        .then(function () {
          if (btn) { btn.disabled = false; btn.textContent = btn.getAttribute('data-xb-txt') || '提交'; }
        });
    });
  });
})();