<?php
// Associative array 
$etudiantsNote = array(
    "JOHN"   => 9,
    "BOB"    => 15.5,
    "RAYANE" => 7,
    "ROSIE"  => 13
);


function estAdmissible($note)
{
    if ($note >= 10) {
        return true;
    } else {
        return false;
    }
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Etudiants-Note</title>
</head>
<body>
    <table id="table1" border="1">
        <tr>
            <th>Etudiant</th>
            <th>Note</th>
        </tr>
        <?php
        // foreach loop 
        foreach ($etudiantsNote as $nom => $note) {
            if (estAdmissible($note)) {
                $couleur = "rgb(136,248,136)";
            } else {
                $couleur = "rgb(251,173,173)";
            }
        ?>
            <tr class="row">
                
                <td class="etud"><?php echo $nom; ?></td>
                <td class="note" style="background-color: <?php echo $couleur; ?>"><?php echo $note; ?></td>
            </tr>
        <?php
        }
        ?>
    </table>
</body>
</html>