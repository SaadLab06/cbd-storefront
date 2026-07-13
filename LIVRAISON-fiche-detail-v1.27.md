# Livraison — cbdoo-fiche-detail v1.27.0

Zip à uploader : `cbdoo-fiche-detail.zip` (archive : `versions/cbdoo-fiche-detail-v1.27.0.zip`)
Fichier modifié : `templates/single-product-fiche-detail.php` (le fichier plugin principal ne change que le n° de version).

## Changements

1. **Date de livraison — plus jamais périmée (cache NitroPack).**
   La date « Commandez maintenant pour une livraison à partir du… » est désormais recalculée en
   JavaScript à chaque ouverture de page (NitroPack ne peut figer que le HTML, pas l'exécution du JS).
   Même règle que le PHP : avant 14h → J+1, sinon J+2 ; dimanche reporté au lundi ; ancrée sur l'heure
   de Paris. **Bilingue** : sur `/en` la date s'affiche en anglais, sinon en français (lue depuis
   `<html lang>` posé par Weglot ; repli fr-FR).

2. **Caractéristiques** : conteneur resserré (820 → 520 px) pour réduire l'espace au milieu.

3. **Légalité** : texte passé en 16 px / #2b2b2b / interligne 1.6 — identique au corps de texte de
   cbdoo.fr (mesuré sur weneed-tarmac).

4. **Produits similaires** : remplacé par le bloc natif du thème, **identique à la page produit
   standard** — titre centré + logo feuille, et **ajout au panier direct** depuis la carte (sélecteur
   de format + icône panier), sans ouvrir la fiche.

5. **Bouton « Ajouter au panier » (desktop)** : la barre d'achat basse apparaît dès que le bouton
   principal sort de l'écran (déjà corrigé côté code ; l'ancien build en prod affichait le retard).

## Étapes manuelles au déploiement (obligatoires)

1. **Remplacer, ne pas dupliquer.** Uploader le zip crée souvent une *2e copie* du plugin au lieu de
   remplacer → le correctif n'apparaît jamais. Supprimer toute copie existante de « CBDOO · Fiche
   produit détail », puis installer `cbdoo-fiche-detail.zip`. Vérifier qu'il n'y a qu'**une** entrée.
2. **Purger NitroPack** une fois (Dashboard NitroPack → Purge Cache), pour servir le nouveau HTML
   contenant l'attribut `data-fd-deliv-date`.
3. **Vérifier** en chargeant uniquement une fiche produit concernée, en cache-bust (`?x=random`).

## Vérifications déjà faites

- Diff vs v1.26.0 : 2 fichiers modifiés, 0 ajouté/supprimé — chaque hunk est intentionnel, aucun
  dégât collatéral ; fichier plugin principal inchangé hors version.
- `php -l` OK sur les 2 fichiers ; JS validé (`node --check`).
- Logique de date testée (14h, dimanche→lundi) et locales (fr/en + repli) : 10/10 cas OK.
- Rendu « Produits similaires » + ajout au panier prouvé identique sur la page standard live.
- Contenu du zip vérifié (les changements sont bien dans le zip, pas seulement dans les sources).
