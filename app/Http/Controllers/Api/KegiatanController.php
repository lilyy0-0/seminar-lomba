<?php
namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Kegiatan;
use App\Services\Kegiatan\KegiatanFactory;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use InvalidArgumentException;

class KegiatanController extends Controller
{
    // Mengolah data kegiatan menggunakan OOP
    private function formatKegiatan(Kegiatan $kegiatan): array
    {
        $objek = KegiatanFactory::buat($kegiatan);

        return array_merge($kegiatan->toArray(), [
            'informasi_oop' => $objek->getInformasi(),
            'jenis_oop' => $objek->getJenisKegiatan(),
        ]);
    }

    // Menampilkan semua kegiatan
    public function index()
    {
        try {
            $kegiatan = Kegiatan::with('kategori')->get();

            return response()->json(
                $kegiatan->map(
                    fn ($item) => $this->formatKegiatan($item)
                )
            );
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'pesan' => $e->getMessage()
            ], 422);
        }
    }

    // Menampilkan kegiatan berdasarkan kategori
    public function kategori($id)
    {
        try {
            $kegiatan = Kegiatan::with('kategori')
                ->where('id_kategori', $id)
                ->get();

            return response()->json(
                $kegiatan->map(
                    fn ($item) => $this->formatKegiatan($item)
                )
            );
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'pesan' => $e->getMessage()
            ], 422);
        }
    }

    // Menampilkan detail kegiatan
    public function show($id)
    {
        try {
            $kegiatan = Kegiatan::with('kategori')
                ->findOrFail($id);

            return response()->json(
                $this->formatKegiatan($kegiatan)
            );
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'pesan' => 'Kegiatan tidak ditemukan.'
            ], 404);
        } catch (InvalidArgumentException $e) {
            return response()->json([
                'pesan' => $e->getMessage()
            ], 422);
        }
    }
    public function store(\Illuminate\Http\Request $request)
{
    $data = $request->validate([
        'id_kategori' => 'required|exists:kategori,id_kategori',
        'judul' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'penyelenggara' => 'required|string|max:255',
        'tanggal' => 'required|date',
        'batas_pendaftaran' => 'nullable|date',
        'lokasi' => 'required|string|max:255',
        'biaya' => 'required|numeric|min:0',
        'link_pendaftaran' => 'nullable|url',
    ]);

    $kegiatan = Kegiatan::create($data);

    return response()->json([
        'pesan' => 'Kegiatan berhasil ditambahkan.',
        'data' => $kegiatan
    ], 201);
}
public function update(\Illuminate\Http\Request $request, $id)
{
    $kegiatan = Kegiatan::findOrFail($id);

    $data = $request->validate([
        'id_kategori' => 'required|exists:kategori,id_kategori',
        'judul' => 'required|string|max:255',
        'deskripsi' => 'nullable|string',
        'penyelenggara' => 'required|string|max:255',
        'tanggal' => 'required|date',
        'batas_pendaftaran' => 'nullable|date',
        'lokasi' => 'required|string|max:255',
        'biaya' => 'required|numeric|min:0',
        'link_pendaftaran' => 'nullable|url',
    ]);

    $kegiatan->update($data);

    return response()->json([
        'pesan' => 'Kegiatan berhasil diperbarui.',
        'data' => $kegiatan
    ]);
}
public function destroy($id)
{
    $kegiatan = Kegiatan::findOrFail($id);

    $kegiatan->delete();

    return response()->json([
        'pesan' => 'Kegiatan berhasil dihapus.'
    ]);
}
}
