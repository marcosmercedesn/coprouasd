<?php

namespace Tests\Feature;

use App\Livewire\Cooperatives;
use App\Livewire\LoanProducts;
use App\Livewire\Loans;
use App\Livewire\Members;
use App\Livewire\Savings;
use App\Livewire\Scores;
use App\Livewire\Users;
use App\Models\Cooperative;
use App\Models\Document;
use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\LoanPaymentMode;
use App\Models\LoanProduct;
use App\Models\Membership;
use App\Models\SavingsAccount;
use App\Models\SavingsTransaction;
use App\Models\User;
use App\Services\CreditWorkflow;
use App\Services\LoanService;
use App\Services\SavingsService;
use App\Services\ScoreService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;
use Livewire\Livewire;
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

    public function test_member_dashboard_excludes_other_applicants_and_inactive_accounts_lose_access(): void
    {
        $member = User::where('email', 'socio1@horizonte.test')->sole();
        $this->actingAs($member)->get('/dashboard')->assertOk()->assertSeeText('Mis ahorros')->assertDontSeeText('María Fernández')->assertDontSeeText('Score 710');

        $cashier = User::where('email', 'caja@horizonte.test')->sole();
        $other = User::where('email', 'caja@progreso.test')->sole();
        $this->actingAs(User::where('email', 'admin@horizonte.test')->sole());
        Livewire::test(Users::class)->call('toggle', $other->id)->assertStatus(404);
        $this->assertTrue($other->fresh()->active);
        Livewire::test(Users::class)->set("roleChanges.{$other->id}", 'auditor')->call('changeStaffRole', $other->id)->assertStatus(404);
        $this->assertSame('cashier', $other->fresh()->role);
        $officer = User::where('email', 'credito@horizonte.test')->sole();
        Livewire::test(Users::class)->set("roleChanges.{$officer->id}", 'auditor')->call('changeStaffRole', $officer->id)->assertHasNoErrors();
        $this->assertSame('auditor', $officer->fresh()->role);
        Livewire::test(Users::class)->call('toggle', $cashier->id)->assertHasNoErrors();
        $this->actingAs($cashier->fresh())->get(route('collections.index'))->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_new_cooperative_administrator_receives_a_single_use_password_setup_link(): void
    {
        $this->actingAs(User::where('role', 'platform_admin')->sole());
        $email = 'new-cooperative@example.test';
        $result = Livewire::test(Cooperatives::class)->set('name', 'Cooperativa Prueba')->set('adminName', 'Admin Prueba')->set('adminEmail', $email)->call('save')->assertHasNoErrors();
        $this->assertSame(1, preg_match('/<input type="url" readonly value="([^"]+)"/', $result->html(), $matches));
        $link = html_entity_decode($matches[1]);
        $admin = User::where('email', $email)->sole();
        $this->assertFalse(Hash::check('Orcodom2026!', $admin->password));
        auth()->logout();
        $this->get($link)->assertOk()->assertHeader('Referrer-Policy', 'no-referrer')->assertSeeText('Configurar contraseña');
        $values = ['email' => $email, 'password' => 'AccesoFicticio!2026', 'password_confirmation' => 'AccesoFicticio!2026'];
        $this->post($link, $values)->assertRedirect(route('login'));
        $this->assertTrue(Hash::check($values['password'], $admin->fresh()->password));
        $this->from($link)->post($link, $values)->assertRedirect($link)->assertSessionHasErrors('email');
    }

    public function test_affiliation_must_be_approved_before_a_member_can_be_invited(): void
    {
        $admin = User::where('email', 'admin@horizonte.test')->sole();
        $this->actingAs($admin);
        $email = 'ficticio@example.test';
        Livewire::test(Members::class)->set('showForm', true)->set('document_number', 'AFFILIATION-TEST-1')
            ->set('first_name', 'Socio')->set('last_name', 'Ficticio')->set('email', $email)->set('monthly_income', '10000')
            ->call('save')->assertHasNoErrors();
        $membership = Membership::whereHas('person', fn ($query) => $query->where('email', $email))->sole();
        $this->assertSame('pending', $membership->status);
        $form = Livewire::test(Users::class)->set('role', 'member')->set('email', $email)->set('membershipId', $membership->id);
        $form->call('save')->assertHasErrors('membershipId');
        $this->post(route('members.status', $membership), ['status' => 'active', 'reason' => 'Afiliación verificada'])->assertRedirect(route('members.show', $membership));
        $form->call('save')->assertHasNoErrors()->assertSeeText('Enlace privado de acceso');
        $this->assertDatabaseHas('users', ['email' => $email, 'person_id' => $membership->person_id, 'cooperative_id' => $admin->cooperative_id, 'role' => 'member']);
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

    public function test_departure_requires_member_request_and_settlement_then_revokes_only_local_access(): void
    {
        $member = User::where('email', 'socio1@horizonte.test')->sole();
        $admin = User::where('email', 'admin@horizonte.test')->sole();
        $otherCooperative = Cooperative::where('slug', 'progreso')->sole();
        Membership::create(['cooperative_id' => $otherCooperative->id, 'person_id' => $member->person_id, 'member_number' => 'SOC-COMPARTIDO', 'status' => 'active']);
        $otherUser = User::factory()->create(['cooperative_id' => $otherCooperative->id, 'person_id' => $member->person_id, 'role' => 'member', 'active' => true]);
        $token = Password::createToken($member);
        $this->actingAs($member);
        $membership = Membership::where('person_id', $member->person_id)->sole();
        $account = $membership->savingsAccounts()->sole();
        $application = $membership->loanApplications()->sole();
        $page = route('members.departure.show', $membership);
        $store = route('members.departure.store', $membership);
        $reason = ['reason' => 'Solicito terminar mi membresía.'];

        $this->get(route('members.show', $membership))->assertOk()->assertSee($page);
        $this->get($page)->assertOk()->assertSeeText('Solicitar desvinculación');
        $this->post($store, $reason)->assertRedirect($page);
        $this->from($page)->post($store, $reason)->assertRedirect($page)->assertSessionHasErrorsIn('departure', ['reason']);
        $departure = $membership->departures()->sole();
        $resolve = route('members.departure.resolve', [$membership, $departure]);
        $decision = ['status' => 'approved', 'confirmed' => '1', 'resolution' => 'Cuentas liquidadas y baja verificada.'];
        $this->post($resolve, $decision)->assertForbidden();

        $this->actingAs(User::where('email', 'admin@progreso.test')->sole())->get($page)->assertNotFound();
        $this->get(route('members.departure.index'))->assertOk()->assertDontSee($page);
        $this->post($resolve, $decision)->assertNotFound();

        $this->actingAs($admin);
        $this->post(route('members.status', $membership), ['status' => 'withdrawn', 'reason' => 'Baja sin revisión'])
            ->assertSessionHasErrorsIn('membershipStatus', ['status']);
        $this->get(route('members'))->assertOk()->assertSee(route('members.departure.index'));
        $this->get(route('members.departure.index'))->assertOk()->assertSee($page);
        $this->get($page)->assertOk()->assertSeeText('Liquida el saldo')->assertSeeText('Resuelve las solicitudes')
            ->assertDontSeeText('Aprobar desvinculación');
        $this->from($page)->post($resolve, $decision)->assertRedirect($page)->assertSessionHasErrorsIn('departure', ['status']);
        $this->assertSame('pending', $departure->fresh()->status);
        $this->assertTrue($member->fresh()->active);

        $this->post(route('loans.applications.update', $application), ['action' => 'cancel', 'reason' => 'Cierre por solicitud de desvinculación.'])
            ->assertRedirect(route('loans.applications.show', $application));
        $this->assertSame('cancelled', $application->fresh()->status);
        $withdrawal = app(SavingsService::class)->post($account, 'withdrawal', (float) $account->balance);
        $this->get($page)->assertOk()->assertSeeText('Aprobar desvinculación');
        $this->from($page)->post($resolve, ['confirmed' => null] + $decision)->assertRedirect($page)->assertSessionHasErrorsIn('departure', ['confirmed']);
        $this->post($resolve, $decision)->assertRedirect($page)->assertSessionHasNoErrors();
        $this->assertSame('withdrawn', $membership->fresh()->status);
        $this->assertSame('approved', $departure->fresh()->status);
        $this->assertSame($admin->id, $departure->fresh()->resolved_by);
        $this->assertDatabaseHas('audit_events', ['action' => 'membership.departure_resolved', 'auditable_id' => $departure->id, 'user_id' => $admin->id]);
        $this->assertFalse($member->fresh()->active);
        $this->assertFalse(Password::tokenExists($member, $token));
        $this->assertTrue($otherUser->fresh()->active);

        Livewire::test(Users::class)->call('toggle', $member->id)->assertHasErrors('userStatus');
        $this->post(route('savings.reverse', ['account' => $account, 'transaction' => $withdrawal]), ['reason' => 'Corrección posterior a la baja'])
            ->assertSessionHasErrors('transaction');
        $this->assertSame('0.00', $account->fresh()->balance);
        $this->actingAs($member->fresh())->get('/dashboard')->assertRedirect(route('login'));
        $this->actingAs($otherUser->fresh())->get('/dashboard')->assertOk();
    }

    public function test_departure_is_blocked_by_disbursed_debt_and_rejection_preserves_membership(): void
    {
        $member = User::where('email', 'socio1@horizonte.test')->sole();
        $this->actingAs(User::where('email', 'admin@horizonte.test')->sole());
        $membership = Membership::where('person_id', $member->person_id)->sole();
        $loan = $this->disburseThroughWorkflow($membership->loanApplications()->sole());
        $account = $membership->savingsAccounts()->sole();
        app(SavingsService::class)->post($account, 'withdrawal', (float) $account->balance);

        $page = route('members.departure.show', $membership);
        $this->actingAs($member)->post(route('members.departure.store', $membership), ['reason' => 'Solicito terminar mi membresía.'])
            ->assertRedirect($page);
        $departure = $membership->departures()->sole();
        $resolve = route('members.departure.resolve', [$membership, $departure]);
        $this->actingAs(User::where('email', 'admin@horizonte.test')->sole());
        $this->get($page)->assertOk()->assertSeeText('Liquida los préstamos con cuotas o saldos pendientes')
            ->assertDontSeeText('Liquida el saldo de todas las cuentas de ahorro')->assertDontSeeText('Resuelve las solicitudes de préstamo');
        $this->from($page)->post($resolve, ['status' => 'approved', 'confirmed' => '1', 'resolution' => 'Verificación de baja'])
            ->assertRedirect($page)->assertSessionHasErrorsIn('departure', ['status']);
        $this->post($resolve, ['status' => 'rejected', 'resolution' => 'Hay un préstamo activo que resolver.'])->assertRedirect($page);
        $this->assertSame('active', $membership->fresh()->status);
        $this->assertSame('rejected', $departure->fresh()->status);
        $this->assertSame('active', $loan->fresh()->status);
        $this->actingAs($member)->get($page)->assertOk()->assertSeeText('Hay un préstamo activo que resolver.');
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

    public function test_closed_savings_rejects_posting_and_an_older_movement_can_be_reversed_once(): void
    {
        $this->actingAs(User::where('email', 'admin@horizonte.test')->sole());
        $account = SavingsAccount::oldest('id')->firstOrFail();
        $service = app(SavingsService::class);
        $key = (string) Str::uuid();
        $deposit = $service->post($account, 'deposit', 25, 'Movimiento de prueba', $key);
        $this->assertSame($deposit->id, $service->post($account, 'deposit', 25, 'Movimiento de prueba', $key)->id);
        for ($i = 0; $i < 20; $i++) {
            $service->post($account, 'deposit', 1);
        }
        $account->update(['status' => 'closed']);
        $detail = route('savings.show', ['account' => $account, 'page' => 2]);
        $reverse = route('savings.reverse', ['account' => $account, 'transaction' => $deposit]);
        $this->get($detail)->assertOk()->assertSee($reverse);
        $this->post($reverse, ['reason' => 'Corrección de caja verificada'])->assertRedirect(route('savings.show', $account));
        $this->from($detail)->post($reverse, ['reason' => 'Corrección duplicada'])->assertSessionHasErrors('transaction');
        $this->assertSame('25.00', $deposit->fresh()->amount);
        $this->assertSame('25.00', $deposit->reversal()->sole()->amount);
        $this->get(route('pdf.savings.receipt', ['account' => $account, 'transaction' => $deposit]))->assertOk()->assertHeader('content-type', 'application/pdf');
        Livewire::test(Savings::class)->set('accountId', $account->id)->set('amount', '10')->call('post')->assertHasErrors('accountId');
    }

    public function test_savings_directory_searches_by_socio_and_account_number_and_resets_pagination(): void
    {
        $this->actingAs(User::where('email', 'admin@horizonte.test')->sole());
        $account = SavingsAccount::with('membership.person')->where('account_number', 'HOR-AHO-00002')->sole();
        $matches = fn ($page) => $page->currentPage() === 1 && $page->pluck('id')->all() === [$account->id];

        Livewire::test(Savings::class)
            ->call('nextPage')
            ->assertViewHas('accounts', fn ($page) => $page->currentPage() === 2)
            ->set('search', '  '.$account->membership->person->first_name.'  '.$account->membership->person->last_name.'  ')
            ->assertViewHas('accounts', $matches)
            ->assertSee(route('savings.show', $account))
            ->set('search', strtolower($account->account_number))
            ->assertViewHas('accounts', $matches)
            ->set('search', $account->membership->member_number)
            ->assertViewHas('accounts', $matches)
            ->set('search', 'PRO-AHO-00001')
            ->assertViewHas('accounts', fn ($page) => $page->isEmpty())
            ->assertSee('No se encontraron cuentas de ahorro.');
    }

    public function test_savings_account_detail_is_linked_from_the_socio_and_shows_all_movements(): void
    {
        $this->actingAs(User::where('email', 'admin@horizonte.test')->sole());
        $account = SavingsAccount::oldest('id')->firstOrFail();
        $other = SavingsAccount::whereKeyNot($account->id)->firstOrFail();
        $initial = $account->transactions()->sole();
        $service = app(SavingsService::class);
        $service->post($other, 'deposit', 500, 'Movimiento de otra cuenta');
        for ($i = 1; $i <= 18; $i++) {
            $service->post($account, 'deposit', 10, 'Depósito de verificación');
        }
        $deposit = $service->post($account, 'deposit', 123.45, 'Aporte extraordinario');
        $reversal = $service->reverse($deposit, 'Corrección de aporte');
        $detail = route('savings.show', $account);

        $this->get(route('members.show', $account->membership))->assertOk()
            ->assertSeeInOrder(['href="'.$detail.'"', 'Ver detalle</a>'], false);
        $this->get($detail)->assertOk()
            ->assertSeeText($account->account_number)->assertSeeText('DOP '.number_format($account->fresh()->balance, 2))
            ->assertSeeText('Historial de movimientos')->assertSee(route('pdf.statement', $account))
            ->assertSeeText('21 movimientos')->assertSeeText($reversal->reference)->assertSeeText('Reverso de '.$deposit->reference)
            ->assertSeeText('Corrección de aporte')->assertDontSeeText('Movimiento de otra cuenta')->assertDontSeeText($initial->reference);
        $this->get(route('savings.show', ['account' => $account, 'page' => 2]))->assertOk()
            ->assertSeeText($initial->reference)->assertSeeText('Página 2 de 2')->assertDontSeeText($reversal->reference);
    }

    public function test_savings_account_directory_and_detail_respect_ownership_and_cooperative_scope(): void
    {
        $member = User::where('email', 'socio1@horizonte.test')->sole();
        $this->actingAs($member);
        $own = SavingsAccount::whereHas('membership', fn ($membership) => $membership->where('person_id', $member->person_id))->sole();
        $other = SavingsAccount::whereKeyNot($own->id)->firstOrFail();

        $this->get(route('savings', ['search' => $own->account_number]))->assertOk()->assertSee(route('savings.show', $own))->assertDontSeeText($other->account_number);
        $this->get(route('savings', ['search' => $other->account_number]))->assertOk()->assertSeeText('No se encontraron cuentas de ahorro.');
        $this->get(route('savings.show', $own))->assertOk();
        $this->get(route('savings.show', $other))->assertNotFound();

        $this->actingAs(User::where('email', 'admin@progreso.test')->sole())->get(route('savings.show', $own))->assertNotFound();
        $this->actingAs(User::where('email', 'credito@horizonte.test')->sole())->get(route('savings.show', $own))->assertForbidden();
    }

    public function test_cashier_can_record_a_withdrawal_once_and_find_its_receipt_and_reversal_status(): void
    {
        $cashier = User::where('email', 'caja@horizonte.test')->sole();
        $this->actingAs($cashier);
        $account = SavingsAccount::oldest('id')->firstOrFail();
        $deposit = $account->transactions()->sole();
        $initialBalance = (float) $account->balance;
        $detail = route('savings.show', $account);
        $page = route('savings.withdrawals.index', $account);
        $store = route('savings.withdrawals.store', $account);

        $this->get(route('savings', ['search' => $account->account_number]))->assertOk()->assertSee($page);
        $this->get($detail)->assertOk()->assertSee($page);
        $form = $this->get($page)->assertOk()->assertSeeText('Confirmar retiro')
            ->assertSeeText('DOP '.number_format($initialBalance, 2))->assertSeeText('Esta cuenta todavía no tiene retiros.');
        $this->assertSame(1, preg_match('/name="submission_key" value="([^"]+)"/', $form->getContent(), $matches));
        $data = ['amount' => '125.75', 'description' => 'Retiro de prueba en caja', 'submission_key' => $matches[1]];

        $this->post($store, $data)->assertRedirect($page)->assertSessionHasNoErrors();
        $withdrawal = $account->transactions()->where('type', 'withdrawal')->sole();
        $this->post($store, $data)->assertRedirect($page)->assertSessionHas('success', "Este retiro ya fue registrado. Referencia: {$withdrawal->reference}.");
        $this->assertSame($initialBalance - 125.75, (float) $account->fresh()->balance);
        $this->assertSame($cashier->id, $withdrawal->user_id);
        $this->assertDatabaseCount('audit_events', 1);
        $this->assertDatabaseHas('audit_events', ['action' => 'savings.withdrawal', 'auditable_id' => $withdrawal->id]);
        $receipt = route('pdf.savings.receipt', ['account' => $account, 'transaction' => $withdrawal]);
        $this->get($page)->assertOk()->assertSee($receipt)->assertSeeText('Retiro de prueba en caja')
            ->assertSeeText($withdrawal->reference)->assertDontSeeText($deposit->reference);
        $this->get($receipt)->assertOk()->assertHeader('content-type', 'application/pdf');

        $this->actingAs(User::where('email', 'admin@horizonte.test')->sole());
        $this->post(route('savings.reverse', ['account' => $account, 'transaction' => $withdrawal]), ['reason' => 'Corrección de retiro en caja'])
            ->assertRedirect($detail);
        $this->get($page)->assertOk()->assertSeeText('Reversado')->assertSeeText($withdrawal->reference);
        $this->assertSame($initialBalance, (float) $account->fresh()->balance);
    }

    public function test_withdrawals_do_not_change_the_balance_for_invalid_amounts_or_inactive_accounts(): void
    {
        $this->actingAs(User::where('email', 'caja@horizonte.test')->sole());
        $account = SavingsAccount::oldest('id')->firstOrFail();
        $initialBalance = $account->balance;
        $page = route('savings.withdrawals.index', $account);
        $store = route('savings.withdrawals.store', $account);
        $data = ['submission_key' => (string) Str::uuid()];

        $this->from($page)->post($store, $data + ['amount' => '1.001'])->assertRedirect($page)->assertSessionHasErrors('amount');
        $this->from($page)->post($store, $data + ['amount' => number_format((float) $initialBalance + 0.01, 2, '.', '')])
            ->assertRedirect($page)->assertSessionHasErrors(['amount' => 'El saldo disponible es insuficiente.']);
        $account->update(['status' => 'closed']);
        $this->get($page)->assertOk()->assertSeeText('Solo se permiten retiros en cuentas y membresías activas.')
            ->assertDontSeeText('Confirmar retiro');
        $this->from($page)->post($store, $data + ['amount' => '1'])->assertRedirect($page)->assertSessionHasErrors('accountId');
        $this->assertSame($initialBalance, $account->fresh()->balance);
        $this->assertFalse($account->transactions()->where('type', 'withdrawal')->exists());
    }

    public function test_withdrawals_exclude_members_and_accounts_in_other_cooperatives(): void
    {
        $member = User::where('email', 'socio1@horizonte.test')->sole();
        $this->actingAs($member);
        $account = SavingsAccount::whereHas('membership', fn ($query) => $query->where('person_id', $member->person_id))->sole();
        $page = route('savings.withdrawals.index', $account);
        $store = route('savings.withdrawals.store', $account);
        $data = ['amount' => '1', 'submission_key' => (string) Str::uuid()];

        $this->get(route('savings.show', $account))->assertOk()->assertDontSee($page);
        $this->get($page)->assertForbidden();
        $this->post($store, $data)->assertForbidden();

        $this->actingAs(User::where('email', 'admin@progreso.test')->sole());
        $this->get($page)->assertNotFound();
        $this->post($store, $data)->assertNotFound();
        $this->assertDatabaseMissing('savings_transactions', ['savings_account_id' => $account->id, 'type' => 'withdrawal']);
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

    public function test_shared_score_requires_member_consent_and_revocation_hides_consolidated_results(): void
    {
        $member = User::where('email', 'socio1@horizonte.test')->sole();
        $otherAdmin = User::where('email', 'admin@progreso.test')->sole();
        $this->actingAs($member);
        $membership = Membership::with('person')->where('person_id', $member->person_id)->sole();
        $localBalance = (float) $membership->savingsAccounts()->sum('balance');
        $other = Membership::create(['person_id' => $member->person_id, 'cooperative_id' => $otherAdmin->cooperative_id, 'member_number' => 'TEST-COMPARTIDO', 'status' => 'active']);
        SavingsAccount::create(['cooperative_id' => $other->cooperative_id, 'membership_id' => $other->id, 'account_number' => 'TEST-SCORE-SHARE', 'balance' => '40000', 'status' => 'active']);
        $scores = app(ScoreService::class);
        $local = $scores->calculate($membership->person);
        $this->assertEquals($localBalance, $local->input_snapshot['savings']);
        $this->assertFalse($local->consolidated);

        Livewire::test(Scores::class)->call('changeConsent', true)->assertSeeText('Alcance consolidado autorizado');
        $global = $scores->calculate($membership->person);
        $this->assertEquals($localBalance + 40000, $global->input_snapshot['savings']);
        $this->actingAs($otherAdmin);
        $otherResult = $scores->calculate($other->person()->firstOrFail());
        $this->assertSame($global->score, $otherResult->score);
        $this->assertSame($global->factors, $otherResult->factors);
        Livewire::test(Scores::class)->set('membershipId', $other->id)->call('consult')->assertSeeText('Alcance consolidado autorizado')->assertDontSee('TEST-SCORE-SHARE')->assertDontSee('40000');

        $this->actingAs($member);
        Livewire::test(Scores::class)->call('changeConsent', false)->assertSeeText('Alcance local de esta cooperativa');
        $this->assertSame($local->id, $scores->visibleResults($membership->fresh('person'))->firstOrFail()->id);
    }

    public function test_approved_score_correction_records_a_new_result_without_overwriting_history(): void
    {
        $member = User::where('email', 'socio1@horizonte.test')->sole();
        $this->actingAs($member);
        $membership = Membership::with('person')->where('person_id', $member->person_id)->sole();
        $baseline = $membership->person->scoreCalculations()->count();
        $profile = route('members.show', $membership);
        $this->post(route('members.corrections.store', $membership), ['kind' => 'score', 'description' => 'Verificar el saldo utilizado por el score.'])->assertRedirect($profile.'#correcciones');
        $request = $membership->correctionRequests()->sole();
        $this->actingAs(User::where('email', 'admin@horizonte.test')->sole())
            ->post(route('members.corrections.resolve', ['membership' => $membership, 'correction' => $request]), [
                'status' => 'approved', 'resolution' => 'Se revisaron las entradas; se solicitó un nuevo cálculo.',
            ])->assertRedirect($profile.'#correcciones');
        $this->assertSame($baseline + 1, $membership->person->scoreCalculations()->count());
        $this->assertSame('approved', $request->fresh()->status);
    }

    public function test_complete_credit_flow_approves_disburses_and_pays(): void
    {
        $officer = User::where('email', 'credito@horizonte.test')->firstOrFail();
        $this->actingAs($officer);
        $application = LoanApplication::where('status', 'submitted')->firstOrFail();
        $loan = $this->disburseThroughWorkflow($application);
        $this->assertCount($application->term_months, $loan->installments);
        $this->assertSame('disbursed', $application->fresh()->status);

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

    public function test_cooperative_admin_can_edit_a_profile_without_changing_the_account_or_membership(): void
    {
        $admin = User::where('email', 'admin@horizonte.test')->sole();
        $member = User::where('email', 'socio1@horizonte.test')->sole();
        $this->actingAs($admin);
        $membership = Membership::where('person_id', $member->person_id)->sole();
        $profile = route('members.show', $membership);
        $data = [
            'document_number' => $membership->person->document_number,
            'first_name' => 'Ana María',
            'last_name' => 'Fernández',
            'email' => 'ana.contacto@example.test',
            'monthly_income' => '45200.75',
            'phone' => '',
        ];

        $this->get($profile)->assertOk()->assertSee('Editar datos del socio');
        $this->from($profile)->put(route('members.update', $membership), $data)->assertRedirect($profile);
        $this->get($profile)->assertSee('Ana María Fernández')->assertSee('ana.contacto@example.test')->assertSee('45,200.75');
        $this->assertDatabaseHas('people', ['id' => $member->person_id, 'phone' => null]);
        $this->assertSame($member->email, $member->fresh()->email);
        $this->assertSame($membership->member_number, $membership->fresh()->member_number);
        $this->assertDatabaseHas('audit_events', ['action' => 'membership.updated', 'auditable_id' => $membership->id, 'user_id' => $admin->id]);

        $other = Membership::whereKeyNot($membership->id)->firstOrFail();
        $this->from($profile)->put(route('members.update', $membership), array_replace($data, [
            'document_number' => $other->person->document_number,
            'monthly_income' => '0.001',
        ]))->assertRedirect($profile)->assertSessionHasErrorsIn('profile', ['document_number', 'monthly_income']);

        Membership::create([
            'cooperative_id' => Cooperative::where('slug', 'progreso')->sole()->id,
            'person_id' => $membership->person_id,
            'member_number' => 'SOC-COMPARTIDO',
        ]);
        $this->get($profile)->assertOk()->assertDontSee('Editar datos del socio');
        $this->put(route('members.update', $membership), $data)->assertForbidden();
    }

    public function test_member_profile_links_related_records_but_keeps_internal_notes_private(): void
    {
        $officer = User::where('email', 'credito@horizonte.test')->sole();
        $auditor = User::where('email', 'auditor@horizonte.test')->sole();
        $member = User::where('email', 'socio1@horizonte.test')->sole();
        $this->actingAs($officer);
        $membership = Membership::where('person_id', $member->person_id)->sole();
        $otherMembership = Membership::whereKeyNot($membership->id)->firstOrFail();
        $account = $membership->savingsAccounts()->sole();
        $profile = route('members.show', $membership);
        $this->get($profile)->assertOk()->assertSeeText('Sin préstamo desembolsado')->assertDontSeeText('Ver detalle');
        $loan = $this->disburseThroughWorkflow($membership->loanApplications()->sole());
        $notes = route('members.notes.store', $membership);
        $body = 'Confirmar <b>teléfono</b> con el socio.';

        $this->post($notes, ['body' => $body])->assertRedirect($profile);
        $this->assertDatabaseHas('membership_notes', ['membership_id' => $membership->id, 'cooperative_id' => $officer->cooperative_id, 'user_id' => $officer->id, 'body' => $body]);
        $this->get($profile)->assertOk()
            ->assertSeeInOrder(['href="'.route('loans.show', $loan).'"', 'Ver detalle</a>'], false)
            ->assertSee($body)->assertDontSee($body, false)
            ->assertDontSee($account->account_number)->assertDontSee('Editar datos del socio');

        $this->actingAs($auditor)->get($profile)->assertOk()->assertSee($body)->assertDontSee('Agregar nota');
        $this->post($notes, ['body' => 'No autorizado'])->assertForbidden();

        $this->actingAs($member)->get(route('members'))->assertOk()->assertSee($profile);
        $this->get($profile)->assertOk()->assertSee($account->account_number)->assertSee($loan->loan_number)
            ->assertDontSee('Notas internas')->assertDontSee($body);
        $this->get(route('members.show', $otherMembership))->assertNotFound();
        $this->post($notes, ['body' => 'No autorizado'])->assertForbidden();
        $this->put(route('members.update', $membership), [])->assertForbidden();

        $this->actingAs(User::where('email', 'admin@progreso.test')->sole())->get($profile)->assertNotFound();
        $this->post($notes, ['body' => 'Otra cooperativa'])->assertNotFound();
        $this->put(route('members.update', $membership), [])->assertNotFound();
    }

    public function test_loan_detail_shows_the_schedule_and_payments_only_to_authorized_viewers(): void
    {
        $admin = User::where('email', 'admin@horizonte.test')->sole();
        $member = User::where('email', 'socio1@horizonte.test')->sole();
        $this->actingAs($admin);
        $membership = Membership::where('person_id', $member->person_id)->sole();
        $otherLoan = Loan::firstOrFail();
        $otherAccount = $otherLoan->application->membership->savingsAccounts()->sole();
        $loan = $this->disburseThroughWorkflow($membership->loanApplications()->sole());
        $payment = app(LoanService::class)->pay($loan, 5000);
        $loan->installments()->latest('number')->firstOrFail()->update(['due_date' => today()->subDay()]);

        $detail = route('loans.show', $loan);
        $this->actingAs($member)->get(route('loans'))->assertOk()->assertSee($detail);
        $this->get($detail)->assertOk()
            ->assertSee($loan->loan_number)->assertSee('Calendario de cuotas')->assertSee('Vencida')
            ->assertSee('Historial de pagos')->assertSee($payment->reference)
            ->assertSee(route('pdf.schedule', $loan));
        $this->get(route('pdf.schedule', $loan))->assertOk()->assertHeader('content-type', 'application/pdf');
        $this->get(route('loans.show', $otherLoan))->assertNotFound();
        $this->get(route('pdf.schedule', $otherLoan))->assertNotFound();
        $this->get(route('pdf.statement', $otherAccount))->assertNotFound();

        $this->actingAs(User::where('email', 'admin@progreso.test')->sole())->get($detail)->assertNotFound();
    }

    public function test_collections_filters_overdue_installments_and_searches_for_a_borrower(): void
    {
        $this->actingAs(User::where('email', 'caja@progreso.test')->sole());
        $foreign = Loan::oldest('id')->firstOrFail();
        $foreign->installments()->where('number', 1)->update(['due_date' => today()->subDay()]);

        $this->actingAs(User::where('email', 'caja@horizonte.test')->sole());
        [$overdue, $current] = Loan::oldest('id')->limit(2)->get();
        $late = $overdue->installments()->where('number', 1)->sole();
        $late->update(['due_date' => today()->subDay(), 'amount_paid' => '100.25', 'status' => 'partial']);
        $cleared = $current->installments()->where('number', 1)->sole();
        $cleared->update([
            'due_date' => today()->subDay(),
            'amount_paid' => $cleared->principal_due + $cleared->interest_due,
            'status' => 'paid',
        ]);
        $current->installments()->where('number', 2)->update(['due_date' => today()]);

        $this->get(route('collections.index', ['due' => 'overdue']))->assertOk()
            ->assertSeeText($overdue->loan_number)->assertSeeText('1 vencida')->assertSeeText('RD$ 8,749.75')
            ->assertDontSeeText($current->loan_number)->assertDontSeeText($foreign->loan_number);
        $this->get(route('collections.index', ['due' => 'current']))->assertOk()
            ->assertSeeText($current->loan_number)->assertDontSeeText($overdue->loan_number);
        $this->get(route('collections.index', ['search' => $current->application->membership->person->full_name]))->assertOk()
            ->assertSeeText($current->loan_number)->assertDontSeeText($overdue->loan_number);
    }

    public function test_cashier_can_pay_from_loan_detail_and_finish_the_payoff_in_collections(): void
    {
        $cashier = User::where('email', 'caja@horizonte.test')->sole();
        $this->actingAs($cashier);
        $loan = Loan::oldest('id')->firstOrFail();
        $first = $loan->installments()->where('number', 1)->sole();
        $firstDue = $first->principal_due + $first->interest_due;
        $payoff = $loan->payoffAmount();
        $detail = route('loans.show', $loan);
        $storeFromDetail = route('loans.payments.store', $loan);
        $filters = ['search' => $loan->loan_number, 'due' => 'current'];
        $collections = route('collections.index', $filters + ['loan' => $loan->id]);
        $storeFromCollections = route('collections.store', ['loan' => $loan] + $filters);

        $this->get(route('loans'))->assertOk()->assertSee('Ir a cobros')->assertDontSee('Confirmar pago');
        $this->get($detail)->assertOk()->assertSee($storeFromDetail)->assertSee('Confirmar pago');
        $this->from($detail)->post($storeFromDetail, ['amount' => '0.001'])->assertRedirect($detail)->assertSessionHasErrors('amount');
        $this->assertSame(0, $loan->payments()->count());

        $firstPayment = number_format($firstDue - 0.01, 2, '.', '');
        $this->post($storeFromDetail, ['amount' => $firstPayment])->assertRedirect($detail);
        $payment = $loan->payments()->sole();
        $this->assertSame($firstPayment, $payment->amount);
        $this->assertSame($first->interest_due, $payment->interest_applied);
        $this->assertSame('partial', $first->fresh()->status);
        $this->get($detail)->assertOk()->assertSeeText($payment->reference);

        $this->get(route('collections.index', $filters))->assertOk()->assertSee($collections.'#registrar-pago');
        $this->get($collections)->assertOk()->assertSee($storeFromCollections)->assertSeeText('Saldo del calendario actual');
        $this->post($storeFromCollections, ['amount' => '999999.99'])->assertRedirect($collections);
        $this->get($collections)->assertOk()->assertSee('Se registró solo el saldo pendiente')->assertSee('El préstamo está saldado.')->assertDontSee('Confirmar pago');
        $this->assertSame($payoff, (float) $loan->payments()->sum('amount'));
        $this->assertSame('paid', $first->fresh()->status);
        $this->assertSame('paid', $loan->fresh()->status);
        $this->assertSame('0.00', $loan->fresh()->outstanding_balance);

        $this->from($detail)->post($storeFromDetail, ['amount' => '100'])->assertRedirect($detail)->assertSessionHasErrors('amount');
        $this->assertSame(2, $loan->payments()->count());
    }

    public function test_collections_and_payment_posts_respect_roles_and_cooperative_scope(): void
    {
        $this->actingAs(User::where('email', 'caja@progreso.test')->sole());
        $foreign = Loan::oldest('id')->firstOrFail();
        $this->actingAs(User::where('email', 'caja@horizonte.test')->sole());
        $this->get(route('collections.index', ['loan' => $foreign->id]))->assertNotFound();
        $this->post(route('collections.store', $foreign), ['amount' => '100'])->assertNotFound();
        $this->post(route('loans.payments.store', $foreign), ['amount' => '100'])->assertNotFound();
        $own = Loan::oldest('id')->firstOrFail();

        $this->actingAs(User::where('email', 'auditor@horizonte.test')->sole());
        $this->get(route('collections.index'))->assertForbidden();
        $this->get(route('loans.show', $own))->assertOk()->assertDontSee('Confirmar pago');
        $this->post(route('collections.store', $own), ['amount' => '100'])->assertForbidden();
        $this->post(route('loans.payments.store', $own), ['amount' => '100'])->assertForbidden();
        $this->assertSame(0, $own->payments()->count());
    }

    public function test_prepayment_clears_amounts_due_and_shortens_the_schedule_without_charging_future_interest(): void
    {
        $this->actingAs(User::where('email', 'caja@horizonte.test')->sole());
        $loan = Loan::oldest('id')->firstOrFail();
        $original = $loan->installments()->orderBy('number')->get();
        $original[0]->update(['due_date' => today()->subDay()]);
        $original[1]->update(['due_date' => today()]);
        $priorPayment = app(LoanService::class)->pay($loan, 1000);
        $detail = route('loans.show', $loan);
        $store = route('loans.payments.store', $loan);

        $this->from($detail)->post($store, ['amount' => '16700.00', 'mode' => 'shorten_term'])
            ->assertRedirect($detail)->assertSessionHasErrors('amount');
        $this->assertSame(1, $loan->payments()->count());
        $this->assertSame('1000.00', $original[0]->fresh()->amount_paid);

        $this->post($store, ['amount' => '36700.00', 'mode' => 'shorten_term'])->assertRedirect($detail);
        $payment = $loan->payments()->latest('id')->firstOrFail();
        $this->assertSame(LoanPaymentMode::ShortenTerm, $payment->mode);
        $this->assertSame('20000.00', $payment->extra_principal);
        $this->assertSame('35000.00', $payment->principal_applied);
        $this->assertSame('1700.00', $payment->interest_applied);
        $this->assertSame('1000.00', $priorPayment->fresh()->interest_applied);
        $this->assertSame('paid', $original[0]->fresh()->status);
        $this->assertSame('paid', $original[1]->fresh()->status);
        $this->assertSame('1350.00', $original[1]->fresh()->interest_due);
        $this->assertSame('55000.00', $loan->fresh()->outstanding_balance);

        $remaining = $loan->unpaidInstallments()->orderBy('number')->get();
        $this->assertCount(7, $remaining);
        $this->assertTrue($remaining->last()->due_date->isBefore($original->last()->due_date));
        $this->assertSame('825.00', $remaining->first()->interest_due);
        $this->assertSame(8850.0, $remaining->first()->principal_due + $remaining->first()->interest_due);
        $this->assertSame(55000.0, (float) $remaining->sum('principal_due'));
        $this->assertSame('0.00', $remaining->first()->amount_paid);
        $this->get($detail)->assertOk()->assertSeeText('Abono extra: RD$ 20,000.00')->assertSeeText('Cuotas pendientes');
    }

    public function test_prepayment_reduces_the_monthly_payment_and_keeps_maturity_and_existing_credits(): void
    {
        $this->actingAs(User::where('email', 'admin@horizonte.test')->sole());
        $loan = Loan::oldest('id')->firstOrFail();
        $loan->installments()->where('number', 1)->update(['due_date' => today()->addDay()]);
        $original = $loan->installments()->orderBy('number')->get();
        $prior = app(LoanService::class)->pay($loan, 2000);
        $collections = route('collections.index', ['loan' => $loan->id]);

        $this->get($collections)->assertOk()->assertSeeText('Abono a capital · Reducir cuota')->assertSeeText('RD$ 89,350.00');
        $this->post(route('collections.store', $loan), ['amount' => '20000.00', 'mode' => 'reduce_payment'])->assertRedirect($collections);

        $payment = $loan->payments()->latest('id')->firstOrFail();
        $this->assertSame(LoanPaymentMode::ReducePayment, $payment->mode);
        $this->assertSame('20000.00', $payment->principal_applied);
        $this->assertSame('0.00', $payment->interest_applied);
        $this->assertSame('69350.00', $loan->fresh()->outstanding_balance);
        $remaining = $loan->unpaidInstallments()->orderBy('number')->get();
        $this->assertSame($original->pluck('due_date')->map->toDateString()->all(), $remaining->pluck('due_date')->map->toDateString()->all());
        $this->assertSame('2000.00', $remaining->first()->amount_paid);
        $this->assertSame($prior->interest_applied, $remaining->first()->interest_due);
        $this->assertEqualsWithDelta(69350.0, $remaining->sum('principal_due') - (float) $prior->principal_applied, 0.001);
        $newMonthlyPayment = $remaining->first()->principal_due + $remaining->first()->interest_due;
        $nextPrincipalBalance = 69350.0 - ($remaining->first()->principal_due - $prior->principal_applied);
        $this->assertEqualsWithDelta(round($nextPrincipalBalance * 0.015, 2), (float) $remaining[1]->interest_due, 0.001);
        $this->assertEqualsWithDelta($newMonthlyPayment, $remaining[1]->principal_due + $remaining[1]->interest_due, 0.001);
        foreach ($remaining as $installment) {
            $this->assertLessThan(8850, $installment->principal_due + $installment->interest_due);
        }
    }

    public function test_early_payoff_does_not_collect_unpaid_future_interest(): void
    {
        $this->actingAs(User::where('email', 'admin@horizonte.test')->sole());
        $loan = Loan::oldest('id')->firstOrFail();
        $loan->installments()->where('number', 1)->update(['due_date' => today()->addDay()]);

        $this->post(route('loans.payments.store', $loan), ['amount' => '100000.00', 'mode' => 'reduce_payment'])
            ->assertRedirect(route('loans.show', $loan));
        $payment = $loan->payments()->sole();
        $this->assertSame('90000.00', $payment->amount);
        $this->assertSame('90000.00', $payment->extra_principal);
        $this->assertSame('0.00', $payment->interest_applied);
        $this->assertSame('paid', $loan->fresh()->status);
        $this->assertSame('0.00', $loan->fresh()->outstanding_balance);
        $this->assertSame(0, $loan->unpaidInstallments()->count());
    }

    public function test_latest_prepayment_can_be_reversed_and_cash_report_shows_both_operations(): void
    {
        $admin = User::where('email', 'admin@horizonte.test')->sole();
        $this->actingAs($admin);
        $loan = Loan::oldest('id')->firstOrFail();
        $first = $loan->installments()->oldest('number')->firstOrFail();
        $first->update(['due_date' => today()->addDay()]);
        $original = $loan->installments()->orderBy('number')->get()->map(fn ($item) => $item->only('number', 'principal_due', 'interest_due', 'amount_paid', 'status'))->all();
        $detail = route('loans.show', $loan);
        $key = (string) Str::uuid();
        $payload = ['amount' => '40000.00', 'mode' => 'shorten_term', 'submission_key' => $key];
        $this->post(route('loans.payments.store', $loan), $payload)->assertRedirect($detail);
        $this->post(route('loans.payments.store', $loan), $payload)->assertRedirect($detail);
        $payment = $loan->payments()->sole();
        $this->assertLessThan(count($original), $loan->installments()->count());
        $reverse = route('loans.payments.reverse', ['loan' => $loan, 'payment' => $payment]);
        $this->get($detail)->assertOk()->assertSee($reverse);
        $this->post($reverse, ['reason' => 'Corrección de caja sobre abono anticipado'])->assertRedirect($detail);
        $this->from($detail)->post($reverse, ['reason' => 'No repetir la corrección'])->assertSessionHasErrors('reversal');
        $this->assertSame('90000.00', $loan->fresh()->outstanding_balance);
        $this->assertEquals($original, $loan->installments()->orderBy('number')->get()->map(fn ($item) => $item->only('number', 'principal_due', 'interest_due', 'amount_paid', 'status'))->all());
        $reversal = $payment->reversal()->sole();
        $filters = ['from' => today()->toDateString(), 'until' => today()->toDateString(), 'actor' => $admin->id];
        $this->get(route('reports.cash', $filters))->assertOk()->assertSeeText($payment->reference)->assertSeeText($reversal->reference)->assertSeeText('RD$ -40,000.00');
        $csv = $this->get(route('reports.cash.export', $filters))->assertOk()->assertDownload()->streamedContent();
        $this->assertStringContainsString($reversal->reference, $csv);
        $this->assertDatabaseHas('audit_events', ['action' => 'loan.payment_reversed', 'auditable_id' => $reversal->id]);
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

    public function test_portfolio_totals_and_csv_include_all_filtered_pages_from_the_same_cooperative(): void
    {
        $otherAdmin = User::where('email', 'admin@progreso.test')->sole();
        $this->actingAs($otherAdmin);
        $foreign = Loan::firstOrFail();
        $foreign->update(['disbursed_at' => '2025-11-05']);
        $foreignPerson = $foreign->application->membership->person;

        $admin = User::where('email', 'admin@horizonte.test')->sole();
        $this->actingAs($admin);
        $source = Loan::oldest('id')->firstOrFail();
        $application = $source->application;
        $person = $application->membership->person;
        $foreignPerson->update(['first_name' => $person->first_name, 'last_name' => $person->last_name]);
        $matching = [];
        for ($i = 1; $i <= 16; $i++) {
            $copy = $application->replicate();
            $copy->save();
            $loan = $source->replicate()->fill([
                'loan_application_id' => $copy->id,
                'loan_number' => "TEST-PRE-$i",
                'principal' => '2000.00',
                'outstanding_balance' => '500.00',
                'disbursed_at' => $i === 1 ? '2025-11-01' : '2025-11-30',
            ]);
            $loan->save();
            $matching[] = $loan;
        }
        foreach ([
            ['loan_number' => 'EXCLUDED-PAID', 'status' => 'paid', 'disbursed_at' => '2025-11-15'],
            ['loan_number' => 'EXCLUDED-DATE', 'disbursed_at' => '2025-12-01'],
        ] as $values) {
            $copy = $application->replicate();
            $copy->save();
            $source->replicate()->fill($values + ['loan_application_id' => $copy->id])->save();
        }
        $differentPerson = Loan::whereKeyNot($source->id)->oldest('id')->firstOrFail();
        $differentPerson->update(['disbursed_at' => '2025-11-10']);

        $filters = ['search' => $person->full_name, 'status' => 'active', 'from' => '2025-11-01', 'until' => '2025-11-30'];
        $this->get(route('reports', $filters))->assertOk()
            ->assertSeeText('16 préstamos')->assertSeeText('RD$ 32,000.00')->assertSeeText('RD$ 8,000.00')
            ->assertSee(route('reports.export', $filters))->assertSee(route('loans.show', $matching[15]))
            ->assertDontSee(route('loans.show', $matching[0]));
        $this->get(route('reports', $filters + ['page' => 2]))->assertOk()
            ->assertSeeText('Página 2 de 2')->assertSee(route('loans.show', $matching[0]));

        $response = $this->actingAs(User::where('email', 'auditor@horizonte.test')->sole())
            ->get(route('reports.export', $filters + ['page' => 2]))
            ->assertOk()
            ->assertHeader('content-type', 'text/csv; charset=UTF-8')
            ->assertDownload();
        $lines = explode("\n", rtrim($response->streamedContent(), "\n"));
        $this->assertSame(['Préstamo', 'Socio', 'Producto', 'Principal (DOP)', 'Saldo actual (DOP)', 'Desembolso', 'Estado'], str_getcsv(array_shift($lines), escape: ''));
        $rows = array_map(fn ($line) => str_getcsv($line, escape: ''), $lines);
        $this->assertSame(array_reverse(array_map(fn ($loan) => $loan->loan_number, $matching)), array_column($rows, 0));
        $this->assertSame(['TEST-PRE-1', $person->full_name, $application->product->name, '2000.00', '500.00', '2025-11-01', 'Activo'], $rows[15]);
    }

    public function test_report_validates_filters_for_both_the_page_and_csv(): void
    {
        $this->actingAs(User::where('email', 'admin@horizonte.test')->sole());

        foreach (['reports', 'reports.export'] as $name) {
            $this->from(route('reports'))->get(route($name, ['from' => '2025-11-30', 'until' => '2025-11-01', 'status' => 'unknown']))
                ->assertRedirect(route('reports'))->assertSessionHasErrors(['until', 'status']);
        }

        $this->get(route('reports', ['until' => '2000-01-01']))->assertOk()->assertSee('No hay préstamos que coincidan');
    }

    public function test_product_limits_and_frozen_terms_apply_through_separate_credit_roles(): void
    {
        $admin = User::where('email', 'admin@horizonte.test')->sole();
        $officer = User::where('email', 'credito@horizonte.test')->sole();
        $cashier = User::where('email', 'caja@horizonte.test')->sole();
        $this->actingAs($admin);
        $data = ['name' => 'Crédito prueba', 'annual_rate' => '18', 'minimum_amount' => '5000', 'maximum_amount' => '100000', 'minimum_term_months' => 6, 'maximum_term_months' => 24, 'active' => true, 'required_documents' => ['identification']];
        Livewire::test(LoanProducts::class)->call('createProduct')->set('product', $data)->call('save')->assertHasNoErrors();
        $product = LoanProduct::where('name', 'Crédito prueba')->sole();
        $membership = Membership::oldest('id')->firstOrFail();
        $this->get(route('loan-products'))->assertOk()->assertSee($product->name);

        $this->actingAs($officer)->get(route('loan-products'))->assertForbidden();
        $form = Livewire::test(Loans::class)->set('membershipId', $membership->id)->set('productId', $product->id)
            ->set('amount', '2500')->set('termMonths', '12')->set('purpose', 'Solicitud de prueba');
        $form->call('submit')->assertHasErrors('amount')->assertSee('El monto debe estar entre');
        $form->set('amount', '10000')->set('termMonths', '3')->call('submit')->assertHasErrors('termMonths');
        $form->set('termMonths', '12')->call('submit')->assertHasErrors('productId')->assertSee('Faltan documentos');
        $form->call('simulate')->assertHasNoErrors()->assertSee('Cuota mensual estimada');
        Document::create(['membership_id' => $membership->id, 'uploaded_by' => $officer->id, 'type' => 'identification', 'name' => 'identificacion.pdf', 'path' => 'fictional.pdf', 'mime_type' => 'application/pdf', 'size' => 1]);
        $form->call('submit')->assertHasNoErrors();
        $application = LoanApplication::where('purpose', 'Solicitud de prueba')->sole();
        $this->assertSame('18.0000', $application->product_terms['annual_rate']);

        $this->actingAs($admin);
        Livewire::test(LoanProducts::class)->call('editProduct', $product->id)->set('product.annual_rate', '24')->set('product.active', false)->call('save')->assertHasNoErrors();
        $this->assertSame(2, $product->fresh()->version);
        $action = route('loans.applications.update', $application);
        $reason = 'Condiciones verificadas en la prueba';
        $this->post($action, ['action' => 'approve', 'reason' => $reason])->assertForbidden();
        $this->actingAs($officer)->post($action, ['action' => 'assess', 'reason' => $reason])->assertRedirect();
        $this->post($action, ['action' => 'approve', 'reason' => $reason])->assertForbidden();
        $this->actingAs($admin)->post($action, ['action' => 'approve', 'reason' => $reason])->assertRedirect();
        $this->assertNull($application->loan()->first());
        $this->post($action, ['action' => 'disburse'])->assertForbidden();
        $this->actingAs($cashier)->post($action, ['action' => 'disburse'])->assertRedirect();
        $this->assertSame('18.0000', $application->loan()->sole()->annual_rate);
        $this->assertSame($officer->id, $application->fresh()->assessed_by);
        $this->assertSame($admin->id, $application->fresh()->decided_by);
        $this->assertSame($cashier->id, $application->fresh()->disbursed_by);
        $this->post($action, ['action' => 'disburse'])->assertForbidden();
    }

    private function disburseThroughWorkflow(LoanApplication $application): Loan
    {
        $initial = auth()->user();
        $workflow = app(CreditWorkflow::class);
        foreach (['assess' => 'loan_officer', 'approve' => 'cooperative_admin', 'disburse' => 'cashier'] as $action => $role) {
            $actor = User::where('cooperative_id', $application->cooperative_id)->where('role', $role)->sole();
            $this->actingAs($actor);
            $workflow->transition($actor, $application, $action, $action === 'disburse' ? null : 'Capacidad verificada');
        }
        $this->actingAs($initial);

        return $application->loan()->sole();
    }
}
