<?php

declare(strict_types=1);

namespace App;

use PDO;

/**
 * Règle R8 : annuler une réservation et calculer le remboursement.
 */
final class Annulation
{
    // Pourcentage remboursé selon l'écart (en jours) avant le premier repas.
    public static function pourcentage(int $ecart): int
    {
        $pourcentage = 0;

        if ($ecart >= 7) {
            $pourcentage = 100;
        } elseif ($ecart >= 3) {
            $pourcentage = 50;
        }

        return $pourcentage;
    }

    /**
     * Annule la réservation $id. Rend ['ok' => vrai/faux, 'message' => texte].
     *
     * @return array{ok: bool, message: string}
     */
    public static function annuler(PDO $pdo, string $id, string $dateJour): array
    {
        if (!Saisie::dateValide($dateJour)) {
            return ['ok' => false, 'message' => 'R8 : la date du jour doit être au format AAAA-MM-JJ.'];
        }

        // Chercher la réservation (faux si le numéro est inconnu ou pas un nombre)
        $reservation = false;
        if (ctype_digit($id)) {
            $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
            $stmt->execute([':id' => (int) $id]);
            $reservation = $stmt->fetch();
        }

        if ($reservation === false) {
            return ['ok' => false, 'message' => "R8 : la réservation n° $id n'existe pas."];
        }
        if ($reservation['statut'] === 'annulee') {
            return ['ok' => false, 'message' => "R8 : la réservation n° $id est déjà annulée."];
        }

        $ecart = Disponibilite::ecartEnJours($dateJour, $reservation['date_debut']);
        if ($ecart < 0) {
            return ['ok' => false, 'message' => "R8 : la réservation n° $id a déjà commencé."];
        }

        $pourcentage = self::pourcentage($ecart);
        $remboursement = intdiv((int) $reservation['montant'] * $pourcentage, 100);

        // UPDATE = modifier une ligne : on change le statut, on ne supprime rien.
        $stmt = $pdo->prepare(
            "UPDATE reservations
             SET statut = 'annulee', date_annulation = :jour, remboursement = :remboursement
             WHERE id = :id"
        );
        $stmt->execute([
            ':jour' => $dateJour,
            ':remboursement' => $remboursement,
            ':id' => (int) $id,
        ]);

        return [
            'ok' => true,
            'message' => "Réservation n° $id annulée : remboursement de "
                . number_format($remboursement, 0, '', ' ') . " Ar ($pourcentage %).",
        ];
    }
}