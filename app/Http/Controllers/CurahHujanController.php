<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CurahHujan;

class CurahHujanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = auth()->user();

        // jika memiliki role 'all', tampilkan semua
        if ($user && $user->hasRole('all')) {
            $data = CurahHujan::orderBy('dates', 'desc')->paginate(20);
        } else {
            // ambil estate dari session, fallback ke user->estate
            $estate = session('estate', $user->estate ?? null);

            $data = CurahHujan::where('estate', $estate)
            ->orderBy('dates', 'desc')
            ->paginate(20);
        }

        return view('curah_hujan.index', compact('data'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
