<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>A propos de nous</title>
    <link href="style.css" rel="stylesheet">
    <link href="styles.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
         body {
            font-family: 'Arial', sans-serif;
            background-color: #f3f3f3;
            margin: 0;
            padding: 0;
        }

        /* Modern Header Navigation Styling with Animations */
        .navbar {
            background-color: #ffffff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            padding: 1rem 2rem;
            position: fixed;
            width: 100%;
            top: 0;
            z-index: 1000;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: background-color 0.3s ease;
        }

        .navbar:hover {
            background-color: #f0f0f0;
        }

        .navbar-brand {
            font-size: 24px;
            font-weight: bold;
            color: #ffcc00;
            text-transform: uppercase;
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.1);
        }

        .navbar-nav {
            display: flex;
            gap: 20px;
        }

        .navbar-nav .nav-link {
            color: #007bff;
            text-transform: uppercase;
            font-size: 16px;
            font-weight: bold;
            padding: 0.5rem 1rem;
            transition: color 0.3s, background-color 0.3s, transform 0.3s;
            text-decoration: none;
            position: relative;
        }

        .navbar-nav .nav-link:hover {
            color: #ffffff;
            background-color: #ffaa00;
            border-radius: 5px;
            transform: translateY(-3px);
        }

        .navbar-nav .nav-link::after {
            content: '';
            position: absolute;
            left: 0;
            bottom: -5px;
            width: 100%;
            height: 3px;
            background-color: #ffaa00;
            transform: scaleX(0);
            transition: transform 0.3s ease;
        }

        .navbar-nav .nav-link:hover::after {
            transform: scaleX(1);
        }

        .login-button {
            background-color: #ffcc00;
            color: #ffffff;
            text-transform: uppercase;
            padding: 10px 20px;
            border-radius: 5px;
            font-weight: bold;
            text-decoration: none;
            transition: background-color 0.3s ease, box-shadow 0.3s ease, transform 0.3s;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.1);
        }

        .login-button:hover {
            background-color: #ffaa00;
            box-shadow: 0 6px 15px rgba(0, 0, 0, 0.2);
            transform: translateY(-3px);
        }

        /* Responsive Styling for Navbar */
        @media (max-width: 992px) {
            .navbar-nav {
                flex-direction: column;
                gap: 10px;
                background-color: #ffffff;
                padding: 1rem;
                position: absolute;
                top: 70px;
                right: 0;
                width: 100%;
                box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
                display: none;
            }

            .navbar-toggler {
                display: block;
                border: none;
                background: none;
            }

            .navbar-toggler-icon {
                font-size: 24px;
                color: #333;
            }

            .navbar-collapse.show {
                display: block;
                animation: fadeIn 0.5s ease;
            }
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
            }
            100% {
                opacity: 1;
            }
        }

        .about-us-section {
            padding: 100px 20px;
            background: linear-gradient(to bottom, #ffffff, #f3f3f3);
            text-align: center;
            position: relative;
            overflow: hidden;
        }

        .about-us-section::before {
            content: "";
            position: absolute;
            top: -50%;
            left: -50%;
            width: 200%;
            height: 200%;
            background: radial-gradient(circle, rgba(255, 204, 0, 0.2), transparent);
            animation: rotateBackground 30s linear infinite;
        }

        @keyframes rotateBackground {
            0% {
                transform: rotate(0deg);
            }
            100% {
                transform: rotate(360deg);
            }
        }

        .about-us-section .container {
            display: flex;
            flex-wrap: wrap;
            align-items: center;
            justify-content: space-between;
            animation: fadeInContainer 1s ease;
        }

        @keyframes fadeInContainer {
            0% {
                opacity: 0;
                transform: translateY(50px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .about-us-section h2 {
            color: #333;
            margin-bottom: 40px;
            font-size: 50px;
            font-weight: bold;
            animation: fadeInTitle 1s ease;
            position: relative;
        }

        .about-us-section h2::after {
            content: '';
            position: absolute;
            left: 50%;
            bottom: -10px;
            width: 100px;
            height: 5px;
            background-color: #ffcc00;
            transform: translateX(-50%);
            animation: underline 1.5s ease;
        }

        @keyframes underline {
            0% {
                width: 0;
            }
            100% {
                width: 100px;
            }
        }

        .about-us-section p {
            color: #555;
            font-size: 20px;
            line-height: 1.8;
            margin-bottom: 20px;
            text-align: justify;
            animation: fadeInTextAbout 1.2s ease;
        }

        @keyframes fadeInTextAbout {
            0% {
                opacity: 0;
            }
            100% {
                opacity: 1;
            }
        }

        .about-us-section .about-text {
            flex: 1;
            max-width: 50%;
            padding: 20px;
            animation: slideInLeft 1.5s ease;
        }

        @keyframes slideInLeft {
            0% {
                opacity: 0;
                transform: translateX(-50px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .about-us-section .about-image {
            flex: 1;
            max-width: 50%;
            padding: 20px;
            animation: slideInRight 1.5s ease;
        }

        @keyframes slideInRight {
            0% {
                opacity: 0;
                transform: translateX(50px);
            }
            100% {
                opacity: 1;
                transform: translateX(0);
            }
        }

        .about-us-section .about-image img {
            width: 100%;
            border-radius: 20px;
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.3);
            transition: transform 0.3s ease;
        }

        .about-us-section .about-image img:hover {
            transform: scale(1.05) rotate(-2deg);
        }

        .about-us-section .about-btn {
            display: inline-block;
            padding: 15px 35px;
            background: linear-gradient(to right, #007bff, #00c6ff);
            color: #ffffff;
            text-transform: uppercase;
            border-radius: 50px;
            font-weight: bold;
            text-decoration: none;
            transition: background-color 0.3s ease, transform 0.3s ease;
            animation: fadeInButton 2s ease;
        }

        .about-us-section .about-btn:hover {
            background: linear-gradient(to right, #0056b3, #0091ea);
            transform: translateY(-5px) scale(1.1);
        }

        @keyframes fadeInButton {
            0% {
                opacity: 0;
                transform: translateY(20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        @media (max-width: 768px) {
            .about-us-section .container {
                flex-direction: column;
            }

            .about-us-section .about-text,
            .about-us-section .about-image {
                max-width: 100%;
            }
        }
    </style>
</head>
<body>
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
<section class="about-us-section">
        <div class="container">
            <div class="about-text">
                <h2>Qui sommes-nous ?</h2>
                <p>Notre plateforme est conçue pour simplifier vos démarches administratives. Avec notre système en ligne sécurisé, vous pouvez facilement soumettre une demande d'extrait de naissance et suivre l'état de traitement jusqu'au téléchargement du document final.</p>
                <p>Nous nous engageons à offrir un service rapide, fiable et accessible à tous, quel que soit votre emplacement. Nous visons à offrir une expérience utilisateur fluide et un accès facilité aux services publics essentiels.</p>
                <a href="about.php" class="about-btn">En savoir plus</a>
            </div>
            <div class="about-image">
                <img src="gh.jpg" alt="Notre équipe">
            </div>
        </div>
    </section>
    
</body>
</html>