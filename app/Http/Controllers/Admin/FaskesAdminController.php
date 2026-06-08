<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faskes;
use App\Services\FaskesBufferService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class FaskesAdminController extends Controller
{
    public function index()
    {
        $faskes = Faskes::orderBy('id', 'asc')->get();

        return view('admin.faskes.index', compact('faskes'));
    }

    public function create()
    {
        return view('admin.faskes.form', [
            'faskes' => null,
            'mode' => 'create',
        ]);
    }

    public function store(Request $request, FaskesBufferService $bufferService)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'jam_buka' => 'nullable|string|max:20',
            'jam_tutup' => 'nullable|string|max:20',
            'rawat_inap' => 'nullable|boolean',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $validated['rawat_inap'] = $request->has('rawat_inap');

        DB::transaction(function () use ($validated, $bufferService) {
            $faskes = Faskes::create($validated);

            $bufferService->updatePointGeometry($faskes);
            $bufferService->recreateBuffer($faskes);
        });

        return redirect('/admin/faskes')->with('success', 'Data faskes berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $faskes = Faskes::findOrFail($id);

        return view('admin.faskes.form', [
            'faskes' => $faskes,
            'mode' => 'edit',
        ]);
    }

    public function update(Request $request, $id, FaskesBufferService $bufferService)
    {
        $faskes = Faskes::findOrFail($id);

        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'jenis' => 'required|string|max:255',
            'alamat' => 'nullable|string',
            'jam_buka' => 'nullable|string|max:20',
            'jam_tutup' => 'nullable|string|max:20',
            'rawat_inap' => 'nullable|boolean',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $validated['rawat_inap'] = $request->has('rawat_inap');

        DB::transaction(function () use ($faskes, $validated, $bufferService) {
            $faskes->update($validated);

            $bufferService->updatePointGeometry($faskes);
            $bufferService->recreateBuffer($faskes);
        });

        return redirect('/admin/faskes')->with('success', 'Data faskes berhasil diperbarui.');
    }

    public function destroy($id, FaskesBufferService $bufferService)
    {
        $faskes = Faskes::findOrFail($id);

        DB::transaction(function () use ($faskes, $bufferService) {
            $bufferService->deleteBuffer($faskes->id);
            $faskes->delete();
        });

        return redirect('/admin/faskes')->with('success', 'Data faskes berhasil dihapus.');
    }
}