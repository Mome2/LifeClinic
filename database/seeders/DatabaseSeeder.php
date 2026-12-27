<?php

namespace Database\Seeders;

use App\Models\ClinicSocialLink;
use App\Enums\SocialPlatform;
use App\Models\Branch;
use App\Models\User;
use App\Models\Role;
use App\Models\Clinic;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::query()->firstOrCreate(
            ['username' => 'admin'],
            [
                'name_ar' => 'المدير',
                'name_en' => 'Admin',
                'username' => 'admin',
                'password' => bcrypt('Aa@P@ssw0rd'),
                'position_ar' => 'مدير العيادة',
                'position_en' => 'Clinic Manager',
                'position' => 'super_admin'
            ]
        );
        Clinic::query()->firstOrCreate(
            ['name_en' => 'Life Clinic'],
            [
                'name_ar' => 'عيادة لايف',
                'phones' => [],
                'email' => 'info@lifecliniceg.com',
                'hours_ar' => '٠٤:٠٠ م - ١٠:٠٠ م',
                'hours_en' => '04:00 PM - 10:00 PM',
            ]
        );
        $clinicId = Clinic::query()->value('id') ?? 1;

        $links = [
            [
                'platform' => SocialPlatform::FACEBOOK,
                'url' => 'https://www.facebook.com/share/1Cd4KgB1ky/',
                'is_active' => true,
                'sort_order' => 10,
            ],
            [
                'platform' => SocialPlatform::INSTAGRAM,
                'url' => 'https://www.instagram.com/life_clinic_physiotherapy', // replace if your full URL differs
                'is_active' => true,
                'sort_order' => 10,
            ],
            [
                'platform' => SocialPlatform::TIKTOK,
                'url' => 'https://www.tiktok.com/@lifeclinic.physiotherapy',
                'is_active' => true,
                'sort_order' => 0,
            ],
            [
                'platform' => SocialPlatform::YOUTUBE,
                'url' => 'https://youtube.com/@lifeclinic-physiotherapy',
                'is_active' => true,
                'sort_order' => 0,
            ],
            [
                'platform' => SocialPlatform::X,
                'url' => 'https://x.com/LifeClinic26',
                'is_active' => true,
                'sort_order' => 0,
            ],
            [
                'platform' => SocialPlatform::SNAPCHAT,
                'url' => 'https://www.snapchat.com/add/life.clinic26',
                'is_active' => true,
                'sort_order' => 0,
            ],
            [
                'platform' => SocialPlatform::LINKEDIN,
                'url' => 'https://www.linkedin.com/in/life-clinic-physiotherapy', // replace if your full URL differs
                'is_active' => true,
                'sort_order' => 0,
            ],
        ];

        foreach ($links as $link) {
            ClinicSocialLink::query()->updateOrCreate(
                [
                    'clinic_id' => $clinicId,
                    'platform' => $link['platform']->value,
                ],
                [
                    'url' => $link['url'],
                    'is_active' => $link['is_active'],
                    'sort_order' => $link['sort_order'],
                ]
            );
        }

        Branch::query()->firstOrCreate(
            ['name_en' => 'Dolce Street Branch'],
            [
                'name_ar' => 'عيادة شارع دولسي (عيادة لايف للعلاج الطبيعي المكثف للأطفال)',
                'name_en' => 'Dolce Street Branch',
                'address_ar' => 'السادس من اكتوبر الحي السادس شارع دولسي المجاورة 2 عمارة 76 الدور التاني',
                'address_en' => '6th of October, 6th District, Dolce Street, Neighborhood 2, Building 76, 2nd Floor',
                'hours_ar' => '٠٤:٠٠ مساءً – ١٠:٠٠ مساءً',
                'hours_en' => '04:00 PM – 10:00 PM',
                'phones' => [
                    '+201102867469',
                    '+201060656797',
                ],
                'whatsapp' => '+201102867469',
                'map_url' => 'https://maps.app.goo.gl/6qZqqi1spo9FLspZ8',
                'is_active' => true,
                'sort_order' => 2,
            ]
        );

        Branch::query()->firstOrCreate(
            ['name_en' => 'Vodafone Square Branch'],
            [
                'name_ar' => 'عيادة ميدان فودافون (المقر الرئيسي)',
                'name_en' => 'Vodafone Square Branch',
                'address_ar' => 'السادس من اكتوبر ميدان فودافون شارع المحور الكفراوي مول انفنتي الدور التانى مكتب c33 اعلي معرض رنين المفروشات',
                'address_en' => '6th of October, Vodafone Square, Mehwar El Kafrrawy Street, Infinity Mall, 2nd Floor, Office C33, above Raneen Furniture Showroom',
                'hours_ar' => '٠٤:٠٠ مساءً – ١٠:٠٠ مساءً',
                'hours_en' => '04:00 PM – 10:00 PM',
                'phones' => [
                    '+201152577753',
                    '+201033592577',
                ],
                'whatsapp' => '+201152577753',
                'map_url' => 'https://maps.app.goo.gl/ChMGATzjERU6Voy19',
                'is_active' => true,
                'sort_order' => 1,
            ]
        );
        $this->call([RbacSeeder::class, MenuItemSeeder::class]);
        User::query()->where('username', 'admin')->first()?->roles()->syncWithoutDetaching(
            Role::query()->where('slug', 'super-admin')->pluck('id')
        );
    }
}
