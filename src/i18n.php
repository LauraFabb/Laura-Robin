<?php

// Langue utilisée quand le cookie est absent ou invalide
const DEFAULT_LANGUAGE = 'fr';

// Langues disponibles : code => libellé affiché dans le sélecteur
const SUPPORTED_LANGUAGES = [
    'fr' => 'FR',
    'en' => 'EN',
];

/**
 * Retourne la langue de l'utilisateur, lue dans le cookie `language`.
 * Si le cookie n'existe pas ou contient une valeur inconnue : langue par défaut.
 */
function getLanguage(): string
{
    $language = $_COOKIE['language'] ?? DEFAULT_LANGUAGE;

    return array_key_exists($language, SUPPORTED_LANGUAGES)
        ? $language
        : DEFAULT_LANGUAGE;
}

/**
 * Charge le fichier de traduction d'une langue (une seule fois par requête).
 * Le nom de fichier vient de getLanguage(), qui ne renvoie que des langues autorisées.
 */
function loadTranslations(string $language): array
{
    static $cache = [];

    if (!isset($cache[$language])) {
        $cache[$language] = require __DIR__ . '/translations/' . $language . '.php';
    }

    return $cache[$language];
}

/**
 * Traduit une clé. Si la clé manque dans la langue courante, on prend la langue
 * par défaut ; si elle manque aussi, on affiche la clé (pratique pour repérer un oubli).
 *
 * Les {variables} du texte sont remplacées : t('quiz.intro', ['count' => 12])
 *
 * Retourne du texte BRUT : à échapper avec htmlspecialchars() à l'affichage.
 */
function t(string $key, array $variables = []): string
{
    $text = loadTranslations(getLanguage())[$key]
        ?? loadTranslations(DEFAULT_LANGUAGE)[$key]
        ?? $key;

    $replacements = [];
    foreach ($variables as $name => $value) {
        $replacements['{' . $name . '}'] = (string) $value;
    }

    return strtr($text, $replacements);
}

function te(string $key, array $variables = []): string
{
    return htmlspecialchars(t($key, $variables));
}
