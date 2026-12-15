<?php
header('Content-Type: application/json; charset=utf-8');
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

function responder(int $estado, array $datos): never
{
    http_response_code($estado);
    echo json_encode($datos, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    responder(405, [
        'error' => [
            'code' => 'METHOD_NOT_ALLOWED',
            'message' => 'Método no permitido'
        ]
    ]);
}

$titulo = $_GET['title'] ?? '';
$empresa = $_GET['company'] ?? '';
$precio = $_GET['price'] ?? null;
$pagina = $_GET['page'] ?? 1;
$limite = $_GET['limit'] ?? 10;

if (!is_string($titulo) || !is_string($empresa)) {
    responder(400, [
        'error' => [
            'code' => 'INVALID_FILTER',
            'message' => 'Los filtros title y company deben ser texto'
        ]
    ]);
}
$titulo = trim($titulo);
$empresa = trim($empresa);

if ($precio !== null) {
    if (!is_numeric($precio) || (float) $precio < 0) {
        responder(400, [
            'error' => [
                'code' => 'INVALID_PRICE',
                'message' => 'El precio debe ser positivo'
            ]
        ]);
    }
    $precio = (float) $precio;
}

$pagina = filter_var($pagina, FILTER_VALIDATE_INT);
if ($pagina === false || $pagina < 1) {
    responder(400, [
        'error' => [
            'code' => 'INVALID_PAGE',
            'message' => 'La página debe ser un número entero mayor que 0'
        ]
    ]);
}

$limite = filter_var($limite, FILTER_VALIDATE_INT);
if ($limite === false || $limite < 1 || $limite > 100) {
    responder(400, [
        'error' => [
            'code' => 'INVALID_LIMIT',
            'message' => 'El límite debe ser un número entero entre 1 y 100'
        ]
    ]);
}

$offset = ($pagina - 1) * $limite;

try {
    $conexion = new mysqli('localhost', 'root', '', 'muebles');
    $conexion->set_charset('utf8mb4');

    $condiciones = [];
    $tipos = '';
    $parametros = [];

    if ($titulo !== '') {
        $condiciones[] = 'title LIKE ?';
        $tipos .= 's';
        $parametros[] = '%' . $titulo . '%';
    }
    if ($empresa !== '') {
        $condiciones[] = 'company = ?';
        $tipos .= 's';
        $parametros[] = $empresa;
    }
    if ($precio !== null) {
        $condiciones[] = 'price <= ?';
        $tipos .= 'd';
        $parametros[] = $precio;
    }

    $where = '';
    if ($condiciones !== []) {
        $where = ' WHERE ' . implode(' AND ', $condiciones);
    }

    $sentencia = $conexion->prepare('SELECT COUNT(*) AS total FROM mobiliario' . $where);
    if ($parametros !== []) {
        $sentencia->bind_param($tipos, ...$parametros);
    }
    $sentencia->execute();
    $total = (int) $sentencia->get_result()->fetch_assoc()['total'];

    $sentencia = $conexion->prepare(
        'SELECT id, title, company, image, price FROM mobiliario' . $where . ' ORDER BY id LIMIT ? OFFSET ?'
    );
    $tipos .= 'ii';
    $parametros[] = $limite;
    $parametros[] = $offset;
    $sentencia->bind_param($tipos, ...$parametros);
    $sentencia->execute();
    $muebles = $sentencia->get_result()->fetch_all(MYSQLI_ASSOC);

    foreach ($muebles as $i => $mueble) {
        $muebles[$i]['id'] = (int) $mueble['id'];
        $muebles[$i]['price'] = (float) $mueble['price'];
    }

    responder(200, [
        'data' => $muebles,
        'pagination' => [
            'page' => $pagina,
            'limit' => $limite,
            'total' => $total,
            'pages' => (int) (($total + $limite - 1) / $limite)
        ]
    ]);
} catch (mysqli_sql_exception $error) {
    error_log($error->getMessage());
    responder(500, [
        'error' => [
            'code' => 'DATABASE_ERROR',
            'message' => 'No se pudo completar la operación'
        ]
    ]);
}
