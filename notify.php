<?php
// Récupération de la signature envoyée par CinetPay dans les headers
$cert_signature = $_SERVER['HTTP_X_CINETPAY_SIGNATURE'] ?? '';

// Récupération du corps de la requête
$payload = file_get_contents('php://input');

// Ta clé secrète (à garder bien cachée dans un fichier .env)
$api_secret = "VOTRE_SECRET_KEY";

// 2. Vérifier la signature CinetPay
// On génère notre propre signature pour comparer
$token = hash_hmac('sha256', $payload, $api_secret);

if ($cert_signature !== $token) {
    header("HTTP/1.1 403 Forbidden");
    die("Signature invalide ! Tentative de fraude détectée.");
}

// Si on arrive ici, la requête est authentique.
$data = json_decode($payload, true);
?>
<?php
// Connexion à ta base de données (Exemple avec PDO)
$db = new PDO('mysql:host=localhost;dbname=tabase', 'user', 'pass');

$transaction_id = $data['cpm_trans_id']; // ID venant de CinetPay

// 3. Empêcher double paiement avec token unique
$stmt = $db->prepare("SELECT status FROM commandes WHERE transaction_id = ?");
$stmt->execute([$transaction_id]);
$commande = $stmt->fetch();

if ($commande && $commande['status'] === 'PAYÉ') {
    // La commande est déjà traitée, on ne fait rien de plus
    die("Transaction déjà validée.");
}

// Sinon, on met à jour le statut
$update = $db->prepare("UPDATE commandes SET status = 'PAYÉ' WHERE transaction_id = ?");
$update->execute([$transaction_id]);

echo "Paiement validé avec succès.";
?>