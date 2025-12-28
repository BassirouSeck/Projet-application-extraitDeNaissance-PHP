<?php
session_start();
include('includes/dbconnection.php');

$targetDir = "uploads/";  // Chemin relatif vers le dossier uploads
$uid = $_SESSION['obcsuid']; // Récupérer l'ID de l'utilisateur

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if (isset($_FILES["profileImage"]) && $_FILES["profileImage"]["error"] == 0) {
        $fileName = basename($_FILES["profileImage"]["name"]); // Nom du fichier
        $targetFilePath = $targetDir . $fileName; // Chemin complet pour le fichier
        $fileType = pathinfo($targetFilePath, PATHINFO_EXTENSION); // Type de fichier

        // Vérifiez si le type de fichier est autorisé
        $allowedTypes = array('jpg', 'jpeg', 'png');
        if (in_array(strtolower($fileType), $allowedTypes)) {
            // Déplacez le fichier téléchargé vers le dossier uploads
            if (move_uploaded_file($_FILES["profileImage"]["tmp_name"], $targetFilePath)) {
                // Mettez à jour l'image de profil de l'utilisateur dans la base de données
                $sql = "UPDATE tbluser SET ProfileImage=:image WHERE ID=:uid";
                $query = $dbh->prepare($sql);
                $query->bindParam(':image', $fileName, PDO::PARAM_STR);
                $query->bindParam(':uid', $uid, PDO::PARAM_STR);
                $query->execute();

                echo "Image de profil mise à jour avec succès.";
            } else {
                echo "Erreur lors du téléchargement de l'image.";
            }
        } else {
            echo "Seuls les formats JPG, JPEG et PNG sont autorisés.";
        }
    } else {
        echo "Veuillez sélectionner une image.";
    }
}
?>
