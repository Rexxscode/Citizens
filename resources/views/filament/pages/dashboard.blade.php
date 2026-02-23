<x-filament-panels::page>
    <section class="relative overflow-hidden rounded-2xl border border-emerald-500/20 bg-slate-950/70 p-6 shadow-2xl">
        <div class="absolute -left-20 top-[-40px] h-48 w-48 rounded-full bg-emerald-500/20 blur-3xl"></div>
        <div class="absolute right-[-60px] top-[-30px] h-48 w-48 rounded-full bg-cyan-400/20 blur-3xl"></div>

        <div class="relative">
            <p class="text-xs font-semibold uppercase tracking-[0.2em] text-emerald-300">Citizens Admin Command</p>
            <h2 class="mt-2 text-2xl font-bold text-white">Global Infrastructure Monitoring</h2>
            <p class="mt-2 max-w-3xl text-sm text-slate-300">
                Pantau proyek aktif, kesehatan resource server, dan produktivitas worker dari satu panel pusat.
            </p>
        </div>
    </section>

    <div class="mt-5 grid gap-4 md:grid-cols-2 xl:grid-cols-5">
        @php
            $resourceUsagePercent = $metrics['global_stock'] > 0
                ? min(100, round(($metrics['resource_usage'] / $metrics['global_stock']) * 100))
                : 0;
        @endphp

        <article class="rounded-xl border border-emerald-500/30 bg-slate-900/70 p-4">
            <p class="text-xs uppercase text-emerald-300">Active Projects</p>
            <p class="mt-2 text-2xl font-semibold text-white">{{ $metrics['active_projects'] }}</p>
        </article>
        <article class="rounded-xl border border-cyan-500/30 bg-slate-900/70 p-4">
            <p class="text-xs uppercase text-cyan-300">Reserved Resource</p>
            <p class="mt-2 text-2xl font-semibold text-white">{{ number_format($metrics['resource_usage']) }}</p>
        </article>
        <article class="rounded-xl border border-slate-600 bg-slate-900/70 p-4">
            <p class="text-xs uppercase text-slate-300">Global Stock</p>
            <p class="mt-2 text-2xl font-semibold text-white">{{ number_format($metrics['global_stock']) }}</p>
        </article>
        <article class="rounded-xl border border-indigo-500/30 bg-slate-900/70 p-4">
            <p class="text-xs uppercase text-indigo-300">Worker Productivity</p>
            <p class="mt-2 text-2xl font-semibold text-white">{{ $metrics['worker_productivity'] }}%</p>
        </article>
        <article class="rounded-xl border border-amber-500/30 bg-slate-900/70 p-4">
            <p class="text-xs uppercase text-amber-300">Online Workers</p>
            <p class="mt-2 text-2xl font-semibold text-white">{{ $metrics['online_workers'] }}</p>
        </article>
    </div>

    <section class="mt-4 rounded-xl border border-slate-700 bg-slate-900/70 p-4">
        <div class="mb-2 flex items-center justify-between">
            <h3 class="text-sm font-semibold text-white">Global Resource Pressure</h3>
            <span class="text-xs text-slate-400">{{ $resourceUsagePercent }}%</span>
        </div>
        <div class="h-2 w-full overflow-hidden rounded-full bg-slate-800">
            <div
                class="h-full rounded-full bg-gradient-to-r from-emerald-400 to-cyan-400"
                style="width: {{ $resourceUsagePercent }}%"
            ></div>
        </div>
    </section>

    <div class="mt-6 rounded-xl border border-slate-700 bg-gray-900 p-4">
        <h3 class="text-sm font-semibold text-white">Latest Projects</h3>
        <div class="mt-3 overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-700 text-sm">
                <thead>
                    <tr class="text-left text-slate-400">
                        <th class="px-2 py-2">Project</th>
                        <th class="px-2 py-2">Manager</th>
                        <th class="px-2 py-2">Status</th>
                        <th class="px-2 py-2">Progress</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800 text-slate-200">
                    @foreach ($latestProjects as $project)
                        <tr>
                            <td class="px-2 py-2">{{ $project->name }}</td>
                            <td class="px-2 py-2">{{ $project->manager?->name ?? '-' }}</td>
                            <td class="px-2 py-2 capitalize">{{ str_replace('_', ' ', $project->status) }}</td>
                            <td class="px-2 py-2">{{ $project->progress_percentage }}%</td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</x-filament-panels::page>
