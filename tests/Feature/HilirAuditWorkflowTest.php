<?php

namespace Tests\Feature;

use App\Models\Audit;
use App\Models\Company;
use App\Models\User;
use App\Support\HilirChecklist;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class HilirAuditWorkflowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RoleSeeder::class);
    }

    public function test_creating_hilir_audit_generates_all_39_permenperin_indicators_across_3_principles(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $lead = User::factory()->create(['role' => 'auditor', 'name' => 'Lead Hilir']);
        $company = Company::factory()->create(['name' => 'PT Minyak Sawit Hilir']);

        $this->actingAs($admin)->post(route('audits.store'), [
            'company_id' => $company->id,
            'title' => 'Audit Industri Hilir Tahap 2',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-05',
            'scope_category' => 'hilir',
            'lead_auditor_id' => $lead->id,
        ])->assertRedirect();

        $audit = Audit::where('company_id', $company->id)->latest()->firstOrFail();

        $this->assertTrue($audit->isHilir());
        $this->assertSame('hilir', $audit->ruang_lingkup);
        $this->assertSame(3, $audit->principleCount());
        $this->assertSame(39, $audit->items()->count());
        $this->assertSame(count(HilirChecklist::items()), $audit->items()->count());

        $principleCounts = $audit->items()
            ->get()
            ->groupBy(fn ($item): int => $item->principleNumber())
            ->map->count()
            ->all();

        $this->assertSame([1 => 4, 2 => 29, 3 => 6], $principleCounts);
        $this->assertTrue($audit->items()->where('title', 'like', '2.1.a.1 %')->exists());
        $this->assertTrue($audit->items()->where('title', 'like', '2.1.b.1 %')->exists());
        $this->assertTrue($audit->items()->where('title', 'like', '3.3.1 %')->exists());
    }

    public function test_hilir_assignment_page_shows_only_3_principles_and_rejects_principle_4(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $lead = User::factory()->create(['role' => 'auditor', 'name' => 'Lead Hilir']);
        $auditor = User::factory()->create(['role' => 'auditor', 'name' => 'Auditor Hilir']);
        $company = Company::factory()->create(['name' => 'PT Hilir Sawit']);

        $this->actingAs($admin)->post(route('audits.store'), [
            'company_id' => $company->id,
            'title' => 'Audit Hilir Penugasan',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-05',
            'scope_category' => 'hilir',
            'lead_auditor_id' => $lead->id,
        ])->assertRedirect();

        $audit = Audit::where('company_id', $company->id)->latest()->firstOrFail();

        $this->actingAs($admin)
            ->get(route('audits.assignments.edit', $audit))
            ->assertOk()
            ->assertSee('Prinsip 1–3')
            ->assertSee('KEPATUHAN TERHADAP PERATURAN PERUNDANG-UNDANGAN')
            ->assertSee('KETERTELUSURAN')
            ->assertSee('PENINGKATAN USAHA SECARA BERKELANJUTAN')
            ->assertDontSee('Prinsip 4');

        $this->actingAs($admin)
            ->put(route('audits.assignments.update', $audit), [
                'lead_auditor_id' => $lead->id,
                'team_members_present' => '1',
                'team_members' => [$auditor->id],
                'assignments' => [
                    ['principle' => 4, 'user_id' => $auditor->id],
                ],
            ])
            ->assertSessionHasErrors('assignments.0.principle');

        $this->actingAs($admin)
            ->put(route('audits.assignments.update', $audit), [
                'lead_auditor_id' => $lead->id,
                'team_members_present' => '1',
                'team_members' => [$auditor->id],
                'assignments' => [
                    ['principle' => 1, 'user_id' => $lead->id],
                    ['principle' => 2, 'user_id' => $auditor->id],
                    ['principle' => 3, 'user_id' => $auditor->id],
                ],
            ])
            ->assertRedirect(route('audits.assignments.index'));

        $this->assertDatabaseHas('audit_principle_user', [
            'audit_id' => $audit->id,
            'user_id' => $auditor->id,
            'principle_number' => 2,
        ]);
    }

    public function test_hilir_checklist_supports_verifiers_methods_hasil_non_compliant_tab_and_hulu_keeps_7_principles(): void
    {
        Storage::fake('local');

        $admin = User::factory()->create(['role' => 'admin']);
        $lead = User::factory()->create(['role' => 'auditor']);
        $company = Company::factory()->create([
            'name' => 'PT Oleokimia Nusantara',
            'address' => 'Jl. Industri No. 12, Bekasi',
            'land_area' => 1500,
        ]);

        $this->actingAs($admin)->post(route('audits.store'), [
            'company_id' => $company->id,
            'title' => 'Audit Hilir Lengkap',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-05',
            'scope_category' => 'hilir',
            'lead_auditor_id' => $lead->id,
        ])->assertRedirect();

        $hilirAudit = Audit::where('title', 'Audit Hilir Lengkap')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('audits.show', $hilirAudit))
            ->assertOk()
            ->assertSee('Verifikasi audit Industri Hilir Kelapa Sawit')
            ->assertSee('Prinsip 1 dari 3')
            ->assertSee('Aspek Legalitas')
            ->assertSee('Metode Verifikasi')
            ->assertSee('Tinjauan Dokumen')
            ->assertDontSee('Luasan Lahan')
            ->assertDontSee('Prinsip 4 ·');

        // Verify Principle 2 renders 2.1.a.1 and 2.1.b.1 properly with their criteria and verification method
        $this->actingAs($admin)
            ->get(route('audits.show', ['audit' => $hilirAudit, 'page' => 2]))
            ->assertOk()
            ->assertSee('KETERTELUSURAN')
            ->assertSee('2.1.a')
            ->assertSee('2.1.a.1')
            ->assertSee('2.1.b')
            ->assertSee('2.1.b.1')
            ->assertSee('Tinjauan Dokumen, Wawancara')
            ->assertSee('Tinjauan Dokumen, Wawancara, Observasi');

        // Record hasil audit + evidence + non_compliant status on a Principle 2 indicator
        $indicator = $hilirAudit->items()->where('title', 'like', '2.1.a.1 %')->firstOrFail();

        $this->actingAs($admin)->post(route('audit-items.hasil.store', $indicator), [
            'content' => 'Sertifikat ISPO kebun masih dalam proses perpanjangan.',
            'evidence' => [UploadedFile::fake()->image('sertifikat.jpg')],
        ])->assertRedirect();

        $this->actingAs($admin)->put(route('audit-items.update', $indicator), [
            'status' => 'non_compliant',
            'note' => 'Menunggu sertifikat terbaru dari LS ISPO.',
        ])->assertRedirect();

        $this->actingAs($admin)
            ->get(route('audits.show', ['audit' => $hilirAudit, 'page' => 2]))
            ->assertOk()
            ->assertSee('tab--non-compliant', false)
            ->assertSee('aria-label="Prinsip 2 · 29 indikator, terdapat indikator tidak memenuhi"', false)
            ->assertSee('Sertifikat ISPO kebun masih dalam proses perpanjangan.');

        // Verify Hulu audit still renders all 7 principles on audits.show
        $this->actingAs($admin)->post(route('audits.store'), [
            'company_id' => $company->id,
            'title' => 'Audit Hulu Lengkap',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-05',
            'scope_category' => 'hulu',
            'scope_detail' => 'hulu_kebun',
            'lead_auditor_id' => $lead->id,
        ])->assertRedirect();

        $huluAudit = Audit::where('title', 'Audit Hulu Lengkap')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('audits.show', $huluAudit))
            ->assertOk()
            ->assertSee('Prinsip 1 dari 7')
            ->assertSee('Prinsip 4 ·')
            ->assertSee('Prinsip 7 ·')
            ->assertSee('Luasan Lahan');
    }

    public function test_hilir_report_pdf_and_word_use_permenperin_38_2025_format(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $lead = User::factory()->create(['role' => 'auditor', 'name' => 'Lead Hilir']);
        $company = Company::factory()->create([
            'name' => 'PT Industri Hilir Sawit',
            'address' => 'Kawasan Industri Dumai',
            'land_area' => 500,
        ]);

        $this->actingAs($admin)->post(route('audits.store'), [
            'company_id' => $company->id,
            'title' => 'Audit Hilir Laporan',
            'start_date' => '2026-12-01',
            'end_date' => '2026-12-05',
            'scope_category' => 'hilir',
            'lead_auditor_id' => $lead->id,
        ])->assertRedirect();

        $audit = Audit::where('title', 'Audit Hilir Laporan')->firstOrFail();

        $this->actingAs($admin)
            ->get(route('audits.report', $audit))
            ->assertOk()
            ->assertSee('LAPORAN VERIFIKASI HASIL USAHA INDUSTRI HILIR KELAPA SAWIT')
            ->assertSee('Peraturan Menteri Perindustrian Republik Indonesia Nomor 38 Tahun 2025')
            ->assertSee('2.1.a.1 Indikator')
            ->assertSee('Metode Verifikasi')
            ->assertSee('Tinjauan Dokumen, Wawancara')
            ->assertDontSee('Luasan Lahan')
            ->assertDontSee('Peraturan Menteri Pertanian Nomor 33 Tahun 2025');

        $pdfResponse = $this->actingAs($admin)
            ->get(route('audits.pdf', $audit))
            ->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdfResponse->headers->get('content-type'));

        $wordResponse = $this->actingAs($admin)
            ->get(route('audits.download', $audit))
            ->assertOk();
        $this->assertStringContainsString(
            'application/vnd.openxmlformats-officedocument.wordprocessingml.document',
            (string) $wordResponse->headers->get('content-type'),
        );
    }
}
