<?php

declare(strict_types=1);

namespace App;

use DateTime;
use PDO;

/**
 * Règles R3 et R4 : le délai de préparation et la disponibilité.
 * Chaque règle rend null si tout va bien, sinon le message d'erreur.
 */
final class Disponibilite
{
    // La cuisine sert au plus 120 couverts par jour.
    private const MAXIMUM_PAR_JOUR = 120;

    // Nombre de jours entre deux dates (négatif si la seconde est avant la première).
    // Exemple : du 2026-03-02 au 2026-03-10 = 8.
    public static function ecartEnJours(string $depuis, string $jusqua): int
    {
        return (int) (new DateTime($depuis))->diff(new DateTime($jusqua))->format('%r%a');
    }

    // R3 : le premier jour doit tomber au moins 2 jours après la date du jour.
    public static function r3(string $dateJour, string $dateDebut): ?string
    {
        if (self::ecartEnJours($dateJour, $dateDebut) < 2) {
            return 'R3 : le premier jour doit tomber au moins 2 jours après la date du jour.';
        }

        return null;
    }

    // R4 : pour chaque jour de la période, déjà réservé + demandé <= 120.
    public static function r4(PDO $pdo, string $dateDebut, string $dateFin, int $couverts): ?string
    {
        $jour = $dateDebut;

        // Les dates AAAA-MM-JJ se comparent comme du texte.
        while ($jour <= $dateFin) {
            $dejaReserves = self::couvertsReserves($pdo, $jour);

            if ($dejaReserves + $couverts > self::MAXIMUM_PAR_JOUR) {
                return "R4 : plus assez de places le $jour ($dejaReserves couverts déjà réservés, maximum "
                    . self::MAXIMUM_PAR_JOUR . ' par jour).';
            }

            // Passer au jour suivant
            $jour = (new DateTime($jour))->modify('+1 day')->format('Y-m-d');
        }

        return null;
    }

    // Couverts déjà réservés un jour donné, par les réservations confirmées.
    public static function couvertsReserves(PDO $pdo, string $jour): int
    {
        // SUM additionne les couverts des lignes trouvées.
        // COALESCE(..., 0) donne 0 s'il n'y a aucune ligne.
        // La réservation couvre le jour si elle commence avant (ou ce jour-là)
        // et finit après (ou ce jour-là). Les annulées sont exclues.
        $stmt = $pdo->prepare(
            "SELECT COALESCE(SUM(couverts), 0)
             FROM reservations
             WHERE statut = 'confirmee'
               AND date_debut <= :jour_debut
               AND date_fin >= :jour_fin"
        );
        $stmt->execute([':jour_debut' => $jour, ':jour_fin' => $jour]);

        return (int) $stmt->fetchColumn();
    }
}