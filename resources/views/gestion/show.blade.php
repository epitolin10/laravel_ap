<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Informations du praticien</title>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <div class="container" style="max-width: 800px; padding: 20px;">
        
        <!-- Bouton retour -->
        <div class="mb-lg">
            <a href="{{ route('gestion.index') }}" class="btn btn--ghost btn--sm" style="width: auto;">
                ← Retour à la liste
            </a>
        </div>

        <!-- En-tête avec titre -->
        <div class="card animate-fade-up">
            <div class="card__header">
                <div>
                    <span class="tag tag--success" style="font-size: 0.75rem; margin-bottom: 8px;">
                        #{{ $praticiens->id_praticien }}
                    </span>
                    <h1 class="card__title" style="margin-top: 8px;">
                        {{ $praticiens->nom }} {{ $praticiens->prenom }}
                    </h1>
                </div>
            </div>
        </div>

        <!-- Informations du praticien -->
        <div class="card mt-lg animate-fade-up">
            <h2 style="font-size: 1.25rem; margin-bottom: 20px; color: var(--color-text);">
                Informations générales
            </h2>
            
            <div class="list">
                <div class="list__item">
                    <div>
                        <p class="small" style="margin: 0 0 4px 0;">Identifiant</p>
                        <p style="margin: 0; font-weight: 600; color: var(--color-text);">
                            #{{ $praticiens->id_praticien }}
                        </p>
                    </div>
                </div>

                <div class="list__item">
                    <div>
                        <p class="small" style="margin: 0 0 4px 0;">Nom complet</p>
                        <p style="margin: 0; font-weight: 600; color: var(--color-text);">
                            {{ $praticiens->nom }} {{ $praticiens->prenom }}
                        </p>
                    </div>
                </div>

                <div class="list__item">
                    <div style="flex: 1;">
                        <p class="small" style="margin: 0 0 4px 0;">Ancienneté</p>
                        <p style="margin: 0; font-weight: 600; color: var(--color-text);">
                            {{ $praticiens->Anciennete }} ans
                        </p>
                    </div>
                    <div>
                        @if($praticiens->Anciennete > 5)
                            <span class="tag tag--success">Expérimenté</span>
                        @elseif($praticiens->Anciennete > 2)
                            <span class="tag tag--warning">Intermédiaire</span>
                        @else
                            <span class="tag tag--danger">Débutant</span>
                        @endif
                    </div>
                </div>

                <div class="list__item">
                    <div>
                        <p class="small" style="margin: 0 0 4px 0;">Salaire brut mensuel</p>
                        <p style="margin: 0; font-weight: 700; color: var(--color-accent); font-size: 1.25rem;">
                            {{ number_format($praticiens->salaire->salaire_brut ?? 0, 2, ',', ' ') }} €
                        </p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Formulaire de modification -->
        <div class="card mt-lg animate-fade-up">
            <h2 style="font-size: 1.25rem; margin-bottom: 20px; color: var(--color-text);">
                Modifier l'ancienneté
            </h2>

            @if(session('success'))
                <div style="background: linear-gradient(135deg, var(--color-success), #047857); color: white; padding: 12px 16px; border-radius: var(--radius-md); margin-bottom: 20px; box-shadow: 0 4px 12px rgba(22,163,74,0.15);">
                    <strong>✓</strong> {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="form-error">
                    <strong>⚠ Erreur:</strong> {{ $errors->first() }}
                </div>
            @endif

            <form action="{{ route('gestion.update', ['id' => $praticiens->id_praticien]) }}" method="POST" class="form">
                @csrf
                
                <div>
                    <label for="anciennete" class="label">
                        Nouvelle ancienneté (en années)
                    </label>
                    <input 
                        type="number" 
                        id="anciennete" 
                        name="anciennete" 
                        class="input" 
                        value="{{ old('anciennete', $praticiens->Anciennete) }}" 
                        min="0"
                        max="50"
                        required
                        style="width: 100%;">
                    <p class="form-help" style="margin-top: 8px;">
                        Indiquez le nombre d'années d'ancienneté du praticien
                    </p>
                </div>

                <div style="display: flex; gap: 12px; margin-top: 24px;">
                    <button type="submit" class="btn" style="flex: 1;">
                        💾 Mettre à jour
                    </button>
                    <a href="{{ route('gestion.index') }}" class="btn btn--outline" style="flex: 1;">
                        Annuler
                    </a>
                </div>
            </form>
        </div>

        <!-- Statistiques additionnelles (optionnel) -->
        <div class="grid grid-2 mt-lg">
            <div class="card animate-fade-up">
                <div class="card__body">
                    <p class="small">Salaire annuel brut</p>
                    <h3 style="margin: 8px 0 0 0; color: var(--color-success); font-size: 1.125rem;">
                        {{ number_format(($praticiens->salaire->salaire_brut ?? 0) * 12, 2, ',', ' ') }} €
                    </h3>
                </div>
            </div>
            <div class="card animate-fade-up">
                <div class="card__body">
                    <p class="small">Statut</p>
                    <h3 style="margin: 8px 0 0 0; color: var(--color-accent); font-size: 1.125rem;">
                        @if($praticiens->Anciennete > 5)
                            Senior
                        @elseif($praticiens->Anciennete > 2)
                            Confirmé
                        @else
                            Junior
                        @endif
                    </h3>
                </div>
            </div>
        </div>

    </div>
</body>
</html>