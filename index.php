<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>inex</title>

  <!-- Bootstrap 5 -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <!-- Font Awesome -->
  <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
  <!-- Google Fonts -->
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">

  <style>
    body {
      font-family: 'Poppins', sans-serif;
      background: #fff;
      color: #212121;
      scroll-behavior: smooth;
    }

    /* Navbar */
    .navbar {
      background: #fff !important;
      padding: 10px 0;
    }
    .navbar-brand img {
      height: 40px
      width: auto;
    }
    .nav-link {
      color: #212121 !important;
      margin-left: 15px;
      font-weight: 600;
      transition: color 0.3s ease;
    }
    .nav-link:hover {
      color: #d32f2f !important;
    }

    /* Hero */
    .hero {
      background: url('images/ngenge.png') center/cover no-repeat;
      height: 70vh;
      position: relative;
      display: flex;
      align-items: center;
      justify-content: center;
    }
    .hero::before {
      content: "";
      position: absolute;
      top: 0; left: 0; right: 0; bottom: 0;
      background: rgba(0,0,0,0.6);
    }
    .hero-content {
      position: relative;
      text-align: center;
      color: #fff;
    }
    .hero-content h1 {
      font-size: 1.2rem;
      max-width: 800px;
      margin: auto;
      font-weight: 500;
    }


    /* Subject */
        /* Animation keyframes */
      @keyframes fadeUp {
        0% {
        opacity: 0;
        transform: translateY(30px);
      }
      100% {
        opacity: 1;
        transform: translateY(0);
      }
    }

    /* Apply animation to subject elements */
    .subject {
      opacity: 0; /* Start hidden */
      animation: fadeUp 0.8s ease forwards;
    }

    /* Stagger effect (optional, if you have multiple subjects in a row) */
    .subject:nth-child(1) {
      animation-delay: 0.2s;
    }
    .subject:nth-child(2) {
      animation-delay: 0.4s;
    }
    .subject:nth-child(3) {
      animation-delay: 0.6s;
    }
    /* Add more if you have more subjects */

    /* Hover effect */
    .subject:hover {
      transform: scale(1.05);
      transition: transform 0.3s ease;
    }

    /* Details Section */
    .details {
      background: #ffffffff;
      color: #000000ff;
      padding: 60px 0;
    }
    .details h2 {
      color: #ffc107;
      margin-bottom: 6px;
      font-weight: 700;
      font-size: 42px;
    }
    .details-cards {
      display: grid;
      grid-template-columns: repeat(auto-fit, minmax(180px, 1fr));
      gap: 20px;
      margin-top: 30px;
    }
    .detail-card {
      background: #d32f2f;
      color: #fff;
      text-align: center;
      border-radius: 10px;
      padding: 25px 15px;
      transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .detail-card:hover {
      transform: translateY(-6px);
      box-shadow: 0 8px 18px rgba(0, 0, 0, 0.25);
    }
    .detail-card i {
      font-size: 2rem;
      margin-bottom: 10px;
    }
    .detail-card h5 {
      font-weight: 600;
      margin: 0;
    }
    .detail-card a {
    color: #fff;              /* make link text white */
    text-decoration: none;    /* remove underline */
    display: block;           /* make the link cover the whole card */
    }

    .detail-card a:hover {
    color: #ffc107;           /* optional: yellow on hover */
    }   


    /* Contact Section */
    .contact {
      padding: 60px 0;
      background: #ffffffff;
    }
    .contact h2 {
      color: #ffc107;
      font-weight: 600;
      font-size: 33px;
    }
    .contact .info-box {
      background: #fff;
      border-radius: 10px;
      padding: 25px;
      box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    }
    .contact .info-box p {
      margin: 0;
    }
    .contact .icon-box {
      display: flex;
      align-items: center;
      margin-top: 15px;
    }
    .contact .icon-box i {
      font-size: 1.5rem;
      color: #d32f2f;
      margin-right: 10px;
    }

    /* Footer */
    footer {
      background: #212121;
      color: #fff;
      padding: 20px 0;
    }
    footer a {
      color: #fff;
      margin-left: 15px;
      transition: color 0.3s;
    }
    footer a:hover {
      color: #ffc107;
    }
  </style>
</head>
<body>

<!-- Navbar -->
<nav class="navbar navbar-expand-lg shadow-sm">
  <div class="container subject">
    <a class="navbar-brand" href="index.php">
      <img src="images/i-nexphil - Copy.png" alt="i-NEX Logo" style="height:50px; width:auto;">
    </a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarNav">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link active" href="index.php">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="product.html">Products</a></li>
        <li class="nav-item"><a class="nav-link" href="reach.html">Branch</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
        <li class="nav-item"><a class="nav-link" href="distributors.html">Distributors</a></li>
        <li class="nav-item"><a class="nav-link" href="events.html">Events</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<header class="hero">
  <div class="hero-content subject">
    <h1>i-NEX Philippine Corporation is a registered corporation duly organized and engaged in the business of importation and distributions of i-NEX medical, laboratory consumable products and medical devices.</h1>
  </div>
</header>

<!-- Details Section -->
<section class="details text-center">
  <div class="container subject">
    <h2>DETAILS</h2>
    <p>Your Partner Providing Quality Medical & Laboratory Needs!</p>
    <div class="details-cards">
      <div class="detail-card">
        <a href="about.html">
         <i class="fas fa-info-circle"></i>
          <h5>ABOUT</h5>
       </a>
      </div>

      <div class="detail-card">
        <a href="mission.html">
        <i class="fas fa-bullseye"></i>
        <h5>MISSION</h5>
        </a>
      </div>
      <div class="detail-card">
        <a href="vision.html">
        <i class="fas fa-eye"></i>
        <h5>VISION</h5>
        </a>
      </div>
      <div class="detail-card">
        <a href="reach.html">
        <i class="fas fa-handshake"></i>
        <h5>REACH</h5>
        </a>
      </div>
    </div>
  </div>
</section>

<!-- Contact Section -->
<section class="contact" id="contact">
  <div class="container subject">
    <div class="row g-4 align-items-center">
      <div class="col-md-6">
        <h2>Let’s Get in Touch</h2>
        <p>Give us a call or send us an email and we will get back to you as soon as possible!</p>
      </div>
      <div class="col-md-6">
        <div class="info-box">
          <p><strong>3rd Floor Unit 302</strong><br>Oakridge IT Business Center 1<br>880 A.S. Fortuna St. Banilad Mandaue City Cebu 6014</p>
          <div class="icon-box"><a href="https://www.viber.com/en/"><i class="fab fa-viber"></i></a><span>0917 890 2728</span></div>
          <div class="icon-box"><a href="https://www.gmail.com"><i class="fas fa-envelope"></i></a><span>eard23.inexph@gmail.com</span></div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Footer -->
<footer class="text-center">
  <div class="container subject">
    <p>&copy; 2025 i-NEX Philippines Corporation</p>
    <a href="https://www.gmail.com" target="_blank"><i class="fas fa-envelope"></i></a>
    <a href="https://www.viber.com/en/" target="_blank"><i class="fab fa-viber"></i></a>
  </div>
</footer>

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
