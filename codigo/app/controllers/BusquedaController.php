<?php
class BusquedaController {
    private OfertaModel  $ofertaModel;
    private MateriaModel $materiaModel;
    private UsuarioModel $usuarioModel;
    private BusquedaView $busquedaView;

    public function __construct() {
        $this->ofertaModel  = new OfertaModel();
        $this->materiaModel = new MateriaModel();
        $this->usuarioModel = new UsuarioModel();
        $this->busquedaView = new BusquedaView();
    }

    public function mostrarBuscador(): void {
        $materias = $this->materiaModel->obtenerActivas();
        $this->busquedaView->mostrarBuscador($materias);
    }

    public function buscarOfertas(): void {
        $materiaId = isset($_GET['materia_id']) && $_GET['materia_id'] !== ''
                     ? (int)$_GET['materia_id'] : null;
        $materias = $this->materiaModel->obtenerActivas();
        $ofertas  = $this->ofertaModel->buscarPorFiltros($materiaId);

        if (empty($ofertas)) {
            $this->busquedaView->mostrarSinResultados($materias);
        } else {
            $this->busquedaView->mostrarResultados($ofertas, $materias);
        }
    }

    public function verDetalleOferta(int $id): void {
        $oferta = $this->ofertaModel->buscarPorId($id);
        if (!$oferta) {
            $this->busquedaView->mostrarError('Oferta no encontrada.');
            redirect('busqueda', 'mostrarBuscador');
        }
        $aux = $this->usuarioModel->buscarPorId($oferta['usuario_id']);
        $this->busquedaView->mostrarDetalleOferta($oferta, $aux);
    }
}
