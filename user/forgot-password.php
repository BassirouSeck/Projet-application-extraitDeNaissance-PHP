<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['submit'])) 
{ 
    $email = $_POST['email'];
    $applicationID = $_POST['application_id'];
    $newpassword = md5($_POST['newpassword']);

    // Vérifier si l'ApplicationID est présent dans la base de données
    $sql = "SELECT ApplicationID FROM tblapplication WHERE ApplicationID=:application_id";
    $query = $dbh->prepare($sql);
    $query->bindParam(':application_id', $applicationID, PDO::PARAM_STR);
    $query->execute();
    
    if($query->rowCount() > 0) 
    {
        // Si l'ApplicationID existe, mettre à jour le mot de passe
        $con = "UPDATE tblapplication SET Password=:newpassword WHERE ApplicationID=:application_id";
        $chngpwd1 = $dbh->prepare($con);
        $chngpwd1->bindParam(':newpassword', $newpassword, PDO::PARAM_STR);
        $chngpwd1->bindParam(':application_id', $applicationID, PDO::PARAM_STR);
        $chngpwd1->execute();
        
        echo "<script>alert('Votre mot de passe a été changé avec succès');</script>";
    } 
    else 
    {
        echo "<script>alert('L\'ApplicationID est invalide');</script>"; 
    }
}
?>

<!doctype html>
<html class="no-js" lang="en">
<head>
    <title>Mot de passe oublié | Système de Certificat de Naissance en Ligne</title>
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css?family=Open+Sans:300,300i,400,400i,700,700i,800" rel="stylesheet">
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <!-- Autres CSS -->
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/adminpro-custon-icon.css">
    <link rel="stylesheet" href="css/meanmenu.min.css">
    <link rel="stylesheet" href="css/jquery.mCustomScrollbar.min.css">
    <link rel="stylesheet" href="css/animate.css">
    <link rel="stylesheet" href="css/normalize.css">
    <link rel="stylesheet" href="css/form.css">
    <link rel="stylesheet" href="style.css">
    <link rel="stylesheet" href="css/responsive.css">
    <script src="js/vendor/modernizr-2.8.3.min.js"></script>
    <script type="text/javascript">
    function valid()
    {
        if(document.chngpwd.newpassword.value != document.chngpwd.confirmpassword.value)
        {
            alert("Les champs Nouveau Mot de passe et Confirmer le mot de passe ne correspondent pas !!");
            document.chngpwd.confirmpassword.focus();
            return false;
        }
        return true;
    }
    </script>
</head>

<body class="materialdesign">
    <div class="wrapper-pro">
        <!-- Formulaire de réinitialisation de mot de passe -->
        <div class="login-form-area mg-t-30 mg-b-40">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-lg-4"></div>
                    <form class="adminpro-form" method="post" name="chngpwd" onSubmit="return valid();">
                        <div class="col-lg-4">
                            <div class="login-bg">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="login-title">
                                            <h1 style="color: blue">Oublier le mot de passe</h1>
                                        </div>
                                    </div>
                                </div>
                                 
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="login-input-head">
                                            <p>ID d'application</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="login-input-area">
                                            <input type="text" name="application_id" placeholder="Application ID" required="true">
                                            <i class="fa fa-user login-user" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="login-input-head">
                                            <p>Nouveau mot de passe</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="login-input-area">
                                            <input type="password" name="newpassword" placeholder="Nouveau Mot de passe" required="true"/>
                                            <i class="fa fa-lock login-user" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-4">
                                        <div class="login-input-head">
                                            <p>Confirmer le mot de passe</p>
                                        </div>
                                    </div>
                                    <div class="col-lg-8">
                                        <div class="login-input-area">
                                            <input class="form-control" type="password" name="confirmpassword" placeholder="Confirmer Mot de passe" required="true" />
                                            <i class="fa fa-lock login-user" aria-hidden="true"></i>
                                        </div>
                                    </div>
                                </div>
                                  
                                <div class="row">
                                    <div class="col-lg-4"></div>
                                    <div class="col-lg-8">
                                        <div class="login-button-pro">
                                            <button type="submit" class="login-button login-button-lg" name="submit">Réinitialiser</button>
                                        </div>
                                        <p><a href="login.php">Avez-vous déjà un compte ? Se connecter</a></p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </form>
                    <div class="col-lg-4"></div>
                </div>
            </div>
        </div>
    </div>
    <?php include_once('includes/footer.php');?>
    <script src="js/vendor/jquery-1.11.3.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
    <script src="js/jquery.meanmenu.js"></script>
    <script src="js/jquery.mCustomScrollbar.concat.min.js"></script>
    <script src="js/jquery.sticky.js"></script>
    <script src="js/jquery.scrollUp.min.js"></script>
    <script src="js/jquery.form.min.js"></script>
    <script src="js/jquery.validate.min.js"></script>
    <script src="js/form-active.js"></script>
    <script src="js/main.js"></script>
</body>
</html>
