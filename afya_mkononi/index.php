<?php session_start(); ?>
<!DOCTYPE html>
<html lang="sw">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Afya Mkononi</title>
<link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700&display=swap" rel="stylesheet">
<style>
/* Reset & Fonts */
* {margin:0; padding:0; box-sizing:border-box;}
body {font-family:'Roboto',sans-serif; line-height:1.6; color:#333; background:#f9f9f9;}
a {text-decoration:none; color:inherit;}
ul {list-style:none;}

/* Navbar */
.navbar {
  display:flex; justify-content:space-between; align-items:center;
  padding:15px 50px; background:#00796b; color:white; position:sticky; top:0; z-index:1000;
}
.navbar .logo { font-size:24px; font-weight:700; letter-spacing:1px; }
.navbar .nav-links { display:flex; }
.navbar .nav-links li { margin-left:25px; }
.navbar .nav-links li a { color:white; font-weight:500; transition:0.3s; }
.navbar .nav-links li a:hover { color:#ffcc00; }

/* Hamburger button */
.hamburger {
  display:none;
  flex-direction:column;
  cursor:pointer;
  gap:5px;
}
.hamburger span {
  width:25px; height:3px;
  background:white; border-radius:3px;
  transition:all 0.3s;
}

/* Mobile menu hidden by default */
.nav-links {
  transition:max-height 0.3s ease-out;
}
.nav-links.mobile-hidden {
  display:none;
  flex-direction:column;
  width:100%;
  background:#00796b;
  padding:10px 0;
}
.nav-links.mobile-hidden li {
  margin:10px 0;
  text-align:center;
}

/* Hero Section */
.hero {
  display:flex; align-items:center; justify-content:center;
  background:url('images/1.jpg') center/cover no-repeat;
  height:65vh; position:relative;
  color:white; text-align:center;
}
.hero::after {
  content:""; position:absolute; top:0; left:0; width:100%; height:100%;
  background: rgba(0,0,0,0.35);
}
.hero-content { position:relative; z-index:1; padding:0 15px; }
.hero-content h1 { font-size:48px; font-weight:700; margin-bottom:15px; }
.hero-content p { font-size:20px; }

/* Top Services */
.top-services-nav {
  display:flex; justify-content:center; flex-wrap:wrap;
  gap:15px; padding:20px 10px; background:#e0f2f1;
}
.top-services-nav a {
  font-size:16px; font-weight:500; padding:12px 25px;
  border-radius:10px; background:#00796b; color:white;
  transition: all 0.3s ease;
}
.top-services-nav a:hover {
  background:#004d40; transform: translateY(-3px) scale(1.05);
  box-shadow:0 6px 15px rgba(0,0,0,0.2);
}

/* Services Section */
.services-grid {
  display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr));
  gap:25px; padding:50px 20px; max-width:1200px; margin:0 auto;
}
.service-card {
  background:white; padding:25px; border-radius:15px;
  box-shadow:0 5px 20px rgba(0,0,0,0.08); text-align:center;
  transition:0.3s transform,0.3s box-shadow;
}
.service-card:hover {
  transform:translateY(-8px) scale(1.03);
  box-shadow:0 10px 25px rgba(0,0,0,0.15);
}
.service-card img { width:60px; height:60px; margin-bottom:15px; }

/* Gallery */
#gallery { padding:50px 20px; background:#f1f1f1; max-width:1200px; margin:0 auto; }
#gallery h2 { text-align:center; font-size:32px; margin-bottom:40px; }
.gallery-grid { display:grid; grid-template-columns:repeat(auto-fit,minmax(220px,1fr)); gap:25px; }
.gallery-card { border-radius:15px; overflow:hidden; transition:0.3s; }
.gallery-card img { width:100%; height:200px; object-fit:cover; }
.gallery-card:hover img { transform:scale(1.05); }

/* Contact */
#contact { padding:50px 20px; text-align:center; background:#e0f2f1; }
#contact a { color:#00796b; font-weight:600; }
#contact a:hover { color:#004d40; }

/* Footer */
footer { padding:25px; text-align:center; background:#00796b; color:white; }

/* Responsive Breakpoints */

/* Tablets */
@media(max-width:1024px){
  .hero-content h1 { font-size:36px; }
  .hero-content p { font-size:18px; }
  .navbar { padding:15px 20px; }
}

/* Mobile Landscape & Small Tablets */
@media(max-width:768px){
  .hamburger { display:flex; }
  .navbar { flex-direction:row; justify-content:space-between; align-items:center; }
  .nav-links { display:none; }
  .nav-links.mobile-active { display:flex; flex-direction:column; width:100%; }
  .hero { height:50vh; }
  .hero-content h1 { font-size:28px; }
  .hero-content p { font-size:16px; }
  .top-services-nav { flex-direction:column; }
  .service-card img { width:50px; height:50px; }
}

/* Small Phones */
@media(max-width:480px){
  .hero-content h1 { font-size:22px; }
  .hero-content p { font-size:14px; }
  .top-services-nav a { font-size:14px; padding:10px 18px; }
  #gallery h2 { font-size:24px; }
  .service-card { padding:15px; }
}
</style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar">
  <div class="logo">Afya Mkononi</div>
  <div class="hamburger" id="hamburger">
    <span></span>
    <span></span>
    <span></span>
  </div>
  <ul class="nav-links" id="nav-links">
    <li><a href="#services">Huduma</a></li>
    <li><a href="#gallery">Picha</a></li>
    <li><a href="#contact">Mawasiliano</a></li>
    <li><a href="login.php">Ingia</a></li>
  </ul>
</nav>

<!-- Top Services -->
<div class="top-services-nav">
  <a href="#doctor">Ushauri wa Daktari</a>
  <a href="book_appointment.php">Booking ya Miadi</a>
  <a href="#tests">Majibu ya Vipimo</a>
</div>

<!-- Hero -->
<section class="hero">
  <div class="hero-content">
    <h1>Karibu Afya Mkononi</h1>
    <p>Huduma za afya popote ulipo</p>
  </div>
</section>

<!-- Services -->
<section id="services">
  <div class="services-grid">
    <div class="service-card" id="doctor"><img src="images/11.jpg" alt=""><p>Ushauri wa Daktari</p></div>
    <div class="service-card" id="booking"><img src="images/9.jpg" alt=""><p>Booking ya Miadi</p></div>
    <div class="service-card" id="tests"><img src="images/5.jpg" alt=""><p>Majibu ya Vipimo</p></div>
    <div class="service-card" id="emergency"><img src="images/6.jpg" alt=""><p>Huduma ya Dharura</p></div>
  </div>
</section>

<!-- Gallery -->
<section id="gallery">
  <h2>Picha za Huduma ya Afya</h2>
  <div class="gallery-grid">
    <div class="gallery-card"><img src="images/8.jpg" alt="Kliniki ya Mtandaoni"></div>
    <div class="gallery-card"><img src="images/4.jpg" alt="Daktari na Mgonjwa"></div>
    <div class="gallery-card"><img src="images/6.jpg" alt="Timu ya Afya"></div>
    <div class="gallery-card"><img src="images/5.jpg" alt="Huduma ya Simu"></div>
  </div>
</section>

<!-- Contact -->
<section id="contact">
  <h2>Mawasiliano</h2>
  <p>Wasiliana nasi kupitia <a href="mailto:info@afyamhkononi.com">info@afyamhkononi.com</a> au piga simu: +255 785752144</p>
</section>

<!-- Footer -->
<footer>
  <p>&copy; 2025 Afya Mkononi. Haki zote zimehifadhiwa.</p>
</footer>

<script>
/* Hamburger toggle */
const hamburger = document.getElementById('hamburger');
const navLinks = document.getElementById('nav-links');

hamburger.addEventListener('click', () => {
  navLinks.classList.toggle('mobile-active');
});
</script>

</body>
</html>
