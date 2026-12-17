/* lazy-media.js — 图片懒加载，没引任何库。
   页面里加 <script src="lazy-media.js" defer></script> 就行，删掉即回滚。 */
(function(){
  function enhance(){
    document.querySelectorAll('img:not([loading])').forEach(function(img){
      img.loading='lazy'; img.decoding='async';
    });
    document.querySelectorAll('iframe:not([loading])').forEach(function(f){ f.loading='lazy'; });
    document.querySelectorAll('video:not([preload])').forEach(function(v){ v.preload='none'; });
  }
  if(document.readyState==='loading') document.addEventListener('DOMContentLoaded',enhance);
  else enhance();
})();
