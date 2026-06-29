<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreHasilPanenRequest;
use App\Http\Resources\HasilPanenResource;
use App\Models\HasilPanen;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Http\Request;

class HasilPanenController extends Controller
{
    public function index(Request $request)
    {
        $query = HasilPanen::query();

        if ($request->filled('commodity')) {
            $query->where('nama_komoditas', 'like', '%' . $request->commodity . '%');
        }

        if ($request->filled('start_date')) {
            $query->whereDate('tanggal_panen', '>=', $request->start_date);
        }

        if ($request->filled('end_date')) {
            $query->whereDate('tanggal_panen', '<=', $request->end_date);
        }

        $perPage = $request->integer('per_page', 10);

        $dataPanen = $query
            ->latest()
            ->paginate($perPage)
            ->withQueryString();

        return HasilPanenResource::collection($dataPanen);
    }

    public function store(StoreHasilPanenRequest $request)
    {
        $panen = HasilPanen::create($request->validated());

        return (new HasilPanenResource($panen))
            ->additional([
                'message' => 'Data hasil panen berhasil ditambahkan',
            ])
            ->response()
            ->setStatusCode(201);
    }

    public function show($id)
    {
        try {
            $panen = HasilPanen::findOrFail($id);

            return new HasilPanenResource($panen);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Resource tidak ditemukan',
                'message' => 'Data hasil panen dengan ID ' . $id . ' tidak ditemukan.',
            ], 404);
        }
    }

    public function update(StoreHasilPanenRequest $request, $id)
    {
        try {
            $panen = HasilPanen::findOrFail($id);
            $panen->update($request->validated());

            return (new HasilPanenResource($panen))
                ->additional([
                    'message' => 'Data hasil panen berhasil diperbarui',
                ]);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Resource tidak ditemukan',
                'message' => 'Data hasil panen dengan ID ' . $id . ' tidak ditemukan.',
            ], 404);
        }
    }

    public function destroy($id)
    {
        try {
            $panen = HasilPanen::findOrFail($id);
            $panen->delete();

            return response()->json([
                'message' => 'Data hasil panen berhasil dihapus',
            ], 200);
        } catch (ModelNotFoundException $e) {
            return response()->json([
                'error' => 'Resource tidak ditemukan',
                'message' => 'Data hasil panen dengan ID ' . $id . ' tidak ditemukan.',
            ], 404);
        }
    }
}