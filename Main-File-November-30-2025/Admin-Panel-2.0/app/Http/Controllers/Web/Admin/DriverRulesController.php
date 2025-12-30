<?php

namespace App\Http\Controllers\Web\Admin;

use Inertia\Inertia;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Admin\DriverRule;

class DriverRulesController extends Controller
{
    public function index()
    {
        return Inertia::render('pages/driver_rules/index', [
            'app_for' => env('APP_FOR'),
        ]);
    }

    public function fetch(Request $request)
    {
        $perPage = $request->get('limit', 10);
        $query = DriverRule::query();
        if ($request->has('search') && $request->get('search')) {
            $s = $request->get('search');
            $query->where('title', 'LIKE', "%{$s}%")->orWhere('description', 'LIKE', "%{$s}%");
        }
        if ($request->has('active') && $request->get('active') !== null) {
            $query->where('active', (bool)$request->get('active'));
        }

        $results = $query->orderBy('id', 'desc')->paginate($perPage);

        return response()->json([
            'results' => $results->items(),
            'paginator' => $results,
        ]);
    }

    public function deleted()
    {
        return Inertia::render('pages/driver_rules/deleted', [
            'app_for' => env('APP_FOR'),
        ]);
    }

    public function deletedFetch(Request $request)
    {
        $perPage = $request->get('limit', 10);
        $query = DriverRule::onlyTrashed();
        if ($request->has('search') && $request->get('search')) {
            $s = $request->get('search');
            $query->where('title', 'LIKE', "%{$s}%")->orWhere('description', 'LIKE', "%{$s}%");
        }

        $results = $query->orderBy('id', 'desc')->paginate($perPage);

        return response()->json([
            'results' => $results->items(),
            'paginator' => $results,
        ]);
    }

    public function create()
    {
        return Inertia::render('pages/driver_rules/create');
    }

    public function edit(DriverRule $rule)
    {
        return Inertia::render('pages/driver_rules/create', [
            'rule' => $rule
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:191',
            'description' => 'nullable|string',
            'active' => 'nullable|boolean',
        ]);

        $rule = DriverRule::create($data + ['created_by' => auth()->id() ?? null]);

        return response()->json(['result' => $rule, 'successMessage' => trans('succes_messages.saved_successfully')], 200);
    }

    public function update(DriverRule $rule, Request $request)
    {
        $data = $request->validate([
            'title' => 'required|string|max:191',
            'description' => 'nullable|string',
            'active' => 'nullable|boolean',
        ]);

        $rule->update($data);

        return response()->json(['result' => $rule, 'successMessage' => trans('succes_messages.updated_successfully')], 200);
    }

    public function delete(DriverRule $rule)
    {
        $rule->delete();
        return response()->json(['successMessage' => trans('succes_messages.deleted_successfully')], 200);
    }

    public function restore($id)
    {
        $item = DriverRule::withTrashed()->find($id);
        if ($item) {
            $item->restore();
        }
        return response()->json(['successMessage' => trans('succes_messages.restored_successfully')], 200);
    }

    public function forceDelete($id)
    {
        $item = DriverRule::withTrashed()->find($id);
        if ($item) {
            $item->forceDelete();
        }
        return response()->json(['successMessage' => trans('succes_messages.deleted_successfully')], 200);
    }

    public function toggleStatus(Request $request)
    {
        $id = $request->id ?? $request->route('rule');
        $status = (bool) $request->status;
        DriverRule::where('id', $id)->update(['active' => $status]);

        return response()->json(['successMessage' => trans('succes_messages.status_updated_successfully')], 200);
    }
}
