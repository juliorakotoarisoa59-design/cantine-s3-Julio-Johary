# Journal de travail : ETU004919

- **Nom et prénom** : RAKOTOARISOA Aroniaina Riantsoa Julio
- **Numéro d'étudiant** : ETU004919
- **Rôle dans le binôme** : A
- **Dépôt** : https://github.com/juliorakotoarisoa59-design/cantine-s3-Julio-Johary
- **Binôme** : RAMAMPANDRISOA Santatra Ny Aina Johary (ETU004942)

## Journal des tâches

| Date | Tâche | Hash du commit | Jeux d'essai vérifiés (numéros) | Relecture croisée (qui a relu, remarque) |
|---|---|---|---|---|
| 2026-12-18 | Projet de départ | ff1b4f2 | | |
| 2026-12-18 | T3 : R3 délai, R4 disponibilité | 601243b | N1-15, N1-16, N1-17, N1-18, N1-19, N1-20, N1-21, N1-22, N1-23, N1-24 | Johary relit T3 |
| 2026-12-18 | Relecture de T1 et T2 (code de Johary) | 319916f, 785f5f0 | N1-01 à N1-14 | Relu par moi : validations correctes, mêmes résultats que l'énoncé |
| 2026-12-18 | T4 : jeux d'essai niveau 1, réponses aux questions, NOTES.md | HASH_T4 | N1-01 à N1-24 (24/24) | Johary relit NOTES.md |

## Difficultés rencontrées

- R4 : il faut vérifier chaque jour de la période, pas seulement le premier. Solution : une boucle sur les jours, avec une requête préparée qui additionne les couverts des réservations confirmées dont la période contient le jour.
- R3 : l'écart doit pouvoir être négatif (début dans le passé). Solution : `format('%r%a')` au lieu de `%a` seul.

## Apprentissages

J'ai compris qu'il faut valider côté serveur et dans un ordre fixe, parce que chaque contrôle suppose que les précédents ont réussi. Erreur à ne plus faire : oublier de filtrer les réservations annulées dans une somme.
