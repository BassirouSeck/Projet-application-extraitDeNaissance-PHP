<!doctype html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Recherche | Système de Certificats de Naissance</title>
    <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@300;400;500;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            font-family: 'Roboto', sans-serif;
            background-color: #f0f2f5;
            color: #333;
        }
        .navbar {
            background-color: #0069d9;
            padding: 1rem;
        }
        .navbar-brand, .nav-link {
            color: #fff !important;
            font-weight: 500;
        }
        .nav-link {
            font-size: 0.9rem;
            text-transform: uppercase;
            border: 1px solid #fff;
            border-radius: 5px;
            padding: 5px 10px;
            margin-left: auto;
            transition: background-color 0.3s ease;
        }
        .nav-link:hover {
            background-color: #0056b3;
        }
        .container {
            max-width: 900px;
            margin-top: 3rem;
        }
        .card {
            border: none;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        .card-header {
            background-color: #007bff;
            color: white;
            text-align: center;
            font-weight: 600;
            border-top-left-radius: 8px;
            border-top-right-radius: 8px;
        }
        .form-control {
            border-radius: 30px;
            padding: 12px;
            font-size: 1rem;
        }
        .btn-search {
            border-radius: 30px;
            background-color: #007bff;
            color: #fff;
            border: none;
            padding: 12px 20px;
            font-size: 1rem;
            transition: background-color 0.3s ease;
        }
        .btn-search:hover {
            background-color: #0056b3;
        }
        .table {
            border-collapse: separate;
            border-spacing: 0 10px;
        }
        .table th, .table td {
            vertical-align: middle;
            padding: 12px;
            border: none;
        }
        .table tbody tr {
            background-color: #fff;
            border-radius: 8px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.1);
        }
        .btn-details {
            color: #007bff;
            font-weight: 500;
            text-decoration: underline;
            transition: color 0.3s ease;
        }
        .btn-details:hover {
            color: #0056b3;
        }
        .empty-message {
            text-align: center;
            color: #666;
            font-size: 1.1rem;
            font-weight: 400;
        }
    </style>
</head>

<body>
<nav class="navbar navbar-expand-lg">
    <div class="container">
        <a class="navbar-brand" href="#">Système de gestion des extraits de naissance</a>
        <a class="nav-link" href="dashboard.php">Accueil</a>
    </div>
</nav>

<div class="container">
    <div class="card">
        <div class="card-header">
            Rechercher une Demande
        </div>
        <div class="card-body">
            <form method="post" class="mb-4">
                <div class="row">
                    <div class="col-md-8">
                        <input type="text" name="searchdata" class="form-control" placeholder="Entrez le numéro de registre ou le nom" required>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" name="search" class="btn btn-search w-100">Rechercher</button>
                    </div>
                </div>
            </form>

            <?php if(isset($_POST['search'])) { $sdata = $_POST['searchdata']; ?>
                <h5 class="text-center mb-4">Résultats pour "<?php echo $sdata; ?>"</h5>
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Numéro de registre</th>
                            <th>Nom</th>
                            <th>Numéro de téléphone</th>
                            <th>Prénom du père</th>
                            <th>État</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php 
                        $sql="SELECT * FROM tblapplication WHERE ApplicationID LIKE '$sdata%' OR FullName LIKE '$sdata%' OR NameofFather LIKE '$sdata%'";
                        $query = $dbh->prepare($sql);
                        $query->execute();
                        $results = $query->fetchAll(PDO::FETCH_OBJ);
                        if ($query->rowCount() > 0) {
                            $cnt = 1;
                            foreach ($results as $row) { ?>
                                <tr>
                                    <td><?php echo htmlentities($cnt); ?></td>
                                    <td><?php echo htmlentities($row->ApplicationID); ?></td>
                                    <td><?php echo htmlentities($row->FullName); ?></td>
                                    <td><?php echo htmlentities($row->MobileNumber); ?></td>
                                    <td><?php echo htmlentities($row->NameofFather); ?></td>
                                    <td><?php echo htmlentities($row->Status ? $row->Status : "En attente"); ?></td>
                                    <td><a href="view-application-detail.php?viewid=<?php echo htmlentities($row->ID); ?>" class="btn-details">Voir détails</a></td>
                                </tr>
                            <?php $cnt++; }
                        } else { ?>
                            <tr>
                                <td colspan="7" class="empty-message">Aucun résultat trouvé pour votre recherche.</td>
                            </tr>
                        <?php } ?>
                    </tbody>
                </table>
            <?php } ?>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
