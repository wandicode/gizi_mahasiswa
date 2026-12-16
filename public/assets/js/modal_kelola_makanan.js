document.addEventListener("DOMContentLoaded", function () {
  function parseAngka(val) {
    if (val === null || val === undefined) return 0;
    const bersih = String(val).trim().replace(",", ".");
    const num = parseFloat(bersih);
    return Number.isNaN(num) ? 0 : num;
  }

  function formatAngkaInput(num) {
    const bulat = Math.round(num * 100) / 100;
    return String(bulat);
  }

  document
    .querySelectorAll(".gm-modal-edit-makanan")
    .forEach(function (modalEl) {
      const karboEl = modalEl.querySelector(".gm-edit-karbo");
      const proteinEl = modalEl.querySelector(".gm-edit-protein");
      const lemakEl = modalEl.querySelector(".gm-edit-lemak");
      const kaloriEl = modalEl.querySelector(".gm-edit-kalori");

      if (!karboEl || !proteinEl || !lemakEl || !kaloriEl) return;

      function hitungKaloriModal() {
        const k = parseAngka(karboEl.value);
        const p = parseAngka(proteinEl.value);
        const l = parseAngka(lemakEl.value);
        const total = 4 * k + 4 * p + 9 * l;
        kaloriEl.value = formatAngkaInput(total);
      }

      [karboEl, proteinEl, lemakEl].forEach(function (inputEl) {
        inputEl.addEventListener("input", hitungKaloriModal);
        inputEl.addEventListener("change", hitungKaloriModal);
      });
    });
});
