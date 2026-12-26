<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Inquiry;
use App\Models\JadwalTour;
use App\Models\LogAktivitas;
use App\Models\PaketWisata;
use App\Models\Peserta;
use App\Models\Reservasi;
use App\Models\ReservasiTimeline;
use App\Services\KodeGenerator;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ReservasiController extends Controller
{
    public function index(Request $request)
    {
        $query = Reservasi::with('jadwal.paket');

        if ($request->filled('cari')) {
            $query->where(function ($q) use ($request) {
                $q->where('kode_booking', 'like', '%' . $request->cari . '%')
                  ->orWhere('nama_pemesan', 'like', '%' . $request->cari . '%');
            });
        }
        if ($request->filled('status')) {
            $query->where('status_reservasi', $request->status);
        }
        if ($request->filled('pembayaran')) {
            $query->where('status_pembayaran', $request->pembayaran);
        }
        if ($request->filled('paket_id')) {
            $query->whereHas('jadwal', fn ($q) => $q->where('paket_id', $request->paket_id));
        }

        $reservasi = $query->latest()->paginate(10)->withQueryString();
        $paketList = PaketWisata::orderBy('nama_paket')->get(['id', 'nama_paket']);
        $filter = $request->only('cari', 'status', 'pembayaran', 'paket_id');

        return view('admin.reservasi.index', compact('reservasi', 'paketList', 'filter'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'inquiry_id'      => 'nullable|exists:inquiry,id',
            'jadwal_id'       => 'required|exists:jadwal_tour,id',
            'nama_pemesan'    => 'required|max:100',
            'instansi'        => 'nullable|max:150',
            'no_hp'           => 'required|max:20',
            'email'           => 'nullable|email|max:100',
            'jumlah_peserta'  => 'required|integer|min:1',
            'harga_per_orang' => 'required|numeric|min:0',
            'diskon'          => 'nullable|numeric|min:0',
            'nominal_dp'      => 'nullable|numeric|min:0',
            'batas_dp'        => 'nullable|date',
        ], [
            'jadwal_id.required'  => 'Pilih jadwal keberangkatan.',
            'harga_per_orang.min' => 'Harga tidak boleh negatif.',
        ]);

        $jadwal = JadwalTour::with('paket')->findOrFail($data['jadwal_id']);

        $subtotal = $data['harga_per_orang'] * $data['jumlah_peserta'];
        $diskon = $data['diskon'] ?? 0;
        $total = max(0, $subtotal - $diskon);

        try {
            $reservasi = DB::transaction(function () use ($data, $jadwal, $subtotal, $diskon, $total, $request) {
                $reservasi = Reservasi::create([
                    'kode_booking'    => KodeGenerator::kodeBooking($jadwal->paket->kode_paket),
                    'inquiry_id'      => $data['inquiry_id'] ?? null,
                    'jadwal_id'       => $jadwal->id,
                    'nama_pemesan'    => $data['nama_pemesan'],
                    'instansi'        => $data['instansi'] ?? null,
                    'email'           => $data['email'] ?? null,
                    'no_hp'           => $data['no_hp'],
                    'tipe_perjalanan' => $data['jumlah_peserta'] > 1 ? 'grup' : 'private',
                    'jumlah_peserta'  => $data['jumlah_peserta'],
                    'harga_per_orang' => $data['harga_per_orang'],
                    'subtotal'        => $subtotal,
                    'diskon'          => $diskon,
                    'total_bayar'     => $total,
                    'nominal_dp'      => $data['nominal_dp'] ?? 0,
                    'batas_dp'        => $data['batas_dp'] ?? null,
                ]);

                $nama = array_filter(array_map('trim', explode("\n", $request->peserta ?? '')));
                if (empty($nama)) {
                    $nama = [$data['nama_pemesan']];
                }
                foreach ($nama as $n) {
                    Peserta::create(['reservasi_id' => $reservasi->id, 'nama' => $n]);
                }

                return $reservasi;
            });
        } catch (QueryException $e) {
            return back()->withInput()->with('error', 'Gagal menyimpan: kuota jadwal tidak mencukupi.');
        }

        if ($reservasi->inquiry_id) {
            Inquiry::where('id', $reservasi->inquiry_id)->update(['status' => 'disetujui']);
        }

        LogAktivitas::catat('Reservasi - #' . $reservasi->kode_booking, 'reservasi', $reservasi->id);

        return redirect()->route('admin.reservasi.show', $reservasi->id)->with('sukses', 'Reservasi berhasil dibuat.');
    }

    public function show($id)
    {
        $reservasi = Reservasi::with(['jadwal.paket', 'inquiry', 'peserta', 'timeline', 'pembayaran', 'suratOrder'])->findOrFail($id);
        $sudahDibayar = $reservasi->sudah_dibayar;

        return view('admin.reservasi.show', compact('reservasi', 'sudahDibayar'));
    }

    public function konfirmasi($id)
    {
        $reservasi = Reservasi::findOrFail($id);
        $reservasi->update(['status_reservasi' => 'dikonfirmasi', 'dikonfirmasi_oleh' => Auth::id()]);
        $this->catatTimeline($reservasi->id, 'Dikonfirmasi admin');
        LogAktivitas::catat('Reservasi #' . $reservasi->kode_booking . ' dikonfirmasi', 'reservasi', $reservasi->id);

        return back()->with('sukses', 'Reservasi dikonfirmasi.');
    }

    public function batal($id)
    {
        $reservasi = Reservasi::findOrFail($id);
        $reservasi->update(['status_reservasi' => 'dibatalkan']);
        $this->catatTimeline($reservasi->id, 'Reservasi dibatalkan');
        LogAktivitas::catat('Reservasi #' . $reservasi->kode_booking . ' dibatalkan', 'reservasi', $reservasi->id);

        return back()->with('sukses', 'Reservasi dibatalkan.');
    }

    public function struk(Request $request, $id)
    {
        $reservasi = Reservasi::with(['jadwal.paket', 'peserta'])->findOrFail($id);
        $sertakanPeserta = $request->boolean('peserta');

        return view('admin.reservasi.struk', compact('reservasi', 'sertakanPeserta'));
    }

    private function catatTimeline($reservasiId, $keterangan)
    {
        ReservasiTimeline::create(['reservasi_id' => $reservasiId, 'keterangan' => $keterangan, 'oleh' => Auth::id()]);
    }
}
