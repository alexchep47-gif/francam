# PROJECT.md — francam

## Objectif
Application éducative de français pour élèves du primaire (SIL à CM2).  
L'élève choisit sa classe une fois, puis n'accède qu'aux exercices de son niveau.

## Stack imposée
- PHP 8.3+ **POO uniquement**
- MySQL / MariaDB
- CSS pur (pas de framework qui cache le CSS)
- JavaScript pour l'interactivité
- PWA + OTA

## Classes POO obligatoires
- `Database`
- `Eleve`
- `Exercice`
- `Question`
- `Resultat`
- `Correction`

## Règles non négociables
1. Une seule tâche par `/build`
2. Validation serveur de tous les formulaires
3. Own-data strict (élève = ses données uniquement)
4. Aucun secret dans le code
5. Security Pass 27/27 avant tout déploiement
6. 1 écran = 1 action (Loi de Hick)
7. Textes destinés aux enfants = français simple et humain

## Workflow
```
/spec → /plan → /build (1 tâche) → /test → /review → /ship
```

## État actuel
- Phase 0.1 : Structure projet créée
