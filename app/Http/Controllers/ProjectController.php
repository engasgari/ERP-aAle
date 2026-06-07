<?php
namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class ProjectController extends Controller
{
    public function index(Request $request)
    {
        $query = Project::query();

        if ($request->filled('name')) {
            $query->where(function ($projectQuery) use ($request) {
                $projectQuery->where('name', 'like', '%' . $request->name . '%')
                    ->orWhere('description', 'like', '%' . $request->name . '%');
            });
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('start_date')) {
            $startDate = jalaliToGregorianDate($request->start_date);
            if ($startDate) {
                $query->whereDate('start_date', '>=', $startDate);
            }
        }

        if ($request->filled('end_date')) {
            $endDate = jalaliToGregorianDate($request->end_date);
            if ($endDate) {
                $query->whereDate('end_date', '<=', $endDate);
            }
        }

        $projects = $query->latest()->paginate(12)->withQueryString();

        $dateErrors = [
            'start_date' => $request->filled('start_date') && !jalaliToGregorianDate($request->start_date) ? 'تاریخ شروع معتبر نیست.' : null,
            'end_date' => $request->filled('end_date') && !jalaliToGregorianDate($request->end_date) ? 'تاریخ پایان معتبر نیست.' : null,
        ];

        return view('projects.index', compact('projects', 'dateErrors'));
    }

    public function create()
    {
        return view('projects.create');
    }

    public function show(Project $project)
    {
        $project->load(['financialTransactions', 'workLogs.employee', 'warehouseTransactions.warehouse']);

        return view('projects.show', compact('project'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'start_date' => jalaliToGregorianDate($request->input('start_date')),
            'end_date' => jalaliToGregorianDate($request->input('end_date')),
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
        ]);

        Project::create($request->all());

        return redirect()->route('projects.index')
            ->with('success', 'پروژه با موفقیت ایجاد شد!');
    }

    public function edit(Project $project)
    {
        return view('projects.edit', compact('project'));
    }

    public function update(Request $request, Project $project)
    {
        $request->merge([
            'start_date' => jalaliToGregorianDate($request->input('start_date')),
            'end_date' => jalaliToGregorianDate($request->input('end_date')),
        ]);

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after:start_date',
        ]);

        $project->update($request->all());

        return redirect()->route('projects.index')
            ->with('success', 'پروژه با موفقیت ویرایش شد!');
    }

    public function destroy(Project $project)
    {
        $project->delete();

        return redirect()->route('projects.index')
            ->with('success', 'پروژه با موفقیت حذف شد!');
    }
}
