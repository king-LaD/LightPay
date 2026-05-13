<?php
// Simulation de réception de données (ex: via POST)
$montant = $_POST['amount'] ?? 0;
$email = $_POST['email'] ?? '';

// 1. Vérifier que le montant est > 0
if (!is_numeric($montant) || $montant <= 0) {
    die("Erreur : Le montant doit être un nombre positif.");
}

// 2. Vérifier que l'email est valide
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    die("Erreur : Format d'email invalide.");
}

// Si tout est OK, on génère un ID de transaction unique pour l'étape 3
$transaction_id = bin2hex(random_bytes(10)); 
// Redirection vers CinetPay avec ces données...
?>