<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * Règles R5, R6, R7 : calculer le montant d'une réservation.
 * Tout est en nombres entiers (Ariary).
 */
final class Prix
{
    // Prix d'un couvert pour un menu (lu dans la table menus).
    public static function prixDuMenu(PDO $pdo, string $menu): int
    {
        $stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
        $stmt->execute([':code' => $menu]);

        return (int) $stmt->fetchColumn();
    }

    // Ordre du calcul : base -> majoration -> remise -> arrondi.
    public static function calculerMontant(
        int $prixCouvert,
        int $couverts,
        string $dateDebut,
        string $dateFin,
        string $dateJour
    ): int {
        $repas = $couverts * Saisie::nombreDeJours($dateDebut, $dateFin);
        $base = $repas * $prixCouvert;
        $ecart = Disponibilite::ecartEnJours($dateJour, $dateDebut);

        // R5 : majoration express de 10 % si l'écart est de 2 à 4 jours
        $montant = $base;
        if ($ecart >= 2 && $ecart <= 4) {
            $montant = $base + intdiv($base, 10);
        }

        // R6 : remise de 10 % à partir de 100 repas
        if ($repas >= 100) {
            $montant = $montant - intdiv($montant, 10);
        }

        // R7 : arrondi à la centaine supérieure
        return intdiv($montant + 99, 100) * 100;
    }
}