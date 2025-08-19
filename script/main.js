// Gestion des onglets Utilisateur/Admin dans la modale d'authentification
document.addEventListener('DOMContentLoaded', function () {
  const tabUser = document.getElementById('tabUser');
  const tabAdmin = document.getElementById('tabAdmin');
  const loginForm = document.getElementById('loginForm');
  const adminLoginForm = document.getElementById('adminLoginForm');
  const registerForm = document.getElementById('registerForm');
  const loginError = document.getElementById('loginError');
  const adminLoginError = document.getElementById('adminLoginError');
  const registerError = document.getElementById('registerError');

  if (tabUser && tabAdmin) {
    tabUser.onclick = function () {
      tabUser.style.background = '';
      tabAdmin.style.background = '#d4af37';
      loginForm.style.display = '';
      adminLoginForm.style.display = 'none';
      registerForm.style.display = 'none';
      loginError.textContent = '';
      adminLoginError.textContent = '';
      registerError.textContent = '';
    };
    tabAdmin.onclick = function () {
      tabUser.style.background = '#d4af37';
      tabAdmin.style.background = '';
      loginForm.style.display = 'none';
      adminLoginForm.style.display = '';
      registerForm.style.display = 'none';
      loginError.textContent = '';
      adminLoginError.textContent = '';
      registerError.textContent = '';
    };
    // Par défaut, afficher l'onglet utilisateur
    tabUser.click();
  }

  // Gestion de la connexion admin (fusionnée)
  if (adminLoginForm) {
    adminLoginForm.onsubmit = function (e) {
      e.preventDefault();
      adminLoginError.textContent = '';
      const formData = new FormData(adminLoginForm);
      formData.append('action', 'login_admin');
      fetch('./php/auth.php', {
        method: 'POST',
        body: formData
      })
        .then(res => res.json())
        .then(data => {
          if (data.success && data.redirect) {
            window.location.href = data.redirect;
          } else {
            adminLoginError.textContent = data.message || 'Erreur de connexion admin';
          }
        })
        .catch(() => { adminLoginError.textContent = 'Erreur serveur'; });
    };
  }
});
document.addEventListener("DOMContentLoaded", function () {
  // Auth Modal Logic
  const authModal = document.getElementById('authModal');
  const openAuthModal = document.getElementById('openAuthModal');
  const closeAuthModal = document.getElementById('closeAuthModal');
  const loginForm = document.getElementById('loginForm');
  const registerForm = document.getElementById('registerForm');
  const showRegister = document.getElementById('showRegister');
  const showLogin = document.getElementById('showLogin');
  const loginError = document.getElementById('loginError');
  const registerError = document.getElementById('registerError');
  const logoutBtn = document.getElementById('logoutBtn');

  if (openAuthModal) {
    openAuthModal.onclick = function () {
      authModal.style.display = 'flex';
      loginForm.style.display = '';
      registerForm.style.display = 'none';
      loginError.textContent = '';
      registerError.textContent = '';
    };
  }
  if (closeAuthModal) {
    closeAuthModal.onclick = function () {
      authModal.style.display = 'none';
    };
  }
  if (showRegister) {
    showRegister.onclick = function (e) {
      e.preventDefault();
      loginForm.style.display = 'none';
      registerForm.style.display = '';
      loginError.textContent = '';
      registerError.textContent = '';
    };
  }
  if (showLogin) {
    showLogin.onclick = function (e) {
      e.preventDefault();
      loginForm.style.display = '';
      registerForm.style.display = 'none';
      loginError.textContent = '';
      registerError.textContent = '';
    };
  }
  if (loginForm) {
    loginForm.onsubmit = function (e) {
      e.preventDefault();
      loginError.textContent = '';
      const formData = new FormData(loginForm);
      formData.append('action', 'login');
      fetch('./php/auth.php', {
        method: 'POST',
        body: formData
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            location.reload();
          } else {
            loginError.textContent = data.message || 'Erreur de connexion';
          }
        })
        .catch(() => { loginError.textContent = 'Erreur serveur'; });
    };
  }
  if (registerForm) {
    registerForm.onsubmit = function (e) {
      e.preventDefault();
      registerError.textContent = '';
      const formData = new FormData(registerForm);
      formData.append('action', 'register');
      fetch('./php/auth.php', {
        method: 'POST',
        body: formData
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) {
            registerError.style.color = 'green';
            registerError.textContent = 'Inscription réussie, connectez-vous.';
            setTimeout(() => {
              registerError.textContent = '';
              loginForm.style.display = '';
              registerForm.style.display = 'none';
            }, 1200);
          } else {
            registerError.style.color = 'red';
            registerError.textContent = data.message || 'Erreur d\'inscription';
          }
        })
        .catch(() => { registerError.textContent = 'Erreur serveur'; });
    };
  }
  if (logoutBtn) {
    logoutBtn.onclick = function () {
      fetch('./php/auth.php', {
        method: 'POST',
        headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
        body: 'action=logout'
      })
        .then(res => res.json())
        .then(data => {
          if (data.success) location.reload();
        });
    };
  }
  // Fermer la modale si clic dehors
  if (authModal) {
    authModal.addEventListener('click', function (e) {
      if (e.target === authModal) authModal.style.display = 'none';
    });
  }
  // Création du carousel pour les meilleurs chambres de l'hotel
  new Splide("#rooms-slider", {
    type: "loop",
    perPage: 1,
    autoplay: true,
    interval: 3000,
  }).mount();

  // Création du carousel pour les avis clients
  new Splide("#avis_client", {
    type: "loop",
    perPage: 1,
    autoplay: true,
    interval: 3000,
  }).mount();

  // Initialisation des animations AOS
  AOS.init({
    duration: 800,
    offset: 100,
    once: true,
  });
});

// Fonction de réservation
function reserver(disponible) {
  const btn = event.currentTarget;
  let msg = btn.parentElement.querySelector(".reservation-message");
  if (msg) msg.remove();

  msg = document.createElement("div");
  msg.className = "reservation-message";
  msg.style.marginTop = "8px";
  msg.style.fontWeight = "bold";
  msg.style.fontSize = "1rem";

  if (disponible) {
    btn.style.background = "#179c3a";
    btn.style.color = "#fff";
    msg.textContent = "Chambre réservée avec succès !";
    msg.style.color = "#179c3a";
  } else {
    btn.style.background = "#c0392b";
    btn.style.color = "#fff";
    msg.textContent = "La chambre est actuellement indisponible.";
    msg.style.color = "#c0392b";
  }
  btn.parentElement.appendChild(msg);
  setTimeout(() => {
    btn.style.background = "";
    btn.style.color = "";
    msg.remove();
  }, 2000);
}

function reserverHotel() {
  const btn2 = event.currentTarget;
  let msg2 = btn2.parentElement.querySelector(".reservation-message");
  if (msg2) msg2.remove();

  msg2 = document.createElement("div");
  msg2.className = "reservation-message";
  msg2.style.marginTop = "8px";
  msg2.style.fontWeight = "bold";
  msg2.style.fontSize = "1rem";
  msg2.textContent = "Recherche des chambres disponibles...";
  msg2.style.color = "#1a2332";
  btn2.parentElement.appendChild(msg2);

  setTimeout(() => {
    msg2.textContent = "";
    window.location.href = "reservation.html";
  }, 1800);
}

document.querySelector(".mobile-menu").addEventListener("click", function () {
  this.classList.toggle("active");
  document.querySelector(".nav-menu").classList.toggle("active");
});
