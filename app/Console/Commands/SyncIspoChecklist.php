<?php

namespace App\Console\Commands;

use App\Models\Audit;
use App\Support\BioenergiChecklist;
use App\Support\HilirChecklist;
use App\Support\HuluPekebunChecklist;
use App\Support\IspoChecklist;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;

#[Signature('audit:sync-checklist')]
#[Description('Samakan checklist audit untuk semua ruang lingkup agar tampilannya konsisten')]
class SyncIspoChecklist extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $synced = 0;

        foreach (Audit::with('items')->get() as $audit) {
            $checklist = match ($audit->ruang_lingkup) {
                'hilir' => HilirChecklist::class,
                'bioenergi' => BioenergiChecklist::class,
                'hulu_pekebun' => HuluPekebunChecklist::class,
                default => IspoChecklist::class,
            };
            $canonical = $checklist::items();

            if ($canonical === []) {
                $this->error("Checklist ruang lingkup {$audit->ruang_lingkup} belum tersedia.");

                return self::FAILURE;
            }

            if ($audit->items->count() === count($canonical)) {
                continue;
            }

            $checklist::replaceItems($audit);
            $synced++;
        }

        $this->info(sprintf('%d audit disamakan dengan checklist %d indikator.', $synced, count($canonical)));

        return self::SUCCESS;
    }
}
