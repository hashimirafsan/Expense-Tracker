/* ============================================================
   ExpenseTracker — main.js
   ============================================================ */

/* ── 0. Dark mode init — runs before DOM to prevent flash ──
   The inline <script> in <head> adds html.dark before CSS loads.
   This block just syncs the toggle UI after DOM is ready.        */

document.addEventListener('DOMContentLoaded', function () {

  /* ────────────────────────────────────────────────────────
     1. DARK MODE TOGGLE
     ──────────────────────────────────────────────────────── */
  var isDark = document.documentElement.classList.contains('dark');

  function applyThemeUI(dark) {
    /* update every toggle button icon + label */
    document.querySelectorAll('.theme-icon').forEach(function (el) {
      el.textContent = dark ? '☀️' : '🌙';
    });
    document.querySelectorAll('.theme-label').forEach(function (el) {
      el.textContent = dark ? 'Light Mode' : 'Dark Mode';
    });
    document.querySelectorAll('.topbar-theme-btn').forEach(function (el) {
      el.textContent = dark ? '☀️' : '🌙';
      el.title = dark ? 'Switch to light mode' : 'Switch to dark mode';
    });
  }

  /* Set correct icons on load */
  applyThemeUI(isDark);

  /* Sidebar theme button */
  document.querySelectorAll('.theme-toggle-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      isDark = !isDark;
      document.documentElement.classList.toggle('dark', isDark);
      localStorage.setItem('theme', isDark ? 'dark' : 'light');
      applyThemeUI(isDark);
    });
  });

  /* Mobile topbar theme button */
  document.querySelectorAll('.topbar-theme-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      isDark = !isDark;
      document.documentElement.classList.toggle('dark', isDark);
      localStorage.setItem('theme', isDark ? 'dark' : 'light');
      applyThemeUI(isDark);
    });
  });


  /* ────────────────────────────────────────────────────────
     2. SIDEBAR MOBILE TOGGLE
     ──────────────────────────────────────────────────────── */
  var sidebar        = document.getElementById('sidebar');
  var sidebarOverlay = document.getElementById('sidebarOverlay');
  var sidebarToggle  = document.getElementById('sidebarToggle');
  var overlayBg      = document.getElementById('overlayBg');

  function openSidebar() {
    if (!sidebar) return;
    sidebar.classList.add('open');
    if (sidebarOverlay) sidebarOverlay.classList.add('active');
    if (overlayBg)      overlayBg.classList.add('active');
    document.body.style.overflow = 'hidden';
  }

  function closeSidebar() {
    if (!sidebar) return;
    sidebar.classList.remove('open');
    if (sidebarOverlay) sidebarOverlay.classList.remove('active');
    if (overlayBg)      overlayBg.classList.remove('active');
    document.body.style.overflow = '';
  }

  if (sidebarToggle)  sidebarToggle.addEventListener('click', openSidebar);
  if (sidebarOverlay) sidebarOverlay.addEventListener('click', closeSidebar);
  if (overlayBg)      overlayBg.addEventListener('click', closeSidebar);

  document.addEventListener('keydown', function (e) {
    if (e.key === 'Escape') { closeSidebar(); closeDeleteModal(); }
  });


  /* ────────────────────────────────────────────────────────
     3. PASSWORD VISIBILITY TOGGLE
     ──────────────────────────────────────────────────────── */
  document.querySelectorAll('.toggle-password').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var target = document.getElementById(btn.dataset.target);
      if (!target) return;
      var isText  = target.type === 'text';
      target.type = isText ? 'password' : 'text';
      btn.textContent = isText ? '👁' : '🙈';
    });
  });


  /* ────────────────────────────────────────────────────────
     4. DYNAMIC CATEGORY DROPDOWN  (add / edit pages)
     ──────────────────────────────────────────────────────── */
  if (typeof CATEGORIES !== 'undefined') {
    var typeRadios     = document.querySelectorAll('input[name="type"]');
    var categorySelect = document.getElementById('category');

    function populateCategories(type) {
      if (!categorySelect) return;
      categorySelect.innerHTML = '<option value="">Select a category</option>';
      var list = CATEGORIES[type] || [];
      list.forEach(function (cat) {
        var opt = document.createElement('option');
        opt.value       = cat.name;
        opt.textContent = (cat.icon || '💳') + ' ' + cat.name;
        if (cat.name === SELECTED_CATEGORY) opt.selected = true;
        categorySelect.appendChild(opt);
      });
    }

    populateCategories(SELECTED_TYPE || 'expense');

    typeRadios.forEach(function (radio) {
      radio.addEventListener('change', function () {
        populateCategories(radio.value);
      });
    });
  }


  /* ────────────────────────────────────────────────────────
     5. DELETE MODAL
     ──────────────────────────────────────────────────────── */
  var deleteModal  = document.getElementById('deleteModal');
  var cancelDelete = document.getElementById('cancelDelete');
  var deleteId     = document.getElementById('deleteId');
  var deleteAmountEl = document.getElementById('deleteAmount');

  function openDeleteModal(id, amount) {
    if (!deleteModal) return;
    if (deleteId)        deleteId.value  = id;
    if (deleteAmountEl)  deleteAmountEl.textContent = amount;
    deleteModal.classList.add('active');
    if (overlayBg) overlayBg.classList.add('active');
  }

  function closeDeleteModal() {
    if (!deleteModal) return;
    deleteModal.classList.remove('active');
    if (overlayBg) overlayBg.classList.remove('active');
  }

  document.querySelectorAll('.delete-btn').forEach(function (btn) {
    btn.addEventListener('click', function () {
      openDeleteModal(btn.dataset.id, btn.dataset.amount);
    });
  });

  if (cancelDelete) cancelDelete.addEventListener('click', closeDeleteModal);

  if (deleteModal) {
    deleteModal.addEventListener('click', function (e) {
      if (e.target === deleteModal) closeDeleteModal();
    });
  }


  /* ────────────────────────────────────────────────────────
     6. AUTO-DISMISS FLASH ALERTS
     ──────────────────────────────────────────────────────── */
  document.querySelectorAll('.alert-dismissible').forEach(function (el) {
    setTimeout(function () {
      el.style.transition = 'opacity .4s ease';
      el.style.opacity    = '0';
      setTimeout(function () { el.remove(); }, 400);
    }, 4000);
  });


  /* ────────────────────────────────────────────────────────
     7. AMOUNT INPUT — strip non-numeric on paste
     ──────────────────────────────────────────────────────── */
  var amountInput = document.getElementById('amount');
  if (amountInput) {
    amountInput.addEventListener('paste', function (e) {
      e.preventDefault();
      var pasted = (e.clipboardData || window.clipboardData)
                    .getData('text').replace(/[^0-9.]/g, '');
      document.execCommand('insertText', false, pasted);
    });
  }

});