# francam

Application éducative de français pour le primaire (SIL → CM2).

Exercices et épreuves adaptés au niveau de l'élève, correction immédiate ou globale, progression enregistrée.

## Stack

- **Backend** : PHP 8.3+ en Programmation Orientée Objet (POO)
- **Base de données** : MySQL / MariaDB
- **Frontend** : HTML + CSS pur + JavaScript
- **PWA** + OTA

## Méthode

Développé selon le workflow NCAM (spec → plan → build atomique → test → review → ship).  
Sécurité et perfection prioritaires.

## Installation locale (plus tard)

1. Cloner le dépôt
2. Copier `.env.example` → `.env` et configurer
3. Créer la base avec `database/schema.sql`
4. Lancer un serveur PHP

## Structure

```
francam/
├── assets/          # CSS, JS, icons, images
├── config/          # Configuration
├── database/        # Schéma SQL + seeds
├── docs/            # Documentation projet
├── public/          # Point d'entrée web
├── src/
│   ├── Models/      # Classes POO (Eleve, Exercice...)
│   ├── Controllers/
│   └── Services/
├── .env.example
├── .gitignore
├── PROJECT.md
└── RULES.md
```

## Licence

Projet éducatif. Tous droits réservés.
