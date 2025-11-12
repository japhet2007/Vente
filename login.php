<?php
session_start();
    if(isset($_SESSION['user'])){
        session_destroy();
    }
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="Assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="Assets/css/all.min.css">
    <link rel="stylesheet" href="Assets/css/login.css">
</head>

<body style="background-image: url('Assets/img/plane.webp');">
    <div class="container-fluid vh-100  d-flex justify-content-center align-items-center">
        
        <div class="col-5 mx-auto card bg-form p-3 py-5 rounded-3">
            <div>
                
            </div>
            <form id="loginForm" method="post"  action="Controller/PersonnelController.php?action=login">
                <div>
                    <h1 class="text-white text-center"><i class="fa fa-users mx-2"></i>Se connecter</h1>
                </div>
                
                <div class="form-floating my-3">
                    <input type="email" name="email" id="email" class="form-control" required placeholder="Email">
                    <label for="email">Email:</label>
                </div>
                <div class="form-floating my-3">
                    <input type="password" name="mdp" id="mdp" class="form-control" required placeholder="Mot de passe">
                    <label for="mdp">Mot de passe:</label>
                </div>
                <div class="text-center">
                    <button class="btn btn-soumettre p-1 py-2  px-5 fw-bold rounded-pill" type="submit" id="envoyer"><i class="fa fa-location-arrow mx-2"></i>Soumettre</button>
                </div>
               
            </form>
             <?php
                    if(isset($_SESSION['error'])){
                        $texte=$_SESSION['error']['texte'];
                    ?>
                        <div class="badge text-danger fs-5 w-100 my-1"><?=  $texte; ?> </div>
                    <?php
                    }else{
                        ?>
                        <div> </div>
                        <?php
                    }
                        ?>
                    
        </div>
        
    </div>
    

<script src="Assets/js/all.min.js"></script>
</body>

</html>