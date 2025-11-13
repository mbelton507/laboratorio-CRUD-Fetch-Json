<?php
// registrar.php
header("Content-Type: application/json; charset=utf-8");

require_once __DIR__ . "/Modelo/Productos.php";

$respuesta = [
    "success" => false,
    "accion"  => null,
    "message" => "Acción no válida",
    "errors"  => [],
    "data"    => null
];

try {
    $accion = $_POST['Accion'] ?? '';
    $respuesta['accion'] = $accion;

    switch ($accion) {
        case 'Guardar':
            $producto = new Producto($_POST);
            if ($producto->guardar()) {
                $respuesta['success'] = true;
                $respuesta['message'] = "Producto guardado correctamente";
                $respuesta['data']    = ["id" => $producto->id];
            } else {
                $respuesta['message'] = "Errores de validación";
                $respuesta['errors']  = $producto->errores;
            }
            break;

        case 'Modificar':
            if (empty($_POST['id'])) {
                $respuesta['message'] = "ID requerido para modificar";
                break;
            }

            $producto = new Producto($_POST);
            if ($producto->editar()) {
                $respuesta['success'] = true;
                $respuesta['message'] = "Producto actualizado correctamente";
            } else {
                $respuesta['message'] = "No se pudo actualizar";
                $respuesta['errors']  = $producto->errores;
            }
            break;

        case 'Buscar':
            $codigo = trim($_POST['codigo'] ?? '');
            if ($codigo === '') {
                $respuesta['message'] = "Debe ingresar un código para buscar";
                break;
            }

            $prod = Producto::buscarPorCodigo($codigo);
            if ($prod) {
                $respuesta['success'] = true;
                $respuesta['message'] = "Producto encontrado";
                $respuesta['data']    = $prod;
            } else {
                $respuesta['message'] = "No se encontró producto con ese código";
            }
            break;

        case 'Listar':
            $lista = Producto::listarTodos();
            $respuesta['success'] = true;
            $respuesta['message'] = "Lista de productos";
            $respuesta['data']    = $lista;
            break;

        default:
            // Acción no válida
            break;
    }

} catch (Exception $e) {
    $respuesta['success'] = false;
    $respuesta['message'] = "Error en el servidor";
    $respuesta['errors']  = ["exception" => $e->getMessage()];
}

echo json_encode($respuesta);
exit;
