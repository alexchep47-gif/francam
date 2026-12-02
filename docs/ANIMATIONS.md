# ANIMATIONS.md — francam

Animations minimales, utiles, < 300 ms.

## Principes appliqués

| Principe | Application |
|----------|-------------|
| Snappy Timing | Toutes les transitions ≤ 300 ms |
| Squash & Stretch | Boutons `:active` → scale(0.97) |
| Slow In & Slow Out | `ease-out` / cubic-bezier |
| Exaggerated Feedback | Pop léger sur succès, soft-shake sur erreur |
| Follow Through | Retour du bouton après le scale |
| Staging | Une animation à la fois (message ou score) |
| Frequency of Use | Pas d’animation répétitive sur « Suivant » |

## Ce qui est animé

- Apparition des messages feedback
- Pop succès / soft-shake erreur
- Scale au touch (boutons, cartes, options)
- Entrée du score final

## Ce qui n’est PAS animé

- Navigation entre pages
- Changement de question
- Éléments décoratifs
- Barres de progression complexes

## Accessibilité

`prefers-reduced-motion: reduce` désactive toutes les animations.
