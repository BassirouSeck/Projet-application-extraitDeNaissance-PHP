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
    <title>Tableau de bord | Système de certificat de naissance en ligne</title>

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
            background-color: #ffaa00;
            font-family: 'Open Sans', sans-serif;
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            overflow: hidden;
        }

        .dashboard-container {
            padding: 40px;
            max-width: 1000px;
            background: #fff;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.15);
            border-radius: 15px;
            animation: zoomIn 0.5s ease-in-out;
        }

        h2 {
            color: white;
            font-size: 30px;
            font-weight: 700;
            text-align: center;
            margin-bottom: 30px;
        }

        .breadcome-menu {
            list-style: none;
            padding: 0;
            margin-bottom: 30px;
            font-size: 18px;
            text-align: center;
        }

        .breadcome-menu li {
            display: inline-block;
            color: #888;
            margin-right: 10px;
        }

        .breadcome-menu li a {
            color: #ffaa00;
            text-decoration: none;
        }

        .dashboard-section {
            display: flex;
            justify-content: space-around;
            flex-wrap: wrap;
            gap: 30px;
        }

        .dashboard-box {
            flex: 1;
            min-width: 270px;
            padding: 30px;
            background: #ffaa00;
            border-radius: 15px;
            text-align: center;
            color: #fff;
            transition: transform 0.3s ease-in-out;
            position: relative;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
        }

        .dashboard-box:hover {
            transform: scale(1.05);
            box-shadow: 0 15px 40px rgba(0, 0, 0, 0.2);
        }

        .dashboard-box h3 {
            font-size: 22px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .dashboard-box p {
            font-size: 16px;
        }

        .welcome-box {
            padding: 40px;
            background: #ffaa00;
            color: #fff;
            border-radius: 15px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            margin-bottom: 40px;
            animation: fadeIn 0.8s ease-in-out;
        }

        .welcome-box h2 {
            font-size: 34px;
            font-weight: 800;
        }

        @keyframes zoomIn {
            0% {
                opacity: 0;
                transform: scale(0.9);
            }
            100% {
                opacity: 1;
                transform: scale(1);
            }
        }

        @keyframes fadeIn {
            0% {
                opacity: 0;
                transform: translateY(-20px);
            }
            100% {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .footer {
            text-align: center;
            margin-top: 40px;
            color: #fff;
            background-color: #ffaa00;
            padding: 20px;
            border-radius: 10px;
        }

        @media only screen and (max-width: 768px) {
            .dashboard-section {
                flex-direction: column;
                gap: 20px;
            }

            .dashboard-box {
                width: 100%;
            }
        }
    </style>
</head>

<body>
    <div class="wrapper-pro">
        <?php include_once('includes/sidebar.php'); ?>
        <?php include_once('includes/header.php'); ?>
        <div class="dashboard-container">
            <ul class="breadcome-menu">
                <li><a href="../obcs">Accueil</a> <span class="bread-slash">/</span></li>
                <li><span class="bread-blod">Tableau de bord</span></li>
            </ul>

            <div class="welcome-box">
                <?php
                $uid = $_SESSION['obcsuid'];
                $sql = "SELECT FirstName, LastName FROM tbluser WHERE ID=:uid";
                $query = $dbh->prepare($sql);
                $query->bindParam(':uid', $uid, PDO::PARAM_STR);
                $query->execute();
                $results = $query->fetchAll(PDO::FETCH_OBJ);
                if ($query->rowCount() > 0) {
                    foreach ($results as $row) { ?>
                        <h2>Bienvenue <?php echo $row->FirstName . " " . $row->LastName; ?> !!!</h2>
                    <?php }
                } ?>
            </div>

            <div class="dashboard-section">
                <div class="dashboard-box">
                    <h3>Certificats</h3>
                    <p>Gérez vos certificats de naissance ici</p>
                </div>
                <div class="dashboard-box">
                    <h3>Demandes</h3>
                    <p>Suivez vos demandes de certificats</p>
                </div>
                <div class="dashboard-box">
                    <h3>Profil</h3>
                    <p>Modifier vos informations personnelles</p>
                </div>
            </div>
        </div>
    </div>
    <?php include_once('includes/footer.php'); ?>

   

    <script src="js/vendor/jquery-1.11.3.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>
<?php } ?>
