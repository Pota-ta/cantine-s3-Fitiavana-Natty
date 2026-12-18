<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * TEMPORAIRE (T1) : ces règles ne refusent rien.
 * Fichier de B : B le remplace à l'étape T3.
 */
final class Disponibilite
{
    public static function r3(string $dateJour, string $dateDebut): ?string
    {
        return null;
    }

    public static function r4(PDO $pdo, string $dateDebut, string $dateFin, int $couverts): ?string
    {
        return null;
    }
}