<?php

namespace App\Http\Controllers;

use App\Models\Barang;
use App\Models\Jenistransaksi;
use App\Http\Requests\StoreTransaksiRequest;
use App\Http\Requests\UpdateTransaksiRequest;
use App\Models\Transaksi;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;

class TransaksiController extends Controller
{
    public function __construct()
    {
        $this->authorizeResource(Transaksi::class, 'transaksi');
    }

    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        return view('transaksi.transaksi', [
            "title" => 'Transaksi',
            "navText" => 'Transaksi',
            "navTextItem" => 'Transaksi Penjualan',
            "transaksi" => Transaksi::latest()->get(),
            "jenistransaksi" => Jenistransaksi::all(),
            "barang" => Barang::all(),
            "user" => User::all()
        ]);
    }

    public function getBarang($id)
    {
        $barang = Barang::where('id', $id)->get();
        return response()->json($barang);
    }


    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreTransaksiRequest $request)
    {
        Transaksi::create($request->validated());

        return redirect('/transaksi')->with('success', 'Data Transaksi Berhasil Dibuat!');
    }


    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateTransaksiRequest $request, Transaksi $transaksi)
    {
        $transaksi->update($request->validated());

        return redirect('/transaksi')->with('update', 'Data Transaksi Berhasil Diupdate!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        Transaksi::destroy($id);
        return redirect('/transaksi')->with('delete', 'Data Transaksi Berhasil Dihapus!');
    }


    public function show()
    {
        $transaksi = Transaksi::all();
        $carbon = Carbon::now()->format('d M Y');
        $pdf = Pdf::loadView('transaksi.transaksi-cetak', ['transaksi' => $transaksi, 'carbon' => $carbon])->setPaper('a4', 'landscape');
        return $pdf->stream();
    }
}