<?php

namespace Database\Seeders;

use App\Models\HarvestRequest;
use App\Models\Machine;
use App\Models\MachineExpense;
use App\Models\Rental;
use App\Models\User;
use App\Models\VillageTariff;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DemoSupervisorSeeder extends Seeder
{
    public function run(): void
    {
        $supervisor = $this->createUser(
            'maya.supervisor@simpec.test',
            'Maya Lindqvist',
            User::ROLE_SUPERVISOR,
            'Tungkaran',
        );

        $operator = $this->createUser(
            'operator.demo@simpec.test',
            'Ahmad Rizki',
            User::ROLE_OPERATOR,
            'Tungkaran',
        );

        $helper = $this->createUser(
            'pembantu.demo@simpec.test',
            'Siti Nurhaliza',
            User::ROLE_HELPER,
            'Panggung',
        );

        $farmers = [
            $this->createUser('rani.farmer@simpec.test', 'Rani Maharani', User::ROLE_FARMER, 'Tungkaran'),
            $this->createUser('bagus.farmer@simpec.test', 'Bagus Prasetyo', User::ROLE_FARMER, 'Panggung'),
            $this->createUser('nurul.farmer@simpec.test', 'Nurul Hasanah', User::ROLE_FARMER, 'Kramat'),
            $this->createUser('andi.farmer@simpec.test', 'Andi Saputra', User::ROLE_FARMER, 'Penjaratan'),
        ];

        $machine = Machine::query()->updateOrCreate(
            ['unit_code' => 'MCH-001'],
            [
                'name' => 'Combine Harvester',
                'model' => 'Kubota DC-70',
                'status' => Machine::STATUS_AVAILABLE,
                'notes' => 'Unit demo SIMPEC-H',
            ],
        );

        $tariff = VillageTariff::query()->updateOrCreate(
            [
                'village' => 'Tungkaran',
                'effective_from' => now()->startOfYear()->toDateString(),
            ],
            [
                'price_per_bag' => 35000,
                'supervisor_share' => 2000,
                'operator_share' => 5000,
                'helper_share' => 4000,
                'created_by' => $supervisor->id,
            ],
        );

        Rental::query()->where('supervisor_id', $supervisor->id)->where('notes', 'like', 'Demo Supervisor Seeder:%')->delete();
        HarvestRequest::query()->where('notes', 'like', 'Demo Supervisor Seeder:%')->delete();

        HarvestRequest::query()->create([
            'farmer_id' => $farmers[0]->id,
            'village' => 'Tungkaran',
            'preferred_date' => now()->addDays(2)->toDateString(),
            'estimated_kg' => 1800,
            'estimated_bag_count' => 30,
            'notes' => 'Demo Supervisor Seeder: menunggu persetujuan',
            'status' => HarvestRequest::STATUS_PENDING,
        ]);

        HarvestRequest::query()->create([
            'farmer_id' => $farmers[1]->id,
            'village' => 'Panggung',
            'preferred_date' => now()->addDays(4)->toDateString(),
            'estimated_kg' => 2100,
            'estimated_bag_count' => 35,
            'notes' => 'Demo Supervisor Seeder: menunggu persetujuan',
            'status' => HarvestRequest::STATUS_PENDING,
        ]);

        HarvestRequest::query()->create([
            'farmer_id' => $farmers[2]->id,
            'village' => 'Kramat',
            'preferred_date' => now()->toDateString(),
            'estimated_kg' => 2400,
            'estimated_bag_count' => 40,
            'notes' => 'Demo Supervisor Seeder: jadwal hari ini',
            'status' => HarvestRequest::STATUS_SCHEDULED,
            'supervisor_id' => $supervisor->id,
            'operator_id' => $operator->id,
            'helper_id' => $helper->id,
            'machine_id' => $machine->id,
            'scheduled_at' => now()->addHour(),
            'agreed_at' => now()->subDay(),
            'decision_notes' => 'Jadwal demo disepakati',
        ]);

        $rentals = [
            ['farmer' => $farmers[0], 'date' => now()->subDays(45), 'bags' => 42, 'status' => Rental::PAYMENT_UNPAID],
            ['farmer' => $farmers[1], 'date' => now()->subDays(20), 'bags' => 38, 'status' => Rental::PAYMENT_PAID],
            ['farmer' => $farmers[2], 'date' => now()->subDays(10), 'bags' => 30, 'status' => Rental::PAYMENT_PAID],
            ['farmer' => $farmers[3], 'date' => now()->subDays(5), 'bags' => 28, 'status' => Rental::PAYMENT_UNPAID],
        ];

        foreach ($rentals as $index => $data) {
            Rental::query()->create([
                'farmer_id' => $data['farmer']->id,
                'village_tariff_id' => $tariff->id,
                'supervisor_id' => $supervisor->id,
                'operator_id' => $operator->id,
                'helper_id' => $helper->id,
                'machine_id' => $machine->id,
                'created_by' => $supervisor->id,
                'village' => $data['farmer']->desa,
                'harvest_date' => $data['date']->toDateString(),
                'harvest_kg' => $data['bags'] * 60,
                'bag_count' => $data['bags'],
                'price_per_bag' => 35000,
                'total_amount' => $data['bags'] * 35000,
                'payment_status' => $data['status'],
                'paid_by' => $data['status'] === Rental::PAYMENT_PAID ? $supervisor->id : null,
                'paid_at' => $data['status'] === Rental::PAYMENT_PAID ? now()->subDays(2) : null,
                'notes' => 'Demo Supervisor Seeder: penyewaan '.$index,
            ]);
        }

        MachineExpense::query()->where('created_by', $supervisor->id)->where('description', 'like', 'Demo Supervisor Seeder:%')->delete();

        MachineExpense::query()->create([
            'machine_id' => $machine->id,
            'type' => MachineExpense::TYPE_MOBILIZATION,
            'expense_date' => now()->subDay()->toDateString(),
            'amount' => 850000,
            'description' => 'Demo Supervisor Seeder: solar mobilisasi',
            'created_by' => $supervisor->id,
        ]);

        MachineExpense::query()->create([
            'machine_id' => $machine->id,
            'type' => MachineExpense::TYPE_REPAIR,
            'expense_date' => now()->subDays(12)->toDateString(),
            'amount' => 1250000,
            'description' => 'Demo Supervisor Seeder: penggantian rantai',
            'created_by' => $supervisor->id,
        ]);
    }

    private function createUser(string $email, string $name, string $role, string $desa): User
    {
        $user = User::query()->updateOrCreate(
            ['email' => $email],
            [
                'nama_lengkap' => $name,
                'nik' => str_pad((string) abs(crc32($email)), 16, '0'),
                'no_hp' => '628'.substr(str_pad((string) abs(crc32($email)), 10, '0'), 0, 10),
                'desa' => $desa,
                'role' => $role,
                'is_active' => true,
                'email_verified_at' => now(),
                'password' => Hash::make('Demo123456789!'),
            ],
        );

        return $user;
    }
}
