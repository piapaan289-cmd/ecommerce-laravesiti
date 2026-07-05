<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Distributor;
use Spatie\SimpleExcel\SimpleExcelReader;
use Barryvdh\DomPDF\Facade\Pdf;
use RealRashid\SweetAlert\Facades\Alert;

class DistributorController extends Controller
{
    /**
     * Menampilkan daftar distributor
     */
    public function index()
    {
        $distributors = Distributor::all();
        return view('pages.admin.distributor.index', compact('distributors'));
    }

    /**
     * Menampilkan form tambah distributor
     */
    public function create()
    {
        return view('pages.admin.distributor.create');
    }

    /**
     * Menyimpan data distributor baru
     */
    public function store(Request $request)
    {
        // Validasi dengan nama kolom yang BENAR
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:distributors,email',
        ]);

        // Simpan dengan nama kolom yang BENAR
        Distributor::create([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email,
        ]);

        Alert::success('Berhasil!', 'Distributor berhasil ditambahkan!');
        return redirect()->route('admin.distributor');
    }

    /**
     * Menampilkan form edit distributor
     */
    public function edit($id)
    {
        $distributor = Distributor::findOrFail($id);
        return view('pages.admin.distributor.edit', compact('distributor'));
    }

    /**
     * Mengupdate data distributor
     */
    public function update(Request $request, $id)
    {
        $distributor = Distributor::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:distributors,email,' . $id,
        ]);

        $distributor->update([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email,
        ]);

        Alert::success('Berhasil!', 'Distributor berhasil diperbarui!');
        return redirect()->route('admin.distributor');
    }

    /**
     * Menghapus data distributor
     */
    public function delete($id)
    {
        $distributor = Distributor::findOrFail($id);
        $distributor->delete();

        Alert::success('Berhasil!', 'Distributor berhasil dihapus!');
        return redirect()->back();
    }

    /**
     * IMPORT DATA DARI EXCEL/CSV
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xlsx,xls,csv|max:2048'
        ]);

        try {
            $file = $request->file('file');
            $rows = SimpleExcelReader::create($file)->getRows();
            
            $imported = 0;
            
            foreach ($rows as $row) {
                Distributor::create([
                    'name' => $row['name'] ?? $row['nama_distributor'] ?? '',
                    'address' => $row['address'] ?? $row['alamat'] ?? '',
                    'phone' => $row['phone'] ?? $row['kontak'] ?? '',
                    'email' => $row['email'] ?? '',
                ]);
                $imported++;
            }
            
            Alert::success('Berhasil!', "$imported data distributor berhasil diimport!");
        } catch (\Exception $e) {
            Alert::error('Gagal!', 'Terjadi kesalahan: ' . $e->getMessage());
        }
        
        return redirect()->back();
    }

    /**
     * EXPORT DATA KE PDF
     */
    public function export()
    {
        $distributors = Distributor::all();
        $pdf = Pdf::loadView('pages.admin.distributor.export', compact('distributors'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('distributor.pdf');
    }
}