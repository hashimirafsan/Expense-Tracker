
/* ============================================================
   ExpenseTracker — main.js
   ============================================================ */

document.addEventListener('DOMContentLoaded', function () {

  /* ────────────────────────────────────────────────────────
     SVG ICONS
     ──────────────────────────────────────────────────────── */

  var icons = {

    moon: `
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
           width="20" height="20" fill="none" stroke="currentColor"
           stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
           aria-hidden="true">
        <path d="M20.9 13A9 9 0 0 1 11 3.1 9 9 0 1 0 20.9 13Z"/>
      </svg>
    `,

    sun: `
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
           width="20" height="20" fill="none" stroke="currentColor"
           stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
           aria-hidden="true">
        <circle cx="12" cy="12" r="4"/>
        <path d="M12 2v2"/>
        <path d="M12 20v2"/>
        <path d="m4.93 4.93 1.42 1.42"/>
        <path d="m17.65 17.65 1.42 1.42"/>
        <path d="M2 12h2"/>
        <path d="M20 12h2"/>
        <path d="m4.93 19.07 1.42-1.42"/>
        <path d="m17.65 6.35 1.42-1.42"/>
      </svg>
    `,

    eye: `
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
           width="20" height="20" fill="none" stroke="currentColor"
           stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
           aria-hidden="true">
        <path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12Z"/>
        <circle cx="12" cy="12" r="3"/>
      </svg>
    `,

    eyeOff: `
      <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24"
           width="20" height="20" fill="none" stroke="currentColor"
           stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"
           aria-hidden="true">
        <path d="m3 3 18 18"/>
        <path d="M10.6 10.6a2 2 0 0 0 2.8 2.8"/>
        <path d="M9.9 5.2A10.7 10.7 0 0 1 12 5c6.4 0 10 7 10 7a15.8 15.8 0 0 1-3 3.8"/>
        <path d="M6.2 6.2C3.5 8 2 12 2 12s3.6 7 10 7a10.5 10.5 0 0 0 3.2-.5"/>
      </svg>
    `

  };


  /* ────────────────────────────────────────────────────────
     1. DARK MODE TOGGLE
     ──────────────────────────────────────────────────────── */

  var isDark = document.documentElement.classList.contains('dark');

  function saveTheme(dark) {
    try {
      localStorage.setItem('theme', dark ? 'dark' : 'light');
    } catch (error) {
      // Theme still works even if browser storage is unavailable.
    }
  }

  function applyThemeUI(dark) {

    document.querySelectorAll('.theme-icon').forEach(function (el) {
      el.innerHTML = dark ? icons.sun : icons.moon;
    });

    document.querySelectorAll('.theme-label').forEach(function (el) {
      el.textContent = dark ? 'Light Mode' : 'Dark Mode';
    });

    document.querySelectorAll('.topbar-theme-btn').forEach(function (el) {
      el.innerHTML = dark ? icons.sun : icons.moon;

      el.title = dark
        ? 'Switch to light mode'
        : 'Switch to dark mode';

      el.setAttribute(
        'aria-label',
        dark ? 'Switch to light mode' : 'Switch to dark mode'
      );
    });
  }

  function toggleTheme() {
    isDark = !isDark;

    document.documentElement.classList.toggle('dark', isDark);

    saveTheme(isDark);
    applyThemeUI(isDark);
  }

  applyThemeUI(isDark);

  document.querySelectorAll('.theme-toggle-btn, .topbar-theme-btn')
    .forEach(function (btn) {
      btn.addEventListener('click', toggleTheme);
    });


  /* ────────────────────────────────────────────────────────
     2. SIDEBAR MOBILE TOGGLE
     ──────────────────────────────────────────────────────── */

  var sidebar = document.getElementById('sidebar');
  var sidebarOverlay = document.getElementById('sidebarOverlay');
  var sidebarToggle = document.getElementById('sidebarToggle');
  var overlayBg = document.getElementById('overlayBg');

  var deleteModal = document.getElementById('deleteModal');

  function syncOverlay() {
    var sidebarOpen = sidebar && sidebar.classList.contains('open');
    var modalOpen = deleteModal && deleteModal.classList.contains('active');

    if (overlayBg) {
      overlayBg.classList.toggle('active', !!(sidebarOpen || modalOpen));
    }
  }

  function openSidebar() {
    if (!sidebar) return;

    sidebar.classList.add('open');

    if (sidebarOverlay) {
      sidebarOverlay.classList.add('active');
    }

    syncOverlay();
    document.body.style.overflow = 'hidden';
  }

  function closeSidebar() {
    if (!sidebar) return;

    sidebar.classList.remove('open');

    if (sidebarOverlay) {
      sidebarOverlay.classList.remove('active');
    }

    syncOverlay();

    if (!deleteModal || !deleteModal.classList.contains('active')) {
      document.body.style.overflow = '';
    }
  }

  if (sidebarToggle) {
    sidebarToggle.addEventListener('click', openSidebar);
  }

  if (sidebarOverlay) {
    sidebarOverlay.addEventListener('click', closeSidebar);
  }

  if (overlayBg) {
    overlayBg.addEventListener('click', function () {
      closeSidebar();
      closeDeleteModal();
    });
  }


  /* ────────────────────────────────────────────────────────
     3. PASSWORD VISIBILITY TOGGLE
     ──────────────────────────────────────────────────────── */

  document.querySelectorAll('.toggle-password').forEach(function (btn) {

    btn.addEventListener('click', function () {

      var target = document.getElementById(btn.dataset.target);

      if (!target) return;

      var isText = target.type === 'text';

      target.type = isText ? 'password' : 'text';

      btn.innerHTML = isText ? icons.eye : icons.eyeOff;

      var label = isText ? 'Show password' : 'Hide password';

      btn.setAttribute('aria-label', label);
      btn.setAttribute('title', label);

    });

  });


  /* ────────────────────────────────────────────────────────
     4. DYNAMIC CATEGORY DROPDOWN
     ──────────────────────────────────────────────────────── */

  if (typeof CATEGORIES !== 'undefined' && CATEGORIES) {

    var typeRadios = document.querySelectorAll('input[name="type"]');
    var categorySelect = document.getElementById('category');

    var selectedType =
      typeof SELECTED_TYPE !== 'undefined' ? SELECTED_TYPE : 'expense';

    var selectedCategory =
      typeof SELECTED_CATEGORY !== 'undefined' ? SELECTED_CATEGORY : '';

    function populateCategories(type) {

      if (!categorySelect) return;

      categorySelect.innerHTML = '';

      var placeholder = document.createElement('option');

      placeholder.value = '';
      placeholder.textContent = 'Select a category';

      categorySelect.appendChild(placeholder);

      var list = CATEGORIES[type] || [];

      list.forEach(function (cat) {

        var option = document.createElement('option');

        option.value = cat.name;

        // Keep dropdown options text-only.
        option.textContent = cat.name;

        if (cat.name === selectedCategory) {
          option.selected = true;
        }

        categorySelect.appendChild(option);

      });

    }

    populateCategories(selectedType);

    typeRadios.forEach(function (radio) {

      radio.addEventListener('change', function () {

        selectedCategory = '';

        populateCategories(radio.value);

      });

    });

  }


  /* ────────────────────────────────────────────────────────
     5. DELETE MODAL
     ──────────────────────────────────────────────────────── */

  var cancelDelete = document.getElementById('cancelDelete');
  var deleteId = document.getElementById('deleteId');
  var deleteAmountEl = document.getElementById('deleteAmount');

  function openDeleteModal(id, amount) {

    if (!deleteModal) return;

    if (deleteId) {
      deleteId.value = id;
    }

    if (deleteAmountEl) {
      deleteAmountEl.textContent = amount;
    }

    deleteModal.classList.add('active');

    syncOverlay();

  }

  function closeDeleteModal() {

    if (!deleteModal) return;

    deleteModal.classList.remove('active');

    syncOverlay();

    if (!sidebar || !sidebar.classList.contains('open')) {
      document.body.style.overflow = '';
    }

  }

  document.querySelectorAll('.delete-btn').forEach(function (btn) {

    btn.addEventListener('click', function () {

      openDeleteModal(btn.dataset.id, btn.dataset.amount);

    });

  });

  if (cancelDelete) {
    cancelDelete.addEventListener('click', closeDeleteModal);
  }

  if (deleteModal) {

    deleteModal.addEventListener('click', function (event) {

      if (event.target === deleteModal) {
        closeDeleteModal();
      }

    });

  }


  /* ────────────────────────────────────────────────────────
     6. ESCAPE KEY
     ──────────────────────────────────────────────────────── */

  document.addEventListener('keydown', function (event) {

    if (event.key === 'Escape') {

      closeSidebar();
      closeDeleteModal();

    }

  });


  /* ────────────────────────────────────────────────────────
     7. AUTO-DISMISS FLASH ALERTS
     ──────────────────────────────────────────────────────── */

  document.querySelectorAll('.alert-dismissible').forEach(function (el) {

    setTimeout(function () {

      if (!el.isConnected) return;

      el.style.transition = 'opacity .4s ease';
      el.style.opacity = '0';

      setTimeout(function () {
        el.remove();
      }, 400);

    }, 4000);

  });


  /* ────────────────────────────────────────────────────────
     8. AMOUNT INPUT — CLEAN PASTED VALUES
     ──────────────────────────────────────────────────────── */

  var amountInput = document.getElementById('amount');

  if (amountInput) {

    amountInput.addEventListener('paste', function (event) {

      event.preventDefault();

      var clipboard = event.clipboardData || window.clipboardData;

      if (!clipboard) return;

      var pasted = clipboard.getData('text');

      // Keep digits and only the first decimal point.
      pasted = pasted.replace(/[^0-9.]/g, '');

      var decimalPosition = pasted.indexOf('.');

      if (decimalPosition !== -1) {

        pasted =
          pasted.substring(0, decimalPosition + 1) +
          pasted.substring(decimalPosition + 1).replace(/\./g, '');

      }

      amountInput.setRangeText(
        pasted,
        amountInput.selectionStart,
        amountInput.selectionEnd,
        'end'
      );

      amountInput.dispatchEvent(new Event('input', { bubbles: true }));

    });

  }

});
