<?php
// views/pages/confidentialite.php

// Déclaration des variables pour éviter l'erreur IDE
$isLoggedIn = $isLoggedIn ?? false;
$settings = $settings ?? ['theme' => 'light'];

$pageTitle = "Politique de confidentialité";
?>

<div class="legal-container">
    <a href="javascript:history.back()" class="back-link">
        <i class="fas fa-arrow-left mr-2"></i>
        Retour
    </a>

    <div class="legal-card">
        <h1 class="legal-title">Politique de confidentialité</h1>
        
        <p class="legal-text">
            Dernière mise à jour : <?= date('d/m/Y') ?><br><br>
            Chez ContactBook, nous accordons une grande importance à la protection de vos données personnelles. Cette politique de confidentialité vous informe de la manière dont nous collectons, utilisons et protégeons vos informations lorsque vous utilisez notre service.
        </p>

        <h2 class="legal-subtitle">1. Collecte des informations</h2>
        <p class="legal-text">
            Nous collectons les informations suivantes :
        </p>
        <ul class="legal-list">
            <li><strong>Informations d'identification</strong> : nom, prénom, adresse email</li>
            <li><strong>Données de contact</strong> : numéros de téléphone, adresses email de vos contacts</li>
            <li><strong>Données de connexion</strong> : adresse IP, date et heure de connexion</li>
            <li><strong>Préférences</strong> : paramètres de l'application, thème choisi</li>
        </ul>

        <h2 class="legal-subtitle">2. Utilisation des informations</h2>
        <p class="legal-text">
            Les informations que nous collectons sont utilisées pour :
        </p>
        <ul class="legal-list">
            <li>Vous fournir et gérer votre compte personnel</li>
            <li>Vous permettre de gérer vos contacts</li>
            <li>Améliorer notre service et votre expérience utilisateur</li>
            <li>Vous contacter concernant votre compte (informations, mises à jour)</li>
            <li>Assurer la sécurité de notre plateforme</li>
        </ul>

        <h2 class="legal-subtitle">3. Protection des données</h2>
        <p class="legal-text">
            Nous mettons en œuvre des mesures de sécurité techniques et organisationnelles appropriées pour protéger vos données personnelles contre la perte, l'utilisation abusive, l'accès non autorisé, la divulgation, l'altération ou la destruction. Vos mots de passe sont hachés et vos données sont stockées sur des serveurs sécurisés.
        </p>

        <h2 class="legal-subtitle">4. Partage des données</h2>
        <p class="legal-text">
            Nous ne vendons, n'échangeons ni ne transférons vos informations personnelles à des tiers sans votre consentement, sauf dans les cas suivants :
        </p>
        <ul class="legal-list">
            <li>Lorsque cela est nécessaire pour fournir le service (hébergement)</li>
            <li>Pour se conformer à la loi ou répondre à des procédures légales</li>
            <li>Pour protéger nos droits, notre propriété ou notre sécurité</li>
        </ul>

        <h2 class="legal-subtitle">5. Conservation des données</h2>
        <p class="legal-text">
            Nous conservons vos données personnelles aussi longtemps que votre compte est actif. Si vous supprimez votre compte, toutes vos données seront supprimées de nos serveurs dans un délai de 30 jours, sauf si la loi exige une conservation plus longue.
        </p>

        <h2 class="legal-subtitle">6. Vos droits</h2>
        <p class="legal-text">
            Conformément au Règlement Général sur la Protection des Données (RGPD), vous disposez des droits suivants :
        </p>
        <ul class="legal-list">
            <li>Droit d'accès à vos données personnelles</li>
            <li>Droit de rectification des données inexactes</li>
            <li>Droit à l'effacement ("droit à l'oubli")</li>
            <li>Droit à la limitation du traitement</li>
            <li>Droit à la portabilité des données</li>
            <li>Droit d'opposition au traitement</li>
        </ul>
        <p class="legal-text">
            Pour exercer ces droits, contactez-nous à : privacy@contactbook.fr
        </p>

        <h2 class="legal-subtitle">7. Cookies</h2>
        <p class="legal-text">
            Nous utilisons des cookies pour améliorer votre expérience sur notre site. Les cookies sont de petits fichiers texte stockés sur votre appareil qui nous aident à analyser le trafic, personnaliser le contenu et vous maintenir connecté. Vous pouvez contrôler l'utilisation des cookies dans les paramètres de votre navigateur.
        </p>

        <h2 class="legal-subtitle">8. Modifications de la politique</h2>
        <p class="legal-text">
            Nous nous réservons le droit de modifier cette politique de confidentialité à tout moment. Les modifications seront publiées sur cette page avec une date de mise à jour. Nous vous encourageons à consulter régulièrement cette page pour rester informé.
        </p>

        <h2 class="legal-subtitle">9. Contact</h2>
        <p class="legal-text">
            Pour toute question concernant cette politique de confidentialité, vous pouvez nous contacter :<br>
            <strong>Email :</strong> legal@contactbook.ma<br>
        </p>
    </div>
</div>

<style>
    .legal-container {
        max-width: 800px;
        margin: 0 auto;
        padding: 2rem 1rem;
    }
    
    .legal-card {
        background: <?= ($isLoggedIn && $settings && $settings['theme'] === 'dark') ? '#1f2937' : 'white' ?>;
        border-radius: 20px;
        box-shadow: 0 20px 40px -15px rgba(0, 0, 0, 0.1);
        padding: 2rem;
        margin-bottom: 2rem;
        transition: all 0.3s ease;
        border: 1px solid <?= ($isLoggedIn && $settings && $settings['theme'] === 'dark') ? '#374151' : 'transparent' ?>;
    }
    
    .legal-title {
        font-size: 2rem;
        font-weight: 700;
        color: <?= ($isLoggedIn && $settings && $settings['theme'] === 'dark') ? '#f7fafc' : '#1a202c' ?>;
        margin-bottom: 1.5rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid <?= ($isLoggedIn && $settings && $settings['theme'] === 'dark') ? '#374151' : '#e2e8f0' ?>;
    }
    
    .legal-subtitle {
        font-size: 1.25rem;
        font-weight: 600;
        color: <?= ($isLoggedIn && $settings && $settings['theme'] === 'dark') ? '#e2e8f0' : '#4a5568' ?>;
        margin-top: 1.5rem;
        margin-bottom: 0.75rem;
    }
    
    .legal-text {
        color: <?= ($isLoggedIn && $settings && $settings['theme'] === 'dark') ? '#cbd5e1' : '#4a5568' ?>;
        line-height: 1.7;
        margin-bottom: 1rem;
    }
    
    .legal-list {
        list-style-type: disc;
        padding-left: 1.5rem;
        margin-bottom: 1rem;
        color: <?= ($isLoggedIn && $settings && $settings['theme'] === 'dark') ? '#cbd5e1' : '#4a5568' ?>;
    }
    
    .legal-list li {
        margin-bottom: 0.5rem;
    }
    
    .back-link {
        display: inline-flex;
        align-items: center;
        color: #667eea;
        font-weight: 500;
        transition: color 0.2s;
        margin-bottom: 2rem;
    }
    
    .back-link:hover {
        color: #764ba2;
    }
</style>