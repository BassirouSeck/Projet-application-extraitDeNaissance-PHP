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
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Extrait de Naissance</title>
    <style>
        body {
            font-family: 'Times New Roman', Times, serif;
            font-size: 14px;
            margin: 0;
            padding: 0;
            background-color: #ffffff;
        }
        .page {
            width: 210mm;
            height: 297mm;
            padding: 20mm;
            box-sizing: border-box;
            background-color: #ffffff;
            border: 1px solid #000;
            border-radius: 5px;
        }
        .header {
            font-size: 14px;
            margin-bottom: 20px;
        }
        .header .left {
            text-align: left;
            float: left;
            width: 50%;
        }
        .header .right {
            text-align: right;
            float: right;
            width: 50%;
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
            font-size: 22px;
            margin-top: 20px;
            margin-bottom: 30px;
            color: #000;
        }
        .content {
            line-height: 1.5;
            margin-top: 30px;
        }
        .content p {
            margin: 10px 0;
        }
        .footer {
            margin-top: 50px;
            font-size: 14px;
        }
        .signature {
            text-align: right;
            margin-top: 40px;
            font-weight: bold;
        }
        .stamp {
            text-align: right;
            margin-top: 20px;
        }
        .uppercase {
            text-transform: uppercase;
        }
        .separator {
            border-bottom: 1px solid #000;
            margin: 15px 0;
        }
    </style>
</head>
<body>
    <div class="page">
        <!-- En-tête -->
        <div class="header">
            <div class="left uppercase">
                <strong>Région de Dakar</strong><br>
                Département de Dakar<br>
                Centre: Parcelles Assainies
            </div>
            <div class="right uppercase">
                <strong>République du Sénégal</strong><br>
                "Un Peuple - Un But - Une Foi"<br>
                *******************
            </div>
        </div>

        <div class="separator"></div>

        <!-- Titre section -->
        <div class="section-title">
            Extrait d'Acte de Naissance
        </div>

        <!-- Contenu principal -->
        <div class="content">
            <p>
                <strong>Numéro d'acte :</strong> <span><?php echo $row['ApplicationID']; ?></span>, inscrit au registre de l'année <span><?php echo date('Y', strtotime($row['DateofBirth'])); ?></span>.
            </p>
            <p>
                **Nom complet de l’enfant** : <span><?php echo strtoupper($row['FirstName'] . " " . $row['LastName']); ?></span>, né(e) le <span><?php echo strtoupper(strftime('%d %B %Y', strtotime($row['DateofBirth']))); ?></span> à <span><?php echo strtoupper($row['PlaceofBirth']); ?></span>.
            </p>
            <p>
                **Sexe** : <span><?php echo strtoupper($row['Gender']); ?></span>.
            </p>
            <p>
                **Fils/Fille de** : <br>
                - Père : <span><?php echo strtoupper($row['NameofFather']); ?></span><br>
                - Mère : <span><?php echo strtoupper($row['NameOfMother']); ?></span>.
            </p>
            <p>
                **Déclaration faite le** : <span><?php echo date('d F Y', strtotime($row['DateofReg'])); ?></span> par le déclarant <span><?php echo strtoupper($row['Declarant']); ?></span>.
            </p>
            <p>
                **Mention marginale** : (S'il y a lieu)
            </p>
        </div>

        <!-- Pied de page -->
        <div class="footer">
            <p class="uppercase" style="text-align: right;">
                Dakar, le <?php echo date('d F Y'); ?>
            </p>
            <div class="signature uppercase">
                L'Officier d'État Civil
            </div>
            <div class="stamp">
                <img src="<?php echo $_SERVER['DOCUMENT_ROOT']; ?>/file44.png" alt="Tampon" style="width: 150px;" />
            </div>
        </div>
    </div>
</body>
</html>

<?php 
}
$html = ob_get_clean();
$dompdf = new Dompdf();
$dompdf->setPaper('A4', 'portrait');
$dompdf->load_html($html);
$dompdf->render();
$dompdf->stream("Extrait-de-Naissance.pdf", array("Attachment" => false));
?>
