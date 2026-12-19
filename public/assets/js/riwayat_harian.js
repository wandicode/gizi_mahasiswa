(function () {
  // Klik bulan: buka/tutup kalender tanggal
  document.querySelectorAll(".gm-bulan-btn").forEach(function (btn) {
    btn.addEventListener("click", function () {
      var panel = document.getElementById(btn.getAttribute("aria-controls"));
      if (!panel) return;
      var buka = btn.getAttribute("aria-expanded") === "true";
      btn.setAttribute("aria-expanded", buka ? "false" : "true");
      panel.hidden = buka;
    });
  });

  // Klik tanggal: tampilkan tabel catatan hari itu (hanya tanggal berisi data)
  document.querySelectorAll(".gm-tgl-btn").forEach(function (btn) {
    btn.addEventListener("click", function () {
      if (
        btn.disabled ||
        btn.getAttribute("aria-disabled") === "true" ||
        btn.classList.contains("is-empty") ||
        !btn.classList.contains("is-has-data")
      ) {
        return;
      }

      var bulan = btn.closest(".gm-bulan-panel");
      var controlsId = btn.getAttribute("aria-controls");
      var target = controlsId ? document.getElementById(controlsId) : null;
      if (!bulan || !target) return;

      var sudahBuka = btn.getAttribute("aria-expanded") === "true";

      bulan.querySelectorAll(".gm-tgl-btn").forEach(function (b) {
        b.setAttribute("aria-expanded", "false");
        b.classList.remove("active", "is-active");
      });
      bulan.querySelectorAll(".gm-hari-panel").forEach(function (p) {
        p.hidden = true;
      });

      if (!sudahBuka) {
        btn.setAttribute("aria-expanded", "true");
        btn.classList.add("active", "is-active");
        target.hidden = false;
      }
    });
  });
})();
