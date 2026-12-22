/* Boostore.pro AI Manager v2 — shared UI script */
(function () {
  'use strict';

  var I18N = window.BS_I18N || {};
  var LABELS = window.BS_MODULE_LABELS || {};
  var SITE = window.BS_SITE || '';
  var currentLang = 'ru';

  try {
    currentLang = localStorage.getItem('boostore_lang') || (navigator.language || 'ru').slice(0, 2);
    if (!I18N[currentLang]) currentLang = 'ru';
  } catch (e) { currentLang = 'ru'; }

  function labelFor(lang, key) {
    var fl = LABELS[lang] || LABELS.ru || {};
    return fl[key] || (LABELS.ru ? LABELS.ru[key] : '') || '';
  }

  function formatText(text, lang) {
    if (text === undefined || text === null) return '';
    var s = String(text);
    return s.replace(/\{site\}/g, SITE)
      .replace(/\{entity\}/g, labelFor(lang, 'entity'))
      .replace(/\{plural\}/g, labelFor(lang, 'plural'));
  }

  function t(key) {
    var dict = I18N[currentLang] || I18N.ru || {};
    return formatText(dict[key] !== undefined ? dict[key] : key, currentLang);
  }

  function applyLang(lang) {
    if (!I18N[lang]) lang = 'ru';
    currentLang = lang;
    try { localStorage.setItem('boostore_lang', lang); } catch (e) {}
    var dict = I18N[lang] || {};
    document.querySelectorAll('[data-i18n]').forEach(function (el) {
      var key = el.getAttribute('data-i18n');
      if (dict[key] !== undefined) el.innerHTML = formatText(dict[key], lang);
      else if (I18N.ru && I18N.ru[key] !== undefined) el.innerHTML = formatText(I18N.ru[key], lang);
    });
    document.querySelectorAll('[data-i18n-placeholder]').forEach(function (el) {
      var key = el.getAttribute('data-i18n-placeholder');
      if (dict[key] !== undefined) el.setAttribute('placeholder', formatText(dict[key], lang));
    });
    var ls = document.getElementById('lang_switcher');
    if (ls) ls.value = lang;
    document.documentElement.setAttribute('lang', lang === 'ua' ? 'uk' : lang);
  }

  function makeInput(name, type, placeholder, value) {
    var inp = document.createElement('input');
    inp.type = type || 'text';
    inp.name = name;
    inp.placeholder = placeholder || '';
    if (value !== undefined) inp.value = value;
    return inp;
  }

  document.addEventListener('DOMContentLoaded', function () {
    applyLang(currentLang);

    var ls = document.getElementById('lang_switcher');
    if (ls) ls.addEventListener('change', function () { applyLang(this.value); });

    document.querySelectorAll('[data-site-switcher]').forEach(function (sel) {
      sel.addEventListener('change', function () {
        var val = this.value;
        if (!val) return;
        var base = location.href.split('?')[0].split('#')[0];
        if (val === '__add__') {
          var d = prompt(t('add_site_prompt'));
          if (d && (d = d.trim())) {
            location.href = base + '?site=' + encodeURIComponent(d) + '&action=add_site';
          } else {
            this.value = this.getAttribute('data-current-site') || '';
          }
          return;
        }
        location.href = base + '?site=' + encodeURIComponent(val);
      });
    });

    document.addEventListener('click', function (ev) {
      var btn = ev.target.closest('[data-remove-row]');
      if (btn) {
        ev.preventDefault();
        var row = btn.closest('.cat-row');
        if (row) row.remove();
        return;
      }
      var addCat = ev.target.closest('[data-add-cat-row]');
      if (addCat) {
        ev.preventDefault();
        var editor = addCat.closest('[data-category-editor]');
        if (!editor) return;
        var rows = editor.querySelector('[data-cat-rows]');
        var row = document.createElement('div');
        row.className = 'cat-row';
        row.innerHTML = '<input type="text" name="cat_id[]" class="input-sm" placeholder="ID">'
          + '<input type="text" name="cat_name[]" placeholder="' + (t('cat_name_placeholder') || '') + '">'
          + '<button type="button" class="btn btn-sm btn-danger" data-remove-row>✕</button>';
        rows.appendChild(row);
        return;
      }
      var addSearch = ev.target.closest('[data-add-search-btn]');
      if (addSearch) {
        ev.preventDefault();
        var target = document.querySelector(addSearch.getAttribute('data-target'));
        if (!target) return;
        var name = addSearch.getAttribute('data-name') || 'search[]';
        var inpType = addSearch.getAttribute('data-type') || 'text';
        var ph = inpType === 'number' ? '' : t('search_placeholder');
        target.appendChild(makeInput(name, inpType, ph));
        return;
      }
      var addMulti = ev.target.closest('[data-add-search-multi]');
      if (addMulti) {
        ev.preventDefault();
        var target2 = document.querySelector(addMulti.getAttribute('data-target'));
        if (!target2) return;
        var name2 = addMulti.getAttribute('data-name') || 'search[]';
        var type2 = addMulti.getAttribute('data-type') || 'text';
        var txt = prompt(t(type2 === 'number' ? 'prompt_ids' : 'prompt_values'));
        if (txt) {
          txt.split('\n').forEach(function (line) {
            var v = line.trim();
            if (v === '') return;
            target2.appendChild(makeInput(name2, type2, '', v));
          });
        }
        return;
      }
      var addImportCat = ev.target.closest('[data-add-import-cat]');
      if (addImportCat) {
        ev.preventDefault();
        var targetCat = document.querySelector(addImportCat.getAttribute('data-target'));
        if (!targetCat) return;
        var ci = targetCat.children.length;
        var rowC = document.createElement('div');
        rowC.className = 'cat-row';
        rowC.innerHTML = '<input type="text" name="cat[' + ci + '][id]" placeholder="ID" class="input-sm">'
          + '<input type="text" name="cat[' + ci + '][name]" placeholder="' + (t('cat_name_placeholder') || '') + '">'
          + '<button type="button" class="btn btn-sm btn-danger" data-remove-row>✕</button>';
        targetCat.appendChild(rowC);
        return;
      }
      var addExportCat = ev.target.closest('[data-add-export-cat]');
      if (addExportCat) {
        ev.preventDefault();
        var container = document.getElementById('export-cats');
        if (!container) return;
        var i = container.children.length;
        var row2 = document.createElement('div');
        row2.className = 'cat-row export-cat-row';
        row2.innerHTML = '<input type="checkbox" name="export_cat[' + i + '][checked]" value="1" checked>'
          + '<input type="text" name="export_cat[' + i + '][id]" placeholder="ID" class="input-sm">'
          + '<input type="text" name="export_cat[' + i + '][name]" placeholder="' + (t('cat_name_placeholder') || '') + '">'
          + '<button type="button" class="btn btn-sm btn-danger" data-remove-row>✕</button>';
        container.appendChild(row2);
        return;
      }
    });

    document.querySelectorAll('[data-select-all]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.querySelectorAll('.file-chk').forEach(function (c) { c.checked = true; });
      });
    });
    document.querySelectorAll('[data-deselect-all]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        document.querySelectorAll('.file-chk').forEach(function (c) { c.checked = false; });
      });
    });
    var allFiles = document.querySelector('[data-all-files]');
    if (allFiles) {
      allFiles.addEventListener('change', function () {
        if (this.checked) document.querySelectorAll('.file-chk').forEach(function (c) { c.checked = false; });
      });
    }

    document.querySelectorAll('[data-expand-all]').forEach(function (btn) {
      btn.addEventListener('click', function (ev) {
        ev.preventDefault();
        var expand = this.getAttribute('data-expand-all') === '1';
        document.querySelectorAll('details').forEach(function (d) {
          if (expand) d.setAttribute('open', ''); else d.removeAttribute('open');
        });
      });
    });

    function syncToggles() {
      document.querySelectorAll('[data-toggle-date-mode]').forEach(function (sel) {
        var val = sel.value;
        document.querySelectorAll('[data-date-block]').forEach(function (blk) {
          blk.style.display = (blk.getAttribute('data-date-block') === val) ? '' : 'none';
        });
      });
      document.querySelectorAll('[data-toggle-status-mode]').forEach(function (sel) {
        var val = sel.value;
        document.querySelectorAll('[data-status-block]').forEach(function (blk) {
          blk.style.display = (blk.getAttribute('data-status-block') === val) ? '' : 'none';
        });
      });
    }
    document.querySelectorAll('[data-toggle-date-mode],[data-toggle-status-mode]').forEach(function (sel) {
      sel.addEventListener('change', syncToggles);
    });
    syncToggles();

    document.querySelectorAll('[data-confirm-delete]').forEach(function (el) {
      el.addEventListener('click', function (ev) {
        if (!confirm(t('confirm_delete_site'))) ev.preventDefault();
      });
    });

    document.querySelectorAll('[data-sync-select]').forEach(function (btn) {
      btn.addEventListener('click', function () {
        var on = this.getAttribute('data-sync-select') === '1';
        document.querySelectorAll('.sync-module-check').forEach(function (c) { c.checked = on; });
      });
    });

    document.querySelectorAll('[data-confirm-key]').forEach(function (btn) {
      btn.addEventListener('click', function (ev) {
        var key = this.getAttribute('data-confirm-key');
        if (key && !confirm(t(key))) ev.preventDefault();
      });
    });

    var idxSwitcher = document.querySelector('[data-index-switcher]');
    if (idxSwitcher) {
      idxSwitcher.addEventListener('change', function () {
        if (!this.value) {
          var box = document.getElementById('site_links');
          if (box) box.innerHTML = '';
          return;
        }
        var params = new URLSearchParams(location.search);
        params.set('site', this.value);
        location.search = params.toString();
      });
    }
  });

  window.BS2 = { t: t, applyLang: applyLang };
})();
