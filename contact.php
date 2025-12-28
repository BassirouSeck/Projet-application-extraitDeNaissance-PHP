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