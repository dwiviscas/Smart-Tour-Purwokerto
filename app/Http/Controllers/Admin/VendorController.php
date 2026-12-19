<?php
 
namespace App\Http\Controllers\Admin;
 
use App\Http\Controllers\Controller;
use App\Models\KontrakVendor;
use App\Models\LogAktivitas;
use App\Models\Vendor;
use Illuminate\Database\QueryException;
use Illuminate\Http\Request;
 
/** [BE] Anggota 2 - Vendor & Kontrak (UC7) - desain Figma: Vendor & Tambah Vendor */
class VendorController extends Controller
{
    // GET /admin/vendor
    public function index(Request $request)
    {
        $query = Vendor::with('kontrak');
 
        if ($request->filled('cari')) {
            $query->where('nama_vendor', 'like', '%' . $request->cari . '%');
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }
        $vendor = $query->orderBy('nama_vendor')->paginate(10)->withQueryString();
        $filter = $request->only('cari', 'kategori');
 
        return view('admin.vendor.index', compact('vendor', 'filter'));
    }
 
    // POST /admin/vendor
    public function store(Request $request)
    {
        $vendor = Vendor::create($this->validasi($request));
        LogAktivitas::catat('Vendor baru: ' . $vendor->nama_vendor, 'vendor', $vendor->id);
 
        return back()->with('sukses', 'Vendor berhasil ditambahkan.');
    }
 
    // PUT /admin/vendor/{id}
    public function update(Request $request, $id)
    {
        Vendor::findOrFail($id)->update($this->validasi($request));
 
        return back()->with('sukses', 'Vendor berhasil diperbarui.');
    }
 
    // DELETE /admin/vendor/{id}
    public function destroy($id)
    {
        $vendor = Vendor::findOrFail($id);
 
        try {
            $vendor->delete();
        } catch (QueryException $e) {
            // Vendor yang sudah dipakai di jadwal tidak bisa dihapus -> nonaktifkan
            $vendor->update(['status' => 'nonaktif']);
            return back()->with('sukses', 'Vendor sudah dipakai di jadwal, jadi dinonaktifkan.');
        }
 
        return back()->with('sukses', 'Vendor berhasil dihapus.');
    }
 
    // POST /admin/vendor/{id}/kontrak
    public function simpanKontrak(Request $request, $id)
    {
        $vendor = Vendor::findOrFail($id);
 
        $data = $request->validate([
            'no_kontrak' => 'required|max:50|unique:kontrak_vendor,no_kontrak',
            'tanggal_mulai' => 'required|date',
            'tanggal_selesai' => 'nullable|date|after_or_equal:tanggal_mulai',
            'file_kontrak' => 'nullable|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ], ['no_kontrak.unique' => 'Nomor kontrak sudah dipakai.']);
 
        $data['vendor_id'] = $vendor->id;
        $data['setuju_sop'] = $request->boolean('setuju_sop');
 
        if ($request->hasFile('file_kontrak')) {
            $data['file_kontrak'] = 'storage/' . $request->file('file_kontrak')->store('kontrak', 'public');
        }
 
        KontrakVendor::create($data);
 
        return back()->with('sukses', 'Kontrak vendor disimpan.');
    }
 
    private function validasi(Request $request)
    {
        return $request->validate([
            'nama_vendor' => 'required|max:150',
            'kategori' => 'required|in:transportasi,hotel,restoran,tiket_wisata,lainnya',
            'kontak_person' => 'nullable|max:100',
            'no_hp' => 'nullable|max:20',
            'email' => 'nullable|email|max:100',
            'alamat' => 'nullable|max:255',
            'kapasitas' => 'nullable|integer|min:0',
            'keterangan' => 'nullable|max:255',
            'status' => 'required|in:aktif,nonaktif',
        ], ['nama_vendor.required' => 'Nama vendor wajib diisi.']);
    }
}