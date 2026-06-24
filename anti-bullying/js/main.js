/* ===== Navbar Toggle (Mobile) ===== */
const hamburger = document.getElementById('hamburger');
const navMenu = document.getElementById('navMenu');

if (hamburger && navMenu) {
  hamburger.addEventListener('click', function () {
    hamburger.classList.toggle('active');
    navMenu.classList.toggle('active');
  });

  document.querySelectorAll('.nav-link').forEach(function (link) {
    link.addEventListener('click', function () {
      hamburger.classList.remove('active');
      navMenu.classList.remove('active');
    });
  });
}

/* ===== Navbar Scroll Effect ===== */
var navbar = document.getElementById('navbar');

window.addEventListener('scroll', function () {
  if (window.scrollY > 50) {
    navbar.classList.add('scrolled');
  } else {
    navbar.classList.remove('scrolled');
  }
});

/* ===== Fade-in on Scroll ===== */
function handleFadeIn() {
  var elements = document.querySelectorAll('.fade-in');
  elements.forEach(function (el) {
    var rect = el.getBoundingClientRect();
    var windowHeight = window.innerHeight || document.documentElement.clientHeight;
    if (rect.top <= windowHeight - 80) {
      el.classList.add('visible');
    }
  });
}

window.addEventListener('scroll', handleFadeIn);
window.addEventListener('load', handleFadeIn);

/* ===== FAQ Toggle ===== */
function toggleFaq(element) {
  var item = element.parentElement;
  var isActive = item.classList.contains('active');

  document.querySelectorAll('.faq-item').forEach(function (faq) {
    faq.classList.remove('active');
  });

  if (!isActive) {
    item.classList.add('active');
  }
}

/* ===== Contact Form Handler ===== */
function handleContactSubmit(event) {
  event.preventDefault();

  var nama = document.getElementById('nama').value;
  var email = document.getElementById('email').value;
  var subjek = document.getElementById('subjek').value;
  var pesan = document.getElementById('pesan').value;

  if (!nama || !email || !subjek || !pesan) {
    alert('Mohon lengkapi semua field.');
    return;
  }

  alert('Terima kasih, ' + nama + '! Pesan kamu telah terkirim. Kami akan membalas melalui email ' + email + ' dalam waktu 24 jam.');

  document.getElementById('contactForm').reset();
}

/* ===== Smooth scroll for anchor links ===== */
document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
  anchor.addEventListener('click', function (e) {
    var targetId = this.getAttribute('href');
    if (targetId === '#') return;
    var target = document.querySelector(targetId);
    if (target) {
      e.preventDefault();
      target.scrollIntoView({ behavior: 'smooth' });
    }
  });
});
