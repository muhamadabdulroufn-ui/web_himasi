<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CashPayment;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use RealRashid\SweetAlert\Facades\Alert;

class CashPaymentController extends Controller
{
    private const MEMBER_ROLES = ['pengurus', 'bendahara', 'humas', 'koordinator'];

    public function index()
    {
        $query = CashPayment::with('recordedBy');

        if (in_array(request()->user()->role, ['pengurus', 'humas', 'koordinator'])) {
            $query->where('user_id', request()->user()->id);
        }

        $payments = $query
            ->orderByDesc('period_year')
            ->orderByDesc('period_month')
            ->orderByDesc('paid_at')
            ->paginate(20);

        return view('pages.admin.kas-pengurus.index', compact('payments'));
    }

    public function create()
    {
        $members = User::whereIn('role', self::MEMBER_ROLES)->orderBy('name')->get();

        return view('pages.admin.kas-pengurus.create', compact('members'));
    }

    public function store(Request $request)
    {
        $validated = $this->validatePayment($request);
        $member = User::whereIn('role', self::MEMBER_ROLES)->findOrFail($validated['user_id']);

        CashPayment::create([
            'user_id' => $member->id,
            'member_name' => $member->name,
            'amount' => $validated['amount'],
            'paid_at' => $validated['paid_at'],
            'period_month' => $validated['period_month'],
            'period_year' => $validated['period_year'],
            'note' => $validated['note'] ?? null,
            'recorded_by' => $request->user()->id,
        ]);

        Alert::success('Berhasil', 'Pembayaran kas pengurus berhasil dicatat');

        return redirect()->route('kas-pengurus.index');
    }

    public function edit($id)
    {
        $payment = CashPayment::findOrFail($id);
        $members = User::whereIn('role', self::MEMBER_ROLES)->orderBy('name')->get();

        return view('pages.admin.kas-pengurus.edit', compact('payment', 'members'));
    }

    public function update(Request $request, $id)
    {
        $validated = $this->validatePayment($request);
        $payment = CashPayment::findOrFail($id);
        $member = User::whereIn('role', self::MEMBER_ROLES)->findOrFail($validated['user_id']);

        $payment->update([
            'user_id' => $member->id,
            'member_name' => $member->name,
            'amount' => $validated['amount'],
            'paid_at' => $validated['paid_at'],
            'period_month' => $validated['period_month'],
            'period_year' => $validated['period_year'],
            'note' => $validated['note'] ?? null,
        ]);

        Alert::success('Berhasil', 'Pembayaran kas pengurus berhasil diperbarui');

        return redirect()->route('kas-pengurus.index');
    }

    public function destroy($id)
    {
        $payment = CashPayment::findOrFail($id);
        $payment->delete();

        Alert::success('Berhasil', 'Pembayaran kas pengurus berhasil dihapus');

        return redirect()->route('kas-pengurus.index');
    }

    private function validatePayment(Request $request)
    {
        return $request->validate([
            'user_id' => [
                'required',
                Rule::exists('users', 'id')->where(function ($query) {
                    $query->whereIn('role', self::MEMBER_ROLES);
                }),
            ],
            'amount' => 'required|numeric|min:0.01|max:9999999999.99',
            'paid_at' => 'required|date',
            'period_month' => 'required|integer|between:1,12',
            'period_year' => 'required|integer|between:2000,2100',
            'note' => 'nullable|string|max:1000',
        ]);
    }
}
