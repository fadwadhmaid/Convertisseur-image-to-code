<?php

namespace App\Http\Controllers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use App\Http\Controllers\Controller;

class ScreenshotController extends Controller
{
    public function index()
    {
        return view('upload');
    }

    public function generateFromImage(Request $request)
    {
        $request->validate([
            'image' => 'required|image',
        ]);
    
        $image = $request->file('image');
    
        // Envoi de l'image via POST à FastAPI
        $response = Http::timeout(60)->attach(
            'file', file_get_contents($image), $image->getClientOriginalName()
        )->post('http://127.0.0.1:8000/generate-code');  
    
        if ($response->successful()) {
            return view('result', ['code' => $response->json('code')]);
        } else {
            // Affiche l'erreur en cas d'échec
            return back()->with('error', 'Erreur lors de la génération du code.');
        }
    }
}
