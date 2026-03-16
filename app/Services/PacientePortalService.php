<?php

namespace App\Services;

use App\Models\Cita;
use App\Models\Paciente;
use App\Models\Receta;
use App\Models\Recordatorio;
use Illuminate\Database\Eloquent\Collection;

class PacientePortalService
{
    public function __construct(
        private CitaService $citaService,
        private MedicoService $medicoService,
        private RecetaService $recetaService,
        private RecordatorioService $recordatorioService
    ) {}

    public function getMedicos(?int $especialidadId = null): Collection
    {
        return $especialidadId
            ? $this->medicoService->findByEspecialidad($especialidadId)
            : $this->medicoService->getAll();
    }

    public function createCita(Paciente $paciente, array $data): Cita
    {
        $data['paciente_id'] = $paciente->id;
        return $this->citaService->create($data);
    }

    public function getCitas(Paciente $paciente): Collection
    {
        return $this->citaService->getByPaciente($paciente->id);
    }

    public function getCita(Paciente $paciente, int $citaId): ?Cita
    {
        $cita = $this->citaService->find($citaId);
        return $cita && (int) $cita->paciente_id === (int) $paciente->id ? $cita : null;
    }

    public function getRecetas(Paciente $paciente): Collection
    {
        return $this->recetaService->getByPaciente($paciente->id);
    }

    public function getReceta(Paciente $paciente, int $recetaId): ?Receta
    {
        $receta = $this->recetaService->find($recetaId);
        return $receta && (int) $receta->paciente_id === (int) $paciente->id ? $receta : null;
    }

    public function getRecordatorios(Paciente $paciente): Collection
    {
        return $this->recordatorioService->getByPaciente($paciente->id);
    }

    public function getRecordatorio(Paciente $paciente, int $recordatorioId): ?Recordatorio
    {
        $recordatorio = $this->recordatorioService->find($recordatorioId);
        return $recordatorio && (int) $recordatorio->paciente_id === (int) $paciente->id ? $recordatorio : null;
    }
}
