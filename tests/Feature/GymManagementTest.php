<?php

namespace Tests\Feature;

use App\Models\Member;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\Trainer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GymManagementTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        return User::factory()->create([
            'email' => 'admin.test@gym.local',
            'password' => '12345678',
            'role' => 'admin',
        ]);
    }

    private function createStaff(): User
    {
        return User::factory()->create([
            'email' => 'staff.test@gym.local',
            'password' => '12345678',
            'role' => 'staff',
        ]);
    }

    public function test_uc01_admin_can_login_and_logout(): void
    {
        $admin = $this->createAdmin();

        $badResponse = $this->post(route('login.post'), [
            'email' => $admin->email,
            'password' => 'wrong-password',
        ]);
        $badResponse->assertSessionHasErrors('email');
        $this->assertGuest();

        $loginResponse = $this->post(route('login.post'), [
            'email' => $admin->email,
            'password' => '12345678',
        ]);
        $loginResponse->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($admin);

        $logoutResponse = $this->post(route('logout'));
        $logoutResponse->assertRedirect(route('login'));
        $this->assertGuest();
    }

    public function test_uc02_and_uc06_member_crud_and_search(): void
    {
        $staff = $this->createStaff();
        $this->actingAs($staff);

        $storeResponse = $this->post(route('members.store'), [
            'name' => 'Nguyễn Văn An',
            'phone' => '0988111222',
            'email' => 'an@example.com',
            'gender' => 'Nam',
            'birthday' => '1999-04-10',
            'address' => 'Hà Nội',
        ]);
        $storeResponse->assertRedirect(route('members.index'));

        $member = Member::where('phone', '0988111222')->firstOrFail();

        Member::create([
            'name' => 'Trần Thị Bình',
            'phone' => '0977333444',
            'gender' => 'Nữ',
        ]);

        $searchResponse = $this->get(route('members.index', ['keyword' => '0988111']));
        $searchResponse->assertOk();
        $searchResponse->assertSee('Nguyễn Văn An');
        $searchResponse->assertDontSee('Trần Thị Bình');

        $this->get(route('members.show', $member))->assertOk()->assertSee('Nguyễn Văn An');

        $updateResponse = $this->put(route('members.update', $member), [
            'name' => 'Nguyễn Văn An Updated',
            'phone' => '0988111222',
            'email' => 'an.updated@example.com',
            'gender' => 'Nam',
            'address' => 'Đà Nẵng',
        ]);
        $updateResponse->assertRedirect(route('members.index'));
        $this->assertDatabaseHas('members', [
            'id' => $member->id,
            'name' => 'Nguyễn Văn An Updated',
            'address' => 'Đà Nẵng',
        ]);

        $this->delete(route('members.destroy', $member))->assertRedirect(route('members.index'));
        $this->assertDatabaseMissing('members', ['id' => $member->id]);
    }

    public function test_uc03_and_uc04_package_and_trainer_crud_with_role_permissions(): void
    {
        $staff = $this->createStaff();
        $admin = $this->createAdmin();

        $this->actingAs($staff);
        $this->get(route('packages.index'))->assertOk();
        $this->get(route('trainers.index'))->assertOk();
        $this->get(route('packages.create'))->assertForbidden();
        $this->post(route('packages.store'), [
            'name' => 'Gói Staff Thử',
            'duration_days' => 30,
            'price' => 300000,
            'status' => 'active',
        ])->assertForbidden();
        $this->get(route('trainers.create'))->assertForbidden();

        $this->actingAs($admin);

        $this->post(route('packages.store'), [
            'name' => 'Gói 90 Ngày',
            'duration_days' => 90,
            'price' => 1500000,
            'description' => 'Gói tập 3 tháng',
            'status' => 'active',
        ])->assertRedirect(route('packages.index'));

        $package = Package::where('name', 'Gói 90 Ngày')->firstOrFail();
        $this->get(route('packages.index', ['keyword' => '90 Ngày']))->assertOk()->assertSee('Gói 90 Ngày');

        $this->put(route('packages.update', $package), [
            'name' => 'Gói 90 Ngày Pro',
            'duration_days' => 90,
            'price' => 1650000,
            'status' => 'active',
        ])->assertRedirect(route('packages.index'));
        $this->assertDatabaseHas('packages', ['id' => $package->id, 'name' => 'Gói 90 Ngày Pro']);

        $this->post(route('trainers.store'), [
            'name' => 'HLV Quốc Đạt',
            'phone' => '0911222333',
            'email' => 'dat@gym.local',
            'specialization' => 'Bodybuilding',
            'status' => 'active',
        ])->assertRedirect(route('trainers.index'));

        $trainer = Trainer::where('phone', '0911222333')->firstOrFail();
        $this->get(route('trainers.index', ['keyword' => 'Bodybuilding']))->assertOk()->assertSee('HLV Quốc Đạt');

        $this->delete(route('trainers.destroy', $trainer))->assertRedirect(route('trainers.index'));
        $this->delete(route('packages.destroy', $package))->assertRedirect(route('packages.index'));
        $this->assertDatabaseMissing('trainers', ['id' => $trainer->id]);
        $this->assertDatabaseMissing('packages', ['id' => $package->id]);
    }

    public function test_uc05_uc07_uc08_registration_payment_and_dashboard_stats(): void
    {
        $admin = $this->createAdmin();
        $this->actingAs($admin);

        $member = Member::create([
            'name' => 'Lê Minh Khôi',
            'phone' => '0909888777',
            'gender' => 'Nam',
        ]);

        $package = Package::create([
            'name' => 'Gói Tháng VIP',
            'duration_days' => 30,
            'price' => 800000,
            'status' => 'active',
        ]);

        $trainer = Trainer::create([
            'name' => 'HLV Bảo Long',
            'phone' => '0909555666',
            'specialization' => 'Fitness',
            'status' => 'active',
        ]);

        $regResponse = $this->post(route('registrations.store'), [
            'member_id' => $member->id,
            'package_id' => $package->id,
            'trainer_id' => $trainer->id,
            'start_date' => '2026-12-01',
            'pay_now' => '1',
            'payment_method' => 'bank_transfer',
        ]);
        $regResponse->assertRedirect(route('registrations.index'));

        $registration = Registration::where('member_id', $member->id)->firstOrFail();
        $this->assertSame('2026-12-31', $registration->end_date->format('Y-m-d'));
        $this->assertDatabaseHas('members', [
            'id' => $member->id,
            'package' => 'Gói Tháng VIP',
        ]);
        $this->assertDatabaseHas('payments', [
            'registration_id' => $registration->id,
            'amount' => 800000,
            'method' => 'bank_transfer',
            'status' => 'paid',
        ]);

        $this->post(route('payments.store'), [
            'registration_id' => $registration->id,
            'amount' => 200000,
            'payment_date' => now()->toDateString(),
            'method' => 'cash',
            'status' => 'paid',
            'note' => 'Phụ thu PT',
        ])->assertRedirect(route('payments.index'));

        $payment = Payment::where('note', 'Phụ thu PT')->firstOrFail();

        $this->get(route('payments.show', $payment))
            ->assertOk()
            ->assertSee('PHIẾU THU PHÒNG GYM')
            ->assertSee('Lê Minh Khôi');

        $this->get(route('payments.index', ['keyword' => 'Minh Khôi', 'method' => 'cash']))
            ->assertOk()
            ->assertSee('200.000');

        $dashboardResponse = $this->get(route('dashboard'));
        $dashboardResponse->assertOk();
        $dashboardResponse->assertSee('1.000.000 đ');
        $dashboardResponse->assertSee('Lê Minh Khôi');
    }
}
