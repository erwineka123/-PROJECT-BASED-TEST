<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class MahasiswaController extends Controller
{
    //endpoint post data mahasiswa
    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:mahasiswas,email',
            'major' => 'required|string|max:255',
            'year' => 'required|integer',
            'status' => 'required|string|max:255',
        ]);

        $mahasiswa = \App\Models\Mahasiswa::create($validatedData);

        return response()->json($mahasiswa, 201);
    }

    // update data mahasiswa
    public function update(Request $request, $id){
        $validatedData = $request->validate([
            'name' => 'string|max:255',
            'email' => 'email|unique:mahasiswas,email,' . $id,
            'major' => 'string|max:255',
            'year' => 'integer',
            'status' => 'string|max:255',
        ]);

        $mahasiswa = \App\Models\Mahasiswa::findOrFail($id);
        $mahasiswa->update($validatedData);

        return response()->json($mahasiswa);
    }

    public function index()
    {
        $mahasiswas = \App\Models\Mahasiswa::all();
        return response()->json($mahasiswas);

        $query = \App\Models\Mahasiswa::query();

        // search
        if ($request->has('search')) {
            $search = $request->input('search');
            $query->where('name', 'like', "%$search%")
                ->orWhere('email', 'like', "%$search%")
                ->orWhere('major', 'like', "%$search%");
        }

        // filter by sttus
        if ($query->has('status')) {
            $status = $request->input('status');
            $query->where('status', $status);
        }

        // filter by major
        if ($query->has('major')) {
            $major = $request->input('major');
            $query->where('major', $major);
        }
        // sorting
        if ($query->has('sort_by')) {
            $sortBy = $request->input('sort_by');
            $sortOrder = $request->input('sort_order', 'asc');
            $query->orderBy($sortBy, $sortOrder);
        }

        $mahasiswas = $query->get();
        return response()->json($mahasiswas);
    }

    // get API mahasiswa
    public function getMahasiswa()
    {
        $mahasiswas = \App\Models\Mahasiswa::all();
        return response()->json($mahasiswas);
    }
}
