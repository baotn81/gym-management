<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Package;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class MemberController extends Controller
{
    public function index(Request $request): View
    {
        $keyword = trim((string) $request->input('keyword', ''));
        $gender = trim((string) $request->input('gender', ''));

        $members = Member::query()
            ->when($keyword !== '', function ($query) use ($keyword): void {
                $query->where(function ($subQuery) use ($keyword): void {
                    $subQuery->where('name', 'like', "%{$keyword}%")
                        ->orWhere('phone', 'like', "%{$keyword}%")
                        ->orWhere('email', 'like', "%{$keyword}%");
                });
            })
            ->when($gender !== '', function ($query) use ($gender): void {
                $query->where('gender', $gender);
            })
            ->withCount('registrations')
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('members.index', compact('members', 'keyword', 'gender'));
    }

    public function create(): View
    {
        $packages = Package::where('status', 'active')->orderBy('name')->get();

        return view('members.create', compact('packages'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validateMember($request);

        Member::create($data);

        return redirect()->route('members.index')
            ->with('success', 'Thêm hội viên thành công!');
    }

    public function show(Member $member): View
    {
        $member->load([
            'registrations' => fn ($query) => $query->latest(),
            'registrations.package',
            'registrations.trainer',
            'registrations.payments',
        ]);

        return view('members.show', compact('member'));
    }

    public function edit(Member $member): View
    {
        $packages = Package::where('status', 'active')->orderBy('name')->get();

        return view('members.edit', compact('member', 'packages'));
    }

    public function update(Request $request, Member $member): RedirectResponse
    {
        $data = $this->validateMember($request, $member);

        $member->update($data);

        return redirect()->route('members.index')
            ->with('success', 'Cập nhật hội viên thành công!');
    }

    public function destroy(Member $member): RedirectResponse
    {
        $member->delete();

        return redirect()->route('members.index')
            ->with('success', 'Xóa hội viên thành công!');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateMember(Request $request, ?Member $member = null): array
    {
        $phoneUniqueRule = $member ? 'unique:members,phone,' . $member->id : 'unique:members,phone';

        return $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30', $phoneUniqueRule],
            'email' => ['nullable', 'email', 'max:255'],
            'gender' => ['nullable', 'in:Nam,Nữ,Khác'],
            'birthday' => ['nullable', 'date'],
            'address' => ['nullable', 'string', 'max:255'],
            'package' => ['nullable', 'string', 'max:255'],
            'start_date' => ['nullable', 'date'],
            'end_date' => ['nullable', 'date', 'after_or_equal:start_date'],
        ], [
            'name.required' => 'Vui lòng nhập họ tên hội viên.',
            'phone.unique' => 'Số điện thoại này đã được sử dụng.',
            'email.email' => 'Email không đúng định dạng.',
            'end_date.after_or_equal' => 'Ngày kết thúc phải lớn hơn hoặc bằng ngày bắt đầu.',
        ]);
    }
}
