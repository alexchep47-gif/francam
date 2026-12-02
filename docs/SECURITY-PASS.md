# SECURITY-PASS.md — francam `/build 6.1`

## Score

| Pack | Score |
|------|-------|
| Security Pass | **24 / 27** |
| Vibe Code Security | **17 / 19** |

3 points restants = infra prod (HTTPS, HSTS, rate-limit).

## Points clés validés

- Secrets via `.env` uniquement
- PDO + requêtes préparées
- CSRF + hash_equals
- Session HttpOnly / SameSite / Secure (si HTTPS)
- Own-data (classe + id_eleve)
- XSS htmlspecialchars
- CSP + headers sécurité
- test-db.php bloqué hors local

## Restant prod

1. HTTPS
2. HSTS
3. Rate-limit
