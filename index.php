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
  <link rel="stylesheet" href="./css/bootstrap.css" />
</head>

<body>
  <!-- Header -->
  <header id="header" data-aos="fade-down">
    <nav class="nav-container" aria-label="Navigation principale">
      <a href="#" class="logo playfair">Le Grand Prestige</a>
      <ul class="nav-menu">
        <li><a href="#accueil">Accueil</a></li>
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
          <li><a href="#accueil" style="color:#fff;font-size:1.5rem;">Accueil</a></li>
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
    <section id="accueil" class="hero">
      <div class="hero-content">

        <?php
        include("php/config.php");
        if (isset($_POST['submit'])) {
          $arriver = $_POST['arriver'];
          $depart = $_POST['depart'];
          $chambre = $_POST['chambre'];
          $inviter = $_POST['inviter'];
          $nom = $_POST['nom'];
          $email = $_POST['email'];

          //verification de Email unique

          $verifie_base = mysqli_query($con, "SELECT Email from informations where Email='$email' ");

          if (mysqli_num_rows($verifie_base) != 0) {
          } else {
            mysqli_query($con, "INSERT into informations(Arriver,Depart,Inviter,Chambre,Nom,Email) value ('$arriver','$depart','$inviter','$chambre','$nom','$email')") or die("erreure d'aucurance");
          }
        } else {
        }






        ?>
        <h1 class="playfair" data-aos="fade-up" data-aos-delay="100">
          Bienvenue à l’Hôtel le grand Prestige
        </h1>
        <p data-aos="fade-up" data-aos-delay="200">
          Votre confort, notre priorité <br />Profitez d’un séjour inoubliable
          dans un cadre élégant et apaisant.
        </p>

        <form action="" method="post" class="booking-form"
          data-aos="fade-up"
          data-aos-delay="400">
          <div class="form-group" data-aos="fade-up" data-aos-delay="500">
            <label for="arriver">Arriver</label>
            <input type="date" name="arriver" id="arriver" autocomplete="off" required>
          </div>

          <div class="form-group" data-aos="fade-up" data-aos-delay="600">
            <label for="depart">Depart</label>
            <input type="date" name="depart" id="depart" autocomplete="off" required>
          </div>

          <div class="form-group" data-aos="fade-up" data-aos-delay="700">
            <label for="inviter">Inviter</label>
            <input type="number" name="inviter" id="inviter" autocomplete="off" required>
          </div>

          <div class="form-group" data-aos="fade-up" data-aos-delay="800">
            <label for="chambre">Chambre</label>
            <input type="number" name="chambre" id="chambre" autocomplete="off" required>
          </div>

          <div class="form-group" data-aos="fade-up" data-aos-delay="800">
            <label for="nom">Nom</label>
            <input type="text" name="nom" id="nom" autocomplete="off" required>
          </div>

          <div class="form-group" data-aos="fade-up" data-aos-delay="800">
            <label for="email">Email</label>
            <input type="text" name="email" id="email" autocomplete="off" required>
          </div>

          <div class="field">

            <input type="submit" name="submit" class="book-btn btn-content"
              data-aos="fade-up"
              data-aos-delay="900" id="submit" class="btn" value="Envoyer" onclick="reserverHotel()" required>
          </div>

        </form>

      </div>
    </section>

    <!-- Chambres -->
    <section id="chambres" class="section rooms">
      <div class="container">
        <h2 class="section-title playfair" data-aos="fade-up" data-aos-delay="100">
          Nos meilleurs Chambres
        </h2>
        <p class="section-subtitle" data-aos="fade-up" data-aos-delay="300">
          Chaque chambre est un sanctuaire de luxe et de confort, conçu pour
          vous offrir une expérience inoubliable.
        </p>
        <div class="splide" id="rooms-slider" data-aos="fade-up" data-aos-delay="500">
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
        <div class="discover-room" data-aos="fade-up" data-aos-delay="400">
          <button class="cta-button discover">
            <p>Découvrir plus de chambres</p>
            <svg viewBox="0 0 24 24" aria-hidden="true" style="height: 30px">
              <path d="M5 12h14M13 6l6 6-6 6" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" fill="none" />
            </svg>
          </button>
        </div>
      </div>
    </section>

    <!-- À propos -->
    <section id="apropos" class="section appropos">
      <div class="container">
        <div class="row align-items-center g-4 about">
          <div class="col-12 col-md-6" data-aos="fade-right" data-aos-delay="100">
            <div class="about-content">
              <h2 class="playfair">L'Art de Vivre à la Congolaise</h2>
              <p>
                Depuis 1895, Le Grand Prestige incarne l'excellence de
                l'hôtellerie Congolaise. Situé au cœur de Brazzaville, notre
                établissement allie tradition et modernité pour offrir à nos
                hôtes une expérience unique et mémorable.
              </p>
              <p>
                Chaque détail de notre hôtel a été pensé pour créer une
                atmosphère d'exception, où le raffinement se mêle à la chaleur
                de l'accueil congolais. Nos équipes passionnées mettent leur
                expertise au service de votre confort et de votre bien-être.
              </p>
              <p>
                Découvrez un patrimoine architectural préservé, des chambres et
                suites somptueuses, une gastronomie d'excellence et des services
                personnalisés qui font de chaque séjour un moment privilégié.
              </p>
            </div>
          </div>
          <div class="col-12 col-md-6 d-flex justify-content-center" data-aos="fade-left" data-aos-delay="300">
            <div class="about-image w-100" style="max-width:420px;">
              <img
                src="./img/bg1.jpg"
                class="main-image img-fluid rounded shadow"
                alt="Façade de l'hôtel Le Grand Prestige à Brazzaville" />
            </div>
          </div>
        </div>
      </div>
    </section>

    <!-- Témoignages -->
    <section id="temoignages" class="section">
      <div class="container">


        <h2
          class="section-title playfair"
          data-aos="fade-up"
          data-aos-delay="200">
          Témoignages clients
        </h2>
        <p class="section-subtitle" data-aos="fade-up" data-aos-delay="400">
          Découvrez les avis de nos hôtes qui ont vécu une expérience
          exceptionnelle
        </p>
        <h1>envoyer votre commentaire vous aussi</h1>

        <div
          class="splide"
          id="avis_client"
          data-aos="fade-up"
          data-aos-delay="600">
          <div class="splide__track">
            <ul class="splide__list">
              <!-- Listes des avis client -->
              <li class="splide__slide">
                <div>
                  <div class="info-person">
                    <!-- SVG avatar gris -->
                    <svg
                      width="48"
                      height="48"
                      viewBox="0 0 48 48"
                      fill="none"
                      xmlns="http://www.w3.org/2000/svg"
                      aria-label="Photo de profil générique">
                      <circle cx="24" cy="24" r="24" fill="#d1d5db" />
                      <ellipse
                        cx="24"
                        cy="20"
                        rx="10"
                        ry="10"
                        fill="#b0b4b9" />
                      <ellipse
                        cx="24"
                        cy="38"
                        rx="16"
                        ry="8"
                        fill="#b0b4b9" />
                    </svg>
                    <h3>Sophie M. – ⭐⭐⭐⭐⭐</h3>
                  </div>
                  <p>
                    “Un accueil chaleureux, une chambre propre et calme. J’ai
                    adoré le petit déjeuner servi en terrasse !”
                  </p>
                </div>
              </li>
              <li class="splide__slide">
                <div>
                  <div class="info-person">
                    <svg
                      width="48"
                      height="48"
                      viewBox="0 0 48 48"
                      fill="none"
                      xmlns="http://www.w3.org/2000/svg"
                      aria-label="Photo de profil générique">
                      <circle cx="24" cy="24" r="24" fill="#d1d5db" />
                      <ellipse
                        cx="24"
                        cy="20"
                        rx="10"
                        ry="10"
                        fill="#b0b4b9" />
                      <ellipse
                        cx="24"
                        cy="38"
                        rx="16"
                        ry="8"
                        fill="#b0b4b9" />
                    </svg>
                    <h3>Jean B. – ⭐⭐⭐⭐</h3>
                  </div>
                  <p>
                    “Emplacement idéal en centre-ville. Personnel aimable,
                    seul bémol : le parking est un peu étroit.”
                  </p>
                </div>
              </li>
              <li class="splide__slide">
                <div>
                  <div class="info-person">
                    <svg
                      width="48"
                      height="48"
                      viewBox="0 0 48 48"
                      fill="none"
                      xmlns="http://www.w3.org/2000/svg"
                      aria-label="Photo de profil générique">
                      <circle cx="24" cy="24" r="24" fill="#d1d5db" />
                      <ellipse
                        cx="24"
                        cy="20"
                        rx="10"
                        ry="10"
                        fill="#b0b4b9" />
                      <ellipse
                        cx="24"
                        cy="38"
                        rx="16"
                        ry="8"
                        fill="#b0b4b9" />
                    </svg>
                    <h3>Laura C. – ⭐⭐⭐⭐⭐</h3>
                  </div>
                  <p>
                    “Tout était parfait ! Mention spéciale pour le spa et le
                    room service rapide.”
                  </p>
                </div>
              </li>
              <li class="splide__slide">
                <div>
                  <div class="info-person">
                    <svg
                      width="48"
                      height="48"
                      viewBox="0 0 48 48"
                      fill="none"
                      xmlns="http://www.w3.org/2000/svg"
                      aria-label="Photo de profil générique">
                      <circle cx="24" cy="24" r="24" fill="#d1d5db" />
                      <ellipse
                        cx="24"
                        cy="20"
                        rx="10"
                        ry="10"
                        fill="#b0b4b9" />
                      <ellipse
                        cx="24"
                        cy="38"
                        rx="16"
                        ry="8"
                        fill="#b0b4b9" />
                    </svg>
                    <h3>David L. – ⭐⭐⭐⭐⭐</h3>
                  </div>
                  <p>
                    “Je voyage beaucoup pour le travail, et cet hôtel reste
                    l’un de mes préférés. Très professionnel.”
                  </p>
                </div>
              </li>
              <li class="splide__slide">
                <div>
                  <div class="info-person">
                    <svg
                      width="48"
                      height="48"
                      viewBox="0 0 48 48"
                      fill="none"
                      xmlns="http://www.w3.org/2000/svg"
                      aria-label="Photo de profil générique">
                      <circle cx="24" cy="24" r="24" fill="#d1d5db" />
                      <ellipse
                        cx="24"
                        cy="20"
                        rx="10"
                        ry="10"
                        fill="#b0b4b9" />
                      <ellipse
                        cx="24"
                        cy="38"
                        rx="16"
                        ry="8"
                        fill="#b0b4b9" />
                    </svg>
                    <h3>Nathalie P. – ⭐⭐⭐⭐</h3>
                  </div>
                  <p>
                    “L’hôtel est magnifique et très bien décoré. J’aurais aimé
                    un choix plus large au petit déjeuner, mais c’était
                    délicieux.”
                  </p>
                </div>
              </li>
              <li class="splide__slide">
                <div>
                  <div class="info-person">
                    <svg
                      width="48"
                      height="48"
                      viewBox="0 0 48 48"
                      fill="none"
                      xmlns="http://www.w3.org/2000/svg"
                      aria-label="Photo de profil générique">
                      <circle cx="24" cy="24" r="24" fill="#d1d5db" />
                      <ellipse
                        cx="24"
                        cy="20"
                        rx="10"
                        ry="10"
                        fill="#b0b4b9" />
                      <ellipse
                        cx="24"
                        cy="38"
                        rx="16"
                        ry="8"
                        fill="#b0b4b9" />
                    </svg>
                    <h3>Marc T. – ⭐⭐⭐⭐⭐</h3>
                  </div>
                  <p>
                    “Excellent rapport qualité-prix. Le personnel est vraiment
                    aux petits soins.”
                  </p>
                </div>
              </li>
              <li class="splide__slide">
                <div>
                  <div class="info-person">
                    <svg
                      width="48"
                      height="48"
                      viewBox="0 0 48 48"
                      fill="none"
                      xmlns="http://www.w3.org/2000/svg"
                      aria-label="Photo de profil générique">
                      <circle cx="24" cy="24" r="24" fill="#d1d5db" />
                      <ellipse
                        cx="24"
                        cy="20"
                        rx="10"
                        ry="10"
                        fill="#b0b4b9" />
                      <ellipse
                        cx="24"
                        cy="38"
                        rx="16"
                        ry="8"
                        fill="#b0b4b9" />
                    </svg>
                    <h3>Inès R. – ⭐⭐⭐⭐⭐</h3>
                  </div>
                  <p>
                    “J’ai passé un week-end romantique inoubliable. Tout était
                    parfait : la chambre, la vue, le calme.”
                  </p>
                </div>
              </li>
              <li class="splide__slide">
                <div>
                  <div class="info-person">
                    <svg
                      width="48"
                      height="48"
                      viewBox="0 0 48 48"
                      fill="none"
                      xmlns="http://www.w3.org/2000/svg"
                      aria-label="Photo de profil générique">
                      <circle cx="24" cy="24" r="24" fill="#d1d5db" />
                      <ellipse
                        cx="24"
                        cy="20"
                        rx="10"
                        ry="10"
                        fill="#b0b4b9" />
                      <ellipse
                        cx="24"
                        cy="38"
                        rx="16"
                        ry="8"
                        fill="#b0b4b9" />
                    </svg>
                    <h3>Thomas D. – ⭐⭐⭐⭐</h3>
                  </div>
                  <p>
                    “Confort au top, literie parfaite. Le restaurant propose
                    de très bons plats faits maison.”
                  </p>
                </div>
              </li>
            </ul>
          </div>
        </div>
      </div>
    </section>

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
  <script src="./script/bootstrap.js"></script>

  <style>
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