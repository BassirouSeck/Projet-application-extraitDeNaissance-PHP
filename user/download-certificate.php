<?php
namespace Dompdf;
require_once '../admin/dompdf/autoload.inc.php';
ob_start();
$con = mysqli_connect("localhost", "root", "", "obcsdb");
if (mysqli_connect_errno()) {
    echo "Connection Fail" . mysqli_connect_error();
}

$cid = intval($_GET['cid']);
$ret = mysqli_query($con, "SELECT tblapplication.*, tbluser.FirstName, tbluser.LastName, tbluser.Address 
                          FROM tblapplication 
                          JOIN tbluser ON tblapplication.UserID = tbluser.ID 
                          WHERE tblapplication.ApplicationID = '$cid'");

while ($row = mysqli_fetch_array($ret)) {

// Charger et encoder l'image en base64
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
        }
        .page {
            width: 297mm;
            height: 210mm;
            padding: 20mm;
            box-sizing: border-box;
            border: 8px double black;
            position: relative;
        }
        .header, .section-title, .content, .footer {
            margin-bottom: 15px;
        }
        .header {
            font-size: 16px;
            font-weight: bold;
            display: flex;
            justify-content: space-between;
            padding-bottom: 10px;
            position: relative;
        }
        .location-info {
            font-size: 18px;
            line-height: 1.5;
        }
        .header .right-section {
            text-align: right;
            position: absolute;
            top: 0;
            right: 0;
        }
        .right-section .title {
            font-size: 20px;
            font-weight: bold;
        }
        .right-section .subtitle {
            font-size: 16px;
            font-style: italic;
            text-align: center;
        }
        .section-title {
            text-align: center;
            font-size: 18px;
            font-weight: bold;
            text-transform: uppercase;
            padding: 5px;
            border: 2px solid black;
        }
        .content {
            padding: 10px;
            border: 1px solid black;
            line-height: 1.6;
            position: relative;
        }
        .signature-section {
            text-align: right;
            margin-top: -20px;
            position: absolute;
            top: 10px;
            right: 10px;
        }
        .footer {
            font-size: 12px;
            text-align: center;
            margin-top: 20mm;
        }
        .stamp {
            width: 100px;
            margin-top: 10px;
        }
    </style>
</head>
<body>

<div class="page">
    <div class="header">
        <div class="location-info">
            <p>Région : Dakar</p>
            <p>Département : Dakar</p>
            <p>Commune : Parcelles Assainies</p>
        </div>
        <div class="right-section">
            <p class="title">République du Sénégal</p>
            <p class="subtitle">Un Peuple - Un But - Une Foi</p>
            <p class="title">ÉTAT CIVIL</p>
            <p>Centre de : <?php echo isset($row['Centre']) ? $row['Centre'] : 'Non spécifié'; ?></p>
        </div>
    </div>

    <div class="section-title">
        Extrait du Registre des Actes de Naissance
    </div>

    <div class="content">
        <p>Pour l'année : <strong><?php echo date('Y', strtotime($row['DateofBirth'])); ?></strong></p>
        <p>N° dans le registre : <strong><?php echo $row['ApplicationID']; ?></strong></p>
        <p>Le <strong><?php echo date('d', strtotime($row['DateofBirth'])); ?></strong> 
           <?php echo date('F', strtotime($row['DateofBirth'])); ?> 
           <strong><?php echo date('Y', strtotime($row['DateofBirth'])); ?></strong>, 
           est né(e) à <strong><?php echo $row['PlaceofBirth']; ?></strong>, 
           un enfant de sexe <strong><?php echo $row['Gender'] == 'M' ? 'Masculin' : 'Féminin'; ?></strong>.</p>
        <p>Nom et Prénom : <strong><?php echo $row['FullName']; ?></strong></p>
        <p>Prénom du père : <strong><?php echo $row['NameofFather']; ?></strong>, né le <strong><?php echo date('d/m/Y', strtotime($row['date_nais_parent'])); ?></strong> à <strong><?php echo $row['lieu_nais_pere']; ?></strong></p>
        <p>Prénom et nom de la mère : <strong><?php echo $row['NameOfMother']; ?></strong>, née le <strong><?php echo date('d/m/Y', strtotime($row['date_nais_mere'])); ?></strong> à <strong><?php echo $row['lieu_nais_mere']; ?></strong></p>
    </div>

    <div class="content" style="border: none;">
        <p>Extrait délivré par le centre de : <br> Parcelles Assainies</p>
    
        <div class="signature-section">
            <p>Pour extrait certifié conforme</p>
            <p>Parcelles Assainies, le <?php echo date('d/m/Y'); ?></p>
            <p>L'Officier d'État Civil soussigné</p>
            <img src="<?php echo $src; ?>" alt="Tampon" class="stamp" height="150" width="150">
        </div>
    </div>

    <div class="footer">
    </div>
</div>

</body>
</html>

<?php 
}
$html = ob_get_clean();
$dompdf = new Dompdf();
$dompdf->setPaper('A3', 'landscape');
$dompdf->load_html($html);
$dompdf->render();
$dompdf->stream("Extrait-de-Naissance.pdf", array("Attachment" => false));
?>
