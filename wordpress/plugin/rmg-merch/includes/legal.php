<?php
/**
 * Jogi oldalak: ÁSZF (/aszf/) és Adatkezelési tájékoztató (/adatkezeles/).
 * A szöveg a kódból jön ([rmg_aszf] és [rmg_adatkezeles] rövidkód), így az eladó adatai egy helyen vannak.
 * A szövegeket jogász nézze át; módosítás itt, majd publikálás.
 */
defined('ABSPATH') || exit;

const RMG_LEGAL_VERSION = '2026-12-01';

/** Az eladó (webáruház üzemeltetője) adatai – nyilvános adatok, az ÁSZF-ben kötelező feltüntetni. */
const RMG_SELLER = [
	'name' => 'Szirák Szabolcs egyéni vállalkozó',
	'short' => 'Szirák Szabolcs EV',
	'address' => '6724 Szeged, Bibó István utca 4/2.',
	'regno' => '59074724',
	'tax' => '49370256-1-26',
	'email' => 'sziraksz@gmail.com',
	'phone' => '+36 30 394 2669',
	'delivery' => 'a rendelési időszak lezárását követően átlagosan 2 hét',
];

const RMG_HOST = 'ATW Internet Kft. (1138 Budapest, Esztergomi út 66. fsz.; cégjegyzékszám: 01-09-736956; adószám: 13471868-2-41; e-mail: support@atw.co.hu; telefon: +36 1 600 0289)';
const RMG_BARION = 'Barion Payment Zrt. (cégjegyzékszám: 01-10-048552; adószám: 25353192-2-43; MNB engedélyszám: H-EN-I-1064/2013)';
const RMG_SZAMLAZZ = 'KBOSS.hu Kft., a Számlázz.hu üzemeltetője (1031 Budapest, Záhony utca 7.; cégjegyzékszám: 01-09-303201; adószám: 13421739-2-41; e-mail: info@szamlazz.hu)';
const RMG_SCHOOL = 'Szegedi Radnóti Miklós Kísérleti Gimnázium (6720 Szeged, Tisza Lajos krt. 6–8.)';

function rmg_legal_url(string $slug): string { return home_url('/' . $slug . '/'); }

function rmg_seller_block(): string {
	$s = RMG_SELLER;
	return '<ul><li><strong>Név:</strong> ' . esc_html($s['name']) . '</li><li><strong>Székhely:</strong> ' . esc_html($s['address']) . '</li>'
		. '<li><strong>Nyilvántartási szám:</strong> ' . esc_html($s['regno']) . ' (egyéni vállalkozók nyilvántartása)</li><li><strong>Adószám:</strong> ' . esc_html($s['tax']) . '</li>'
		. '<li><strong>E-mail:</strong> <a href="mailto:' . esc_attr($s['email']) . '">' . esc_html($s['email']) . '</a></li><li><strong>Telefon:</strong> ' . esc_html($s['phone']) . '</li>'
		. '<li><strong>Tárhelyszolgáltató:</strong> ' . esc_html(RMG_HOST) . '</li></ul>';
}

function rmg_aszf_html(): string {
	$s = RMG_SELLER;
	$price = function_exists('rmg_price') ? number_format((float) rmg_price(), 0, ',', ' ') : '10 000';
	$priv = esc_url(rmg_legal_url('adatkezeles'));
	ob_start(); ?>
<p class="legal-meta">Hatályos: 2026. december 1-jétől</p>
<p>Jelen Általános Szerződési Feltételek (ÁSZF) a <strong>rmgmerch.hu</strong> weboldalon (a továbbiakban: Weboldal) keresztül megkötött adásvételi szerződésekre vonatkoznak. A Weboldalon a <?php echo esc_html(RMG_SCHOOL); ?> közösségének szánt RMG kapucnis pulóverek rendelhetők. Az eladó nem az iskola, hanem az alább megnevezett egyéni vállalkozó.</p>

<h2>1. Az eladó adatai</h2>
<?php echo rmg_seller_block(); ?>

<h2>2. Alapvető rendelkezések</h2>
<ol>
<li>A szerződésre a magyar jog, különösen a Polgári Törvénykönyvről szóló 2013. évi V. törvény, az elektronikus kereskedelmi szolgáltatásokról szóló 2001. évi CVIII. törvény, valamint a fogyasztó és a vállalkozás közötti szerződések részletes szabályairól szóló 45/2014. (II. 26.) Korm. rendelet az irányadó.</li>
<li>A szerződés távollévők között, elektronikus úton jön létre, magyar nyelven. A szerződés nem minősül írásba foglalt szerződésnek, az eladó nem iktatja; a megrendelés adatai a vevő Fiók paneljén és a visszaigazoló e-mailben megtekinthetők.</li>
<li>Az eladó magatartási kódexnek nem vetette alá magát.</li>
<li>A megrendeléssel a vevő kijelenti, hogy az ÁSZF-et és az <a href="<?php echo $priv; ?>">Adatkezelési tájékoztatót</a> megismerte és elfogadja. Kiskorú vevő a rendelést törvényes képviselője tudtával és hozzájárulásával adja le.</li>
</ol>

<h2>3. A termék és az ár</h2>
<ol>
<li>Termék: RMG kapucnis, kenguruzsebes pulóver fekete és fehér színben, S, M, L, XL és XXL méretben. Elöl kis RMG-pajzs, hátul nagy RMG-felirat. A Weboldalon látható képek illusztrációk, a termék a valóságban kis mértékben eltérhet.</li>
<li>Ár: <strong><?php echo esc_html($price); ?> Ft/db</strong>. A feltüntetett ár a fizetendő végösszeg, szállítási vagy egyéb díj nem terheli.</li>
<li>Ha a Weboldalon nyilvánvalóan hibás ár jelenik meg (például 0 Ft vagy a szokásos ártól jelentősen eltérő ár), az eladó nem köteles a terméket hibás áron értékesíteni; ilyenkor felajánlja a helyes árat, és a vevő elállhat a vásárlástól.</li>
</ol>

<h2>4. A rendelés menete</h2>
<ol>
<li>Rendelni csak a Weboldalon meghirdetett rendelési időszakban lehet; az időszak a megadott időpontban automatikusan lezárul.</li>
<li>A vevő Google-fiókkal belép, megadja, melyik osztályba jár (vagy tanár, öregdiák, külsős), kiválasztja a színt, a méretet és a darabszámot, majd a kosárban megadja a számlázási címét.</li>
<li>A kosárban a rendelés leadása előtt a tételek, a darabszám és a végösszeg ellenőrizhető, a hibás tétel törölhető, az adatok javíthatók.</li>
<li>A „Megrendelem és fizetek” gomb megnyomása <strong>fizetési kötelezettséggel jár</strong>. A vevő ezután a Barion biztonságos fizetőoldalára kerül.</li>
<li>A szerződés a sikeres fizetéssel jön létre. Az eladó a rendelést e-mailben visszaigazolja; ha a visszaigazolás 48 órán belül nem érkezik meg, a vevő mentesül az ajánlati kötöttség alól. A rendelés állapota a Weboldal Fiók paneljén is látszik.</li>
</ol>

<h2>5. Fizetés és számla</h2>
<ol>
<li>Fizetni kizárólag online, bankkártyával (illetve a Barion által támogatott módokon, például Apple Pay, Google Pay) lehet.</li>
<li><strong>A kényelmes és biztonságos online fizetést a Barion Payment Zrt. biztosítja. MNB engedély száma: H-EN-I-1064/2013. Bankkártyaadatai áruházunkhoz nem jutnak el.</strong> A szolgáltató: <?php echo esc_html(RMG_BARION); ?>.</li>
<li>A sikeres fizetésről az eladó elektronikus számlát állít ki, amelyet a vevő e-mailben kap meg. A számlázás a Számlázz.hu rendszerén keresztül történik.</li>
<li>Sikertelen vagy megszakított fizetés esetén a szerződés nem jön létre; a fizetés a rendelési időszak végéig a Fiók panelen újraindítható.</li>
</ol>

<h2>6. Teljesítés, átvétel</h2>
<ol>
<li>Házhozszállítás nincs. A pulóvereket a vevő személyesen veheti át az iskolában: <?php echo esc_html(RMG_SCHOOL); ?>.</li>
<li>A teljesítés átlagos ideje: <strong><?php echo esc_html($s['delivery']); ?></strong>. A pulóverek a rendelési időszak lezárása után, a rendelések összesítése alapján készülnek. Az átvétel pontos helyéről és idejéről az eladó a Weboldalon és e-mailben tájékoztat.</li>
<li>Átvételkor a vevő nevét és a rendelés azonosítóját (például RMG-0024) kell megadni. Ha a vevő a meghirdetett időpontban nem tudja átvenni a terméket, az eladóval új időpontot egyeztethet.</li>
<li>Ha az eladó a teljesítési határidőt nem tudja tartani, erről a vevőt haladéktalanul értesíti; a vevő ilyenkor elállhat, és a kifizetett összeget az eladó 14 napon belül visszatéríti.</li>
</ol>

<h2>7. Elállási jog</h2>
<ol>
<li>A fogyasztónak minősülő vevő a terméknek a birtokba vételétől számított <strong>14 napon belül indoklás nélkül elállhat</strong> a szerződéstől. Az elállási jogot a szerződés megkötése és a termék átvétele közötti időszakban is gyakorolhatja.</li>
<li>Az elállási szándékot egyértelmű nyilatkozattal kell közölni az eladóval e-mailben (<a href="mailto:<?php echo esc_attr($s['email']); ?>"><?php echo esc_html($s['email']); ?></a>) vagy postai úton a székhely címére. Ehhez az alábbi nyilatkozatminta is használható, de nem kötelező.</li>
<li>A vevő a terméket az elállás közlésétől számított 14 napon belül köteles visszajuttatni: személyesen az iskolában, az eladóval egyeztetett időpontban, vagy postán az eladó székhelyére. A postai visszaküldés költsége a vevőt terheli.</li>
<li>Az eladó az elállás kézhezvételétől számított 14 napon belül visszatéríti a kifizetett teljes összeget, ugyanazzal a fizetési móddal (Barion-visszatérítés a bankkártyára), díjmentesen. Az eladó a visszatérítést visszatarthatja, amíg a terméket vissza nem kapta, vagy a vevő nem igazolta a visszaküldést.</li>
<li>A vevő a termék nem rendeltetésszerű használatából eredő értékcsökkenésért felel. A termék jellegének, tulajdonságainak és működésének megállapításához szükséges próba (felpróbálás) nem minősül ilyen használatnak.</li>
</ol>
<h3>Elállási nyilatkozatminta</h3>
<p><em>(csak a szerződéstől való elállási szándék esetén töltse ki és juttassa vissza)</em></p>
<p>Címzett: <?php echo esc_html($s['name']); ?>, <?php echo esc_html($s['address']); ?>, <?php echo esc_html($s['email']); ?><br>
Alulírott kijelentem, hogy gyakorlom elállási jogomat az alábbi termék(ek) adásvételére irányuló szerződés tekintetében: …………………<br>
Rendelés azonosítója: …………………<br>
Szerződéskötés időpontja / átvétel időpontja: …………………<br>
A fogyasztó neve: …………………<br>
A fogyasztó címe: …………………<br>
A fogyasztó aláírása (kizárólag papíron tett nyilatkozat esetén): …………………<br>
Kelt: …………………</p>

<h2>8. Kellékszavatosság, termékszavatosság</h2>
<ol>
<li><strong>Kellékszavatosság.</strong> Hibás teljesítés esetén a vevő az eladóval szemben kellékszavatossági igényt érvényesíthet. Fogyasztói szerződésnél az igény a teljesítéstől számított 2 év alatt évül el; az első évben vélelmezni kell, hogy a hiba már a teljesítéskor megvolt. A vevő elsősorban kijavítást vagy kicserélést kérhet; ha ez nem lehetséges vagy az eladó nem vállalja, árleszállítást kérhet, vagy elállhat a szerződéstől.</li>
<li><strong>Termékszavatosság.</strong> Ingó dolog hibája esetén a fogyasztó választása szerint kellékszavatossági vagy termékszavatossági igényt érvényesíthet. Termékszavatossági igényként kizárólag a hibás termék kijavítását vagy kicserélését kérheti a gyártótól; ez a gyártó általi forgalomba hozataltól számított 2 éven belül érvényesíthető.</li>
<li>Jótállás: a termékre kötelező jótállás nem vonatkozik, önkéntes jótállást az eladó nem vállal.</li>
<li>A hibát a felfedezése után haladéktalanul, de legkésőbb 2 hónapon belül célszerű közölni az eladóval e-mailben, fényképpel és a rendelés azonosítójával.</li>
</ol>

<h2>9. Panaszkezelés, jogérvényesítés</h2>
<ol>
<li>Panaszát e-mailben (<a href="mailto:<?php echo esc_attr($s['email']); ?>"><?php echo esc_html($s['email']); ?></a>), telefonon (<?php echo esc_html($s['phone']); ?>) vagy postán (<?php echo esc_html($s['address']); ?>) jelezheti. Az írásbeli panaszra az eladó 30 napon belül írásban, érdemben válaszol.</li>
<li>Ha a panasz rendezése nem sikerül, a fogyasztó a lakóhelye szerint illetékes fogyasztóvédelmi hatósághoz (vármegyei kormányhivatal), illetve békéltető testülethez fordulhat. Az eladó székhelye szerint illetékes: <strong>Csongrád-Csanád Vármegyei Békéltető Testület</strong>, 6721 Szeged, Párizsi krt. 8–12.; e-mail: bekelteto.testulet@csmkik.hu; telefon: +36 62 554 250 / 118. mellék; www.bekeltetes-csongrad.hu.</li>
<li>A fogyasztó jogvitáját bírósághoz is viheti.</li>
</ol>

<h2>10. Egyéb rendelkezések</h2>
<ol>
<li>A Weboldal tartalma (szövegek, grafikák, logók) az eladó vagy a jogosultak szellemi tulajdona, az eladó engedélye nélkül nem másolható.</li>
<li>Az eladó az ÁSZF-et jogosult egyoldalúan módosítani; a módosítás a már leadott rendelésekre nem vonatkozik.</li>
<li>A személyes adatok kezeléséről az <a href="<?php echo $priv; ?>">Adatkezelési tájékoztató</a> rendelkezik.</li>
</ol>
<?php
	return (string) ob_get_clean();
}

function rmg_privacy_html(): string {
	$s = RMG_SELLER;
	$aszf = esc_url(rmg_legal_url('aszf'));
	ob_start(); ?>
<p class="legal-meta">Hatályos: 2026. december 1-jétől</p>
<p>Ez a tájékoztató a rmgmerch.hu weboldalon (Weboldal) történő pulóverrendeléssel kapcsolatos adatkezelést mutatja be, az Európai Unió általános adatvédelmi rendelete (GDPR, 2016/679/EU) és az információs önrendelkezési jogról szóló 2011. évi CXII. törvény alapján.</p>

<h2>1. Az adatkezelő</h2>
<?php echo rmg_seller_block(); ?>

<h2>2. Milyen adatokat, mire és meddig kezelünk?</h2>
<table class="legal-table"><thead><tr><th>Adatkezelés</th><th>Adatok</th><th>Cél és jogalap</th><th>Időtartam</th></tr></thead><tbody>
<tr><td>Belépés és fiók</td><td>Google-fiókhoz tartozó név, e-mail-cím, Google-azonosító; a megadott osztály (vagy tanár, öregdiák, külsős)</td><td>A rendelés lehetővé tétele és a vevő azonosítása; szerződés teljesítése és az azt megelőző lépések (GDPR 6. cikk (1) b))</td><td>A fiók törléséig, de legfeljebb az utolsó rendelési időszak lezárásától számított 1 évig</td></tr>
<tr><td>Rendelés teljesítése</td><td>Név, e-mail-cím, osztály, rendelt termékek, rendelés azonosítója, időpontja, fizetési és átvételi állapota</td><td>A szerződés teljesítése, a gyártás összesítése és az átadás szervezése (GDPR 6. cikk (1) b))</td><td>A teljesítéstől számított 5 évig (a polgári jogi elévülési idő)</td></tr>
<tr><td>Számlázás</td><td>Név, számlázási cím (irányítószám, város, utca, házszám), e-mail-cím, a vásárlás adatai</td><td>Számla kiállítása és megőrzése; jogi kötelezettség (GDPR 6. cikk (1) c), az általános forgalmi adóról szóló 2007. évi CXXVII. törvény és a számvitelről szóló 2000. évi C. törvény 169. §)</td><td>A számla kiállításától számított 8 évig</td></tr>
<tr><td>Online fizetés</td><td>Név, e-mail-cím, számlázási cím, a rendelés adatai és összege; a kártyaadatokat kizárólag a Barion kezeli</td><td>A fizetés lebonyolítása és csalásmegelőzés (GDPR 6. cikk (1) b) és f))</td><td>A fizetés lebonyolításáig; a tranzakció adatait a Barion a saját tájékoztatója szerint őrzi</td></tr>
<tr><td>Barion Pixel</td><td>Böngészési események a Weboldalon (oldalmegtekintés, kosár, fizetés), eszköz- és böngészőadatok</td><td>Bankkártyás csalások megelőzése; az eladó és a Barion jogos érdeke (GDPR 6. cikk (1) f))</td><td>A Barion adatkezelési tájékoztatója szerint</td></tr>
<tr><td>Kapcsolattartás, panasz</td><td>Név, e-mail-cím, telefonszám, az üzenet tartalma</td><td>Kérdések megválaszolása, panaszkezelés (GDPR 6. cikk (1) b) és c), a fogyasztóvédelemről szóló 1997. évi CLV. törvény 17/A. §)</td><td>Panasz esetén 3 évig, egyéb esetben az ügy lezárásától számított 1 évig</td></tr>
</tbody></table>

<h2>3. Kik férnek hozzá az adatokhoz?</h2>
<p>Az adatokat az eladó és az általa megbízott szervezők kezelik. Adatfeldolgozóként, illetve a saját szolgáltatásukhoz szükséges mértékben az alábbi szolgáltatók kapnak adatot:</p>
<ul>
<li><strong>Tárhely:</strong> <?php echo esc_html(RMG_HOST); ?> – a Weboldal és az adatbázis üzemeltetése.</li>
<li><strong>Online fizetés:</strong> <?php echo esc_html(RMG_BARION); ?> – fizetés lebonyolítása, csalásmegelőzés, Barion Pixel. A Barion saját adatkezelési tájékoztatója a barion.com oldalon érhető el.</li>
<li><strong>Számlázás:</strong> <?php echo esc_html(RMG_SZAMLAZZ); ?> – elektronikus számla kiállítása és kézbesítése.</li>
<li><strong>Belépés:</strong> Google Ireland Limited (Gordon House, Barrow Street, Dublin 4, Írország) – a Google-fiókkal történő belépés. A Google a belépéshez saját adatkezelési feltételei szerint kezel adatot.</li>
</ul>
<p>Az adatokat harmadik országba nem továbbítjuk, és reklámcélra nem használjuk.</p>

<h2>4. Sütik (cookie-k)</h2>
<ul>
<li><strong>Belépési sütik</strong> (WordPress, WooCommerce): a bejelentkezett állapot és a fizetés utáni visszatérés kezeléséhez szükségesek; a böngésző bezárásáig vagy kijelentkezésig élnek.</li>
<li><strong>Google-belépés:</strong> a Google bejelentkezési gombja a Google saját sütijeit használhatja.</li>
<li><strong>Barion Pixel:</strong> a csalásmegelőzéshez szükséges azonosítók.</li>
</ul>
<p>Hirdetési vagy statisztikai (például Google Analytics) sütiket a Weboldal nem használ.</p>

<h2>5. Az Ön jogai</h2>
<p>Ön kérheti a személyes adataihoz való hozzáférést, azok helyesbítését, törlését vagy kezelésének korlátozását, tiltakozhat a jogos érdeken alapuló adatkezelés ellen, és kérheti adatai hordozható formában történő kiadását. A kérelmet az eladó a beérkezéstől számított legfeljebb 1 hónapon belül teljesíti. A számlák adatait a jogszabályi megőrzési idő alatt nem töröljük.</p>
<p>Kérését e-mailben küldheti: <a href="mailto:<?php echo esc_attr($s['email']); ?>"><?php echo esc_html($s['email']); ?></a>.</p>
<p>Panaszával a Nemzeti Adatvédelmi és Információszabadság Hatósághoz (NAIH, 1055 Budapest, Falk Miksa utca 9–11.; ugyfelszolgalat@naih.hu; www.naih.hu) fordulhat, vagy bírósághoz fordulhat.</p>

<h2>6. Adatbiztonság</h2>
<p>A Weboldal titkosított (https) kapcsolatot használ. Jelszót nem tárolunk, a belépés Google-fiókkal történik. A bankkártyaadatok kizárólag a Barion rendszerében kerülnek kezelésre, az eladóhoz nem jutnak el.</p>
<p>A vásárlás feltételei az <a href="<?php echo $aszf; ?>">Általános Szerződési Feltételekben</a> olvashatók.</p>
<?php
	return (string) ob_get_clean();
}

add_shortcode('rmg_aszf', 'rmg_aszf_html');
add_shortcode('rmg_adatkezeles', 'rmg_privacy_html');

/** Az ÁSZF és az Adatkezelési tájékoztató oldal létrehozása / átállítása a kódból generált szövegre (verziónként egyszer). */
add_action('init', function () {
	if (get_option('rmg_legal_version') === RMG_LEGAL_VERSION) return;
	$pages = [
		'aszf' => ['Általános Szerződési Feltételek', '[rmg_aszf]'],
		'adatkezeles' => ['Adatkezelési tájékoztató', '[rmg_adatkezeles]'],
	];
	foreach ($pages as $slug => [$title, $code]) {
		$page = get_page_by_path($slug, OBJECT, 'page');
		if ($slug === 'adatkezeles' && !$page && ($pid = (int) get_option('wp_page_for_privacy_policy'))) $page = get_post($pid);
		$data = ['post_title' => $title, 'post_name' => $slug, 'post_content' => '<!-- wp:shortcode -->' . $code . '<!-- /wp:shortcode -->', 'post_status' => 'publish', 'post_type' => 'page'];
		if ($page) { $data['ID'] = $page->ID; $id = wp_update_post($data, true); }
		else $id = wp_insert_post($data, true);
		if (is_wp_error($id)) return; // később újrapróbálja
		if ($slug === 'adatkezeles') update_option('wp_page_for_privacy_policy', (int) $id);
		if ($slug === 'aszf' && function_exists('wc_get_page_id')) update_option('woocommerce_terms_page_id', (int) $id);
	}
	if (rmg_seller_name() === '') update_option('rmg_seller_name', RMG_SELLER['short']);
	update_option('rmg_legal_version', RMG_LEGAL_VERSION);
}, 20);

/** Jogi oldalak a lábléc linkjeihez és a felülethez. */
function rmg_legal_config(): array {
	return [
		'terms' => rmg_legal_url('aszf'),
		'privacy' => rmg_legal_url('adatkezeles'),
		'seller' => RMG_SELLER['short'],
		'delivery' => RMG_SELLER['delivery'],
		'version' => RMG_LEGAL_VERSION,
	];
}
