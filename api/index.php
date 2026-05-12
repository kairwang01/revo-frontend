<?php
/**
 * Revo Demo Mock API
 * 
 * A lightweight PHP router that simulates the Revo backend API
 * with realistic static data. No database required.
 * 
 * All endpoints return JSON with CORS headers for local dev.
 */

header('Content-Type: application/json');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, PUT, DELETE, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type, Authorization');

// Handle CORS preflight
if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(204);
    exit;
}

// Parse the request path
$requestUri = $_SERVER['REQUEST_URI'];
$basePath = '/demo/revo/api';
$path = parse_url($requestUri, PHP_URL_PATH);
$path = str_replace($basePath, '', $path);
$path = preg_replace('#^/index\\.php#', '', $path);
$path = rtrim($path, '/');
$method = $_SERVER['REQUEST_METHOD'];
$query = $_GET;

// ── Mock Data ──

$products = [
    [
        'id' => 1,
        'name' => 'iPhone 17 Pro Max',
        'brand' => 'Apple',
        'model' => 'A3301',
        'category' => 'smartphones',
        'price' => 1199.99,
        'originalPrice' => 1749.99,
        'condition' => 'Like New',
        'image' => svgPlaceholder('Apple', 'iPhone 17 Pro Max'),
        'location' => 'Ottawa',
        'storage' => '512GB',
        'color' => 'Deep Blue Titanium',
        'description' => 'iPhone 17 Pro Max in like-new condition. A20 Pro chip, 48MP triple camera with 5x tele. Original box and USB-C cable included. Battery health 99%.',
        'purchaseChannel' => 'Canada',
        'availability' => ['Ottawa', 'Toronto', 'Vancouver'],
    ],
    [
        'id' => 2,
        'name' => 'Samsung Galaxy S25 Ultra',
        'brand' => 'Samsung',
        'model' => 'SM-S938B',
        'category' => 'smartphones',
        'price' => 999.99,
        'originalPrice' => 1599.99,
        'condition' => 'Good',
        'image' => svgPlaceholder('Samsung', 'Galaxy S25 Ultra'),
        'location' => 'Ottawa',
        'storage' => '512GB',
        'color' => 'Titanium Silverblue',
        'description' => 'Galaxy S25 Ultra with S Pen and Galaxy AI suite. Snapdragon 8 Elite for Galaxy. Minor cosmetic wear on the back, all features work perfectly.',
        'purchaseChannel' => 'Canada',
        'availability' => ['Ottawa', 'Edmonton', 'Vancouver'],
    ],
    [
        'id' => 3,
        'name' => 'Google Pixel 10 Pro',
        'brand' => 'Google',
        'model' => 'GZ4VC',
        'category' => 'smartphones',
        'price' => 729.99,
        'originalPrice' => 1099.99,
        'condition' => 'Like New',
        'image' => svgPlaceholder('Google', 'Pixel 10 Pro'),
        'location' => 'Vancouver',
        'storage' => '256GB',
        'color' => 'Moonstone',
        'description' => 'Pixel 10 Pro with Tensor G5 chip and Gemini Nano on-device AI. Pristine condition, includes original USB-C charger.',
        'purchaseChannel' => 'Canada',
        'availability' => ['Vancouver', 'Ottawa'],
    ],
    [
        'id' => 4,
        'name' => 'iPhone 16 Pro',
        'brand' => 'Apple',
        'model' => 'A3081',
        'category' => 'smartphones',
        'price' => 749.99,
        'originalPrice' => 1199.99,
        'condition' => 'Good',
        'image' => svgPlaceholder('Apple', 'iPhone 16 Pro'),
        'location' => 'Edmonton',
        'storage' => '256GB',
        'color' => 'Desert Titanium',
        'description' => 'iPhone 16 Pro with A19 Pro chip, Camera Control button, and Apple Intelligence. Battery health 95%. Light scratches on edges only.',
        'purchaseChannel' => 'Canada',
        'availability' => ['Edmonton', 'Ottawa'],
    ],
    [
        'id' => 5,
        'name' => 'MacBook Pro 14" M4 Pro',
        'brand' => 'Apple',
        'model' => 'MX2H3LL/A',
        'category' => 'laptops',
        'price' => 1799.99,
        'originalPrice' => 2499.99,
        'condition' => 'Like New',
        'image' => svgPlaceholder('Apple', 'MacBook Pro 14" M4 Pro'),
        'location' => 'Ottawa',
        'storage' => '1TB SSD',
        'color' => 'Space Black',
        'description' => 'MacBook Pro M4 Pro with 24GB unified memory. 14-inch Liquid Retina XDR with nano-texture display. Only 18 battery cycles.',
        'purchaseChannel' => 'Canada',
        'availability' => ['Ottawa', 'Toronto', 'Vancouver'],
    ],
    [
        'id' => 6,
        'name' => 'AirPods Pro 3',
        'brand' => 'Apple',
        'model' => 'MTJV3AM/A',
        'category' => 'accessories',
        'price' => 219.99,
        'originalPrice' => 329.99,
        'condition' => 'Like New',
        'image' => svgPlaceholder('Apple', 'AirPods Pro 3'),
        'location' => 'Ottawa',
        'storage' => 'N/A',
        'color' => 'White',
        'description' => 'AirPods Pro 3 with H3 chip, adaptive audio, and live translation. USB-C MagSafe case. Includes all four ear-tip sizes.',
        'purchaseChannel' => 'Canada',
        'availability' => ['Ottawa', 'Edmonton', 'Vancouver'],
    ],
    [
        'id' => 7,
        'name' => 'Samsung Galaxy Z Flip 7',
        'brand' => 'Samsung',
        'model' => 'SM-F761B',
        'category' => 'smartphones',
        'price' => 899.99,
        'originalPrice' => 1299.99,
        'condition' => 'Good',
        'image' => svgPlaceholder('Samsung', 'Galaxy Z Flip 7'),
        'location' => 'Vancouver',
        'storage' => '512GB',
        'color' => 'Mint',
        'description' => 'Galaxy Z Flip7 foldable with large 4.0" cover screen. FlexCam hinge works perfectly. Minimal inner-screen crease (normal for the design).',
        'purchaseChannel' => 'Canada',
        'availability' => ['Vancouver', 'Ottawa'],
    ],
    [
        'id' => 8,
        'name' => 'Apple Watch Ultra 3',
        'brand' => 'Apple',
        'model' => 'MWX73LL/A',
        'category' => 'wearables',
        'price' => 679.99,
        'originalPrice' => 1099.99,
        'condition' => 'Like New',
        'image' => svgPlaceholder('Apple', 'Apple Watch Ultra 3'),
        'location' => 'Ottawa',
        'storage' => '64GB',
        'color' => 'Natural Titanium',
        'description' => 'Apple Watch Ultra 3 with satellite messaging and blood pressure sensor. 49mm titanium case with Trail Loop. Perfect for outdoor adventures.',
        'purchaseChannel' => 'Canada',
        'availability' => ['Ottawa', 'Toronto'],
    ],
    [
        'id' => 9,
        'name' => 'iPad Pro 13" M4',
        'brand' => 'Apple',
        'model' => 'MW2X3LL/A',
        'category' => 'tablets',
        'price' => 1099.99,
        'originalPrice' => 1599.99,
        'condition' => 'Like New',
        'image' => svgPlaceholder('Apple', 'iPad Pro 13" M4'),
        'location' => 'Toronto',
        'storage' => '512GB',
        'color' => 'Space Black',
        'description' => 'iPad Pro 13" with M4 chip and Tandem OLED display. Includes Apple Pencil Pro and Magic Keyboard. Cellular + Wi-Fi.',
        'purchaseChannel' => 'Canada',
        'availability' => ['Toronto', 'Ottawa', 'Vancouver'],
    ],
];

$categories = [
    ['id' => 'smartphones', 'name' => 'Phones', 'icon' => '📱'],
    ['id' => 'laptops', 'name' => 'Laptops', 'icon' => '💻'],
    ['id' => 'wearables', 'name' => 'Watches', 'icon' => '⌚'],
    ['id' => 'accessories', 'name' => 'Accessories', 'icon' => '🎧'],
    ['id' => 'tablets', 'name' => 'Tablets', 'icon' => '📟'],
];

$locations = [
    ['id' => 1, 'name' => 'Ottawa', 'province' => 'Ontario', 'tax_rate' => 0.13],
    ['id' => 2, 'name' => 'Vancouver', 'province' => 'British Columbia', 'tax_rate' => 0.12],
    ['id' => 3, 'name' => 'Edmonton', 'province' => 'Alberta', 'tax_rate' => 0.05],
    ['id' => 4, 'name' => 'Toronto', 'province' => 'Ontario', 'tax_rate' => 0.13],
    ['id' => 5, 'name' => 'Montreal', 'province' => 'Quebec', 'tax_rate' => 0.14975],
];

$tradeinBrands = [
    ['id' => 1, 'name' => 'Apple', 'models' => ['iPhone 17 Pro Max', 'iPhone 17 Pro', 'iPhone 17', 'iPhone 17 Air', 'iPhone 16 Pro Max', 'iPhone 16 Pro', 'iPhone 16', 'iPhone 15 Pro', 'iPhone 15', 'iPhone 14']],
    ['id' => 2, 'name' => 'Samsung', 'models' => ['Galaxy S25 Ultra', 'Galaxy S25+', 'Galaxy S25', 'Galaxy S24 Ultra', 'Galaxy Z Flip7', 'Galaxy Z Fold7', 'Galaxy Z Flip6', 'Galaxy Z Fold6']],
    ['id' => 3, 'name' => 'Google', 'models' => ['Pixel 10 Pro XL', 'Pixel 10 Pro', 'Pixel 10', 'Pixel 9 Pro', 'Pixel 9', 'Pixel 8 Pro', 'Pixel 8a']],
    ['id' => 4, 'name' => 'OnePlus', 'models' => ['OnePlus 13', 'OnePlus 12', 'OnePlus Open']],
    ['id' => 5, 'name' => 'Xiaomi', 'models' => ['Xiaomi 15 Ultra', 'Xiaomi 15 Pro', 'Xiaomi 14 Ultra']],
];

// ── Demo user (for mock auth) ──
$demoUser = [
    'id' => 1,
    'email' => 'demo@revo-app.com',
    'full_name' => 'Demo User',
    'phone_number' => '+1-613-555-0100',
    'role' => 'user',
    'is_admin' => false,
    'created_at' => '2026-01-15T10:00:00Z',
];

// ── Router ──

switch (true) {

    // Health check
    case $path === '/health' || $path === '':
        respond(['status' => 'ok', 'service' => 'revo-demo-mock', 'version' => '2026.05-demo']);
        break;

    // Auth endpoints
    case $path === '/auth/token' && $method === 'POST':
        // Mock login — always succeeds with a fake JWT
        $fakeJwt = base64_encode(json_encode(['alg' => 'HS256'])) . '.' 
            . base64_encode(json_encode(['sub' => 1, 'email' => 'demo@revo-app.com', 'exp' => time() + 86400])) . '.'
            . base64_encode('demo-signature');
        respond(['access_token' => $fakeJwt, 'token_type' => 'bearer']);
        break;

    case $path === '/auth/register' && $method === 'POST':
        respond(['message' => 'Registration successful', 'user' => $demoUser]);
        break;

    case $path === '/auth/me' && $method === 'GET':
        respond($demoUser);
        break;

    case $path === '/auth/logout' && $method === 'POST':
        respond(['message' => 'Logged out successfully']);
        break;

    case $path === '/auth/google' && $method === 'POST':
        $fakeJwt = base64_encode(json_encode(['alg' => 'HS256'])) . '.'
            . base64_encode(json_encode(['sub' => 1, 'email' => 'demo@revo-app.com', 'exp' => time() + 86400])) . '.'
            . base64_encode('demo-signature');
        respond(['access_token' => $fakeJwt, 'token_type' => 'bearer', 'user' => $demoUser]);
        break;

    // Products
    case $path === '/products' && $method === 'GET':
        $filtered = $products;
        if (!empty($query['city'])) {
            $city = $query['city'];
            $filtered = array_values(array_filter($filtered, function($p) use ($city) {
                return in_array($city, $p['availability'] ?? []) || strcasecmp($p['location'], $city) === 0;
            }));
        }
        if (!empty($query['category'])) {
            $cat = $query['category'];
            $filtered = array_values(array_filter($filtered, function($p) use ($cat) {
                return $p['category'] === $cat;
            }));
        }
        if (!empty($query['brand'])) {
            $brand = $query['brand'];
            $filtered = array_values(array_filter($filtered, function($p) use ($brand) {
                return strcasecmp($p['brand'], $brand) === 0;
            }));
        }
        respond($filtered);
        break;

    case preg_match('#^/products/search$#', $path) && $method === 'GET':
        $q = strtolower($query['q'] ?? '');
        $results = array_values(array_filter($products, function($p) use ($q) {
            return strpos(strtolower($p['name']), $q) !== false
                || strpos(strtolower($p['brand']), $q) !== false
                || strpos(strtolower($p['category']), $q) !== false;
        }));
        respond($results);
        break;

    case preg_match('#^/products/deals$#', $path) && $method === 'GET':
        $deals = array_values(array_filter($products, function($p) {
            return $p['originalPrice'] > $p['price'];
        }));
        usort($deals, function($a, $b) {
            return ($b['originalPrice'] - $b['price']) - ($a['originalPrice'] - $a['price']);
        });
        $limit = intval($query['limit'] ?? 10);
        respond(array_slice($deals, 0, $limit));
        break;

    case preg_match('#^/products/(\d+)$#', $path, $matches) && $method === 'GET':
        $id = intval($matches[1]);
        $found = null;
        foreach ($products as $p) {
            if ($p['id'] === $id) { $found = $p; break; }
        }
        if ($found) {
            respond($found);
        } else {
            respond(['detail' => 'Product not found'], 404);
        }
        break;

    // Categories
    case $path === '/categories' && $method === 'GET':
        respond($categories);
        break;

    // Locations
    case $path === '/locations' && $method === 'GET':
        respond($locations);
        break;

    case preg_match('#^/locations/(\d+)$#', $path, $matches) && $method === 'GET':
        $id = intval($matches[1]);
        $found = null;
        foreach ($locations as $loc) {
            if ($loc['id'] === $id) { $found = $loc; break; }
        }
        respond($found ?: ['detail' => 'Location not found'], $found ? 200 : 404);
        break;

    // Cart (stateless mock — returns mock data)
    case $path === '/cart' && $method === 'GET':
        respond(['items' => [], 'total' => 0]);
        break;

    case $path === '/cart/count' && $method === 'GET':
        respond(['count' => 0]);
        break;

    case $path === '/cart/items' && $method === 'POST':
        $body = json_decode(file_get_contents('php://input'), true);
        respond(['message' => 'Item added to cart', 'product_id' => $body['product_id'] ?? null, 'qty' => $body['qty'] ?? 1]);
        break;

    case preg_match('#^/cart/items/(\d+)$#', $path, $matches) && $method === 'PUT':
        respond(['message' => 'Cart item updated']);
        break;

    case preg_match('#^/cart/items/(\d+)$#', $path, $matches) && $method === 'DELETE':
        respond(['message' => 'Item removed from cart']);
        break;

    // Orders
    case $path === '/orders/checkout' && $method === 'POST':
        $orderId = rand(10000, 99999);
        respond([
            'order_id' => $orderId,
            'orderId' => $orderId,
            'status' => 'confirmed',
            'message' => 'Demo order placed successfully',
            'client_secret' => 'demo_cs_' . bin2hex(random_bytes(8)),
        ]);
        break;

    case $path === '/orders/me' && $method === 'GET':
        respond([
            [
                'id' => 10001,
                'order_id' => 10001,
                'status' => 'delivered',
                'total' => 1199.99,
                'subtotal' => 1061.94,
                'tax' => 138.05,
                'shipping_fee' => 0,
                'created_at' => '2026-04-18T14:30:00Z',
                'payment' => ['status' => 'paid'],
                'items' => [
                    ['product_id' => 1, 'title' => 'iPhone 17 Pro Max', 'unit_price' => 1199.99, 'qty' => 1, 'line_total' => 1199.99, 'product' => ['title' => 'iPhone 17 Pro Max', 'image' => $products[0]['image']]],
                ],
            ],
            [
                'id' => 10002,
                'order_id' => 10002,
                'status' => 'shipped',
                'total' => 219.99,
                'subtotal' => 194.68,
                'tax' => 25.31,
                'shipping_fee' => 0,
                'created_at' => '2026-05-02T09:15:00Z',
                'payment' => ['status' => 'paid'],
                'items' => [
                    ['product_id' => 6, 'title' => 'AirPods Pro 3', 'unit_price' => 219.99, 'qty' => 1, 'line_total' => 219.99, 'product' => ['title' => 'AirPods Pro 3', 'image' => $products[5]['image']]],
                ],
            ],
        ]);
        break;

    // Trade-in
    case $path === '/tradein/brands' && $method === 'GET':
        respond($tradeinBrands);
        break;

    case $path === '/tradein/estimate' && $method === 'POST':
        $body = json_decode(file_get_contents('php://input'), true);
        $baseValue = rand(150, 600);
        respond([
            'success' => true,
            'data' => [
                'estimated_value' => $baseValue,
                'currency' => 'CAD',
                'condition_factor' => 0.85,
                'model' => $body['model'] ?? 'Unknown Device',
                'brand' => $body['brand'] ?? 'Unknown',
                'valid_for' => '7 days',
            ],
            'message' => 'Estimate generated for demo purposes.',
        ]);
        break;

    case $path === '/tradein/pickup-requests' && $method === 'POST':
        respond([
            'id' => rand(5000, 9999),
            'status' => 'pending',
            'message' => 'Demo pickup request created',
            'created_at' => date('c'),
        ]);
        break;

    case $path === '/tradein/pickup-requests/me' && $method === 'GET':
        respond([]);
        break;

    case preg_match('#^/tradein/pickup-requests/(\d+)/respond$#', $path) && $method === 'POST':
        respond(['message' => 'Response recorded']);
        break;

    // Admin trade-ins
    case $path === '/admin/tradeins' && $method === 'GET':
        respond([]);
        break;

    case preg_match('#^/admin/tradeins/(\d+)/evaluate$#', $path) && $method === 'PUT':
        respond(['message' => 'Evaluation saved']);
        break;

    case preg_match('#^/admin/tradeins/(\d+)$#', $path) && $method === 'DELETE':
        respond(['message' => 'Trade-in deleted']);
        break;

    // Addresses
    case $path === '/addresses' && $method === 'GET':
        respond([
            [
                'id' => 1,
                'full_name' => 'Demo User',
                'street' => '123 Revo Street',
                'city' => 'Ottawa',
                'province' => 'Ontario',
                'postal_code' => 'K1A 0A6',
                'country' => 'Canada',
                'phone' => '+1-613-555-0100',
                'is_default' => true,
            ],
        ]);
        break;

    case $path === '/addresses' && $method === 'POST':
        respond(['id' => rand(100, 999), 'message' => 'Address saved']);
        break;

    case preg_match('#^/addresses/(\d+)$#', $path) && ($method === 'PUT' || $method === 'DELETE'):
        respond(['message' => 'Address updated']);
        break;

    // Fallback
    default:
        respond(['detail' => 'Endpoint not found: ' . $method . ' ' . $path], 404);
        break;
}

// ── Helpers ──

function respond($data, $status = 200) {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT);
    exit;
}

/**
 * Build a self-contained SVG placeholder for a product card.
 * Encoded as a data: URI so the demo never makes external image requests.
 * Each product gets a deterministic palette + initials based on its brand.
 */
function svgPlaceholder($brand, $name) {
    $palettes = [
        'Apple'   => ['#F3F5F9', '#D7E1F0', '#5E6F88'],
        'Samsung' => ['#EFF3FA', '#C6D2E8', '#37547E'],
        'Google'  => ['#F2F7F3', '#CDE6D4', '#2F6E45'],
        'OnePlus' => ['#FBEFEF', '#E8C8C8', '#7A2A2A'],
        'Xiaomi'  => ['#FFF6EC', '#F1D4A8', '#7A4D14'],
    ];
    $palette = $palettes[$brand] ?? ['#F2F3F5', '#D5D7DB', '#42474D'];
    [$bg, $card, $ink] = $palette;
    $safeName  = htmlspecialchars($name,  ENT_QUOTES | ENT_XML1, 'UTF-8');
    $safeBrand = htmlspecialchars($brand, ENT_QUOTES | ENT_XML1, 'UTF-8');
    $svg = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 400 400'>"
        . "<rect width='400' height='400' rx='32' fill='{$bg}'/>"
        . "<rect x='88' y='52' width='224' height='296' rx='28' fill='{$card}'/>"
        . "<rect x='168' y='78' width='64' height='10' rx='5' fill='{$ink}' opacity='0.35'/>"
        . "<rect x='124' y='118' width='152' height='168' rx='18' fill='{$ink}' opacity='0.18'/>"
        . "<text x='200' y='310' text-anchor='middle' fill='{$ink}' font-family='Inter,Arial,sans-serif' font-size='12' font-weight='600' letter-spacing='2'>" . strtoupper($safeBrand) . "</text>"
        . "<text x='200' y='332' text-anchor='middle' fill='{$ink}' font-family='Inter,Arial,sans-serif' font-size='17' font-weight='700'>{$safeName}</text>"
        . "</svg>";
    return 'data:image/svg+xml;utf8,' . rawurlencode($svg);
}
