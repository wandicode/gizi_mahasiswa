(function () {
  function initAuthMorphForm(formId, btnId) {
    const form = document.getElementById(formId);
    const btn = document.getElementById(btnId);
    if (!form || !btn) return;

    const label = btn.querySelector(".gm-morph-label");
    const defaultText = label
      ? label.getAttribute("data-default-text") ||
        label.textContent.trim() ||
        "Kirim"
      : "Kirim";
    const successText = label
      ? label.getAttribute("data-success-text") || "Berhasil"
      : "Berhasil";

    const minLoadingAttr = parseInt(
      btn.getAttribute("data-min-loading-ms") || "450",
      10,
    );
    const redirectDelayAttr = parseInt(
      btn.getAttribute("data-redirect-delay-ms") || "550",
      10,
    );
    const fallbackRedirect = btn.getAttribute("data-fallback-redirect") || "/";

    const minLoadingMs =
      Number.isFinite(minLoadingAttr) && minLoadingAttr >= 0
        ? minLoadingAttr
        : 450;
    const redirectDelayMs =
      Number.isFinite(redirectDelayAttr) && redirectDelayAttr >= 0
        ? redirectDelayAttr
        : 550;

    let isSubmitting = false;

    function showErrorAlert(message) {
      let alertEl = form.parentElement
        ? form.parentElement.querySelector(".gm-auth-alert--danger")
        : null;

      if (!alertEl) {
        alertEl = document.createElement("div");
        alertEl.className = "gm-auth-alert gm-auth-alert--danger";
        alertEl.setAttribute("role", "alert");
        form.parentElement.insertBefore(alertEl, form);
      }

      alertEl.textContent = message;
    }

    function clearErrorAlert() {
      const alertEl = form.parentElement
        ? form.parentElement.querySelector(".gm-auth-alert--danger")
        : null;
      if (alertEl && alertEl.dataset.clientAlert === "1") {
        alertEl.remove();
      }
    }

    function resetButton() {
      isSubmitting = false;
      btn.classList.remove("is-loading", "is-success");
      if (label) {
        label.textContent = defaultText;
      }
    }

    function clearFieldValidity(input) {
      input.setCustomValidity("");
    }

    form.querySelectorAll("input").forEach(function (input) {
      input.addEventListener("input", function () {
        clearFieldValidity(input);
      });
    });

    form.addEventListener("submit", async function (e) {
      if (isSubmitting) {
        e.preventDefault();
        return;
      }

      if (formId === "gmRegisterForm") {
        const pwd = form.querySelector('input[name="password"]');
        const confirmPwd = form.querySelector(
          'input[name="password_confirmation"]',
        );
        if (pwd && confirmPwd) {
          clearFieldValidity(confirmPwd);
          if (pwd.value.length < 6) {
            pwd.setCustomValidity("Password minimal 6 karakter.");
          } else {
            pwd.setCustomValidity("");
          }
          if (pwd.value !== confirmPwd.value) {
            confirmPwd.setCustomValidity(
              "Konfirmasi password tidak sama dengan password.",
            );
          }
        }
      }

      if (!form.checkValidity()) {
        form.reportValidity();
        return;
      }

      e.preventDefault();
      isSubmitting = true;
      clearErrorAlert();

      btn.classList.remove("is-success");
      btn.classList.add("is-loading");

      const startTime = Date.now();
      const controller = new AbortController();
      const timeoutId = setTimeout(function () {
        controller.abort();
      }, 15000);

      try {
        const formData = new FormData(form);
        const response = await fetch(form.action, {
          method: "POST",
          body: formData,
          credentials: "same-origin",
          signal: controller.signal,
          headers: {
            "X-Requested-With": "XMLHttpRequest",
          },
        });

        clearTimeout(timeoutId);

        const htmlText = await response.text();
        const elapsed = Date.now() - startTime;
        if (elapsed < minLoadingMs) {
          await new Promise(function (resolve) {
            setTimeout(resolve, minLoadingMs - elapsed);
          });
        }

        const parser = new DOMParser();
        const doc = parser.parseFromString(htmlText, "text/html");
        const serverAlert = doc.querySelector(".gm-auth-alert--danger");
        const stillOnSameForm = !!doc.getElementById(formId);

        if (!response.ok || serverAlert || stillOnSameForm) {
          const newCsrf = doc.querySelector('input[name^="csrf"]');
          const currentCsrf = form.querySelector('input[name^="csrf"]');
          if (newCsrf && currentCsrf) {
            currentCsrf.value = newCsrf.value;
          }

          resetButton();
          showErrorAlert(
            serverAlert
              ? serverAlert.textContent.trim()
              : "Login gagal diproses. Periksa kembali NIM dan password.",
          );
          return;
        }

        btn.classList.remove("is-loading");
        btn.classList.add("is-success");
        if (label) {
          label.textContent = successText;
        }

        const isAuthEndpoint =
          response.url &&
          (response.url.includes("/auth/login") ||
            response.url.endsWith("/login") ||
            response.url.includes("/auth/register") ||
            response.url.endsWith("/register"));

        const redirectTarget =
          response.url && !isAuthEndpoint ? response.url : fallbackRedirect;

        setTimeout(function () {
          window.location.href = redirectTarget;
        }, redirectDelayMs);
      } catch (err) {
        clearTimeout(timeoutId);
        resetButton();

        if (err && err.name === "AbortError") {
          showErrorAlert(
            "Permintaan login terlalu lama (timeout). Cek server Apache/MySQL atau sesi.",
          );
        } else {
          showErrorAlert(
            "Koneksi ke server terganggu saat mengirim form. Coba lagi.",
          );
        }
      }
    });

    window.addEventListener("pageshow", function () {
      if (!btn.classList.contains("is-success")) {
        resetButton();
      }
    });
  }

  document.addEventListener("DOMContentLoaded", function () {
    initAuthMorphForm("gmLoginForm", "gmLoginSubmitBtn");
    initAuthMorphForm("gmRegisterForm", "gmRegisterSubmitBtn");
  });
})();
