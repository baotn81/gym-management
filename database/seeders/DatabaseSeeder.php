<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\Trainer;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gym.local'],
            [
                'name' => 'Quản trị viên Gym',
                'password' => '12345678',
                'role' => 'admin',
            ]
        );

        User::updateOrCreate(
            ['email' => 'staff@gym.local'],
            [
                'name' => 'Nhân viên Quầy',
                'password' => '12345678',
                'role' => 'staff',
            ]
        );

        $packagesData = [
            [
                'name' => 'Gói Cơ Bản 1 Tháng',
                'duration_days' => 30,
                'price' => 450000,
                'description' => 'Sử dụng toàn bộ thiết bị tập gym cơ bản và phòng thay đồ.',
                'status' => 'active',
            ],
            [
                'name' => 'Gói Tiêu Chuẩn 3 Tháng',
                'duration_days' => 90,
                'price' => 1200000,
                'description' => 'Tập gym không giới hạn kèm 2 buổi hướng dẫn ban đầu.',
                'status' => 'active',
            ],
            [
                'name' => 'Gói VIP 6 Tháng + PT',
                'duration_days' => 180,
                'price' => 3500000,
                'description' => 'Tập gym, xông hơi, tủ đồ riêng và tư vấn dinh dưỡng.',
                'status' => 'active',
            ],
            [
                'name' => 'Gói Năm 12 Tháng',
                'duration_days' => 365,
                'price' => 6200000,
                'description' => 'Trọn gói cả năm, ưu đãi đặc biệt và bảo lưu tối đa 30 ngày.',
                'status' => 'active',
            ],
        ];

        $packages = collect();
        foreach ($packagesData as $item) {
            $packages->push(Package::updateOrCreate(['name' => $item['name']], $item));
        }

        $trainersData = [
            [
                'name' => 'Nguyễn Văn Hùng',
                'phone' => '0901112233',
                'email' => 'hung.pt@gym.local',
                'specialization' => 'Tăng cơ & Thể hình',
                'status' => 'active',
            ],
            [
                'name' => 'Trần Thị Mai',
                'phone' => '0902223344',
                'email' => 'mai.yoga@gym.local',
                'specialization' => 'Yoga & Giảm cân',
                'status' => 'active',
            ],
            [
                'name' => 'Lê Minh Tuấn',
                'phone' => '0903334455',
                'email' => 'tuan.cardio@gym.local',
                'specialization' => 'Cardio & Functional',
                'status' => 'active',
            ],
        ];

        $trainers = collect();
        foreach ($trainersData as $item) {
            $trainers->push(Trainer::updateOrCreate(['phone' => $item['phone']], $item));
        }

        $membersData = [
            [
                'name' => 'Phạm Quốc Bảo',
                'phone' => '0912345678',
                'email' => 'bao.pham@example.com',
                'gender' => 'Nam',
                'birthday' => '1998-05-14',
                'address' => '123 Nguyễn Văn Linh, Hải Châu, Đà Nẵng',
            ],
            [
                'name' => 'Nguyễn Ngọc Anh',
                'phone' => '0923456789',
                'email' => 'anh.nguyen@example.com',
                'gender' => 'Nữ',
                'birthday' => '2000-09-21',
                'address' => '45 Lê Duẩn, Hải Châu, Đà Nẵng',
            ],
            [
                'name' => 'Trần Hoàng Nam',
                'phone' => '0934567890',
                'email' => 'nam.tran@example.com',
                'gender' => 'Nam',
                'birthday' => '1995-11-03',
                'address' => '78 Điện Biên Phủ, Thanh Khê, Đà Nẵng',
            ],
            [
                'name' => 'Võ Minh Thư',
                'phone' => '0945678901',
                'email' => 'thu.vo@example.com',
                'gender' => 'Nữ',
                'birthday' => '1999-02-18',
                'address' => '19 Võ Nguyên Giáp, Sơn Trà, Đà Nẵng',
            ],
            [
                'name' => 'Đặng Gia Huy',
                'phone' => '0956789012',
                'email' => 'huy.dang@example.com',
                'gender' => 'Nam',
                'birthday' => '1997-07-30',
                'address' => '205 Tôn Đức Thắng, Liên Chiểu, Đà Nẵng',
            ],
            [
                'name' => 'Lê Thảo Vy',
                'phone' => '0967890123',
                'email' => 'vy.le@example.com',
                'gender' => 'Nữ',
                'birthday' => '2001-03-12',
                'address' => '88 Ngũ Hành Sơn, Ngũ Hành Sơn, Đà Nẵng',
            ],
        ];

        $members = collect();
        foreach ($membersData as $item) {
            $members->push(Member::updateOrCreate(['phone' => $item['phone']], $item));
        }

        if (Registration::count() === 0) {
            $today = Carbon::today();

            $samples = [
                [
                    'member' => $members[0],
                    'package' => $packages[1],
                    'trainer' => $trainers[0],
                    'start_date' => $today->copy()->subDays(20),
                    'status' => 'active',
                    'method' => 'bank_transfer',
                    'payment_date' => $today->copy()->subDays(20),
                ],
                [
                    'member' => $members[1],
                    'package' => $packages[2],
                    'trainer' => $trainers[1],
                    'start_date' => $today->copy()->subDays(45),
                    'status' => 'active',
                    'method' => 'card',
                    'payment_date' => $today->copy()->subDays(45),
                ],
            ];

            foreach ($samples as $sample) {
                $startDate = $sample['start_date'];
                $endDate = $startDate->copy()->addDays($sample['package']->duration_days);

                $registration = Registration::create([
                    'member_id' => $sample['member']->id,
                    'package_id' => $sample['package']->id,
                    'trainer_id' => $sample['trainer']?->id,
                    'start_date' => $startDate->toDateString(),
                    'end_date' => $endDate->toDateString(),
                    'status' => $sample['status'],
                    'note' => 'Đăng ký khởi tạo mẫu',
                ]);

                $sample['member']->update([
                    'package' => $sample['package']->name,
                    'start_date' => $startDate->toDateString(),
                    'end_date' => $endDate->toDateString(),
                ]);

                Payment::create([
                    'registration_id' => $registration->id,
                    'amount' => $sample['package']->price,
                    'payment_date' => $sample['payment_date']->toDateString(),
                    'method' => $sample['method'],
                    'status' => 'paid',
                    'note' => 'Thanh toán gói ' . $sample['package']->name,
                ]);
            }
        }
    }
}
