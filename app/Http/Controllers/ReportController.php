<?php

namespace App\Http\Controllers;

use App\Enums\ReporterUrgency;
use App\Enums\ReportPriority;
use App\Enums\ReportStatus;
use App\Enums\UserRole;
use App\Models\FacilityCategory;
use App\Models\Report;
use App\Models\ReportAttachment;
use App\Models\User;
use App\Notifications\ReportStatusChanged;
use App\Services\ReportImageCompressor;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $reports = Report::query()
            ->with(['category', 'reporter', 'assignee'])
            ->when(
                ! $user->role->canManageReports() && $user->role !== UserRole::Technician,
                fn (Builder $query) => $query->where('reporter_id', $user->id),
            )
            ->when(
                $user->role === UserRole::Technician,
                fn (Builder $query) => $query->where('assigned_to', $user->id),
            )
            ->when($request->filled('status'), fn (Builder $query) => $query->where('status', $request->string('status')))
            ->when($request->filled('category'), fn (Builder $query) => $query->where('category_id', $request->integer('category')))
            ->when($request->filled('q'), function (Builder $query) use ($request) {
                $search = '%'.$request->string('q').'%';

                $query->where(fn (Builder $query) => $query
                    ->where('ticket_number', 'like', $search)
                    ->orWhere('title', 'like', $search)
                    ->orWhere('location', 'like', $search));
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('reports.index', [
            'reports' => $reports,
            'categories' => FacilityCategory::query()->where('is_active', true)->orderBy('name')->get(),
            'statuses' => ReportStatus::cases(),
        ]);
    }

    public function create(): View
    {
        return view('reports.create', [
            'categories' => FacilityCategory::query()->where('is_active', true)->orderBy('name')->get(),
            'urgencies' => ReporterUrgency::cases(),
        ]);
    }

    public function store(Request $request, ReportImageCompressor $compressor): RedirectResponse
    {
        Gate::authorize('create', Report::class);

        $data = $request->validate([
            'title' => ['required', 'string', 'max:150'],
            'category_id' => ['required', 'integer', Rule::exists('facility_categories', 'id')->where('is_active', true)],
            'location' => ['required', 'string', 'max:150'],
            'description' => ['required', 'string', 'max:5000'],
            'reporter_urgency' => ['required', Rule::enum(ReporterUrgency::class)],
            'is_anonymous' => ['sometimes', 'boolean'],
            'photos' => ['required', 'array', 'min:1', 'max:3'],
            'photos.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $report = null;
        $storedPaths = [];

        try {
            DB::transaction(function () use ($request, $data, $compressor, &$report, &$storedPaths) {
                $report = Report::query()->create([
                    'reporter_id' => $request->user()->id,
                    'category_id' => $data['category_id'],
                    'location' => $data['location'],
                    'title' => $data['title'],
                    'description' => $data['description'],
                    'reporter_urgency' => $data['reporter_urgency'],
                    'status' => ReportStatus::New,
                    'is_anonymous' => (bool) ($data['is_anonymous'] ?? false),
                ]);
                $report->forceFill([
                    'ticket_number' => sprintf('ADU-%s-%04d', now()->format('Y'), $report->id),
                ])->save();

                foreach ($request->file('photos') as $photo) {
                    $path = sprintf('reports/%s/%s.webp', $report->id, Str::uuid());
                    $compressed = $compressor->compress($photo);

                    if (! Storage::disk('local')->put($path, $compressed)) {
                        throw new RuntimeException('Foto gagal disimpan.');
                    }

                    $storedPaths[] = $path;
                    $report->attachments()->create([
                        'uploaded_by' => $request->user()->id,
                        'path' => $path,
                        'kind' => 'initial',
                    ]);
                }

                $report->events()->create([
                    'user_id' => $request->user()->id,
                    'status' => ReportStatus::New,
                    'message' => 'Laporan dibuat.',
                ]);
            });
        } catch (Throwable $exception) {
            if ($storedPaths !== []) {
                Storage::disk('local')->delete($storedPaths);
            }

            throw $exception;
        }

        $administrators = User::query()
            ->whereIn('role', [UserRole::FacilitiesAdmin->value, UserRole::SuperAdmin->value])
            ->where('is_active', true)
            ->get();
        Notification::send($administrators, new ReportStatusChanged($report));

        return redirect()
            ->route('reports.show', $report)
            ->with('success', 'Laporan berhasil dikirim. Nomor tiket: '.$report->ticket_number);
    }

    public function show(Report $report): View
    {
        Gate::authorize('view', $report);

        return view('reports.show', [
            'report' => $report->load([
                'category',
                'reporter',
                'assignee',
                'attachments',
                'rating',
                'events' => fn ($query) => $query->where('is_internal', false)->with('user')->oldest(),
            ]),
            'technicians' => User::query()
                ->where('role', UserRole::Technician->value)
                ->where('is_active', true)
                ->orderBy('name')
                ->get(),
        ]);
    }

    public function update(Request $request, Report $report, ReportImageCompressor $compressor): RedirectResponse
    {
        $actor = $request->user();
        $isAdmin = $actor->role->canManageReports();
        $isAssignedTechnician = $actor->role === UserRole::Technician && $report->assigned_to === $actor->id;
        $isReporterResponding = $report->reporter_id === $actor->id
            && $report->status === ReportStatus::Completed;

        abort_unless($isAdmin || $isAssignedTechnician || $isReporterResponding, 403);

        $rules = match (true) {
            $isAdmin => [
                'status' => ['required', Rule::in([
                    ReportStatus::Verified->value,
                    ReportStatus::Assigned->value,
                    ReportStatus::Rejected->value,
                    ReportStatus::Deferred->value,
                ])],
                'priority' => ['required', Rule::enum(ReportPriority::class)],
                'assigned_to' => [
                    Rule::requiredIf($request->input('status') === ReportStatus::Assigned->value),
                    'nullable',
                    Rule::exists('users', 'id')->where('role', UserRole::Technician->value)->where('is_active', true),
                ],
                'due_at' => [Rule::requiredIf($request->input('status') === ReportStatus::Assigned->value), 'nullable', 'date'],
                'note' => [
                    Rule::requiredIf(in_array($request->input('status'), [ReportStatus::Rejected->value, ReportStatus::Deferred->value], true)),
                    'nullable',
                    'string',
                    'max:1000',
                ],
            ],
            $isAssignedTechnician => [
                'status' => ['required', Rule::in([ReportStatus::InProgress->value, ReportStatus::Completed->value])],
                'note' => ['nullable', 'string', 'max:1000'],
                'completion_photo' => [
                    Rule::requiredIf($request->input('status') === ReportStatus::Completed->value),
                    'nullable',
                    'image',
                    'mimes:jpg,jpeg,png,webp',
                    'max:5120',
                ],
            ],
            default => array_merge([
                'status' => [
                    'required',
                    Rule::in($report->reporter_confirmed_at === null && ! $report->rating()->exists()
                        ? [ReportStatus::Completed->value, ReportStatus::Reopened->value]
                        : [ReportStatus::Reopened->value]),
                ],
                'note' => [
                    Rule::requiredIf($request->input('status') === ReportStatus::Reopened->value),
                    'nullable',
                    'string',
                    'max:1000',
                ],
            ], $request->input('status') === ReportStatus::Completed->value ? [
                'score' => ['required', 'integer', 'between:1,5'],
                'comment' => ['nullable', 'string', 'max:1000'],
            ] : []),
        };

        $data = $request->validate($rules);
        $newStatus = ReportStatus::from($data['status']);
        $previousStatus = $report->status;
        $storedPath = null;

        try {
            DB::transaction(function () use ($request, $data, $report, $actor, $isAdmin, $isAssignedTechnician, $isReporterResponding, $newStatus, $compressor, &$storedPath) {
                if ($isAdmin) {
                    $report->priority = $data['priority'];

                    if ($newStatus === ReportStatus::Assigned) {
                        $report->assigned_to = $data['assigned_to'];
                        $report->due_at = $data['due_at'];
                    }
                }

                if ($newStatus === ReportStatus::Completed && $report->status !== ReportStatus::Completed) {
                    $report->completed_at = now();
                } elseif ($newStatus !== ReportStatus::Completed) {
                    $report->completed_at = null;
                    $report->reporter_confirmed_at = null;
                }

                if ($isReporterResponding && $newStatus === ReportStatus::Completed) {
                    $report->reporter_confirmed_at = now();
                }

                $report->status = $newStatus;
                $report->save();

                if ($isAssignedTechnician && $newStatus === ReportStatus::Completed) {
                    $storedPath = sprintf('reports/%s/%s.webp', $report->id, Str::uuid());
                    $compressed = $compressor->compress($request->file('completion_photo'));

                    if (! Storage::disk('local')->put($storedPath, $compressed)) {
                        throw new RuntimeException('Foto bukti perbaikan gagal disimpan.');
                    }

                    $report->attachments()->create([
                        'uploaded_by' => $actor->id,
                        'path' => $storedPath,
                        'kind' => 'repair',
                    ]);
                }

                $report->events()->create([
                    'user_id' => $actor->id,
                    'status' => $newStatus,
                    'message' => $isReporterResponding && $newStatus === ReportStatus::Completed
                        ? 'Pelapor mengonfirmasi perbaikan.'
                        : ($data['note'] ?? 'Status laporan diperbarui.'),
                ]);

                if ($isReporterResponding && $newStatus === ReportStatus::Completed) {
                    $report->rating()->create([
                        'user_id' => $actor->id,
                        'score' => $data['score'],
                        'comment' => $data['comment'] ?? null,
                    ]);
                } elseif ($isReporterResponding && $newStatus === ReportStatus::Reopened) {
                    $report->rating()->delete();
                }
            });
        } catch (Throwable $exception) {
            if ($storedPath !== null) {
                Storage::disk('local')->delete($storedPath);
            }

            throw $exception;
        }

        if ($newStatus !== $previousStatus) {
            $recipients = $newStatus === ReportStatus::Reopened
                ? User::query()
                    ->whereIn('role', [UserRole::FacilitiesAdmin->value, UserRole::SuperAdmin->value])
                    ->where('is_active', true)
                    ->get()
                    ->push($report->assignee)
                    ->filter()
                    ->unique('id')
                : collect([$report->reporter, $report->assignee])
                    ->filter()
                    ->unique('id');

            Notification::send($recipients, new ReportStatusChanged($report->refresh()));
        }

        return redirect()
            ->route('reports.show', $report)
            ->with('success', 'Pembaruan laporan berhasil disimpan.');
    }

    public function attachment(ReportAttachment $attachment)
    {
        Gate::authorize('view', $attachment->report);

        abort_unless(Storage::disk('local')->exists($attachment->path), 404);

        return Storage::disk('local')->response($attachment->path, headers: [
            'Content-Type' => 'image/webp',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
