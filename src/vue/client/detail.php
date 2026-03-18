<body>
<?php
use App\SaeDevWeb\Modele\DataObject\Client;
/** @var Client $client */
echo "<p> Client ". (htmlspecialchars($client->getNomClient())) ." ". htmlspecialchars($client->getPrenomClient()) . " de login " . htmlspecialchars($client->getLogin())." d'adresse ". htmlspecialchars($client->getAdressePostale())." et de numéro ".htmlspecialchars($client->getNumTel())."</p>";
?>
</body>