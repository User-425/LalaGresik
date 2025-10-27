<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

use App\Models\Pengaduan;
use App\Models\Tanggapan;
use App\Models\User;
use PDF;
use Carbon\Carbon;
use \DOMDocument;


class AdminController extends Controller
{
    public function __invoke()
    {
        
    }

    public function index($id) {

        $item = Pengaduan::with([
            'details', 'user' 
        ])->findOrFail($id);

        return view('pages.admin.tanggapan.add',[
        'item' => $item
        ]);
    }

    public function masyarakat() {

        $data = DB::table('users')->where('roles','=', 'USER')->get();

        return view('pages.admin.masyarakat', [
            'data' => $data
        ]);
    }

    public function laporan() {

        $pengaduan = Pengaduan::all();

        // Modify the `created_at` attribute of each `Pengaduan` object
        //  foreach ($pengaduan as $item) {
        // $item->created_at = Carbon::parse($item->created_at)->locale('id')->isoFormat('dddd, D MMMM YYYY - HH:mm:ss');
        //  }

        return view('pages.admin.laporan',[
            'pengaduan' => $pengaduan
        ]);
    }

    public function cetak() {

        $pengaduan = Pengaduan::all();
        
        $pdf = PDF::loadview('pages.admin.pengaduan.cetak2',[
        'pengaduan' => Pengaduan::count(),
        'pending' => Pengaduan::where('status', 'Belum di Proses')->count(),
        'process' => Pengaduan::where('status', 'Sedang di Proses')->count(),
        'success' => Pengaduan::where('status', 'Selesai')->count(),
            'items' => $pengaduan
        ])->setPaper('a4', 'landscape');;
        return $pdf->download('laporan.pdf');
    }

    public function pdf($id) {

        $pengaduan = Pengaduan::find($id);
        $html = view('pages.admin.pengaduan.cetak', compact('pengaduan'))->render();

        // Convert image src attributes to base64
        $dom = new DOMDocument();
        $dom->loadHTML($html, LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD);

        $images = $dom->getElementsByTagName('img');
        foreach ($images as $image) {
            $image_path = public_path($image->getAttribute('src'));
            $image_type = pathinfo($image_path, PATHINFO_EXTENSION);
            $image_data = file_get_contents($image_path);
            $base64_image = 'data:image/' . $image_type . ';base64,' . base64_encode($image_data);
            $image->setAttribute('src', $base64_image);
}

        $html_with_base64_images = $dom->saveHTML();
        $pdf = PDF::loadHTML($html_with_base64_images)->setPaper('a4');
        return $pdf->download('laporan-pengaduan.pdf');

    }
    // public function pdf($id) {

    //     $pengaduan = Pengaduan::find($id);
        
    //     $pdf = PDF::loadview('pages.admin.pengaduan.cetak', compact('pengaduan'))->setPaper('a4');
    //     return $pdf->download('laporan-pengaduan.pdf');
    // }
    // public function cetak() {
    //     $pengaduan = Pengaduan::all();
    //     return view('pages.admin.pengaduan', compact('pengaduan'));
    // }
    
    // public function pdf($id) {
    //     $pengaduan = Pengaduan::find($id);
    //     return view('pages.admin.pengaduan.cetak', compact('pengaduan'));
    // }
    
}