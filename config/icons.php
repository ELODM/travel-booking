<?php

function icon($name, $class = 'w-8 h-8', $alt = '') {
    global $ICONS;
    $src = $ICONS[$name] ?? $ICONS['default'];
    $altText = $alt ?: $name;
    return '<img src="' . htmlspecialchars($src) . '" alt="' . htmlspecialchars($altText) . '" class="' . htmlspecialchars($class) . ' inline-block rounded-full object-cover">';
}

$ICONS = [
    'bronze'    => APP_URL . '/images/icons/bronze.png',
    'silver'    => APP_URL . '/images/icons/silver.png', 
    'gold'      => APP_URL . '/images/icons/gold.png',
    'platinum'  => APP_URL . '/images/icons/platinum.png',
    'discount'  => APP_URL . '/images/icons/discount.png',
    'upgrade'   => APP_URL . '/images/icons/upgrade.png',
    'freebie'   => APP_URL . '/images/icons/gift.png',
    'reward'    => APP_URL . '/images/icons/star.png',
    'plane'     => APP_URL . '/images/icons/plane.png',
    'hotel'     => APP_URL . '/images/icons/hotel.png',
    'activity'  => APP_URL . '/images/icons/activity.png',
    'package'   => APP_URL . '/images/icons/package.png',
    'location'  => APP_URL . '/images/icons/location.png',
    'calendar'  => APP_URL . '/images/icons/calendar.png',
    'user'      => APP_URL . '/images/icons/user.png',
    'email'     => APP_URL . '/images/icons/email.png',
    'phone'     => APP_URL . '/images/icons/phone.png',
    'money'     => APP_URL . '/images/icons/money.png',
    'star'      => APP_URL . '/images/icons/star.png',
    'star-full' => APP_URL . '/images/icons/star-full.png',
    'check'     => APP_URL . '/images/icons/check.png',
    'party'     => APP_URL . '/images/icons/party.png',
    'adventure' => APP_URL . '/images/icons/adventure.png',
    'cultural'  => APP_URL . '/images/icons/cultural.png',
    'nature'    => APP_URL . '/images/icons/nature.png',
    'food'      => APP_URL . '/images/icons/food.png',
    'relaxation'=> APP_URL . '/images/icons/relaxation.png',
    'default'   => APP_URL . '/images/icons/default.png',
];

$ICONS_TO_DOWNLOAD = [
    'bronze.png'     => 'Badge médaille bronze',
    'silver.png'     => 'Badge médaille argent',
    'gold.png'       => 'Badge médaille or',
    'platinum.png'   => 'Badge diamant/platine',
    'discount.png'   => 'Icône réduction/pourcentage',
    'upgrade.png'    => 'Icône amélioration/flèche vers le haut',
    'gift.png'       => 'Icône cadeau',
    'star.png'       => 'Étoile',
    'star-full.png'  => 'Étoile pleine (pour notes)',
    'plane.png'      => 'Avion',
    'hotel.png'      => 'Hôtel/bâtiment',
    'activity.png'   => 'Activité/cible',
    'package.png'    => 'Valise/package voyage',
    'location.png'   => 'Pin de localisation',
    'calendar.png'   => 'Calendrier',
    'user.png'       => 'Utilisateur/profil',
    'email.png'      => 'Email/enveloppe',
    'phone.png'      => 'Téléphone',
    'money.png'      => 'Argent/économies',
    'check.png'      => 'Coche verte',
    'party.png'      => 'Fête/célébration',
    'adventure.png'  => 'Aventure/montagne',
    'cultural.png'   => 'Culture/musée',
    'nature.png'     => 'Nature/arbre',
    'food.png'       => 'Nourriture/restaurant',
    'relaxation.png' => 'Relaxation/spa',
    'default.png'    => 'Icône par défaut',
];
