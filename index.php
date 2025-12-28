<!DOCTYPE html>
<html lang="fr">

<head>
    <title>Page d'accueil - Système de certificat de naissance en ligne</title>

    <!-- Core Stylesheet -->
    <link href="style.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">

    
</head>

<body>
    <!-- Header Area Start -->
    <nav class="navbar navbar-expand-lg">
        <a class="navbar-brand" href="#"><img src="mairiee.jpg" alt="Logo" style="height: 40px;"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
            aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"><i class="fas fa-bars"></i></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php" style="color: #007bff;">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="apropos.php" style="color: #007bff;">A propos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="process.php" style="color: #007bff;">Processus</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="part.php" style="color: #007bff;">Nos partenaires</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact.php" style="color: #007bff;">Contact</a>
                </li>
            </ul>
        </div>
        <a href="user/login.php" class="login-button">Connexion</a>
    </nav>

    <!-- Hero Area Start -->
    <div class="fancy-hero-area bg-img bg-overlay animated-img" style="background-image: url('img/R (1).png');">
        <div class="hero-content">
            <h1>Bienvenue dans la plateforme de demande des extraits de naissance</h1>
            <p>Une plateforme simple, rapide et sécurisée pour soumettre vos demandes d'extraits de naissance en ligne.</p>
            <button class="hero-button" onclick="window.location.href='user/login.php'">Faites votre demande</button>
        </div>
    </div>
    <!-- Hero Area End -->

    <!-- About Us Section Start -->
    <section class="about-us-section">
        <div class="container">
            <div class="about-text">
                <h2>Qui sommes-nous ?</h2>
                <p>Notre plateforme est conçue pour simplifier vos démarches administratives. Avec notre système en ligne sécurisé, vous pouvez facilement soumettre une demande d'extrait de naissance et suivre l'état de traitement jusqu'au téléchargement du document final.</p>
                <p>Nous nous engageons à offrir un service rapide, fiable et accessible à tous, quel que soit votre emplacement. Nous visons à offrir une expérience utilisateur fluide et un accès facilité aux services publics essentiels.</p>
                <a href="about.php" class="about-btn">En savoir plus</a>
            </div>
            <div class="about-image">
                <img src="channels4_profile.jpg" alt="Notre équipe" height = 150px width=150px>
            </div>
        </div>
    </section>
    <!-- About Us Section End -->
     <!-- Process Section Start -->
    <section class="process-section">
        <h2>Processus en trois étapes simples</h2>
        <div class="process-steps">
            <div class="process-step">
                <div class="icon-container">
                    <img src="ff.jpg" alt="Soumettez votre demande">
                </div>
                <h3>1. Soumettez votre demande</h3>
                <p>Remplissez facilement le formulaire en ligne et soumettez votre demande d'extrait de naissance.</p>
            </div>
            <div class="process-step">
                <div class="icon-container">
                    <img src="v.jpg" alt="Suivez l’état de votre demande">
                </div>
                <h3>2. Suivez l’état de votre demande</h3>
                <p>Consultez l'état de traitement de votre demande en temps réel via notre plateforme.</p>
            </div>
            <div class="process-step">
                <div class="icon-container">
                    <img src="d.jpg" alt="Téléchargez votre extrait">
                </div>
                <h3>3. Téléchargez votre extrait</h3>
                <p>Une fois approuvée, téléchargez votre extrait de naissance en un seul clic.</p>
            </div>
        </div>
    </section>
    <!-- Process Section End -->
    <section class="partners-section">
    <h2>Nos Partenaires</h2>
    
    <div class="banner-container">
    <div class="banner">
        <img  src="ana.png" alt="Partenaire 1" >
        <img src="cefas.jpg" alt="Partenaire 2">
        <img src="mai.jpg" alt="Partenaire 3">
        <img src="force.jpg" alt="Partenaire 4">
        <img src="comm.jpg" alt="Partenaire 5">
        <img src="ftp.jpg" alt="Partenaire 6">
        <img src="R1.jpg" alt="Partenaire 7">
    </div>
</div>

</div>

</section>
<!-- News Section Start -->

<!-- News Section End -->
<section class="contact-section">
  <div class="container">
    <h2 class="contact-title">Contactez-nous</h2>
    <p class="contact-description">N'hésitez pas à nous contacter pour toute question ou demande d'information.</p>
    <form class="contact-form">
      <div class="form-group">
        <input type="text" class="form-input" id="name" placeholder="Votre nom" required>
      </div>
      <div class="form-group">
        <input type="email" class="form-input" id="email" placeholder="Votre email" required>
      </div>
      <div class="form-group">
        <textarea class="form-input" id="message" rows="5" placeholder="Votre message" required></textarea>
      </div>
      <button type="submit" class="submit-button">Envoyer</button>
    </form>
  </div>
</section>
<!-- Footer Section -->
<footer class="footer-section">
  <div class="footer-container">
    <div class="footer-content">
      <div class="footer-about">
        <h3>À Propos</h3>
        <p>Nous sommes engagés à fournir des services de qualité et sommes toujours là pour répondre à vos besoins.</p>
      </div>
      <div class="footer-links">
        <h3>Liens Rapides</h3>
        <ul>
          <li><a href="#">Accueil</a></li>
          <li><a href="#">Services</a></li>
          <li><a href="#">Contact</a></li>
          <li><a href="#">À Propos</a></li>
        </ul>
      </div>
      <div class="footer-social">
        <h3>Suivez-nous</h3>
        <div class="social-icons">
          <a href="#" class="social-icon"><i class="fab fa-facebook-f"></i></a>
          <a href="#" class="social-icon"><i class="fab fa-twitter"></i></a>
          <a href="#" class="social-icon"><i class="fab fa-instagram"></i></a>
          <a href="#" class="social-icon"><i class="fab fa-linkedin-in"></i></a>
        </div>
      </div>
    </div>
    <div class="footer-bottom">
      <p>&copy; 2024 Tous droits réservés | Créé avec <span>&hearts;</span> par Bassirou Seck et Mody Konaté</p>
    </div>
  </div>
</footer>

    <!-- Other Sections Here -->
     
    
    <!-- jQuery and other scripts -->
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.6/dist/umd/popper.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.min.js"></script>
</body>

</html>