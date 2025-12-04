<?php
require_once 'model.php';
$db = new Database();

// =====================
// CREATE
// =====================

if (isset($_POST['action']) && $_POST['action'] === 'create') {
    
    // 1. Récupération des données avec des valeurs par défaut non nulles
    
    // Pour les chaînes (champs VARCHAR, TEXT, etc.) : utiliser une chaîne vide ''
    $name = $_POST['name'] ?? '';
    $firstname = $_POST['firstname'] ?? '';
    $province = $_POST['province'] ?? '';
    $region = $_POST['region'] ?? '';
    $district = $_POST['district'] ?? '';
    $fokontany = $_POST['fokontany'] ?? '';
    $place = $_POST['place'] ?? '';
    $tel = $_POST['tel'] ?? ''; // Laisser en chaîne pour des numéros de téléphone potentiellement non-entiers
    $other = $_POST['other'] ?? '';
    $remark = $_POST['remark'] ?? '';
    
    // Pour les entiers (champs INT, DECIMAL, etc.) : utiliser 0
    // Assurez-vous que les variables sont castées en int pour l'appel à la fonction create
    $total = (int)($_POST['total'] ?? 0);
    $cotisation = (int)($_POST['cotisation'] ?? 0); 
    
    // 2. Appel de la fonction de création
    $success = $db->create(
        $name, $firstname, $province, $region, $district,
        $fokontany, $place, $tel, $total, $cotisation, $other, $remark
    );
    
    // 3. Renvoi d'une réponse JSON propre
    header('Content-Type: application/json');

    if ($success) {
        echo json_encode(['success' => true, 'message' => 'Facture créée avec succès.']);
    } else {
        // Idéalement, ici vous logueriez l'erreur PDO réelle.
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la création de la facture.']);
    }
    
    exit;
}

// =====================
// FETCH  ✅ VERSION DATATABLES
// =====================
if (isset($_POST['action']) && $_POST['action'] === 'fetch') {

    $guests = $db->read(); // retourne un tableau PHP

    echo json_encode([
        "data" => $guests   // ✅ FORMAT OBLIGATOIRE POUR DATATABLES
    ]);
    exit;
}

// =====================
// SINGLE GUEST
// =====================
if (isset($_POST['workingId'])) {
    $workingId = (int) $_POST["workingId"];
    echo $db->getSingleGuest($workingId); // déjà en JSON
    exit;
}

//UPDATE

if(isset($_POST['action']) && $_POST['action'] === 'update'){
    $id = (int)$_POST['id'];
    $name = $_POST['name'];
    $firstname = $_POST['firstname'];
    $tel = $_POST['tel'];
    $province = $_POST['province'];
    $region = $_POST['region'];
    $district = $_POST['district'];
    $fokontany = $_POST['fokontany'];
    $place = $_POST['place'];
    $other = $_POST['other'];
    $remark = $_POST['remark'];
    $total = $_POST['total'];
    $cotisation = $_POST['cotisation'];

    $rowsAffected = $db->updateGuest($id, $name, $firstname, $province, $region, $district, $fokontany, $place, $tel, $total, $cotisation, $other, $remark);
    
    // s'assurer d'envoyer l'en-tête pour le JSON si ce n'est pas déjà fait ailleurs
    header('Content-Type: application/json');

    if ($rowsAffected > 0) {
        echo json_encode(['success' => true, 'message' => 'Mise à jour réussie.']);
    } else {
        // Cela peut arriver si l'ID n'existe pas ou si aucune donnée n'a changé.
        echo json_encode(['success' => false, 'message' => 'Aucune ligne affectée.']);
    }
    
    exit;
}

// =====================
// DELETE
// =====================
if (isset($_POST['action']) && $_POST['action'] === 'delete') {
    
    $id = (int)$_POST['id']; // On s'attend à recevoir l'ID sous la clé 'id'
    
    $rowsAffected = $db->deleteGuest($id);
    
    header('Content-Type: application/json');

    if ($rowsAffected > 0) {
        echo json_encode(['success' => true, 'message' => 'Suppression réussie.']);
    } else {
        echo json_encode(['success' => false, 'message' => 'ID introuvable ou déjà supprimé.']);
    }
    
    exit;
}
