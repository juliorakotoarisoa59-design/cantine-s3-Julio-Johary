# Journal IA : ETU004919

- **Nom et prénom** : RAKOTOARISOA Aroniaina Riantsoa Julio
- **Numéro d'étudiant** : ETU004919

## Usages de l'IA

| N° | Date | Outil | Demande (résumé) | Réponse : gardée, modifiée ou rejetée (pourquoi) | Vérification faite | Hash du commit |
|---|---|---|---|---|---|---|
| 1 | 2026-12-18 | Claude (Anthropic) | Lire l'énoncé et le projet, puis exécuter les 24 jeux d'essai du niveau 1 sur le code T1 à T3 | Gardée : résultat 24/24 conformes, aucun bug trouvé | À COMPLÉTER : rejouer à la main sur http://localhost:8000 les cas N1-01 à N1-24 | HASH_T4 |
| 2 | 2026-12-18 | Claude (Anthropic) | Proposer des cas limites hors énoncé (nom de 40 lettres, 29 février, injection SQL, ordre des contrôles) | Gardée : sert d'exemples dans les réponses | À COMPLÉTER : rejouer au moins deux de ces cas à la main | HASH_T4 |
| 3 | 2026-12-18 | Claude (Anthropic) | Rédiger un brouillon des réponses aux 3 questions du niveau 1 et de la section « Nos décisions » dans NOTES.md | À COMPLÉTER : gardée, modifiée (reformulée) ou rejetée | Relu et comparé au code de public/index.php (fonction controleR4, requête SQL) | HASH_T4 |
| 4 | 2026-12-18 | Claude (Anthropic) | Remplir les journaux et NOTES.md à partir de l'historique Git | Gardée, avec les champs « À COMPLÉTER » remplis par moi | Hashs comparés à `git log` | HASH_T4 |

## Bilan personnel

- Une réponse de l'IA que j'ai trouvée fausse ou incomplète, et comment je l'ai vu : À COMPLÉTER (par exemple une erreur repérée en relisant son brouillon ou en rejouant un cas à la main).
- Une partie de mon code que je sais expliquer sans l'aide de l'IA : controleR3 et controleR4 (T3), du calcul de l'écart avec `%r%a` à la boucle jour par jour avec `statut = 'confirmee'`.
