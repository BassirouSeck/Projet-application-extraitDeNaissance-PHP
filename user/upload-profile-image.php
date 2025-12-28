<?php
session_start();
include('includes/dbconnection.php');

// Vérifiez si l'utilisateur est connecté
if (strlen($_SESSION['obcsuid']) == 0) {
    header('location:logout.php');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $uid = $_SESSION['obcsuid'];

    // Vérifiez si un fichier a été téléchargé
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $file = $_FILES['profile_image'];
        
        // Définissez le dossier de destination et le nom de fichier
        $uploadDir = 'uploads/'; // Assurez-vous que ce dossier existe et a les bonnes permissions
        $fileName = basename($file['name']);
        $targetFilePath = $uploadDir . $fileName;

        // Vérifiez le type de fichier
        $fileType = strtolower(pathinfo($targetFilePath, PATHINFO_EXTENSION));
        $allowedTypes = ['jpg', 'jpeg', 'png', 'gif'];

        if (in_array($fileType, $allowedTypes)) {
            // Déplacez le fichier téléchargé dans le dossier cible
            if (move_uploaded_file($file['tmp_name'], $targetFilePath)) {
                // Mettre à jour le chemin de l'image dans la base de données
                $sql = "UPDATE tbluser SET ProfileImage = :profile_image WHERE ID = :uid";
                $query = $dbh->prepare($sql);
                $query->bindParam(':profile_image', $targetFilePath, PDO::PARAM_STR);
                $query->bindParam(':uid', $uid, PDO::PARAM_STR);
                $query->execute();

                echo "<script>alert('Image mise à jour avec succès!');</script>";
            } else {
                echo "<script>alert('Erreur lors du téléchargement de l'image.');</script>";
            }
        } else {
            echo "<script>alert('Type de fichier non autorisé.');</script>";
        }
    } else {
        echo "<script>alert('Aucun fichier téléchargé ou erreur dans le téléchargement.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier l'image de profil</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="style.css"> <!-- Votre fichier CSS -->
    <style>
        body {
            background-color: #f8f9fa;
        }
        .container {
            margin-top: 50px;
            padding: 30px;
            border-radius: 10px;
            background-color: #fff;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            margin-bottom: 20px;
        }
        .btn-primary {
            width: 100%;
        }
        .alert {
            margin-top: 20px;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 class="text-center">Modifier l'image de profil</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="form-group">
                <label for="profile_image">Choisir une image:</label>
                <input type="file" name="profile_image" class="form-control-file" accept="image/*" required>
            </div>
            <button type="submit" class="btn btn-primary">Télécharger</button>
        </form>
        <div class="text-center">
            <a href="dashboard.php" class="btn btn-secondary mt-3">Retour au profil</a>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.9.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>
