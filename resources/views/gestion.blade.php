<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des praticiens</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container">
        <!-- En-tête de la page -->
        <div class="card mt-xl animate-fade-up">
            <div class="card__header">
                <h1 class="card__title">Gestion des praticiens</h1>
                <a href="{{ route('logout') }}" class="btn btn--sm">
                    Se déconnecter
                </a>
            </div>
            <div class="card__body">
                <p>Liste complète des praticiens enregistrés dans le système</p>
            </div>
        </div>

        <!-- Tableau des praticiens -->
        <div class="card mt-lg animate-fade-up">
            @if($praticiens->count() > 0)
                <table class="table" style="margin: 0;">
                    <thead>
                        <tr>
                            <th style="width: 80px;">ID</th>
                            <th style="min-width: 120px;">Nom</th>
                            <th style="min-width: 120px;">Prénom</th>
                            <th style="width: 130px; text-align: center;">Ancienneté</th>
                            <th style="width: 140px; text-align: right;">Salaire brut</th>
                            <th style="width: 200px; text-align: center;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($praticiens as $praticien)
                        <tr>
                            <td style="width: 80px;">
                                <span class="tag tag--success" style="font-size: 0.75rem;">
                                    #{{ $praticien->id_praticien }}
                                </span>
                            </td>
                            <td style="min-width: 120px;">
                                <a href="{{ route('gestion.show', ['id' => $praticien->id_praticien]) }}" 
                                   class="text-accent" 
                                   style="font-weight: 600; white-space: nowrap;">
                                    {{ $praticien->nom }}
                                </a>
                            </td>
                            <td style="min-width: 120px; white-space: nowrap;">{{ $praticien->prenom }}</td>
                            <td style="width: 130px; text-align: center;">
                                @if($praticien->Anciennete > 5)
                                    <span class="tag tag--success" style="font-size: 0.75rem;">{{ $praticien->Anciennete }} ans</span>
                                @elseif($praticien->Anciennete > 2)
                                    <span class="tag tag--warning" style="font-size: 0.75rem;">{{ $praticien->Anciennete }} ans</span>
                                @else
                                    <span class="tag tag--danger" style="font-size: 0.75rem;">{{ $praticien->Anciennete }} ans</span>
                                @endif
                            </td>
                            <td style="width: 140px; font-weight: 600; text-align: right; white-space: nowrap;">
                                {{ number_format($praticien->salaire->salaire_brut ?? 0, 2, ',', ' ') }} €
                            </td>
                            <td style="width: 200px; text-align: center;">
                                <div style="display: inline-flex; gap: 8px; justify-content: center;">
                                    <a href="{{ route('gestion.show', ['id' => $praticien->id_praticien]) }}" 
                                       class="btn btn--sm btn--ghost" 
                                       style="padding: 6px 12px; font-size: 0.85rem;">
                                        Voir
                                    </a>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="padding: 30px;">
                    {{ $praticiens->links('pagination::bootstrap-4', ['previous' => 'précédent', 'next' => 'suivant']) }}
                    
                </div>
            @else
                <div class="empty-state">
                    <div class="empty-state__illustration">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4" />
                        </svg>
                    </div>
                    <h3>Aucun praticien trouvé</h3>
                    <p class="text-muted">Commencez par ajouter votre premier praticien</p>
                    <a href="#" class="btn btn--sm mt-md">
                        + Ajouter un praticien
                    </a>
                </div>
            @endif
            </div>
        </div>
    </div>
</body>
</html>