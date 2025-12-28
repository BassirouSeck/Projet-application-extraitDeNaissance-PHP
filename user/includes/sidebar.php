<?php
session_start();
include('includes/dbconnection.php');
if (strlen($_SESSION['obcsuid']) == 0) {
    header('location:logout.php');
} else {
?>
<div class="left-sidebar-pro">
    <nav id="sidebar">
        <div class="sidebar-header">
            <?php
            $uid = $_SESSION['obcsuid'];
            $sql = "SELECT FirstName, LastName, MobileNumber, ProfileImage FROM tbluser WHERE ID=:uid";
            $query = $dbh->prepare($sql);
            $query->bindParam(':uid', $uid, PDO::PARAM_STR);
            $query->execute();
            $results = $query->fetchAll(PDO::FETCH_OBJ);
            if ($query->rowCount() > 0) {
                foreach ($results as $row) {
                    // Utilise l'image personnalisée ou l'image par défaut si aucune image n'est définie
                    $profileImage = $row->ProfileImage ? $row->ProfileImage : "img/message/avatar.jpg";
            ?>
           <div class="profile-info">
    <a href="upload-profile-image.php">
        <img src="<?php echo isset($row->ProfileImage) ? $row->ProfileImage : 'img/message/avatar.jpg'; ?>" alt="Avatar" class="profile-img" />
    </a>
    <h3><?php echo htmlentities($row->FirstName . " " . $row->LastName); ?></h3>
    <p><?php echo htmlentities($row->MobileNumber); ?></p>
</div>

            <?php }
            } ?>
        </div>

        <div class="left-custom-menu-adp-wrap">
            <ul class="nav navbar-nav left-sidebar-menu-pro">
                <li class="nav-item">
                    <a href="dashboard.php" role="button" aria-expanded="false"><i class="fa big-icon fa-home"></i>
                        <span class="mini-dn">Accueil</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="#" data-toggle="dropdown" role="button" aria-expanded="false" class="nav-link dropdown-toggle">
                        <i class="fa big-icon fa-envelope"></i> 
                        <span class="mini-dn">Gérez vos demandes</span> 
                        <span class="indicator-right-menu mini-dn">
                            <i class="fa indicator-mn fa-angle-left"></i>
                        </span>
                    </a>
                    <div role="menu" class="dropdown-menu left-menu-dropdown animated slideInLeft">
                        <a href="certificate-form.php" class="dropdown-item">Faire la demande</a>
                        <a href="manage-forms.php" class="dropdown-item">Voir les détails de vos demandes</a>
                    </div>
                </li>
                <li class="nav-item">
                    <a href="certificates-list.php" role="button" aria-expanded="false">
                        <i class="fa big-icon fa-user"></i> 
                        <span class="mini-dn">Vos demandes</span>
                    </a>
                </li>
                <li class="nav-item">
                    <a href="search.php" role="button" aria-expanded="false">
                        <i class="fa big-icon fa-user"></i> 
                        <span class="mini-dn">Téléchargez votre extrait</span>
                    </a>
                </li>
            </ul>
        </div>
    </nav>
</div>

<style>
    /* Sidebar Style */
    .left-sidebar-pro {
        background: linear-gradient(135deg, #e09, #f5576c);
        height: 100vh;
        width: 250px;
        transition: all 0.3s ease;
        position: fixed;
        top: 0;
        left: 0;
        box-shadow: 2px 0 15px rgba(0, 0, 0, 0.1);
    }

    #sidebar .sidebar-header {
        text-align: center;
        padding: 30px 0;
    }

    .profile-info {
        padding: 20px 0;
        text-align: center;
    }

    .profile-img {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    }

    .profile-info h3 {
        margin: 10px 0;
        font-size: 18px;
        color: #fff;
    }

    .profile-info p {
        color: #ddd;
        font-size: 14px;
    }

    .left-custom-menu-adp-wrap {
        padding: 20px 0;
    }

    .nav-item a {
        padding: 15px 20px;
        display: flex;
        align-items: center;
        color: #fff;
        text-decoration: none;
        font-size: 16px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        transition: background 0.3s ease;
    }

    .nav-item a i {
        margin-right: 10px;
        font-size: 18px;
    }

    .nav-item a:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    .dropdown-menu {
        background: #f5576c;
        border: none;
        box-shadow: 0 4px 15px rgba(0, 0, 0, 0.1);
        padding: 10px 0;
    }

    .dropdown-item {
        padding: 10px 20px;
        color: #fff;
        transition: background 0.3s ease;
    }

    .dropdown-item:hover {
        background: rgba(255, 255, 255, 0.1);
    }

    /* Animations */
    .animated {
        animation-duration: 0.5s;
    }

    .slideInLeft {
        animation-name: slideInLeft;
    }

    @keyframes slideInLeft {
        from {
            transform: translateX(-100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @media screen and (max-width: 768px) {
        .left-sidebar-pro {
            width: 200px;
        }

        .nav-item a {
            font-size: 14px;
        }

        .profile-img {
            width: 80px;
            height: 80px;
        }
    }
</style>
<?php } ?>
