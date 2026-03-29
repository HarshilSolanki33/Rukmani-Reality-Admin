// Number counter animation for stat cards
const statValues = document.querySelectorAll(".stat-value");

statValues.forEach((el) => {
  const target = parseFloat(el.dataset.value || "0");
  const prefix = el.dataset.prefix || "";
  let current = 0;
  const duration = 1200;
  const start = performance.now();

  function animate(now) {
    const progress = Math.min((now - start) / duration, 1);
    const eased = 1 - Math.pow(1 - progress, 3); // easeOutCubic
    const value = (target * eased).toFixed(target % 1 !== 0 ? 1 : 0);
    el.textContent = prefix + value;

    if (progress < 1) requestAnimationFrame(animate);
  }

  requestAnimationFrame(animate);
});

// Active nav link + fake section switch
const navLinks = document.querySelectorAll(".nav-link[data-section]");

navLinks.forEach((btn) => {
  btn.addEventListener("click", () => {
    navLinks.forEach((b) => b.classList.remove("active"));
    btn.classList.add("active");

    const section = btn.dataset.section;
    const title = document.querySelector(".page-title h1");
    if (title && section) {
      title.textContent = section[0].toUpperCase() + section.slice(1);
    }
  });
});

// Tabs animation for Project Performance card
const tabs = document.querySelectorAll(".chip-tab");
const performanceCard = document.querySelector("#performance-card .chart-placeholder");

tabs.forEach((tab) => {
  tab.addEventListener("click", () => {
    tabs.forEach((t) => t.classList.remove("active"));
    tab.classList.add("active");

    if (performanceCard) {
      performanceCard.style.transform = "scale(0.97)";
      performanceCard.style.opacity = "0.4";
      setTimeout(() => {
        performanceCard.style.transform = "scale(1)";
        performanceCard.style.opacity = "1";
      }, 160);
    }
  });
});




