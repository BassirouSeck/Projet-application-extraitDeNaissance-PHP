<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php'); // Assurez-vous que ce fichier contient les bonnes informations de connexion à la base de données.

if (isset($_POST['login'])) {
    $appId = $_POST['appId']; // Récupère l'ApplicationId du formulaire
    $password = md5($_POST['password']); // Hash le mot de passe avec MD5

    // Vérifiez d'abord si l'ApplicationId existe dans tblapplication
    $sql = "SELECT ID FROM tblapplication WHERE ApplicationId=:appId";
    $query = $dbh->prepare($sql);
    $query->bindParam(':appId', $appId, PDO::PARAM_STR);
    $query->execute();

    if ($query->rowCount() > 0) {
        // L'ApplicationId est valide, maintenant vérifiez le mot de passe dans tbluser
        $sql = "SELECT ID FROM tbluser WHERE ApplicationId=:appId AND Password=:password";
        $query = $dbh->prepare($sql);
        $query->bindParam(':appId', $appId, PDO::PARAM_STR);
        $query->bindParam(':password', $password, PDO::PARAM_STR);
        $query->execute();
        
        // Vérifie si l'utilisateur existe
        if ($query->rowCount() > 0) {
            $result = $query->fetch(PDO::FETCH_OBJ);
            $_SESSION['obcsuid'] = $result->ID; // Stocke l'ID de l'utilisateur dans la session
            $_SESSION['login'] = $appId; // Stocke l'ApplicationId dans la session
            echo "<script type='text/javascript'> document.location ='dashboard.php'; </script>"; // Redirige vers le tableau de bord
        } else {
            echo "<script>alert('Mot de passe invalide');</script>"; // Affiche un message d'erreur
        }
    } else {
        echo "<script>alert('ID de l\'application invalide');</script>"; // Affiche un message d'erreur
    }
}
?>
<!doctype html>
<html lang="en">

<head>
    <title>Login | Online Birth Certificate System</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i,800" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: linear-gradient(135deg, #6b9cff, #ff758c);
            font-family: 'Open Sans', sans-serif;
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .login-form-area {
            background: #ffffff;
            box-shadow: 0px 4px 20px rgba(0, 0, 0, 0.1);
            border-radius: 20px;
            padding: 30px;
            max-width: 450px;
            width: 100%;
            text-align: center;
        }

        .login-title h1 {
            color: #ff758c;
            font-size: 28px;
            margin-bottom: 30px;
        }

        .login-input-area input {
            border: none;
            background: #f4f4f4;
            border-radius: 10px;
            padding: 15px;
            width: 100%;
            margin-bottom: 20px;
            font-size: 16px;
            outline: none;
            transition: background-color 0.3s ease;
        }

        .login-input-area input:focus {
            background-color: #e6e6e6;
        }

        .login-button-pro button {
            background: linear-gradient(135deg, #6b9cff, #ff758c);
            border: none;
            color: #fff;
            border-radius: 50px;
            padding: 15px 30px;
            font-size: 16px;
            cursor: pointer;
            transition: box-shadow 0.3s ease, transform 0.3s ease;
        }

        .login-button-pro button:hover {
            box-shadow: 0px 10px 20px rgba(0, 0, 0, 0.2);
            transform: translateY(-3px);
        }

        .forgot-password a,
        .login-footer a {
            color: #6b9cff;
            text-decoration: none;
            font-weight: 600;
        }

        .forgot-password a:hover,
        .login-footer a:hover {
            text-decoration: underline;
        }

        .login-footer {
            margin-top: 20px;
        }

        .login-footer p {
            margin-bottom: 5px;
        }

        /* Animation for login form */
        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: scale(0.9);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        .login-form-area {
            animation: fadeIn 0.5s ease-in-out;
        }
    </style>
</head>

<body>
    <div class="login-form-area">
        <form class="adminpro-form" method="post" name="login">
            <div class="login-title">
                <h1>Formulaire de l'Utilisateur</h1>
            </div>

            <div class="login-input-area">
                <input type="text" name="appId" maxlength="10" pattern="[0-9]+" placeholder="Numero du registre" required="true"> <!-- Champ pour Application ID -->
                <i class="fa fa-id-card login-user" aria-hidden="true"></i>
            </div>

            <div class="login-input-area">
                <input type="password" name="password" placeholder="Mot de passe" required="true">
                <i class="fa fa-lock login-user"></i>
            </div>

            <div class="forgot-password">
                <a href="forgot-password.php">Mot de passe oublié?</a>
            </div>

            <div class="login-button-pro">
                <button type="submit" name="login">Se Connecter</button>
            </div>

            <div class="login-footer">
                <p><a href="register.php">Vous n'avez pas de compte ? S'inscrire</a></p>
                <p><a href="../index.php">Retour à l'accueil</a></p>
            </div>
        </form>
    </div>

    <!-- jquery -->
    <script src="js/vendor/jquery-1.11.3.min.js"></script>
    <!-- bootstrap JS -->
    <script src="js/bootstrap.min.js"></script>
</body>

</html>
