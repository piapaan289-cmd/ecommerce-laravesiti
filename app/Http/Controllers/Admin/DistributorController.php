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
    public function index()
    {
        $distributors = Distributor::all();
        return view('pages.admin.distributor.index', compact('distributors'));
    }

    public function create()
    {
        return view('pages.admin.distributor.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'email' => 'required|email|unique:distributors,email',
        ]);

        Distributor::create([
            'name' => $request->name,
            'address' => $request->address,
            'phone' => $request->phone,
            'email' => $request->email,
        ]);

        Alert::success('Berhasil!', 'Distributor berhasil ditambahkan!');
        return redirect()->route('admin.distributor');
    }

    public function edit($id)
    {
        $distributor = Distributor::findOrFail($id);
        return view('pages.admin.distributor.edit', compact('distributor'));
    }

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

    public function delete($id)
    {
        $distributor = Distributor::findOrFail($id);
        $distributor->delete();

        Alert::success('Berhasil!', 'Distributor berhasil dihapus!');
        return redirect()->back();
    }

    /**
     * IMPORT DATA DARI EXCEL/CSV
     * (HANYA SATU METHOD import)
     */
    public function import(Request $request)
{
    $request->validate([
        'file' => 'required|mimes:csv,txt|max:2048'
    ]);

    try {
        $file = $request->file('file');
        $handle = fopen($file->getRealPath(), 'r');
        
        // Baca header
        $header = fgetcsv($handle);
        
        $imported = 0;
        
        while (($row = fgetcsv($handle)) !== false) {
            // Gabungkan header dengan row
            $data = array_combine($header, $row);
            
            Distributor::create([
                'name' => $data['name'] ?? $data['nama_distributor'] ?? '',
                'address' => $data['address'] ?? $data['alamat'] ?? '',
                'phone' => $data['phone'] ?? $data['kontak'] ?? '',
                'email' => $data['email'] ?? '',
            ]);
            $imported++;
        }
        
        fclose($handle);
        
        if ($imported > 0) {
            Alert::success('Berhasil!', "$imported data distributor berhasil diimport!");
        } else {
            Alert::warning('Perhatian!', 'Tidak ada data yang diimport!');
        }
        
    } catch (\Exception $e) {
        Alert::error('Gagal!', 'Error: ' . $e->getMessage());
    }
    
    return redirect()->back();
}
    public function export()
    {
        $distributors = Distributor::all();
        $pdf = Pdf::loadView('pages.admin.distributor.export', compact('distributors'))
            ->setPaper('a4', 'landscape');
        return $pdf->download('distributor.pdf');
    }
}