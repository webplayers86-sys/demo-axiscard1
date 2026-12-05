document.addEventListener("DOMContentLoaded", () => {
  if (
    document.querySelector(".rewardSwiper") &&
    typeof Swiper !== "undefined"
  ) {
    new Swiper(".rewardSwiper", {
      loop: true,
      autoplay: { delay: 4200, disableOnInteraction: false },
      speed: 650,
      pagination: { el: ".swiper-pagination", clickable: true },
    });
  }
  document.querySelectorAll("#mainNav .nav-link").forEach((link) =>
    link.addEventListener("click", () => {
      const nav = document.getElementById("mainNav");
      if (nav && nav.classList.contains("show") && window.bootstrap)
        bootstrap.Collapse.getOrCreateInstance(nav).hide();
    }),
  );
  const back = document.getElementById("backTop");
  const toggleBack = () => {
    if (back) back.classList.toggle("visible", window.scrollY > 450);
  };
  window.addEventListener("scroll", toggleBack, { passive: true });
  toggleBack();
  if (back)
    back.addEventListener("click", () =>
      window.scrollTo({ top: 0, behavior: "smooth" }),
    );
  document.querySelectorAll('[data-safe-action="pin"]').forEach((el) =>
    el.addEventListener("click", (e) => {
      e.preventDefault();
      alert(
        "For actual PIN services, use your bank’s official channels.",
      );
    }),
  );
});
