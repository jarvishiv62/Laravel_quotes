<?php

namespace App\Http\Controllers;

use App\Models\Quote;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function store(Request $request)
    {
        $request->validate([
            'quotes' => 'required|array',
            'quotes.*.quote' => 'required|string',
            'quotes.*.author' => 'required|string',
        ]);
        foreach ($request->quotes as $item) {
            Quote::create([
                'quote' => $item['quote'],
                'author' => $item['author'],
            ]);
        }
        return response()->json(['message' => 'Quotes saved successfully'], 201);
    }

    //get quotes and optionally accept scraped quotes via query param
    public function index(Request $request)
    {
        if ($request->has('quotes')) {
            $quotes = json_decode($request->query('quotes'), true);
            if (is_array($quotes)) {
                foreach ($quotes as $item) {
                    Quote::create([
                        'quote' => $item['quote'] ?? null,
                        'author' => $item['author'] ?? null,
                    ]);
                }
                return response()->json(['message' => 'Quotes saved successfully'], 201);
            }
            return response()->json(['message' => 'Invalid quotes payload'], 422);
        }

        return response()->json(Quote::latest()->get());
    }
}

    
