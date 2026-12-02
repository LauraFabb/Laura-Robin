<?php

const DEFAULT_LANGUAGE = 'fr';


const SUPPORTED_LANGUAGES = [
    'fr' => 'FR',
    'en' => 'EN',
];


function getLanguage(): string
{
    $language = $_COOKIE['language'] ?? DEFAULT_LANGUAGE;

    return array_key_exists($language, SUPPORTED_LANGUAGES)
        ? $language
        : DEFAULT_LANGUAGE;
}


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
