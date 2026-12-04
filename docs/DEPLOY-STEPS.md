# Déploiement francam — étapes concrètes

## Prérequis
- PHP 8.1+ (idéalement 8.3)
- MySQL 8 / MariaDB
- HTTPS (obligatoire pour la PWA)

## 1. Code
Repo : https://github.com/alexchep47-gif/francam

```bash
git clone https://github.com/alexchep47-gif/francam.git
cd francam
cp .env.example .env
```

## 2. `.env` prod

```
APP_ENV=production
APP_DEBUG=false
APP_URL=https://TON-DOMAINE.com
DB_HOST=...
DB_NAME=francam
DB_USER=...
DB_PASS=...
COOKIE_SECURE=true
```

## 3. Base

```bash
mysql -u root -p francam < database/schema.sql
mysql -u root -p francam < database/seed_minimal.sql
```

## 4. Serveur

Document root = dossier `public/`

## 5. Lien PWA

`https://TON-DOMAINE/inscription.php`
