const toggle = document.getElementById("theme-toggle");

if (toggle) {
  // Load saved theme
  const savedTheme = localStorage.getItem("theme");

  if (savedTheme === "dark") {
    document.body.classList.add("dark");
    toggle.classList.add("active");
  }

  // Toggle theme
  toggle.addEventListener("click", () => {
    const isDark = document.body.classList.toggle("dark");

    // Toggle switch animation
    toggle.classList.toggle("active", isDark);

    // Save theme
    localStorage.setItem("theme", isDark ? "dark" : "light");
  });
}
