<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class MerchandiseController extends Controller
{
    public function index(): View
    {
        $items = array_values(array_filter(
            (array) config('merchandise.items', []),
            fn ($item): bool => is_array($item) && ! empty($item['name'])
        ));

        abort_if($items === [], 404);

        return view('pages.merchandise', compact('items'));
    }
}
