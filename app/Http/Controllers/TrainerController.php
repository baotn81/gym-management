<?php

namespace App\Http\Controllers;

use App\Models\Trainer;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TrainerController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->input('keyword', ''));
        $status = trim((string) $request->input('status', ''));

        $trainers = Trainer::query()
            ->when($keyword !== '', function ($query) use ($keyword): void {
                $query->where(function ($subQuery) use ($keyword): void {
                    $subQuery->where('name', 'like', "%{$keyword}%")
                        ->orWhere('phone', 'like', "%{$keyword}%")
                        ->orWhere('specialization', 'like', "%{$keyword}%");
                });
            })
            ->when($status !== '', function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->withCount('registrations')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('trainers.index', compact('trainers', 'keyword', 'status'));
    }

    public function create(): View
    {
        return view('trainers.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateTrainer($request);

        Trainer::create($data);

        return redirect()->route('trainers.index')
            ->with('success', 'Thêm huấn luyện viên thành công!');
    }

    public function show(Trainer $trainer): View
    {
        $trainer->load([
            'registrations' => fn ($query) => $query->latest()->take(10),
            'registrations.member',
            'registrations.package',
        ]);

        return view('trainers.show', compact('trainer'));
    }

    public function edit(Trainer $trainer): View
    {
        return view('trainers.edit', compact('trainer'));
    }

    public function update(Request $request, Trainer $trainer): RedirectResponse
    {
        $data = $this->validateTrainer($request, $trainer);

        $trainer->update($data);

        return redirect()->route('trainers.index')
            ->with('success', 'Cập nhật huấn luyện viên thành công!');
    }

    public function destroy(Trainer $trainer): RedirectResponse
    {
        $trainer->delete();

        return redirect()->route('trainers.index')
            ->with('success', 'Xóa huấn luyện viên thành công!');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateTrainer(Request $request, ?Trainer $trainer = null): array
    {
        $phoneUniqueRule = $trainer ? 'unique:trainers,phone,' . $trainer->id : 'unique:trainers,phone';

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30', $phoneUniqueRule],
            'email' => ['nullable', 'email', 'max:255'],
            'specialization' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
        ], [
            'name.required' => 'Vui lòng nhập họ tên huấn luyện viên.',
            'phone.unique' => 'Số điện thoại này đã tồn tại.',
            'email.email' => 'Email không đúng định dạng.',
        ]);
    }
}
