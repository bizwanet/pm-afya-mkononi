// script.js

// Image Slider Logic
let currentSlide = 0;
const slides = document.querySelectorAll('.slider img');

function showSlide(index) {
  const totalSlides = slides.length;
  const offset = -index * 100;
  document.querySelector('.slider').style.transform = `translateX(${offset}vw)`;
}

function nextSlide() {
  currentSlide = (currentSlide + 1) % slides.length;
  showSlide(currentSlide);
}

setInterval(nextSlide, 4000); // Change slide every 4 seconds

// Form Validation (Optional, if needed)
const form = document.querySelector('form');
if (form) {
  form.addEventListener('submit', (e) => {
    const name = form.jina.value.trim();
    const email = form.barua.value.trim();
    const date = form.tarehe.value;
    const desc = form.maelezo.value.trim();

    if (!name || !email || !date || !desc) {
      alert('Tafadhali jaza fomu yote kikamilifu.');
      e.preventDefault();
    }
  });
}
