<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Accueil - Plateforme E-Concours</title>
    <style>
        * { box-sizing: border-box; margin: 0; padding: 0; font-family: 'Segoe UI', system-ui, sans-serif; }
        body { background: #f0f4f8; color: #1e293b; min-height: 100vh; display: flex; flex-direction: column; }
        
        /* --- BARRE DE NAVIGATION MODERNE --- */
        header { background: #ffffff; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 1000; }
        .nav-container { max-width: 1200px; margin: 0 auto; display: flex; justify-content: space-between; align-items: center; padding: 18px 20px; }
        
        .brand { font-size: 22px; font-weight: 700; color: #2563eb; text-decoration: none; text-transform: uppercase; letter-spacing: 0.5px; }
        
        .nav-links { display: flex; align-items: center; gap: 25px; list-style: none; }
        .nav-links a { text-decoration: none; color: #475569; font-weight: 600; font-size: 15px; transition: color 0.2s ease; }
        .nav-links a:hover { color: #2563eb; }
        
        .btn-auth { background: #2563eb; color: white !important; padding: 10px 20px; border-radius: 8px; box-shadow: 0 4px 6px rgba(37, 99, 235, 0.15); transition: all 0.2s ease !important; }
        .btn-auth:hover { background: #1d4ed8; transform: translateY(-1px); box-shadow: 0 6px 12px rgba(37, 99, 235, 0.2); }

        /* --- CONTENU PRINCIPAL --- */
        .container { max-width: 1200px; margin: 0 auto; padding: 0 20px; width: 100%; }
        
        /* Section Hero */
        .hero-section { text-align: center; padding: 60px 0 40px 0; max-width: 800px; margin: 0 auto; }
        .hero-section h1 { font-size: 42px; color: #0f172a; margin-bottom: 20px; font-weight: 800; line-height: 1.2; }
        .hero-section p { font-size: 18px; color: #64748b; margin-bottom: 35px; line-height: 1.6; }
        
        .btn-start { display: inline-block; padding: 14px 35px; background: #059669; color: white; text-decoration: none; font-weight: 600; font-size: 16px; border-radius: 8px; box-shadow: 0 4px 10px rgba(5, 150, 105, 0.25); transition: all 0.2s ease; }
        .btn-start:hover { background: #047857; transform: translateY(-2px); box-shadow: 0 6px 15px rgba(5, 150, 105, 0.3); }

        /* --- APPERÇU DES MODULES (GRILLE) --- */
        .features-title { text-align: center; margin-top: 40px; margin-bottom: 30px; font-size: 24px; color: #0f172a; font-weight: 700; position: relative; }
        .features-title::after { content: ''; display: block; width: 50px; height: 4px; background: #2563eb; margin: 8px auto 0 auto; border-radius: 2px; }

        .features-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 80px; }
        .feature-card { background: #ffffff; border-radius: 12px; padding: 25px; border: 1px solid #e2e8f0; text-align: center; box-shadow: 0 4px 6px rgba(0,0,0,0.01); transition: all 0.2s ease; }
        .feature-card:hover { transform: translateY(-4px); box-shadow: 0 12px 20px rgba(0,0,0,0.04); border-color: #cbd5e1; }
        
        .feature-icon { font-size: 36px; margin-bottom: 15px; }
        .feature-name { font-size: 16px; font-weight: 700; color: #1e293b; margin-bottom: 8px; }
        .feature-desc { font-size: 13px; color: #64748b; line-height: 1.5; }
        footer{ background:#111827; color:white; text-align:center; padding:30px;}
    </style>
</head>
<body>

<?php include 'header.php'; ?>

<main class="container">
    <section class="hero-section">
        <h1>Propulsez votre avenir avec notre Plateforme d'Évaluation</h1>
        <p>Préparez-vous efficacement et mesurez vos compétences logiques, techniques et générales grâce à des tests chronométrés de niveau professionnel.</p>
        <a href="connexion.php" class="btn-start">Commencer l'évaluation</a>
    </section>

    <h2 class="features-title">Nos Modules de Test & Préparation</h2>
    <section class="features-grid">
        
        <div class="feature-card">
            <div class="feature-icon">🧠</div>
            <div class="feature-name">Aptitude Logique</div>
            <div class="feature-desc">Suites logiques, matrices, aptitudes numériques et tests psychotechniques.</div>
        </div>

        <div class="feature-card">
            <div class="feature-icon">💻</div>
            <div class="feature-name">Informatique & Tech</div>
            <div class="feature-desc">Évaluation en développement (PHP, Java), administration système et réseaux.</div>
        </div>

        <div class="feature-card">
            <div class="feature-icon">🌍</div>
            <div class="feature-name">Culture Générale</div>
            <div class="feature-desc">Histoire, institutions, géographie et grands enjeux d'actualité.</div>
        </div>

        <div class="feature-card">
            <div class="feature-icon">📚</div>
            <div class="feature-name">Annales & Concours</div>
            <div class="feature-desc">Téléchargement gratuit d'anciennes épreuves officielles et de fiches mémo.</div>
        </div>

    </section>
</main>
<?php include 'footer.php'; ?>
</body>
</html>