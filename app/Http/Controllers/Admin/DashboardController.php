<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Faskes;
use App\Models\FaskesRequest;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $totalFaskes = Faskes::count();

        $totalWilayah = DB::table('wilayah')->count();

        $totalBuffer = DB::table('wilayah')
            ->whereRaw("kategori ILIKE '%Buffer%'")
            ->count();

        $totalBatas = DB::table('wilayah')
            ->whereRaw("kategori NOT ILIKE '%Buffer%'")
            ->count();

        $totalRequests = FaskesRequest::count();

        $pendingRequests = FaskesRequest::where('status', 'pending')->count();
        $approvedRequests = FaskesRequest::where('status', 'approved')->count();
        $rejectedRequests = FaskesRequest::where('status', 'rejected')->count();

        $jenisCounts = Faskes::select('jenis', DB::raw('COUNT(*) as total'))
            ->groupBy('jenis')
            ->orderByDesc('total')
            ->get();

        $latestRequests = FaskesRequest::latest()
            ->limit(5)
            ->get();

        return view('admin.dashboard', compact(
            'totalFaskes',
            'totalWilayah',
            'totalBuffer',
            'totalBatas',
            'totalRequests',
            'pendingRequests',
            'approvedRequests',
            'rejectedRequests',
            'jenisCounts',
            'latestRequests'
        ));
    }
}