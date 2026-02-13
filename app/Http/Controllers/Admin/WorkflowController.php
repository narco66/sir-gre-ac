<?php

namespace App\Http\Controllers\Admin;

use App\Enums\WorkflowState;
use App\Http\Controllers\Controller;
use App\Models\ValidationWorkflow;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WorkflowController extends Controller
{
    public function index(Request $request): View
    {
        $query = ValidationWorkflow::with([
            'dataset',
            'submitter',
            'reviewer',
            'validator',
            'publisher',
        ])->orderByDesc('updated_at');

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('dataset', function ($q) use ($search) {
                $q->where('title', 'ilike', "%{$search}%")
                  ->orWhere('code', 'ilike', "%{$search}%");
            });
        }

        if ($request->filled('state')) {
            $query->where('state', $request->state);
        }

        $workflows = $query->paginate(20)->withQueryString();

        return view('admin.workflows.index', [
            'workflows' => $workflows,
            'states' => WorkflowState::cases(),
        ]);
    }
}
