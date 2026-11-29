# RULES.md — Règles permanentes francam

## Sécurité
- Avant d'installer toute dépendance externe → revue de sécurité (équivalent SkillSpector)
- Jamais de secrets (clés, mots de passe) dans le code ou le dépôt
- Toujours utiliser `.env` pour les identifiants
- Requêtes paramétrées uniquement (PDO)
- Cookies : Secure + HttpOnly + SameSite=Strict
- Headers obligatoires : CSP, HSTS, X-Frame-Options: DENY
- Rate limiting sur les endpoints sensibles
- Own-data : un élève ne voit jamais les données d'un autre

## Architecture
- PHP en POO exclusivement
- Une responsabilité claire par classe
- Pas de logique métier dans les vues

## Design (enfants)
- 1 écran = 1 action principale
- Maximum 3 choix visibles en même temps
- Gros boutons (zones cliquables larges)
- Feedback < 400 ms
- Animations < 300 ms
- Textes simples, comme un professeur qui parle à un enfant
- CSS pur et lisible

## Workflow
- Ne jamais coder tout le projet d'un coup
- Après chaque build → simplification + revue
- Avant ship → Security Pass 27/27 + tests Playwright

## Interdits
- Données élèves en dur dans le code
- Afficher la bonne réponse avant que l'élève ait répondu
- Framework CSS qui cache le code
- Déployer avec une faille critique ouverte
