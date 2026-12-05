document.addEventListener("DOMContentLoaded", function () {
  const btnToggle = document.getElementById("btnToggleSidebar");
  const sidebar = document.getElementById("gmSidebar");

  if (btnToggle && sidebar) {
    btnToggle.addEventListener("click", function (e) {
      e.stopPropagation();
      sidebar.classList.toggle("show");
    });

    document.addEventListener("click", function (e) {
      if (
        sidebar.classList.contains("show") &&
        !sidebar.contains(e.target) &&
        !btnToggle.contains(e.target)
      ) {
        sidebar.classList.remove("show");
      }
    });
  }

  const themeBtn = document.getElementById("gmThemeToggleBtn");
  const iconSun = document.getElementById("gmIconSun");
  const iconMoon = document.getElementById("gmIconMoon");

  function syncThemeIcon() {
    const isDark = document.documentElement.classList.contains("gm-dark-mode");
    if (themeBtn) {
      themeBtn.setAttribute("aria-pressed", isDark ? "true" : "false");
      themeBtn.setAttribute(
        "title",
        isDark
          ? "Mode Gelap Aktif (Klik ke Mode Terang)"
          : "Mode Terang Aktif (Klik ke Mode Gelap)",
      );
    }
    if (iconSun) iconSun.style.display = isDark ? "inline-block" : "none";
    if (iconMoon) iconMoon.style.display = isDark ? "none" : "inline-block";
  }

  syncThemeIcon();

  if (themeBtn) {
    themeBtn.addEventListener("click", function () {
      const nextDark =
        !document.documentElement.classList.contains("gm-dark-mode");
      document.documentElement.classList.toggle("gm-dark-mode", nextDark);
      try {
        localStorage.setItem("gm_theme_mode", nextDark ? "dark" : "light");
      } catch (e) {}
      syncThemeIcon();
    });
  }

  const confirmModalEl = document.getElementById("gmGlobalConfirmModal");
  const confirmTitleEl = document.getElementById("gmGlobalConfirmLabel");
  const confirmMsgEl = document.getElementById("gmGlobalConfirmMessage");
  const confirmBtnEl = document.getElementById("gmGlobalConfirmBtn");

  if (confirmModalEl && confirmBtnEl && typeof bootstrap !== "undefined") {
    const globalConfirmModal = new bootstrap.Modal(confirmModalEl);
    let pendingFormSelector = "";

    document.addEventListener("click", function (e) {
      const trigger = e.target.closest(".gm-confirm-trigger");
      if (!trigger) return;

      e.preventDefault();

      pendingFormSelector = (
        trigger.getAttribute("data-confirm-form") || ""
      ).trim();
      const url =
        trigger.getAttribute("data-confirm-url") ||
        trigger.getAttribute("href") ||
        "#";
      const title =
        trigger.getAttribute("data-confirm-title") || "Konfirmasi Tindakan";
      const message =
        trigger.getAttribute("data-confirm-message") ||
        "Apakah Anda yakin ingin melanjutkan tindakan ini?";
      const btnText =
        trigger.getAttribute("data-confirm-btn-text") || "Ya, Hapus";
      const btnClass =
        trigger.getAttribute("data-confirm-btn-class") || "btn-danger";

      if (confirmTitleEl) confirmTitleEl.textContent = title;
      if (confirmMsgEl) confirmMsgEl.textContent = message;

      if (pendingFormSelector) {
        confirmBtnEl.setAttribute("href", "#");
      } else {
        confirmBtnEl.setAttribute("href", url);
      }

      confirmBtnEl.textContent = btnText;
      confirmBtnEl.className = `btn ${btnClass} rounded-3 px-4`;

      globalConfirmModal.show();
    });

    confirmBtnEl.addEventListener("click", function (e) {
      if (!pendingFormSelector) return;

      e.preventDefault();
      const targetForm = document.querySelector(pendingFormSelector);
      pendingFormSelector = "";

      if (targetForm && typeof targetForm.submit === "function") {
        targetForm.submit();
      }
    });

    confirmModalEl.addEventListener("hidden.bs.modal", function () {
      pendingFormSelector = "";
    });
  }

  const autoToasts = document.querySelectorAll(".gm-auto-toast");
  autoToasts.forEach(function (toastEl) {
    const delayAttr = parseInt(toastEl.getAttribute("data-auto-dismiss"), 10);
    const delayMs =
      Number.isFinite(delayAttr) && delayAttr > 0 ? delayAttr : 1500;

    setTimeout(function () {
      toastEl.classList.add("is-hiding");
      setTimeout(function () {
        toastEl.remove();
      }, 300);
    }, delayMs);
  });
});
