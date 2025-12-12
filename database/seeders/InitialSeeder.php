<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Service;
use App\Models\Booking;
use Illuminate\Support\Facades\Hash;

class InitialSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Users: admin, operator, user
        $admin = User::create([
            'name'=>'Admin',
            'email'=>'admin@example.com',
            'password'=>Hash::make('password'),
            'role'=>'admin',
            'email_verified_at'=>now(),
        ]);

        $operator = User::create([
            'name'=>'Operator',
            'email'=>'operator@example.com',
            'password'=>Hash::make('password'),
            'role'=>'operator',
            'email_verified_at'=>now(),
        ]);

        $user = User::create([
            'name'=>'Regular User',
            'email'=>'user@example.com',
            'password'=>Hash::make('password'),
            'role'=>'user',
            'email_verified_at'=>now(),
        ]);

        // Services
        $svc1 = Service::create(['name'=>'Deluxe Room','type'=>'ruang','price'=>200000]);
        $svc2 = Service::create(['name'=>'Hotel - Kamar Standar','type'=>'hotel','price'=>450000]);
        $svc3 = Service::create(['name'=>'Sewa Kendaraan - Avanza','type'=>'kendaraan','price'=>300000]);

        // Example bookings
        Booking::create([
            'user_id'=>$user->id,
            'service_id'=>$svc1->id,
            'date'=>now()->addDays(3)->toDateString(),
            'time'=>'10:00',
            'status'=>'pending',
            'note'=>'Butuh proyektor',
        ]);
    }
}
