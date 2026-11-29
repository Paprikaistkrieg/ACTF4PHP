<?php

/**
 * ============================================================
 * INTERFAZ GARANTIA
 * ============================================================
 * Define el comportamiento para productos que ofrecen garantía.
 */
interface Garantia
{
    public function mostrarGarantia(): void;
}

/**
 * ============================================================
 * INTERFAZ DESCUENTO
 * ============================================================
 * Define el comportamiento para productos que pueden recibir
 * descuentos.
 */
interface Descuento
{
    public function aplicarDescuento(float $porcentaje): void;
}

/**
 * ============================================================
 * CLASE ABSTRACTA PRODUCTO
 * ============================================================
 * Clase padre de todos los productos.
 * Contiene atributos y métodos comunes.
 */
abstract class Producto
{
    protected string $nombre;
    protected float $precio;

    /**
     * Constructor de la clase Producto.
     */
    public function __construct(string $nombre, float $precio)
    {
        $this->nombre = $nombre;
        $this->precio = $precio;
    }

    /**
     * Método abstracto que cada subclase
     * debe implementar de forma diferente.
     */
    abstract public function calcularPrecioFinal(): float;

    /**
     * Método común para mostrar información.
     */
    public function mostrarInfo(): void
    {
        echo "Nombre: {$this->nombre}<br>";
        echo "Precio Base: $" . number_format($this->precio, 2) . "<br>";
    }
}

/**
 * ============================================================
 * CLASE ELECTRONICO
 * ============================================================
 * Hereda de Producto e implementa Garantia.
 */
class Electronico extends Producto implements Garantia
{
    private int $mesesGarantia;

    public function __construct(
        string $nombre,
        float $precio,
        int $mesesGarantia
    ) {
        parent::__construct($nombre, $precio);
        $this->mesesGarantia = $mesesGarantia;
    }

    /**
     * Aplica IVA del 16%.
     */
    public function calcularPrecioFinal(): float
    {
        return $this->precio * 1.16;
    }

    /**
     * Implementación de la interfaz Garantia.
     */
    public function mostrarGarantia(): void
    {
        echo "Garantía: {$this->mesesGarantia} meses<br>";
    }

    /**
     * Sobrescribe el método heredado.
     */
    public function mostrarInfo(): void
    {
        echo "<strong>Producto Electrónico</strong><br>";

        parent::mostrarInfo();

        $this->mostrarGarantia();

        echo "Precio Final: $" .
            number_format($this->calcularPrecioFinal(), 2)
            . "<br>";
    }
}

/**
 * ============================================================
 * CLASE ALIMENTO
 * ============================================================
 * Hereda de Producto.
 */
class Alimento extends Producto
{
    private string $fechaCaducidad;

    public function __construct(
        string $nombre,
        float $precio,
        string $fechaCaducidad
    ) {
        parent::__construct($nombre, $precio);
        $this->fechaCaducidad = $fechaCaducidad;
    }

    /**
     * El alimento conserva su precio.
     */
    public function calcularPrecioFinal(): float
    {
        return $this->precio;
    }

    public function mostrarInfo(): void
    {
        echo "<strong>Producto Alimenticio</strong><br>";

        parent::mostrarInfo();

        echo "Caducidad: {$this->fechaCaducidad}<br>";

        echo "Precio Final: $" .
            number_format($this->calcularPrecioFinal(), 2)
            . "<br>";
    }
}

/**
 * ============================================================
 * CLASE ROPA
 * ============================================================
 * Hereda de Producto e implementa Descuento.
 */
class Ropa extends Producto implements Descuento
{
    private string $talla;

    public function __construct(
        string $nombre,
        float $precio,
        string $talla
    ) {
        parent::__construct($nombre, $precio);
        $this->talla = $talla;
    }

    /**
     * Implementación de la interfaz Descuento.
     */
    public function aplicarDescuento(float $porcentaje): void
    {
        $this->precio -= ($this->precio * $porcentaje / 100);
    }

    public function calcularPrecioFinal(): float
    {
        return $this->precio;
    }

    public function mostrarInfo(): void
    {
        echo "<strong>Producto de Ropa</strong><br>";

        parent::mostrarInfo();

        echo "Talla: {$this->talla}<br>";

        echo "Precio Final: $" .
            number_format($this->calcularPrecioFinal(), 2)
            . "<br>";
    }
}

/**
 * ============================================================
 * PROGRAMA PRINCIPAL
 * ============================================================
 * Se crean objetos de diferentes clases derivadas
 * para demostrar el polimorfismo.
 */

$laptop = new Electronico(
    "Laptop HP",
    15000,
    24
);

$leche = new Alimento(
    "Leche Entera",
    35,
    "15/12/2027"
);

$playera = new Ropa(
    "Playera Deportiva",
    300,
    "M"
);

/**
 * Se aplica un descuento a la ropa.
 */
$playera->aplicarDescuento(20);

/**
 * POLIMORFISMO
 * Todos los objetos son tratados como Producto.
 */
$productos = [
    $laptop,
    $leche,
    $playera
];

echo "<h2>Demostración de Herencia, Interfaces y Polimorfismo</h2>";

foreach ($productos as $producto) {

    $producto->mostrarInfo();

    echo "<hr>";
}

/**
 * ============================================================
 * PRUEBA DE INTERFAZ
 * ============================================================
 */

echo "<h3>Prueba de Garantía</h3>";

if ($laptop instanceof Garantia) {
    $laptop->mostrarGarantia();
}
?>