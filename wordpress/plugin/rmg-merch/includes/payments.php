<?php
/**
 * Fizetési módok: online bankkártya (Barion bővítmény, gateway id: "barion") és készpénz az iskolában (WooCommerce "cod").
 *
 * A Barion bővítmény (pay-via-barion-for-woocommerce) folyamata:
 *  - process_payment() előkészíti a Barion-fizetést és visszaadja a Barion fizetőoldal címét;
 *  - fizetés után a vevő a wc-api/WC_Gateway_Barion_Return_From_Payment végpontra jön vissza,
 *    ami ellenőrzi az állapotot, majd a köszönőoldalra (order-received) vagy megszakításnál a kosárra irányít;
 *  - a szerverek közti visszahívás (IPN) a wc-api/WC_Gateway_Barion végpontra érkezik, és processing / failed állapotot állít.
 * Mi a köszönő- és kosároldalról visszavisszük a vevőt a főoldalra, ahol a Fiók panel mutatja az eredményt.
 */
defined('ABSPATH') || exit;

/**
 * A Barion bővítmény (3.10.x) a beállításai első mentése előtt tömbként olvassa a még nem létező
 * woocommerce_barion_settings opciót, és PHP-figyelmeztetést ír ki minden oldalra (ez elrontja a belépést is).
 * Amíg nincs elmentve, üres alapértéket adunk vissza.
 */
const RMG_BARION_DEFAULTS = [
	'enabled' => 'no', 'title' => 'Online bankkártya (Barion)', 'description' => 'Biztonságos bankkártyás fizetés a Barion fizetőoldalán.',
	'poskey' => '', 'payee' => '', 'barion_pixel_id' => '', 'order_status' => 'automatic', 'rejected_status' => 'no',
	'expired_status' => 'no', 'environment' => 'test', 'tracking_enabled' => 'no',
];
add_filter('default_option_woocommerce_barion_settings', function ($default) {
	return is_array($default) ? $default + RMG_BARION_DEFAULTS : RMG_BARION_DEFAULTS;
});
/** Mentett, de hiányos beállításnál is legyen minden kulcs (a bővítmény közvetlenül olvassa őket). */
add_filter('option_woocommerce_barion_settings', function ($v) {
	return is_array($v) ? $v + RMG_BARION_DEFAULTS : RMG_BARION_DEFAULTS;
});

const RMG_PAY_BARION = 'barion';
const RMG_PAY_COD = 'cod';
/** Készpénzes fizetés nincs (2026-11-28 döntés); a régi készpénzes rendelések megjelenítése marad. */
const RMG_ALLOW_COD = false;

/** Az engedélyezett Barion fizetési mód, vagy null, ha nincs telepítve / nincs bekapcsolva. */
function rmg_barion_gateway(): ?WC_Payment_Gateway {
	if (!function_exists('WC') || !WC()->payment_gateways()) return null;
	$g = WC()->payment_gateways()->payment_gateways()[RMG_PAY_BARION] ?? null;
	if (!$g instanceof WC_Payment_Gateway || $g->enabled !== 'yes') return null;
	if (function_exists('get_woocommerce_currency') && get_woocommerce_currency() !== 'HUF') return null;
	return $g;
}

/** A készpénzes fizetés választható-e (csak ha RMG_ALLOW_COD és a WooCommerce-ben is be van kapcsolva). */
function rmg_cod_enabled(): bool {
	if (!RMG_ALLOW_COD || !function_exists('WC') || !WC()->payment_gateways()) return false;
	$g = WC()->payment_gateways()->payment_gateways()[RMG_PAY_COD] ?? null;
	return $g instanceof WC_Payment_Gateway && $g->enabled === 'yes';
}

function rmg_payment_methods(): array {
	$m = [];
	if (rmg_barion_gateway()) $m[] = RMG_PAY_BARION;
	if (rmg_cod_enabled()) $m[] = RMG_PAY_COD;
	return $m;
}

function rmg_seller_name(): string { return trim((string) get_option('rmg_seller_name', '')); }

/** A felületnek átadott fizetési beállítások (window.RMG.payments). */
function rmg_payment_config(): array {
	$out = ['cod' => rmg_cod_enabled(), 'barion' => null];
	if ($g = rmg_barion_gateway()) {
		$logo = method_exists($g, 'plugin_url') ? $g->plugin_url() . '/assets/barion-logo.png' : '';
		$out['barion'] = [
			'logo' => esc_url_raw($logo),
			'info' => get_locale() === 'hu_HU' ? 'https://www.barion.com/hu/' : 'https://www.barion.com/en/',
			'seller' => rmg_seller_name(),
			'test' => ($g->get_option('environment', 'live') === 'test'),
		];
	}
	return $out;
}

function rmg_payment_title(string $method): string {
	return $method === RMG_PAY_BARION ? 'Online bankkártya (Barion)' : 'Készpénz az iskolában';
}

/** Számlázási cím ellenőrzése (Barionnál kötelező; a Számlázz.hu számlához is ez kerül). */
function rmg_validate_billing($b): array {
	$b = is_array($b) ? $b : [];
	$postcode = preg_replace('/\s+/', '', (string) ($b['postcode'] ?? ''));
	$city = trim(preg_replace('/\s+/u', ' ', (string) ($b['city'] ?? '')));
	$address = trim(preg_replace('/\s+/u', ' ', (string) ($b['address'] ?? '')));
	if (!preg_match('/^\d{4}$/', $postcode)) throw new RMG_Error('Adj meg érvényes, négyjegyű irányítószámot.');
	if (mb_strlen($city) < 2 || mb_strlen($city) > 60) throw new RMG_Error('Add meg a várost.');
	if (mb_strlen($address) < 3 || mb_strlen($address) > 120 || !preg_match('/\d/', $address)) throw new RMG_Error('Add meg az utcát és a házszámot.');
	return ['postcode' => $postcode, 'city' => sanitize_text_field($city), 'address' => sanitize_text_field($address)];
}

/** A vevő elmentett számlázási címe (WooCommerce vásárlói meta). */
function rmg_user_billing(int $uid): array {
	return [
		'postcode' => (string) get_user_meta($uid, 'billing_postcode', true),
		'city' => (string) get_user_meta($uid, 'billing_city', true),
		'address' => (string) get_user_meta($uid, 'billing_address_1', true),
	];
}

function rmg_save_user_billing(int $uid, array $b): void {
	update_user_meta($uid, 'billing_postcode', $b['postcode']);
	update_user_meta($uid, 'billing_city', $b['city']);
	update_user_meta($uid, 'billing_address_1', $b['address']);
	update_user_meta($uid, 'billing_country', 'HU');
}

function rmg_apply_billing(WC_Order $o, array $b): void {
	$o->set_billing_postcode($b['postcode']);
	$o->set_billing_city($b['city']);
	$o->set_billing_address_1($b['address']);
	$o->set_billing_country('HU');
}

/** Online fizetésre váró / sikertelen Barion-rendelés (még nem számít bele a végső listába). */
function rmg_is_unpaid_online(WC_Order $o): bool {
	return $o->get_payment_method() === RMG_PAY_BARION && !(int) $o->get_meta('_rmg_paid')
		&& in_array($o->get_status(), ['pending', 'failed', 'cancelled', 'checkout-draft'], true);
}

/** A vevő újraindíthatja-e a fizetést. */
function rmg_can_pay(WC_Order $o): bool {
	return rmg_is_unpaid_online($o) && $o->get_status() !== 'checkout-draft' && rmg_is_open() && rmg_barion_gateway() !== null;
}

/** Barion-fizetés indítása a rendeléshez; a Barion fizetőoldal címét adja vissza. */
function rmg_start_barion_payment(WC_Order $o): string {
	$g = rmg_barion_gateway();
	if (!$g) throw new RMG_Error('Az online fizetés jelenleg nem elérhető. Válaszd a készpénzes fizetést.', 503);
	if ($o->has_status('cancelled') || $o->has_status('failed')) $o->set_status('pending', 'Fizetés újraindítva a vevő kérésére.');
	if ($o->get_payment_method() !== RMG_PAY_BARION) {
		$o->set_payment_method(RMG_PAY_BARION);
		$o->set_payment_method_title(rmg_payment_title(RMG_PAY_BARION));
	}
	$o->save();
	$GLOBALS['rmg_barion_error'] = '';
	try {
		$res = $g->process_payment($o->get_id());
	} catch (Throwable $e) {
		$GLOBALS['rmg_barion_error'] = $e->getMessage();
		$res = null;
	}
	$url = is_array($res) && ($res['result'] ?? '') === 'success' ? (string) ($res['redirect'] ?? '') : '';
	if ($url === '' || !filter_var($url, FILTER_VALIDATE_URL) || wp_parse_url($url, PHP_URL_SCHEME) !== 'https') {
		$o = wc_get_order($o->get_id());
		$why = trim((string) ($GLOBALS['rmg_barion_error'] ?? ''));
		if ($o && $o->has_status('pending')) $o->update_status('failed', 'A Barion-fizetés indítása nem sikerült.' . ($why ? ' Barion: ' . $why : ''));
		// A pontos okot csak a szervező látja (pl. hibás POSKey vagy Barion e-mail).
		$detail = $why && current_user_can('manage_woocommerce') ? ' (Szervezői információ – Barion válasza: ' . $why . ')' : '';
		throw new RMG_Error('Az online fizetés most nem indítható. Próbáld újra néhány perc múlva.' . $detail, 502);
	}
	return $url;
}

/** A Barion PreparePayment hibáinak rögzítése (a bővítmény csak a saját naplójába írná). */
add_action('woocommerce_barion_prepare_payment_called', function ($payment, $order) {
	if (!is_object($payment) || !empty($payment->RequestSuccessful)) return;
	$msgs = [];
	foreach ((array) ($payment->Errors ?? []) as $e) {
		$msgs[] = trim(implode(' – ', array_filter([(string) ($e->ErrorCode ?? ''), (string) ($e->Title ?? ''), (string) ($e->Description ?? '')])));
	}
	$GLOBALS['rmg_barion_error'] = $msgs ? implode('; ', array_filter($msgs)) : 'ismeretlen hiba (nincs válasz a Barion szerverétől)';
}, 10, 2);

/** POST /pay – fizetés újraindítása egy saját, még nem fizetett Barion-rendeléshez. */
function rmg_rest_pay(WP_REST_Request $r): array {
	$o = rmg_order_from_label((string) ($r['id'] ?? ''));
	if (!$o || (int) $o->get_customer_id() !== get_current_user_id()) throw new RMG_Error('Nincs ilyen rendelés.', 404);
	if ((int) $o->get_meta('_rmg_paid') || $o->has_status(['processing', 'completed'])) throw new RMG_Error('Ez a rendelés már ki van fizetve.', 409);
	if (!rmg_is_unpaid_online($o)) throw new RMG_Error('Ehhez a rendeléshez nem indítható online fizetés.', 409);
	if (!rmg_is_open()) throw new RMG_Error('A rendelési időszak lezárult, online fizetés már nem indítható.', 403);
	return ['id' => rmg_order_label($o), 'paymentUrl' => rmg_start_barion_payment($o)];
}

/**
 * Visszatérés a Barionról: a WooCommerce köszönő- és kosároldala helyett a főoldal Fiók panelje mutatja az eredményt.
 *  - order-received → /?rendeles=RMG-0024
 *  - megszakított fizetés (kosár vagy cancel_order) → /?fizetes=megszakadt[&rendeles=…]
 */
function rmg_payment_return_url(?WC_Order $o, string $state = ''): string {
	$args = [];
	if ($o) $args['rendeles'] = rmg_order_label($o);
	if ($state) $args['fizetes'] = $state;
	return add_query_arg($args, home_url('/'));
}

add_action('template_redirect', function () {
	if (!function_exists('is_order_received_page') || is_admin() || !is_order_received_page()) return;
	$id = absint(get_query_var('order-received'));
	$o = $id ? wc_get_order($id) : null;
	if (!$o instanceof WC_Order || $o->get_created_via() !== 'rmg-merch') return;
	$key = isset($_GET['key']) ? wc_clean(wp_unslash($_GET['key'])) : '';
	if (!$key || !hash_equals($o->get_order_key(), $key)) return;
	if (function_exists('wc_clear_notices') && WC()->session) wc_clear_notices();
	wp_safe_redirect(rmg_payment_return_url($o));
	exit;
}, 5);

/** A WooCommerce „rendelés lemondása” (Barion: Mégse) után ne a kosárra, hanem vissza a Fiókba. */
add_action('woocommerce_cancelled_order', function ($order_id) {
	$o = wc_get_order($order_id);
	if (!$o instanceof WC_Order || $o->get_created_via() !== 'rmg-merch') return;
	if (function_exists('wc_clear_notices') && WC()->session) wc_clear_notices();
	wp_safe_redirect(rmg_payment_return_url($o, 'megszakadt'));
	exit;
});

/** Barionos rendelésnél a WooCommerce ne mondja le magától a függő rendelést, amíg a vevő újrapróbálhatja. */
add_filter('woocommerce_cancel_unpaid_order', function ($cancel, $order) {
	return $order instanceof WC_Order && $order->get_created_via() === 'rmg-merch' && $order->get_payment_method() === RMG_PAY_BARION ? false : $cancel;
}, 10, 2);
