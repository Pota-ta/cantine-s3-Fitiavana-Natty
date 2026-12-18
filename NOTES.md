# NOTES du binôme

## Le binôme

|             | Nom et prénom                                    | Numéro d'étudiant | Identifiant GitHub ou GitLab |
| ----------- | ------------------------------------------------- | ------------------- | ---------------------------- |
| Étudiant A | ANDRIATSILAVO Laingotiana Ny Andry Fitiavana Elia | ETU004832           | Pota-ta                      |
| Étudiant B | RANJANAVALONA Miangola Natty                      | ETU004834           | Natty216                     |

Adresse du dépôt public :

---

## Aide-mémoire

### Flight : lire un formulaire et réafficher la page

```php
Flight::route('POST /reserver', function () {
    $donnees = Flight::request()->data->getData();   // tableau : nom du champ => valeur
    $client = $donnees['client'] ?? '';              // '' si le champ est absent

    // ... contrôles, enregistrement ...

    Flight::render('accueil', [
        // mêmes clés que dans la route GET / : reservations, menus, message, type, saisie, dateJour
    ]);
});

Flight::route('POST /annuler/@id', function (string $id) {
    // $id vient de l'adresse : /annuler/6 donne '6'
});
```

### PDO : requête préparée

```php
$pdo = Database::connexion();

$stmt = $pdo->prepare('SELECT prix FROM menus WHERE code = :code');
$stmt->execute([':code' => $menu]);
$prix = $stmt->fetchColumn();        // false si aucune ligne

$stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id');
$stmt->execute([':id' => $id]);
$ligne = $stmt->fetch();             // tableau, ou false si aucune ligne
```

- `INSERT` et `UPDATE` : même principe, avec `execute([...])`. `$pdo->lastInsertId()` donne le numéro créé.
- `SUM(colonne)` additionne, `COALESCE(SUM(colonne), 0)` donne 0 quand il n'y a aucune ligne.
- Les dates `AAAA-MM-JJ` se comparent comme du texte : `'2026-03-10' <= '2026-03-12'` est vrai, en PHP comme en SQL.

### Dates en PHP

```php
// Écart en jours entre deux dates (négatif si la seconde est avant la première)
$a = new DateTime('2026-03-02');
$b = new DateTime('2026-03-10');
$ecart = (int) $a->diff($b)->format('%r%a');      // 8

// Vérifier qu'une date existe vraiment
$d = DateTime::createFromFormat('!Y-m-d', $texte);
$valide = $d !== false && $d->format('Y-m-d') === $texte;   // 2026-02-30 : faux

// Passer au jour suivant
$jour = new DateTime('2026-03-10');
$jour->modify('+1 day');                           // 2026-03-11
```

### Argent : entiers seulement

```php
$dixPourCent = intdiv($montant * 10, 100);   // division entière : pas de virgule
```

Pour l'arrondi à la centaine supérieure, les résultats à obtenir sont : 4 950 → 5 000, 5 000 → 5 000, 5 001 → 5 100.
Cherchez une méthode avec `intdiv` ou avec `%` (le reste de la division), puis vérifiez-la sur ces trois valeurs.

---

## Nos décisions

(Écrivez ici les choix du binôme : où se trouve chaque règle, pourquoi, les difficultés.)

---

# Réponses aux questions de réflexion

## Niveau 1

### 1. Les champs du formulaire sont en texte libre. Pourquoi ne pas compter seulement sur les contrôles du navigateur ?

Les contrôles du navigateur ne sont pas suffisants parce qu'ils peuvent être contournés ou désactivés par l'utilisateur. Une personne peut aussi envoyer directement des données incorrectes au serveur. C'est pourquoi il faut également vérifier les informations en PHP avant de les enregistrer dans la base de données. Cela permet de garantir que les données sont correctes, même si les contrôles du navigateur ne fonctionnent pas.

### 2. Une réservation annulée ne doit jamais compter dans la disponibilité. Dans votre code, à quel endroit cette règle est-elle appliquée ? Que verrait Mme Hanta si on l'oubliait ?

Cette règle est appliquée dans la requête SQL qui calcule le nombre de couverts déjà réservés. On doit uniquement prendre en compte les réservations dont le statut est « confirmee ». Si on oubliait cette condition, les réservations annulées seraient encore comptabilisées. Mme Hanta pourrait alors croire que la cuisine est complète alors qu'il reste des places disponibles.

### 3. Pourquoi vérifier les règles dans un ordre fixe ? Donnez un exemple de saisie qui viole deux règles à la fois, et indiquez laquelle s'affiche.

On vérifie les règles dans un ordre fixe pour que le résultat soit toujours clair et prévisible. Cela permet aussi d'éviter de vérifier la disponibilité ou les dates si les informations de base sont déjà incorrectes.

Par exemple, si le client laisse son nom vide et indique une date de début qui ne respecte pas le délai de préparation, il y a deux erreurs : R1 et R3. Mais comme R1 est vérifiée avant R3, c'est le message d'erreur de R1 qui s'affiche en premier.
