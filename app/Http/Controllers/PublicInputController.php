<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\CashAccount;
use App\Models\DeathReport;
use App\Models\FinancialTransaction;
use App\Models\Household;
use App\Models\Member;
use App\Models\Payment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PublicInputController extends Controller
{
    public function index(): View
    {
        $households = Household::where('is_active', true)->orderBy('head_of_family')->get();
        $members = Member::where('status', 'aktif')->orderBy('name')->get();
        $deathReports = DeathReport::with('member')->latest('death_date')->get();

        return view('input', compact('households', 'members', 'deathReports'));
    }

    public function storeHouseholdMember(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'kk_number' => ['required', 'string', 'max:32', 'unique:households,kk_number'],
            'union_code' => ['nullable', 'digits_between:1,20'],
            'head_of_family' => ['required', 'string', 'max:255'],
            'rt' => ['nullable', 'string', 'max:10'],
            'rw' => ['nullable', 'string', 'max:10'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'nik' => ['required', 'string', 'max:32', 'unique:members,nik'],
            'gender' => ['required', 'in:L,P'],
        ]);

        $household = Household::create([
            'kk_number' => $data['kk_number'],
            'union_code' => $data['union_code'] ?? null,
            'head_of_family' => $data['head_of_family'],
            'rt' => $data['rt'] ?? null,
            'rw' => $data['rw'] ?? null,
            'phone' => $data['phone'] ?? null,
            'address' => $data['address'] ?? null,
            'is_active' => true,
        ]);

        Member::create([
            'household_id' => $household->id,
            'nik' => $data['nik'],
            'name' => $data['head_of_family'],
            'gender' => $data['gender'],
            'relationship' => 'Kepala Keluarga',
            'phone' => $data['phone'] ?? null,
            'status' => 'aktif',
        ]);

        return back()->with('success', 'Data Kartu Keluarga & Kepala Keluarga berhasil disimpan.');
    }

    public function storePayment(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'household_id' => ['required', 'exists:households,id'],
            'death_report_id' => ['nullable', 'exists:death_reports,id'],
            'union_code' => ['required', 'digits_between:1,20'],
            'payment_date' => ['required', 'date'],
            'amount' => ['required', 'numeric', 'min:1000'],
            'method' => ['required', 'in:tunai,transfer,qris'],
            'notes' => ['nullable', 'string'],
        ]);

        $payment = Payment::create([
            'household_id' => $data['household_id'],
            'death_report_id' => $data['death_report_id'] ?? null,
            'payment_number' => 'PAY-' . now()->format('Ymd') . '-' . strtoupper(Str::random(4)),
            'union_code' => $data['union_code'],
            'payment_date' => $data['payment_date'],
            'amount' => $data['amount'],
            'method' => $data['method'],
            'status' => 'pending',
            'notes' => $data['notes'] ?? null,
        ]);

        $cashAccount = CashAccount::where('is_active', true)->first()
            ?? CashAccount::create([
                'name' => 'Kas Utama',
                'type' => 'tunai',
                'balance' => 0,
                'is_active' => true,
            ]);

        $cashAccount->increment('balance', $data['amount']);

        FinancialTransaction::create([
            'cash_account_id' => $cashAccount->id,
            'transaction_date' => $data['payment_date'],
            'type' => 'income',
            'category' => 'Iuran Warga',
            'amount' => $data['amount'],
            'reference_number' => $payment->payment_number,
            'description' => $data['notes'] ?? 'Pembayaran iuran warga',
        ]);

        return back()->with('success', 'Pembayaran iuran berhasil dicatat dan saldo kas diperbarui.');
    }

    public function storeDeathReport(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'member_id' => ['required', 'exists:members,id'],
            'death_date' => ['required', 'date'],
            'place_of_death' => ['nullable', 'string', 'max:255'],
            'cause_of_death' => ['nullable', 'string', 'max:255'],
            'reporter_name' => ['required', 'string', 'max:255'],
            'notes' => ['nullable', 'string'],
        ]);

        DeathReport::create([
            'member_id' => $data['member_id'],
            'death_date' => $data['death_date'],
            'place_of_death' => $data['place_of_death'] ?? null,
            'cause_of_death' => $data['cause_of_death'] ?? null,
            'reporter_name' => $data['reporter_name'],
            'status' => 'reported',
            'notes' => $data['notes'] ?? null,
        ]);

        return back()->with('success', 'Laporan kematian berhasil dikirim.');
    }

    public function storeAnnouncement(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:umum,iuran,kegiatan,duka'],
            'content' => ['required', 'string'],
        ]);

        Announcement::create([
            'title' => $data['title'],
            'category' => $data['category'],
            'content' => $data['content'],
            'is_published' => true,
            'published_at' => now(),
        ]);

        return back()->with('success', 'Pengumuman berhasil diterbitkan ke halaman beranda.');
    }
}
