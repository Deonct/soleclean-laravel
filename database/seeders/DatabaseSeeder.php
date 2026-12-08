<?php

namespace Database\Seeders;

use App\BookingStatus;
use App\Models\Booking;
use App\Models\BookingItem;
use App\Models\Review;
use App\Models\Service;
use App\Models\Technician;
use App\Models\User;
use App\PaymentStatus;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $admin = User::updateOrCreate(
            ['email' => 'admin@soleclean.test'],
            [
                'name' => 'Admin SoleClean',
                'phone' => '081100001111',
                'role' => 'admin',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $customer = User::updateOrCreate(
            ['email' => 'pelanggan@soleclean.test'],
            [
                'name' => 'Budi Santoso',
                'phone' => '081299998888',
                'role' => 'customer',
                'password' => 'password',
                'email_verified_at' => now(),
            ]
        );

        $this->call([
            CategorySeeder::class,
            ServiceSeeder::class,
            TechnicianSeeder::class,
        ]);

        if (Booking::count() === 0) {
            $services = Service::all();
            $technicians = Technician::all();

            $samples = [
                [
                    'code' => 'SC-20261015-A101',
                    'months_ago' => 2,
                    'service' => $services->firstWhere('slug', 'deep-clean-signature'),
                    'technician' => $technicians[0],
                    'shoe' => 'Nike Air Force 1 Low',
                    'rating' => 5,
                    'comment' => 'Sepatu putih saya kembali bersih kinclong seperti baru beli, wangi juga!',
                ],
                [
                    'code' => 'SC-20261110-B202',
                    'months_ago' => 1,
                    'service' => $services->firstWhere('slug', 'suede-nubuck-care'),
                    'technician' => $technicians[1],
                    'shoe' => 'New Balance 550 Suede',
                    'rating' => 5,
                    'comment' => 'Tekstur suede tetap lembut dan noda kopi hilang total.',
                ],
                [
                    'code' => 'SC-20261124-C303',
                    'months_ago' => 1,
                    'service' => $services->firstWhere('slug', 'unyellowing-midsole'),
                    'technician' => $technicians[2],
                    'shoe' => 'Adidas Ultraboost',
                    'rating' => 4,
                    'comment' => 'Midsole yang menguning jadi jauh lebih cerah, pengerjaan rapi.',
                ],
                [
                    'code' => 'SC-20261202-D404',
                    'months_ago' => 0,
                    'service' => $services->firstWhere('slug', 'repaint-upper-midsole'),
                    'technician' => $technicians[3],
                    'shoe' => 'Vans Old Skool Black',
                    'rating' => 5,
                    'comment' => 'Warna hitam pekat kembali merata, hasil sangat memuaskan!',
                ],
            ];

            foreach ($samples as $index => $sample) {
                if (! $sample['service']) {
                    continue;
                }

                $createdAt = now()->subMonths($sample['months_ago'])->startOfDay()->addHours(10);

                $booking = Booking::create([
                    'booking_code' => $sample['code'],
                    'user_id' => $customer->id,
                    'total_price' => $sample['service']->price,
                    'payment_method' => 'bank_transfer',
                    'payment_status' => PaymentStatus::Paid,
                    'booking_status' => BookingStatus::Completed,
                    'paid_at' => $createdAt,
                    'notes' => 'Contoh riwayat transaksi selesai.',
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                BookingItem::create([
                    'booking_id' => $booking->id,
                    'service_id' => $sample['service']->id,
                    'technician_id' => $sample['technician']->id,
                    'booking_date' => $createdAt->toDateString(),
                    'booking_time' => Booking::TIME_SLOTS[$index % count(Booking::TIME_SLOTS)],
                    'shoe_brand' => $sample['shoe'],
                    'price' => $sample['service']->price,
                    'created_at' => $createdAt,
                    'updated_at' => $createdAt,
                ]);

                Review::create([
                    'booking_id' => $booking->id,
                    'user_id' => $customer->id,
                    'service_id' => $sample['service']->id,
                    'rating' => $sample['rating'],
                    'comment' => $sample['comment'],
                    'created_at' => $createdAt->addDay(),
                    'updated_at' => $createdAt->addDay(),
                ]);
            }
        }
    }
}
