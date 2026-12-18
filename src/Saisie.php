<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * TEMPORAIRE (T1) : ces règles ne refusent rien.
 * Fichier de A : A le remplace à l'étape T2.
 */
final class Saisie
{
    public static function dateValide(string $texte): bool
    {
        return true;
    }

    public static function r1(PDO $pdo, string $client, string $menu, string $couverts): ?string
    {
        return null;
    }

    public static function r2(string $debut, string $fin): ?string
    {
        return null;
    }
}