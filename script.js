// js/script.js — LifeLocker frontend logic

/* ── Utility helpers ──────────────────────────────────────── */
function $(id)  { return document.getElementById(id); }
function qs(sel){ return document.querySelector(sel); }
function show(id){ var el=$(id); if(el) el.classList.add('show'); }
function hide(id){ var el=$(id); if(el) el.classList.remove('show'); }
function showAlert(id, msg) {
  var el = $(id);
  if (!el) return;
  el.textContent = msg;
  el.classList.add('show');
  setTimeout(function(){ el.classList.remove('show'); }, 4000);
}

function getCatClass(cat) {
  return {Documents:'doc', Finance:'fin', Notes:'note', Contacts:'contact'}[cat] || 'doc';
}
function getCatIcon(cat) {
  return {Documents:'📄', Finance:'💰', Notes:'📝', Contacts:'👤'}[cat] || '📄';
}
function getTagClass(tag) {
  var t = tag.toLowerCase();
  if (t === 'important') return 'tag-important';
  if (t === 'college')   return 'tag-college';
  if (t === 'finance')   return 'tag-finance';
  if (t === 'personal')  return 'tag-personal';
  return 'tag-default';
}
function formatDate(str) {
  var d = new Date(str);
  var months = ['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
  return months[d.getMonth()] + ' ' + d.getDate() + ', ' + d.getFullYear();
}

/* ── Entry Card HTML builder ──────────────────────────────── */
function buildEntryCard(e) {
  var cls  = getCatClass(e.category);
  var icon = getCatIcon(e.category);
  var tags = (e.tags || '').split(',').map(function(t){ t = t.trim(); return t ? '<span class="tag '+getTagClass(t)+'">'+t+'</span>' : ''; }).join('');
  var fileBadge = e.file_path ? '<span class="file-badge">📎 file</span>' : '';
  return [
    '<div class="entry-card">',
      '<div class="entry-icon '+cls+'"><span>'+icon+'</span></div>',
      '<div class="entry-body">',
        '<div class="entry-title">'+e.title+'</div>',
        '<div class="entry-desc">'+(e.description||'')+'</div>',
        '<div class="entry-meta">'+tags+'<span class="entry-date">'+formatDate(e.created_at)+'</span></div>',
      '</div>',
      '<div class="entry-right">',
        '<span class="cat-badge '+cls+'">'+e.category+'</span>',
        fileBadge,
      '</div>',
    '</div>'
  ].join('');
}

/* ── Auth: switch tabs on login/register pages ────────────── */
window.switchAuthTab = function(tab) {
  var loginForm = $('loginForm');
  var regForm   = $('regForm');
  var tabLogin  = $('tabLogin');
  var tabReg    = $('tabReg');
  if (!loginForm) return;

  if (tab === 'login') {
    loginForm.style.display = 'block';
    regForm.style.display   = 'none';
    tabLogin.classList.add('active');
    tabReg.classList.remove('active');
  } else {
    loginForm.style.display = 'none';
    regForm.style.display   = 'block';
    tabReg.classList.add('active');
    tabLogin.classList.remove('active');
  }
  hide('alertLogin'); hide('alertReg');
};

/* ── Login form submission ────────────────────────────────── */
function initLoginForm() {
  var form = $('loginForm');
  if (!form) return;
  var btn = form.querySelector('button[type=submit]');

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    btn.disabled = true; btn.textContent = 'Signing in…';
    hide('alertLogin');

    var data = new FormData(form);
    fetch('php/login_process.php', { method: 'POST', body: data })
      .then(function(r){ return r.json(); })
      .then(function(res) {
        if (res.success) {
          window.location.href = 'dashboard.php';
        } else {
          showAlert('alertLogin', res.message);
          btn.disabled = false; btn.textContent = 'Sign in';
        }
      })
      .catch(function() {
        showAlert('alertLogin', 'Network error. Please try again.');
        btn.disabled = false; btn.textContent = 'Sign in';
      });
  });
}

/* ── Register form submission ─────────────────────────────── */
function initRegForm() {
  var form = $('regForm');
  if (!form) return;
  var btn = form.querySelector('button[type=submit]');

  form.addEventListener('submit', function(e) {
    e.preventDefault();
    btn.disabled = true; btn.textContent = 'Creating account…';
    hide('alertReg');

    var data = new FormData(form);
    fetch('php/register_process.php', { method: 'POST', body: data })
      .then(function(r){ return r.json(); })
      .then(function(res) {
        if (res.success) {
          showAlert('alertRegOk', res.message);
          setTimeout(function(){ switchAuthTab('login'); }, 1800);
        } else {
          showAlert('alertReg', res.message);
        }
        btn.disabled = false; btn.textContent = 'Create account';
      })
      .catch(function() {
        showAlert('alertReg', 'Network error. Please try again.');
        btn.disabled = false; btn.textContent = 'Create account';
      });
  });
}

/* ── Dashboard: load entries via fetch ────────────────────── */
function loadDashboard() {
  var container = $('dashEntries');
  if (!container) return;

  fetch('php/get_entries.php')
    .then(function(r){ return r.json(); })
    .then(function(res) {
      if (!res.success || !res.entries.length) {
        container.innerHTML = '<div class="empty-state"><div class="empty-icon">🗄️</div><h3>No entries yet</h3><p>Add your first entry to get started.</p></div>';
        updateStatCards([]);
        return;
      }
      updateStatCards(res.entries);
      container.innerHTML = res.entries.slice(0,5).map(buildEntryCard).join('');
    })
    .catch(function() {
      container.innerHTML = '<div class="empty-state"><p>Could not load entries.</p></div>';
    });
}

function updateStatCards(entries) {
  var total  = entries.length;
  var docs   = entries.filter(function(e){ return e.category === 'Documents'; }).length;
  var fin    = entries.filter(function(e){ return e.category === 'Finance'; }).length;
  var notes  = entries.filter(function(e){ return e.category === 'Notes'; }).length;
  var cons   = entries.filter(function(e){ return e.category === 'Contacts'; }).length;
  var tagSet = new Set();
  entries.forEach(function(e){ (e.tags||'').split(',').forEach(function(t){ if(t.trim()) tagSet.add(t.trim()); }); });

  if($('statTotal'))  $('statTotal').textContent  = total;
  if($('statDocs'))   $('statDocs').textContent   = docs;
  if($('statFin'))    $('statFin').textContent    = fin;
  if($('statNotes'))  $('statNotes').textContent  = notes;
  if($('statCons'))   $('statCons').textContent   = cons;
  if($('statTags'))   $('statTags').textContent   = tagSet.size;
}

/* ── All Entries page ─────────────────────────────────────── */
var currentCategory = 'All';

function loadEntries(category, search) {
  var container = $('allEntries');
  if (!container) return;
  container.innerHTML = '<div style="padding:24px;color:#9ca3af;font-size:14px;">Loading…</div>';

  var params = new URLSearchParams();
  if (category && category !== 'All') params.append('category', category);
  if (search) params.append('search', search);

  fetch('php/get_entries.php?' + params.toString())
    .then(function(r){ return r.json(); })
    .then(function(res) {
      if (!res.success || !res.entries.length) {
        container.innerHTML = '<div class="empty-state"><div class="empty-icon">🔍</div><h3>No entries found</h3><p>Try a different search or category.</p></div>';
        return;
      }
      container.innerHTML = res.entries.map(buildEntryCard).join('');
    })
    .catch(function() {
      container.innerHTML = '<div class="empty-state"><p>Could not load entries.</p></div>';
    });
}

function initFilterBar() {
  var btns = document.querySelectorAll('.filter-btn');
  btns.forEach(function(btn) {
    btn.addEventListener('click', function() {
      btns.forEach(function(b){ b.classList.remove('active'); });
      btn.classList.add('active');
      currentCategory = btn.dataset.cat || 'All';
      loadEntries(currentCategory, ($('searchInput')||{}).value || '');
    });
  });

  var searchInput = $('searchInput');
  if (searchInput) {
    var timer;
    searchInput.addEventListener('input', function() {
      clearTimeout(timer);
      timer = setTimeout(function() {
        loadEntries(currentCategory, searchInput.value);
      }, 280);
    });
  }
}

/* ── Add Entry page ───────────────────────────────────────── */
function initAddEntry() {
  var form = $('addEntryForm');
  if (!form) return;

  // File upload label
  var fileInput = $('fileInput');
  var uploadLabel = $('uploadLabel');
  if (fileInput && uploadLabel) {
    fileInput.addEventListener('change', function() {
      if (fileInput.files.length) {
        uploadLabel.textContent = fileInput.files[0].name;
        uploadLabel.classList.add('file-selected');
      } else {
        uploadLabel.textContent = 'Click to upload PDF, image, or document';
        uploadLabel.classList.remove('file-selected');
      }
    });
    $('uploadZone').addEventListener('click', function() { fileInput.click(); });
  }

  var btn = form.querySelector('button[type=submit]');
  form.addEventListener('submit', function(e) {
    e.preventDefault();
    btn.disabled = true; btn.textContent = 'Saving…';
    hide('alertAddErr'); hide('alertAddOk');

    var data = new FormData(form);
    fetch('php/add_entry_process.php', { method: 'POST', body: data })
      .then(function(r){ return r.json(); })
      .then(function(res) {
        if (res.success) {
          showAlert('alertAddOk', res.message);
          form.reset();
          if (uploadLabel) { uploadLabel.textContent = 'Click to upload PDF, image, or document'; uploadLabel.classList.remove('file-selected'); }
        } else {
          showAlert('alertAddErr', res.message);
        }
        btn.disabled = false; btn.textContent = 'Save entry';
      })
      .catch(function() {
        showAlert('alertAddErr', 'Network error. Please try again.');
        btn.disabled = false; btn.textContent = 'Save entry';
      });
  });
}

/* ── Dashboard search ─────────────────────────────────────── */
function initDashSearch() {
  var input = $('dashSearch');
  if (!input) return;
  var timer;
  input.addEventListener('input', function() {
    clearTimeout(timer);
    timer = setTimeout(function() {
      var container = $('dashEntries');
      if (!container) return;
      fetch('php/get_entries.php?search=' + encodeURIComponent(input.value))
        .then(function(r){ return r.json(); })
        .then(function(res) {
          if (!res.success || !res.entries.length) {
            container.innerHTML = '<div class="empty-state"><p>No entries match your search.</p></div>';
            return;
          }
          container.innerHTML = res.entries.slice(0,5).map(buildEntryCard).join('');
        });
    }, 280);
  });
}

/* ── Init ─────────────────────────────────────────────────── */
document.addEventListener('DOMContentLoaded', function() {
  initLoginForm();
  initRegForm();
  loadDashboard();
  initDashSearch();
  loadEntries(currentCategory, '');
  initFilterBar();
  initAddEntry();
});
