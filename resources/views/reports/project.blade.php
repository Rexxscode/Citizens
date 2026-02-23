<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Citizens Project Report</title>
    <style>
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 12px; color: #0f172a; }
        h1, h2 { margin: 0 0 8px; }
        h1 { color: #065f46; }
        .meta { margin-bottom: 12px; line-height: 1.6; }
        table { width: 100%; border-collapse: collapse; margin-top: 8px; }
        th, td { border: 1px solid #d1d5db; padding: 6px; text-align: left; }
        th { background: #ecfeff; }
        .badge { padding: 2px 8px; border-radius: 999px; background: #d1fae5; color: #065f46; display: inline-block; }
        .grid { width: 100%; margin-top: 10px; }
        .card { border: 1px solid #d1d5db; border-radius: 8px; padding: 8px; margin-bottom: 8px; }
        .muted { color: #64748b; font-size: 11px; }
        .evidence-photo { max-width: 180px; max-height: 110px; border: 1px solid #d1d5db; border-radius: 6px; margin-top: 6px; }
        .pill { display: inline-block; padding: 2px 6px; font-size: 10px; border-radius: 999px; background: #e2e8f0; color: #0f172a; }
        .page-break { page-break-before: always; }
    </style>
</head>
<body>
    <h1>Citizens Project Report</h1>
    <div class="meta">
        <strong>{{ $project->name }}</strong><br>
        Server: {{ $project->server_name }}<br>
        Manager: {{ $project->manager?->name }} ({{ $project->manager?->minecraft_username }})<br>
        Status: <span class="badge">{{ $project->status }}</span><br>
        Progress: {{ $project->progress_percentage }}%
    </div>

    <h2>Ringkasan Resource</h2>
    <table>
        <thead>
            <tr>
                <th>Resource</th>
                <th>Allocated</th>
                <th>Used</th>
                <th>Remaining</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($project->projectResources as $allocation)
            <tr>
                <td>{{ $allocation->resource?->name }}</td>
                <td>{{ $allocation->allocated_quantity }}</td>
                <td>{{ $allocation->used_quantity }}</td>
                <td>{{ $allocation->remaining_quantity }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <h2>Daftar Task</h2>
    <table>
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Priority</th>
                <th>Progress</th>
                <th>Deadline</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($project->tasks as $task)
            <tr>
                <td>{{ $task->title }}</td>
                <td>{{ $task->status }}</td>
                <td>{{ $task->priority }}</td>
                <td>{{ $task->progress_percentage }}%</td>
                <td>{{ optional($task->deadline)->format('Y-m-d H:i') }}</td>
            </tr>
            @endforeach
        </tbody>
    </table>

    <div class="page-break"></div>

    <h2>Bukti Kerja & Laporan Per Task</h2>
    <div class="grid">
        @foreach ($project->tasks as $task)
            <div class="card">
                <strong>{{ $task->title }}</strong>
                <div class="muted">Status: {{ $task->status }} | Progress: {{ $task->progress_percentage }}% | Updated: {{ optional($task->updated_at)->format('Y-m-d H:i') }}</div>

                @if ($task->screenshot_path)
                    <div style="margin-top: 6px;">
                        <span class="pill">Foto Bukti</span>
                        @php $proofFile = public_path('storage/'.$task->screenshot_path); @endphp
                        @if (is_file($proofFile))
                            <div>
                                <img src="{{ $proofFile }}" class="evidence-photo" alt="Proof Image">
                            </div>
                        @else
                            <div class="muted">Path: {{ $task->screenshot_path }}</div>
                        @endif
                    </div>
                @endif

                @if ($task->report_file_path)
                    <div style="margin-top: 6px;">
                        <span class="pill">File Laporan</span>
                        <div class="muted">Path: {{ $task->report_file_path }}</div>
                    </div>
                @endif

                @if ($task->comments->count() > 0)
                    <div style="margin-top: 8px;">
                        <strong>Komentar Laporan</strong>
                        <table>
                            <thead>
                                <tr>
                                    <th>Author</th>
                                    <th>Comment</th>
                                    <th>Evidence</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach ($task->comments as $comment)
                                    <tr>
                                        <td>{{ $comment->user?->name ?? '-' }}</td>
                                        <td>{{ $comment->comment }}</td>
                                        <td>
                                            @if ($comment->screenshot_path)
                                                <div>Photo: {{ $comment->screenshot_path }}</div>
                                            @endif
                                            @if (!empty($comment->attachments))
                                                <div>Attachments:</div>
                                                <ul style="margin: 0; padding-left: 15px;">
                                                    @foreach ($comment->attachments as $attachment)
                                                        <li>{{ $attachment }}</li>
                                                    @endforeach
                                                </ul>
                                            @endif
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        @endforeach
    </div>
</body>
</html>
