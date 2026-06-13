<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Karyawan;
use Illuminate\Http\Request;

class KaryawanController extends Controller
{
    // 1. READ ALL: Menampilkan semua karyawan
    public function index()
    {
        $karyawan = Karyawan::all();
        return response()->json([
            'success' => true,
            'message' => 'Daftar semua karyawan berhasil diambil',
            'data'    => $karyawan
        ], 200);
    }

    // 2. READ DETAIL: Menampilkan 1 karyawan berdasarkan ID (Yang tadi sudah kita buat)
    public function show($id)
    {
        $karyawan = Karyawan::find($id);

        if (!$karyawan) {
            return response()->json([
                'success' => false,
                'message' => 'Karyawan tidak ditemukan!'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'message' => 'Detail data karyawan berhasil diambil',
            'data'    => $karyawan
        ], 200);
    }

    // 3. CREATE: Menambahkan karyawan baru
    public function store(Request $request)
    {
        // Validasi inputan dari Postman/Frontend
        $request->validate([
            'id'    => 'required|integer|unique:employees,id',
            'nama'  => 'required|string|max:255',
            'divisi'=> 'required|string|max:255',
        ]);

        // Simpan ke database (default sisa_jatah_cuti otomatis 12 hari)
        $karyawan = Karyawan::create([
            'id'     => $request->id,
            'nama'   => $request->nama,
            'divisi' => $request->divisi,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Karyawan baru berhasil didaftarkan!',
            'data'    => $karyawan
        ], 201);
    }

    // 4. UPDATE: Mengubah data karyawan / memotong kuota cuti
    public function update(Request $request, $id)
    {
        $karyawan = Karyawan::find($id);

        if (!$karyawan) {
            return response()->json([
                'success' => false,
                'message' => 'Karyawan tidak ditemukan!'
            ], 404);
        }

        // Update data yang dikirim saja (opsional)
        $karyawan->update($request->only(['nama', 'divisi', 'sisa_jatah_cuti']));

        return response()->json([
            'success' => true,
            'message' => 'Data karyawan berhasil diperbarui!',
            'data'    => $karyawan
        ], 200);
    }

    // 5. DELETE: Menghapus data karyawan
    public function destroy($id)
    {
        $karyawan = Karyawan::find($id);

        if (!$karyawan) {
            return response()->json([
                'success' => false,
                'message' => 'Karyawan tidak ditemukan!'
            ], 404);
        }

        $karyawan->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data karyawan berhasil dihapus dari sistem!'
        ], 200);
    }
}
