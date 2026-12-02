<?php
declare(strict_types=1);

$baseUrl = $argv[1] ?? 'http://localhost:8000';
$jar = tempnam(sys_get_temp_dir(), 'cart');

function request(string $method, string $url, string $jar, array $form = []): array
{
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HEADER => true,
        CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_COOKIEFILE => $jar,
        CURLOPT_COOKIEJAR => $jar,
    ]);

    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($form));
    }

    $response = curl_exec($ch);

    if ($response === false) {
        echo "ОШИБКА  сервер не отвечает: $url\n";
        exit(1);
    }

    $size = (int) curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $status = (int) curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    $headers = substr((string) $response, 0, $size);
    preg_match('/^Location:\s*(\S+)/mi', $headers, $m);

    return ['status' => $status, 'location' => $m[1] ?? '', 'body' => substr((string) $response, $size)];
}

$failed = 0;
$check = function (string $title, bool $ok) use (&$failed): void {
    $failed += $ok ? 0 : 1;
    echo ($ok ? 'OK      ' : 'ОШИБКА  ') . $title . "\n";
};

$r = request('GET', $baseUrl . '/cart', $jar);
$check('новая session: /cart показывает пустую корзину', $r['status'] === 200 && str_contains($r['body'], 'Корзина пуста'));

$r = request('POST', $baseUrl . '/cart/add', $jar, ['product_id' => 1]);
$check('POST /cart/add отвечает redirect на /cart', $r['status'] === 303 && $r['location'] === '/cart');

$r = request('GET', $baseUrl . '/cart', $jar);
$check('после redirect в корзине есть товар и flash', str_contains($r['body'], 'Книга') && str_contains($r['body'], 'добавлен в корзину'));
$check('счётчик в layout равен 1', str_contains($r['body'], 'cart-count">1<'));

$r = request('GET', $baseUrl . '/cart', $jar);
$check('flash показывается один раз', !str_contains($r['body'], 'добавлен в корзину'));

request('POST', $baseUrl . '/cart/add', $jar, ['product_id' => 2]);
request('POST', $baseUrl . '/cart/update', $jar, ['product_id' => 2, 'quantity' => 3]);
$r = request('GET', $baseUrl . '/cart', $jar);
$check('Итого: 900 + 3 × 2 500 = 8 400 ₽', str_contains($r['body'], 'Итого: 8 400'));
$check('счётчик в layout равен 4', str_contains($r['body'], 'cart-count">4<'));

request('POST', $baseUrl . '/cart/update', $jar, ['product_id' => 2, 'quantity' => -1]);
$r = request('GET', $baseUrl . '/cart', $jar);
$check('количество -1 отклонено, сумма прежняя', str_contains($r['body'], 'от 1 до 99') && str_contains($r['body'], 'Итого: 8 400'));

$r = request('POST', $baseUrl . '/cart/add', $jar, ['product_id' => 999, 'return_to' => 'https://evil.example/']);
$check('чужой return_to игнорируется', $r['location'] === '/cart');
$r = request('GET', $baseUrl . '/cart', $jar);
$check('несуществующий товар даёт сообщение об ошибке', str_contains($r['body'], 'нет в каталоге'));

request('POST', $baseUrl . '/cart/remove', $jar, ['product_id' => 2]);
request('POST', $baseUrl . '/cart/remove', $jar, ['product_id' => 1]);
$r = request('GET', $baseUrl . '/cart', $jar);
$check('после удаления всех позиций корзина снова пуста', str_contains($r['body'], 'Корзина пуста'));

$r = request('GET', $baseUrl . '/cart/add', $jar);
$check('GET /cart/add не меняет корзину и даёт 404', $r['status'] === 404);

unlink($jar);
exit($failed === 0 ? 0 : 1);
