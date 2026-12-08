// MULAI MASCOT.JS
document.addEventListener("DOMContentLoaded", function () {
  const defaultReactions = [
    {
      anim: "act-jump",
      state: "state-happy",
      pesan: "Semangat jaga asupan gizi hari ini!",
    },
    {
      anim: "act-shock",
      state: "state-shock",
      pesan: "Oopp, Makan sikit, nanti sakit..",
    },
    {
      anim: "act-wiggle",
      state: "state-happy",
      pesan: "Jangan lupa catat makanmu ya!",
    },
    {
      anim: "act-jump",
      state: "state-shock",
      pesan: "Hore! Kalori terpantau mantap!",
    },
  ];

  const loginReactions = [
    {
      anim: "act-jump",
      state: "state-happy",
      pesan: "Halo Bos!, isi Nama & NIM dulu ya ",
    },
    {
      anim: "act-shock",
      state: "state-happy",
      pesan: "kamu Habis makan apa ? ",
    },
    {
      anim: "act-shock",
      state: "state-shock",
      pesan: "eh, siapa ya ?",
    },
    {
      anim: "act-jump",
      state: "state-happy",
      pesan: "Ayo masuk !",
    },
  ];

  const registerReactions = [
    {
      anim: "act-jump",
      state: "state-happy",
      pesan: "Yuk daftar dulu bosku..!",
    },
    {
      anim: "act-shock",
      state: "state-happy",
      pesan: "Namamu siapa, NIm mu berapa..?",
    },
    {
      anim: "act-shock",
      state: "state-shock",
      pesan: "Orang baru ya?",
    },
    {
      anim: "act-jump",
      state: "state-happy",
      pesan: "Selamat bergabung di GiziMahasiswa!",
    },
  ];

  function getReactionsForBox(box) {
    if (box.id === "gmMascotBox_auth_login") {
      return loginReactions;
    }
    if (box.id === "gmMascotBox_auth_register") {
      return registerReactions;
    }
    return defaultReactions;
  }

  function initMascotBox(box) {
    const btn = box.querySelector(".gm-mascot-btn");
    const svg = box.querySelector(".gm-mascot-svg");
    const bubble = box.querySelector(".gm-mascot-bubble");

    if (!btn || !svg || !bubble) return;

    const reactions = getReactionsForBox(box);
    let lastIndex = -1;
    let hideTimer = null;

    function triggerReaction() {
      let idx = Math.floor(Math.random() * reactions.length);
      if (idx === lastIndex) {
        idx = (idx + 1) % reactions.length;
      }
      lastIndex = idx;

      const item = reactions[idx];

      svg.classList.remove(
        "act-jump",
        "act-shock",
        "act-wiggle",
        "state-happy",
        "state-shock",
      );
      void svg.offsetWidth;

      svg.classList.add(item.anim);
      if (item.state) {
        svg.classList.add(item.state);
      }

      bubble.textContent = item.pesan;
      box.classList.add("show-bubble");

      clearTimeout(hideTimer);
      hideTimer = setTimeout(function () {
        box.classList.remove("show-bubble");
        svg.classList.remove(
          "act-jump",
          "act-shock",
          "act-wiggle",
          "state-happy",
          "state-shock",
        );
      }, 1800);
    }

    btn.addEventListener("click", function (e) {
      e.stopPropagation();
      triggerReaction();
    });
  }

  document.querySelectorAll(".gm-mascot-box").forEach(initMascotBox);
});
// AKHIR MASCOT.JS
