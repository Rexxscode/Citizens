import { Head, Link } from "@inertiajs/react";
import { Bar, Line } from "react-chartjs-2";
import { AppShell } from "@/components/layout/AppShell";
import { Card, CardDescription, CardTitle } from "@/components/ui/card";
import { Progress } from "@/components/ui/progress";
import { Badge } from "@/components/ui/badge";
import { baseChartOptions } from "@/features/charts/chart-config";

export default function WorkerProgressIndex({ stats, statusBreakdown, recentDeadlines, monthlyTrend }) {
    const statusChartData = {
        labels: Object.keys(statusBreakdown ?? {}).map((status) => status.replaceAll("_", " ")),
        datasets: [
            {
                label: "Tasks",
                data: Object.values(statusBreakdown ?? {}).map((value) => Number(value ?? 0)),
                backgroundColor: "rgba(56, 189, 248, 0.7)",
                borderRadius: 8,
            },
        ],
    };

    const trendChartData = {
        labels: (monthlyTrend ?? []).map((item) => item.month),
        datasets: [
            {
                label: "Average Progress %",
                data: (monthlyTrend ?? []).map((item) => Number(item.average_progress ?? 0)),
                borderColor: "rgba(16, 185, 129, 1)",
                backgroundColor: "rgba(16, 185, 129, 0.2)",
                fill: true,
                tension: 0.35,
                pointRadius: 3,
            },
        ],
    };

    return (
        <>
            <Head title="My Progress" />
            <AppShell>
                <section className="mb-4">
                    <h1 className="font-display text-2xl">Progress Hub</h1>
                    <p className="text-sm text-muted-foreground">
                        Pantau performa pribadi, status task, dan timeline deadline aktif Anda.
                    </p>
                </section>

                <section className="grid gap-4 md:grid-cols-5">
                    <Card>
                        <CardDescription>Active Tasks</CardDescription>
                        <CardTitle>{stats.active_tasks}</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>Completed Tasks</CardDescription>
                        <CardTitle>{stats.completed_tasks}</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>Average Progress</CardDescription>
                        <CardTitle>{stats.average_progress}%</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>XP</CardDescription>
                        <CardTitle>{stats.xp}</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>Skill Level</CardDescription>
                        <CardTitle>Lv. {stats.skill_level}</CardTitle>
                    </Card>
                </section>

                <section className="mt-4 grid gap-4 lg:grid-cols-2">
                    <Card>
                        <CardTitle>Status Breakdown</CardTitle>
                        <CardDescription>Distribusi status task Anda.</CardDescription>
                        <div className="mt-4 h-72">
                            <Bar
                                data={statusChartData}
                                options={{
                                    ...baseChartOptions,
                                    plugins: { ...baseChartOptions.plugins, legend: { display: false } },
                                }}
                            />
                        </div>
                    </Card>

                    <Card>
                        <CardTitle>Progress Trend (6 Months)</CardTitle>
                        <CardDescription>Rata-rata progress task yang Anda update.</CardDescription>
                        <div className="mt-4 h-72">
                            <Line
                                data={trendChartData}
                                options={{
                                    ...baseChartOptions,
                                    plugins: { ...baseChartOptions.plugins, legend: { display: false } },
                                    scales: {
                                        ...baseChartOptions.scales,
                                        y: {
                                            ...baseChartOptions.scales.y,
                                            beginAtZero: true,
                                            max: 100,
                                        },
                                    },
                                }}
                            />
                        </div>
                    </Card>
                </section>

                <section className="mt-4">
                    <Card>
                        <CardTitle>Upcoming Deadlines</CardTitle>
                        <CardDescription>Task yang perlu prioritas dalam waktu dekat.</CardDescription>
                        <div className="mt-4 space-y-2">
                            {recentDeadlines.length === 0 && (
                                <p className="text-sm text-muted-foreground">Tidak ada deadline dekat saat ini.</p>
                            )}
                            {recentDeadlines.map((task) => (
                                <Link
                                    key={task.id}
                                    href={`/worker/tasks/${task.id}`}
                                    className="block rounded-lg border border-border/70 p-3"
                                >
                                    <div className="flex flex-wrap items-center justify-between gap-2">
                                        <p className="text-sm font-semibold">{task.title}</p>
                                        <Badge variant={task.status === "completed" ? "success" : "warning"}>
                                            {task.status}
                                        </Badge>
                                    </div>
                                    <p className="text-xs text-muted-foreground">
                                        {task.project?.name} | {task.project?.server_name}
                                    </p>
                                    <Progress value={task.progress_percentage} className="mt-2" />
                                </Link>
                            ))}
                        </div>
                    </Card>
                </section>
            </AppShell>
        </>
    );
}
