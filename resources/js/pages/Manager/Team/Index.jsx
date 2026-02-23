import { Head } from "@inertiajs/react";
import { Bar, Doughnut } from "react-chartjs-2";
import { AppShell } from "@/components/layout/AppShell";
import { Card, CardDescription, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Progress } from "@/components/ui/progress";
import { baseChartOptions } from "@/features/charts/chart-config";

export default function ManagerTeamIndex({ workers, summary }) {
    const workerLabels = workers.slice(0, 8).map((worker) => worker.minecraft_username ?? worker.name);

    const performanceChartData = {
        labels: workerLabels,
        datasets: [
            {
                label: "Average Progress %",
                data: workers.slice(0, 8).map((worker) => Number(worker.average_progress ?? 0)),
                backgroundColor: "rgba(56, 189, 248, 0.7)",
                borderRadius: 8,
            },
        ],
    };

    const completionRatioChartData = {
        labels: ["Completed Tasks", "Active Tasks"],
        datasets: [
            {
                data: [Number(summary.completed_tasks ?? 0), Number(summary.active_tasks ?? 0)],
                backgroundColor: ["rgba(16, 185, 129, 0.8)", "rgba(251, 191, 36, 0.8)"],
                borderColor: "rgba(15, 23, 42, 1)",
                borderWidth: 2,
            },
        ],
    };

    return (
        <>
            <Head title="Team Command" />
            <AppShell>
                <section className="mb-4">
                    <h1 className="font-display text-2xl">Team Command</h1>
                    <p className="text-sm text-muted-foreground">
                        Pantau performa worker, produktivitas tim, dan kecepatan eksekusi task.
                    </p>
                </section>

                <section className="grid gap-4 md:grid-cols-4">
                    <Card>
                        <CardDescription>Team Size</CardDescription>
                        <CardTitle>{summary.team_size}</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>Active Tasks</CardDescription>
                        <CardTitle>{summary.active_tasks}</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>Completed Tasks</CardDescription>
                        <CardTitle>{summary.completed_tasks}</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>Average Team Progress</CardDescription>
                        <CardTitle>{summary.average_progress}%</CardTitle>
                    </Card>
                </section>

                <section className="mt-4 grid gap-4 lg:grid-cols-2">
                    <Card>
                        <CardTitle>Worker Progress Leaderboard</CardTitle>
                        <CardDescription>Rata-rata progress per worker.</CardDescription>
                        <div className="mt-4 h-72">
                            <Bar
                                data={performanceChartData}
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

                    <Card>
                        <CardTitle>Team Completion Ratio</CardTitle>
                        <CardDescription>Perbandingan task aktif dengan task selesai.</CardDescription>
                        <div className="mt-4 h-72">
                            <Doughnut data={completionRatioChartData} options={{ ...baseChartOptions, scales: undefined }} />
                        </div>
                    </Card>
                </section>

                <section className="mt-4 grid gap-4 xl:grid-cols-2">
                    {workers.length === 0 && (
                        <Card>
                            <CardDescription>Belum ada worker yang ditugaskan pada proyek manager.</CardDescription>
                        </Card>
                    )}

                    {workers.map((worker) => (
                        <Card key={worker.id}>
                            <div className="flex flex-wrap items-start justify-between gap-3">
                                <div>
                                    <CardTitle>{worker.name}</CardTitle>
                                    <CardDescription>@{worker.minecraft_username}</CardDescription>
                                </div>
                                <Badge variant={worker.completion_rate >= 70 ? "success" : "warning"}>
                                    Completion {worker.completion_rate}%
                                </Badge>
                            </div>

                            <div className="mt-4 grid grid-cols-2 gap-2 text-xs">
                                <div className="rounded-md border border-border/70 bg-muted/30 px-3 py-2">
                                    XP {worker.xp}
                                </div>
                                <div className="rounded-md border border-border/70 bg-muted/30 px-3 py-2">
                                    Skill Lv. {worker.skill_level}
                                </div>
                                <div className="rounded-md border border-border/70 bg-muted/30 px-3 py-2">
                                    Active {worker.active_tasks}
                                </div>
                                <div className="rounded-md border border-border/70 bg-muted/30 px-3 py-2">
                                    Done {worker.completed_tasks}
                                </div>
                            </div>

                            <Progress value={worker.average_progress} className="mt-4" />
                            <div className="mt-2 flex items-center justify-between text-xs text-muted-foreground">
                                <span>Average progress</span>
                                <span>{worker.average_progress}%</span>
                            </div>
                        </Card>
                    ))}
                </section>
            </AppShell>
        </>
    );
}
