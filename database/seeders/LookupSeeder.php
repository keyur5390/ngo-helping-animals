<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LookupSeeder extends Seeder
{
    public function run()
    {
        // Kennel sample
        DB::table('kennels')->insert([
            [
                'kennel_code'=>'K-001',
                'species_type'=>'Dog',
                'capacity'=>5,
                'current_occupancy'=>0,
                'location'=>'Block A',
                'size'=>'Medium',
                'features'=>json_encode(['indoor']),
                'status'=>'available',
                'created_at'=>now(),
                'updated_at'=>now()
            ],
            [
                'kennel_code'=>'K-002',
                'species_type'=>'Cat',
                'capacity'=>4,
                'current_occupancy'=>0,
                'location'=>'Block B',
                'size'=>'Small',
                'features'=>json_encode(['indoor']),
                'status'=>'available',
                'created_at'=>now(),
                'updated_at'=>now()
            ]
        ]);

        // Sample calls
        DB::table('calls')->insert([
            [
                'caller_name'=>'Anonymous',
                'caller_phone'=>'',
                'animal_type'=>'Dog',
                'description'=>'Stray dog hit by vehicle',
                'urgency'=>'high',
                'status'=>'new',
                'created_at'=>now(),
                'updated_at'=>now()
            ]
        ]);

        // Admin user
        DB::table('users')->insert([
            'name'=>'Admin',
            'email'=>'admin@example.com',
            'password'=>bcrypt('password'),
            'role'=>'super_admin',
            'created_at'=>now(),
            'updated_at'=>now()
        ]);
    }
}