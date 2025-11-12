<?php
require 'controller.php';
session_start();
$action = isset($_GET['action']) ? $_GET['action'] : '';
if ($action == 'add') {
    // Récupération des données du formulaire
    $nom = $_POST['nom'] ?? '';
    $prenom = $_POST['prenom'] ?? '';
    $tel = $_POST['tel'] ?? '';
    $email = $_POST['email'] ?? '';
    $sexe = $_POST['sexe'] ?? '';
    $mdp = $_POST['mdp'] ?? '';
    $role = $_POST['role'] ?? '';
    $photo = '';
    if (isset($_FILES['photo']) && $_FILES['photo']['error'] == UPLOAD_ERR_OK) {
        $photo = $_FILES['photo']['name'];
        // Vous pouvez ajouter ici le code pour déplacer le fichier uploadé
    }

    // Vérification des champs obligatoires
    if (empty($nom) || empty($prenom) || empty($tel) || empty($email) || empty($sexe) || empty($mdp) || empty($role)) {
        echo json_encode(['success' => false, 'message' => 'Tous les champs obligatoires doivent être remplis.']);
        exit;
    }

    $passwordHash = password_hash($mdp, PASSWORD_DEFAULT);
    // Appel du modèle Personnel
    $res = $personnelModel->createUpdate($nom, $prenom, $email, $sexe, $tel, $passwordHash, $role);
    if (empty($res)) {
        echo json_encode(['success' => false, 'message' => "Erreur lors de l'ajout du personnel."]);
        exit;
    } else {
        $new_name = time() . "_" . $res . "_" . $photo;
        $path = 'uploads/' . $new_name;
        $personnelModel->savePersonnelPhoto($res, $path);
        if (move_uploaded_file($_FILES['photo']['tmp_name'], '../uploads/' . $new_name)) {
            echo json_encode(['success' => true, 'message' => 'Personnel ajouté avec succès.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Erreur lors de l\'upload de la photo.']);
        }
        exit;
    }
} else
    if ($action == "findAll") {
        $res = $personnelModel->find();
        if (empty($res)) {
            echo json_encode(['success' => false, 'message' => 'Aucun personnel trouve.']);
            exit;
        } else {
            echo json_encode(['success' => true, 'personnels' => $res]);
            exit;
        }
    } else
        if ($action == "delete") {
            $id = $_GET['id'];
            $res = $personnelModel->delete($id);
            if (empty($res)) {
                echo json_encode(['success' => false, 'message' => 'Erreur lors de la suppression du personnel.']);
                exit;
            } else {
                echo json_encode(['success' => true, 'message' => 'suppression reussie']);
            }
        } else
            if ($action == "login") {
                extract($_POST);
                $user = $personnelModel->findByEmail($_POST['email']);
                if (empty($user)) {
                    $_SESSION['error'] = [
                        'texte' => "Cet utilisateur n'existe pas",
                        'code' => 1
                    ];
                    header("Location: ../login");
                } else {
                    if (password_verify($_POST['mdp'], $user->mdp)) {

                        $_SESSION['user'] = $user;

                        // json_encode(['success'=>true, 'user'=>"texte"]);

                        header("Location: ../index");
                    } else {

                        $_SESSION['error'] = [
                            'texte' => "Email ou mot de passe invalide",
                            'code' => 1
                        ];

                        header("Location: ../login");

                    }
                }

            }else
                if ($action == "logout") {
                    if (isset($_SESSION['user'])) {
                        session_unset();
                        session_destroy();
                        header("Location: ../login");
                    }
                }

?>