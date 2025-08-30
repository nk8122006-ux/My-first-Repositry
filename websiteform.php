
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>NGO Foundation</title>
  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons/font/bootstrap-icons.css" rel="stylesheet">
  <style>
    body {font-family: Arial, sans-serif;}
    .navbar {background: #0d6efd;}
    .navbar .nav-link {color:white !important; font-weight:500;}
    .navbar .nav-link:hover {color:#ffc107 !important;}
    .hero {
      background: linear-gradient(rgba(0,0,0,0.5),rgba(0,0,0,0.5)),
                  url('https://source.unsplash.com/1600x700/?charity,children') center/cover;
      color: white;
      height: 90vh;
      display:flex;
      justify-content:center;
      align-items:center;
      text-align:center;
    }
    .hero h1 {font-size:3.5rem; font-weight:700;}
    .service-card, .about-card {
      transition: all 0.3s ease;
      border-radius:15px;
      overflow:hidden;
    }
    .service-card:hover, .about-card:hover {transform:translateY(-8px); box-shadow:0px 4px 15px rgba(0,0,0,0.2);}
    .service-card img, .about-card img {width:100%; height:200px; object-fit:cover;}
    footer {background:#212529; color:white; padding:30px 0;}
    footer a {color:#ffc107; margin:0 10px; font-size:1.2rem;}
    .likes {font-size:1.8rem; font-weight:600; color:#dc3545;}


<style>
    body {
      margin: 0;
      font-family: Arial, sans-serif;
      background: #FFD43B;
    }
    .form-container {
      max-width: 600px;
      background: #000;
      margin: 40px auto;
      padding: 30px;
      border-radius: 12px;
      color: #fff;
    }
    .form-container h1 {
      text-align: center;
      margin-bottom: 20px;
    }
    label {
      display: block;
      margin-bottom: 5px;
      font-weight: bold;
    }
    input {
      width: 100%;
      padding: 10px;
      margin-bottom: 15px;
      border: none;
      border-radius: 6px;
      background: #555;
      color: #fff;
    }
    input::placeholder {
      color: #ccc;
    }
    .row {
      display: flex;
      gap: 10px;
    }
    .row input {
      flex: 1;
    }
    .submit-btn {
      display: block;
      width: 100%;
      background: #ff3c00;
      color: #fff;
      border: none;
      border-radius: 20px;
      padding: 12px;
      font-size: 16px;
      cursor: pointer;
    }
    .submit-btn:hover {
      background: #e03200;
    }
  </style>




  


<!-- Navbar -->
<nav class="navbar navbar-expand-lg navbar-dark sticky-top">
  <div class="container">
    <a class="navbar-brand fw-bold" href="#">NGO Foundation</a>
    <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#menu">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="menu">
      <ul class="navbar-nav ms-auto">
        <li class="nav-item"><a class="nav-link" href="#hero">Home</a></li>
        <li class="nav-item"><a class="nav-link" href="#about">About</a></li>
        <li class="nav-item"><a class="nav-link" href="#services">Services</a></li>
        <li class="nav-item"><a class="nav-link" href="#donate">Donate</a></li>
        <li class="nav-item"><a class="nav-link" href="#contact">Contact</a></li>
      </ul>
    </div>
  </div>
</nav>

<!-- Hero -->
<section id="hero" class="hero">
  <div>
    <h1>Be the Change, Support the Needy</h1>
    <p class="lead">Together we can build a better future.</p>
    <a href="#donate" class="btn btn-warning btn-lg">Donate Now</a>
  </div>
</section>

<!-- About -->
<section id="about" class="py-5 text-center">
  <div class="container">
    <h2 class="mb-4">About Us</h2>
    <p class="lead">Meet our dedicated team and learn about our mission.</p>
    <div class="row mt-4">
      <div class="col-md-4 mb-4">
        <div class="card about-card">
          <img src="https://source.unsplash.com/400x300/?volunteer" alt="Team">
          <div class="p-3">
            <h5>Our Mission</h5>
            <p>We work towards providing education, food, and shelter to underprivileged families.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card about-card">
          <img src="https://source.unsplash.com/400x300/?doctor,nurse" alt="Healthcare">
          <div class="p-3">
            <h5>Healthcare</h5>
            <p>Organizing medical camps and spreading health awareness in rural areas.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card about-card">
          <img src="https://source.unsplash.com/400x300/?teacher,classroom" alt="Education">
          <div class="p-3">
            <h5>Education</h5>
            <p>Our volunteers provide free education to children and adults in need.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Services -->
<section id="services" class="py-5 bg-light text-center">
  <div class="container">
    <h2 class="mb-4">Our Services</h2>
    <div class="row">
      <div class="col-md-4 mb-4">
        <div class="card service-card">
          <img src="education.png" alt="Education">
          <div class="p-3">
            <h4>Education</h4>
            <p>Providing free study materials and classes for children.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card service-card">
          <img src="helthcare.png" alt="Healthcare">
          <div class="p-3">
            <h4>Healthcare</h4>
            <p>Medical camps, health check-ups, and awareness drives.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card service-card">
          <img src="food2.png" alt="Food Distribution">
          <div class="p-3">
            <h4>Food Distribution</h4>
            <p>Supplying meals and nutrition to poor families and children.</p>
          </div>
        </div>
      </div>
      <!-- Extra Service Cards -->
      <div class="col-md-4 mb-4">
        <div class="card service-card">
          <img src="women-empowerment.jpg" alt="Women Empowerment">
          <div class="p-3">
            <h4>Women Empowerment</h4>
            <p>Training and skill development programs for women.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card service-card">
          <img src="ngo5.png" alt="Environment">
          <div class="p-3">
            <h4>Environment Care</h4>
            <p>Tree plantation and cleanliness drives for a better tomorrow.</p>
          </div>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="card service-card">
          <img src="https://source.unsplash.com/400x300/?community" alt="Community Support">
          <div class="p-3">
            <h4>Community Support</h4>
            <p>Helping families in crisis with basic needs and guidance.</p>
          </div>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Donate -->
<section id="donate" class="py-5 text-center">
  <div class="container">
    <h2>Donate Now</h2>
    <p>Your small help can create a big change.</p>
    <img src="https://api.qrserver.com/v1/create-qr-code/?size=200x200&data=upi://pay?pa=your-upi-id@upi" alt="QR Code" class="mb-3">
    <form class="row g-3 justify-content-center">
      <div class="col-md-4"><input type="text" class="form-control" placeholder="Full Name" required></div>
      <div class="col-md-4"><input type="email" class="form-control" placeholder="Email" required></div>
      <div class="col-md-4"><input type="text" class="form-control" placeholder="Address" required></div>
      <div class="col-md-4"><input type="number" class="form-control" placeholder="Amount (₹)" required></div>
      <div class="col-12"><button class="btn btn-primary btn-lg">Submit</button></div>
    </form>
  </div>
</section>

<!-- Likes -->
<section class="py-5 bg-light text-center">
  <h2>Our Supporters</h2>
  <p class="likes"><span id="likeCount">1000</span> People liked ❤</p>
  <button class="btn btn-success" onclick="addLike()">Like 👍</button>
</section>
    <!-- contact us  -->

      <div class="form-container" id="contact_Us">
        <h1>Request a free trial</h1>
        <form action="websiteformcode1.php" method="post">

          <!-- Name -->
          <label for="fname">Name:</label>
          <div class="row">
            <input type="text" name="fname" placeholder="First">
            <input type="text" name="lname" placeholder="Last">
          </div>

          <!-- Email -->
          <label for="email">Email:</label>
          <input type="email" name="Email" placeholder="you@example.com">

          <!-- Company Name -->
          <label for="company">Company Name:</label>
          <input type="text" name="company" placeholder="Company name">

          <!-- Company Address -->
          <label for="address1">Company Address:</label>
          <input type="text" name="caddress1" placeholder="Street Address">
          <input type="text" name="caddress2" placeholder="Address Line 2">

          <div class="row">
            <input type="text" name="city" placeholder="City">
            <input type="text" name="state" placeholder="State/Region/Province">
          </div>
          <div class="row">
            <input type="text" name="zip" placeholder="Postal/Zip Code">
            <input type="text" name="country" placeholder="Country">
          </div>

          <!-- Submit -->
          <button class="submit-btn" name="btn" type="submit">submit</button>
        </form>
      </div>














      <!-- Footer -->
      <footer>
        <div class="container">
          <div class="row">
            <div class="col-md-3">
              <h5>Digi Coders</h5>
              <p>Check out this great theme... <br> <a href="#">http://example.com</a></p>
            </div>
            <div class="col-md-3">
              <h5>Newsletter</h5>
              <form>
                <input type="email" class="form-control mb-2" placeholder="Your Email Address">
                <button class="btn btn-primary w-100">Sign Up</button>
              </form>
            </div>
            <div class="col-md-3">
              <h5>Recent Projects</h5>
              <ul class="list-unstyled">
                <li>Business Card Design</li>
                <li>Website Redesign</li>
                <li>Mobile App UI</li>
              </ul>
            </div>
            <div class="col-md-3">
              <h5>Contact</h5>
              <p>📞 1-800-000-000</p>
              <p>📧 info@example.com</p>
              <p>🏢 Your Address Here</p>
            </div>
          </div>
        </div>
      </footer>

      <!-- Bootstrap JS -->
      <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
      <!-- Bootstrap Icons -->


      <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css">
    </div>
</body>



</html>