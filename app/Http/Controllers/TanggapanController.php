<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


use App\Models\Pengaduan;
use App\Models\Tanggapan;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Facades\Alert;


class TanggapanController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    { 
       
    $petugas_id = Auth::user()->id;        

    $data = $request->all();
    $data['petugas_id'] = $petugas_id;

    // Check if there is an existing Tanggapan model with the pengaduan_id
    $tanggapan = Tanggapan::where('pengaduan_id', $request->pengaduan_id)->firstOrCreate([
        'pengaduan_id' => $request->pengaduan_id,
    ]);

    // Update the status of the associated Pengaduan model
    DB::table('pengaduans')->where('id', $request->pengaduan_id)->update([
        'status' => $request->status,
    ]);

    // Update the fields of the Tanggapan model
    $tanggapan->fill($data);
    $tanggapan->save();

    Alert::success('Berhasil', 'Pengaduan berhasil ditanggapi');
    return redirect('admin/pengaduans');


    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        $item = Pengaduan::with([
            'details', 'user' 
        ])->findOrFail($id);

        return view('pages.admin.tanggapan.add',[
        'item' => $item
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {

    }
}