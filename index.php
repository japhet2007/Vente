<?php
session_start();

include 'Model/LigneVente.php';

include 'Model/Vente.php';

// include 'Model/Fournisseur.php';
// include 'Model/Categories.php';

// $url=isset($_GET['page']) ? rtrim($_GET['page'],'/'):'';
// var_dump($url);

if(!isset($_SESSION['user'])){
    header("Location: /login");
    exit;
}

$page=null;
if(isset($_GET['page'])) {
    $page = $_GET['page'];
} else {
    $page = 'index.php'; // Default page
}

?>
<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de Bord - Gestion Commerciale</title>
    <link rel="shortcut icon" href="Assets/img/ico.jpg" type="image/x-icon">
    <script src="Assets/js/script.js"></script>
    <!-- Bootstrap CSS -->
    <!-- <link rel="stylesheet" href="dist/morph/bootstrap.min.css"> -->
    <!-- <link href="css/bootstrap.min(3).css" rel="stylesheet"> -->
    <link href="Assets/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="Assets/css/all.min.css">
    <!-- Custom CSS -->
    <link rel="stylesheet" href="Assets/css/style.css">

    <link rel="stylesheet" href="Assets/jquery.dataTables.min.css">

    <script src="Assets/js/jquery.min.js"></script>
    <script src="Assets/jquery.dataTables.min.js"></script>
    <!-- jQuery -->
     <script src="Assets/sweetalert.min.js"></script>
 
   
</head>

<body style="background: #f7f7f7ff;">
    <div class="d-flex position-relative" id="wrapper">
       
        <!-- Sidebar -->
        <?php
            require 'View/Layout/sidebar.php';
        ?>

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <!-- Top Navigation -->
           <?php
                require 'View/Layout/navbar.php';
           ?>

            <!-- Main Content -->
            <div class="container-fluid px-4 pt-3 position-static">
                <div class="content-area">
                    <?php
                        if($page=="index"){
                            require 'View/dash.php';
                        } else
                        if($page=="addclient") {
                            require 'View/client/add.php';
                        } else
                        if($page=="clients"){
                            require 'View/client/list.php';
                        }else
                        if($page=="categories") {
                            require 'View/categorie/list.php';
                        } else
                        if($page=="addproduit") {
                            require 'View/produit/add.php';
                        } else
                        if($page=="produits"){
                            require 'View/produit/list.php';
                        }else
                        if($page=="addfournisseur") {
                            require 'View/fournisseur/add.php';
                        } else
                        if($page=="fournisseurs"){
                            require 'View/fournisseur/list.php';
                        }else
                        if($page=="addpersonnel") {
                            require 'View/personnel/add.php';
                        } else 
                        if($page=="personnels"){
                            require "View/personnel/list.php";
                        }else
                        if($page=="ventes") {
                            require 'View/vente/list.php';
                        } else 
                        if($page=="dashboard") {
                            require 'View/dash.php';
                        } else
                        if($page=="facture"){
                            require 'View/statistiques/facture.php';
                        }else{
                            echo "<h1 class='text-center'>Page non trouvée</h1>";
                        }
                    ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap Bundle with Popper -->
    <script src="Assets/js/bootstrap.bundle.min.js"></script>
    <script src="Assets/js/all.min.js"></script>
    <script src="Assets/js/script.js"></script>
    <!-- jQuery -->
    <!-- Custom JS -->

    
    
    
    

</body>

</html>