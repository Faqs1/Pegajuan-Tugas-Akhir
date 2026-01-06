<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PdfViewController extends Controller
{
    public function show(Request $request)
    {
        $fileUrl = $request->get('file');
        $title = $request->get('title', 'Dokumen');
        
        // Validate URL
        if (!filter_var($fileUrl, FILTER_VALIDATE_URL)) {
            abort(400, 'Invalid file URL');
        }
        
        return view('pdf-viewer', compact('fileUrl', 'title'));
    }
}