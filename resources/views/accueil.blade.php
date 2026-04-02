<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width,initial-scale=1">
    <title>Service de Santé — Accueil</title>
    <meta name="description" content="Service de santé moderne : consultations, téléconsultation, prise de rendez-vous et conseils.">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>
    <header class="header">
        <div class="navbar container">
            <div class="brand">
                <div class="logo">SS</div>
                <div>
                    <div style="font-weight:700">Service de Santé</div>
                    <div style="font-size:12px;color:var(--color-muted)">Soins. Prévention. Conseils.</div>
                </div>
            </div>
            <nav class="nav-links">
                <a href="#services">Services</a>
                <a href="#about">À propos</a>
                <a href="/login" class="nav-cta">Connexion</a>
            </nav>
        </div>
    </header>

    <main class="container">
        <!-- HERO SECTION -->
        <section class="hero">
            <div class="hero__content">
                <h1>Une santé plus simple, proche de vous</h1>
                <p>Prises de rendez-vous en ligne, téléconsultations sécurisées et dossiers médicaux centralisés — tout ce dont vous avez besoin pour mieux prendre soin de votre santé.</p>

                <div class="hero__actions">
                    <button class="btn" id="ctaBook">Prendre rendez-vous</button>
                    <button class="btn btn--ghost" onclick="document.getElementById('contact').scrollIntoView({behavior:'smooth'})">Nous contacter</button>
                </div>

                <div class="grid grid-3" style="margin-top: 32px;">
                    <div>
                        <h4 style="margin-bottom: 6px;">Téléconsultation</h4>
                        <p class="small">Consultez un professionnel depuis votre domicile en quelques clics.</p>
                    </div>
                    <div>
                        <h4 style="margin-bottom: 6px;">Prise de RDV</h4>
                        <p class="small">Choisissez un créneau qui vous convient, disponible en temps réel.</p>
                    </div>
                    <div>
                        <h4 style="margin-bottom: 6px;">Dossier médical</h4>
                        <p class="small">Vos informations de santé centralisées et sécurisées.</p>
                    </div>
                </div>
            </div>

            <aside class="card" style="flex-shrink: 0; max-width: 300px;">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:16px">
                    <div>
                        <div class="small">Patients aidés</div>
                        <div style="font-size: 1.75rem; font-weight: 700; color: var(--color-accent);">24k+</div>
                    </div>
                    <div>
                        <div class="small">Satisfaction</div>
                        <div style="font-size: 1.75rem; font-weight: 700; color: var(--color-accent);">4.8/5</div>
                    </div>
                </div>
                <div style="height:1px;background:var(--color-border);margin:16px 0"></div>
                <div class="small" style="margin-top: 12px;">Besoin d'aide immédiatement ?</div>
                <button class="btn w-100" style="margin-top: 12px;" onclick="alert('Appelez le service d\'urgence local si nécessaire')">Appeler maintenant</button>
            </aside>
        </section>

        <!-- SERVICES SECTION -->
        <section id="services" style="margin-top: 48px;">
            <h2>Nos services</h2>
            <p style="margin-bottom: 24px; color: var(--color-muted); font-size: 1.0625rem;">Un écosystème complet pour accompagner chaque étape de votre parcours santé.</p>
            
            <div class="grid grid-3">
                <div class="card">
                    <h4>Consultations spécialisées</h4>
                    <p class="small">Cardiologie, pédiatrie, psychologie et bien d'autres spécialités.</p>
                </div>
                <div class="card">
                    <h4>Prévention</h4>
                    <p class="small">Programmes et conseils pour rester en bonne santé.</p>
                </div>
                <div class="card">
                    <h4>Pharmacie connectée</h4>
                    <p class="small">Renouvellement d'ordonnances et livraison à domicile.</p>
                </div>
            </div>
        </section>

        <!-- ABOUT SECTION -->
        <section id="about" style="margin-top: 48px;">
            <h2>À propos</h2>
            <p style="color: var(--color-muted); font-size: 1.0625rem; max-width: 720px;">Nous combinons technologie et expertise médicale pour offrir des soins accessibles et centrés sur le patient.</p>
        </section>

        <!-- CONTACT SECTION -->
        <section id="contact" style="margin-top: 48px; margin-bottom: 48px;">
            <h2>Contact</h2>
            <p style="color: var(--color-muted); font-size: 1.0625rem; margin-bottom: 24px;">Des questions ? Écrivez-nous et nous vous répondrons dans les plus brefs délais.</p>
            
            <form class="form" style="max-width: 600px;" onsubmit="event.preventDefault(); alert('Merci — message envoyé (exemple)')">
                <div class="form-row" style="flex-wrap: wrap;">
                    <input type="text" placeholder="Nom" class="input" style="flex: 1; min-width: 250px;" required>
                    <input type="email" placeholder="Email" class="input" style="flex: 1; min-width: 250px;" required>
                </div>
                <textarea placeholder="Votre message" class="input" style="min-height: 140px;" required></textarea>
                <button class="btn" type="submit">Envoyer</button>
            </form>
        </section>

    </main>

    <footer class="footer">
        <div class="container text-center">
            <p class="copyright">© <span id="year"></span> Service de Santé — Tous droits réservés.</p>
        </div>
    </footer>

    <script>
        document.getElementById('year').textContent = new Date().getFullYear();
    </script>
</body>
</html>