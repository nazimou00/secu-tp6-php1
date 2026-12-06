<?php
// Associative array 
$serveurs = array(
    "api-01"   => array("cpu" => 45, "ram" => 60, "status" => "1"),
    "api-02"   => array("cpu" => 92, "ram" => 78, "status" => "1"),
    "db-prod"  => array("cpu" => 70, "ram" => 95, "status" => "1"),
    "web-01"   => array("cpu" => 30, "ram" => 40, "status" => "1"),
    "web-02"   => array("cpu" => 55, "ram" => 65, "status" => "0"),
    "cache-01" => array("cpu" => 88, "ram" => 92, "status" => "1")
);

// Variables 
$total_online_servers = 0;
$somme_scores = 0;
$best_score = -1;
$best_serv = "";
$lignes = array();

// foreach loop 
foreach ($serveurs as $nom => $infos) {
    $cpu    = $infos["cpu"];
    $ram    = $infos["ram"];
    $status = $infos["status"];

    // Operators 
    $score = 100 - ($cpu + $ram) / 2;

    // if/elseif/else (slide 67)
    if ($cpu > 85 || $ram > 90) {
        $etat = "CRITIQUE";
    } elseif ($score >= 50) {
        $etat = "OK";
    } else {
        $etat = "ATTENTION";
    }

    if ($status == "0") {
        $couleur = "rgb(200,200,200)";
    } elseif ($etat == "CRITIQUE") {
        $couleur = "rgb(255,180,180)";
    } elseif ($score >= 50) {
        $couleur = "rgb(180,255,180)";
    } else {
        $couleur = "rgb(255,220,150)";
    }

    if ($status == "1") {
        $texteStatus = "online";
        $total_online_servers++;
    } else {
        $texteStatus = "offline";
    }

    $somme_scores += $score;

    if ($score > $best_score) {
        $best_score = $score;
        $best_serv  = $nom;
    }

    $lignes[] = array(
        "nom" => $nom, "cpu" => $cpu, "ram" => $ram,
        "status" => $texteStatus, "score" => $score,
        "etat" => $etat, "couleur" => $couleur
    );
}

$moy_scores = $somme_scores / count($serveurs);
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Monitoring de serveurs</title>
</head>
<body>

<table id="table1" border="1">
    <tr>
        <th>Serveur</th>
        <th>CPU%</th>
        <th>RAM%</th>
        <th>Status</th>
        <th>Score</th>
        <th>État</th>
    </tr>
    <?php
    // foreach loop 
    foreach ($lignes as $l) {
    ?>
        
        <tr class="row" style="background-color: <?php echo $l['couleur']; ?>">
            <td class="serveur"><?php echo $l['nom']; ?></td>
            <td class="cpu"><?php echo $l['cpu']; ?></td>
            <td class="ram"><?php echo $l['ram']; ?></td>
            <td class="status"><?php echo $l['status']; ?></td>
            <td class="score"><?php echo $l['score']; ?></td>
            <td class="etat"><?php echo $l['etat']; ?></td>
        </tr>
    <?php
    }
    ?>
</table>

<h3>Résumé</h3>
<p>Serveurs online: <span id="total_online_servers"><?php echo $total_online_servers; ?></span></p>
<p>Score moyen: <span id="moy_scores"><?php echo $moy_scores; ?></span></p>
<p>Meilleur serveur: <span id="best_serv"><?php echo $best_serv . " (" . $best_score . ")"; ?></span></p>

</body>
</html>