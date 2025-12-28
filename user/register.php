<?php 
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if (isset($_POST['submit'])) {
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $add = $_POST['address'];
    $num_app = $_POST['num_app']; // Récupérer le numéro de registre
    $password = md5($_POST['password']);

    // Vérifier si le numéro de registre existe dans tblapplication
    $appCheck = "SELECT ApplicationId FROM tblapplication WHERE ApplicationId=:num_app";
    $appQuery = $dbh->prepare($appCheck);
    $appQuery->bindParam(':num_app', $num_app, PDO::PARAM_STR);
    $appQuery->execute();

    if ($appQuery->rowCount() > 0) {
        // Le numéro de registre existe, procéder à l'inscription
        $ret = "SELECT FirstName FROM tbluser WHERE FirstName=:fname AND LastName=:lname";
        $query = $dbh->prepare($ret);
        $query->bindParam(':fname', $fname, PDO::PARAM_STR);
        $query->bindParam(':lname', $lname, PDO::PARAM_STR);
        $query->execute();
        
        if ($query->rowCount() == 0) {
            // Gérer l'upload de l'image
            $target_dir = "uploads/"; // Dossier pour stocker les images
            $target_file = $target_dir . basename($_FILES["profileImage"]["name"]);
            $uploadOk = 1;
            $imageFileType = strtolower(pathinfo($target_file, PATHINFO_EXTENSION));
            
            // Vérifiez si le fichier est une image
            $check = getimagesize($_FILES["profileImage"]["tmp_name"]);
            if($check === false) {
                echo "<script>alert('Le fichier n\'est pas une image.');</script>";
                $uploadOk = 0;
            }

            // Vérifier la taille de l'image
            if ($_FILES["profileImage"]["size"] > 500000) {
                echo "<script>alert('Désolé, votre fichier est trop grand.');</script>";
                $uploadOk = 0;
            }

            // Autoriser certains formats d'image
            if($imageFileType != "jpg" && $imageFileType != "png" && $imageFileType != "jpeg" && $imageFileType != "gif" ) {
                echo "<script>alert('Désolé, seuls les fichiers JPG, JPEG, PNG & GIF sont autorisés.');</script>";
                $uploadOk = 0;
            }

            // Vérifiez si $uploadOk est défini sur 0 par une erreur
            if ($uploadOk == 0) {
                echo "<script>alert('Désolé, votre fichier n\'a pas été téléchargé.');</script>";
            } else {
                // Tenter de télécharger le fichier
                if (move_uploaded_file($_FILES["profileImage"]["tmp_name"], $target_file)) {
                    // Insérer l'utilisateur dans tbluser avec le chemin de l'image
                    $sql = "INSERT INTO tbluser (FirstName, LastName, Address, Password, ApplicationId, ProfileImage) 
                            VALUES (:fname, :lname, :add, :password, :num_app, :profileImage)";
                    $query = $dbh->prepare($sql);
                    $query->bindParam(':fname', $fname, PDO::PARAM_STR);
                    $query->bindParam(':lname', $lname, PDO::PARAM_STR);
                    $query->bindParam(':add', $add, PDO::PARAM_STR);
                    $query->bindParam(':password', $password, PDO::PARAM_STR);
                    $query->bindParam(':num_app', $num_app, PDO::PARAM_STR);
                    $query->bindParam(':profileImage', $target_file, PDO::PARAM_STR); // Ajouter l'image ici
                    $query->execute();
                    $lastInsertId = $dbh->lastInsertId();

                    if ($lastInsertId) {
                        echo "<script>alert('Vous vous êtes inscrit avec succès!');</script>";
                    } else {
                        echo "<script>alert('Quelque chose a mal tourné. Veuillez réessayer.');</script>";
                    }
                } else {
                    echo "<script>alert('Désolé, une erreur est survenue lors du téléchargement de votre fichier.');</script>";
                }
            }
        } else {
            echo "<script>alert('Cet utilisateur existe déjà. Veuillez réessayer.');</script>";
        }
    } else {
        echo "<script>alert('Le numéro de registre que vous avez saisi n\'existe pas. Veuillez vérifier.');</script>";
    }
}
?>

<!doctype html>
<html lang="en">

<head>
    <title>Register | Online Birth Certificate System</title>
   
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">

    <style>
        body {
            background: linear-gradient(135deg, #f093fb, #f5576c);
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
            padding: 40px;
            max-width: 500px;
            width: 100%;
            text-align: center;
        }

        .login-title h1 {
            color: #f5576c;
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
            background: linear-gradient(135deg, #f093fb, #f5576c);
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

        .login-keep-me p a {
            color: #f5576c;
            text-decoration: none;
            font-weight: 600;
        }

        .login-keep-me p a:hover {
            text-decoration: underline;
        }

        /* Animation for register form */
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
        <form class="adminpro-form" method="post" enctype="multipart/form-data">
            <div class="login-title">
                <h1>Formulaire d'inscription</h1>
            </div>

            <div class="login-input-area">
                <input type="text" name="fname" placeholder="Prénom" required="true">
            </div>

            <div class="login-input-area">
                <input type="text" name="lname" placeholder="Nom" required="true">
            </div>

            <div class="login-input-area">
                <input type="text" name="address" placeholder="Adresse" required="true">
            </div>

            <div class="login-input-area">
                <input type="text" name="num_app" placeholder="Numéro de registre" required="true"> <!-- Champ pour le numéro de registre -->
            </div>

            <div class="login-input-area">
                <input type="password" name="password" placeholder="Mot de passe" required="true">
            </div>

            <div class="login-input-area">
                <input type="file" name="profileImage" accept="image/*" required="true"> <!-- Champ pour l'image de profil -->
            </div>

            <div class="login-keep-me">
                <p>Avez-vous un compte? <a href="login.php">Se connecter</a></p>
            </div>

            <div class="login-button-pro">
                <button type="submit" name="submit">S'inscrire</button>
            </div>
        </form>
    </div>

</body>

</html>
