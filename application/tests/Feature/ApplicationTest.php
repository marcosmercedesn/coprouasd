<?php

namespace Tests\Feature;

use App\Models\Cooperative;
use App\Models\Document;
use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\Membership;
use App\Models\SavingsAccount;
use App\Models\SavingsTransaction;
use App\Models\User;
use App\Services\LoanService;
use App\Services\SavingsService;
use App\Services\ScoreService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ApplicationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/')->assertRedirect('/dashboard');
        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->get('/acceso')->assertOk()->assertSee('Bienvenido de nuevo');
    }

    public function test_platform_admin_command_creates_an_account_without_overwriting_it(): void
    {
        $arguments = ['email' => 'new-admin@orcodom.test', '--name' => 'New Admin'];
        $this->assertSame(0, Artisan::call('orcodom:create-platform-admin', $arguments));
        $password = trim(Artisan::output());
        $admin = User::where('email', $arguments['email'])->sole();

        $this->assertTrue($admin->isPlatformAdmin());
        $this->assertTrue($admin->active);
        $this->assertNull($admin->cooperative_id);
        $this->assertTrue(Hash::check($password, $admin->password));

        $this->assertSame(1, Artisan::call('orcodom:create-platform-admin', $arguments));
        $this->assertTrue(Hash::check($password, $admin->fresh()->password));
    }

    public function test_administrator_can_render_all_operational_pages(): void
    {
        $this->actingAs(User::where('email', 'admin@horizonte.test')->firstOrFail());
        foreach (['/dashboard', '/socios', '/ahorros', '/prestamos', '/score', '/auditoria', '/usuarios', '/documentos', '/reportes'] as $path) {
            $this->get($path)->assertOk();
        }

    }

    public function test_role_middleware_denies_unauthorized_modules(): void
    {
        $cashier = User::where('email', 'caja@horizonte.test')->firstOrFail();
        $this->actingAs($cashier)->get('/auditoria')->assertForbidden();
        $this->actingAs($cashier)->get('/cooperativas')->assertForbidden();
    }

    public function test_tenant_scope_prevents_cross_cooperative_queries(): void
    {
        $user = User::where('email', 'admin@horizonte.test')->firstOrFail();
        $this->actingAs($user);
        $visibleIds = Membership::pluck('cooperative_id')->unique();
        $this->assertCount(1, $visibleIds);
        $this->assertSame($user->cooperative_id, $visibleIds->first());
        $other = Cooperative::where('slug', 'progreso')->firstOrFail();
        $this->assertDatabaseHas('memberships', ['cooperative_id' => $other->id]);
        $this->assertSame(0, Membership::where('cooperative_id', $other->id)->count());
    }

    public function test_savings_are_immutable_and_reversed_with_a_new_entry(): void
    {
        $this->actingAs(User::where('email', 'admin@horizonte.test')->firstOrFail());
        $account = SavingsAccount::firstOrFail();
        $initial = (float) $account->balance;
        $transaction = app(SavingsService::class)->post($account, 'deposit', 1250, 'Prueba automatizada');
        $this->assertSame($initial + 1250, (float) $account->fresh()->balance);
        $reversal = app(SavingsService::class)->reverse($transaction, 'Corrección de prueba');
        $this->assertSame($initial, (float) $account->fresh()->balance);
        $this->assertSame($transaction->id, $reversal->reversal_of_id);
        $this->assertSame(2, SavingsTransaction::whereIn('id', [$transaction->id, $reversal->id])->count());
    }

    public function test_score_is_versioned_and_explainable(): void
    {
        $this->actingAs(User::where('email', 'credito@horizonte.test')->firstOrFail());
        $calculation = app(ScoreService::class)->calculate(Membership::with('person')->firstOrFail()->person);
        $this->assertNotNull($calculation->score_version_id);
        $this->assertIsArray($calculation->factors);
        $this->assertArrayHasKey('cumplimiento', $calculation->factors);
        $this->assertGreaterThanOrEqual(0, $calculation->score);
        $this->assertLessThanOrEqual(1000, $calculation->score);
    }

    public function test_complete_credit_flow_approves_disburses_and_pays(): void
    {
        $officer = User::where('email', 'credito@horizonte.test')->firstOrFail();
        $this->actingAs($officer);
        $application = LoanApplication::where('status', 'submitted')->firstOrFail();
        $loan = app(LoanService::class)->approveAndDisburse($application, 'Capacidad verificada en prueba automatizada');
        $this->assertCount($application->term_months, $loan->installments);
        $this->assertSame('approved', $application->fresh()->status);

        $this->actingAs(User::where('email', 'caja@horizonte.test')->firstOrFail());
        $before = (float) $loan->outstanding_balance;
        $payment = app(LoanService::class)->pay($loan, 5000);
        $this->assertGreaterThan(0, (float) $payment->amount);
        $this->assertLessThan($before, (float) $loan->fresh()->outstanding_balance);
    }

    public function test_member_portal_does_not_render_another_members_identity(): void
    {
        $member = User::where('email', 'socio1@horizonte.test')->firstOrFail();
        $other = Membership::where('person_id', '!=', $member->person_id)->with('person')->firstOrFail();
        $this->actingAs($member)->get('/socios')->assertOk()->assertSee($member->name)->assertDontSee($other->person->full_name);
    }

    public function test_pdf_endpoints_generate_documents(): void
    {
        $this->actingAs(User::where('email', 'admin@horizonte.test')->firstOrFail());
        $this->get(route('pdf.statement', SavingsAccount::firstOrFail()))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->get(route('pdf.schedule', Loan::firstOrFail()))->assertOk()->assertHeader('content-type', 'application/pdf');
    }

    public function test_cross_tenant_document_download_is_not_found(): void
    {
        $otherAdmin = User::where('email', 'admin@progreso.test')->firstOrFail();
        $this->actingAs($otherAdmin);
        $membership = Membership::firstOrFail();
        $document = Document::create([
            'membership_id' => $membership->id,
            'uploaded_by' => $otherAdmin->id,
            'type' => 'identification',
            'name' => 'identificacion.pdf',
            'path' => 'documents/identificacion.pdf',
            'mime_type' => 'application/pdf',
            'size' => 100,
        ]);

        $this->actingAs(User::where('email', 'admin@horizonte.test')->firstOrFail())
            ->get(route('documents.download', $document->id))
            ->assertNotFound();
    }

    public function test_administrator_can_export_tenant_portfolio_report(): void
    {
        $this->actingAs(User::where('email', 'admin@horizonte.test')->firstOrFail())
            ->get(route('reports.export'))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8')
            ->assertDownload();
    }
}
