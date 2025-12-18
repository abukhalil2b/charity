<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Masjed;
use App\Models\Cateprocedure;
use App\Models\Procedure;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        $users = [
            ['name' => 'إبراهيم البيماني', 'email' => 'abukhalil2b@gmail.com', 'password' => Hash::make('abukhalil2b@gmail.com')],
            ['name' => 'حساب مواطن مقدم الطلب', 'email' => 'eng@gmail.com', 'password' => Hash::make('eng@gmail.com')],
            ['name' => 'علي السعيدي', 'email' => 'ali@gmail.com', 'password' => Hash::make('ali@gmail.com')],
            ['name' => 'الوليد بن طالب بن علي الخروصي', 'email' => 'alwalid@gmail.com', 'password' => Hash::make('alwalid@gmail.com')],
            ['name' => '2الوليد بن طالب بن علي الخروصي', 'email' => 'alwalid2@gmail.com', 'password' => Hash::make('alwalid2@gmail.com')],
            ['name' => '3الوليد بن طالب بن علي الخروصي', 'email' => 'alwalid3@gmail.com', 'password' => Hash::make('alwalid3@gmail.com')],
            ['name' => 'عبدالرحمان السيابي', 'email' => 'abdualrahman@gmail.com', 'password' => Hash::make('abdualrahman@gmail.com')],
            ['name' => 'محمد البوسعيدي', 'email' => 'mohamedalbusaidi@gmail.com', 'password' => Hash::make('mohamedalbusaidi@gmail.com')],
            ['name' => 'سلطان الهنائي', 'email' => 'sultanhinai@gmail.com', 'password' => Hash::make('sultanhinai@gmail.com')]
        ];

        foreach ($users as $user) {
            User::create([
                'name' => $user['name'],
                'email' => $user['email'],
                'password' => $user['password']
            ]);
        }

        Masjed::create([
            'name' => 'مسجد سعد بن معاذ',
            'haser_number' => '12345'
        ]);

        Cateprocedure::create([
            'title' => 'سير إجراء جنوب الباطنة',
            'active' => 1
        ]);

        Cateprocedure::create([
            'title' => 'سير إجراء شمال الباطنة',
            'active' => 1
        ]);

        // 1
        $procedures = [
            ['order' => 1, 'title' => 'مقدم الطلب', 'active' => 1, 'cateprocedure_id' => 1, 'assign_id' => NULL, 'job' => 'ask'],
            ['order' => 2, 'title' => 'رئيس قسم الأوقاف وإعمار المساجد ومدارس القرآن الكريم', 'active' => 1, 'cateprocedure_id' => 1, 'assign_id' => 3, 'job' => 'select moderator'],
            ['order' => 3, 'title' => 'المشرف', 'active' => 1, 'cateprocedure_id' => 1, 'assign_id' => NULL, 'job' => 'visit location'],
            ['order' => 4, 'title' => 'رئيس قسم الأوقاف وإعمار المساجد ومدارس القرآن الكريم', 'active' => 1, 'cateprocedure_id' => 1, 'assign_id' => 3, 'job' => 'decision'],
            ['order' => 5, 'title' => ' مدير إدارة الأوقاف والشؤون الدينية بمحافظة جنوب الباطنة', 'active' => 1, 'cateprocedure_id' => 1, 'assign_id' => 5, 'job' => 'decision'],
            ['order' => 6, 'title' => 'مدير دائرة إعمار المساجد ومدارس القرآن الكريم بالمديرية', 'active' => 1, 'cateprocedure_id' => 1, 'assign_id' => 6, 'job' => 'decision on shifting'],
            ['order' => 7, 'title' => 'لجنة إعمار المساجد', 'active' => 1, 'cateprocedure_id' => 1, 'assign_id' => NULL, 'job' => 'decision'],
            ['order' => 8, 'title' => 'الوزير', 'active' => 1, 'cateprocedure_id' => 1, 'assign_id' => 8, 'job' => 'decision'],
            ['order' => 9, 'title' => 'مدير عام الشؤون الإدارية والمالية', 'active' => 1, 'cateprocedure_id' => 1, 'assign_id' => 7, 'job' => 'decision'],
            ['order' => 10, 'title' => 'مدير دائرة الشؤون المالية بالمديرية', 'active' => 1, 'cateprocedure_id' => 1, 'assign_id' => 7, 'job' => 'decision']
        ];

        foreach ($procedures as $procedure) {
            Procedure::create([
                'order' => $procedure['order'],
                'title' => $procedure['title'],
                'cateprocedure_id' => $procedure['cateprocedure_id'],
                'assign_id' => $procedure['assign_id'],
                'job' => $procedure['job']
            ]);
        }

        // 2
        $procedures = [
            ['order' => 1, 'title' => 'مقدم الطلب', 'active' => 1, 'cateprocedure_id' => 2, 'assign_id' => NULL, 'job' => 'ask'],
            ['order' => 2, 'title' => 'رئيس قسم الأوقاف وإعمار المساجد ومدارس القرآن الكريم', 'active' => 1, 'cateprocedure_id' => 2, 'assign_id' => 3, 'job' => 'select moderator'],
            ['order' => 3, 'title' => 'المشرف', 'active' => 1, 'cateprocedure_id' => 2, 'assign_id' => NULL, 'job' => 'visit location'],
            ['order' => 4, 'title' => 'رئيس قسم الأوقاف وإعمار المساجد ومدارس القرآن الكريم', 'active' => 1, 'cateprocedure_id' => 2, 'assign_id' => 3, 'job' => 'decision'],
            ['order' => 5, 'title' => ' مدير إدارة الأوقاف والشؤون الدينية بمحافظة شمال الباطنة', 'active' => 1, 'cateprocedure_id' => 2, 'assign_id' => 5, 'job' => 'decision'],
            ['order' => 6, 'title' => 'مدير دائرة إعمار المساجد ومدارس القرآن الكريم بالمديرية', 'active' => 1, 'cateprocedure_id' => 2, 'assign_id' => 6, 'job' => 'decision on shifting'],
            ['order' => 7, 'title' => 'لجنة إعمار المساجد', 'active' => 1, 'cateprocedure_id' => 2, 'assign_id' => NULL, 'job' => 'decision'],
            ['order' => 8, 'title' => 'الوزير', 'active' => 1, 'cateprocedure_id' => 2, 'assign_id' => 8, 'job' => 'decision'],
            ['order' => 9, 'title' => 'مدير عام الشؤون الإدارية والمالية', 'active' => 1, 'cateprocedure_id' => 2, 'assign_id' => 7, 'job' => 'decision'],
            ['order' => 10, 'title' => 'مدير دائرة الشؤون المالية بالمديرية', 'active' => 1, 'cateprocedure_id' => 2, 'assign_id' => 7, 'job' => 'decision']
        ];

        foreach ($procedures as $procedure) {
            Procedure::create([
                'order' => $procedure['order'],
                'title' => $procedure['title'],
                'cateprocedure_id' => $procedure['cateprocedure_id'],
                'assign_id' => $procedure['assign_id'],
                'job' => $procedure['job']
            ]);
        }
    }
}
