<?php
session_start();
include_once 'db_connect.php';      // Loads $conn
include_once 'EmailController.php'; // Loads the class

$name = $email = $message = "";
$errorMsg = "";
$successMsg = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = htmlspecialchars(trim($_POST['name'] ?? ''));
    $email = htmlspecialchars(trim($_POST['email'] ?? ''));
    $message = htmlspecialchars(trim($_POST['message'] ?? ''));

    // HERE is the important part:
    $controller = new EmailController($conn); // Pass $conn here!
    $response = $controller->handleFormSubmission([
        'name' => $name,
        'email' => $email,
        'message' => $message
    ]);

    if ($response === "Your message has been successfully sent!") {
        $successMsg = $response;
        $name = $email = $message = "";
    } else {
        $errorMsg = $response;
    }
}
?>

<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>My Portfolio</title>

  <!-- CSS (separate files) -->
  <link rel="stylesheet" href="css/global.css" />
  <link rel="stylesheet" href="css/navbar.css" />
  <link rel="stylesheet" href="css/hero.css" />
  <link rel="stylesheet" href="css/about.css" />
  <link rel="stylesheet" href="css/portfolio.css" />
  <link rel="stylesheet" href="css/contact.css" />
</head>
<body>
  <!-- NAVBAR -->
  <header class="site-header">
    <nav class="navbar">
      <div class="brand">MyPortfolio</div>
      <button id="hamburger" class="hamburger" aria-label="Toggle menu">
        <span class="bar"></span><span class="bar"></span><span class="bar"></span>
      </button>
      <ul class="nav-links" id="navLinks">
        <li><a href="#hero">Home</a></li>
        <li><a href="#about">About</a></li>
        <li><a href="#portfolio">Portfolio</a></li>
        <li><a href="#contact">Contact</a></li>
      </ul>
      <div class="controls">
        <select id="langSelect" aria-label="Language selector">
          <option value="en">English</option>
          <option value="fil">Filipino</option>
        </select>
        <button id="darkToggle" class="dark-toggle" aria-label="Toggle dark mode">🌙</button>
      </div>
    </nav>
  </header>

  <!-- HERO -->
  <main>
    <section id="hero" class="hero">
      <div class="hero-content">
        <h1>Hi, I’m Armando Marquez - Future Web Developer</h1>
        <p>I build modular, accessible, and responsive websites.</p>
        <a class="cta" href="#contact">Get in touch</a>
      </div>
    </section>

    <!-- ABOUT -->
    <section id="about" class="about">
      <h2>About Me</h2>
      <p>I’m a developer focused on UI and frontend architecture. I enjoy modular code and clean design.</p>
    </section>

    <!-- PORTFOLIO -->
    <section id="portfolio" class="portfolio">
      <h2>Selected Work</h2>
      <div class="projects">
        <article class="project">
          <h3>Project A</h3>
          <h4>Daily Reminder for Projects</h4>
          <p>A small program or app that lets you list your tasks or projects for the day and sends you notifications at set times, so you won’t forget what to work on.</p>
        </article>
        <article class="project">
          <h3>Project B</h3>
          <h4>Habit Tracker Game</h4>
          <p>A fun app where you set daily habits or goals, and every time you complete them, you earn points or unlock small rewards-turning self-improvement into a game.</p>
        </article>
      </div>
    </section>

    <!-- CONTACT -->
    <section id="contact" class="contact">
      <h2>Contact</h2>

      <!-- Display form submission feedback -->
      <?php if ($formErrorMessage): ?>
        <p class="form-message"><?php echo $formErrorMessage; ?></p>
      <?php endif; ?>

      <form id="contactForm" action="index.php" method="POST" autocomplete="on" novalidate>
        <label for="name">Name</label>
        <input id="name" name="name" type="text" placeholder="Your name" value="<?php echo isset($_POST['name']) ? $_POST['name'] : ''; ?>" required />

        <label for="email">Email</label>
        <input id="email" name="email" type="email" placeholder="you@example.com" value="<?php echo isset($_POST['email']) ? $_POST['email'] : ''; ?>" required />

        <label for="message">Message</label>
        <textarea id="message" name="message" rows="6" maxlength="150" placeholder="Write your message..." required><?php echo isset($_POST['message']) ? $_POST['message'] : ''; ?></textarea>

        <div class="char-row">
          <small id="charCount">0 / 150</small>
          <button type="submit" id="submitBtn">Send</button>
        </div>
      </form>
    </section>

  </main>

  <footer class="site-footer">
    <small>&copy; <span id="year"></span> MyPortfolio</small>
  </footer>

  <!-- JS (separate files) -->
  <script src="js/toggle-bar.js"></script>
  <script src="js/darkmode.js"></script>
  <script src="js/language-selector.js"></script>
  <script src="js/form-persistence.js"></script>
  <script src="js/char-limit.js"></script>
  <script>
    document.getElementById('year').textContent = new Date().getFullYear();
  </script>
</body>
</html>
