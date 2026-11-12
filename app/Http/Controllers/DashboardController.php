<?php

namespace App\Http\Controllers;

use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Models\FacilityCategory;
use App\Models\Report;
use App\Models\ReportEvent;
use Illuminate\Database\Query\JoinClause;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;
use LogicException;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        abort_unless($request->user()->role->canViewDashboard(), 403);

        $statusCounts = Report::query()
            ->select('status')
            ->selectRaw('COUNT(*) AS total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $priorityCounts = Report::query()
            ->whereNotNull('priority')
            ->select('priority')
            ->selectRaw('COUNT(*) AS total')
            ->groupBy('priority')
            ->pluck('total', 'priority');
        $averageResponseSeconds = $this->averageResponseSeconds();
        $averageResolutionSeconds = $this->averageResolutionSeconds();

        $summary = [
            'total_reports' => Report::query()->count(),
            'open_reports' => Report::query()
                ->whereNotIn('status', [ReportStatus::Completed->value, ReportStatus::Rejected->value])
                ->count(),
            'overdue_reports' => Report::query()
                ->whereNotNull('due_at')
                ->where('due_at', '<', now())
                ->whereNotIn('status', [ReportStatus::Completed->value, ReportStatus::Rejected->value])
                ->count(),
            'statuses' => collect(ReportStatus::cases())
                ->mapWithKeys(fn (ReportStatus $status): array => [$status->value => (int) ($statusCounts[$status->value] ?? 0)])
                ->all(),
            'priorities' => collect(ReportPriority::cases())
                ->mapWithKeys(fn (ReportPriority $priority): array => [$priority->value => (int) ($priorityCounts[$priority->value] ?? 0)])
                ->all(),
            'average_response_hours' => $averageResponseSeconds !== null
                ? round($averageResponseSeconds / 3600, 1)
                : null,
            'average_resolution_hours' => $averageResolutionSeconds !== null
                ? round($averageResolutionSeconds / 3600, 1)
                : null,
        ];

        $categories = FacilityCategory::query()
            ->leftJoin('reports', 'reports.category_id', '=', 'facility_categories.id')
            ->select('facility_categories.name')
            ->selectRaw('COUNT(reports.id) AS report_count')
            ->groupBy('facility_categories.id', 'facility_categories.name')
            ->havingRaw('COUNT(reports.id) > 0')
            ->orderByDesc('report_count')
            ->orderBy('facility_categories.name')
            ->get();

        $locations = Report::query()
            ->select('location')
            ->selectRaw('COUNT(*) AS report_count')
            ->groupBy('location')
            ->orderByDesc('report_count')
            ->orderBy('location')
            ->limit(8)
            ->get();

        return view('dashboard.index', compact('categories', 'locations', 'summary'));
    }

    private function averageResponseSeconds(): ?float
    {
        $driver = DB::connection()->getDriverName();
        $duration = match ($driver) {
            'mysql' => 'TIMESTAMPDIFF(SECOND, reports.created_at, responses.responded_at)',
            'sqlite' => '(julianday(responses.responded_at) - julianday(reports.created_at)) * 86400',
            'pgsql' => 'EXTRACT(EPOCH FROM (responses.responded_at - reports.created_at))',
            default => throw new LogicException("Unsupported database driver for dashboard metrics: {$driver}"),
        };
        $responses = ReportEvent::query()
            ->select('report_id')
            ->selectRaw('MIN(created_at) AS responded_at')
            ->where('status', '!=', ReportStatus::New->value)
            ->groupBy('report_id');

        $seconds = Report::query()
            ->joinSub($responses, 'responses', fn (JoinClause $join) => $join->on('reports.id', '=', 'responses.report_id'))
            ->selectRaw("AVG({$duration}) AS average_seconds")
            ->value('average_seconds');

        return $seconds === null ? null : (float) $seconds;
    }

    private function averageResolutionSeconds(): ?float
    {
        $driver = DB::connection()->getDriverName();
        $duration = match ($driver) {
            'mysql' => 'TIMESTAMPDIFF(SECOND, created_at, completed_at)',
            'sqlite' => '(julianday(completed_at) - julianday(created_at)) * 86400',
            'pgsql' => 'EXTRACT(EPOCH FROM (completed_at - created_at))',
            default => throw new LogicException("Unsupported database driver for dashboard metrics: {$driver}"),
        };
        $seconds = Report::query()
            ->whereNotNull('completed_at')
            ->selectRaw("AVG({$duration}) AS average_seconds")
            ->value('average_seconds');

        return $seconds === null ? null : (float) $seconds;
    }
}
