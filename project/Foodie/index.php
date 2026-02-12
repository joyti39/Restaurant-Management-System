<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- 
    - primary meta tags
  -->
  <title>Foodie - Amazing & Delicious Food</title>
  <meta name="title" content="Grilli - Amazing & Delicious Food">
  <meta name="description" content="This is a Restaurant html template made by codewithsadee">

  <!-- 
    - favicon
  -->
  <link rel="shortcut icon" href="./favicon.svg" type="image/svg+xml">

  <!-- 
    - google font link
  -->
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:wght@400;700&family=Forum&display=swap" rel="stylesheet">

  <!-- 
    - custom css link
  -->
  <link rel="stylesheet" href="./assets/css/style.css">

  <!-- 
    - preload images
  -->
  <link rel="preload" as="image" href="./assets/images/hero-slider-1.jpg">
  <link rel="preload" as="image" href="./assets/images/hero-slider-2.jpg">
  <link rel="preload" as="image" href="./assets/images/hero-slider-3.jpg">

</head>

<body id="top">

  <!-- 
    - #PRELOADER
  -->

  <div class="preload" data-preaload>
    <div class="circle"></div>
    <p class="text">Foodie</p>
  </div>





  <!-- 
    - #TOP BAR
  -->

  <div class="topbar">
    <div class="container">

      <address class="topbar-item">
        <div class="icon">
          <ion-icon name="location-outline" aria-hidden="true"></ion-icon>
        </div>

        <span class="span">
          Restaurant,Jamal khan road 23,Chittagong
        </span>
      </address>

      <div class="separator"></div>

      <div class="topbar-item item-2">
        <div class="icon">
          <ion-icon name="time-outline" aria-hidden="true"></ion-icon>
        </div>

        <span class="span">Daily : 8.00 am to 10.00 pm</span>
      </div>

      <a href="tel:+11234567890" class="topbar-item link">

        <div class="icon">
          <ion-icon name="call-outline" aria-hidden="true"></ion-icon>
        </div>



        <span class="span">+88 0171345604</span>
      </a>

      <div class="separator"></div>

      <a href="mailto:booking@restaurant.com" class="topbar-item link">
        <div class="icon">
          <ion-icon name="mail-outline" aria-hidden="true"></ion-icon>
        </div>

        <span class="span">booking@restaurant.com</span>


       <!-- Cart Icon -->
<button id="cart-icon" class="cart-icon-btn">
  🛒 <span id="cart-count">0</span>
</button>

<!-- Cart Dropdown -->
<div id="cart-dropdown" class="cart-dropdown" style="display: none;">
  <h3>Your Cart</h3>
  <ul id="cart-list"></ul>
  <p id="total-bill" class="total-bill">Total: 0.00 Tk</p>
  <button id="checkout-btn" class="btn btn-primary">Checkout</button>
</div>


    </div>


  </div>

  <!-- 
    - #HEADER
  -->

  <header class="header" data-header>
    <div class="container">



      <nav class="navbar" data-navbar>

        <button class="close-btn" aria-label="close menu" data-nav-toggler>
          <ion-icon name="close-outline" aria-hidden="true"></ion-icon>
        </button>



        <ul class="navbar-list">

          <li class="navbar-item">
            <a href="#home" class="navbar-link hover-underline active">
              <div class="separator"></div>

              <span class="span">Home</span>
            </a>
          </li>

          <li class="navbar-item">
            <a href="#menu" class="navbar-link hover-underline">
              <div class="separator"></div>

              <span class="span">Menus</span>
            </a>
          </li>

          <li class="navbar-item">
            <a href="#about" class="navbar-link hover-underline">
              <div class="separator"></div>

              <span class="span">About Us</span>
            </a>
          </li>

          <li class="navbar-item">
            <a href="#our-chefs" class="navbar-link hover-underline">
              <div class="separator"></div>

              <span class="span">Our Chefs</span>
            </a>
          </li>

          <li class="navbar-item">
            <a href="#reservation" class="navbar-link hover-underline">
              <div class="separator"></div>
              <span class="span">Contact</span>
            </a>
          </li>
          <li class="navbar-item">
            <a href="user_login.php" class="navbar-link hover-underline">
              <div class="separator"></div>
              <span class="span">Login</span>
            </a>
          </li>

          <li class="navbar-item">
            <a href="user_signup.php" class="navbar-link hover-underline">
              <div class="separator"></div>

              <span class="span">signup</span>
            </a>
          </li>

        </ul>


        <div class="text-center">
          <p class="headline-1 navbar-title">Visit Us</p>

          <address class="body-4">
            Restaurant,Jamal khan road 23, <br>
            Chittagong,Bangladesh
          </address>

          <p class="body-4 navbar-text">Open: 9.30 am - 2.30pm</p>

          <a href="mailto:booking@foodie.com" class="body-4 sidebar-link">booking@foodie.com</a>

          <div class="separator"></div>

          <p class="contact-label">Booking Request</p>

          <a href="tel:+88-017-23456" class="body-1 contact-number hover-underline">
            +88-017-23456
          </a>
        </div>

      </nav>

      <!--<a href="#" class="btn btn-secondary">
        <span class="text text-1">Find A Table</span>

        <span class="text text-2" aria-hidden="true">Find A Table</span>
      </a> -->

      <button class="nav-open-btn" aria-label="open menu" data-nav-toggler>
        <span class="line line-1"></span>
        <span class="line line-2"></span>
        <span class="line line-3"></span>
      </button>

      <div class="overlay" data-nav-toggler data-overlay></div>

    </div>
  </header>





  <main>
    <article>

      <!-- 
        - #HERO
      -->

      <section class="hero text-center" aria-label="home" id="home">

        <ul class="hero-slider" data-hero-slider>

          <li class="slider-item active" data-hero-slider-item>

            <div class="slider-bg">
              <img src="./assets/images/hero-slider-1.jpg" width="1880" height="950" alt="" class="img-cover">
            </div>

            <p class="label-2 section-subtitle slider-reveal">Tradational & Hygine</p>

            <h1 class="display-1 hero-title slider-reveal">
              Welcome to <br>
              foodie
            </h1>

            <p class="body-2 hero-text slider-reveal">
              Come with family & feel the joy of mouthwatering food
            </p>

            <a href="#menu" class="btn btn-primary slider-reveal">
              <span class="text text-1">View Our Menu</span>

              <span class="text text-2" aria-hidden="true">View Our Menu</span>
            </a>

          </li>

          <li class="slider-item" data-hero-slider-item>

            <div class="slider-bg">
              <img src="./assets/images/hero-slider-2.jpg" width="1880" height="950" alt="" class="img-cover">
            </div>

            <p class="label-2 section-subtitle slider-reveal">delightful experience</p>

            <h1 class="display-1 hero-title slider-reveal">
              Flavors Inspired by <br>
              the Seasons
            </h1>

            <p class="body-2 hero-text slider-reveal">
              Come with family & feel the joy of mouthwatering food
            </p>

            <a href="#" class="btn btn-primary slider-reveal">
              <span class="text text-1">View Our Menu</span>

              <span class="text text-2" aria-hidden="true">View Our Menu</span>
            </a>

          </li>

          <li class="slider-item" data-hero-slider-item>

            <div class="slider-bg">
              <img src="./assets/images/hero-slider-3.jpg" width="1880" height="950" alt="" class="img-cover">
            </div>

            <p class="label-2 section-subtitle slider-reveal">amazing & delicious</p>

            <h1 class="display-1 hero-title slider-reveal">
              Where every flavor <br>
              tells a story
            </h1>

            <p class="body-2 hero-text slider-reveal">
              Come with family & feel the joy of mouthwatering food
            </p>

            <a href="#" class="btn btn-primary slider-reveal">
              <span class="text text-1">View Our Menu</span>

              <span class="text text-2" aria-hidden="true">View Our Menu</span>
            </a>

          </li>

        </ul>

        <button class="slider-btn prev" aria-label="slide to previous" data-prev-btn>
          <ion-icon name="chevron-back"></ion-icon>
        </button>

        <button class="slider-btn next" aria-label="slide to next" data-next-btn>
          <ion-icon name="chevron-forward"></ion-icon>
        </button>

        <a href="#" class="hero-btn has-after">
          <img src="./assets/images/hero-icon.png" width="48" height="48" alt="booking icon">

          <span class="label-2 text-center span">Book A Table</span>
        </a>


      </section>

      <!-- 
        - #SERVICE
      -->

      <section class="section service bg-black-10 text-center" aria-label="service">
        <div class="container">

          <p class="section-subtitle label-2">Flavors For Royalty</p>

          <h2 class="headline-1 section-title">We Offer Top Notch</h2>

          <p class="section-text">
            We take pride in offering top-quality food, prepared with the freshest ingredients and crafted to deliver a memorable dining experience.
          </p>

          <ul class="grid-list">

            <li>
              <div class="service-card">

                <a href="#" class="has-before hover:shine">
                  <figure class="card-banner img-holder" style="--width: 285; --height: 336;">
                    <img src="./assets/images/service-1.jpeg" width="285" height="336" loading="lazy" alt="Breakfast"
                      class="img-cover">
                  </figure>
                </a>

                <div class="card-content">

                  <h3 class="title-4 card-title">
                    <a href="#">Breakfast</a>
                  </h3>

                  <a href="#menu" class="btn-text hover-underline label-2">View Menu</a>

                </div>

              </div>
            </li>

            <li>
              <div class="service-card">

                <a href="#" class="has-before hover:shine">
                  <figure class="card-banner img-holder" style="--width: 285; --height: 336;">
                    <img src="./assets/images/service-2.jpg" width="285" height="336" loading="lazy" alt="Appetizers"
                      class="img-cover">
                  </figure>
                </a>

                <div class="card-content">

                  <h3 class="title-4 card-title">
                    <a href="#">Appetizers</a>
                  </h3>

                  <a href="#menu" class="btn-text hover-underline label-2">View Menu</a>

                </div>

              </div>
            </li>

            <li>
              <div class="service-card">

                <a href="#" class="has-before hover:shine">
                  <figure class="card-banner img-holder" style="--width: 285; --height: 336;">
                    <img src="./assets/images/service-3.jpg" width="285" height="336" loading="lazy" alt="Drinks"
                      class="img-cover">
                  </figure>
                </a>

                <div class="card-content">

                  <h3 class="title-4 card-title">
                    <a href="#">Drinks</a>
                  </h3>

                  <a href="#menu" class="btn-text hover-underline label-2">View Menu</a>

                </div>

              </div>
            </li>

          </ul>

          <img src="./assets/images/shape-1.png" width="246" height="412" loading="lazy" alt="shape"
            class="shape shape-1 move-anim">
          <img src="./assets/images/shape-2.png" width="343" height="345" loading="lazy" alt="shape"
            class="shape shape-2 move-anim">

        </div>
      </section>

      <!-- 
        - #ABOUT
      -->

      <section class="section about text-center" aria-labelledby="about-label" id="about">
        <div class="container">

          <div class="about-content">

            <p class="label-2 section-subtitle" id="about-label">Our Story</p>

            <h2 class="headline-1 section-title">Every Flavor Tells a Story</h2>

            <p class="section-text">
              Every flavor tells a story, crafted with passion and tradition.
              Each dish is an experience, bringing together quality and creativity to leave a lasting impression on your senses."
            </p>

            <div class="contact-label">Book Through Call</div>

            <a href="tel:+88-017-23456" class="body-1 contact-number hover-underline">+80 (400) 123 4567</a>

            <a href="#" class="btn btn-primary">
              <span class="text text-1">Read More</span>

              <span class="text text-2" aria-hidden="true">Read More</span>
            </a>

          </div>

          <figure class="about-banner">

            <img src="./assets/images/about-banner.avif" width="570" height="570" loading="lazy" alt="about banner"
              class="w-100" data-parallax-item data-parallax-speed="1">

            <div class="abs-img abs-img-1 has-before" data-parallax-item data-parallax-speed="1.75">
              <img src="./assets/images/about-abs-image.jpg" width="285" height="285" loading="lazy" alt=""
                class="w-100">
            </div>

            <div class="abs-img abs-img-2 has-before">
              <img src="./assets/images/badge-2.png" width="133" height="134" loading="lazy" alt="">
            </div>

          </figure>

          <img src="./assets/images/shape-3.png" width="197" height="194" loading="lazy" alt="" class="shape">

        </div>
      </section>
      <!-- 
        - #SPECIAL DISH
      -->

      <section class="special-dish text-center" aria-labelledby="dish-label">

        <div class="special-dish-banner">
          <img src="./assets/images/special-dish-banner.jpg" width="940" height="900" loading="lazy" alt="special dish"
            class="img-cover">
        </div>

        <div class="special-dish-content bg-black-10">
          <div class="container">

            <img src="./assets/images/badge-1.png" width="28" height="41" loading="lazy" alt="badge" class="abs-img">

            <p class="section-subtitle label-2">Special Dish</p>

            <h2 class="headline-1 section-title"> Grilled Steak</h2>

            <p class="section-text">
              Savor our perfectly grilled steak, seasoned with a blend of olive oil, garlic, rosemary, and thyme,
              then seared to juicy perfection. This flavorful steak is tender, juicy, and ideal for those craving a classic, hearty meal.

            <div class="wrapper">
              <del class="del body-3">1400.00 Tk</del>

              <span class="span body-1">1200.00T Tk</span>

            </div>


            <a href="#menu" class="btn btn-primary">
              <span class="text text-1">View All Menu</span>

              <span class="text text-2" aria-hidden="true">View All Menu</span>
            </a>

          </div>
        </div>

        <img src="./assets/images/shape-4.png" width="179" height="359" loading="lazy" alt="" class="shape shape-1">

        <img src="./assets/images/shape-9.png" width="351" height="462" loading="lazy" alt="" class="shape shape-2">

      </section>

     <?php
// DB connection
$conn = new mysqli("localhost", "root", "", "restaurant");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch menu items from DB
$menu_result = $conn->query("SELECT * FROM menu ORDER BY created_at DESC");
?>

<!-- Menu Section -->
<!-- Menu Section -->
<?php
$conn = new mysqli("localhost", "root", "", "restaurant");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
$menu_result = $conn->query("SELECT * FROM menu ORDER BY created_at DESC");
?>

<style>
  .menu-card .card-banner {
    width: 120px;
    height: 120px;
    overflow: hidden;
    border-radius: 10px;
    position: relative;
  }

  .menu-card .card-banner img {
    width: 100%;
    height: 100%;
    object-fit: cover;
    display: block;
    z-index: 1;
    position: relative;
  }

  .menu-card .overlay-effect {
    position: absolute;
    top: -100%;
    left: 0;
    width: 100%;
    height: 100%;
    background-color: hsla(38, 35.1%, 71%, 0.25); /* #f4c76e with transparency */
    transition: top 0.4s ease;
    border-radius: 10px;
    z-index: 2;
  }

  .menu-card .card-banner:hover .overlay-effect {
    top: 0;
  }
</style>

<section class="section menu" aria-label="menu-label" id="menu">
  <div class="container">
    <p class="section-subtitle text-center label-2">Special Selection</p>
    <h2 class="headline-1 section-title text-center">Delicious Menu</h2>

    <ul class="grid-list" id="menu-list">
      <?php while($row = $menu_result->fetch_assoc()) { ?>
      <li>
        <div class="menu-card hover:card">
          <figure class="card-banner img-holder">
            <img src="admin/uploads/<?= htmlspecialchars($row['image']) ?>" 
                 alt="<?= htmlspecialchars($row['item_name']) ?>" 
                 loading="lazy">
            <span class="overlay-effect"></span>
          </figure>

          <div style="position: relative; z-index: 3;">
            <div class="title-wrapper">
              <h3 class="title-3">
                <a href="#" class="card-title"><?= htmlspecialchars($row['item_name']) ?></a>
              </h3>
              <span class="span title-2"><?= number_format($row['price'], 2) ?> Tk</span>
            </div>
            <p class="card-text label-1"><?= htmlspecialchars($row['description']) ?></p>
            <button class="btn add-to-cart-btn" 
              data-id="<?= $row['id'] ?>" 
              data-name="<?= htmlspecialchars($row['item_name']) ?>" 
              data-price="<?= $row['price'] ?>">Add to Cart</button>
          </div>
        </div>
      </li>
      <?php } ?>
    </ul>

    <p class="menu-text text-center">
      During winter daily from <span class="span">7:00 pm</span> to <span class="span">9:00 pm</span>
    </p>
  </div>
</section>



<?php
if (isset($_GET['order_id'])):
  $conn = new mysqli("localhost", "root", "", "restaurant");
  if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

  $order_id = intval($_GET['order_id']);

  // Confirm order
  $conn->query("UPDATE orders SET status='confirmed' WHERE id=$order_id");

  $order_info = $conn->query("SELECT * FROM orders WHERE id=$order_id")->fetch_assoc();
  $user = ['name' => 'Guest', 'email' => 'Not Available'];
  if ($order_info && $order_info['user_id']) {
    $user_result = $conn->query("SELECT name, email FROM users WHERE id=" . $order_info['user_id']);
    if ($user_result->num_rows > 0) {
      $user = $user_result->fetch_assoc();
    }
  }

  $items_result = $conn->query("SELECT * FROM order_items WHERE order_id=$order_id");
  $items = [];
  $total = 0;
  while ($item = $items_result->fetch_assoc()) {
    $items[] = $item;
    $total += $item['price'] * $item['quantity'];
  }
?>

<section style="background:#1a1a1a; color:#fff; padding:30px; margin:30px auto; border-radius:10px; border:1px solid #f4c76e; max-width:700px;">
  <h2 style="color:#f4c76e; text-align:center; margin-bottom:20px;">Order #<?= $order_id ?> Confirmed</h2>
  
  <table style="width:100%; border-collapse: collapse; margin-bottom:20px;">
    <thead>
      <tr style="background:#f4c76e; color:#000;">
        <th style="padding:10px; border:1px solid #ddd; text-align:left;">Item Name</th>
        <th style="padding:10px; border:1px solid #ddd; text-align:center;">Quantity</th>
        <th style="padding:10px; border:1px solid #ddd; text-align:right;">Price (Tk)</th>
        <th style="padding:10px; border:1px solid #ddd; text-align:right;">Total (Tk)</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($items as $it): ?>
      <tr style="border-bottom:1px solid #444;">
        <td style="padding:8px;"><?= htmlspecialchars($it['item_name']) ?></td>
        <td style="padding:8px; text-align:center;"><?= intval($it['quantity']) ?></td>
        <td style="padding:8px; text-align:right;"><?= number_format($it['price'], 2) ?></td>
        <td style="padding:8px; text-align:right;"><?= number_format($it['price'] * $it['quantity'], 2) ?></td>
      </tr>
      <?php endforeach; ?>
    </tbody>
    <tfoot>
      <tr>
        <td colspan="3" style="padding:10px; text-align:right; font-weight:bold; border-top:2px solid #f4c76e;">Total Bill:</td>
        <td style="padding:10px; text-align:right; font-weight:bold; border-top:2px solid #f4c76e;"><?= number_format($total, 2) ?> Tk</td>
      </tr>
    </tfoot>
  </table>
  
  <p style="font-weight:bold; margin-bottom:20px;">Customer: <?= htmlspecialchars($user['name']) ?> (<?= htmlspecialchars($user['email']) ?>)</p>

  <div style="text-align:center;">
    <a href="admin_dashboard.php" style="display:inline-block; background:#f4c76e; color:black; padding:10px 25px; border-radius:5px; text-decoration:none; font-weight:bold;">Back to Admin</a>
  </div>
</section>

<?php endif; ?>


</script>



    <!-- - #OUR CHEFS -->
         <?php
$conn = new mysqli("localhost", "root", "", "restaurant");
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Use 'id' if 'created_at' doesn't exist
$chefs_result = $conn->query("SELECT * FROM chefs ORDER BY id DESC");
?>
<section id="our-chefs" class="section chefs text-center has-bg-image" style="background-image: url('./assets/images/testimonial-bg.jpg')" aria-label="Our Chefs">
  <div class="container">
    <h2 class="headline-2">Meet Our Professional Chefs</h2>
    <div class="chefs-wrapper">
      <?php while($chef = $chefs_result->fetch_assoc()) { ?>
      <div class="chef-profile">
        <img src="admin/uploads/<?= htmlspecialchars($chef['image']) ?>" width="100" height="100" loading="lazy" alt="<?= htmlspecialchars($chef['name']) ?>" class="chef-img">
        <p class="label-2 chef-name"><?= htmlspecialchars($chef['name']) ?></p>
        <p class="label-2 chef-title"><?= htmlspecialchars($chef['title']) ?></p>
      </div>
      <?php } ?>
    </div>
  </div>
</section>


          <!-- 
        - #RESERVATION
      --->

    <?php
// Reservation form handler
if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["name"])) {
  $conn = new mysqli("localhost", "root", "", "restaurant");
  if ($conn->connect_error) die("Connection failed: " . $conn->connect_error);

  $name = $conn->real_escape_string($_POST['name']);
  $phone = $conn->real_escape_string($_POST['phone']);
  $person = intval($conn->real_escape_string($_POST['person']));
  $date = $conn->real_escape_string($_POST['reservation-date']);
  $time = $conn->real_escape_string($_POST['time']);
  $message = $conn->real_escape_string($_POST['message']);

  $conn->query("INSERT INTO reservations (name, phone, person_count, reservation_date, reservation_time, message)
    VALUES ('$name', '$phone', $person, '$date', '$time', '$message')");
}
?>

<section id="reservation" class="reservation">
  <div class="container">
    <div class="form reservation-form bg-black-10">
      <form action="" method="POST" class="form-left">
        <h2 class="headline-1 text-center">Online Reservation</h2>
        <p class="form-text text-center">
          Booking request <a href="tel:+88-017-23456" class="link">+88-017-23456</a>
          or fill out the order form
        </p>

        <div class="input-wrapper">
          <input type="text" name="name" placeholder="Your Name" required class="input-field">
          <input type="tel" name="phone" placeholder="Phone Number" required class="input-field">
        </div>

        <div class="input-wrapper">
          <div class="icon-wrapper">
            <ion-icon name="person-outline" aria-hidden="true"></ion-icon>
            <select name="person" class="input-field">
              <?php for ($i = 1; $i <= 10; $i++) echo "<option value='$i'>$i Person</option>"; ?>
            </select>
            <ion-icon name="chevron-down" aria-hidden="true"></ion-icon>
          </div>

          <div class="icon-wrapper">
            <ion-icon name="calendar-clear-outline" aria-hidden="true"></ion-icon>
            <input type="date" name="reservation-date" required class="input-field">
            <ion-icon name="chevron-down" aria-hidden="true"></ion-icon>
          </div>

          <div class="icon-wrapper">
            <ion-icon name="time-outline" aria-hidden="true"></ion-icon>
            <select name="time" class="input-field">
              <?php
                $times = ["08:00 am","09:00 am","10:00 am","11:00 am","12:00 pm",
                          "01:00 pm","02:00 pm","03:00 pm","04:00 pm","05:00 pm",
                          "06:00 pm","07:00 pm","08:00 pm","09:00 pm","10:00 pm"];
                foreach ($times as $t) echo "<option value='$t'>$t</option>";
              ?>
            </select>
            <ion-icon name="chevron-down" aria-hidden="true"></ion-icon>
          </div>
        </div>

        <textarea name="message" placeholder="Message" class="input-field"></textarea>
        <button type="submit" class="btn btn-secondary">
          <span class="text text-1">Book A Table</span>
          <span class="text text-2" aria-hidden="true">Book A Table</span>
        </button>
      </form>

      <div class="form-right text-center" style="background-image: url('./assets/images/form-pattern.png')">
        <h2 class="headline-1 text-center">Contact Us</h2>
        <p class="contact-label">Booking Request</p>
        <a href="tel:+88123123456" class="body-1 contact-number hover-underline">+88-123-123456</a>
        <div class="separator"></div>
        <p class="contact-label">Location</p>
        <address class="body-4">
          Restaurant, Jamal Khan Road 23 <br>
          Chittagong, Bangladesh
        </address>
        <p class="contact-label">Lunch Time</p>
        <p class="body-4">Monday to Sunday <br> 11:00 am - 2:30 pm</p>
        <p class="contact-label">Dinner Time</p>
        <p class="body-4">Monday to Sunday <br> 05:00 pm - 10:00 pm</p>
      </div>
    </div>
  </div>
</section>







          <!-- 
        - #FEATURES
      -->
<head>
  <style>
    .section.features {
      position: relative;
      width: 100%;
      padding: 60px 20px;
      box-sizing: border-box;
      background: #000; /* কালো ব্যাকগ্রাউন্ড */
      display: flex;
      justify-content: center;
    }

    .section.features .container {
      max-width: 1200px;
      width: 100%;
      margin: 0 auto;
    }

    .section.features .grid-list {
      display: flex;
      justify-content: center;
      gap: 30px;
      flex-wrap: wrap;
      padding: 0;
      margin: 0;
      list-style: none;
    }

    .section.features .feature-item {
      flex: 1 1 280px;
      max-width: 320px;
      box-sizing: border-box;
    }

    .section.features .feature-card {
      background-color: #bfbfbf;
      padding: 20px;
      border-radius: 10px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
      height: 100%;
      display: flex;
      flex-direction: column;
      align-items: center;
      text-align: center;
      color: #fff;
    }

    .section.features .card-icon img {
      width: 100px;
      height: 80px;
      object-fit: contain;
    }

    .features .shape {
      position: absolute;
      pointer-events: none;
    }

    .features .shape-1 {
      top: -100px;
      right: 0;
    }

    .features .shape-2 {
      bottom: 80px;
      left: 0;
    }
  </style>
</head>



          <section class="section features text-center" aria-label="features">
  <div class="container">

    <p class="section-subtitle label-2">Why Choose Us</p>

    <h2 class="headline-1 section-title">Our Strength</h2>

    <ul class="grid-list">

      <li class="feature-item">
        <div class="feature-card">

          <div class="card-icon">
            <img src="./assets/images/features-icon-1.png" width="100" height="80" loading="lazy" alt="icon">
          </div>

          <h3 class="title-2 card-title">Hygienic Food</h3>

          <p class="label-1 card-text">We prioritize hygienic food preparation, using fresh,
            high-quality ingredients and adhering to strict cleanliness standards, ensuring your safety with every bite.

          </p>

        </div>
      </li>

      <li class="feature-item">
        <div class="feature-card">

          <div class="card-icon">
            <img src="./assets/images/features-icon-2.png" width="100" height="80" loading="lazy" alt="icon">
          </div>

          <h3 class="title-2 card-title">Fresh Environment</h3>

          <p class="label-1 card-text">Our restaurant features a fresh and inviting environment, designed for your comfort.
            With natural light and clean decor, we provide a relaxing space to enjoy delicious meals.</p>

        </div>
      </li>

      <li class="feature-item">
        <div class="feature-card">

          <div class="card-icon">
            <img src="./assets/images/features-icon-3.png" width="100" height="80" loading="lazy" alt="icon">
          </div>

          <h3 class="title-2 card-title">Skilled Chefs</h3>

          <p class="label-1 card-text">Our skilled chefs are passionate about creating exceptional dishes.
            With expertise in diverse cuisines, they bring innovative flavors and presentation to every meal.</p>
        </div>
      </li>

    </ul>

    <img src="./assets/images/shape-7.png" width="208" height="178" loading="lazy" alt="shape"
      class="shape shape-1">

    <img src="./assets/images/shape-8.png" width="120" height="115" loading="lazy" alt="shape"
      class="shape shape-2">

  </div>
</section>

          <!-- 
        - #EVENT
      -->

          <section class="section event bg-black-10" aria-label="event">
            <div class="container">

              <p class="section-subtitle label-2 text-center">Recent Updates</p>

              <h2 class="section-title headline-1 text-center">Upcoming Event</h2>

              <ul class="grid-list">

                <li>
                  <div class="event-card has-before hover:shine">

                    <div class="card-banner img-holder" style="--width: 350; --height: 450;">
                      <img src="./assets/images/event-1.jpg" width="350" height="450" loading="lazy"
                        alt="Flavour so good you’ll try to eat with your eyes." class="img-cover">

                      <time class="publish-date label-2" datetime="2022-09-15">16/11/2024</time>
                    </div>

                    <div class="card-content">
                      <p class="card-subtitle label-2 text-center">Food, Flavour</p>

                      <h3 class="card-title title-2 text-center">
                        Flavour so good you’ll try to eat with your eyes.
                      </h3>
                    </div>

                  </div>
                </li>

                <li>
                  <div class="event-card has-before hover:shine">

                    <div class="card-banner img-holder" style="--width: 350; --height: 450;">
                      <img src="./assets/images/event-2.jpg" width="350" height="450" loading="lazy"
                        alt="Flavour so good you’ll try to eat with your eyes." class="img-cover">

                      <time class="publish-date label-2" datetime="2022-09-08">22/11/2024</time>
                    </div>

                    <div class="card-content">
                      <p class="card-subtitle label-2 text-center">Healthy Food</p>

                      <h3 class="card-title title-2 text-center">
                        Flavour so good you’ll try to eat with your eyes.
                      </h3>
                    </div>

                  </div>
                </li>

                <li>
                  <div class="event-card has-before hover:shine">

                    <div class="card-banner img-holder" style="--width: 350; --height: 450;">
                      <img src="./assets/images/event-3.jpg" width="350" height="450" loading="lazy"
                        alt="Flavour so good you’ll try to eat with your eyes." class="img-cover">

                      <time class="publish-date label-2" datetime="2022-09-03">07/11/2024</time>
                    </div>

                    <div class="card-content">
                      <p class="card-subtitle label-2 text-center">Recipie</p>

                      <h3 class="card-title title-2 text-center">
                        Flavour so good you’ll try to eat with your eyes.
                      </h3>
                    </div>

                  </div>
                </li>

              </ul>

              <a href="#" class="btn btn-primary">
                <span class="text text-1">View Our Blog</span>

                <span class="text text-2" aria-hidden="true">View Our Blog</span>
              </a>

            </div>
          </section>





    </article>
  </main>

  <!-- 
    - #FOOTER
  -->

  <footer class="footer section has-bg-image text-center"
    style="background-image: url('./assets/images/footer-bg.jpg')">
    <div class="container">

      <div class="footer-top grid-list">

        <div class="footer-brand has-before has-after">



          <address class="body-4">
            Restaurant,Jamal khan road 23,Chittagong,Bangladesh
          </address>

          <a href="mailto:booking@foodie.com" class="body-4 contact-link">booking@foodie.com</a>

          <a href="tel:+88-017-23456" class="body-4 contact-link">Booking Request : +88-017-23456</a>

          <p class="body-4">
            Open : 09:00 am - 01:00 pm
          </p>

          <div class="wrapper">
            <div class="separator"></div>
            <div class="separator"></div>
            <div class="separator"></div>
          </div>

          <p class="title-1">Get News & Offers</p>

          <p class="label-1">
            Subscribe us & Get <span class="span">25% Off.</span>
          </p>

          <form action="" class="input-wrapper">
            <div class="icon-wrapper">
              <ion-icon name="mail-outline" aria-hidden="true"></ion-icon>

              <input type="email" name="email_address" placeholder="Your email" autocomplete="off" class="input-field">
            </div>

            <button type="submit" class="btn btn-secondary">
              <span class="text text-1">Subscribe</span>

              <span class="text text-2" aria-hidden="true">Subscribe</span>
            </button>
          </form>

        </div>

        <ul class="footer-list">

          <li>
            <a href="#home" class="label-2 footer-link hover-underline">Home</a>
          </li>

          <li>
            <a href="#menus" class="label-2 footer-link hover-underline">Menus</a>
          </li>

          <li>
            <a href="#about" class="label-2 footer-link hover-underline">About Us</a>
          </li>

          <li>
            <a href="#our-chefs" class="label-2 footer-link hover-underline">Our Chefs</a>
          </li>

          <li>
            <a href="#reservation" class="label-2 footer-link hover-underline">Contact</a>
          </li>

        </ul>

        <ul class="footer-list">

          <li>
            <a href="#" class="label-2 footer-link hover-underline">Facebook</a>
          </li>

          <li>
            <a href="#" class="label-2 footer-link hover-underline">Instagram</a>
          </li>

          <li>
            <a href="#" class="label-2 footer-link hover-underline">Twitter</a>
          </li>

          <li>
            <a href="#" class="label-2 footer-link hover-underline">Youtube</a>
          </li>

          <li>
            <a href="#" class="label-2 footer-link hover-underline">Google Map</a>
          </li>

        </ul>

      </div>

      <div class="footer-bottom">



      </div>

    </div>
  </footer>

  <!-- 
    - #BACK TO TOP
  -->

  <a href="#top" class="back-top-btn active" aria-label="back to top" data-back-top-btn>
    <ion-icon name="chevron-up" aria-hidden="true"></ion-icon>
  </a>

  <!-- 
    - custom js link
  -->
  <script src="./assets/js/script.js"></script>

  <!-- 
    - ionicon link
  -->

  <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
  <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>
  <script>
const cart = [];

document.querySelectorAll('.add-to-cart-btn').forEach(btn => {
  btn.addEventListener('click', () => {
    const id = btn.dataset.id;
    const name = btn.dataset.name;
    const price = parseFloat(btn.dataset.price);

    const existingItem = cart.find(item => item.id === id);
    if (existingItem) {
      existingItem.quantity++;
    } else {
      cart.push({id, name, price, quantity: 1});
    }
    updateCartUI();
  });
});

function updateCartUI() {
  const cartList = document.getElementById('cart-list');
  cartList.innerHTML = '';
  let total = 0;
  cart.forEach(item => {
    total += item.price * item.quantity;
    const li = document.createElement('li');
    li.textContent = `${item.name} x ${item.quantity} = ${item.price * item.quantity} Tk`;
    cartList.appendChild(li);
  });
  document.getElementById('total-bill').textContent = 'Total: ' + total.toFixed(2) + ' Tk';
  document.getElementById('cart-count').textContent = cart.reduce((sum, i) => sum + i.quantity, 0);
  document.getElementById('cart-dropdown').style.display = cart.length > 0 ? 'block' : 'none';
}

// Show cart when cart icon clicked
document.getElementById('cart-icon').addEventListener('click', () => {
  const dropdown = document.getElementById('cart-dropdown');
  dropdown.style.display = dropdown.style.display === 'block' ? 'none' : 'block';
});

// Checkout Button
document.getElementById('checkout-btn').addEventListener('click', () => {
  if(cart.length === 0) {
    alert('Cart is empty!');
    return;
  }

  fetch('place_order.php', {
    method: 'POST',
    headers: { 'Content-Type': 'application/json' },
    body: JSON.stringify({cart: cart})
  })
  .then(res => res.json())
  .then(data => {
    if(data.success) {
      alert('Order placed successfully!');
      cart.length = 0;
      updateCartUI();
    } else {
      alert('Order failed: ' + data.message);
    }
  });
});
</script>

</body>

</html>