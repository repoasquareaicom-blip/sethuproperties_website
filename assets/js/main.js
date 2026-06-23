let lastScrollY = 0; // Initialize a variable to store the previous scroll position

window.addEventListener("scroll", function () {
    const header = document.querySelector(".header");
    const currentScrollY = window.scrollY; // Get current scroll position

    // --- Part 1: Handle the "scrolled" class (background/shadow change) ---
    // This part remains similar to your original logic, but applies to the fixed header
    if (currentScrollY > 10) { // Add scrolled class after 10px scroll
        header.classList.add("scrolled");
    } else {
        header.classList.remove("scrolled");
    }

    // --- Part 2: Handle the "reveal on scroll up" behavior ---

    // Condition to hide the header when scrolling DOWN
    // - Check if currently scrolling down (currentScrollY > lastScrollY)
    // - Check if scrolled past a certain threshold (e.g., 200px or header height) to prevent
    //   it from hiding immediately when just slightly scrolling down from the top.
    if (currentScrollY > lastScrollY && currentScrollY > header.offsetHeight + 50) { // +50px buffer
        header.classList.add("header-hidden");
    }
    // Condition to show the header when scrolling UP or at the very top
    else if (currentScrollY < lastScrollY || currentScrollY <= 0) {
        header.classList.remove("header-hidden");
    }

    // Update last scroll position for the next scroll event
    lastScrollY = currentScrollY;
});


 let currentSlide = 0;
  const slides = document.querySelectorAll('.slide');
  const totalSlides = slides.length;

  function showSlide(index) {
    slides.forEach((slide, i) => {
      slide.classList.remove('active');
      if (i === index) slide.classList.add('active');
    });
  }

  function nextSlide() {
    currentSlide = (currentSlide + 1) % totalSlides;
    showSlide(currentSlide);
  }

  setInterval(nextSlide, 5000); // Change slide every 5 seconds

    const hamburger = document.getElementById("hamburger");
    const mobileMenu = document.getElementById("mobileMenu");

    hamburger.addEventListener("click", () => {
    const isActive = mobileMenu.classList.contains("active");

    if (isActive) {
        mobileMenu.classList.remove("active");
        hamburger.textContent = "☰";
        hamburger.classList.remove("rotated");
    } else {
        mobileMenu.classList.add("active");
        hamburger.textContent = "×";
        hamburger.classList.add("rotated");
    }
    });

    document.addEventListener("click", (e) => {
    if (!mobileMenu.contains(e.target) && !hamburger.contains(e.target)) {
        mobileMenu.classList.remove("active");
        hamburger.textContent = "☰";
        hamburger.classList.remove("rotated");
    }
    });

 const sections = document.querySelectorAll("section[id]");
const navLinks = document.querySelectorAll(".nav-links a");

function updateActiveLink() {
  let scrollPos = window.scrollY + 120; // Offset for navbar height

  sections.forEach(section => {
    const top = section.offsetTop;
    const height = section.offsetHeight;
    const id = section.getAttribute("id");

    if (scrollPos >= top && scrollPos < top + height) {
      navLinks.forEach(link => {
        link.classList.remove("active");
        if (link.getAttribute("href") === "#" + id) {
          link.classList.add("active");
        }
      });
    }
  });
}

window.addEventListener("scroll", updateActiveLink);

