/* ================= ForumKit 官网交互 ================= */
(function () {
  'use strict';

  // 多语言初始化
  if (window.ForumKitI18n) {
    window.ForumKitI18n.init();
  }

  // 移动端菜单
  var toggle = document.getElementById('navToggle');
  var links = document.getElementById('navLinks');
  if (toggle && links) {
    toggle.addEventListener('click', function () {
      links.classList.toggle('open');
    });
    links.addEventListener('click', function (e) {
      if (e.target.tagName === 'A') {
        links.classList.remove('open');
      }
    });
  }

  // 标签切换
  var tabs = document.querySelectorAll('.tab');
  var panels = document.querySelectorAll('.tab-panel');
  tabs.forEach(function (tab) {
    tab.addEventListener('click', function () {
      var name = tab.getAttribute('data-tab');
      tabs.forEach(function (t) { t.classList.remove('active'); });
      panels.forEach(function (p) { p.classList.remove('active'); });
      tab.classList.add('active');
      var panel = document.getElementById('panel-' + name);
      if (panel) { panel.classList.add('active'); }
    });
  });

  // 滚动时导航阴影
  var header = document.querySelector('.site-header');
  if (header) {
    window.addEventListener('scroll', function () {
      if (window.scrollY > 20) {
        header.style.boxShadow = '0 4px 20px rgba(15,23,42,.08)';
      } else {
        header.style.boxShadow = 'none';
      }
    }, { passive: true });
  }
})();
