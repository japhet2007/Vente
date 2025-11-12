<?php

require 'controller.php';
$action = isset($_GET['action']) ? $_GET['action'] : '';

if ($action == 'add') {

	// Récupération des données du formulaire
	$nom = $_POST['nom'] ?? '';
	$prenom = $_POST['prenom'] ?? '';
	$tel = $_POST['tel'] ?? '';
	$email = $_POST['email'] ?? '';
	
	// Vérification des champs obligatoires
	if(empty($nom) || empty($prenom) || empty($tel) || empty($email)) {
		echo json_encode(['success' => false, 'message' => 'Tous les champs obligatoires doivent être remplis.']);
		exit;
	}

	// Appel du modèle Client
	$res = $fournisseurModel->createUpdate($nom, $prenom, $email, $tel);
	if(empty($res)) {
		echo json_encode(['success' => false, 'message' => "Erreur lors de l'ajout du client."]);
		exit;
	} else {
		echo json_encode(['success' => true, 'message' => 'Fournisseur '.$nom.' ajouté avec succès.']);
		exit;
	}
}else
if($action=='findAll'){
	$res = $fournisseurModel->find();
	if(!empty($res)){
		echo json_encode(['success'=>true, 'fournisseurs'=>$res]);
	}else{
		echo json_encode(['success'=>false, 'message'=>"Erreur"]);
	}
}else
if($action=="delete"){
	$id = $_GET['id'];
    $res = $fournisseurModel->delete($id);
    if (empty($res)) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression du personnel.']);
        exit;
    } else {
        echo json_encode(['success' => true, 'message' => 'suppression reussie']);
    }
}