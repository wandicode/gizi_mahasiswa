document.addEventListener("DOMContentLoaded", () => {
  const form = document.getElementById("gmRegisterForm");
  const step1 = document.getElementById("gmStep1");
  const step2 = document.getElementById("gmStep2");
  const stepDesc = document.getElementById("gmStepDesc");
  const nextBtn = document.getElementById("gmNextBtn");
  const backBtn = document.getElementById("gmBackBtn");
  const namaInput = document.getElementById("nama");
  const nimInput = document.getElementById("nim");
  const passwordInput = document.getElementById("password");
  const confirmInput = document.getElementById("password_confirmation");
  const nimStatus = document.getElementById("gmNimStatus");

  let isCheckingNim = false;

  // Toggle tampil/sembunyi password (register & login)
  document.addEventListener("click", (e) => {
    const btn = e.target.closest(".gm-toggle-pass");
    if (!btn) return;

    const targetId = btn.dataset.target;
    const input = targetId ? document.getElementById(targetId) : null;
    if (!input) return;

    const show = input.type === "password";
    input.type = show ? "text" : "password";
    btn.setAttribute("aria-pressed", show ? "true" : "false");
  });

  function setNimStatus(message, isError = true) {
    if (!nimStatus) return;
    if (!message) {
      nimStatus.textContent = "";
      nimStatus.classList.add("d-none");
      return;
    }
    nimStatus.textContent = message;
    nimStatus.classList.toggle("gm-auth-alert--danger", isError);
    nimStatus.classList.toggle("gm-auth-alert--success", !isError);
    nimStatus.classList.remove("d-none");
  }

  function updateNextState() {
    if (!nextBtn) return;
    const namaFilled = Boolean(namaInput && namaInput.value.trim().length > 0);
    const nimFilled = Boolean(nimInput && nimInput.value.trim().length > 0);
    nextBtn.disabled = !(namaFilled && nimFilled) || isCheckingNim;
  }

  function goToStep(stepNumber) {
    const isStep1 = stepNumber === 1;
    if (step1) step1.classList.toggle("d-none", !isStep1);
    if (step2) step2.classList.toggle("d-none", isStep1);

    if (stepDesc) {
      stepDesc.innerHTML = isStep1
        ? "Langkah 1 dari 2: isi <strong>Nama</strong> dan <strong>NIM</strong>"
        : "Langkah 2 dari 2: buat <strong>Password</strong> dan konfirmasi";
    }

    if (isStep1) {
      if (namaInput) namaInput.focus();
    } else if (passwordInput) {
      passwordInput.focus();
    }
  }

  async function checkNimOnNext(nim) {
    if (!form)
      return {
        available: false,
        message: "Konfigurasi cek NIM tidak ditemukan.",
      };
    const url = form.dataset.checkNimUrl;
    const csrfMeta = document.querySelector('meta[name="csrf-token"]');
    const csrfToken = csrfMeta ? csrfMeta.getAttribute("content") : "";

    isCheckingNim = true;
    updateNextState();

    try {
      const params = new URLSearchParams({ nim });
      const res = await fetch(url, {
        method: "POST",
        headers: {
          "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8",
          "X-Requested-With": "XMLHttpRequest",
          ...(csrfToken ? { "X-CSRF-TOKEN": csrfToken } : {}),
        },
        body: params.toString(),
      });

      const data = await res.json();
      if (data && typeof data.csrfHash === "string" && csrfMeta) {
        csrfMeta.setAttribute("content", data.csrfHash);
      }

      return {
        available: Boolean(data && data.available),
        message:
          (data && data.message) ||
          "NIM sudah terdaftar. Silakan isi ulang dengan NIM yang belum terdaftar.",
      };
    } catch (_) {
      return {
        available: false,
        message: "Gagal memeriksa NIM. Coba lagi.",
      };
    } finally {
      isCheckingNim = false;
      updateNextState();
    }
  }

  if (namaInput) {
    namaInput.addEventListener("input", updateNextState);
  }

  if (nimInput) {
    nimInput.addEventListener("input", () => {
      setNimStatus("", true);
      updateNextState();
    });
  }

  if (nextBtn) {
    nextBtn.addEventListener("click", async () => {
      if (isCheckingNim) return;

      const nama = namaInput ? namaInput.value.trim() : "";
      const nim = nimInput ? nimInput.value.trim() : "";

      if (!nama || !nim) {
        setNimStatus("Nama dan NIM wajib diisi.", true);
        updateNextState();
        return;
      }

      const result = await checkNimOnNext(nim);
      if (!result.available) {
        setNimStatus(result.message, true);
        if (nimInput) {
          nimInput.focus();
          nimInput.select();
        }
        return;
      }

      setNimStatus("", false);
      goToStep(2);
    });
  }

  if (backBtn) {
    backBtn.addEventListener("click", () => {
      setNimStatus("", true);
      goToStep(1);
    });
  }

  if (form) {
    form.addEventListener("submit", async (e) => {
      const pass = passwordInput ? passwordInput.value : "";
      const conf = confirmInput ? confirmInput.value : "";

      if (pass.length < 6) {
        e.preventDefault();
        goToStep(2);
        setNimStatus("Password minimal 6 karakter.", true);
        if (passwordInput) passwordInput.focus();
        return;
      }

      if (pass !== conf) {
        e.preventDefault();
        goToStep(2);
        setNimStatus("Konfirmasi password tidak cocok.", true);
        if (confirmInput) confirmInput.focus();
        return;
      }

      const nim = nimInput ? nimInput.value.trim() : "";
      const result = await checkNimOnNext(nim);
      if (!result.available) {
        e.preventDefault();
        goToStep(1);
        setNimStatus(result.message, true);
        if (nimInput) {
          nimInput.focus();
          nimInput.select();
        }
      }
    });
  }

  updateNextState();
});
