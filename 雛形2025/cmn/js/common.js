document.addEventListener("DOMContentLoaded", () => {

  /* =========================
    Hamburger
  ========================= */
  const hamburger = document.querySelector(".hamburger_btn");
  const nav = document.querySelector(".nav_wrap");

  if (hamburger && nav) {
    hamburger.addEventListener("click", () => {
      hamburger.classList.toggle("is_open");
      nav.classList.toggle("is_open");
    });
  }

  /* =========================
    Swiper
  ========================= */
  if (typeof Swiper !== "undefined" && document.querySelector(".main_swiper")) {
    new Swiper(".main_swiper", {
      loop: true,
      pagination: {
        el: ".swiper-pagination",
        clickable: true,
      },
    });
  }

  /* =========================
    Tabs
  ========================= */
  const tabBtns = document.querySelectorAll(".tab_btn");
  const tabContents = document.querySelectorAll(".tab_content");

  tabBtns.forEach(btn => {
    btn.addEventListener("click", () => {
      const target = btn.dataset.tab;

      tabBtns.forEach(b => b.classList.remove("is_active"));
      tabContents.forEach(c => c.classList.remove("is_active"));

      btn.classList.add("is_active");
      document.getElementById(target)?.classList.add("is_active");
    });
  });

  /* =========================
    Accordion
  ========================= */
  document.querySelectorAll(".accordion_title").forEach(title => {
    title.addEventListener("click", () => {
      title.parentElement.classList.toggle("is_open");
    });
  });

  /* =========================
    Scroll Animation
  ========================= */
  const fadeEls = document.querySelectorAll(".js_fade");

  if ("IntersectionObserver" in window) {
    const observer = new IntersectionObserver(entries => {
      entries.forEach(entry => {
        if (entry.isIntersecting) {
          entry.target.classList.add("is_show");
          observer.unobserve(entry.target);
        }
      });
    }, { threshold: 0.2 });

    fadeEls.forEach(el => observer.observe(el));
  } else {
    fadeEls.forEach(el => el.classList.add("is_show"));
  }

});
