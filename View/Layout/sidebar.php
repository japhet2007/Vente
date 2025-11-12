 <!-- Sidebar -->
        <div class="bg-white text-dark border-right" id="sidebar-wrapper">
            <div class="sidebar-heading  py-4">
                <i class="fas fa-store-alt me-2"></i>Gestion Vente
            </div>
            <div class="list-group list-group-flush ">
                <a href="/gesVente/dashboard" class="mb-2 list-group-item list-group-item-action border-0  <?= (isset($_GET['page']) and $_GET['page']=='dashboard' or isset($_GET['page']) and $_GET['page']=='index')? 'active': '' ?> "
                    data-content="dashboard">
                    <i class="fas fa-tachometer-alt me-2"></i>Tableau de Bord
                </a>
                
                <a href="/gesVente/categories" class="mb-2 list-group-item list-group-item-action  border-0 <?= (isset($_GET['page']) and $_GET['page']=='categories')? 'active': '' ?> " data-content="categories">
                    <i class="fas fa-boxes me-2"></i>Categories
                </a>
                <a href="/gesVente/produits" class="mb-2 border-0 list-group-item list-group-item-action <?= ( isset($_GET['page']) and $_GET['page']=='produits' or isset($_GET['page']) and $_GET['page']=='addproduit')? 'active': '' ?> " data-content="produits">
                    <i class="fas fa-boxes me-2"></i>Produits
                </a>
                <a href="/gesVente/fournisseurs" class="mb-2 border-0 list-group-item list-group-item-action  <?= ( isset($_GET['page']) and $_GET['page']=='fournisseurs' or isset($_GET['page']) and  $_GET['page']=='addfournisseur')? 'active': '' ?> "
                    data-content="fournisseurs">
                    <i class="fas fa-truck me-2"></i>Fournisseurs
                </a>
                <a href="/gesVente/personnels" class="mb-2 border-0 list-group-item list-group-item-action <?= (isset($_GET['page']) and $_GET['page']=='personnels' or isset($_GET['page']) and $_GET['page']=='addpersonnel')? 'active': '' ?> " data-content="personnel">
                    <i class="fas fa-users me-2"></i>Personnel
                </a>
                <a href="/gesVente/clients" class="mb-2 border-0 list-group-item list-group-item-action <?= ( isset($_GET['page']) and $_GET['page']=='clients' or isset($_GET['page']) and $_GET['page']=='addclient')? 'active': '' ?> " data-content="clients">
                    <i class="fas fa-user-friends me-2"></i>Clients
                </a>
                <a href="/gesVente/ventes" class="mb-2 border-0 list-group-item list-group-item-action  <?= ( isset($_GET['page']) and $_GET['page']=='ventes' )? 'active': '' ?> " data-content="commandes">
                    <i class="fas fa-shopping-cart me-2"></i>Ventes
                </a>
                <!-- <a href="#" class="mb-2 border-0 list-group-item list-group-item-action" data-content="rapports">
                    <i class="fas fa-chart-bar me-2"></i>Rapports
                </a> -->
                <a href="Controller/PersonnelController.php?action=logout" class="border-0 list-group-item list-group-item-action" data-content="rapports">
                    <i class="fas fa-sign-out-alt me-2"></i>Deconnexion
                </a>
            </div>
        </div>