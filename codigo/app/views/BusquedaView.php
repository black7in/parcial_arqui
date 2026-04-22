<?php
class BusquedaView {

    public function mostrarBuscador(array $materias): void {
        $ofertas   = [];
        $buscado   = false;
        $pageTitle = 'Buscar Auxiliaturas';
        include BASE_PATH . '/app/views/busqueda/buscador.php';
    }

    public function mostrarResultados(array $ofertas, array $materias): void {
        $buscado   = true;
        $pageTitle = 'Resultados de Búsqueda';
        include BASE_PATH . '/app/views/busqueda/buscador.php';
    }

    public function mostrarSinResultados(array $materias): void {
        $ofertas   = [];
        $buscado   = true;
        $pageTitle = 'Sin Resultados';
        include BASE_PATH . '/app/views/busqueda/buscador.php';
    }

    public function mostrarDetalleOferta(array $oferta, array $aux): void {
        $pageTitle = 'Detalle de Oferta';
        include BASE_PATH . '/app/views/busqueda/detalle.php';
    }

    public function mostrarError(string $error): void {
        setFlash('error', $error);
    }
}
