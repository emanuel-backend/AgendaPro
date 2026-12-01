<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = Auth::user();
        $contactCounts = $user->contacts()
            ->select('type')
            ->selectRaw('COUNT(*) as aggregate')
            ->groupBy('type')
            ->pluck('aggregate', 'type');

        $stats = [
            'total_contacts' => (int) $contactCounts->sum(),
            'pessoal' => (int) $contactCounts->get('Pessoal', 0),
            'trabalho' => (int) $contactCounts->get('Trabalho', 0),
            'outros' => (int) $contactCounts->get('Outros', 0),
        ];

        if ($user->role === 'admin') {
            $stats['total_users'] = User::query()->count();
            $stats['active_users'] = User::query()->where('active', true)->count();
            $stats['pending_users'] = User::query()->where('active', false)->count();
        }

        return view('dashboard', compact('stats'));
    }
}
