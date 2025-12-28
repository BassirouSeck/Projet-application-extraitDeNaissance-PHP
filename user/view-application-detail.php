<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['obcsuid'] == 0)) {
    header('location:logout.php');
} else {
?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Demandes | Système de Certificat de Naissance</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700&display=swap" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="style.css">
    <style>
        body {
            font-family: 'Open Sans', sans-serif;
            background-color: #e9ecef; /* Couleur de fond douce */
            color: #343a40; /* Couleur de texte sombre */
            margin: 0;
            padding: 0;
        }

        .header {
            background-color: #6c757d; /* Couleur de l'en-tête */
            padding: 20px;
            color: white;
            text-align: center;
            position: sticky;
            top: 0;
            z-index: 1000;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .header a {
            color: white;
            text-decoration: none;
            font-weight: bold;
            margin: 0 15px;
            transition: color 0.3s;
        }

        .header a:hover {
            text-decoration: underline;
        }

        .container {
            padding: 20px;
            max-width: 1200px;
            margin: auto;
        }

        .card {
            background: #ffffff; /* Fond de carte blanc */
            border-radius: 10px;
            box-shadow: 0 4px 20px rgba(0, 0, 0, 0.1);
            padding: 20px;
            margin: 20px 0;
        }

        .table th,
        .table td {
            padding: 15px;
            text-align: left;
        }

        .table th {
            background-color: #007bff; /* Couleur d'arrière-plan des en-têtes de table */
            color: white; /* Couleur du texte des en-têtes de table */
            font-weight: bold;
        }

        .btn-back {
            background-color: #28a745; /* Couleur de bouton verte */
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s;
        }

        .btn-back:hover {
            background-color: #218838; /* Couleur du bouton au survol */
        }

        @media (max-width: 768px) {
            .header h1 {
                font-size: 20px;
            }

            .header a {
                font-size: 14px;
            }

            .btn-back {
                width: 100%;
            }
        }
    </style>
</head>

<body>

    <div class="header">
        <h1>Système de Certificat de Naissance</h1>
        <a href="dashboard.php">Accueil</a>
    </div>

    <div class="container">
        <h2 class="text-center my-4">Détails de Votre Demande</h2>

        <div class="card">
            <?php
            $vid = $_GET['viewid'];
            $sql = "SELECT tblapplication.*, tbluser.FirstName, tbluser.LastName, tbluser.MobileNumber, tbluser.Address, tblapplication.numero_cni_pere, tblapplication.numero_cni_mere 
                    FROM tblapplication 
                    JOIN tbluser ON tblapplication.UserID=tbluser.ID 
                    WHERE tblapplication.ID=:vid";
            $query = $dbh->prepare($sql);
            $query->bindParam(':vid', $vid, PDO::PARAM_STR);
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_OBJ);

            if ($query->rowCount() > 0) {
                foreach ($results as $row) {
            ?>
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th colspan="4" class="text-center" style="font-size: 20px; color: blue;">Détails</th>
                            </tr>
                            <tr>
                                <th colspan="4" class="text-center" style="font-size: 20px; color: red;">Numéro de Registre: <?php echo $row->ApplicationID; ?></th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <th>Prenom</th>
                                <td><?php echo $row->FirstName; ?></td>
                                <th>Nom</th>
                                <td><?php echo $row->LastName; ?></td>
                            </tr>
                            <tr>
                                <th>Adresse</th>
                                <td colspan="3"><?php echo $row->Address; ?></td>
                            </tr>
                            <tr>
                                <th>Date de Soumission</th>
                                <td colspan="3"><?php echo $row->Dateofapply; ?></td>
                            </tr>
                            <tr>
                                <th>Nom Complet</th>
                                <td><?php echo $row->FullName; ?></td>
                                <th>Sexe</th>
                                <td><?php echo $row->Gender; ?></td>
                            </tr>
                            <tr>
                                <th>Date de Naissance</th>
                                <td><?php echo $row->DateofBirth; ?></td>
                                <th>Lieu de Naissance</th>
                                <td><?php echo $row->PlaceofBirth; ?></td>
                            </tr>
                            <tr>
                                <th>Nom de la Mère</th>
                                <td><?php echo $row->NameOfMother; ?></td>
                                <th>Nom du Père</th>
                                <td><?php echo $row->NameofFather; ?></td>
                            </tr>
                            <tr>
                                <th>Adresse</th>
                                <td><?php echo $row->PermanentAdd; ?></td>
                            </tr>
                            <tr>
                                <th>Email</th>
                                <td><?php echo $row->Email; ?></td>
                            </tr>
                            <tr>
                                <th>Numéro CNI du Père</th>
                                <td><?php echo $row->numero_cni_pere; ?></td>
                                <th>Numéro CNI de la Mère</th>
                                <td><?php echo $row->numero_cni_mere; ?></td>
                            </tr>
                            <tr>
                                <th>Remarque</th>
                                <td colspan="3"><?php echo ($row->Remark == "") ? "Votre demande est toujours en attente" : htmlentities($row->Remark); ?></td>
                            </tr>
                            <tr>
                                <th>État de la Demande</th>
                                <td colspan="3"><?php echo ($row->Status == "") ? "En attente" : htmlentities($row->Status); ?></td>
                            </tr>
                        </tbody>
                    </table>
            <?php
                }
            }
            ?>
        </div>
        <a class="btn-back" href="dashboard.php">Retour à l'Accueil</a>
    </div>

    <!-- Bootstrap JS -->
    <script src="js/bootstrap.min.js"></script>
</body>

</html>
<?php } ?>
