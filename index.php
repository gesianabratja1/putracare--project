<?php

declare(strict_types=1);

session_start();
require __DIR__ . '/db.php';

$defaultServices = [
    ['icon' => '💉', 'title' => 'Vaksinime dhe antiparazitarë', 'description' => 'Kalendare vaksinimi për qen, mace, lepuj, zogj dhe kafshë ekzotike.'],
    ['icon' => '🩺', 'title' => 'Vizita dhe diagnoza', 'description' => 'Kontrolle rutinë, analiza, ekografi bazë dhe këshilla për çdo moshë.'],
    ['icon' => '🦷', 'title' => 'Kujdes dentar', 'description' => 'Pastrime dentare, trajtim i aromës së keqe dhe kontroll i mishrave të dhëmbëve.'],
    ['icon' => '🏥', 'title' => 'Kirurgji dhe sterilizime', 'description' => 'Ndërhyrje të planifikuara me monitorim dhe udhëzime rikuperimi.'],
    ['icon' => '🛒', 'title' => 'Pet shop dhe farmaci', 'description' => 'Ushqime, vitamina, produkte higjiene dhe barna të rekomanduara nga veterineri.'],
    ['icon' => '🚑', 'title' => 'Urgjenca', 'description' => 'Ndihmë për helmime, plagë, temperaturë, vështirësi në frymëmarrje dhe dhimbje akute.'],
];

$defaultTips = [
    ['title' => 'Hidratimi', 'message' => 'Uji i freskët duhet ndërruar çdo ditë, sidomos gjatë verës.'],
    ['title' => 'Ushqimi', 'message' => 'Përdor ushqim sipas llojit, moshës dhe peshës; shmang ushqimet e kripura ose të ëmbla.'],
    ['title' => 'Parandalimi', 'message' => 'Vaksinat, antiparazitarët dhe kontrollet vjetore ulin rrezikun e sëmundjeve.'],
    ['title' => 'Emergjenca', 'message' => 'Në helmim, gjakderdhje, frymëmarrje të vështirë ose konvulsione telefono menjëherë klinikën.'],
];

$defaultShopProducts = [
    ['id' => 0, 'name' => 'Antiparazitar për qen', 'category' => 'Farmaci', 'stock_quantity' => 0, 'price' => '1200.00', 'expiry_date' => null],
    ['id' => 0, 'name' => 'Ushqim premium mace 2kg', 'category' => 'Ushqim', 'stock_quantity' => 0, 'price' => '1800.00', 'expiry_date' => null],
    ['id' => 0, 'name' => 'Shampo delikate për kafshë', 'category' => 'Higjienë', 'stock_quantity' => 0, 'price' => '900.00', 'expiry_date' => null],
    ['id' => 0, 'name' => 'Lodër për qen me litar', 'category' => 'Aksesorë', 'stock_quantity' => 0, 'price' => '650.00', 'expiry_date' => null],
];

$defaultAnimals = [
    ['icon' => '🐶', 'animal_type' => 'Qen', 'summary' => 'Kanë nevojë për vaksinim, shëtitje, socializim dhe kontroll dentar.', 'diet' => 'Ushqim i balancuar për qen; mos jep çokollatë, rrush, qepë ose kocka të rrezikshme.', 'common_issues' => 'Parazitë, alergji, otit, probleme dentare, obezitet.', 'when_to_call' => 'Telefononi kur ka të vjella të shpeshta, gjak, kollë të rëndë, apo lodhje të papritur.', 'sort_order' => 10],
    ['icon' => '🐱', 'animal_type' => 'Mace', 'summary' => 'Kanë nevojë për vaksina, kuti rëre të pastër dhe kontroll të traktit urinar.', 'diet' => 'Ushqim për mace me proteinë cilësore dhe ujë të freskët.', 'common_issues' => 'Gurë urinarë, parazitë, probleme dentare, stres.', 'when_to_call' => 'Nëse macja nuk urinon, nuk ha, fshihet gjatë ose ka vështirësi në frymëmarrje.', 'sort_order' => 20],
    ['icon' => '🐰', 'animal_type' => 'Lepuj', 'summary' => 'Dhëmbët rriten vazhdimisht, prandaj kanë nevojë për sanë dhe kontroll dentar.', 'diet' => 'Sanë cilësore, perime të sigurta dhe pak pellet.', 'common_issues' => 'Probleme dentare, fryrje barku, parazitë.', 'when_to_call' => 'Nëse nuk ha për disa orë, ka bark të fryrë ose është shumë i plogësht.', 'sort_order' => 30],
    ['icon' => '🐦', 'animal_type' => 'Zogj', 'summary' => 'Kërkojnë kafaz të pastër, dietë të larmishme dhe temperaturë të qëndrueshme.', 'diet' => 'Fara të kontrolluara, fruta/perime të sigurta dhe suplemente sipas këshillës.', 'common_issues' => 'Probleme frymëmarrjeje, pupla të dëmtuara, mungesë vitaminash.', 'when_to_call' => 'Nëse rri në fund të kafazit, fryhet, nuk këndon ose merr frymë me vështirësi.', 'sort_order' => 40],
    ['icon' => '🐹', 'animal_type' => 'Hamsterë dhe brejtës', 'summary' => 'Janë të vegjël, por kërkojnë higjienë, ushqim të saktë dhe lodra për dhëmbët.', 'diet' => 'Përzierje për brejtës, perime të sigurta dhe ujë në shishe.', 'common_issues' => 'Diarre, probleme dentare, plagë nga kafazi.', 'when_to_call' => 'Kur nuk lëviz, nuk ha, ka diarre ose frymëmarrje të shpejtë.', 'sort_order' => 50],
    ['icon' => '🐢', 'animal_type' => 'Breshka dhe reptilë', 'summary' => 'Kanë nevojë për temperaturë, dritë UVB dhe dietë sipas species.', 'diet' => 'Ushqim specifik për breshka/reptilë; kalcium sipas rekomandimit.', 'common_issues' => 'Mungesë kalciumi, probleme me guaskën, infeksione.', 'when_to_call' => 'Nëse nuk ha, ka sy të mbyllur, guaskë të butë ose plagë.', 'sort_order' => 60],
    ['icon' => '🐠', 'animal_type' => 'Peshq', 'summary' => 'Cilësia e ujit është faktori kryesor për shëndetin e peshqve.', 'diet' => 'Ushqim sipas llojit dhe sasi e vogël që konsumohet shpejt.', 'common_issues' => 'Ujë i ndotur, parazitë, stres, njolla në trup.', 'when_to_call' => 'Kur peshqit dalin në sipërfaqe shpesh, kanë njolla ose notojnë çuditshëm.', 'sort_order' => 70],
    ['icon' => '🐴', 'animal_type' => 'Kuaj dhe kafshë ferme', 'summary' => 'Kërkojnë kontroll të rregullt, vaksina, kujdes për thundrat dhe dietë të kontrolluar.', 'diet' => 'Sanë, drithëra sipas peshës dhe ujë i bollshëm.', 'common_issues' => 'Kolikë, probleme thundrash, parazitë, plagë.', 'when_to_call' => 'Në dhimbje barku, çalim, temperaturë ose mungesë oreksi.', 'sort_order' => 80],
];


$defaultConcerns = [
    [
        'icon' => '🤮',
        'title' => 'Të vjella ose diarre',
        'keywords' => 'te vjella vjell diarre bark qen mace ushqim helmim',
        'answer' => 'Hiq ushqimin e rëndë për pak kohë, ofro ujë shpesh dhe mbaj shënim sa herë përsëritet. Nëse ka gjak, dobësi, temperaturë, këlysh/kotele ose zgjat më shumë se 24 orë, telefono veterinerin.',
        'urgency' => 'Urgjente nëse ka gjak, dehidratim ose kafsha nuk ngrihet.',
    ],
    [
        'icon' => '😴',
        'title' => 'Nuk ha, është e plogësht',
        'keywords' => 'nuk ha oreks plogesht lodhur fle shume dobesi',
        'answer' => 'Kontrollo nëse pi ujë, nëse ka temperaturë, dhimbje, të vjella ose ndryshim në jashtëqitje. Mos e detyro të hajë me forcë; kërko kontroll nëse refuzon ushqimin gjatë gjithë ditës.',
        'urgency' => 'Urgjente për mace që nuk hanë, kafshë të vogla ose plogështi të papritur.',
    ],
    [
        'icon' => '🩸',
        'title' => 'Plagë, gjakderdhje ose kafshim',
        'keywords' => 'plage gjak gjakderdhje kafshim aksident prerje',
        'answer' => 'Mbulo zonën me garzë të pastër dhe ushtro presion të lehtë. Mos vendos alkool apo barna njerëzish pa këshillë veterinare. Kafshimet mund të infektohen shpejt.',
        'urgency' => 'Telefono menjëherë nëse gjakderdhja nuk ndalet ose plaga është e thellë.',
    ],
    [
        'icon' => '🌬️',
        'title' => 'Vështirësi në frymëmarrje',
        'keywords' => 'frymemarrje kollitje mbytje gulcim hunde zhurme',
        'answer' => 'Mbaje kafshën në vend të qetë, mos e streso dhe mos i jep ushqim/ujë me forcë. Frymëmarrja e vështirë nuk duhet pritur të kalojë vetë.',
        'urgency' => 'Emergjencë: telefono klinikën menjëherë.',
    ],
    [
        'icon' => '🐾',
        'title' => 'Çalim ose dhimbje kur ecën',
        'keywords' => 'calim çalim kemba dhimbje ecen aksident thyerje',
        'answer' => 'Kufizo lëvizjen, mos e detyro të vrapojë dhe kontrollo putrat për gjemba, plagë ose ënjtje. Mos përdor qetësues për njerëz.',
        'urgency' => 'Kërko kontroll nëse nuk e vendos këmbën në tokë, ka ënjtje ose dhimbje të fortë.',
    ],
    [
        'icon' => '👂',
        'title' => 'Kruajtje, veshë ose lëkurë e irrituar',
        'keywords' => 'kruajtje lekure vesh veshe alergji parazite pleshta skuqje',
        'answer' => 'Kontrollo për pleshta, skuqje, erë të keqe në vesh ose plagë nga kruajtja. Mos fut pambuk thellë në vesh dhe mos vendos pika pa diagnozë.',
        'urgency' => 'Rezervo vizitë nëse kruajtja është e fortë, ka qelb, erë të rëndë ose plagë.',
    ],
    [
        'icon' => '💧',
        'title' => 'Urinim i shpeshtë ose nuk urinon',
        'keywords' => 'urine urinim nuk urinon gjak ne urine mace qen rera',
        'answer' => 'Shiko sa shpesh urinon, nëse ka gjak, dhimbje ose qëndron gjatë pa rezultat. Te macet, bllokimi urinar mund të jetë shumë i rrezikshëm.',
        'urgency' => 'Emergjencë nëse mundohet të urinojë por nuk del urinë.',
    ],
    [
        'icon' => '💉',
        'title' => 'Vaksina, antiparazitarë dhe parandalim',
        'keywords' => 'vaksina vaksinim antiparazitar parandalim pasaporte qen mace',
        'answer' => 'Kalendari varet nga mosha, lloji i kafshës dhe historiku. Sill pasaportën ose çdo dokument të mëparshëm që veterineri të vendosë vaksinën/antiparazitarin e duhur.',
        'urgency' => 'Nuk është zakonisht emergjencë, por duhet planifikuar në kohë.',
    ],
];

$defaultReviews = [
    ['customer_name' => 'Elona H.', 'rating' => 5, 'review_text' => 'Staf shumë i kujdesshëm dhe komunikim i qartë për vizitën e qenushit tim.', 'created_at' => '2026-05-01 10:30:00'],
    ['customer_name' => 'Ardit K.', 'rating' => 5, 'review_text' => 'Rezervimi ishte i thjeshtë dhe porosia nga pet shop-i u konfirmua shpejt.', 'created_at' => '2026-05-04 15:20:00'],
    ['customer_name' => 'Megi D.', 'rating' => 4, 'review_text' => 'Mora përgjigje të dobishme për macen dhe stafi ishte shumë korrekt.', 'created_at' => '2026-05-09 09:10:00'],
];

$services = fetchRows('services', $defaultServices);
$tips = fetchRows('tips', $defaultTips);
$animals = fetchRows('animal_guides', $defaultAnimals);
$shopProducts = fetchRows('products', $defaultShopProducts, 'name ASC', 12);
$recentQuestions = fetchRows('questions', [], 'created_at DESC', 5);
$reviews = fetchRows('reviews', $defaultReviews, 'created_at DESC', 6);
$latestReview = $_SESSION['latest_review'] ?? null;
unset($_SESSION['latest_review']);

if (is_array($latestReview)) {
    $alreadyShown = false;

    foreach ($reviews as $review) {
        if (
            ($review['customer_name'] ?? '') === ($latestReview['customer_name'] ?? '')
            && (int) ($review['rating'] ?? 0) === (int) ($latestReview['rating'] ?? 0)
            && ($review['review_text'] ?? '') === ($latestReview['review_text'] ?? '')
        ) {
            $alreadyShown = true;
            break;
        }
    }

    if (!$alreadyShown) {
        array_unshift($reviews, $latestReview);
        $reviews = array_slice($reviews, 0, 6);
    }
}
$staffUsers = fetchRows('users', [], 'full_name ASC');
$veterinarians = array_values(array_filter($staffUsers, static fn (array $staff): bool => ($staff['role'] ?? '') === 'veteriner'));
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);
?>
<!DOCTYPE html>
<html lang="sq">
  <head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <meta name="description" content="PutraCare është klinikë veterinare , sistem informimi dhe pet shop ne Durrës për qen, mace, lepuj, zogj, reptilë, peshq, brejtës dhe kafshë ferme." />
    <title>PutraCare | Klinikë Veterinare dhe Kujdes për Kafshët</title>
    <link rel="stylesheet" href="styles.css" />
  </head>
  <body>
    <header class="site-header">
      <nav class="nav" aria-label="Navigimi kryesor">
        <a class="logo" href="#hero" aria-label="PutraCare faqja kryesore"><span class="logo__icon" aria-hidden="true">🐾</span>PutraCare</a>
        <button class="nav__toggle" type="button" aria-expanded="false" aria-controls="nav-menu">Menu</button>
        <ul class="nav__menu" id="nav-menu">
          <li><a href="#sherbimet">Shërbimet</a></li>
          <li><a href="#kafshet">Kafshët</a></li>
          <li><a href="#shqetesime">Shqetësime</a></li>
          <li><a href="#petshop">Pet shop</a></li>
          <li><a href="#pyetje">Pyetje</a></li>
          <li><a href="#kontakt">Kontakt</a></li>
          <li><a href="#faq">FAQ</a></li>
           <li><a href="#reviews">Review</a></li>
        </ul>
      </nav>
    </header>

    <main>
      <section class="hero" id="hero">
        <div class="hero__content">
          <p class="eyebrow">Klinikë + qendër informimi</p>
          <h1>Kujdes veterinar  për çdo lloj kafshe</h1>
          <p>Shërbime veterinare, këshilla për kujdesin e përditshëm dhe informacion për shëndetin e kafshëve shtëpiake dhe ferme.</p>  
          <div class="hero__actions">
            <a class="button button--primary" href="#kontakt">Rezervo vizitë</a>
            <a class="button button--secondary" href="#pyetje">Bëj një pyetje</a>
            <a class="button button--secondary" href="#petshop">Bli produkt</a>
          </div>
        </div>
        <div class="hero__card" aria-label="Informacion urgjence">
          <span class="hero__emoji" aria-hidden="true">🚑</span>
          <h2>Urgjencë 24/7</h2>
          <p>Helmim, gjakderdhje, frymëmarrje e vështirë, konvulsione ose dhimbje të forta kërkojnë telefonatë të menjëhershme.</p>
          <a href="tel:+355694868933">+355 69 486 8933</a>
        </div>
      </section>

      <section class="section" id="sherbimet">
        <div class="section__heading">
          <p class="eyebrow">Çfarë ofrojmë</p>
          <h2>Shërbime për klinikë dhe pet shop</h2>
          <p>Shërbimet janë të ndërtuara për vizita rutinë, urgjenca, parandalim, mjekim dhe produkte.</p>
        </div>
        <div class="services-grid services-grid--wide">
          <?php foreach ($services as $service): ?>
            <article class="service-card">
              <span aria-hidden="true"><?= e($service['icon']) ?></span>
              <h3><?= e($service['title']) ?></h3>
              <p><?= e($service['description']) ?></p>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="section" id="kafshet">
        <div class="section__heading">
          <p class="eyebrow">Biblioteka e kafshëve</p>
          <h2>Informacione bazë për llojet kryesore të kafshëve</h2>
          <p>Kërko sipas llojit të kafshës dhe lexo ushqimin, problemet e zakonshme dhe kur duhet kontaktuar veterineri.</p>
        </div>
        <label class="search-box">
          Kërko kafshë
          <input type="search" id="animal-search" placeholder="p.sh. qen, mace, zog, reptil, peshk" />
        </label>
        <div class="animal-grid" id="animal-grid">
          <?php foreach ($animals as $animal): ?>
            <article class="animal-card" data-animal-card data-keywords="<?= e(strtolower($animal['animal_type'] . ' ' . $animal['summary'] . ' ' . $animal['common_issues'])) ?>">
              <span class="animal-card__icon" aria-hidden="true"><?= e($animal['icon']) ?></span>
              <h3><?= e($animal['animal_type']) ?></h3>
              <p><?= e($animal['summary']) ?></p>
              <dl>
                <dt>Ushqimi</dt><dd><?= e($animal['diet']) ?></dd>
                <dt>Probleme të zakonshme</dt><dd><?= e($animal['common_issues']) ?></dd>
                <dt>Kur të telefonosh</dt><dd><?= e($animal['when_to_call']) ?></dd>
              </dl>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="section tips" id="keshilla">
        <div class="section__heading">
          <p class="eyebrow">Këshilla të shpejta</p>
          <h2>Si ta mbash kafshën të shëndetshme</h2>
        </div>
        <div class="tips__list">
          <?php foreach ($tips as $index => $tip): ?>
            <button class="tip<?= $index === 0 ? ' is-active' : '' ?>" type="button" data-tip="<?= e($tip['message']) ?>"><?= e($tip['title']) ?></button>
          <?php endforeach; ?>
        </div>
        <p class="tips__message" id="tip-message" aria-live="polite"><?= e($tips[0]['message'] ?? 'Zgjidh një këshillë për më shumë informacion.') ?></p>
      </section>


      <section class="section" id="shqetesime">
        <div class="section__heading">
          <p class="eyebrow">Kontrollo shqetësimin</p>
          <h2>Shkruaj simptomën dhe lexo përgjigjen orientuese</h2>
          <p>Kjo pjesë nuk zëvendëson vizitën veterinare. Ajo i ndihmon përdoruesit të kuptojnë hapat e parë dhe kur duhet telefonuar menjëherë klinika.</p>
        </div>
        <label class="search-box">
          Shkruaj shqetësimin e kafshës
          <input type="search" id="concern-search" placeholder="p.sh. të vjella, nuk ha, çalim, kruajtje, vaksina" />
        </label>
        <p class="search-hint" id="concern-empty" hidden>Nuk u gjet përgjigje për këtë shqetësim. Përshkruaje te forma “Pyet veterinerin” ose telefono klinikën nëse është urgjencë.</p>
        <div class="concern-grid">
          <?php foreach ($defaultConcerns as $concern): ?>
            <article class="concern-card" data-concern-card data-keywords="<?= e(strtolower($concern['title'] . ' ' . $concern['keywords'] . ' ' . $concern['answer'])) ?>">
              <span class="concern-card__icon" aria-hidden="true"><?= e($concern['icon']) ?></span>
              <h3><?= e($concern['title']) ?></h3>
              <p><?= e($concern['answer']) ?></p>
              <strong><?= e($concern['urgency']) ?></strong>
            </article>
          <?php endforeach; ?>
        </div>
      </section>


      <section class="section" id="petshop">
        <div class="section__heading">
          <p class="eyebrow">Pet shop online</p>
          <h2>Bli produkte për kafshën nga webfaqja</h2>
          <p>Zgjidh produktin, shkruaj të dhënat dhe porosia ruhet për pet shop-in. Stafi e konfirmon porosinë dhe përditëson stokun.</p>
        </div>
        <?php if ($flash): ?>
          <p class="form-status form-status--<?= e($flash['type']) ?>"><?= e($flash['message']) ?></p>
        <?php endif; ?>
        <div class="shop-grid">
          <?php foreach ($shopProducts as $product): ?>
            <?php $productId = (int) ($product['id'] ?? 0); $stock = (int) ($product['stock_quantity'] ?? 0); ?>
            <article class="shop-card">
              <div class="shop-card__top">
                <span class="shop-card__icon" aria-hidden="true">🛒</span>
                <span class="shop-card__category"><?= e($product['category'] ?? 'Produkt') ?></span>
              </div>
              <h3><?= e($product['name']) ?></h3>
              <p class="shop-card__price"><?= number_format((float) ($product['price'] ?? 0), 0) ?> Lek</p>
              <p class="shop-card__meta">Stok: <?= $stock > 0 ? $stock : 'kontakto klinikën' ?><?= !empty($product['expiry_date']) ? ' · Skadon: ' . e($product['expiry_date']) : '' ?></p>
              <?php if ($productId > 0 && $stock > 0): ?>
                <form class="shop-order-form" action="save_product_order.php" method="post" data-payment-form>
                  <input type="hidden" name="product_id" value="<?= $productId ?>" />
                  <label>Emri<input name="customer_name" maxlength="120" placeholder="Emri yt" required /></label>
                  <label>Telefon/WhatsApp<input name="contact" maxlength="150" placeholder="+355 69 ..." required /></label>
                  <label>Adresa e dorëzimit<textarea name="delivery_address" rows="2" maxlength="255" placeholder="Rruga, qyteti, pallati/apartamenti" required></textarea></label>
                  <label>Mënyra e pagesës
                    <select name="payment_method" data-payment-method required>
                      <option value="cash_on_delivery">Cash on delivery</option>
                      <option value="credit_card">Credit card</option>
                    </select>
                  </label>
                  <div class="card-payment-fields" data-card-fields hidden>
                    <p>Vendos të dhënat e kartës. Për siguri, sistemi ruan vetëm 4 shifrat e fundit; CVV nuk ruhet.</p>
                    <label>Numri i kartës<input name="card_number" inputmode="numeric" autocomplete="cc-number" placeholder="1234 5678 9012 3456" /></label>
                    <label>Emri dhe mbiemri në kartë<input name="cardholder_name" maxlength="120" autocomplete="cc-name" placeholder="Emër Mbiemër" /></label>
                    <div class="card-payment-fields__row">
                      <label>Muaji<input name="card_expiry_month" type="number" min="1" max="12" autocomplete="cc-exp-month" placeholder="MM" /></label>
                      <label>Viti<input name="card_expiry_year" type="number" min="2026" max="2100" autocomplete="cc-exp-year" placeholder="YYYY" /></label>
                      <label>CVV<input name="card_cvv" inputmode="numeric" maxlength="3" autocomplete="cc-csc" placeholder="123" /></label>
                    </div>
                  </div>
                  <label>Lloji i kafshës<input name="pet_type" maxlength="120" placeholder="Qen, mace..." /></label>
                  <label>Sasia<input name="quantity" type="number" min="1" max="<?= $stock ?>" value="1" required /></label>
                  <label>Shënime<textarea name="notes" rows="2" maxlength="500" placeholder="Ngjyra, madhësia, dorëzimi..."></textarea></label>
                  <button class="button button--primary" type="submit">Porosit produktin</button>
                </form>
              <?php else: ?>
                <p class="shop-card__notice">Për blerje online duhet të jetë ndezur MySQL dhe produkti të ketë stok.</p>
              <?php endif; ?>
            </article>
          <?php endforeach; ?>
        </div>
      </section>

      <section class="section split" id="pyetje">
        <div>
          <p class="eyebrow">Pyet veterinerin</p>
          <h2>Shkruaj një pyetje dhe merr orientim</h2>
          <p>Ky informacion ruhet dhe i shfaqet personave përgjegjës për oraret e takimeve. Për urgjenca, telefono klinikën direkt.</p>
           <?php if ($flash): ?>
            <p class="form-status form-status--<?= e($flash['type']) ?>"><?= e($flash['message']) ?></p>
          <?php endif; ?>
          <form class="contact-form" action="save_question.php" method="post">
            <label>Emri<input name="name" required placeholder="Emri yt" /></label>
            <label>Email/telefon<input name="email" placeholder="Kontakt opsional" /></label>
            <label>Lloji i kafshës<input name="animal_type" required placeholder="p.sh. Qen, Mace, Lepur" /></label>
            <label>Pyetja<textarea name="question" required rows="5" placeholder="Shkruaj simptomat, moshën, ushqimin ose shqetësimin"></textarea></label>
            <button class="button button--primary" type="submit">Dërgo pyetjen</button>
          </form>
        </div>
        <aside class="info-panel">
          <h3>Pyetje të fundit</h3>
          <?php if ($recentQuestions === []): ?>
            <p>Nuk ka pyetje të ruajtura ende.</p>
          <?php else: ?>
            <ul class="mini-list">
              <?php foreach ($recentQuestions as $question): ?>
                <li><strong><?= e($question['animal_type']) ?>:</strong> <?= e($question['question']) ?></li>
              <?php endforeach; ?>
            </ul>
          <?php endif; ?>
        </aside>
      </section>

      <section class="section" id="faq">
        <div class="section__heading">
          <p class="eyebrow">FAQ dhe kërkim</p>
          <h2>Pyetje të shpeshta</h2>
          <p>Kërko shpejt informacione bazë për rezervime, urgjenca, vaksina dhe dokumente.</p>
        </div>
        <label class="search-box">
          Kërko në FAQ
          <input type="search" id="faq-search" placeholder="p.sh. vaksina, urgjencë, pagesa" />
        </label>
        <div class="faq-grid">
          <article class="faq-card" data-faq-card data-keywords="rezervim telefon whatsapp vizite">
            <h3>Si bëhet rezervimi?</h3>
            <p>Rezervimet merren me telefon ose WhatsApp. Formulari online shfaqet te recepsioni në panelin e stafit.</p>
          </article>
          <article class="faq-card" data-faq-card data-keywords="urgjence helmim gjakderdhje frymemarrje">
            <h3>Çfarë konsiderohet urgjencë?</h3>
            <p>Helmim, gjakderdhje, konvulsione, vështirësi në frymëmarrje ose dhimbje e fortë kërkojnë telefonatë menjëherë.</p>
          </article>
          <article class="faq-card" data-faq-card data-keywords="vaksina pasaporte qen mace">
            <h3>Kur duhen vaksinat?</h3>
            <p>Kalendari varet nga mosha dhe lloji i kafshës. Veterineri e vendos pas kontrollit dhe historikut.</p>
          </article>
          <article class="faq-card" data-faq-card data-keywords="pagesa fature cash card">
            <h3>Si bëhet pagesa?</h3>
            <p>Pagesat mund të regjistrohen në recepsion/arkë dhe ruhen si faturë në sistemin e menaxhimit.</p>
          </article>
        </div>
      </section>

      <section class="section contact" id="kontakt">
        <div>
          <p class="eyebrow">Na kontakto</p>
          <h2>Rezervo me telefon ose WhatsApp</h2>
          <p>Rezervimet kryesore merren direkt me telefon ose WhatsApp. Formulari online ruhet dhe i shfaqet recepsionit/personave përgjegjës për oraret e takimeve.</p>
          <div class="contact-actions">
            <a class="contact-pill" href="tel:+355694868933"><span aria-hidden="true">📞</span> +355 69 486 8933</a>
            <a class="contact-pill" href="https://wa.me/355694868933"><span aria-hidden="true">🟢</span> WhatsApp</a>
            <a class="contact-pill" href="mailto:info@putracare.al"><span aria-hidden="true">✉️</span> info@putracare.al</a>
          </div>
        </div>
        <form class="contact-form" action="save_appointment.php" method="post">
          <label>Emri<input type="text" name="name" placeholder="Emri yt" maxlength="100" required /></label>
          <label>Telefoni ose emaili<input type="text" name="contact" placeholder="p.sh. +355 69 123 4567" maxlength="150" required /></label>
          <label>Lloji i kafshës<input type="text" name="pet_type" placeholder="Qen, Mace, Zog, Breshkë..." maxlength="80" required /></label>
          <label>Veterineri i preferuar
            <select name="assigned_vet_id" required>
              <option value="">Zgjidh veterinerin</option>
              <?php foreach ($veterinarians as $veterinarian): ?>
                <option value="<?= (int) $veterinarian['id'] ?>"><?= e($veterinarian['full_name']) ?> · <?= e($veterinarian['team_label'] ?? '') ?></option>
              <?php endforeach; ?>
            </select>
          </label>
          <label>Dita dhe ora e dëshiruar<input type="datetime-local" name="appointment_at" required /></label>
          <label>Mesazhi<textarea name="message" rows="4" maxlength="1000" placeholder="Përshkruaj arsyen e vizitës" required></textarea></label>
          <button class="button button--primary" type="submit">Dërgo kërkesën</button>
        </form>
      </section>

 <section class="section reviews" id="reviews">
        <div class="section__heading">
          <p class="eyebrow">Review nga klientët</p>
          <h2>Vlerësime , nga 1 deri në 5 yje</h2>
          <p>Klientët mund të lënë emrin, datën e ruajtjes, numrin e yjeve dhe një koment të shkurtër për eksperiencën me PutraCare.</p>
        </div>
        <?php if ($flash): ?>
          <p class="form-status form-status--<?= e($flash['type']) ?>"><?= e($flash['message']) ?></p>
        <?php endif; ?>
        <div class="reviews-layout">
          <div class="reviews-list" aria-label="Review të fundit nga klientët">
            <?php foreach ($reviews as $review): ?>
              <?php
                $rating = max(1, min(5, (int) ($review['rating'] ?? 5)));
                $reviewDate = !empty($review['created_at']) ? date('d.m.Y', strtotime((string) $review['created_at'])) : date('d.m.Y');
              ?>
              <article class="review-card">
                <div class="review-card__meta">
                  <span>Data: <?= e($reviewDate) ?></span>
                  <strong>Klienti: <?= e($review['customer_name'] ?? 'Klient PutraCare') ?></strong>
                </div>
                <div class="stars" aria-label="<?= $rating ?> nga 5 yje">
                  <?php for ($star = 1; $star <= 5; $star++): ?>
                    <span class="<?= $star <= $rating ? 'is-filled' : '' ?>" aria-hidden="true">★</span>
                  <?php endfor; ?>
                </div>
                <p>“<?= e($review['review_text'] ?? '') ?>”</p>
              </article>
            <?php endforeach; ?>
          </div>
          <form class="contact-form review-form" action="save_review.php" method="post">
            <h3>Shkruaj review-n tënd</h3>
            <label>Emri i klientit<input type="text" name="customer_name" maxlength="100" placeholder="Emri yt" required /></label>
            <label>Vlerësimi
              <select name="rating" required>
                <option value="5">★★★★★ - 5 yje</option>
                <option value="4">★★★★☆ - 4 yje</option>
                <option value="3">★★★☆☆ - 3 yje</option>
                <option value="2">★★☆☆☆ - 2 yje</option>
                <option value="1">★☆☆☆☆ - 1 yll</option>
              </select>
            </label>
            <label>Review<textarea name="review_text" rows="5" maxlength="1200" placeholder="Shkruaj eksperiencën tënde me klinikën ose pet shop-in" required></textarea></label>
            <button class="button button--primary" type="submit">Dërgo review-n</button>
          </form>
        </div>
      </section>
    </main>

    <footer class="site-footer">
      <p>© 2026 PutraCare. Klinikë veterinare, pet shop dhe sistem menaxhimi.</p>
      <p>Rruga e Kafshëve 12, Durrës • info@putracare.al</p>
    </footer>

    <script src="script.js"></script>
  </body>
</html>



