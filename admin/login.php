<?php
session_start();
error_reporting(0);
include('includes/dbconnection.php');

if(isset($_POST['login'])) 
  {
    $username=$_POST['username'];
    $password=md5($_POST['password']);
    $sql ="SELECT ID FROM tbladmin WHERE UserName=:username and Password=:password";
    $query=$dbh->prepare($sql);
    $query-> bindParam(':username', $username, PDO::PARAM_STR);
    $query-> bindParam(':password', $password, PDO::PARAM_STR);
    $query-> execute();
    $results=$query->fetchAll(PDO::FETCH_OBJ);
    if($query->rowCount() > 0)
{
foreach ($results as $result) {
$_SESSION['obcsaid']=$result->ID;
}

  if(!empty($_POST["remember"])) {
    //COOKIES for username
    setcookie ("user_login",$_POST["username"],time()+ (10 * 365 * 24 * 60 * 60));
    //COOKIES for password
    setcookie ("userpassword",$_POST["password"],time()+ (10 * 365 * 24 * 60 * 60));
  } else {
    if(isset($_COOKIE["user_login"])) {
      setcookie ("user_login","");
      if(isset($_COOKIE["userpassword"])) {
        setcookie ("userpassword","");
      }
    }
  }
  $_SESSION['login']=$_POST['username'];
  echo "<script type='text/javascript'> document.location ='dashboard.php'; </script>";
} else{
  echo "<script>alert('Invalid Details');</script>";
}
}

?>
<!doctype html>
<html class="no-js" lang="en">

<head>
    <meta charset="utf-8">
    <meta http-equiv="x-ua-compatible" content="ie=edge">
    <title>Login | Système de certificat de naissance en ligne</title>
    <meta name="description" content="Système de certificat de naissance en ligne">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <link rel="stylesheet" href="css/bootstrap.min.css">
    <link rel="stylesheet" href="css/font-awesome.min.css">
    <link rel="stylesheet" href="css/style.css">
    <style>
        /* Style for the login page */
        body {
            background: linear-gradient(to right, #6a11cb, #2575fc);
            height: 100vh;
            font-family: 'Arial', sans-serif;
        }

        .login-container {
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100%;
        }

        .login-box {
            background-color: white;
            padding: 40px;
            border-radius: 10px;
            box-shadow: 0px 10px 40px rgba(0, 0, 0, 0.1);
            width: 100%;
            max-width: 400px;
            text-align: center;
        }

        .login-box h1 {
            margin-bottom: 20px;
            font-size: 26px;
            color: #333;
            font-weight: bold;
        }

        .login-box .login-input {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border-radius: 5px;
            border: 1px solid #ccc;
        }

        .login-box .login-btn {
            width: 100%;
            padding: 10px;
            background-color: #6a11cb;
            color: white;
            border: none;
            border-radius: 5px;
            font-weight: bold;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }

        .login-box .login-btn:hover {
            background-color: #2575fc;
        }

        .login-box .forgot-password,
        .login-box a {
            font-size: 14px;
            color: #666;
            text-decoration: none;
            display: block;
            margin-top: 15px;
        }

        .login-box a:hover {
            color: #2575fc;
        }

        .remember-me {
            margin: 10px 0;
            text-align: left;
        }

        .remember-me input {
            margin-right: 10px;
        }

        /* Responsive design */
        @media (max-width: 768px) {
            .login-box {
                padding: 30px;
            }
        }
    </style>
</head>

<body>
    <div class="login-container">
        <div class="login-box">
            <h1>Connexion Agent</h1>
            <form method="post" name="login">
                <input type="text" name="username" class="login-input" placeholder="Nom d'utilisateur" value="<?php if(isset($_COOKIE["user_login"])) { echo $_COOKIE["user_login"]; } ?>" required>
                <input type="password" name="password" class="login-input" placeholder="Mot de passe" value="<?php if(isset($_COOKIE["userpassword"])) { echo $_COOKIE["userpassword"]; } ?>" required>
                
                <div class="remember-me">
                    <label>
                        <input type="checkbox" name="remember" <?php if(isset($_COOKIE["user_login"])) { ?> checked <?php } ?>> Se souvenir de moi
                    </label>
                </div>
                
                <button type="submit" name="login" class="login-btn">Connexion</button>

                <a href="forgot-password.php" class="forgot-password">Mot de passe oublié ?</a>
                <a href="../index.php">Retour à l'accueil</a>
            </form>
        </div>
    </div>

    <script src="js/vendor/jquery-1.11.3.min.js"></script>
    <script src="js/bootstrap.min.js"></script>
</body>

</html>
