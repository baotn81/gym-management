<?php

namespace App\Http\Controllers;

use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PackageController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->input('keyword', ''));
        $status = trim((string) $request->input('status', ''));

        $packages = Package::query()
            ->when($keyword !== '', function ($query) use ($keyword): void {
                $query->where(function ($subQuery) use ($keyword): void {
                    $subQuery->where('name', 'like', "%{$keyword}%")
                        ->orWhere('description', 'like', "%{$keyword}%");
                });
            })
            ->when($status !== '', function ($query) use ($status): void {
                $query->where('status', $status);
            })
            ->withCount('registrations')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('packages.index', compact('packages', 'keyword', 'status'));
    }

    public function create(): View
    {
        return view('packages.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validatePackage($request);

        Package::create($data);

        return redirect()->route('packages.index')
            ->with('success', 'Thêm gói tập thành công!');
    }

    public function show(Package $package): View
    {
        $package->load([
            'registrations' => fn ($query) => $query->latest()->take(10),
            'registrations.member',
        ]);

        return view('packages.show', compact('package'));
    }

    public function edit(Package $package): View
    {
        return view('packages.edit', compact('package'));
    }

    public function update(Request $request, Package $package): RedirectResponse
    {
        $data = $this->validatePackage($request);

        $package->update($data);

        return redirect()->route('packages.index')
            ->with('success', 'Cập nhật gói tập thành công!');
    }

    public function destroy(Package $package): RedirectResponse
    {
        $package->delete();

        return redirect()->route('packages.index')
            ->with('success', 'Xóa gói tập thành công!');
    }

    /**
     * @return array<string, mixed>
     */
    private function validatePackage(Request $request): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'duration_days' => ['required', 'integer', 'min:1', 'max:3650'],
            'price' => ['required', 'numeric', 'min:0'],
            'description' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ], [
            'name.required' => 'Vui lòng nhập tên gói tập.',
            'duration_days.required' => 'Vui lòng nhập thời hạn (số ngày).',
            'duration_days.min' => 'Thời hạn tối thiểu là 1 ngày.',
            'price.required' => 'Vui lòng nhập giá gói tập.',
            'price.min' => 'Giá gói tập không được âm.',
        ]);
    }
}
