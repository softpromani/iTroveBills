<?php

namespace App\Http\Controllers;

use App\Models\HsnSacMaster;
use Illuminate\Http\Request;

class HsnSacMasterController extends Controller
{
    public function search(Request $request)
    {
        $query = trim((string) $request->get('q', ''));
        $builder = HsnSacMaster::query();

        if ($query !== '') {
            $builder->where(function ($q) use ($query) {
                $q->where('code', 'like', "%{$query}%")
                  ->orWhere('description', 'like', "%{$query}%");
            });
        }

        $results = $builder->orderBy('code')
            ->limit(25)
            ->get(['code', 'description']);

        return response()->json($results);
    }
}
