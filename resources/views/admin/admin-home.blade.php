@extends('Layouts.adminheader')

@section('content')
<div class="admin-home mt-150 mb-150">
    <div class="container">
        <h2 class="text-center mb-5">Bienvenue sur le tableau de bord administrateur</h2>

        <div class="row">
            <!-- Statistiques -->
            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0 text-center">
                    <div class="card-body">
                        <h5 class="card-title text-muted">Produits</h5>
                        <h3 class="text-primary">{{ $productCount ?? 0 }}</h3>
                        <a href="{{ route('admin.products') }}" class="btn btn-outline-primary btn-sm mt-3">Voir les produits</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0 text-center">
                    <div class="card-body">
                        <h5 class="card-title text-muted">Utilisateurs</h5>
                        <h3 class="text-success">{{ $userCount ?? 0 }}</h3>
                        <a href="{{ route('admin.users') }}" class="btn btn-outline-success btn-sm mt-3">Gérer les utilisateurs</a>
                    </div>
                </div>
            </div>

            <div class="col-md-4 mb-4">
                <div class="card shadow-sm border-0 text-center">
                    <div class="card-body">
                        <h5 class="card-title text-muted">Commandes</h5>
                        <h3 class="text-danger">{{ $orderCount ?? 0 }}</h3>
                        <a href="{{ route('admin.orders') }}" class="btn btn-outline-danger btn-sm mt-3">Voir les commandes</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Section graphique ou résumé -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card shadow-sm border-0">
                    <div class="card-body">
                        <h5 class="card-title">Activité récente</h5>
                        <p class="text-muted">À personnaliser : liste des dernières commandes, produits ajoutés, etc.</p>
                        <!-- Ajoute ici une liste ou un graphique -->
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
