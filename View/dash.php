<div class="content-section" id="dashboard-content">
    <h1 class="mt-4"><i class="fa fa-tachometer-alt text-dark me-2"></i>Tableau de Bord</h1>
    <div class="row mt-4">
        <div class="col-xl-3 col-md-6 mb-4 ">
            <div class="card btn-primary border-0 bg-gradient shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-white text-uppercase mb-1">
                                <i class="fa fa-shopping-cart me-1"></i> Ventes (Mois)</div>
                            <div class="h5 mb-0 font-weight-bold text-white" id="orders-count">30
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-shopping-cart fa-2x text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success bg-success shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-white text-uppercase mb-1">
                                <i class="fa fa-box-open me-1"></i> Produits</div>
                            <div class="h5 mb-0 font-weight-bold text-white" id="products-count">
                                350</div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-boxes fa-2x text-white "></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info bg-dark shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-white text-uppercase mb-1">
                                <i class="fa fa-user-friends me-1"></i> Clients</div>
                            <div class="h5 mb-0 font-weight-bold text-white" id="clients-count">90
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-user-friends fa-2x text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning bg-danger  shadow h-100 py-2">
                <div class="card-body">
                    <div class="row no-gutters align-items-center">
                        <div class="col mr-2">
                            <div class="text-xs font-weight-bold text-white fs-6 text-uppercase mb-1">
                                <i class="fa fa-exclamation-triangle me-1"></i> Alertes Stock</div>
                            <div class="h5 mb-0 font-weight-bold text-white" id="alerts-count">471
                            </div>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-exclamation-triangle fa-2x text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="row">
        <div class="col-lg-8 col-md-12 col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-gradient" style="background: #150a1dff">
                    <h6 class="m-0 font-weight-bold text-white fs-4"><i class="fa fa-list-alt me-2"></i>Dernières Ventes</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="recent-orders" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th><i class="fa fa-hashtag"></i> N° Vente</th>
                                    <th><i class="fa fa-user"></i> Client</th>
                                    <th><i class="fa fa-calendar"></i> Date</th>
                                    <th><i class="fa fa-money-bill"></i> Total</th>
                                    <th><i class="fa fa-info-circle"></i> Statut</th>
                                </tr>
                            </thead>
                            <tbody id="tableLastSells">
                                <!-- Rempli dynamiquement -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
        <div class=" col-lg-4 col-md-12 col-12">
            <div class="card shadow mb-4">
                <div class="card-header py-3 bg-danger bg-gradient">
                    <h6 class="m-0 font-weight-bold text-white fs-4"><i class="fa fa-exclamation-circle me-2"></i>Produits Faible Stock</h6>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered" id="low-stock" width="100%" cellspacing="0">
                            <thead>
                                <tr>
                                    <th><i class="fa fa-box"></i> Produit</th>
                                    <th><i class="fa fa-cubes"></i> Stock</th>
                                </tr>
                            </thead>
                            <tbody id="tableLowStock">
                                <!-- Rempli dynamiquement -->
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="Assets/js/loadDashboard.js"></script>