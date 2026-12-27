<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Package;
use App\Models\Payment;
use App\Models\Registration;
use App\Models\Trainer;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RegistrationController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->input('keyword', ''));
        $status = trim((string) $request->input('status', ''));

        $registrations = Registration::with(['member', 'package', 'trainer', 'payments'])
            ->when($keyword !== '', function ($query) use ($keyword): void {
                $query->where(function ($subQuery) use ($keyword): void {
                    $subQuery->whereHas('member', function ($memberQuery) use ($keyword): void {
                        $memberQuery->where('name', 'like', "%{$keyword}%")
                            ->orWhere('phone', 'like', "%{$keyword}%");
                    })->orWhereHas('package', function ($packageQuery) use ($keyword): void {
                        $packageQuery->where('name', 'like', "%{$keyword}%");
                    });
                });
            })
            ->when($status !== '', function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('registrations.index', compact('registrations', 'keyword', 'status'));
    }

    public function create(Request $request): View
    {
        $members = Member::orderBy('name')->get();
        $packages = Package::where('status', 'active')->orderBy('name')->get();
        $trainers = Trainer::where('status', 'active')->orderBy('name')->get();
        $selectedMemberId = $request->integer('member_id') ?: null;

        return view('registrations.create', compact('members', 'packages', 'trainers', 'selectedMemberId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'package_id' => ['required', 'exists:packages,id'],
            'trainer_id' => ['nullable', 'exists:trainers,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
            'status' => ['nullable', 'in:active,expired,cancelled'],
            'note' => ['nullable', 'string'],
            'pay_now' => ['nullable', 'boolean'],
            'payment_method' => ['nullable', 'in:cash,bank_transfer,card'],
        ], [
            'member_id.required' => 'Vui lòng chọn hội viên.',
            'package_id.required' => 'Vui lòng chọn gói tập.',
            'start_date.required' => 'Vui lòng chọn ngày bắt đầu.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.',
        ]);

        $package = Package::findOrFail($data['package_id']);
        $member = Member::findOrFail($data['member_id']);

        $endDate = ! empty($data['end_date'])
            ? $data['end_date']
            : Carbon::parse($data['start_date'])->addDays($package->duration_days)->toDateString();

        $status = $data['status'] ?? 'active';

        DB::transaction(function () use ($data, $package, $member, $endDate, $status, $request): void {
            $registration = Registration::create([
                'member_id' => $member->id,
                'package_id' => $package->id,
                'trainer_id' => $data['trainer_id'] ?: null,
                'start_date' => $data['start_date'],
                'end_date' => $endDate,
                'status' => $status,
                'note' => $data['note'] ?? null,
            ]);

            if ($status === 'active') {
                $member->update([
                    'package' => $package->name,
                    'start_date' => $data['start_date'],
                    'end_date' => $endDate,
                ]);
            }

            if ($request->boolean('pay_now')) {
                Payment::create([
                    'registration_id' => $registration->id,
                    'amount' => $package->price,
                    'payment_date' => Carbon::today()->toDateString(),
                    'method' => $data['payment_method'] ?? 'cash',
                    'status' => 'paid',
                    'note' => 'Thanh toán khi đăng ký gói ' . $package->name,
                ]);
            }
        });

        return redirect()->route('registrations.index')
            ->with('success', 'Đăng ký gói tập cho hội viên thành công!');
    }

    public function show(Registration $registration): View
    {
        $registration->load(['member', 'package', 'trainer', 'payments']);

        return view('registrations.show', compact('registration'));
    }

    public function edit(Registration $registration): View
    {
        $members = Member::orderBy('name')->get();
        $packages = Package::orderBy('name')->get();
        $trainers = Trainer::orderBy('name')->get();

        return view('registrations.edit', compact('registration', 'members', 'packages', 'trainers'));
    }

    public function update(Request $request, Registration $registration): RedirectResponse
    {
        $data = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'package_id' => ['required', 'exists:packages,id'],
            'trainer_id' => ['nullable', 'exists:trainers,id'],
            'start_date' => ['required', 'date'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'status' => ['required', 'in:active,expired,cancelled'],
            'note' => ['nullable', 'string'],
        ]);

        $registration->update([
            'member_id' => $data['member_id'],
            'package_id' => $data['package_id'],
            'trainer_id' => $data['trainer_id'] ?: null,
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'],
            'status' => $data['status'],
            'note' => $data['note'] ?? null,
        ]);

        if ($data['status'] === 'active') {
            $package = Package::find($data['package_id']);
            Member::where('id', $data['member_id'])->update([
                'package' => $package?->name,
                'start_date' => $data['start_date'],
                'end_date' => $data['end_date'],
            ]);
        }

        return redirect()->route('registrations.index')
            ->with('success', 'Cập nhật đăng ký tập thành công!');
    }

    public function destroy(Registration $registration): RedirectResponse
    {
        $registration->delete();

        return redirect()->route('registrations.index')
            ->with('success', 'Xóa đăng ký tập thành công!');
    }
}
