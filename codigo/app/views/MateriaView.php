<?php
class MateriaView {

    public function mostrarListado(array $materias): void {
        $pageTitle = 'Catálogo de Materias';
        include BASE_PATH . '/app/views/materia/listado.php';
    }

    public function mostrarFormNueva(): void {
        $pageTitle = 'Nueva Materia';
        include BASE_PATH . '/app/views/materia/nueva.php';
    }

    public function mostrarFormEditar(array $materia): void {
        $pageTitle = 'Editar Materia';
        include BASE_PATH . '/app/views/materia/editar.php';
    }

    public function mostrarMensaje(string $msg): void {
        setFlash('success', $msg);
    }

    public function mostrarError(string $error): void {
        setFlash('error', $error);
    }
}
