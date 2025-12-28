<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link href="style.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f8f9fa; /* Couleur de fond douce */
        }

        .navbar {
            background-color: #007bff; /* Couleur de la barre de navigation */
        }

        .navbar-brand img {
            height: 40px; /* Ajustement de la taille du logo */
        }

        .navbar-nav .nav-link {
            color: white; /* Couleur des liens de navigation */
        }

        .partners-section {
            padding: 20px;
            text-align: center; /* Centre le texte */
        }

        .partners-section h2 {
            margin-bottom: 30px; /* Espace sous le titre */
            font-size: 2em; /* Taille de police du titre */
        }

        .banner-container {
            display: flex;
            flex-wrap: wrap; /* Permet d'afficher plusieurs lignes d'images */
            justify-content: center; /* Centre les images horizontalement */
            gap: 10px; /* Espace entre les images */
        }

        .banner img {
            height: 100px; /* Ajustement de la taille des images */
            border-radius: 8px; /* Bords arrondis pour les images */
            box-shadow: 0 2px 5px rgba(0, 0, 0, 0.2); /* Ombre autour des images */
        }

        .login-button {
            margin-left: auto; /* Aligne le bouton à droite */
            padding: 10px 15px; /* Padding pour le bouton */
            background-color: #28a745; /* Couleur du bouton */
            color: white; /* Couleur du texte du bouton */
            border: none; /* Pas de bordure */
            border-radius: 5px; /* Bords arrondis */
            text-decoration: none; /* Pas de soulignement */
        }

        .login-button:hover {
            background-color: #218838; /* Couleur au survol */
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg">
        <a class="navbar-brand" href="#"><img src="mairiee.jpg" alt="Logo"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavAltMarkup"
            aria-controls="navbarNavAltMarkup" aria-expanded="false" aria-label="Toggle navigation">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNavAltMarkup">
            <ul class="navbar-nav">
                <li class="nav-item">
                    <a class="nav-link active" href="index.php">Accueil</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="apropos.php">A propos</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="process.php">Processus</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="part.php">Nos partenaires</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact.php">Contact</a>
                </li>
            </ul>
        </div>
        <a href="user/login.php" class="login-button">Connexion</a>
    </nav>
    
    <section class="partners-section">
        <h2>Nos Partenaires</h2>
        <div class="banner-container">
            <div class="banner">
                <img src="ana.png" alt="Partenaire 1">
                <img src="cefas.jpg" alt="Partenaire 2">
                <img src="mai.jpg" alt="Partenaire 3">
                <img src="force.jpg" alt="Partenaire 4">
                <img src="comm.jpg" alt="Partenaire 5">
                <img src="ftp.jpg" alt="Partenaire 6">
                <img src="R1.jpg" alt="Partenaire 7">
            </div>
        </div>
    </section>

    <footer class="text-center py-4">
        <p>&copy; 2024. Tous droits réservés.</p>
        <a href="#" class="text-decoration-none">Politique de confidentialité</a> |
        <a href="#" class="text-decoration-none">Conditions d'utilisation</a>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
