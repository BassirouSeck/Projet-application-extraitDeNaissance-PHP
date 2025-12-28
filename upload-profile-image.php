<?php
session_start();
include('includes/dbconnection.php');

if (strlen($_SESSION['obcsuid']) == 0) {
    header('location:logout.php');
} else {
    if (isset($_POST['submit'])) {
        $uid = $_SESSION['obcsuid'];
        $fileName = $_FILES['profileImage']['name'];
        $fileTmp = $_FILES['profileImage']['tmp_name'];
        $filePath = "uploads/" . $fileName;

        // Vérifiez et déplacez le fichier téléchargé dans le dossier 'uploads'
        if (move_uploaded_file($fileTmp, $filePath)) {
            $sql = "UPDATE tbluser SET ProfileImage=:profileImage WHERE ID=:uid";
            $query = $dbh->prepare($sql);
            $query->bindParam(':profileImage', $filePath, PDO::PARAM_STR);
            $query->bindParam(':uid', $uid, PDO::PARAM_STR);
            $query->execute();

            $_SESSION['success'] = "Image de profil mise à jour avec succès.";
            header("location: upload-profile-image.php");
        } else {
            $_SESSION['error'] = "Échec du téléchargement de l'image.";
        }
    }
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <title>Mettre à jour l'image de profil</title>
</head>
<body>
    <?php if (isset($_SESSION['success'])) { echo "<p>" . $_SESSION['success'] . "</p>"; unset($_SESSION['success']); } ?>
    <?php if (isset($_SESSION['error'])) { echo "<p>" . $_SESSION['error'] . "</p>"; unset($_SESSION['error']); } ?>

    <form method="post" enctype="multipart/form-data">
        <label for="profileImage">Choisissez une image de profil :</label>
        <input type="file" name="profileImage" required>
        <button type="submit" name="submit">Télécharger</button>
    </form>
</body>
</html>
<?php } ?>
