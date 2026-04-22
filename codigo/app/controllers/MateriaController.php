<?php
class MateriaController {
    private MateriaModel $materiaModel;
    private MateriaView  $materiaView;

    public function __construct() {
        $this->materiaModel = new MateriaModel();
        $this->materiaView  = new MateriaView();
    }

    public function listarMaterias(): void {
        requireAdmin();
        $materias = $this->materiaModel->obtenerTodas();
        $this->materiaView->mostrarListado($materias);
    }

    public function nuevaMateria(): void {
        requireAdmin();
        $this->materiaView->mostrarFormNueva();
    }

    public function guardarMateria(): void {
        requireAdmin();
        $datos = [
            'sigla'  => strtoupper(trim($_POST['sigla']  ?? '')),
            'nombre' => trim($_POST['nombre'] ?? ''),
        ];

        if (!$this->materiaModel->validarDatos($datos)) {
            $this->materiaView->mostrarError('Sigla y nombre son obligatorios.');
            redirect('materia', 'nuevaMateria');
        }

        if ($this->materiaModel->existeSigla($datos['sigla'])) {
            $this->materiaView->mostrarError('Ya existe una materia con esa sigla.');
            redirect('materia', 'nuevaMateria');
        }

        if ($this->materiaModel->crear($datos)) {
            $this->materiaView->mostrarMensaje('Materia creada correctamente.');
        } else {
            $this->materiaView->mostrarError('No se pudo crear la materia.');
        }
        redirect('materia', 'listarMaterias');
    }

    public function editarMateria(int $id): void {
        requireAdmin();
        $materia = $this->materiaModel->buscarPorId($id);
        if (!$materia) {
            $this->materiaView->mostrarError('Materia no encontrada.');
            redirect('materia', 'listarMaterias');
        }
        $this->materiaView->mostrarFormEditar($materia);
    }

    public function actualizarMateria(): void {
        requireAdmin();
        $datos = [
            'id'     => (int)($_POST['id'] ?? 0),
            'sigla'  => strtoupper(trim($_POST['sigla']  ?? '')),
            'nombre' => trim($_POST['nombre'] ?? ''),
        ];

        if (!$this->materiaModel->validarDatos($datos)) {
            $this->materiaView->mostrarError('Sigla y nombre son obligatorios.');
            redirect('materia', 'editarMateria', $datos['id']);
        }

        if ($this->materiaModel->existeSigla($datos['sigla'], $datos['id'])) {
            $this->materiaView->mostrarError('Ya existe otra materia con esa sigla.');
            redirect('materia', 'editarMateria', $datos['id']);
        }

        if ($this->materiaModel->actualizar($datos)) {
            $this->materiaView->mostrarMensaje('Materia actualizada.');
        } else {
            $this->materiaView->mostrarError('No se pudo actualizar la materia.');
        }
        redirect('materia', 'listarMaterias');
    }
}
