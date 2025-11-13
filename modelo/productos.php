<?php
// Modelo/Productos.php
require_once __DIR__ . "/conexion.php";

class Producto {
    public $id;
    public $codigo;
    public $producto;
    public $precio;
    public $cantidad;
    public $errores = [];

    public function __construct($data = []) {
        $this->id       = $data['id']       ?? null;
        $this->codigo   = trim($data['codigo']   ?? '');
        $this->producto = trim($data['producto'] ?? '');
        $this->precio   = $data['precio']   ?? '';
        $this->cantidad = $data['cantidad'] ?? '';
    }

    public function validar() {
        $this->errores = [];

        if ($this->codigo === '') {
            $this->errores['codigo'] = "El código es obligatorio";
        }

        if ($this->producto === '') {
            $this->errores['producto'] = "El nombre del producto es obligatorio";
        }

        if ($this->precio === '' || !is_numeric($this->precio) || $this->precio < 0) {
            $this->errores['precio'] = "El precio debe ser un número positivo";
        }

        if ($this->cantidad === '' || !filter_var($this->cantidad, FILTER_VALIDATE_INT) || $this->cantidad < 0) {
            $this->errores['cantidad'] = "La cantidad debe ser un entero positivo";
        }

        return empty($this->errores);
    }

    public function guardar() {
        if (!$this->validar()) {
            return false;
        }

        $sql = "INSERT INTO productos (codigo, producto, precio, cantidad)
                VALUES (?, ?, ?, ?)";
        $id = DB::insertSeguro($sql, [
            $this->codigo,
            $this->producto,
            $this->precio,
            $this->cantidad
        ]);

        $this->id = $id;
        return $id;
    }

    public function editar() {
        if (!$this->validar()) {
            return false;
        }

        if (!$this->id) {
            $this->errores['id'] = "ID inválido";
            return false;
        }

        $sql = "UPDATE productos 
                SET codigo = ?, producto = ?, precio = ?, cantidad = ?
                WHERE id = ?";
        $filas = DB::updateSeguro($sql, [
            $this->codigo,
            $this->producto,
            $this->precio,
            $this->cantidad,
            $this->id
        ]);

        return $filas > 0;
    }

    public static function buscarPorCodigo($codigo) {
        $sql = "SELECT * FROM productos WHERE codigo = ?";
        $res = DB::query($sql, [$codigo]);
        return count($res) > 0 ? $res[0] : null;
    }

    public static function listarTodos() {
        $sql = "SELECT * FROM productos ORDER BY id DESC";
        return DB::query($sql);
    }
}
