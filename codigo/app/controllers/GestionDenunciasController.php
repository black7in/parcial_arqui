<?php
class GestionDenunciasController {
    private DenunciaModel        $denunciaModel;
    private UsuarioModel         $usuarioModel;
    private GestionDenunciasView $gestionDenunciasView;

    public function __construct() {
        $this->denunciaModel        = new DenunciaModel();
        $this->usuarioModel         = new UsuarioModel();
        $this->gestionDenunciasView = new GestionDenunciasView();
    }

    public function listarDenuncias(): void {
        requireAdmin();
        $denuncias = $this->denunciaModel->obtenerPendientes();
        $this->gestionDenunciasView->mostrarListado($denuncias);
    }

    public function verDetalleDenuncia(int $id): void {
        requireAdmin();
        $denuncia = $this->denunciaModel->buscarPorId($id);
        if (!$denuncia) {
            $this->gestionDenunciasView->mostrarError('Denuncia no encontrada.');
            redirect('gestion_denuncias', 'listarDenuncias');
        }
        $denunciante = $this->usuarioModel->buscarPorId($denuncia['denunciante_id']);
        $denunciado  = $this->usuarioModel->buscarPorId($denuncia['denunciado_id']);
        $this->gestionDenunciasView->mostrarDetalle($denuncia, $denunciante, $denunciado);
    }

    public function desestimar(int $id): void {
        requireAdmin();
        if ($this->denunciaModel->cambiarEstado($id, 'desestimada')) {
            $this->gestionDenunciasView->mostrarMensaje('Denuncia desestimada.');
        } else {
            $this->gestionDenunciasView->mostrarError('No se pudo actualizar la denuncia.');
        }
        redirect('gestion_denuncias', 'listarDenuncias');
    }

    public function sancionar(int $id): void {
        requireAdmin();
        $denuncia = $this->denunciaModel->buscarPorId($id);
        if ($denuncia) {
            $this->denunciaModel->cambiarEstado($id, 'sancionada');
            $this->usuarioModel->cambiarEstado($denuncia['denunciado_id'], 'inactivo');
            $this->gestionDenunciasView->mostrarMensaje('Denuncia sancionada y usuario desactivado.');
        } else {
            $this->gestionDenunciasView->mostrarError('Denuncia no encontrada.');
        }
        redirect('gestion_denuncias', 'listarDenuncias');
    }
}
