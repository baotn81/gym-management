<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Registration;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->input('keyword', ''));
        $method = trim((string) $request->input('method', ''));
        $status = trim((string) $request->input('status', ''));
        $fromDate = trim((string) $request->input('from_date', ''));
        $toDate = trim((string) $request->input('to_date', ''));

        $query = Payment::with(['registration.member', 'registration.package'])
            ->when($keyword !== '', function ($q) use ($keyword): void {
                $q->where(function ($subQuery) use ($keyword): void {
                    $subQuery->where('note', 'like', "%{$keyword}%")
                        ->orWhereHas('registration.member', function ($memberQuery) use ($keyword): void {
                            $memberQuery->where('name', 'like', "%{$keyword}%")
                                ->orWhere('phone', 'like', "%{$keyword}%");
                        })
                        ->orWhereHas('registration.package', function ($packageQuery) use ($keyword): void {
                            $packageQuery->where('name', 'like', "%{$keyword}%");
                        });
                });
            })
            ->when($method !== '', fn ($q) => $q->where('method', $method))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($fromDate !== '', fn ($q) => $q->whereDate('payment_date', '>=', $fromDate))
            ->when($toDate !== '', fn ($q) => $q->whereDate('payment_date', '<=', $toDate));

        $filteredPaidTotal = (float) (clone $query)->where('status', 'paid')->sum('amount');

        $payments = $query->latest('payment_date')
            ->latest('id')
            ->paginate(10)
            ->withQueryString();

        return view('payments.index', compact(
            'payments',
            'keyword',
            'method',
            'status',
            'fromDate',
            'toDate',
            'filteredPaidTotal'
        ));
    }

    public function create(Request $request): View
    {
        $registrations = Registration::with(['member', 'package', 'payments'])
            ->latest()
            ->get();
        $selectedRegistrationId = $request->integer('registration_id') ?: null;

        return view('payments.create', compact('registrations', 'selectedRegistrationId'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePayment($request);

        Payment::create($data);

        return redirect()->route('payments.index')
            ->with('success', 'Ghi nhận thanh toán thành công!');
    }

    public function show(Payment $payment): View
    {
        $payment->load(['registration.member', 'registration.package', 'registration.trainer']);

        return view('payments.show', compact('payment'));
    }

    public function edit(Payment $payment): View
    {
        $registrations = Registration::with(['member', 'package'])->latest()->get();

        return view('payments.edit', compact('payment', 'registrations'));
    }

    public function update(Request $request, Payment $payment): RedirectResponse
    {
        $data = $this->validatePayment($request);

        $payment->update($data);

        return redirect()->route('payments.index')
            ->with('success', 'Cập nhật thanh toán thành công!');
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $payment->delete();

        return redirect()->route('payments.index')
            ->with('success', 'Xóa giao dịch thanh toán thành công!');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePayment(Request $request): array
    {
        return $request->validate([
            'registration_id' => ['required', 'exists:registrations,id'],
            'amount' => ['required', 'numeric', 'min:0'],
            'payment_date' => ['required', 'date'],
            'method' => ['required', 'in:cash,bank_transfer,card'],
            'status' => ['required', 'in:paid,pending,cancelled'],
            'note' => ['nullable', 'string'],
        ], [
            'registration_id.required' => 'Vui lòng chọn đăng ký gói tập.',
            'amount.required' => 'Vui lòng nhập số tiền thanh toán.',
            'amount.min' => 'Số tiền không được âm.',
            'payment_date.required' => 'Vui lòng chọn ngày thanh toán.',
        ]);
    }
}
