<?php

namespace App\Services;

use App\Models\EmploiDuTemps;
use App\Models\Seance;
use Carbon\Carbon;
use Illuminate\Support\Collection;

class EmploiDuTempsTableService
{
    /**
     * Prépare les données pour la table des créneaux
     *
     * @param Collection $emplois Collection d'emplois groupés par jour
     * @param array $joursSemaine Liste des jours de la semaine
     * @param array $periodes Liste des périodes (matin, après-midi)
     * @param int|null $classeId ID de la classe
     * @param bool $actions Si les actions doivent être affichées
     * @return array
     */
    public function prepareTableData(Collection $emplois, array $joursSemaine, array $periodes, ?int $classeId = null, bool $actions = true): array
    {
        $tableData = [];

        foreach ($joursSemaine as $jour) {
            foreach ($periodes as $periodeKey => $periode) {
                $emploi = $this->findEmploiForDayAndPeriod($emplois, $jour, $periodeKey);

                $tableData[] = [
                    'jour' => $jour,
                    'periode' => $periodeKey,
                    'periode_label' => $periode['label'],
                    'heure_debut' => $periode['heure_debut'],
                    'heure_fin' => $periode['heure_fin'],
                    'emploi' => $emploi,
                    'seance' => $emploi ? $this->findSeanceForEmploi($emploi, $periodeKey) : null,
                    'is_new_emploi' => $this->isNewEmploi($emploi),
                    'new_emploi_details' => session('new_emploi_details'),
                    'actions' => $actions,
                    'classe_id' => $classeId,
                ];
            }
        }

        return $tableData;
    }

    /**
     * Trouve l'emploi du temps pour un jour et une période donnés
     *
     * @param Collection $emplois
     * @param string $jour
     * @param string $periode
     * @return EmploiDuTemps|null
     */
    private function findEmploiForDayAndPeriod(Collection $emplois, string $jour, string $periode): ?EmploiDuTemps
    {
        $emploisJour = $emplois->get($jour, collect());

        return $emploisJour->first(function($item) use ($periode) {
            if (!$item || !$item->heure_debut) return false;

            $heureDebut = (int)substr($item->heure_debut, 0, 2);
            $estMatin = $periode === 'matin';

            return $estMatin ? ($heureDebut >= 8 && $heureDebut < 12) : ($heureDebut >= 12 && $heureDebut < 18);
        });
    }

    /**
     * Trouve la séance correspondante pour un emploi du temps
     *
     * @param EmploiDuTemps $emploi
     * @param string $periode
     * @return Seance|null
     */
    private function findSeanceForEmploi(EmploiDuTemps $emploi, string $periode): ?Seance
    {
        // Chercher une séance correspondante pour cette semaine
        $seance = Seance::where('classe_id', $emploi->classe_id)
            ->where('module_id', $emploi->module_id)
            ->where('type', $emploi->type)
            ->whereDate('date_debut', '>=', now()->startOfWeek(1))
            ->whereDate('date_fin', '<=', now()->endOfWeek(5))
            ->first();

        // Si pas de séance exacte, chercher une séance du même type pour cette classe
        if (!$seance) {
            $seance = Seance::where('classe_id', $emploi->classe_id)
                ->where('type', $emploi->type)
                ->whereDate('date_debut', '>=', now()->startOfWeek(1))
                ->whereDate('date_fin', '<=', now()->endOfWeek(5))
                ->first();
        }

        return $seance;
    }

    /**
     * Vérifie si l'emploi est nouveau (basé sur la session)
     *
     * @param EmploiDuTemps|null $emploi
     * @return bool
     */
    private function isNewEmploi(?EmploiDuTemps $emploi): bool
    {
        return session('new_emploi_id') && $emploi && $emploi->id == session('new_emploi_id');
    }

    /**
     * Prépare les périodes par défaut
     *
     * @return array
     */
    public static function getDefaultPeriodes(): array
    {
        return [
            'matin' => ['label' => 'Matin', 'heure_debut' => '09:00', 'heure_fin' => '12:00'],
            'apres_midi' => ['label' => 'Après-midi', 'heure_debut' => '14:00', 'heure_fin' => '17:00'],
        ];
    }

    /**
     * Prépare les jours de la semaine par défaut
     *
     * @return array
     */
    public static function getDefaultJoursSemaine(): array
    {
        return ['lundi', 'mardi', 'mercredi', 'jeudi', 'vendredi'];
    }
}
