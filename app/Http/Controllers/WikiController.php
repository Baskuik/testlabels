<?php
namespace App\Http\Controllers;

use App\Models\Wiki;
use App\Models\WikiLabel;
use Illuminate\Http\Request;

class WikiController extends Controller {
    public function index() {
        $labels = WikiLabel::where('label_active', 'ja')->with('wiki')->get();
        return view('welcome', compact('labels'));
    }

    public function create() {
        $wikis = Wiki::all();
        return view('create', compact('wikis'));
    }

    public function store(Request $request) {
        WikiLabel::create([
            'label_name' => $request->label_name,
            'wiki_id' => $request->wiki_id,
            'label_active' => 'ja',
        ]);
        return redirect()->route('welcome');
    }
}