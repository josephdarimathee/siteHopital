<!DOCTYPE html>
<html lang="fr">

<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Le Grand Prestige - Hôtel de Luxe</title>

  <!-- Ajout des liens pour les differents style CSS -->
  <link rel="stylesheet" href="./css/aos.min.css" />
  <link rel="stylesheet" href="./css/splide.min.css" />
  <link rel="stylesheet" href="./css/style.css" />
</head>

<body>
  <!-- Header -->
  <header id="header" data-aos="fade-down">
    <nav class="nav-container" aria-label="Navigation principale">
      <a href="#" class="logo playfair">Le Grand Prestige</a>
      <ul class="nav-menu">
        <li><a href="./index.php">Accueil</a></li>
        <li><a href="./chambre.php">Chambres</a></li>
        <li><a href="./reservation.php">Réservation</a></li>
        <li><a href="./services.php">Services</a></li>
        <li><a href="./contact.php">Contact</a></li>
      </ul>
      <a href="./chambre.php" class="cta-button">Réserver</a>
      <?php session_start(); ?>
      <?php if (isset($_SESSION['user_id'])): ?>
        <span class="user-info" style="display:flex;align-items:center;gap:8px;">
          <svg width="28" height="28" viewBox="0 0 48 48" fill="none">
            <circle cx="24" cy="24" r="24" fill="#d1d5db" />
            <ellipse cx="24" cy="20" rx="10" ry="10" fill="#b0b4b9" />
            <ellipse cx="24" cy="38" rx="16" ry="8" fill="#b0b4b9" />
          </svg>
          <span style="font-weight:bold;"><?php echo htmlspecialchars($_SESSION['user_name']); ?></span>
          <button id="logoutBtn" style="margin-left:8px;" class="cta-button">Déconnexion</button>
        </span>
      <?php elseif (isset($_SESSION['admin_id'])): ?>
        <span class="user-info" style="display:flex;align-items:center;gap:8px;">
          <svg width="28" height="28" viewBox="0 0 48 48" fill="none">
            <circle cx="24" cy="24" r="24" fill="#d4af37" />
            <ellipse cx="24" cy="20" rx="10" ry="10" fill="#b0b4b9" />
            <ellipse cx="24" cy="38" rx="16" ry="8" fill="#b0b4b9" />
          </svg>
          <span style="font-weight:bold; color:#d4af37;">Admin</span>
          <a href="Admin.php" class="cta-button" style="margin-left:8px;background:#d4af37;">Panel</a>
          <form method="post" action="php/auth.php" style="display:inline;margin:0;">
            <input type="hidden" name="action" value="logout_admin">
            <button type="submit" class="cta-button" style="background:#e74c3c;">Déconnexion</button>
          </form>
        </span>
      <?php else: ?>
        <button id="openAuthModal" class="cta-button">Connexion</button>
      <?php endif; ?>
      <div class="mobile-menu" id="mobileMenuBtn" aria-label="Menu mobile" tabindex="0">
        <span></span>
        <span></span>
        <span></span>
      </div>
      <div id="mobileNav" style="display:none;position:fixed;top:0;left:0;width:100vw;height:100vh;background:rgba(0,0,0,0.85);z-index:3000;flex-direction:column;align-items:center;justify-content:center;">
        <button id="closeMobileNav" style="position:absolute;top:20px;right:30px;font-size:2.5rem;background:none;border:none;color:#fff;cursor:pointer;">&times;</button>
        <ul style="list-style:none;padding:0;margin:0;display:flex;flex-direction:column;gap:2rem;align-items:center;">
          <li><a href="./index.php" style="color:#fff;font-size:1.5rem;">Accueil</a></li>
          <li><a href="./chambre.php" style="color:#fff;font-size:1.5rem;">Chambres</a></li>
          <li><a href="./reservation.php" style="color:#fff;font-size:1.5rem;">Réservation</a></li>
          <li><a href="./services.php" style="color:#fff;font-size:1.5rem;">Services</a></li>
          <li><a href="./contact.php" style="color:#fff;font-size:1.5rem;">Contact</a></li>
        </ul>
      </div>
      <!-- Modale Authentification (fusion user/admin) -->
      <div id="authModal" class="modal" style="display:none;position:fixed;z-index:2000;left:0;top:0;width:100vw;height:100vh;background:rgba(0,0,0,0.4);justify-content:center;align-items:center;">
        <div style="background:#fff;padding:2rem 1.5rem;border-radius:10px;max-width:350px;width:100%;position:relative;">
          <button id="closeAuthModal" style="position:absolute;top:10px;right:10px;background:none;border:none;font-size:1.5rem;cursor:pointer;">&times;</button>
          <div id="authTabs" style="display:flex;justify-content:center;gap:10px;margin-bottom:1rem;">
            <button id="tabUser" class="cta-button" style="flex:1;">Utilisateur</button>
            <button id="tabAdmin" class="cta-button" style="flex:1;background:#d4af37;">Admin</button>
          </div>
          <div id="authForms">
            <!-- Connexion Utilisateur -->
            <form id="loginForm">
              <h2 style="text-align:center;">Connexion</h2>
              <div class="form-group"><label>Email</label><input type="email" name="email" required class="form-control" style="width:100%;padding:8px;margin-bottom:10px;"></div>
              <div class="form-group"><label>Mot de passe</label><input type="password" name="password" required class="form-control" style="width:100%;padding:8px;margin-bottom:10px;"></div>
              <button type="submit" class="cta-button" style="width:100%;">Se connecter</button>
              <p style="text-align:center;margin-top:10px;">Pas de compte ? <a href="#" id="showRegister">S'inscrire</a></p>
              <div id="loginError" style="color:red;text-align:center;"></div>
            </form>
            <!-- Connexion Admin -->
            <form id="adminLoginForm" style="display:none;">
              <h2 style="text-align:center;color:#d4af37;">Connexion Admin</h2>
              <div class="form-group"><label>Email</label><input type="email" name="email" required class="form-control" style="width:100%;padding:8px;margin-bottom:10px;"></div>
              <div class="form-group"><label>Mot de passe</label><input type="password" name="password" required class="form-control" style="width:100%;padding:8px;margin-bottom:10px;"></div>
              <button type="submit" class="cta-button" style="width:100%;background:#d4af37;">Se connecter</button>
              <div id="adminLoginError" style="color:red;text-align:center;margin-top:10px;"></div>
            </form>
            <!-- Inscription -->
            <form id="registerForm" style="display:none;">
              <h2 style="text-align:center;">Inscription</h2>
              <div class="form-group"><label>Nom</label><input type="text" name="name" required class="form-control" style="width:100%;padding:8px;margin-bottom:10px;"></div>
              <div class="form-group"><label>Email</label><input type="email" name="email" required class="form-control" style="width:100%;padding:8px;margin-bottom:10px;"></div>
              <div class="form-group"><label>Mot de passe</label><input type="password" name="password" required class="form-control" style="width:100%;padding:8px;margin-bottom:10px;"></div>
              <button type="submit" class="cta-button" style="width:100%;">S'inscrire</button>
              <p style="text-align:center;margin-top:10px;">Déjà un compte ? <a href="#" id="showLogin">Se connecter</a></p>
              <div id="registerError" style="color:red;text-align:center;"></div>
            </form>
          </div>
        </div>
      </div>
    </nav>
  </header>

  <main role="main">
    <!-- Hero Section -->
    <main>
      <section id="accueil" class="section">
        <div class="container">
          <h1
            class="section-title playfair"
            data-aos="fade-up"
            data-aos-delay="100">
            Nos meilleurs Chambres
          </h1>
          <div
            class="splide" id="rooms-slider" data-aos-delay="300" data-aos="fade-up">
            <div class="splide__track">
              <ul class="splide__list">
                <li class="splide__slide">
                  <div class="row justify-content-center">
                    <div class="col-12 col-sm-10 col-md-8 col-lg-6">
                      <div class="card mb-3 shadow-sm">
                        <img src="./img/img1.jpg" class="card-img-top" alt="Chambre Confort – Spacieuse, lumineuse, parfaite pour deux">
                        <div class="card-body">
                          <h5 class="card-title">Chambre Confort – Spacieuse, lumineuse, parfaite pour deux</h5>
                          <p class="card-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat vero culpa officia nulla reprehenderit, obcaecati quaerat deleniti commodi a nemo doloribus, exercitationem qui ! Ipsum quae amet quas dignissimos laudantium vel.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>
                <li class="splide__slide">
                  <div class="row justify-content-center">
                    <div class="col-12 col-sm-10 col-md-8 col-lg-6">
                      <div class="card mb-3 shadow-sm">
                        <img src="./img/img3.jpeg" class="card-img-top" alt="Suite Prestige – Vue panoramique, bain à remous, lit King Size">
                        <div class="card-body">
                          <h5 class="card-title">Suite Prestige – Vue panoramique, bain à remous, lit King Size</h5>
                          <p class="card-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat vero culpa officia nulla reprehenderit, obcaecati quaerat deleniti commodi a nemo doloribus, exercitationem qui ! Ipsum quae amet quas dignissimos laudantium vel.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>
                <li class="splide__slide">
                  <div class="row justify-content-center">
                    <div class="col-12 col-sm-10 col-md-8 col-lg-6">
                      <div class="card mb-3 shadow-sm">
                        <img src="./img/img4.jpg" class="card-img-top" alt="Chambre Éco – Confort simple et abordable">
                        <div class="card-body">
                          <h5 class="card-title">Chambre Éco – Confort simple et abordable</h5>
                          <p class="card-text">Lorem ipsum dolor sit amet consectetur adipisicing elit. Fugiat vero culpa officia nulla reprehenderit, obcaecati quaerat deleniti commodi a nemo doloribus, exercitationem qui ! Ipsum quae amet quas dignissimos laudantium vel.</p>
                        </div>
                      </div>
                    </div>
                  </div>
                </li>
              </ul>
            </div>
          </div>

          <!-- Liste des chambres d'hôtel disponibles -->
          <div class="card-grid">
            <div class="card-content" data-aos="fade-up">
              <img src="./img/img1.jpg" alt="Chambre Deluxe" class="image" />
              <div class="room-details">
                <h2>Suite Deluxe</h2>
                <div class="room-price">250€ / nuit</div>
                <p>
                  Profitez d'un espace luxueux avec vue sur la ville. Lit
                  king-size, salon privé et salle de bain en marbre. Parfait
                  pour les couples en quête de confort absolu.
                </p>
                <button class="cta-button" onclick="reserver(true)">
                  Réserver maintenant
                </button>
              </div>
            </div>

            <div class="card-content" data-aos="fade-up" data-aos-delay="100">
              <img
                src="./img/img2.jpg"
                alt="Chambre Familiale"
                class="image" />
              <div class="room-details">
                <h2>Suite Familiale</h2>
                <div class="room-price">350€ / nuit</div>
                <p>
                  Idéale pour les familles, cette suite spacieuse propose deux
                  chambres communicantes et un espace salon. Parfaite pour un
                  séjour en famille.
                </p>
                <button class="cta-button" onclick="reserver(true)">
                  Réserver maintenant
                </button>
              </div>
            </div>

            <div class="card-content" data-aos="fade-up" data-aos-delay="200">
              <img
                src="./img/img3.jpeg"
                alt="Suite Présidentielle"
                class="image" />
              <div class="room-details">
                <h2>Suite Présidentielle</h2>
                <div class="room-price">500€ / nuit</div>
                <p>
                  Notre suite la plus prestigieuse avec vue panoramique,
                  jacuzzi privé, et service de majordome 24/7. L'excellence à
                  son apogée.
                </p>
                <button class="cta-button" onclick="reserver(true)">
                  Réserver maintenant
                </button>
              </div>
            </div>

            <div class="card-content" data-aos="fade-up" data-aos-delay="300">
              <img
                src="./img/img4.jpg"
                alt="Chambre Standard"
                class="image" />
              <div class="room-details">
                <h2>Chambre Standard</h2>
                <div class="room-price">150€ / nuit</div>
                <p>
                  Confortable et accueillante, notre chambre standard offre
                  tout le nécessaire pour un séjour agréable à prix abordable.
                </p>
                <button class="cta-button" onclick="reserver(false)">
                  Vérifier la disponibilité
                </button>
              </div>
            </div>

            <div class="card-content" data-aos="fade-up" data-aos-delay="400">
              <img src="./img/img6.jpg" alt="Suite Executive" class="image" />
              <div class="room-details">
                <h2>Suite Executive</h2>
                <div class="room-price">400€ / nuit</div>
                <p>
                  Parfaite pour les voyages d'affaires, cette suite comprend
                  un espace bureau, une connexion haut débit et un salon
                  privé.
                </p>
                <button class="cta-button" onclick="reserver(true)">
                  Réserver maintenant
                </button>
              </div>
            </div>
          </div>
        </div>
      </section>
    </main>

    <!-- Footer -->
    <footer id="contact" data-aos="fade-up">
      <div class="container">
        <div class="footer-content">
          <div class="footer-section">
            <h3 class="playfair" data-aos="fade-up" data-aos-delay="100">
              Le Grand Prestige
            </h3>
            <p data-aos="fade-up" data-aos-delay="200">
              L'excellence de l'hôtellerie Congolaise depuis 1895. Découvrez
              un art de vivre unique au cœur de Brazzaville.
            </p>
            <div class="social-links">
              <a
                href="#"
                aria-label="Facebook"
                data-aos="fade-up"
                data-aos-delay="400">
                <!-- Facebook SVG -->
                <svg
                  width="40"
                  height="40"
                  viewBox="0 0 24 24"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg">
                  <circle cx="12" cy="12" r="12" fill="#d4af37" />
                  <path
                    d="M15.36 8.5H13.5V7.5C13.5 7.22 13.72 7 14 7H15V5H13.5C12.12 5 11 6.12 11 7.5V8.5H9V10.5H11V19H13.5V10.5H15L15.36 8.5Z"
                    fill="white" />
                </svg>
              </a>
              <a
                href="#"
                aria-label="Instagram"
                data-aos="fade-up"
                data-aos-delay="500">
                <!-- Instagram SVG -->
                <svg
                  width="40"
                  height="40"
                  viewBox="0 0 24 24"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg">
                  <circle cx="12" cy="12" r="12" fill="#d4af37" />
                  <rect
                    x="7"
                    y="7"
                    width="10"
                    height="10"
                    rx="3"
                    fill="white" />
                  <circle cx="12" cy="12" r="2.5" fill="#d4af37" />
                  <circle cx="15.5" cy="8.5" r="0.8" fill="#d4af37" />
                </svg>
              </a>
              <a
                href="#"
                aria-label="Twitter"
                data-aos="fade-up"
                data-aos-delay="600">
                <!-- Twitter SVG -->
                <svg
                  width="40"
                  height="40"
                  viewBox="0 0 24 24"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg">
                  <circle cx="12" cy="12" r="12" fill="#d4af37" />
                  <path
                    d="M18 9.24c-.42.18-.87.3-1.34.36.48-.29.85-.75 1.02-1.3-.45.27-.95.47-1.48.58a2.25 2.25 0 0 0-3.84 2.05A6.39 6.39 0 0 1 6.5 8.6a2.25 2.25 0 0 0 .7 3c-.39-.01-.76-.12-1.08-.3v.03a2.25 2.25 0 0 0 1.8 2.2c-.18.05-.37.08-.56.08-.14 0-.27-.01-.4-.04a2.25 2.25 0 0 0 2.1 1.56A4.52 4.52 0 0 1 6 16.29c-.29 0-.57-.02-.85-.05A6.37 6.37 0 0 0 9.29 17.5c7.55 0 11.68-6.26 11.68-11.68 0-.18 0-.36-.01-.54.8-.58 1.5-1.3 2.05-2.13Z"
                    fill="white" />
                </svg>
              </a>
              <a
                href="#"
                aria-label="LinkedIn"
                data-aos="fade-up"
                data-aos-delay="700">
                <!-- LinkedIn SVG -->
                <svg
                  width="40"
                  height="40"
                  viewBox="0 0 24 24"
                  fill="none"
                  xmlns="http://www.w3.org/2000/svg">
                  <circle cx="12" cy="12" r="12" fill="#d4af37" />
                  <rect x="7" y="10" width="2" height="7" fill="white" />
                  <rect x="15" y="13" width="2" height="4" fill="white" />
                  <rect x="11" y="13" width="2" height="4" fill="white" />
                  <circle cx="8" cy="8" r="1" fill="white" />
                </svg>
              </a>
            </div>
          </div>
          <div class="footer-section">
            <h3 data-aos="fade-up" data-aos-delay="100">Contact</h3>
            <a
              href="tel:+242064732923"
              data-aos="fade-up"
              data-aos-delay="200"><i class="fas fa-phone"></i> +242 06 473 29 23</a>
            <a
              href="mailto:contact@legrandprestige.fr"
              data-aos="fade-up"
              data-aos-delay="300"><i class="fas fa-envelope"></i> contact@legrandprestige.cg</a>
            <p data-aos="fade-up" data-aos-delay="400">
              <i class="fas fa-map-marker-alt"></i> 23 bis Rue Mankoussou<br />Brazzaville,
              Congo
            </p>
          </div>
          <div class="footer-section">
            <h3 data-aos="fade-up" data-aos-delay="100">Services</h3>
            <a href="#" data-aos="fade-up" data-aos-delay="200">Restaurant Gastronomique</a>
            <a href="#" data-aos="fade-up" data-aos-delay="300">Spa & Bien-être</a>
            <a href="#" data-aos="fade-up" data-aos-delay="400">Conciergerie</a>
            <a href="#" data-aos="fade-up" data-aos-delay="500">Centre de Fitness</a>
            <a href="#" data-aos="fade-up" data-aos-delay="600">Salles de Réunion</a>
          </div>
          <div class="footer-section">
            <h3 data-aos="fade-up" data-aos-delay="100">Informations</h3>
            <a href="#" data-aos="fade-up" data-aos-delay="200">Politique de confidentialité</a>
            <a href="#" data-aos="fade-up" data-aos-delay="300">Conditions générales</a>
            <a href="#" data-aos="fade-up" data-aos-delay="400">Mentions légales</a>
            <a href="#" data-aos="fade-up" data-aos-delay="500">Plan du site</a>
          </div>
        </div>
        <div class="footer-bottom">
          <p>
            &copy; 2024 Le Grand Prestige. Tous droits réservés. | Développé
            avec excellence
          </p>
        </div>
      </div>
    </footer>
  </main>
  <!-- Scripts -->
  <script src="./script/aos.min.js"></script>
  <script src="./script/splide.min.js"></script>
  <script src="./script/main.js"></script>

  <!-- Initialisation de AOS -->
  <script>
    AOS.init();
  </script>
  <style>
    /* Responsive images du carrousel Splide */
    .splide .card-img-top {
      width: 100%;
      height: 480px;
      object-fit: cover;
      border-radius: 12px 12px 0 0;
    }

    @media (max-width: 900px) {
      .splide .card-img-top {
        height: 110px;
      }
    }

    @media (max-width: 600px) {
      .splide .card-img-top {
        height: 65px;
      }
    }

    /* Responsive section apropos avec Bootstrap */
    .about {
      margin-top: 2rem;
      margin-bottom: 2rem;
    }

    .about-content {
      padding: 0.5rem 0.5rem 0.5rem 0;
    }

    .about-image img.main-image {
      width: 100%;
      max-width: 420px;
      height: auto;
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(0, 0, 0, 0.08);
    }

    @media (max-width: 900px) {
      .about-content {
        padding: 0.5rem 0;
      }

      .about-image img.main-image {
        max-width: 320px;
      }
    }

    @media (max-width: 600px) {
      .about-content {
        padding: 0.5rem 0;
        text-align: center;
      }

      .about-image img.main-image {
        max-width: 98vw;
      }
    }

    .mobile-menu {
      display: none;
      flex-direction: column;
      gap: 5px;
      cursor: pointer;
      width: 32px;
      height: 32px;
      justify-content: center;
      align-items: center;
    }

    .mobile-menu span {
      display: block;
      width: 28px;
      height: 4px;
      background: #222;
      border-radius: 2px;
    }

    /* Responsive section chambres avec Bootstrap */
    #chambres .container {
      padding: 0 8px;
    }

    #chambres .splide {
      width: 100%;
      min-width: 0;
    }

    #chambres .splide__track {
      width: 100%;
      min-width: 0;
    }

    #chambres .card {
      border-radius: 12px;
      box-shadow: 0 2px 12px rgba(0, 0, 0, 0.07);
      overflow: hidden;
      transition: transform 0.18s;
    }

    #chambres .card:hover {
      transform: translateY(-6px) scale(1.03);
      box-shadow: 0 6px 24px rgba(0, 0, 0, 0.13);
    }

    #chambres .card-img-top {
      width: 100%;
      height: 180px;
      object-fit: cover;
      border-radius: 12px 12px 0 0;
    }

    #chambres .card-title {
      font-size: 1.1rem;
      margin-bottom: 0.5rem;
    }

    #chambres .card-text {
      font-size: 0.98rem;
      color: #444;
    }

    @media (max-width: 900px) {
      #chambres .card-img-top {
        height: 120px;
      }

      .logo.playfair {
        font-size: 1.2rem !important;
        padding: 4px 0 !important;
      }

      .user-info span,
      .user-info {
        font-size: 0.95rem !important;
      }
    }

    @media (max-width: 600px) {
      #chambres .card-img-top {
        height: 90px;
      }

      .logo.playfair {
        font-size: 1rem !important;
      }

      .user-info span,
      .user-info {
        font-size: 0.85rem !important;
      }
    }

    @media (max-width: 900px) {
      .mobile-menu {
        display: flex !important;
      }

      .nav-menu,
      .cta-button[href="./chambre.php"] {
        display: none !important;
      }

      #chambres .splide__slide {
        min-width: 90vw;
        max-width: 98vw;
      }

      #chambres .carousel-items img {
        height: 140px;
      }

      .logo.playfair {
        font-size: 1.2rem !important;
        padding: 4px 0 !important;
      }

      .user-info span,
      .user-info {
        font-size: 0.95rem !important;
      }
    }

    @media (max-width: 600px) {
      #chambres .splide__slide {
        min-width: 98vw;
        max-width: 99vw;
      }

      #chambres .carousel-items img {
        height: 100px;
      }

      .logo.playfair {
        font-size: 1rem !important;
      }

      .user-info span,
      .user-info {
        font-size: 0.85rem !important;
      }
    }
  </style>

  <!-- Initialisation de AOS et menu mobile responsive -->
  <script>
    AOS.init();
    // Menu mobile responsive
    const mobileMenuBtn = document.getElementById('mobileMenuBtn');
    const mobileNav = document.getElementById('mobileNav');
    const closeMobileNav = document.getElementById('closeMobileNav');
    mobileMenuBtn.addEventListener('click', function() {
      mobileNav.style.display = 'flex';
      document.body.style.overflow = 'hidden';
    });
    closeMobileNav.addEventListener('click', function() {
      mobileNav.style.display = 'none';
      document.body.style.overflow = '';
    });
    // Fermer le menu si on clique en dehors
    mobileNav.addEventListener('click', function(e) {
      if (e.target === mobileNav) {
        mobileNav.style.display = 'none';
        document.body.style.overflow = '';
      }
    });
  </script>
</body>

</html>