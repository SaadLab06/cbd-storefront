# Fiche produit détail — v1.5.0

**Zip à installer :** `versions/cbdoo-fiche-detail-v1.5.0.zip` (copie aussi à la racine : `cbdoo-fiche-detail.zip`)
Extensions > Ajouter > Téléverser une extension > activer (remplace la version précédente).

## 5 retours corrigés

1. **Clic sur la note → défilement vers les avis.** La ligne d'étoiles + « X avis » sous le titre est maintenant un lien qui fait défiler en douceur jusqu'au bloc « Avis clients » en bas de page.

2. **Message bloquant « Confirmer le renvoi du formulaire ».** L'ajout au panier depuis la fiche détail utilise désormais le schéma *Post/Redirect/Get* : après l'ajout, WooCommerce redirige (GET) vers la fiche. Plus d'avertissement au rechargement / retour arrière.

3. **Mobile : l'étiquette (« NOUVEAU LOT -XX% ») s'affichait tout en haut de la page.** Le composant du thème est positionné en `absolute` ; sans conteneur de référence il « remontait ». Il est maintenant remis dans le flux, centré **au-dessus de l'image produit** (mobile + desktop).

4. **Logos transporteurs de tailles différentes.** Chaque logo (Chronopost / Colissimo / GLS) est placé dans une boîte de taille identique (72×30) avec `object-fit:contain` → rendu homogène malgré des fichiers de formats différents.

5. **Messages « produit ajouté au panier » qui s'affichaient sur une autre page (parfois en double).** Le template n'affichait pas les notices WooCommerce ; elles restaient en session et ressortaient sur la page suivante. Elles sont maintenant rendues (et purgées) sur la fiche elle-même.

## Notes techniques
- Corrections 2 & 5 partagent la même cause (ajout au panier POST sans redirection + notices non rendues). La redirection PRG est **limitée aux produits en fiche détail** (filtre `woocommerce_add_to_cart_redirect` conditionné à `fiche_detail_active` du produit ajouté) — aucun impact sur le reste du site, et respecte l'option « rediriger vers le panier » si elle est activée.
- **Testé de bout en bout sur une copie WordPress locale du site** (les 5 corrections vérifiées, pas seulement le code) : #1 le clic défile jusqu'aux avis ; #2 l'ajout au panier renvoie bien une redirection 302 (plus de renvoi de formulaire) ; #3 l'étiquette s'affiche au-dessus de l'image ; #4 logos homogènes ; #5 la notice s'affiche sur la fiche et ne fuit plus sur les autres pages.
- `php -l` OK sur les 2 fichiers ; zip byte-vérifié (17 contrôles).
