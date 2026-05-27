<?php
namespace App\Http\Controllers\Api;
use App\Http\Controllers\Controller;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $orderService;

    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function index(Request $request)
    {
        return response()->json([
            'success' => true,
            'data' => $this->orderService->getAll($request->user()->id),
        ]);
    }

    public function show($id)
    {
        return response()->json([
            'success' => true,
            'data' => $this->orderService->findById($id),
        ]);
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'pelanggan_id'          => 'nullable|exists:pelanggans,id',
            'nama_pelanggan'        => 'nullable|string|max:255',
            'nomor_hp'              => 'nullable|string|max:20',
            'alamat'                => 'nullable|string',
            'tanggal_terima'        => 'required|date',
            'details'               => 'required|array|min:1',
            'details.*.layanan_id'  => 'required|exists:layanans,id',
            'details.*.jumlah'      => 'required|numeric|min:1',
        ]);

        $order = $this->orderService->create(
            $validated,
            $request->user()->id
        );

        return response()->json([
            'success' => true,
            'message' => 'Order berhasil dibuat',
            'data'    => $order,
        ], 201);
    }

    public function updateStatus(Request $request, $id)
    {
        $validated = $request->validate([
            'status_laundry' => 'required|in:received,process,ready,taken',
        ]);

        $order = $this->orderService->updateStatus($id, $validated['status_laundry']);

        return response()->json([
            'success' => true,
            'message' => 'Status berhasil diperbarui',
            'data'    => $order,
        ]);
    }

    public function updateStatusPembayaran(Request $request, $id)
    {
        $validated = $request->validate([
            'status_pembayaran' => 'required|in:paid,pending',
        ]);

        $transaksi = $this->orderService->updateStatusPembayaran(
            $id,
            $validated['status_pembayaran']
        );

        return response()->json([
            'success' => true,
            'message' => 'Status pembayaran berhasil diperbarui',
            'data'    => $transaksi,
        ]);
    }

    public function destroy($id)
    {
        $this->orderService->delete($id);

        return response()->json([
            'success' => true,
            'message' => 'Order berhasil dihapus',
        ]);
    }
}