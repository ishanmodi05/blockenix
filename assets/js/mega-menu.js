// Keeps an open mega menu panel inside the screen.
document.addEventListener("DOMContentLoaded", function () {
  document.querySelectorAll(".menu > li").forEach(function (item) {
    const panel = item.querySelector(".mega-menu");

    if (!panel) {
      return;
    }

    function keepOnScreen() {
      panel.style.marginLeft = "";

      if (getComputedStyle(panel).position !== "absolute") {
        return;
      }

      const box = panel.getBoundingClientRect();
      const screenWidth = document.documentElement.clientWidth;
      const past = box.right + 16 - screenWidth;

      if (past > 0) {
        panel.style.marginLeft = -Math.min(past, box.left - 16) + "px";
      }
    }

    item.addEventListener("mouseenter", keepOnScreen);
    item.addEventListener("focusin", keepOnScreen);
  });
});

// Opens and closes the menu on small screens.
document.addEventListener("DOMContentLoaded", function () {
  const menuToggle = document.getElementById("mobile-menu-toggle");
  const navigation = document.getElementById("primary-navigation");

  if (!menuToggle || !navigation) {
    return;
  }

  menuToggle.addEventListener("click", function () {
    const open = navigation.classList.toggle("active");

    menuToggle.classList.toggle("active", open);
    menuToggle.setAttribute("aria-expanded", open);
    menuToggle.textContent = open ? "✖" : "☰";
  });
});
