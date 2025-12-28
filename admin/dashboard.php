<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');
if (strlen($_SESSION['obcsaid'] == 0)) {
    header('location:logout.php');
} else {
?>
<!doctype html>
<html lang="fr">

<head>
    <title>Tableau de bord | Système de certificat de naissance en ligne</title>

    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,400,600,700" rel="stylesheet">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/adminpro-custon-icon.css">
    <link rel="stylesheet" href="css/meanmenu.min.css">
    <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/c3.min.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/responsive.css">

    <script src="js/vendor/modernizr-2.8.3.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <style>
        body {
            background: linear-gradient(to right, #e0eafc, #cfdef3);
            font-family: 'Open Sans', sans-serif;
        }

        .dashboard-container {
            margin: 20px;
            background-color: white;
            border-radius: 10px;
            padding: 30px;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.1);
        }

        .dashboard-card {
            background-color: #ffffff;
            border-radius: 10px;
            padding: 25px;
            box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
            border: 1px solid #f0f0f0;
        }

        .dashboard-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .dashboard-card h2 {
            color: #4a4a4a;
            font-size: 26px;
            margin-bottom: 10px;
        }

        .dashboard-card p {
            color: #888;
        }

        .dashboard-card .counter {
            font-size: 40px;
            font-weight: bold;
            color: #6a11cb;
        }

        .dashboard-card a {
            display: inline-block;
            margin-top: 15px;
            text-align: center;
            padding: 12px 25px;
            background-color: #6a11cb;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }

        .dashboard-card a:hover {
            background-color: #2575fc;
        }

        .breadcome-list {
            margin-bottom: 20px;
            background-color: #f4f4f4;
            padding: 10px;
            border-radius: 5px;
        }

        .breadcome-menu {
            padding: 0;
            list-style: none;
        }

        .breadcome-menu li {
            display: inline;
            font-size: 16px;
            color: #666;
        }

        .breadcome-menu li a {
            color: #2575fc;
            text-decoration: none;
        }

        .breadcome-menu li a:hover {
            color: #6a11cb;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .dashboard-container {
                margin: 10px;
                padding: 15px;
            }

            .dashboard-card {
                padding: 20px;
            }

            .dashboard-card h2 {
                font-size: 20px;
            }

            .dashboard-card .counter {
                font-size: 30px;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper-pro">
        <?php include_once('includes/sidebar.php'); ?>
        <?php include_once('includes/header.php'); ?>

        <div class="breadcome-area mg-b-30 small-dn">
            <div class="container-fluid">
                <div class="breadcome-list">
                    <ul class="breadcome-menu">
                        <li><a href="dashboard.php">Accueil</a> <span class="bread-slash">/</span></li>
                        <li><span class="bread-blod">Tableau de bord</span></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="container-fluid dashboard-container">
            <div class="row">

                <?php 
                // New Applications
                $sql = "SELECT ID from tblapplication where Status is null";
                $query = $dbh->prepare($sql);
                $query->execute();
                $totalnewapp = $query->rowCount();
                ?>  
                <div class="col-lg-4">
                    <div class="dashboard-card">
                        <h2>Nouvelles demandes</h2>
                        <div class="counter"><?php echo htmlentities($totalnewapp); ?></div>
                        <a href="new-applications.php">Voir les détails</a>
                    </div>
                </div>

                <?php 
                // Verified Applications
                $sql = "SELECT ID from tblapplication where Status='Verified'";
                $query = $dbh->prepare($sql);
                $query->execute();
                $totalverapp = $query->rowCount();
                ?>
                <div class="col-lg-4">
                    <div class="dashboard-card">
                        <h2>Demandes acceptées</h2>
                        <div class="counter"><?php echo htmlentities($totalverapp); ?></div>
                        <a href="verified-application.php">Voir les détails</a>
                    </div>
                </div>

                <?php 
                // Rejected Applications
                $sql = "SELECT ID from tblapplication where Status='Rejected'";
                $query = $dbh->prepare($sql);
                $query->execute();
                $totalrejapp = $query->rowCount();
                ?>
                <div class="col-lg-4">
                    <div class="dashboard-card">
                        <h2>Demandes rejetées</h2>
                        <div class="counter"><?php echo htmlentities($totalrejapp); ?></div>
                        <a href="rejected-applications.php">Voir les détails</a>
                    </div>
                </div>

                <?php 
                // All Applications
                $sql = "SELECT ID from tblapplication";
                $query = $dbh->prepare($sql);
                $query->execute();
                $allpps = $query->rowCount();
                ?>
                <div class="col-lg-4">
                    <div class="dashboard-card">
                        <h2>Toutes les demandes</h2>
                        <div class="counter"><?php echo htmlentities($allpps); ?></div>
                        <a href="all-applications.php">Voir les détails</a>
                    </div>
                </div>

                <?php 
                // Total Users
                $sql = "SELECT ID from tbluser";
                $query = $dbh->prepare($sql);
                $query->execute();
                $totalusers = $query->rowCount();
                ?>
                <div class="col-lg-4">
                    <div class="dashboard-card">
                        <h2>Total des utilisateurs</h2>
                        <div class="counter"><?php echo htmlentities($totalusers); ?></div>
                        <a href="registered-users.php">Voir les détails</a>
                    </div>
                </div>

                <!-- Section for Chart -->
                <div class="col-lg-12">
                    <div class="dashboard-card">
                        <h2>Diagramme Statistique</h2>
                        <canvas id="statsChart" style="max-width: 400px; max-height: 400px; margin: 0 auto;"></canvas>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <?php include_once('includes/footer.php'); ?>

    <script src="js/vendor/jquery-1.11.3.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.meanmenu.js"></script>
    <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="js/jquery.sticky.js"></script>
    <script src="js/jquery.scrollUp.min.js"></script>
    <script src="js/wow/wow.min.js"></script>
    <script src="js/counterup/jquery.counterup.min.js"></script>
    <script src="js/counterup/waypoints.min.js"></script>
    <script src="js/counterup/counterup-active.js"></script>
    <script src="js/main.js"></script>

    <!-- Script for Chart.js -->
    <script>
        const ctx = document.getElementById('statsChart').getContext('2d');
        const statsChart = new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Nouvelles Demandes', 'Demandes acceptées', 'Demandes Rejetées', 'Toutes les Demandes'],
                datasets: [{
                    label: 'Statistiques des demandes',
                    data: [
                        <?php echo $totalnewapp; ?>,
                        <?php echo $totalverapp; ?>,
                        <?php echo $totalrejapp; ?>,
                        <?php echo $allpps; ?>
                    ],
                    backgroundColor: [
                        '#6a11cb',
                        '#2575fc',
                        '#ff6f61',
                        '#34c38f'
                    ],
                    hoverOffset: 4
                }]
            },
            options: {
                responsive: true,
                cutout: '60%', // Réduit la taille de l’anneau intérieur
                plugins: {
                    legend: {
                        position: 'top',
                        labels: {
                            color: '#333',
                            font: {
                                size: 14
                            }
                        }
                    },
                    tooltip: {
                        backgroundColor: '#fff',
                        bodyColor: '#333',
                        borderColor: '#ccc',
                        borderWidth: 1
                    }
                }
            }
        });
    </script>
</body>

</html>
<?php } ?>
