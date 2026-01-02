<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Makeup Beauty by Caca</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">

  <style>
    .bd-placeholder-img {
      font-size: 1.125rem;
      text-anchor: middle;
      user-select: none;
    }

    .product-img {
      width: 160px;
      height:160px;
      object-fit: cover;
      border-radius: 50%;
    }

    .featurette-image {
      border-radius: 10px;
      object-fit: cover;
    }
  </style>

  <link href="{{ asset('assets/dist/css/carousel.css') }}" rel="stylesheet">
</head>
<body>

<header>
  <nav class="navbar navbar-expand-md navbar-dark fixed-top bg-dark">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">Caca's Beauty</a>
      <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarCollapse">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse" id="navbarCollapse">
        <ul class="navbar-nav me-auto">
          <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Products</a></li>
          <li class="nav-item"><a class="nav-link" href="#">Tutorial</a></li>
        </ul>
        <form class="d-flex">
          <button class="btn btn-outline-success">Login</button>
        </form>
      </div>
    </div>
  </nav>
</header>

<main>

<!-- ================= BANNER CAROUSEL ================= -->
<div id="myCarousel" class="carousel slide" data-bs-ride="carousel">
  <div class="carousel-indicators">
    <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="0" class="active"></button>
    <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="1"></button>
    <button type="button" data-bs-target="#myCarousel" data-bs-slide-to="2"></button>
  </div>

  <div class="carousel-inner">
    <div class="carousel-item active">
      <img src="https://images.unsplash.com/photo-1512496015851-a90fb38ba796?auto=format&fit=crop&w=1600&q=80"
           class="d-block w-100" style="height:550px;object-fit:cover;">
      <div class="carousel-caption text-start">
        <h1>Natural Beauty Glow</h1>
        <p>Makeup natural yang bikin wajahmu terlihat fresh setiap hari.</p>
        <p><a class="btn btn-lg btn-primary" href="#">Explore Looks</a></p>
      </div>
    </div>

    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1500835556837-99ac94a94552?auto=format&fit=crop&w=1600&q=80"
           class="d-block w-100" style="height:550px;object-fit:cover;">
      <div class="carousel-caption">
        <h1>Premium Makeup Collection</h1>
        <p>Koleksi lipstick, foundation, eyeshadow terbaru.</p>
        <p><a class="btn btn-lg btn-primary" href="#">Shop Now</a></p>
      </div>
    </div>

    <div class="carousel-item">
      <img src="https://images.unsplash.com/photo-1526045431048-e5fd21102141?auto=format&fit=crop&w=1600&q=80"
           class="d-block w-100" style="height:550px;object-fit:cover;">
      <div class="carousel-caption text-end">
        <h1>Perfect For Every Occasion</h1>
        <p>Temukan style makeup yang cocok untuk eventmu.</p>
        <p><a class="btn btn-lg btn-primary" href="#">See Styles</a></p>
      </div>
    </div>
  </div>
</div>


<!-- ================= PRODUCT SECTION ================= -->
<div class="container marketing mt-5">
  <h2 class="text-center mb-4">✨ Best Makeup Products ✨</h2>

  <div class="row">
    @foreach ($products as $product)
      <div class="col-lg-4 text-center mb-4">
        <img src="{{ 'http://localhost:8000/storage/' . $product['image'] }}"
             class="product-img mb-3"
             alt="{{ $product['name'] }}">

        <h4>{{ $product['name'] }}</h4>
        <p>{{ $product['description'] }}</p>

        <p><a class="btn btn-secondary" href="#">View details »</a></p>
      </div>
    @endforeach
  </div>
</div>


<!-- ================= FEATURETTES (MAKEUP THEMES) ================= -->

<hr class="featurette-divider">

<div class="container">
  <div class="row featurette">
    <div class="col-md-7">
      <h2 class="featurette-heading">Soft Glam Look  
        <span class="text-muted">Elegan & tetap natural.</span>
      </h2>
      <p class="lead">Look ini cocok untuk acara formal, wisuda, atau dinner date. Fokus pada mata dengan soft brown eyeshadow & nude lips yang manis.</p>
    </div>
    <div class="col-md-5">
      <img src="https://images.unsplash.com/photo-1503342217505-b0a15ec3261c?auto=format&fit=crop&w=800&q=80"
           class="img-fluid featurette-image">
    </div>
  </div>

  <hr class="featurette-divider">

  <div class="row featurette">
    <div class="col-md-7 order-md-2">
      <h2 class="featurette-heading">Bold Red Lips  
        <span class="text-muted">Bikin kamu stand out!</span>
      </h2>
      <p class="lead">Style makeup dengan lipstick merah yang tegas membuat penampilan makin percaya diri dan glamor.</p>
    </div>
    <div class="col-md-5 order-md-1">
      <img src="https://images.unsplash.com/photo-1555529771-35a38ca4e5b3?auto=format&fit=crop&w=800&q=80"
           class="img-fluid featurette-image">
    </div>
  </div>

  <hr class="featurette-divider">

  <div class="row featurette">
    <div class="col-md-7">
      <h2 class="featurette-heading">Everyday Fresh Makeup  
        <span class="text-muted">Cocok untuk sehari-hari.</span>
      </h2>
      <p class="lead">Makeup ringan dengan tinted moisturizer, blush peach, dan glossy lips untuk tampilan fresh tanpa ribet.</p>
    </div>
    <div class="col-md-5">
      <img src="https://images.unsplash.com/photo-1487412947147-5cebf100ffc2?auto=format&fit=crop&w=800&q=80"
           class="img-fluid featurette-image">
    </div>
  </div>

  <hr class="featurette-divider">
</div>

<!-- ================= FOOTER ================= -->
<footer class="container mb-5">
  <p class="float-end"><a href="#">Back to top</a></p>
  <p>© 2025 Caca Beauty • <a href="#">Privacy</a> • <a href="#">Terms</a></p>
</footer>

</main>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
