<?php

namespace Database\Seeders;

use App\Models\Cooperative;
use App\Models\Installment;
use App\Models\Loan;
use App\Models\LoanApplication;
use App\Models\LoanProduct;
use App\Models\Membership;
use App\Models\Person;
use App\Models\SavingsAccount;
use App\Models\SavingsTransaction;
use App\Models\ScoreCalculation;
use App\Models\ScoreVersion;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::create(['name' => 'Administración ORCODOM', 'email' => 'plataforma@orcodom.test', 'password' => Hash::make('Orcodom2026!'), 'role' => 'platform_admin', 'active' => true]);
        $version = ScoreVersion::create([
            'name' => 'Modelo académico inicial', 'version' => '1.0.0', 'active' => true, 'effective_at' => now(),
            'weights' => ['cumplimiento' => 30, 'capacidad' => 25, 'ahorros' => 20, 'exposicion' => 10, 'estabilidad' => 10, 'resiliencia' => 5],
            'thresholds' => ['critico' => 0, 'bajo' => 400, 'moderado' => 550, 'bueno' => 700, 'excelente' => 850],
        ]);

        foreach ([['Cooperativa Horizonte', 'horizonte'], ['Cooperativa Progreso', 'progreso']] as $tenant => [$name, $slug]) {
            $cooperative = Cooperative::create(['name' => $name, 'slug' => $slug, 'registration_number' => 'REG-'.($tenant + 1), 'status' => 'active']);
            $users = [];
            foreach (['cooperative_admin' => 'Administrador', 'loan_officer' => 'Oficial de crédito', 'cashier' => 'Cajero', 'auditor' => 'Auditor'] as $role => $label) {
                $prefix = ['cooperative_admin' => 'admin', 'loan_officer' => 'credito', 'cashier' => 'caja', 'auditor' => 'auditor'][$role];
                $users[$role] = User::create(['cooperative_id' => $cooperative->id, 'name' => "$label · $name", 'email' => "$prefix@$slug.test", 'password' => Hash::make('Orcodom2026!'), 'role' => $role, 'active' => true]);
            }
            $product = LoanProduct::create(['cooperative_id' => $cooperative->id, 'name' => 'Préstamo personal', 'annual_rate' => 18, 'late_rate' => 2, 'minimum_amount' => 5000, 'maximum_amount' => 500000, 'minimum_term_months' => 3, 'maximum_term_months' => 60, 'active' => true]);

            foreach (['Ana', 'Carlos', 'María', 'José', 'Elena', 'Luis', 'Rosa', 'Miguel', 'Lucía', 'Pedro', 'Carmen', 'Rafael', 'Sofía', 'Mateo', 'Laura', 'Andrés', 'Isabel', 'Javier', 'Patricia', 'Diego', 'Adriana', 'Manuel', 'Valeria', 'Francisco', 'Gabriela'] as $offset => $firstName) {
                $number = $offset + 1;
                $person = Person::create(['document_number' => sprintf('%03d-%07d-%d', $tenant + 1, $number, $number), 'first_name' => $firstName, 'last_name' => $tenant === 0 ? 'Fernández' : 'Ramírez', 'email' => "socio$number@$slug.test", 'phone' => '809-555-'.str_pad((string) $number, 4, '0', STR_PAD_LEFT), 'birth_date' => now()->subYears(25 + $number), 'address' => 'Santo Domingo, República Dominicana', 'monthly_income' => 35000 + $number * 5000]);
                $membership = Membership::create(['cooperative_id' => $cooperative->id, 'person_id' => $person->id, 'member_number' => strtoupper(substr($slug, 0, 3)).'-'.str_pad((string) $number, 5, '0', STR_PAD_LEFT), 'status' => 'active', 'joined_at' => today()->subMonths(3 + $number)]);
                if ($number === 1) {
                    User::create(['cooperative_id' => $cooperative->id, 'person_id' => $person->id, 'name' => $person->full_name, 'email' => $person->email, 'password' => Hash::make('Orcodom2026!'), 'role' => 'member', 'active' => true]);
                }
                $account = SavingsAccount::create(['cooperative_id' => $cooperative->id, 'membership_id' => $membership->id, 'account_number' => strtoupper(substr($slug, 0, 3)).'-AHO-'.str_pad((string) $number, 5, '0', STR_PAD_LEFT), 'balance' => 10000 + $number * 3500, 'status' => 'active']);
                SavingsTransaction::create(['cooperative_id' => $cooperative->id, 'savings_account_id' => $account->id, 'user_id' => $users['cashier']->id, 'reference' => (string) Str::uuid(), 'type' => 'deposit', 'amount' => $account->balance, 'balance_after' => $account->balance, 'description' => 'Balance inicial ficticio', 'effective_at' => now()->subDays($number)]);
                $score = 610 + (($offset % 6) + 1) * 35;
                ScoreCalculation::create(['person_id' => $person->id, 'score_version_id' => $version->id, 'score' => $score, 'category' => $score >= 700 ? 'Bueno' : 'Moderado', 'confidence' => 78, 'factors' => ['cumplimiento' => 80, 'capacidad' => 70, 'ahorros' => 65, 'exposicion' => 85, 'estabilidad' => 60, 'resiliencia' => 55], 'input_snapshot' => ['seeded' => true], 'calculated_at' => now()->subDays(2)]);

                if ($number <= 10) {
                    $approved = $number % 2 === 0;
                    $application = LoanApplication::create(['cooperative_id' => $cooperative->id, 'membership_id' => $membership->id, 'loan_product_id' => $product->id, 'product_terms' => $product->refresh()->terms(), 'amount' => 50000 + $number * 20000, 'term_months' => 12, 'purpose' => 'Mejora del hogar', 'status' => $approved ? 'disbursed' : 'submitted', 'score_snapshot' => 650 + $number * 20, 'recommendation' => 'Evaluación favorable sujeta a revisión humana.']);
                    if ($approved) {
                        $loan = Loan::create(['cooperative_id' => $cooperative->id, 'loan_application_id' => $application->id, 'loan_number' => sprintf('%s-PRE-%05d', strtoupper(substr($slug, 0, 3)), intdiv($number, 2)), 'principal' => $application->amount, 'annual_rate' => 18, 'outstanding_balance' => $application->amount, 'status' => 'active', 'disbursed_at' => today()->subMonth()]);
                        for ($installment = 1; $installment <= 12; $installment++) {
                            Installment::create(['cooperative_id' => $cooperative->id, 'loan_id' => $loan->id, 'number' => $installment, 'due_date' => today()->addMonths($installment - 1), 'principal_due' => round((float) $application->amount / 12, 2), 'interest_due' => round((float) $application->amount * .18 / 12, 2), 'amount_paid' => 0, 'status' => 'pending']);
                        }
                    }
                }
            }
        }
    }
}
