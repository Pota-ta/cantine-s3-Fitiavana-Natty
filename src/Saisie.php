<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

/**
 * Règles R1 et R2 : contrôler ce que le client a écrit.
 * Chaque règle rend null si tout va bien, sinon le message d'erreur.
 */
final class Saisie
{
    // Vrai si le texte est une date AAAA-MM-JJ qui existe vraiment.
    public static function dateValide(string $texte): bool
    {
        $date = DateTime::createFromFormat('!Y-m-d', $texte);

        // createFromFormat transforme 2026-02-30 en 2026-03-02 au lieu de refuser.
        // On compare donc la date reformatée avec le texte écrit.
        return $date !== false && $date->format('Y-m-d') === $texte;
    }

    // Nombre de jours d'une période, premier et dernier jour compris.
    // Exemple : du 2026-04-27 au 2026-05-01 = 5 jours.
    public static function nombreDeJours(string $debut, string $fin): int
    {
        $ecart = (new DateTime($debut))->diff(new DateTime($fin))->days;

        return (int) $ecart + 1;
    }

    // R1 : nom, couverts, menu.
    public static function r1(PDO $pdo, string $client, string $menu, string $couverts): ?string
    {
        // Nom : 1 à 40 caractères, sans les espaces du début et de la fin.
        $longueur = mb_strlen(trim($client));
        if ($longueur < 1 || $longueur > 40) {
            return 'R1 : le nom du client doit avoir entre 1 et 40 caractères.';
        }

        // Couverts : seulement des chiffres (refuse abc, 12,5, vide).
        $couverts = trim($couverts);
        if (!ctype_digit($couverts)) {
            return 'R1 : le nombre de couverts doit être un entier.';
        }
        $nombre = (int) $couverts;
        if ($nombre < 1 || $nombre > 50) {
            return 'R1 : le nombre de couverts doit être entre 1 et 50.';
        }

        // Menu : il doit exister dans la table menus.
        // COUNT(*) compte les lignes trouvées : 0 si le menu n'existe pas.
        $stmt = $pdo->prepare('SELECT COUNT(*) FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);
        if ((int) $stmt->fetchColumn() === 0) {
            return "R1 : ce menu n'existe pas.";
        }

        return null;
    }

    // R2 : dates correctes et durée de 5 jours au plus.
    public static function r2(string $debut, string $fin): ?string
    {
        if (!self::dateValide($debut) || !self::dateValide($fin)) {
            return 'R2 : les dates doivent être au format AAAA-MM-JJ et exister.';
        }

        // Les dates AAAA-MM-JJ se comparent comme du texte.
        if ($fin < $debut) {
            return 'R2 : le dernier jour ne peut pas être avant le premier jour.';
        }

        $jours = self::nombreDeJours($debut, $fin);
        if ($jours > 5) {
            return "R2 : la durée est de 5 jours au plus (vous demandez $jours jours).";
        }

        return null;
    }
}