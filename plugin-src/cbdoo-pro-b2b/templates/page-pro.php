<?php
/**
 * Template de la page B2B « revendeur » (/b2b).
 * Utilise le header + footer du thème cbdoo. Tout le CSS est préfixé par
 * .cbdoo-b2b pour ne pas entrer en conflit avec le thème (et inversement).
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<link href="https://fonts.googleapis.com/css2?family=Open+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
/* ── Tokens alignés sur la charte cbdoo (tailwind.config.js du thème) ── */
.cbdoo-b2b{
  --green:#0f6157;        /* primary.DEFAULT / btn — teal-green de la marque */
  --green-dark:#0e4a3d;   /* primary.btn-hover */
  --accent:#589008;       /* primary-500 — vert olive pour les accents */
  --ink:#212529;          /* neutral-900 */
  --ink-soft:#495057;     /* neutral-700 */
  --bg:#FFFFFF;
  --bg-alt:#eef4e2;       /* teinte claire de bg-light #cee0b9 */
  --line:#dfe8d5;
  --star:#c6a270;         /* secondary gold de la marque */
  --radius:10px;
  --head:'Open Sans',sans-serif;
  --body:'Proxima Nova','Open Sans',system-ui,sans-serif;

  background:var(--bg);color:var(--ink);font-family:var(--body);font-size:16px;line-height:1.65;
}
.cbdoo-b2b *{margin:0;padding:0;box-sizing:border-box}
@media (prefers-reduced-motion:reduce){.cbdoo-b2b *{transition:none!important}}
.cbdoo-b2b .wrap{max-width:1140px;margin:0 auto;padding:0 22px}
.cbdoo-b2b h1,.cbdoo-b2b h2,.cbdoo-b2b h3{font-family:var(--head);line-height:1.2}
.cbdoo-b2b h2{font-size:clamp(22px,3vw,30px);font-weight:800;text-transform:uppercase;letter-spacing:.01em;text-align:center}
.cbdoo-b2b .sub-center{max-width:640px;margin:14px auto 0;text-align:center;color:var(--ink-soft)}
.cbdoo-b2b a{color:var(--green);text-decoration:none}
.cbdoo-b2b .btn{display:inline-flex;align-items:center;justify-content:center;gap:8px;font-family:var(--head);font-weight:700;font-size:14px;text-transform:uppercase;letter-spacing:.03em;padding:15px 28px;border-radius:var(--radius);cursor:pointer;border:2px solid var(--green);transition:background .15s,color .15s,transform .15s}
.cbdoo-b2b .btn-primary{background:var(--green);color:#fff}
.cbdoo-b2b .btn-primary:hover{background:var(--green-dark);border-color:var(--green-dark);transform:translateY(-1px)}
.cbdoo-b2b .btn-outline{background:#fff;color:var(--green)}
.cbdoo-b2b .btn-outline:hover{background:var(--bg-alt)}
.cbdoo-b2b .btn:focus-visible,.cbdoo-b2b a:focus-visible,.cbdoo-b2b summary:focus-visible{outline:3px solid var(--star);outline-offset:2px}
.cbdoo-b2b section{padding:64px 0}
.cbdoo-b2b section.alt{background:var(--bg-alt)}

/* ── Bandeau promo ── */
.cbdoo-b2b .topnote{background:var(--green-dark);color:#fff;text-align:center;font-weight:700;font-size:14px;padding:10px 16px}

/* ── Hero ── */
.cbdoo-b2b .hero{padding:70px 0 54px;text-align:center}
.cbdoo-b2b .hero .crown{font-family:var(--head);font-weight:700;font-size:13px;letter-spacing:.08em;text-transform:uppercase;color:var(--accent)}
.cbdoo-b2b .hero h1{font-size:clamp(30px,4.5vw,48px);font-weight:800;text-transform:uppercase;margin:16px auto 18px;max-width:20ch}
.cbdoo-b2b .hero h1 span{color:var(--accent)}
.cbdoo-b2b .hero p{max-width:62ch;margin:0 auto 30px;color:var(--ink-soft);font-size:17px}
.cbdoo-b2b .hero-ctas{display:flex;justify-content:center;flex-wrap:wrap;gap:14px;margin-bottom:44px}
.cbdoo-b2b .stats{display:grid;grid-template-columns:repeat(4,1fr);gap:14px;max-width:900px;margin:0 auto}
.cbdoo-b2b .stat{background:var(--bg-alt);border:1px solid var(--line);border-radius:var(--radius);padding:18px 12px}
.cbdoo-b2b .stat b{display:block;font-family:var(--head);font-weight:800;font-size:24px;color:var(--green-dark)}
.cbdoo-b2b .stat span{font-size:12.5px;color:var(--ink-soft)}
@media(max-width:760px){.cbdoo-b2b .stats{grid-template-columns:repeat(2,1fr)}}

/* ── Constat ── */
.cbdoo-b2b .constat{display:grid;grid-template-columns:1fr 1fr;gap:44px;align-items:center;background:#fff;border:1px solid var(--line);border-radius:16px;padding:44px}
.cbdoo-b2b .constat h2{text-align:left}
.cbdoo-b2b .constat p{margin-top:14px;color:var(--ink-soft)}
.cbdoo-b2b .constat p b{color:var(--ink)}
.cbdoo-b2b .constat .who{background:var(--bg-alt);border-radius:12px;padding:26px}
.cbdoo-b2b .constat .who .note{font-family:var(--head);font-weight:800;font-size:34px;color:var(--green)}
.cbdoo-b2b .constat .who .stars{color:var(--star);font-size:18px;letter-spacing:2px}
.cbdoo-b2b .constat .who p{font-size:14.5px;margin-top:12px}
@media(max-width:860px){.cbdoo-b2b .constat{grid-template-columns:1fr;padding:28px 22px}.cbdoo-b2b .constat h2{text-align:center}}

/* ── Règles ── */
.cbdoo-b2b .rules{display:grid;grid-template-columns:repeat(4,1fr);gap:16px;margin-top:40px}
.cbdoo-b2b .rule{background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:26px 20px;text-align:center}
.cbdoo-b2b .rule .ico{font-size:30px;display:block;margin-bottom:14px}
.cbdoo-b2b .rule h3{font-family:var(--head);font-size:15px;font-weight:800;text-transform:uppercase;margin-bottom:9px}
.cbdoo-b2b .rule p{font-size:14px;color:var(--ink-soft)}
@media(max-width:980px){.cbdoo-b2b .rules{grid-template-columns:repeat(2,1fr)}}
@media(max-width:560px){.cbdoo-b2b .rules{grid-template-columns:1fr}}

/* ── Naturel ── */
.cbdoo-b2b .nat{display:grid;grid-template-columns:repeat(3,1fr);gap:16px;margin-top:40px}
.cbdoo-b2b .nat-card{background:var(--bg-alt);border-radius:var(--radius);padding:28px 24px}
.cbdoo-b2b .nat-card h3{font-family:var(--head);font-size:15.5px;font-weight:800;text-transform:uppercase;margin-bottom:10px;color:var(--green-dark)}
.cbdoo-b2b .nat-card p{font-size:14.5px;color:var(--ink-soft)}
@media(max-width:860px){.cbdoo-b2b .nat{grid-template-columns:1fr}}
.cbdoo-b2b .tarifs{margin-top:26px;background:#fff;border:2px dashed var(--green);border-radius:var(--radius);padding:22px 26px;display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:16px}
.cbdoo-b2b .tarifs .paliers{display:flex;gap:10px;flex-wrap:wrap}
.cbdoo-b2b .tarifs .palier{font-family:var(--head);font-weight:700;font-size:14px;background:var(--bg-alt);border-radius:8px;padding:8px 14px}
.cbdoo-b2b .tarifs p{font-size:14px;color:var(--ink-soft)}

/* ── Échantillon ── */
.cbdoo-b2b .sample{display:grid;grid-template-columns:1fr 1fr;gap:44px;align-items:center}
.cbdoo-b2b .sample h2{text-align:left}
.cbdoo-b2b .sample>div>p{margin-top:14px;color:var(--ink-soft)}
.cbdoo-b2b .sample ol{list-style:none;display:grid;gap:14px}
.cbdoo-b2b .sample li{display:flex;gap:14px;background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:18px 20px;font-size:14.5px;align-items:flex-start}
.cbdoo-b2b .sample li b{font-family:var(--head);color:var(--green);font-size:15px}
@media(max-width:860px){.cbdoo-b2b .sample{grid-template-columns:1fr}.cbdoo-b2b .sample h2{text-align:center}}

/* ── Process ── */
.cbdoo-b2b .steps{display:grid;grid-template-columns:repeat(5,1fr);gap:14px;margin-top:40px;counter-reset:step}
.cbdoo-b2b .step{background:#fff;border:1px solid var(--line);border-radius:var(--radius);padding:22px 18px}
.cbdoo-b2b .step::before{counter-increment:step;content:counter(step);display:inline-flex;align-items:center;justify-content:center;width:30px;height:30px;border-radius:50%;background:var(--green);color:#fff;font-family:var(--head);font-weight:800;font-size:14px;margin-bottom:12px}
.cbdoo-b2b .step h3{font-family:var(--head);font-size:14.5px;font-weight:800;text-transform:uppercase;margin-bottom:7px}
.cbdoo-b2b .step p{font-size:13.5px;color:var(--ink-soft)}
@media(max-width:980px){.cbdoo-b2b .steps{grid-template-columns:repeat(2,1fr)}}
@media(max-width:560px){.cbdoo-b2b .steps{grid-template-columns:1fr}}
.cbdoo-b2b .avail{margin-top:26px;text-align:center;font-size:14.5px;color:var(--ink-soft)}
.cbdoo-b2b .avail b{color:var(--ink)}

/* ── Comparatif ── */
.cbdoo-b2b .cmp{margin-top:40px;background:#fff;border:1px solid var(--line);border-radius:var(--radius);overflow:hidden;overflow-x:auto}
.cbdoo-b2b .cmp table{width:100%;border-collapse:collapse;font-size:14.5px;min-width:620px}
.cbdoo-b2b .cmp th{font-family:var(--head);font-size:12.5px;letter-spacing:.05em;text-transform:uppercase;text-align:left;padding:16px 20px;border-bottom:2px solid var(--line)}
.cbdoo-b2b .cmp th.us{color:var(--green-dark)}
.cbdoo-b2b .cmp td{padding:14px 20px;border-bottom:1px solid var(--line);vertical-align:top}
.cbdoo-b2b .cmp tr:last-child td{border-bottom:none}
.cbdoo-b2b .cmp td.crit{font-weight:700;width:25%}
.cbdoo-b2b .cmp td.bad{color:var(--ink-soft)}
.cbdoo-b2b .cmp td.bad::before{content:"✗ ";color:#C0392B}
.cbdoo-b2b .cmp td.good{background:var(--bg-alt);font-weight:600}
.cbdoo-b2b .cmp td.good::before{content:"✓ ";color:var(--green)}

/* ── FAQ ── */
.cbdoo-b2b .faq{max-width:760px;margin:40px auto 0}
.cbdoo-b2b .faq details{background:#fff;border:1px solid var(--line);border-radius:var(--radius);margin-bottom:12px}
.cbdoo-b2b .faq summary{cursor:pointer;list-style:none;font-family:var(--head);font-weight:700;font-size:15px;padding:18px 22px;display:flex;justify-content:space-between;gap:16px}
.cbdoo-b2b .faq summary::-webkit-details-marker{display:none}
.cbdoo-b2b .faq summary::after{content:"+";color:var(--green);font-size:20px;font-weight:800}
.cbdoo-b2b .faq details[open] summary::after{content:"−"}
.cbdoo-b2b .faq .a{padding:0 22px 18px;font-size:14.5px;color:var(--ink-soft)}

/* ── Contact ── */
.cbdoo-b2b .contact-box{background:var(--green-dark);border-radius:16px;padding:56px 40px;text-align:center;color:#fff}
.cbdoo-b2b .contact-box h2{color:#fff}
.cbdoo-b2b .contact-box p{max-width:56ch;margin:14px auto 32px;color:#D8EAD9}
.cbdoo-b2b .contact-ctas{display:flex;justify-content:center;flex-wrap:wrap;gap:16px}
.cbdoo-b2b .contact-ctas .btn{border-color:#fff}
.cbdoo-b2b .btn-wa{background:#fff;color:var(--green-dark)}
.cbdoo-b2b .btn-wa:hover{background:var(--bg-alt)}
.cbdoo-b2b .btn-mail{background:transparent;color:#fff}
.cbdoo-b2b .btn-mail:hover{background:rgba(255,255,255,.12)}
.cbdoo-b2b .contact-box .direct{margin-top:26px;font-size:15px;color:#D8EAD9}
.cbdoo-b2b .contact-box .direct a{color:#fff;font-weight:700}
</style>

<div class="cbdoo-b2b">

  <div class="topnote">🌿 Échantillons offerts pour tester la qualité avant de commander · Réservé aux professionnels 🌿</div>

  <!-- ── HERO ── -->
  <div class="wrap hero">
    <span class="crown">👑 Le grossiste où le revendeur est roi</span>
    <h1>Des fleurs CBD <span>100 % naturelles</span>, au prix grossiste, chez vous en 24 h</h1>
    <p>On fournit ce qu'il manque dans votre catalogue : des fleurs sans néocannabinoïdes, analysées lot par lot, expédiées le jour même. Le produit que vous commandez est celui que vous recevez. Zéro mauvaise surprise.</p>
    <div class="hero-ctas">
      <a class="btn btn-primary" href="#contact">Demander la grille tarifaire</a>
      <a class="btn btn-outline" href="#echantillon">Échantillons offerts 🎁</a>
    </div>
    <div class="stats">
      <div class="stat"><b>100 000+</b><span>commandes expédiées en Europe</span></div>
      <div class="stat"><b>9,7/10</b><span>sur ~1900 avis vérifiés</span></div>
      <div class="stat"><b>2018</b><span>dans le CBD, sans interruption</span></div>
      <div class="stat"><b>24 h</b><span>livraison France métropolitaine</span></div>
    </div>
  </div>

  <!-- ── CONSTAT ── -->
  <section class="alt">
    <div class="wrap">
      <div class="constat">
        <div>
          <h2>Fini les mauvaises surprises à la réception 🤝</h2>
          <p>Après 8 ans dans le CBD, le constat est simple : la majorité des fournisseurs sont catastrophiques. Entre les délais flous, les lots qui ne correspondent pas aux photos et les analyses introuvables, difficile de ne pas s'arracher les cheveux.</p>
          <p>On vous propose d'être votre partenaire <b>humain</b>, pour les produits que vous n'arrivez pas à sourcer, ou que vous achetez trop cher.</p>
        </div>
        <div class="who">
          <span class="note">9,7/10</span>
          <div class="stars">★★★★★</div>
          <p>Derrière CBDOO Pro, il y a la boutique CBDOO : <b>plus de 100 000 commandes expédiées dans toute l'Europe</b> depuis 2018. On applique au B2B les règles qui marchent en B2C, tout simplement.</p>
        </div>
      </div>
    </div>
  </section>

  <!-- ── RÈGLES ── -->
  <section>
    <div class="wrap">
      <h2>Nos règles, non négociables 🤝</h2>
      <div class="rules">
        <div class="rule"><span class="ico">✅</span><h3>Le produit que vous commandez</h3><p>Ce que vous voyez, c'est ce que vous recevez. Même lot, même qualité, zéro substitution.</p></div>
        <div class="rule"><span class="ico">💶</span><h3>Remboursé si problème</h3><p>Pas satisfait, ou le moindre souci sur la commande ? Vous renvoyez, on rembourse. On n'est pas là pour arnaquer.</p></div>
        <div class="rule"><span class="ico">🚚</span><h3>Livraison 24 h France</h3><p>Commande validée avant 14 h, expédiée le jour même. Chronopost, GLS ou Colissimo, métropole.</p></div>
        <div class="rule"><span class="ico">📞</span><h3>Un vrai interlocuteur</h3><p>Vous parlez à quelqu'un qui connaît les produits. Pas de blabla commercial, un avis honnête sur ce que vous achetez.</p></div>
      </div>
    </div>
  </section>

  <!-- ── 100 % NATUREL ── -->
  <section id="naturel" class="alt">
    <div class="wrap">
      <h2>Fleurs naturelles, zéro néocannabinoïde 🌿</h2>
      <p class="sub-center">Notre spécialité : des fleurs de chanvre 100 % naturelles, THC ≤ 0,3 %. Rien d'autre.</p>
      <div class="nat">
        <div class="nat-card"><h3>Zéro risque légal pour votre boutique</h3><p>Pendant que les produits de synthèse se font retirer des rayons, vous vendez des fleurs de chanvre conformes. Vous dormez tranquille.</p></div>
        <div class="nat-card"><h3>Analyses jointes à chaque lot</h3><p>Certificat d'analyse d'un laboratoire indépendant dans le carton et par mail, à chaque commande.</p></div>
        <div class="nat-card"><h3>Un stock plus large que le catalogue</h3><p>Ce qui est affiché n'est qu'une partie de ce qu'on a. Une variété précise, un profil particulier, un budget à tenir ? Dites-nous, on a probablement ce qu'il vous faut.</p></div>
      </div>
      <div class="tarifs">
        <div>
          <strong style="font-family:var(--head);text-transform:uppercase;font-size:14px">Tarifs dégressifs 📉</strong>
          <p>Plus vous prenez, moins le gramme vous coûte. Panachage possible entre variétés. Grille complète envoyée sur demande. Plus d'1 kg ? On en parle directement.</p>
        </div>
        <div class="paliers">
          <span class="palier">100 g</span><span class="palier">250 g</span><span class="palier">500 g</span><span class="palier">1 kg</span>
        </div>
      </div>
    </div>
  </section>

  <!-- ── ÉCHANTILLON ── -->
  <section id="echantillon">
    <div class="wrap sample">
      <div>
        <h2>Échantillons offerts, testez avant de commander 🎁</h2>
        <p>On échange sur vos besoins, puis on vous envoie les échantillons adaptés à ce que vous vendez. Vous jugez la qualité par vous-même. Pas de blabla, le produit parle.</p>
      </div>
      <ol>
        <li><b>1.</b><span>Vous nous contactez et on échange sur vos besoins : ce que vous vendez, ce qui vous manque, ce que vous cherchez.</span></li>
        <li><b>2.</b><span>On sélectionne les variétés adaptées et on vous envoie les échantillons.</span></li>
        <li><b>3.</b><span>Vous jugez en main. Si ça vous va, on passe commande.</span></li>
      </ol>
    </div>
  </section>

  <!-- ── PROCESS ── -->
  <section id="process" class="alt">
    <div class="wrap">
      <h2>Comment on bosse ⚙️</h2>
      <p class="sub-center">Les règles sont claires, du devis à la réception.</p>
      <div class="steps">
        <div class="step"><h3>Commande</h3><p>Vous validez par mail ou WhatsApp. On vous envoie le pro forma.</p></div>
        <div class="step"><h3>Paiement</h3><p>Première commande : on prépare dès réception de la preuve de virement.</p></div>
        <div class="step"><h3>Expédition</h3><p>Paiement reçu avant 14 h = expédié dans la journée. Photo du colis avant départ.</p></div>
        <div class="step"><h3>Livraison 24 h</h3><p>Colis chez vous le lendemain. SMS du livreur, et on confirme de notre côté.</p></div>
        <div class="step"><h3>Réception</h3><p>Exactement ce que vous avez commandé. Analyses jointes dans le carton.</p></div>
      </div>
      <p class="avail">On reste joignables <b>7 j/7</b>. Une question, un souci ? On répond. Pas de répondeur, pas de « je vais demander à mon chef ».</p>
    </div>
  </section>

  <!-- ── COMPARATIF ── -->
  <section>
    <div class="wrap">
      <h2>Ce qui nous sépare des autres 🔥</h2>
      <div class="cmp">
        <table>
          <tr><th>Le critère</th><th>Fournisseur lambda</th><th class="us">CBDOO Pro</th></tr>
          <tr><td class="crit">Conformité du produit</td><td class="bad">Aléatoire</td><td class="good">Exactement ce que vous commandez</td></tr>
          <tr><td class="crit">Analyses</td><td class="bad">Absentes</td><td class="good">Jointes au carton + par mail</td></tr>
          <tr><td class="crit">Délais de livraison</td><td class="bad">Flous, jamais de date ferme</td><td class="good">24 h chrono, date ferme</td></tr>
          <tr><td class="crit">Interlocuteur</td><td class="bad">Ne connaît pas le produit</td><td class="good">Un vrai connaisseur, dispo 7 j/7</td></tr>
          <tr><td class="crit">En cas de souci</td><td class="bad">SAV inexistant</td><td class="good">On reprend, on rembourse</td></tr>
          <tr><td class="crit">Vision</td><td class="bad">Court terme</td><td class="good">Long terme</td></tr>
        </table>
      </div>
    </div>
  </section>

  <!-- ── FAQ ── -->
  <section id="faq" class="alt">
    <div class="wrap">
      <h2>FAQ ❓</h2>
      <div class="faq">
        <details><summary>Quel est le minimum de commande ?</summary><p class="a">Il n'y a pas de minimum de commande. Les tarifs dégressifs démarrent à 100 g.</p></details>
        <details><summary>Faut-il un SIRET ?</summary><p class="a">Oui. Cette activité est réservée aux professionnels.</p></details>
        <details><summary>Quels moyens de paiement ?</summary><p class="a">Carte bancaire ou virement. Première commande préparée dès réception de la preuve de virement.</p></details>
        <details><summary>Et si je change d'avis ?</summary><p class="a">Vous renvoyez la commande, on vous rembourse. Simple.</p></details>
        <details><summary>Livrez-vous hors de France ?</summary><p class="a">Oui, on expédie déjà dans toute l'Europe en B2C. Pour le B2B hors France, contactez-nous : on valide ensemble les conditions selon votre pays.</p></details>
      </div>
    </div>
  </section>

  <!-- ── CONTACT ── -->
  <section id="contact">
    <div class="wrap">
      <div class="contact-box">
        <h2>Devenez revendeur 🤝</h2>
        <p>Écrivez-nous, on revient vers vous sous 24 h ouvrées avec la grille tarifaire complète et une proposition d'échantillons. Votre contact ? Un amateur de weed, pas un commercial qui ne s'y connaît pas. On parle qualité, terpènes et logistique, entre pros.</p>
        <div class="contact-ctas">
          <a class="btn btn-wa" href="https://wa.me/33648091511">💬 Écrire sur WhatsApp</a>
          <a class="btn btn-mail" href="mailto:pro@cbdoo.fr">✉️ pro@cbdoo.fr</a>
        </div>
        <p class="direct">Ou directement : <a href="tel:+33648091511">06 48 09 15 11</a> · 7 j/7</p>
      </div>
    </div>
  </section>

</div>
<?php
get_footer();
