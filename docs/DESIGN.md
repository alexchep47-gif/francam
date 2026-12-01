# DESIGN.md — Direction artistique francam

## 1. Humeur générale

**Chaleureux, clair, confiant.**  
Comme un bon cahier d’exercices bien tenu + un professeur bienveillant.

- Pas de « cool startup »
- Pas de « jeu vidéo flashy »
- Pas de « IA générique »

L’enfant doit se sentir en sécurité et capable.

## 2. Public

- Âge : 5 → 12 ans (SIL à CM2)
- Contexte : souvent téléphone ou tablette partagée
- Attention limitée → 1 action claire par écran
- Lecture encore fragile pour les plus jeunes → gros texte, phrases courtes

## 3. Palette

| Rôle              | Couleur     | Hex       | Usage                          |
|-------------------|-------------|-----------|--------------------------------|
| Principale        | Bleu franc  | `#1a73e8` | Boutons principaux, liens      |
| Fond              | Gris très clair | `#f8f9fa` | Arrière-plan global         |
| Surface           | Blanc       | `#ffffff` | Cartes, formulaires            |
| Texte             | Gris foncé  | `#202124` | Texte principal                |
| Texte secondaire  | Gris moyen  | `#5f6368` | Sous-titres, labels            |
| Succès            | Vert        | `#188038` | Bonne réponse, validation      |
| Erreur douce      | Rouge       | `#d93025` | Mauvaise réponse (pas agressif)|
| Épreuve           | Ambre       | `#b06000` | Badge « Épreuve »              |
| Fond épreuve      | Crème       | `#fef7e0` | Fond du badge                  |

**Interdit :**
- Dégradé violet / rose / arc-en-ciel
- Néons
- Noir pur sur fond blanc trop contrasté pour les longs textes
- Plus de 2 couleurs d’accent en même temps

## 4. Typographie

- Police système uniquement (rapide, lisible, offline) :
  `system-ui, -apple-system, "Segoe UI", Roboto, sans-serif`
- Titres : 1.35rem → 1.75rem, poids 600–700
- Corps : 1.05rem → 1.15rem
- Labels : 0.95rem
- Jamais de texte décoratif ou script

## 5. Espacements & formes

- Coins arrondis : 10–12px (doux, pas « jouet »)
- Ombres légères uniquement : `0 2px 8px rgba(0,0,0,0.08)`
- Gros boutons : min-height 52–56px (Fitts + Bigger Hit Areas)
- Espacement vertical généreux entre les blocs

## 6. Composants clés

### Bouton principal
- Fond bleu `#1a73e8`
- Texte blanc
- Pleine largeur sur mobile
- `:active` → léger scale(0.97) (Squash)

### Carte exercice
- Fond blanc + ombre légère
- Une seule action : cliquer pour ouvrir
- Badge « Épreuve » discret en ambre

### Feedback
- Juste → fond vert très clair + message « Bravo ! C’est juste. »
- Faux → fond rouge très clair + message doux + explication
- Jamais de rouge agressif ni de « FAUX !!! »

### Progression
- Simple « 2 / 10 »
- Pas de barre complexe pour la V1

## 7. Règles d’écran (Loi de Hick + Staging)

1. **1 écran = 1 action principale**
2. Maximum 3 choix visibles en même temps
3. Une seule question affichée
4. Le bouton principal est toujours le plus visible
5. Test des 2 secondes : un nouvel utilisateur comprend immédiatement ce qu’il doit faire

## 8. Mouvement (Apple + 20 principes — version simple)

- Réponse instantanée au clic (0 ms d’attente visuelle)
- Feedback < 300 ms
- `:active` scale léger sur les boutons
- Pas d’animation linéaire qui s’arrête net
- Les animations secondaires (si ajoutées plus tard) restent interruptibles

## 9. Textes (Humanizer)

- Phrases courtes
- Tutoiement
- Comme un professeur qui parle à un enfant
- Interdit : « En tant qu’IA », « Il est important de noter », « Plongeons dans… »

Exemples validés :
- « Bravo ! C’est juste. »
- « Pas tout à fait. Regarde l’explication. »
- « Choisis ta classe pour voir tes exercices »
- « C’est parti ! »

## 10. Ce que l’on refuse explicitement

- Hero centré avec deux boutons identiques
- Trois cartes identiques côte à côte
- Dégradé violet
- Icônes génériques sans sens
- Trop de couleurs
- Textes longs et « corporates »
- Mode sombre en V1

## 11. Référence d’esprit (sans copier)

On s’inspire de la clarté de :
- les applications éducatives sobres (type « cahier numérique »)
- la hiérarchie visuelle d’Apple (gros titres, beaucoup d’air)
- la bienveillance d’un bon manuel scolaire camerounais / francophone

On n’utilise **jamais** le logo, le nom ou les textes d’une marque existante.

---

**Statut :** Direction validée pour la suite du projet.  
Tous les prochains écrans doivent respecter ce document.
