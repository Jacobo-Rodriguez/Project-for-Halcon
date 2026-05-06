<?php

namespace App\Http\Controllers;

use App\Models\PhotoEvidence;
use Illuminate\Http\Request;

class PhotoController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validar que sea una imagen real
        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg|max:2048',
            'order_id' => 'required|exists:orders,id',
            'type' => 'required'
        ]);

        // 2. Guardar el archivo en storage/app/public/evidencias
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $filename = time() . '_' . $file->getClientOriginalName();
            $path = $file->storeAs('evidencias', $filename, 'public');

            // 3. Guardar en la base de datos
            \App\Models\PhotoEvidence::create([
                'order_id' => $request->order_id,
                'type' => $request->type,
                'file_path' => $path
            ]);

            return back()->with('success', 'Evidence uploaded successfully!');
        }

        return back()->with('error', 'There was an error.');
    }
}