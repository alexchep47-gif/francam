# DEPLOY.md — Déployer francam (PWA HTTPS)

francam = **PHP 8.3 + MySQL**.  
**Vercel seul ne convient pas** (pas de PHP + MySQL classiques).

## Option recommandée

### Hébergeur PHP (Hostinger, o2switch, Ionos…)

1. Créer base MySQL + utilisateur
2. Uploader le projet, document root = `public/`
3. Créer `.env` (depuis `.env.example`)
4. Importer `schema.sql` puis `seed_minimal.sql`
5. Forcer HTTPS
6. Ouvrir `https://TON-DOMAINE/inscription.php`
7. Installer la PWA depuis le navigateur

## Checklist

- [ ] HTTPS actif
- [ ] Inscription OK
- [ ] Exercices CM1 visibles
- [ ] PWA installable
- [ ] `APP_ENV=production`
- [ ] `test-db.php` → 404

## Lien PWA

= l’URL HTTPS publique, ex. `https://francam.example.com/inscription.php`

Sans hébergement HTTPS, il n’y a pas de lien PWA installable.
