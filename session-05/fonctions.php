<?php
function get_demandes() {
    $fichier = __DIR__ . '/data/demandes.json';
    if (!file_exists($fichier)) {
        return [];
    }
    $demandes = json_decode(file_get_contents($fichier), true);
    return is_array($demandes) ? $demandes : [];
}

function get_filtres() {
    $fichier = __DIR__ . '/data/filtres.json';
    if (!file_exists($fichier)) {
        return [];
    }
    $filtres = json_decode(file_get_contents($fichier), true);
    return is_array($filtres) ? $filtres : [];
}