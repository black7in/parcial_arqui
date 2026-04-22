<?php
class OfertaController {
    private OfertaModel  $ofertaModel;
    private MateriaModel $materiaModel;
    private OfertaView   $ofertaView;

    public function __construct() {
        $this->ofertaModel  = new OfertaModel();
        $this->materiaModel = new MateriaModel();
        $this->ofertaView   = new OfertaView();
    }

    public function misOfertas(): void {
        requireAuth();
        $ofertas = $this->ofertaModel->buscarPorUsuario($_SESSION['usuario_id']);
        $this->ofertaView->mostrarMisOfertas($ofertas);
    }

    public function nuevaOferta(): void {
        requireAuth();
        $materias = $this->materiaModel->obtenerActivas();
        $this->ofertaView->mostrarFormNueva($materias);
    }

    public function guardarOferta(): void {
        requireAuth();
        $datos = [
            'usuario_id'     => $_SESSION['usuario_id'],
            'materia_id'     => (int)($_POST['materia_id'] ?? 0),
            'descripcion'    => trim($_POST['descripcion']    ?? ''),
            'precioPersonal' => $_POST['precioPersonal'] !== '' ? (float)$_POST['precioPersonal'] : null,
            'precioGrupal'   => $_POST['precioGrupal']   !== '' ? (float)$_POST['precioGrupal']   : null,
            'maxPersonas'    => $_POST['maxPersonas']    !== '' ? (int)$_POST['maxPersonas']       : null,
        ];

        if (!$this->ofertaModel->validarDatos($datos)) {
            $this->ofertaView->mostrarError('Datos inválidos. Verifica los campos.');
            redirect('oferta', 'nuevaOferta');
        }

        if ($this->ofertaModel->crear($datos)) {
            $this->ofertaView->mostrarMensaje('Oferta publicada correctamente.');
        } else {
            $this->ofertaView->mostrarError('No se pudo guardar. ¿Ya tienes una oferta para esa materia?');
        }
        redirect('oferta', 'misOfertas');
    }

    public function editarOferta(int $id): void {
        requireAuth();
        $oferta = $this->ofertaModel->buscarPorId($id);
        if (!$oferta || $oferta['usuario_id'] != $_SESSION['usuario_id']) {
            $this->ofertaView->mostrarError('Oferta no encontrada.');
            redirect('oferta', 'misOfertas');
        }
        $materias = $this->materiaModel->obtenerActivas();
        $this->ofertaView->mostrarFormEditar($oferta, $materias);
    }

    public function actualizarOferta(): void {
        requireAuth();
        $datos = [
            'id'             => (int)($_POST['id'] ?? 0),
            'usuario_id'     => $_SESSION['usuario_id'],
            'materia_id'     => (int)($_POST['materia_id'] ?? 0),
            'descripcion'    => trim($_POST['descripcion']    ?? ''),
            'precioPersonal' => $_POST['precioPersonal'] !== '' ? (float)$_POST['precioPersonal'] : null,
            'precioGrupal'   => $_POST['precioGrupal']   !== '' ? (float)$_POST['precioGrupal']   : null,
            'maxPersonas'    => $_POST['maxPersonas']    !== '' ? (int)$_POST['maxPersonas']       : null,
        ];

        if (!$this->ofertaModel->validarDatos($datos)) {
            $this->ofertaView->mostrarError('Datos inválidos.');
            redirect('oferta', 'editarOferta', $datos['id']);
        }

        if ($this->ofertaModel->actualizar($datos)) {
            $this->ofertaView->mostrarMensaje('Oferta actualizada.');
        } else {
            $this->ofertaView->mostrarError('No se pudo actualizar la oferta.');
        }
        redirect('oferta', 'misOfertas');
    }

    public function eliminarOferta(int $id): void {
        requireAuth();
        if ($this->ofertaModel->eliminar($id)) {
            $this->ofertaView->mostrarMensaje('Oferta eliminada.');
        } else {
            $this->ofertaView->mostrarError('No se pudo eliminar la oferta.');
        }
        redirect('oferta', 'misOfertas');
    }
}
