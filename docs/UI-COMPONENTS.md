# UI-COMPONENTS.md — Composants francam

Référence des composants UI pour enfants.  
Tous respectent DESIGN.md + Loi de Hick + Bigger Hit Areas.

## 1. Bouton principal (`.btn.btn-primary`)

- **Usage** : une seule action principale par écran
- **Taille** : min-height 52px, pleine largeur mobile
- **Comportement** : `:active` → scale(0.97)
- **Texte** : court, verbe d’action (« C’est parti ! », « Valider », « Suivant »)
- **Interdit** : deux boutons primaires côte à côte

## 2. Carte exercice (`.carte-exercice`)

- **Usage** : liste des exercices
- **Action** : 1 seule — ouvrir l’exercice
- **Contenu** : titre + badge optionnel « Épreuve »
- **Taille** : min-height 56px
- **Feedback** : scale léger au touch

## 3. Option QCM / Vrai-Faux (`.option-label`)

- **Usage** : choix de réponse
- **Taille** : min-height 52px
- **Structure** : radio + texte
- **Règle** : max 4 options visibles (idéalement 2–3 pour les plus jeunes)

## 4. Badge classe (`.classe-badge`)

- Pastille bleue
- Affiche uniquement la classe de l’élève (SIL, CP, …)
- Pas cliquable

## 5. Badge épreuve (`.badge-epreuve`)

- Fond crème + texte ambre
- Uniquement sur les exercices de type « epreuve »
- Discret, pas dominant

## 6. Message feedback (`.message`)

| Type | Classe | Usage |
|------|--------|--------|
| Erreur | `.message-erreur` | Réponse fausse ou erreur formulaire |
| Succès | `.message-succes` | Réponse juste |

- Toujours accompagné d’un texte Humanizer
- Jamais agressif (« FAUX !!! » interdit)

## 7. Champ texte (`.input-reponse` / `.champ input`)

- min-height 48px
- Bordure 2px, focus bleu
- Placeholder simple (« Ta réponse… »)

## 8. Progression (`.progression`)

- Format : `2 / 10`
- Couleur principale
- Toujours visible pendant l’exercice

## 9. En-tête exercice (`.entete-exercice`)

- Gauche : lien « ← Retour »
- Droite : progression
- Pas d’autres actions

## 10. Écran de fin (`.fin-exercice`)

- Score clair : « Tu as eu X sur Y (Z %) »
- Un seul bouton : « Retour aux exercices »
- En mode global : liste des détails en dessous

## Règles transverses

1. **1 écran = 1 action principale**
2. Maximum **3 choix** visibles en même temps (sauf QCM justifié)
3. Zones cliquables **≥ 48px** de haut
4. Pas d’icônes décoratives sans sens
5. Textes toujours en français simple (Humanizer)

## Checklist avant d’ajouter un nouvel écran

- [ ] Une seule action principale visible
- [ ] Gros boutons / zones de clic
- [ ] Palette DESIGN.md respectée
- [ ] Feedback < 300 ms au touch
- [ ] Texte compréhensible en 2 secondes
