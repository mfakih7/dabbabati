<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportManagementController extends Controller
{
    public function index(): View
    {
        $reports = Report::query()
            ->with(['user.profile', 'post.user.profile'])
            ->latest()
            ->paginate(30);

        return view('admin.reports.index', [
            'reports' => $reports,
        ]);
    }

    public function destroy(Request $request, Report $report): RedirectResponse
    {
        $report->delete();

        return back()->with('success', 'Report deleted.');
    }
}
