# Livraison — Fiche produit détail v1.6.0

Fichier à installer : `versions/cbdoo-fiche-detail-v1.6.0.zip`
(Extensions → Ajouter → Téléverser une extension → Activer. Écrase la v1.5.0, réversible.)

## Modifications de ce lot

1. **Texte de livraison** (bloc sous « Ajouter au panier »)
   - Avant : « Commande expédiée en 24h / Livrée sous 3 jours ouvrés »
   - Après : **« Livraison en 1 à 2 jours ouvrés / Expédiée le jour même si commande avant 14h00 »**

2. **Galerie produits (plusieurs images)**
   - Les images secondaires s'affichent maintenant en **miniatures sous l'image principale** (comme sur peanut-butter-runtz).
   - On change d'image en **glissant (swipe) ou en cliquant une miniature**. Les anciens **boutons « gauche / droite » ont été retirés**.

3. **Étiquette produit** (ex. « NOUVEAU LOT -40% »)
   - Désormais **centrée sur le haut de l'image** (au lieu d'être posée au-dessus), sur **mobile et desktop**.

4. **Tailles de police augmentées** (lisibilité / accessibilité)
   - Description courte, bloc livraison + réassurance, onglets (Caractéristiques / Description / Légalité), caractéristiques, produits similaires (« à partir de X €/g »), titres, note et nombre d'avis, bandeau CBD/THC…
   - Principe appliqué : **texte de lecture ≈ 16 px, texte secondaire ≥ 14 px, aucune étiquette lisible en dessous de 12 px** — la recommandation d'accessibilité usuelle pour un lectorat plus âgé ou malvoyant (évite d'avoir à zoomer). Augmentation d'environ +20 % sur les zones demandées, et un peu plus sur les textes les plus petits (10–11 px) qui étaient trop justes.

## Vérification
- `php -l` OK sur les 2 fichiers PHP.
- Rendu réel testé sur la copie locale WordPress (produit g13-haze), **mobile 390 px et desktop 1280 px** : captures dans `versions/v16-*.png`.
- Galerie testée avec plusieurs images (swipe + clic miniature fonctionnels, plus aucune flèche).

## Note
La galerie multi-images ne s'affiche que pour les produits qui ont **plusieurs images** (image principale + galerie WooCommerce). Un produit à une seule image reste inchangé.
