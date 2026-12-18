
# Journal de travail : ETU004832

- **Nom et prénom** : ANDRIATSILAVO Laingotiana Ny Andry Fitiavana Elia
- **Numéro d'étudiant** : ETU004832
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/Pota-ta/cantine-s3-Fitiavana-Natty
- **Binôme** : RANJANAVALONA Miangola Natty (ETU004834)

## Journal des tâches

| Date                 | Tâche                                                                                                                                                                                                | Hash du commit                    | Jeux d'essai vérifiés (numéros)                                       | Relecture croisée (qui a relu, remarque)                                                                                       |
| -------------------- | ----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | --------------------------------- | ------------------------------------------------------------------------ | ------------------------------------------------------------------------------------------------------------------------------- |
| 2026-12-18 à 14:23  | Dépôt public créé, premier commit « Projet de départ » sur `main`.                                                                                                                           | `0e82644`                       | Page d'accueil affichée avec les 10 réservations.                      | Natty a récupéré le projet. Vérifier qu'elle voit les mêmes 10 réservations.                                              |
| 2026-12-18 à 14:43  | T1 : route `POST /reserver`, enregistrement avec montant 0, message de succès et deux fichiers en attente (`Saisie.php`, `Disponibilite.php`). Branche `Fitiavana` fusionnée dans `main`. | `f7c2d34`                       | N1-09, N1-17                                                             | Natty a relu mon travail et a remarqué des modifications dans `Saisie.php`.                                                  |
| 2026-12-18 à 15:03  | T2 : R1 (nom, couverts, menu) et R2 (dates, durée) dans `src/Saisie.php`.                                                                                                                          | `f93663d`                      | N1-01 à N1-14                                                           | Natty a testé les règles R1 et R2. Résultats et remarques à compléter.                                                     |
| 2026-12-18 à 13:37 | Journaux, `NOTES.md` et étiquette `niveau-1`.                                                                                                                                                    | `e85431e`                         | Cas N1 réellement vérifiés.                                           | Vérification du dépôt et de l'étiquette `niveau-1`.                                                                       |
| 2026-12-18 à 13:56 | T6 : programmation de R8 dans `src/Annulation.php` : vérification de l'identifiant, du statut de la réservation, de la date d'annulation et calcul du remboursement.                              | `c0508f4`                         | N2-11 à N2-19                                                           | Code relu et vérifié avec les règles de remboursement de l'énoncé.                                                         |
| Aucun commit trouvé | T6 : ajout de la route `POST /annuler/@id` dans `public/index.php` pour relier le formulaire d'annulation au traitement de `src/Annulation.php`.                                                | Aucun commit correspondant        | Cas d'annulation du niveau 2 réellement vérifiés.                     | Vérification de la mise à jour du statut, de la date d'annulation et du remboursement sans supprimer la réservation.         |
| 2026-12-18 à 13:55 | T7 : tests croisés du code de Natty sur R5, R6 et R7 dans `src/Prix.php` : calcul du prix, majoration, remise et arrondi.                                                                          | `7cb846e`                         | Cas de test du niveau 2 concernant R5, R6 et R7.                         | Relecture du travail de Natty, comparaison des résultats avec les résultats attendus et signalement des éventuelles erreurs. |
| 2026-12-18 à 13:58 | T8 : finalisation des journaux, mise à jour de `NOTES.md` et création de l'étiquette `niveau-2`.                                                                                               | `6658ad1`                         | Vérification finale des cas de test du niveau 2 réellement exécutés. | Vérification du dépôt GitHub avec Natty : commits, fichiers, journaux et étiquette `niveau-2`.                            |

## Difficultés rencontrées

- Je ne savais pas très bien comment effectuer un `merge`. Natty m'a aidée à comprendre et à réaliser cette opération.
- J'ai eu quelques difficultés avec les fichiers cachés, notamment `.gitignore` et `.gitkeep`.
- Travailler à deux sur le même projet sans créer de conflits demandait de bien organiser les branches et les fichiers.
- Pour le niveau 2, il fallait comprendre les différentes conditions d'annulation et calculer correctement le remboursement selon le nombre de jours avant le début de la réservation.
- Il fallait également faire attention à ne pas supprimer la réservation lors de son annulation, mais simplement modifier son statut et enregistrer les informations de remboursement.

## Apprentissages

J'ai appris que les fichiers `.gitignore` et `.gitkeep` font partie du projet. La commande `git add .` permet de les ajouter au dépôt, et sous Windows, il faut parfois afficher les éléments masqués pour les voir.

J'ai également compris l'importance de travailler chacun sur sa propre branche et de bien répartir les fichiers. Fitiavana s'est occupée de `Saisie.php`, puis de l'annulation dans `Annulation.php` et de la route dans `public/index.php`. Natty s'est occupée de `Disponibilite.php`, puis du calcul du prix dans `Prix.php`.

Avec le niveau 2, j'ai appris à mieux comprendre le fonctionnement d'une annulation de réservation, les conditions de remboursement et la mise à jour des informations dans la base de données. J'ai aussi compris qu'il faut respecter l'ordre des calculs du prix et vérifier les résultats avec les jeux d'essai de l'énoncé.
