<?php

namespace App\Services;

use App\Models\Report;
use App\Models\Transaksi;

class ReportService
{
    public function getAll()
    {
        return Report::latest('report_date')
        ->where('user_id', $userId)
        ->latest()
        ->get();
    }

    public function findById($id)
    {
        return Report::findOrFail($id);
    }
    
        public function generate(array $data)
    {
        $query = Transaksi::query()
            ->where('status_pembayaran', 'paid');
    
        if ($data['type'] === 'daily') {
    
            $query->whereDate('tanggal_order', $data['date']);
    
        } elseif ($data['type'] === 'monthly') {
    
            $query->whereMonth('tanggal_order', $data['month'])
                  ->whereYear('tanggal_order', $data['year']);
    
        } elseif ($data['type'] === 'yearly') {
    
            $query->whereYear('tanggal_order', $data['year']);
        }
    
        $transactions = $query->get();
    
        return [
            'type' => $data['type'],
    
            'total_income' => $transactions->sum('total_price'),
    
            'total_transactions' => $transactions->count(),
    
            'transactions' => $transactions,
        ];
    }

    public function delete($id)
    {
        $report = Report::findOrFail($id);

        $report->delete();

        return true;
    }
}