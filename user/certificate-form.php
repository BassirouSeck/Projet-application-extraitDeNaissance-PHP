<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['obcsuid'] == 0)) {
    header('location:logout.php');
} else {
    if (isset($_POST['submit'])) {

        $uid = $_SESSION['obcsuid'];
        $dob = $_POST['dob'];
        $gender = $_POST['gender'];
        $fname = $_POST['fname'];
        $pob = $_POST['pob'];
        $mname = $_POST['nameofmother'];
        $fathername = $_POST['nameoffather'];
        $padd = $_POST['padd'];
        $mobnumber = $_POST['mobnumber'];
        $email = $_POST['email'];
        $numero_cni_pere = $_POST['numero_cni_pere'];
        $numero_cni_mere = $_POST['numero_cni_mere'];
        $date_nais_parent = $_POST['date_nais_parent'];
        $date_nais_mere = $_POST['date_nais_mere'];
        $lieu_nais_pere = $_POST['lieu_nais_pere'];
        $lieu_nais_mere = $_POST['lieu_nais_mere'];
        $appnumber = mt_rand(100000000, 999999999);

        $ret = "SELECT DateofBirth FROM tblapplication WHERE DateofBirth=:dob AND NameofFather=:fname";
        $query = $dbh->prepare($ret);
        $query->bindParam(':dob', $dob, PDO::PARAM_STR);
        $query->bindParam(':fname', $fname, PDO::PARAM_STR);
        $query->execute();
        $results = $query->fetchAll(PDO::FETCH_OBJ);

        if ($query->rowCount() == 0) {

            $sql = "INSERT INTO tblapplication(UserID, ApplicationID, DateofBirth, Gender, FullName, PlaceofBirth, NameOfMother, NameofFather, PermanentAdd, MobileNumber, Email, numero_cni_pere, numero_cni_mere, date_nais_parent, date_nais_mere, lieu_nais_pere, lieu_nais_mere)
            VALUES(:uid, :appnumber, :dob, :gender, :fname, :pob, :mname, :fathername, :padd, :mobnumber, :email, :numero_cni_pere, :numero_cni_mere, :date_nais_parent, :date_nais_mere, :lieu_nais_pere, :lieu_nais_mere)";
            $query = $dbh->prepare($sql);
            $query->bindParam(':uid', $uid, PDO::PARAM_STR);
            $query->bindParam(':appnumber', $appnumber, PDO::PARAM_STR);
            $query->bindParam(':dob', $dob, PDO::PARAM_STR);
            $query->bindParam(':gender', $gender, PDO::PARAM_STR);
            $query->bindParam(':fname', $fname, PDO::PARAM_STR);
            $query->bindParam(':pob', $pob, PDO::PARAM_STR);
            $query->bindParam(':mname', $mname, PDO::PARAM_STR);
            $query->bindParam(':fathername', $fathername, PDO::PARAM_STR);
            $query->bindParam(':padd', $padd, PDO::PARAM_STR);
            $query->bindParam(':mobnumber', $mobnumber, PDO::PARAM_STR);
            $query->bindParam(':email', $email, PDO::PARAM_STR);
            $query->bindParam(':numero_cni_pere', $numero_cni_pere, PDO::PARAM_STR);
            $query->bindParam(':numero_cni_mere', $numero_cni_mere, PDO::PARAM_STR);
            $query->bindParam(':date_nais_parent', $date_nais_parent, PDO::PARAM_STR);
            $query->bindParam(':date_nais_mere', $date_nais_mere, PDO::PARAM_STR);
            $query->bindParam(':lieu_nais_pere', $lieu_nais_pere, PDO::PARAM_STR);
            $query->bindParam(':lieu_nais_mere', $lieu_nais_mere, PDO::PARAM_STR);
            $query->execute();

            $LastInsertId = $dbh->lastInsertId();
            if ($LastInsertId > 0) {
                echo '<script>alert("Votre demande a bien été reçue. Veuillez vous rendre à la mairie pour déposer les dossiers")</script>';
                echo "<script>window.location.href ='manage-forms.php'</script>";
            } else {
                echo '<script>alert("Une erreur s\'est produite. Veuillez réessayer")</script>';
            }
        } else {
            echo "<script>alert('La date de naissance et le nom du père existent déjà. Veuillez réessayer');</script>";
        }
    }
}
?>

<!doctype html>
<html lang="fr">

<head>
    <title>Formulaire de Certificat de Naissance | Système de Certificat de Naissance en ligne</title>
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="style.css">
    <style>
        /* Styles pour une mise en page responsive */
        .form-group-inner {
            margin-bottom: 15px;
        }
        
        /* Responsivité : organisation en une seule colonne sur les petits écrans */
        @media (max-width: 768px) {
            .form-title {
                text-align: center;
                font-size: 24px;
            }
            .form-group-inner label {
                font-size: 14px;
            }
            .form-group-inner input, 
            .form-group-inner select {
                width: 100%;
                padding: 10px;
            }
            .btn-primary {
                width: 100%;
                padding: 12px;
                font-size: 16px;
            }
        }
    </style>
</head>

<body class="materialdesign">

    <div class="wrapper-pro">
        
        <?php include_once('includes/header.php'); ?>
       

        <div class="basic-form-area mg-b-15">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-12">
                        <div class="sparkline12-list shadow-reset mg-t-30">
                            <div class="sparkline12-hd">
                                <h1 class="form-title">Formulaire de demande de certificat de naissance</h1>
                            </div>
                            <div class="sparkline12-graph">
                                <div class="basic-login-form-ad">
                                    <form method="post">
                                        <div class="form-group-inner">
                                            <label>Date de naissance de l'enfant</label>
                                            <input type="date" class="form-control" name="dob" required="true" />
                                        </div>
                                        <div class="form-group-inner">
                                            <label>Genre</label>
                                            <select class="form-control" name="gender" required="true">
                                                <option value="">Sélectionnez le genre de l'enfant</option>
                                                <option value="M">M</option>
                                                <option value="F">F</option>
                                            </select>
                                        </div>
                                        <div class="form-group-inner">
                                            <label>Nom complet de l'enfant</label>
                                            <input type="text" class="form-control" name="fname" required="true" />
                                        </div>
                                        <div class="form-group-inner">
                                            <label>Lieu de naissance de l'enfant</label>
                                            <input type="text" class="form-control" name="pob" required="true" />
                                        </div>
                                        <div class="form-group-inner">
                                            <label>Nom complet de la mère</label>
                                            <input type="text" class="form-control" name="nameofmother" required="true" />
                                        </div>
                                        <div class="form-group-inner">
                                            <label>Prenom du père</label>
                                            <input type="text" class="form-control" name="nameoffather" required="true" />
                                        </div>
                                        <div class="form-group-inner">
                                            <label>Adresse de l'enfant</label>
                                            <input type="text" class="form-control" name="padd" required="true" />
                                        </div>
                                        <div class="form-group-inner">
                                            <label>Numéro de téléphone</label>
                                            <input type="text" class="form-control" name="mobnumber" required="true" />
                                        </div>
                                        <div class="form-group-inner">
                                            <label>Email</label>
                                            <input type="email" class="form-control" name="email" required="true" />
                                        </div>
                                        <div class="form-group-inner">
                                            <label>Numéro CNI du père</label>
                                            <input type="text" class="form-control" name="numero_cni_pere" required="true" />
                                        </div>
                                        <div class="form-group-inner">
                                            <label>Numéro CNI de la mère</label>
                                            <input type="text" class="form-control" name="numero_cni_mere" required="true" />
                                        </div>
                                        <div class="form-group-inner">
                                            <label>Date de naissance (père)</label>
                                            <input type="date" class="form-control" name="date_nais_parent" required="true" />
                                        </div>
                                        <div class="form-group-inner">
                                            <label>Date de naissance (mère)</label>
                                            <input type="date" class="form-control" name="date_nais_mere" required="true" />
                                        </div>
                                        <div class="form-group-inner">
                                            <label>Lieu de naissance (père)</label>
                                            <input type="text" class="form-control" name="lieu_nais_pere" required="true" />
                                        </div>
                                        <div class="form-group-inner">
                                            <label>Lieu de naissance (mère)</label>
                                            <input type="text" class="form-control" name="lieu_nais_mere" required="true" />
                                        </div>
                                        <button type="submit" name="submit" class="btn btn-primary">Soumettre la demande</button>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <?php include_once('includes/footer.php'); ?>

    </div>

    <script src="js/vendor/jquery-1.11.3.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>
