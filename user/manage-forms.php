<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['obcsuid']==0)) {
  header('location:logout.php');
} else {
?>

<!doctype html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gérer les Demandes | Système de certificat de naissance</title>

    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome CSS -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f0f2f5;
            margin: 0;
            padding: 0;
        }

        .navbar {
            background-color: #343a40;
        }

        .navbar-brand {
            color: #fff !important;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .container-fluid {
            margin-top: 50px;
        }

        h1 {
            font-weight: 600;
            color: #333;
            text-align: center;
            margin-bottom: 40px;
        }

        .table-responsive {
            background-color: #fff;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0px 10px 30px rgba(0, 0, 0, 0.1);
            max-width: 1000px;
            margin: 0 auto;
        }

        .breadcrumb {
            background-color: transparent;
            margin-bottom: 30px;
        }

        .btn-primary {
            background-color: #007bff;
            border: none;
            transition: background-color 0.3s ease;
        }

        .btn-primary:hover {
            background-color: #0056b3;
        }

        .action-btns {
            display: flex;
            justify-content: space-around;
        }

        .table th, .table td {
            vertical-align: middle;
        }

        .table-striped > tbody > tr:nth-of-type(odd) {
            --bs-table-accent-bg: rgba(0, 123, 255, 0.1);
        }
        
        @media (max-width: 768px) {
            .table-responsive {
                padding: 10px;
            }

            h1 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>

<body>

    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="dashboard.php">Certificat de Naissance</a>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid">
        <h1 class="display-4">Gérer les Demandes</h1>

        <nav aria-label="breadcrumb">
            <ol class="breadcrumb justify-content-center">
                <li class="breadcrumb-item"><a href="dashboard.php">Accueil</a></li>
                <li class="breadcrumb-item active" aria-current="page">Formulaire de demande</li>
            </ol>
        </nav>

        <!-- Tableau de gestion des demandes -->
        <div class="table-responsive">
            <table class="table table-striped table-hover">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Numéro de demande</th>
                        <th>Nom complet</th>
                        <th>Téléphone</th>
                        <th>Nom du père</th>
                        <th>État</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $uid= $_SESSION['obcsuid'];
                    $sql="SELECT * from tblapplication where UserID=:uid";
                    $query = $dbh -> prepare($sql);
                    $query-> bindParam(':uid', $uid, PDO::PARAM_STR);
                    $query->execute();
                    $results=$query->fetchAll(PDO::FETCH_OBJ);

                    $cnt=1;
                    if($query->rowCount() > 0) {
                        foreach($results as $row) { ?>
                            <tr>
                                <td><?php echo htmlentities($cnt);?></td>
                                <td><?php echo htmlentities($row->ApplicationID);?></td>
                                <td><?php echo htmlentities($row->FullName);?></td>
                                <td><?php echo htmlentities($row->MobileNumber);?></td>
                                <td><?php echo htmlentities($row->NameofFather);?></td>
                                <td><?php echo htmlentities($row->Status ? $row->Status : "En attente");?></td>
                                <td class="action-btns">
                                    <a href="view-application-detail.php?viewid=<?php echo htmlentities($row->ID);?>" class="btn btn-primary btn-sm"><i class="fas fa-eye"></i> Détails</a>
                                </td>
                            </tr>
                    <?php $cnt++; } } ?>
                </tbody>
            </table>
        </div>
    </div>

    <!-- Footer -->
    <?php include_once('includes/footer.php'); ?>

    <!-- Bootstrap JS and dependencies -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

</body>

</html>
<?php } ?>
