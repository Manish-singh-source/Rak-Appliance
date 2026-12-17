/* RAK Appliances Admin Panel JS */

// ── Sidebar toggle ────────────────────────────────────────────
(function () {
  var toggleBtn = document.getElementById('sidebarToggle');
  var sidebar   = document.querySelector('.admin-sidebar');
  var backdrop  = document.getElementById('sidebarBackdrop');
  var isMobile  = window.innerWidth < 992;

  function isMobileView() { return window.innerWidth < 992; }

  if (toggleBtn) {
    toggleBtn.addEventListener('click', function () {
      if (isMobileView()) {
        sidebar.classList.toggle('mobile-open');
        if (backdrop) backdrop.classList.toggle('show');
      } else {
        document.body.classList.toggle('sidebar-collapsed');
      }
    });
  }

  if (backdrop) {
    backdrop.addEventListener('click', function () {
      sidebar.classList.remove('mobile-open');
      backdrop.classList.remove('show');
    });
  }

  window.addEventListener('resize', function () {
    if (!isMobileView()) {
      sidebar.classList.remove('mobile-open');
      if (backdrop) backdrop.classList.remove('show');
    }
  });
})();

// ── Profile dropdown ──────────────────────────────────────────
(function () {
  var trigger  = document.getElementById('profileDropdownTrigger');
  var dropdown = document.getElementById('profileDropdown');
  if (!trigger || !dropdown) return;

  trigger.addEventListener('click', function (e) {
    e.stopPropagation();
    dropdown.classList.toggle('show');
  });

  document.addEventListener('click', function () {
    dropdown.classList.remove('show');
  });
})();

// ── Toast notifications ───────────────────────────────────────
function showToast(message, type) {
  type = type || 'success';
  var container = document.getElementById('toastContainer');
  if (!container) {
    container = document.createElement('div');
    container.id = 'toastContainer';
    container.className = 'toast-container';
    document.body.appendChild(container);
  }

  var iconSvg = type === 'success'
    ? '<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8 12 2.5 2.5L16 9"/></svg>'
    : '<svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 8v4m0 4h.01"/></svg>';

  var toast = document.createElement('div');
  toast.className = 'rak-toast ' + type;
  toast.innerHTML = '<span class="toast-icon">' + iconSvg + '</span><span>' + message + '</span>';
  container.appendChild(toast);

  setTimeout(function () {
    toast.style.opacity = '0';
    toast.style.transition = 'opacity .3s';
    setTimeout(function () { toast.remove(); }, 300);
  }, 4000);
}

// ── Confirm dialog ────────────────────────────────────────────
function confirmAction(message, form) {
  if (window.confirm(message || 'Are you sure?')) {
    if (form) form.submit();
    return true;
  }
  return false;
}

// ── Auto-dismiss flash alerts ─────────────────────────────────
(function () {
  var alerts = document.querySelectorAll('.flash-auto-dismiss');
  alerts.forEach(function (alert) {
    setTimeout(function () {
      alert.style.transition = 'opacity .4s';
      alert.style.opacity = '0';
      setTimeout(function () { alert.style.display = 'none'; }, 400);
    }, 5000);
  });
})();

// ── Date range filter defaults ────────────────────────────────
(function () {
  var fromInput = document.getElementById('dateFrom');
  var toInput   = document.getElementById('dateTo');
  if (!fromInput || !toInput) return;
  // Optionally pre-fill with today as max
  if (!toInput.value) {
    toInput.max = new Date().toISOString().slice(0, 10);
  }
})();

// ── Status update forms (inline) ──────────────────────────────
document.addEventListener('change', function (e) {
  if (e.target && e.target.classList.contains('status-select-inline')) {
    var form = e.target.closest('form');
    if (form) form.submit();
  }
});

// ── Show flash as toast if element present ────────────────────
(function () {
  var flashToast = document.getElementById('flashToast');
  if (flashToast) {
    var msg  = flashToast.getAttribute('data-message');
    var type = flashToast.getAttribute('data-type') || 'success';
    if (msg) showToast(msg, type);
  }
})();
