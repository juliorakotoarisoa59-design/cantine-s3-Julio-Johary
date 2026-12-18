# NOTES du binôme

## Le binôme

| | Nom et prénom | Numéro d'étudiant | Identifiant GitHub ou GitLab |
|---|---|---|---|
| Étudiant A | RAMAMPANDRISOA Santatra Ny Aina Johary| ETU | ETU004942 |
| Étudiant B | RAKOTOARISOA Aroniaina Riantsoa Julio | ETU | ETU004919 |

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

(Ecrivez ici les choix du binome : ou se trouve chaque regle, pourquoi, les difficultes.)
- `dateValide()` : vérifie qu'une date existe vraiment, avec `createFromFormat('!Y-m-d')` puis une comparaison du texte reformate. Ça refuse `2026-02-30` et `10/04/2026`. R2 et la route l'utilisent.
- `controleR1()` : nom (apres `trim`, 1 à 40 caracteres avec `mb_strlen`), couverts (`ctype_digit` puis bornes 1 à 50, ce qui refuse `abc`, `12,5`, `-5`), menu (requête préparee sur la table `menus`).
- `controleR2()` : dates valides, fin pas avant debut, durée de 5 jours au plus (`diff()->days + 1`).
- `controleR3()` : écart entre la date du jour et le début avec `diff()->format('%r%a')`. Le signe `%r` permet de gerer un début dans le passe.
- `controleR4()` : on boucle sur chaque jour de la periode et on additionne les couverts des reservations `confirmee` dont la période contient ce jour. Le filtre `statut = 'confirmee'` est dans la requete SQL, donc les annulees ne comptent pas.
- `POST /reserver` : lit le formulaire, enchaîne R1 → R2 → R3 → R4, s'arrete au premier refus, puis enregistre avec `montant = 0`.

- Chaque controle renvoie `null` si tout va bien, ou le message d'erreur qui commence par « R1 : », « R2 : », etc. La route s'arrete au premier message.
- Les requetes SQL sont préparees (`prepare` / `execute`), jamais de variable collee dans le SQL.
- La date du jour vient du formulaire (`date_jour`), jamais de l'horloge du serveur. Si elle est invalide, on retombe sur `2026-03-02`.
- En cas d'erreur, on remet la saisie dans le formulaire (`$saisie = $post`) pour que l'utilisateur n'ait pas a tout retaper.
- Un refus n'enregistre rien : l'`INSERT` n'est exécuté que si `$erreur === null`.


- A (Johary) a fait T1 et T2, B (Julio) a fait T3. Chacun a fait ses commits avec son nom, puis la relecture croisée et les tests (T4) dans l'autre sens.
- Tests : les 24 cas N1-01 à N1-24 sont conformes, plus quelques cas limites en plus (nom de 40 lettres, année bissextile, injection SQL).
---

## Réponses aux questions de réflexion

### Niveau 1

1. Les controles du navigateur (champ « nombre », champ « date ») sont faits côte client : n'importe qui peut les contourner en modifiant le formulaire dans les outils de developpement, en envoyant la requete
2. La regle est appliquee dans la fonction `controleR4()` de `public/index.php`, dans la requête SQL qui additionne les couverts : `WHERE statut = 'confirmee' AND date_debut <= ? AND date_fin >= ?`
3. Avec un ordre fixe, le message affiche est toujours le meme pour une meme saisie, donc previsible et testable ; chaque contrôle peut aussi compter sur les précedents 

### Niveau 2

1. 
2. 
3. 
