(function () {
  var toastTimer = null;
  var toastContainer = document.getElementById('js-toast-container');
  var toastBox = document.getElementById('js-toast-box');

  function showToast(msg) {
    if (!toastContainer || !toastBox) return;
    toastBox.textContent = msg;
    toastContainer.hidden = false;
    if (toastTimer) window.clearTimeout(toastTimer);
    toastTimer = window.setTimeout(function () {
      toastContainer.hidden = true;
      toastTimer = null;
    }, 3200);
  }

  window.AppShowToast = showToast;

  // Initial flash toast from server
  var initialToast = document.body.getAttribute('data-flash-toast');
  if (initialToast) {
    showToast(initialToast);
  }

  // Dark mode toggle (in-memory per page/session UI control)
  var darkToggle = document.getElementById('js-dark-toggle');
  if (darkToggle) {
    darkToggle.addEventListener('change', function () {
      document.documentElement.setAttribute(
        'data-theme',
        darkToggle.checked ? 'dark' : 'light'
      );
    });
  }

  // Toast trigger buttons (P1 out-of-flow, P10 simulation links)
  document.querySelectorAll('[data-toast-msg]').forEach(function (el) {
    el.addEventListener('click', function (ev) {
      ev.preventDefault();
      showToast(el.getAttribute('data-toast-msg') || '');
    });
  });

  // Sheet open/close handling
  function closeAllSheets() {
    document.querySelectorAll('[data-sheet]').forEach(function (sheet) {
      if (sheet.getAttribute('data-sheet-locked') !== 'true') {
        sheet.hidden = true;
      }
    });
  }

  function openSheet(sheetId) {
    closeAllSheets();
    var target = document.querySelector('[data-sheet="' + sheetId + '"]');
    if (!target) return;
    target.hidden = false;
    var focusEl = target.querySelector('[data-sheet-focus]');
    if (focusEl && typeof focusEl.focus === 'function') {
      focusEl.focus();
    }
  }

  window.AppOpenSheet = openSheet;

  document.querySelectorAll('[data-open-sheet]').forEach(function (btn) {
    btn.addEventListener('click', function (ev) {
      ev.preventDefault();
      openSheet(btn.getAttribute('data-open-sheet'));
    });
  });

  document.querySelectorAll('[data-close-sheet]').forEach(function (btn) {
    btn.addEventListener('click', function () {
      var sheet = btn.closest('[data-sheet]');
      if (sheet) sheet.hidden = true;
    });
  });

  document.querySelectorAll('[data-sheet]').forEach(function (backdrop) {
    backdrop.addEventListener('click', function (ev) {
      if (
        ev.target === backdrop &&
        backdrop.getAttribute('data-sheet-locked') !== 'true'
      ) {
        backdrop.hidden = true;
      }
    });
  });

  document.addEventListener('keydown', function (ev) {
    if (ev.key === 'Escape') {
      closeAllSheets();
    }
  });
})();
