<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\ReportService;
use Illuminate\Http\Request;

class ReportController extends Controller
{
    protected $reportService;

    public function __construct(ReportService $reportService)
    {
        $this->reportService = $reportService;
    }

    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => $this->reportService->getAll(),
        ]);
    }

    public function show($id)
    {
        return response()->json([
            'success' => true,
            'data' => $this->reportService->findById($id),
        ]);
    }

    public function generate(Request $request)
    {
        $validated = $request->validate([
            'type'  => 'required|in:daily,monthly,yearly',
            'date'  => 'required_if:type,daily|date',
            'month' => 'required_if:type,monthly|integer|min:1|max:12',
            'year'  => 'required_if:type,monthly,yearly|integer',
        ]);
    
        // ✅ Panggil method yang benar
        $report = $this->reportService->generate($validated);
    
        // ✅ Struktur response sesuai yang diexpect frontend
        return response()->json([
            'success' => true,
            'data' => [
                'summary' => [
                    'total_order'               => $report['total_transactions'],
                    'total_pendapatan'          => $report['total_income'],
                    'total_pelanggan'           => $report['transactions']->unique('pelanggan_id')->count(),
                    'total_transaksi_selesai'   => $report['transactions']->where('status_laundry', 'taken')->count(),
                    'total_transaksi_proses'    => $report['transactions']->where('status_laundry', 'process')->count(),
                ],
                'transactions' => $report['transactions']->values(),
            ],
        ]);
    }

    public function destroy($id)
    {
        $this->reportService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Report berhasil dihapus',
        ]);
    }
}