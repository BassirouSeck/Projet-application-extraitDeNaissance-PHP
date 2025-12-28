<?php
namespace Dompdf;
require_once '../admin/dompdf/autoload.inc.php';
ob_start();
$con = mysqli_connect("localhost", "root", "", "obcsdb");
if (mysqli_connect_errno()) {
    echo "Connection Fail: " . mysqli_connect_error();
}

$cid = intval($_GET['cid']);
$ret = mysqli_query($con, "SELECT tblapplication.*, tbluser.FirstName, tbluser.LastName, tbluser.MobileNumber, tbluser.Address 
                          FROM tblapplication 
                          JOIN tbluser ON tblapplication.UserID = tbluser.ID 
                          WHERE tblapplication.ApplicationID = '$cid'");

while ($row = mysqli_fetch_array($ret)) { 

$imagePath = 'images/file.png'; // Chemin de l'image modifié
$imageData = base64_encode(file_get_contents($imagePath));
$src = 'data:image/png;base64,' . $imageData;
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Extrait de Naissance</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 16px;
            margin: 0;
            padding: 0;
            background-color: #f5f5f5;
        }
        .page {
            width: 297mm;
            height: 210mm;
            padding: 20mm;
            box-sizing: border-box;
            position: relative;
            background-color: #ffffff;
            border: 1px solid #ccc;
            border-radius: 5px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .header {
            font-size: 16px;
            margin-bottom: 30px;
        }
        .header .left {
            text-align: left;
            float: left;
            width: 50%;
            line-height: 1.8;
        }
        .header .right {
            text-align: right;
            float: right;
            width: 50%;
            line-height: 1.8;
        }
        .header:after {
            content: "";
            display: table;
            clear: both;
        }
        .section-title {
            font-weight: bold;
            text-align: center;
            text-transform: uppercase;
            font-size: 24px;
            margin-top: 40px;
            margin-bottom: 30px;
            letter-spacing: 1px;
            color: #333;
        }
        .content {
            line-height: 1.8;
            text-align: left;
            margin-top: 20px;
            font-size: 16px;
            color: #555;
        }
        .content p {
            margin: 10px 0;
        }
        .footer {
            margin-top: 60px;
            font-size: 16px;
            color: #333;
        }
        .signature {
            text-align: right;
            margin-top: 60px;
            font-weight: bold;
        }
        .uppercase {
            text-transform: uppercase;
            letter-spacing: 0.6px;
        }
    </style>
</head>
<body>
    <div class="page">
        <!-- En-tête -->
        <div class="header">
            <div class="left uppercase">
                Région de Dakar<br>
                Département de Dakar<br>
                Centre: Parcelles Assainies
            </div>
            <div class="right uppercase">
                République du Sénégal<br>
                "Un Peuple - Un But - Une Foi"<br>
                *******************
            </div>
        </div>

        <!-- Titre section -->
        <div class="section-title">
            Bulletin de Naissance
        </div>

        <!-- Contenu principal -->
        <div class="content">
            <p class="uppercase">
                N°: <?php echo $row['ApplicationID']; ?> du registre de l'année <?php echo date('Y', strtotime($row['DateofBirth'])); ?>
            </p>
            <p class="uppercase">
                Le <?php echo strtoupper(strftime('%d %B %Y', strtotime($row['DateofBirth']))); ?> <br> est né(e) à <?php echo strtoupper($row['PlaceofBirth']); ?>,
                <?php echo strtoupper($row['FullName']); ?> <br>, enfant de <?php echo strtoupper($row['NameofFather']); ?> <br> et de <?php echo strtoupper($row['NameOfMother']); ?>.
            </p>
            <p class="uppercase">
                Délivré pour NOTE ...........................................................
            </p>
        </div>

        <!-- Pied de page -->
        <div class="footer">
    <p class="uppercase" style="text-align: right;">
        Dakar, le <?php echo date('d F Y'); ?>
    </p>
    <div class="signature uppercase" style="text-align: right;">
        L'officier d'État Civil
    </div>
    
    <div class="stamp" style="text-align: right; margin-top: 20px;">
    <img src="<?php echo $src; ?>" alt="Tampon" class="stamp">

    </div>
</div>

    </div>
</body>
</html>


<?php 
}
$html = ob_get_clean();
$dompdf = new Dompdf();
// Format plus large avec orientation paysage
$dompdf->setPaper('A3', 'landscape'); 
$dompdf->load_html($html);
$dompdf->render();
$dompdf->stream("Extrait-de-Naissance.pdf", array("Attachment" => false));
?>
