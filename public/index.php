<?php

declare(strict_types=1);

require_once dirname(__DIR__) . '/src/bootstrap.php';

$pdo = null;
$dbError = null;
try {
    $pdo = Database::connection($appConfig['db']);
} catch (Throwable $e) {
    $dbError = $e->getMessage();
}

$route = $_GET['route'] ?? '';
if ($route === '' && !empty($_SERVER['REQUEST_URI'])) {
    $path = parse_url((string) $_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';
    $trimmed = trim($path, '/');
    if ($trimmed !== '' && $trimmed !== 'index.php') {
        $route = $trimmed;
    }
}
if ($route === '') {
    $route = 'home';
}

$ownerToken = session_owner_token();
$dateOptions = build_date_options();

if ($dbError !== null || $pdo === null) {
    $screenMeta = ['caption' => 'Database Belum Siap', 'title' => 'Koneksi Database', 'back' => null];
    $viewFile = dirname(__DIR__) . '/src/views/db_error.php';
    $viewData = ['route' => $route, 'dbError' => $dbError, 'addons' => [], 'booking' => null];
    require dirname(__DIR__) . '/src/views/layout.php';
    exit;
}

$repo = new BookingRepository($pdo);
$activeBookingId = isset($_SESSION['active_booking_id']) ? (int) $_SESSION['active_booking_id'] : null;

// Handle POST Actions
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!verify_csrf($_POST['_csrf'] ?? null)) {
        flash_set('toast', 'Token sesi tidak valid. Silakan ulangi aksi.');
        redirect_to($route);
    }

    $action = (string) ($_POST['action'] ?? '');

    if ($action === 'select_flight') {
        $flightId = (int) ($_POST['flight_id'] ?? 0);
        $offset = (int) ($_POST['offset'] ?? 14);
        if (!isset($dateOptions[$offset])) {
            $offset = 14;
        }
        $dateIso = $dateOptions[$offset]['iso'];
        $bookingId = $repo->createOrUpdateDraftBooking($ownerToken, $flightId, $dateIso, $activeBookingId);
        $_SESSION['active_booking_id'] = $bookingId;
        $_SESSION['search_offset'] = $offset;
        redirect_to('passenger');
    }

    if ($action === 'save_passenger') {
        if ($activeBookingId === null) {
            redirect_to('search');
        }
        $validation = validate_passenger_input(
            (string) ($_POST['full_name'] ?? ''),
            (string) ($_POST['phone'] ?? '')
        );
        if (!$validation['valid']) {
            flash_set('passenger_errors', $validation['errors']);
            flash_set('passenger_old', [
                'full_name' => (string) ($_POST['full_name'] ?? ''),
                'phone' => (string) ($_POST['phone'] ?? ''),
            ]);
            redirect_to('passenger');
        }
        $repo->savePassenger($activeBookingId, $validation['full_name'], $validation['phone']);
        redirect_to('addons');
    }

    if ($action === 'save_addons') {
        if ($activeBookingId === null) {
            redirect_to('search');
        }
        $addons = $repo->getActiveAddons();
        $mode = (string) ($_POST['submit_mode'] ?? 'continue');

        if ($mode === 'reject_all') {
            $decisions = [];
            foreach ($addons as $addon) {
                $decisions[(int) $addon['id']] = 'no';
            }
            $repo->saveAddonDecisions($activeBookingId, $ownerToken, $decisions);
            flash_set('toast', 'Kedua layanan tambahan dipilih: Tidak, terima kasih.');
            redirect_to('addons');
        }

        $postedChoices = isset($_POST['addon']) && is_array($_POST['addon']) ? $_POST['addon'] : [];
        $check = validate_addons_submission($addons, $postedChoices);

        if (!$check['valid']) {
            if (count($check['choices']) > 0) {
                $repo->saveAddonDecisions($activeBookingId, $ownerToken, $check['choices']);
            }
            $firstMissing = $check['missing'][0] ?? 'layanan tambahan';
            flash_set('toast', 'Pilih Ya atau Tidak untuk ' . $firstMissing);
            redirect_to('addons');
        }

        $repo->saveAddonDecisions($activeBookingId, $ownerToken, $check['choices']);
        redirect_to('payment');
    }

    if ($action === 'process_payment') {
        if ($activeBookingId === null) {
            redirect_to('search');
        }
        $method = validate_payment_method(isset($_POST['payment_method']) ? (string) $_POST['payment_method'] : null);
        $simulateFail = isset($_POST['simulate_failure']) && $_POST['simulate_failure'] === '1';

        if ($method === null) {
            flash_set('toast', 'Pilih metode pembayaran terlebih dahulu');
            redirect_to('payment');
        }

        $result = $repo->processPaymentAttempt($activeBookingId, $ownerToken, $method, $simulateFail);
        if ($result['status'] === 'expired') {
            unset($_SESSION['active_booking_id']);
            flash_set('toast', $result['message']);
            redirect_to('home');
        }

        if (!$result['ok']) {
            flash_set('payment_failed', $result['message']);
            redirect_to('payment');
        }

        $_SESSION['last_confirmed_booking_id'] = $activeBookingId;
        unset($_SESSION['active_booking_id']);
        redirect_to('confirmation');
    }

    if ($action === 'fill_nara') {
        if ($activeBookingId !== null) {
            $repo->savePassenger($activeBookingId, 'Nara Putri', '081234567890');
        }
        $_SESSION['prefill_nara'] = ['full_name' => 'Nara Putri', 'phone' => '081234567890'];
        flash_set('toast', 'Data contoh Nara diisi ke formulir penumpang.');
        redirect_to('profile');
    }

    if ($action === 'reset_all') {
        unset($_SESSION['active_booking_id'], $_SESSION['last_confirmed_booking_id'], $_SESSION['prefill_nara'], $_SESSION['search_offset']);
        session_regenerate_id(true);
        $_SESSION['_owner_token'] = bin2hex(random_bytes(24));
        flash_set('toast', 'Prototype dimulai ulang.');
        redirect_to('home');
    }
}

// Helper for Control Panel quick jump
$ensureDraft = static function () use (&$activeBookingId, $repo, $ownerToken, $dateOptions): int {
    if ($activeBookingId !== null) {
        $existing = $repo->getFullBooking($activeBookingId, $ownerToken);
        if ($existing !== null) {
            return $activeBookingId;
        }
    }
    $def = $repo->getDefaultFlight();
    if ($def === null) {
        redirect_to('search');
    }
    $id = $repo->createOrUpdateDraftBooking($ownerToken, (int) $def['id'], $dateOptions[14]['iso'], null);
    $_SESSION['active_booking_id'] = $id;
    $_SESSION['search_offset'] = 14;
    $activeBookingId = $id;
    return $id;
};

$addons = $repo->getActiveAddons();
$currentBooking = $activeBookingId !== null ? $repo->getFullBooking($activeBookingId, $ownerToken) : null;

$viewData = [
    'route' => $route,
    'dateOptions' => $dateOptions,
    'addons' => $addons,
    'booking' => $currentBooking,
    'flashToast' => flash_get('toast'),
];

$screenMeta = ['caption' => 'P1 Beranda', 'title' => 'Traveloka', 'subtitle' => 'Prototype Wireframe · Data Ilustrasi', 'back' => null];

switch ($route) {
    case 'home':
        $viewFile = dirname(__DIR__) . '/src/views/home.php';
        break;

    case 'search':
        $selectedOffset = (int) ($_GET['offset'] ?? ($_SESSION['search_offset'] ?? 14));
        if (!isset($dateOptions[$selectedOffset])) {
            $selectedOffset = 14;
        }
        $viewData['selectedOffset'] = $selectedOffset;
        $screenMeta = ['caption' => 'P2 Pencarian Tiket Pesawat', 'title' => 'Pencarian Tiket Pesawat', 'back' => route_url('home')];
        $viewFile = dirname(__DIR__) . '/src/views/search.php';
        break;

    case 'results':
        $selectedOffset = (int) ($_GET['offset'] ?? ($_SESSION['search_offset'] ?? 14));
        if (!isset($dateOptions[$selectedOffset])) {
            $selectedOffset = 14;
        }
        $_SESSION['search_offset'] = $selectedOffset;
        $sort = ($_GET['sort'] ?? 'cheapest') === 'earliest' ? 'earliest' : 'cheapest';
        $viewData['selectedOffset'] = $selectedOffset;
        $viewData['sort'] = $sort;
        $viewData['flights'] = $repo->getFlightsByOffset($selectedOffset, $sort);
        $screenMeta = ['caption' => 'P3 Hasil Pencarian', 'title' => 'SUB -> DPS', 'subtitle' => '1 penumpang dewasa · Ekonomi', 'back' => route_url('search', ['offset' => $selectedOffset])];
        $viewFile = dirname(__DIR__) . '/src/views/results.php';
        break;

    case 'detail':
        $flightId = (int) ($_GET['flight_id'] ?? 0);
        $offset = (int) ($_GET['offset'] ?? ($_SESSION['search_offset'] ?? 14));
        if (!isset($dateOptions[$offset])) {
            $offset = 14;
        }
        $flight = $flightId > 0 ? $repo->getFlightById($flightId) : $repo->getDefaultFlight();
        if ($flight === null) {
            redirect_to('results', ['offset' => $offset]);
        }
        $viewData['flight'] = $flight;
        $viewData['selectedOffset'] = $offset;
        $screenMeta = ['caption' => 'P4 Detail Penerbangan', 'title' => 'Detail Penerbangan', 'back' => route_url('results', ['offset' => $offset])];
        $viewFile = dirname(__DIR__) . '/src/views/detail.php';
        break;

    case 'passenger':
        $id = $ensureDraft();
        $booking = $repo->getFullBooking($id, $ownerToken);
        $prefill = $_SESSION['prefill_nara'] ?? [];
        $viewData['booking'] = $booking;
        $viewData['errors'] = flash_get('passenger_errors', []);
        $viewData['old'] = flash_get('passenger_old', [
            'full_name' => $booking['passenger_name'] ?: ($prefill['full_name'] ?? ''),
            'phone' => $booking['passenger_phone'] ?: ($prefill['phone'] ?? ''),
        ]);
        $screenMeta = ['caption' => 'P5 Data Penumpang (Langkah 1)', 'title' => 'Data Penumpang', 'back' => route_url('detail', ['flight_id' => (int) $booking['flight_id'], 'offset' => (int) $booking['flight_date_offset']])];
        $viewFile = dirname(__DIR__) . '/src/views/passenger.php';
        break;

    case 'addons':
        $id = $ensureDraft();
        $booking = $repo->getFullBooking($id, $ownerToken);
        $viewData['booking'] = $booking;
        $screenMeta = ['caption' => 'P6 Layanan Tambahan (Langkah 2)', 'title' => 'Layanan Tambahan (berbayar)', 'back' => route_url('passenger')];
        $viewFile = dirname(__DIR__) . '/src/views/addons.php';
        break;

    case 'addon-detail':
        $addonId = (int) ($_GET['id'] ?? 0);
        $addon = $repo->getAddonById($addonId);
        if ($addon === null) {
            redirect_to('addons');
        }
        $viewData['addon'] = $addon;
        $screenMeta = ['caption' => 'P7 Detail Layanan', 'title' => (string) $addon['name'], 'back' => route_url('addons')];
        $viewFile = dirname(__DIR__) . '/src/views/addon_detail.php';
        break;

    case 'cost-breakdown':
        $id = $ensureDraft();
        $booking = $repo->getFullBooking($id, $ownerToken);
        $fromRoute = ($_GET['from'] ?? 'addons') === 'payment' ? 'payment' : 'addons';
        $viewData['booking'] = $booking;
        $viewData['fromRoute'] = $fromRoute;
        $screenMeta = ['caption' => 'P8 Rincian Biaya', 'title' => 'Rincian Biaya', 'back' => route_url($fromRoute)];
        $viewFile = dirname(__DIR__) . '/src/views/cost_breakdown.php';
        break;

    case 'payment':
        $id = $ensureDraft();
        $repo->ensurePaymentWindow($id, $ownerToken);
        $booking = $repo->getFullBooking($id, $ownerToken);
        $remainingSeconds = 1499;
        if (!empty($booking['payment_expires_at'])) {
            $exp = new DateTimeImmutable((string) $booking['payment_expires_at'], new DateTimeZone('Asia/Jakarta'));
            $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Jakarta'));
            $remainingSeconds = max(0, $exp->getTimestamp() - $now->getTimestamp());
        }
        $viewData['booking'] = $booking;
        $viewData['remainingSeconds'] = $remainingSeconds;
        $viewData['paymentFailedMsg'] = flash_get('payment_failed');
        $screenMeta = ['caption' => 'P9 Pembayaran (Langkah 3)', 'title' => 'Pembayaran', 'back' => route_url('addons')];
        $viewFile = dirname(__DIR__) . '/src/views/payment.php';
        break;

    case 'confirmation':
        $confirmedId = isset($_SESSION['last_confirmed_booking_id'])
            ? (int) $_SESSION['last_confirmed_booking_id']
            : 0;
        $booking = $confirmedId > 0 ? $repo->getFullBooking($confirmedId, $ownerToken) : null;
        if ($booking === null || $booking['status'] !== 'paid') {
            $paid = $repo->getPaidOrdersBySession($ownerToken);
            $booking = $paid[0] ?? null;
        }
        $viewData['booking'] = $booking;
        $screenMeta = ['caption' => 'P10 Konfirmasi Pemesanan', 'title' => 'Konfirmasi Pemesanan', 'back' => null];
        $viewFile = dirname(__DIR__) . '/src/views/confirmation.php';
        break;

    case 'orders':
        $viewData['orders'] = $repo->getPaidOrdersBySession($ownerToken);
        $screenMeta = ['caption' => 'Pesanan Saya', 'title' => 'Pesanan Saya', 'subtitle' => 'Riwayat sesi prototype', 'back' => route_url('home')];
        $viewFile = dirname(__DIR__) . '/src/views/orders.php';
        break;

    case 'profile':
        $prefill = $_SESSION['prefill_nara'] ?? [];
        $viewData['prefill'] = $prefill;
        $screenMeta = ['caption' => 'Profil', 'title' => 'Profil', 'subtitle' => 'Persona prototype (ilustrasi)', 'back' => route_url('home')];
        $viewFile = dirname(__DIR__) . '/src/views/profile.php';
        break;

    case 'help':
        $backRoute = (string) ($_GET['from'] ?? 'home');
        $allowedBack = ['home', 'addons', 'payment', 'confirmation', 'orders', 'profile'];
        $backTarget = in_array($backRoute, $allowedBack, true) ? $backRoute : 'home';
        $viewData['backRoute'] = $backTarget;
        $screenMeta = ['caption' => 'P13 Bantuan', 'title' => 'Bantuan', 'back' => route_url($backTarget)];
        $viewFile = dirname(__DIR__) . '/src/views/help.php';
        break;

    default:
        $viewFile = dirname(__DIR__) . '/src/views/home.php';
        break;
}

require dirname(__DIR__) . '/src/views/layout.php';
