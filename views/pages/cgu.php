<?php
// views/pages/cgu.php

// Déclaration des variables pour éviter l'erreur IDE
$isLoggedIn = $isLoggedIn ?? false;
$settings = $settings ?? ['theme' => 'light'];
$user_nom = $_SESSION['user_nom'] ?? null;

$pageTitle = "Conditions Générales d'Utilisation";

// Nettoyer le nom pour l'avatar
$clean_user_nom = preg_replace('/[^\p{L}\s]/u', '', $user_nom ?? 'Utilisateur');
$avatar_url = "https://ui-avatars.com/api/?name=" . urlencode($clean_user_nom) . "&background=6366f1&color=fff&size=36";
$avatar_url_mobile = "https://ui-avatars.com/api/?name=" . urlencode($clean_user_nom) . "&background=6366f1&color=fff&size=40";
?>

<div class="legal-container">
    <a href="javascript:history.back()" class="back-link">
        <i class="fas fa-arrow-left mr-2"></i>
        Retour
    </a>

    <div class="legal-card">
        <h1 class="legal-title">Conditions Générales d'Utilisation</h1>
        
        <p class="legal-text">
            Dernière mise à jour : <?= date('d/m/Y') ?><br><br>
            Les présentes conditions générales d'utilisation (ci-après "CGU") régissent l'accès et l'utilisation du site et des services ContactBook. En vous inscrivant ou en utilisant nos services, vous acceptez pleinement et sans réserve les présentes CGU.
        </p>

        <h2 class="legal-subtitle">Article 1 : Définitions</h2>
        <p class="legal-text">
            Dans les présentes CGU, les termes suivants ont la signification qui leur est donnée ci-après :
        </p>
        <ul class="legal-list">
            <li><strong>"Utilisateur"</strong> : toute personne physique ou morale qui utilise le Service</li>
            <li><strong>"Compte"</strong> : espace personnel créé par l'Utilisateur pour accéder au Service</li>
            <li><strong>"Données"</strong> : informations saisies par l'Utilisateur dans le cadre de l'utilisation du Service</li>
            <li><strong>"Service"</strong> : l'application de gestion de contacts ContactBook</li>
        </ul>

        <h2 class="legal-subtitle">Article 2 : Objet</h2>
        <p class="legal-text">
            Les présentes CGU ont pour objet de définir les conditions dans lesquelles ContactBook met à disposition de l'Utilisateur son application de gestion de contacts, ainsi que les modalités d'utilisation de cette dernière.
        </p>

        <h2 class="legal-subtitle">Article 3 : Création du compte</h2>
        <p class="legal-text">
            Pour accéder aux services, l'Utilisateur doit créer un compte en fournissant des informations exactes, complètes et à jour. L'Utilisateur s'engage à :
        </p>
        <ul class="legal-list">
            <li>Fournir des informations véridiques lors de l'inscription</li>
            <li>Maintenir la confidentialité de ses identifiants de connexion</li>
            <li>Ne pas partager son compte avec des tiers</li>
            <li>Informer ContactBook de toute utilisation non autorisée de son compte</li>
        </ul>

        <h2 class="legal-subtitle">Article 4 : Utilisation du service</h2>
        <p class="legal-text">
            L'Utilisateur s'engage à utiliser le Service conformément aux lois et règlements en vigueur. Il est notamment interdit de :
        </p>
        <ul class="legal-list">
            <li>Utiliser le Service à des fins illégales ou frauduleuses</li>
            <li>Porter atteinte aux droits de tiers</li>
            <li>Publier des contenus diffamatoires, injurieux ou discriminatoires</li>
            <li>Tenter de contourner les mesures de sécurité du Service</li>
            <li>Utiliser des robots ou scripts automatisés</li>
        </ul>

        <h2 class="legal-subtitle">Article 5 : Responsabilités</h2>
        <p class="legal-text">
            ContactBook s'efforce d'assurer au mieux de ses possibilités le bon fonctionnement du Service. Cependant, ContactBook ne saurait être tenu responsable :
        </p>
        <ul class="legal-list">
            <li>Des dommages directs ou indirects résultant de l'utilisation du Service</li>
            <li>De la perte de données suite à une défaillance technique</li>
            <li>Des interruptions temporaires du Service pour maintenance</li>
            <li>Des actions des Utilisateurs ou de tiers</li>
        </ul>

        <h2 class="legal-subtitle">Article 6 : Propriété intellectuelle</h2>
        <p class="legal-text">
            L'ensemble des éléments composant le Service (textes, graphismes, logos, icônes, etc.) sont la propriété exclusive de ContactBook. Toute reproduction, représentation, modification ou exploitation, même partielle, sans autorisation préalable est interdite.
        </p>

        <h2 class="legal-subtitle">Article 7 : Données personnelles</h2>
        <p class="legal-text">
            Le traitement des données personnelles des Utilisateurs est régi par notre Politique de confidentialité, accessible sur notre site. En utilisant le Service, vous consentez à ce traitement.
        </p>

        <h2 class="legal-subtitle">Article 8 : Résiliation</h2>
        <p class="legal-text">
            L'Utilisateur peut résilier son compte à tout moment en contactant le support ou en utilisant la fonction de suppression de compte. ContactBook se réserve le droit de suspendre ou résilier tout compte en cas de violation des présentes CGU.
        </p>

        <h2 class="legal-subtitle">Article 9 : Modification des CGU</h2>
        <p class="legal-text">
            ContactBook se réserve le droit de modifier les présentes CGU à tout moment. Les modifications seront notifiées aux Utilisateurs et entreront en vigueur après leur publication. L'utilisation continue du Service après modification vaut acceptation des nouvelles CGU.
        </p>

        <h2 class="legal-subtitle">Article 10 : Droit applicable et juridiction</h2>
        <p class="legal-text">
            Les présentes CGU sont régies par le droit français. En cas de litige relatif à l'interprétation ou à l'exécution des CGU, et à défaut de résolution amiable, les tribunaux français seront seuls compétents.
        </p>

        <h2 class="legal-subtitle">Article 11 : Contact</h2>
        <p class="legal-text">
            Pour toute question relative aux présentes CGU, vous pouvez nous contacter à :<br>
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