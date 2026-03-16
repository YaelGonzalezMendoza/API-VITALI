<?php

namespace App\Services;

use App\Models\Cita;
use App\Models\Medico;
use App\Models\Receta;
use Illuminate\Database\Eloquent\Collection;

class MedicoPortalService
{
    public function __construct(
        private CitaService $citaService,
        private PacienteService $pacienteService,
        private RecetaService $recetaService
    ) {}

    public function getPacientes(): Collection
    {
        return $this->pacienteService->getAll();
    }

    public function getPacientesConCitas(Medico $medico): Collection
    {
        $citas = $this->citaService->getByMedico($medico->id);
        $pacienteIds = $citas->pluck('paciente_id')->unique()->filter()->values()->all();

        return $this->pacienteService->getByIds($pacienteIds);
    }

    public function getCitas(Medico $medico): Collection
    {
        return $this->citaService->getByMedico($medico->id);
    }

    public function getCita(Medico $medico, int $citaId): ?Cita
    {
        $cita = $this->citaService->find($citaId);
        return $cita && (int) $cita->medico_id === (int) $medico->id ? $cita : null;
    }

    public function actualizarConsulta(Medico $medico, int $citaId, array $data): ?Cita
    {
        $cita = $this->getCita($medico, $citaId);
        return $cita ? $this->citaService->update($cita, $data) : null;
    }

    public function crearReceta(Medico $medico, array $data): ?Receta
    {
        $citaId = $data['cita_id'] ?? null;
        if (! $citaId) {
            return null;
        }

        $cita = $this->citaService->find((int) $citaId);
        if (! $cita || (int) $cita->medico_id !== (int) $medico->id) {
            return null;
        }

        $data['medico_id'] = $medico->id;
        $data['paciente_id'] = $cita->paciente_id;

        return $this->recetaService->create($data);
    }

    public function getRecetas(Medico $medico): Collection
    {
        return $this->recetaService->getByMedico($medico->id);
    }
}
