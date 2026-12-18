# Journal de travail : ETU004834
- **Nom et prénom** : RANJANAVALONA Miangola Natty
- **Numéro d'étudiant** : ETU004834
- **Rôle dans le binôme** : B (Nat, branche `Natty`)
- **Dépôt** : https://github.com/Pota-ta/cantine-s3-Fitiavana-Natty
- **Binôme** : ANDRIATSILAVO Laingotiana Ny Andry Fitiavana Elia ETU004832

## Journal des tâches

| Date et heure | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée |
|---|---|---|---|---|
| 18/12/2026 à 14:23:08 | Récupération du projet depuis `main`. Installation de Composer et initialisation de la base de données. Vérification de la page d'accueil. | `0e82644` | Page d'accueil affichée avec les 10 réservations. | Lecture du projet de départ avec Fy. |
| 18/12/2026 à 15:00:21 | T3 : ajout de R3 pour vérifier le délai de 2 jours et de R4 pour vérifier les places disponibles chaque jour dans `src/Disponibilite.php`. | `7c0b049` | Refusés : N1-15, N1-16, N1-19, N1-21, N1-23. Acceptés : N1-17, N1-18, N1-20, N1-22, N1-24. | Fy a testé les cas N1-15 à N1-24. |
| 18/12/2026 à 15:05:35 | T4 : test du code de Fy sur R1 et R2. Vérification du nom, des couverts, du menu et des dates. | `f93663d` | Refusés : N1-01 à N1-08 et N1-10 à N1-13. Acceptés : N1-09 et N1-14. | J'ai vérifié les résultats et signalé les erreurs éventuelles à Fy. |
| 18/12/2026 à 16:00:20| T5 : rédaction du journal de travail niveau 1. | À compléter après le commit. | Vérification des résultats des tests. | Relecture avec Fy. |
| 18/12/2026 à 15:08:16 | Récupération et fusion des modifications de Fy dans `main`. Publication de la branche `Natty` sur GitHub. | `2161825` | Vérification de l'intégration des modifications. | Vérification avec Fy. |

## Difficultés rencontrées

- J'ai dû installer les dépendances avec Composer avant de lancer le projet.
- Pour R3, il fallait vérifier que la réservation commence au moins deux jours après la date du jour.
- Pour R4, il fallait vérifier les places disponibles pour chaque jour de la réservation.
- Les tests m'ont permis de vérifier que les réservations refusées ne sont pas enregistrées.

## Apprentissages

J'ai appris à utiliser `DateTime` pour comparer les dates en PHP. J'ai aussi appris à utiliser `SUM()` et `COALESCE()` dans une requête SQL pour calculer les couverts déjà réservés.

J'ai mieux compris le travail avec Git. J'ai utilisé ma branche `Natty` pour faire mes modifications, puis j'ai partagé mon travail avec mon binôme. J'ai aussi compris l'importance des tests pour trouver les erreurs.
"""