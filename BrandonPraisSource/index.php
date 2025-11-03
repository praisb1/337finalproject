<!-- The following are links I used on this page I really like how to carousel came out -->

<!-- https://www.geeksforgeeks.org/how-to-create-testimonial-slider-in-bootstrap/ -->
<!-- https://dev.to/ediomojose/carousel-how-to-create-a-testimonial-carousel-with-html-css-and-javascript-43j6?utm_source=chatgpt.com -->

<!DOCTYPE html>
<html lang="en">
<head>
  <title>Honda Shop</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
  <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
  <script src="https://cdnjs.cloudflare.com/ajax/libs/popper.js/1.16.0/umd/popper.min.js"></script>
  <script src="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
  <style>
    body { padding-bottom: 100px; margin: 0; }
    .hero-image { width: 100%; height: 75vh; object-fit: cover; object-position: center; display: block; }
    .card { margin-bottom: 20px; }
    h2 { text-align: center; margin-top: 20px; }
    h3 { text-align: center; margin-top: 20px; }
    footer { background-color: #f8f9fa; padding: 30px 0; margin-top: 40px; text-align: center; }
  </style>
</head>
<body>

<img src="home.jpg" alt="logo" class="hero-image">

<?php include 'navbar.php'; ?>

<div class="container">
  <section>
    <h2>About Us</h2>
    <h3>We’re a North Jersey-based online shop specializing in Honda performance parts. From street to track, 
      we supply high-quality components to help you build your dream Honda.</h3>
  </section>

  <section>
    <h2 class="mt-5">Featured Products</h2>
    <div class="row">
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Cold Air Intake</h5>
            <p class="card-text">Improve airflow and increase horsepower. Easy to install and track-ready.</p>
            <a href="intake.php" class="btn btn-primary">View Product</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">BC Racing Coilovers</h5>
            <p class="card-text">8k/7k spring rate ideal for street and weekend warriors alike.</p>
            <a href="suspention.php" class="btn btn-primary">View Product</a>
          </div>
        </div>
      </div>
      <div class="col-md-4">
        <div class="card">
          <div class="card-body">
            <h5 class="card-title">Cat-Back Exhaust</h5>
            <p class="card-text">Aggressive sound with dyno-proven gains. Stainless steel construction.</p>
            <a href="exhaust.php" class="btn btn-primary">View Product</a>
          </div>
        </div>
      </div>
    </div>
  </section>

  <section class="mt-5">
    <h2>What Our Customers Say</h2>
    <div id="testimonialCarousel" class="carousel slide" data-ride="carousel">
      <div class="carousel-inner text-center">
        <div class="carousel-item active">
          <blockquote class="blockquote">
            <p class="mb-0">"Best customer service ever! Got my parts in 2 days and everything fit perfectly."</p>
            <footer class="blockquote-footer">Jason M., Civic Si Owner</footer>
          </blockquote>
        </div>
        <div class="carousel-item">
          <blockquote class="blockquote">
            <p class="mb-0">"I’ve been building Hondas for 10 years and this shop is my new go-to."</p>
            <footer class="blockquote-footer">Amanda T., Integra Type R Enthusiast</footer>
          </blockquote>
        </div>
      </div>
      <a class="carousel-control-prev" href="#testimonialCarousel" role="button" data-slide="prev">
        <span class="carousel-control-prev-icon"></span>
      </a>
      <a class="carousel-control-next" href="#testimonialCarousel" role="button" data-slide="next">
        <span class="carousel-control-next-icon"></span>
      </a>
    </div>
  </section>

  <section class="mt-5">
    <h2>Stay in the Loop</h2>
    <form class="text-center">
      <div class="form-group">
        <label for="email">Sign up for our newsletter</label>
        <input type="email" class="form-control w-50 mx-auto" id="email" placeholder="Enter your email">
      </div>
      <button type="submit" class="btn btn-dark">Subscribe</button>
    </form>
  </section>
</div>

<footer>
  <p>&copy; <?php echo date("Y"); ?> Honda Shop - All rights reserved.</p>
</footer>

</body>
</html>
