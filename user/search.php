<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Vérification | Système d'Extraits de Naissance en Ligne</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/css/bootstrap.min.css" rel="stylesheet">

    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #eef2f7;
        }

        .container {
            max-width: 600px;
            margin: 80px auto;
            padding: 30px;
        }

        .form-container {
            background-color: #fff;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
            text-align: center;
        }

        .form-container h1 {
            font-size: 26px;
            font-weight: 700;
            color: #333;
            margin-bottom: 25px;
        }

        .form-label {
            font-weight: 500;
            color: #666;
        }

        .btn-primary {
            background-color: #0062cc;
            border: none;
            transition: background-color 0.3s;
        }

        .btn-primary:hover {
            background-color: #004a99;
        }

        .result-table {
            background-color: #fff;
            padding: 20px;
            border-radius: 12px;
            margin-top: 40px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .result-table h4 {
            font-weight: 600;
            color: #444;
        }

        .result-table p {
            color: #555;
            font-size: 15px;
            margin-top: 15px;
        }

        .result-table table {
            width: 100%;
            margin-top: 20px;
        }

        .result-table th, .result-table td {
            padding: 12px;
            text-align: left;
            font-size: 15px;
            color: #333;
        }

        .download-btn {
            margin-top: 20px;
            color: #fff;
            font-weight: 600;
            transition: background-color 0.3s;
        }

        .download-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>

<body>
<?php include_once('includes/sidebar.php'); ?>

    <div class="container">
        <div class="form-container">
            <h1>Vérifier un Extrait de Naissance</h1>
            <form method="post">
                <div class="mb-4">
                    <label for="certificateno" class="form-label">Numéro de du registre</label>
                    <input id="certificateno" type="text" name="certificateno" required="true" class="form-control" placeholder="Entrez le numéro du certificat">
                </div>

                <button class="btn btn-primary w-100" type="submit" name="search">Vérifier</button>
            </form>
        </div>

        <?php
        if (isset($_POST['search'])) { 
            $certificateno = $_POST['certificateno'];
        ?>
        <div class="result-table">
            <h4 class="text-center">Résultat pour le Certificat N°: <?php echo $certificateno; ?></h4>
            <h3 class="text-center">Extrait de Naissance</h3>
            <hr>
            <p>Ceci certifie que les informations ci-dessous ont été tirées de l'enregistrement original de naissance :</p>

            <?php
            $sql = "SELECT tblapplication.*, tbluser.FirstName, tbluser.LastName, tbluser.Address 
                    FROM tblapplication 
                    JOIN tbluser ON tblapplication.UserID = tbluser.ID 
                    WHERE tblapplication.ApplicationID=:certificateno";
            $query = $dbh->prepare($sql);
            $query->bindParam(':certificateno', $certificateno, PDO::PARAM_STR);
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_OBJ);
            foreach ($results as $row) {   
                $certgendate = $row->UpdationDate;
            ?>
            <table class="table table-hover table-striped table-bordered">
                <tr>
                    <th>Numéro de Demande</th>
                    <td><?php echo $row->ApplicationID; ?></td>
                </tr>
                <tr>
                    <th>Nom Complet</th>
                    <td><?php echo $row->FullName; ?></td>
                    <th>Genre</th>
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
                    <th>Date de Demande</th>
                    <td><?php echo $row->Dateofapply; ?></td>
                </tr>
            </table>
            <p><b>Date de Génération du Certificat :</b> <?php echo htmlentities($certgendate); ?></p>
            <a href="download-certificate.php?cid=<?php echo $row->ApplicationID; ?>" class="btn btn-danger download-btn">Télécharger le Certificat</a>
            <?php } ?>
        </div>
        <?php } ?>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
