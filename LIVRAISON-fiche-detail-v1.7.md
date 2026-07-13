# Livraison — CBDOO Fiche produit détail v1.7.0

Plugin : `cbdoo-fiche-detail.zip` (racine du projet) / `versions/cbdoo-fiche-detail-v1.7.0.zip`

## Installation
Extensions → Ajouter → Téléverser une extension → `cbdoo-fiche-detail.zip` → Activer (écrase la v1.6.0).
Aucune configuration : s'active produit par produit via l'interrupteur ACF « Activer la nouvelle fiche détail ».

## Retours client traités (10)

1. **Doublon de prix** sous « Choisissez votre format » — le bloc prix injecté par le thème (`.single_variation`) est masqué ; le prix ne reste affiché que dans les cartes de format.
2. **Bouton « Ajouter au panier »** — utilise désormais la vraie icône panier du thème (le même SVG que l'en-tête), boutons principal + barre sticky mobile.
3. **Avis sous le titre** — repris au format Société des Avis Garantis : cocarde `guaranteed-reviews.com/.../cockade/fr.svg` + étoiles jaunes proportionnelles à la note + « X avis » cliquable.
4. **Bordures latérales desktop** — conteneur élargi de 1140 → 1320px (largeur du thème), suppression de l'espace latéral superflu.
5. **Sélection format desktop sur 2 lignes** — grille 3 colonnes, contenu de chaque carte réagencé sur 2 lignes (taille + prix/g à gauche, ancien prix + prix à droite) au lieu de 3.
6. **« 1 gramme » → « 1G »** — helper `cbdoo_fd_grams_short()` renvoie « 1G », « 4G »… pour toutes les variations.
7. **Prix au gramme « /gr » → « /g »**.
8. **Image produit qui suit le scroll (desktop)** — galerie en `position:sticky` fonctionnelle (`overflow-x:hidden` remplacé par `clip` sur le conteneur pour ne plus casser le sticky), plus de grand vide.
9. **Étiquette produit centrée à cheval sur le haut de l'image** — sortie du conteneur `overflow:hidden`, `top:-10px`, comme la fiche actuelle.
10. **Description longue** — enveloppée dans `.entry-content` pour reprendre la typographie/les espacements du thème.

## Vérification
- `php -l` OK sur les 2 fichiers PHP.
- 11 assertions de contenu passées.
- Rendu confirmé sur le mirror local (localhost:8080, produit g13-haze) — captures : `versions/v17-*.png`, desktop 1440px + mobile 390px, y compris scroll (sticky) et onglet Description.
