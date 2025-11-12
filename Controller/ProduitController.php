<?php
require 'controller.php';

$action = isset($_GET['action']) ? $_GET['action'] : '';
if ($action == 'add') {
    // header('Content-Type: application/json');

    // Récupération des données du formulaire
    $designation = $_POST['des'] ?? '';
    $prix = $_POST['prix'] ?? '';
    $qte = $_POST['qte'] ?? '';
    $date_fab = $_POST['date_fab'] ?? '';
    $date_exp = $_POST['date_exp'] ?? '';
    $cat = (int) $_POST['cat'] ?? '';
    $alerte = $_POST['alerte'] ?? '';
    // Pour l'image, il faut gérer $_FILES si le champ est envoyé
    $image = '';
    if (isset($_FILES['image']) && $_FILES['image']['error'] == UPLOAD_ERR_OK) {
        $image = $_FILES['image']['name'];
        // Vous pouvez ajouter ici le code pour déplacer le fichier uploadé
    }

    // Vérification des champs obligatoires
    if (empty($designation) || empty($prix) || empty($qte) || empty($date_fab) || empty($date_exp) || empty($cat)) {
        echo json_encode(['success' => false, 'message' => 'Tous les champs obligatoires doivent être remplis.']);
        exit;
    }

    // Appel du modèle produit
    $res = $produitModel->createUpdate($designation, $prix, $qte, $alerte, $cat, $date_fab, $date_exp, );

    if (empty($res)) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'ajout du produit.']);
        exit;
    } else {
        $new_name = time() . "_" . $res . "_" . $image;
        $path = 'uploads/' . $new_name;
        $produitModel->saveProductImage($res, $path);
        if (move_uploaded_file($_FILES['image']['tmp_name'], '../uploads/' . $new_name)) {
            echo json_encode(['success' => true, 'message' => 'Produit ajouté avec succès.' . $new_name]);
        } else {
            echo json_encode(['success' => true, 'message' => 'Erreur lors de l\'upload.']);
        }
    }
} else
if ($action == 'update') {
        // ...code update produit...
} else
if ($action == 'delete') {
    $id = $_GET['id'];
    $res = $produitModel->delete($id);
    if (empty($res)) {
        echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression du personnel.']);
        exit;
    } else {
        echo json_encode(['success' => true, 'message' => 'suppression reussie']);
    }
} else
if ($action == 'findByName') {
    $res = $produitModel->findByName($_POST['typed']);

    if (!empty($res)) {
        echo json_encode(['success' => true, 'produits' => $res]);
    } else {
        echo json_encode(['success' => false, 'message' => "Aucun Produit trouve"]);

    }
}else
if ($action == "findAll") {
	$res = $produitModel->find();
	if (empty($res)) {
		echo json_encode(['success' => false, 'message' => 'Aucun Produit trouve.']);
		exit;
	} else {
		echo json_encode(['success' => true, 'produits' => $res]);
		exit;
	}
}else
if($action=="count"){
    $nbre=$produitModel->countProducts();
    echo json_encode(['success'=>true, 'number'=>$nbre]);
}else
if($action=="countLowStock"){
    $nbre=$produitModel->countProductsWithLowStock();
    echo json_encode(['success'=>true, 'number'=>$nbre]);
}else
if ($action == "ProductsWithLowStock") {
	$res = $produitModel->ProductsWithLowStock(15);
	if (empty($res)) {
		echo json_encode(['success' => false, 'message' => 'Aucun Produit trouve.']);
		exit;
	} else {
		echo json_encode(['success' => true, 'productsLow' => $res]);
		exit;
	}
}
?>