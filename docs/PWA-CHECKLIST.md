# PWA-CHECKLIST.md — francam `/build 4.2`

## Critères d’installabilité

| Critère | Statut | Détail |
|---------|--------|--------|
| Manifest valide | ✅ | `manifest.webmanifest` JSON OK |
| name + short_name | ✅ | francam |
| start_url | ✅ | `/inscription.php` |
| display standalone | ✅ | Oui |
| theme_color / background | ✅ | `#1a73e8` / `#f8f9fa` |
| Icône 192×192 | ✅ | `assets/icons/icon-192.png` |
| Icône 512×512 | ✅ | `assets/icons/icon-512.png` |
| Service Worker | ✅ | `sw.js` enregistré via `pwa.js` |
| HTTPS | ⏳ | Obligatoire en prod (localhost OK en dev) |
| Lien manifest dans le HTML | ✅ | 3 pages principales |
| theme-color meta | ✅ | Présent |

## Offline / cache

| Ressource | Stratégie | Statut |
|-----------|-----------|--------|
| CSS | Cache-first | ✅ |
| Icônes | Cache-first | ✅ |
| manifest / version.json | Cache-first | ✅ |
| Pages PHP | Network-first | ✅ |
| Fallback offline pages | Partiel | ⚠️ Pas de page offline dédiée (V1) |

## OTA

| Point | Statut |
|-------|--------|
| `version.json` | ✅ |
| `CACHE_NAME` versionné | ✅ `francam-v0.4.1` |
| Détection updatefound | ✅ |
| Message utilisateur | ✅ « Une nouvelle version de francam est prête. Recharger ? » |
| SKIP_WAITING | ✅ |

## Tests manuels à faire sur appareil réel (HTTPS)

1. Ouvrir l’app en HTTPS
2. Chrome / Edge → icône « Installer l’application »
3. iOS Safari → Partager → Sur l’écran d’accueil
4. Couper le réseau → CSS/icônes toujours visibles
5. Publier une nouvelle version (changer `CACHE_NAME` + `version.json`) → alerte OTA

## Limites assumées V1

- Pas de page offline HTML dédiée
- Icônes simples (bleu uni) — à remplacer plus tard
- L’app a besoin du réseau pour les données élèves / exercices (normal)

## Verdict `/build 4.2`

**PWA EXPRESS conforme pour la V1.**  
Installable dès que le site est servi en HTTPS.
