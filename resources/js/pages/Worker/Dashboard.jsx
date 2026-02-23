import { Head, Link, router, usePage } from "@inertiajs/react";
import { useCallback, useMemo } from "react";
import { Doughnut, Line } from "react-chartjs-2";
import { AppShell } from "@/components/layout/AppShell";
import { Card, CardDescription, CardTitle } from "@/components/ui/card";
import { Progress } from "@/components/ui/progress";
import { useProjectTaskProgressListener } from "@/features/realtime/useProjectTaskProgressListener";
import { useUserNotificationListener } from "@/features/realtime/useUserNotificationListener";
import { baseChartOptions } from "@/features/charts/chart-config";

export default function WorkerDashboard({ stats, projectIds, activeTasks, notifications }) {
    const { props } = usePage();
    const userId = props?.auth?.user?.id;

    const handleTaskRealtime = useCallback(() => {
        router.reload({
            only: ["stats", "projectIds", "activeTasks", "notifications"],
            preserveScroll: true,
        });
    }, []);

    const handleNotificationRealtime = useCallback(() => {
        router.reload({
            only: ["notifications"],
            preserveScroll: true,
        });
    }, []);

    useProjectTaskProgressListener(projectIds, handleTaskRealtime);
    useUserNotificationListener(userId, handleNotificationRealtime);

    const taskStatusChart = useMemo(() => {
        return {
            labels: ["Completed", "Active"],
            datasets: [
                {
                    label: "Tasks",
                    data: [Number(stats.completed_tasks ?? 0), Number(stats.active_tasks ?? 0)],
                    backgroundColor: ["rgba(16, 185, 129, 0.8)", "rgba(56, 189, 248, 0.8)"],
                    borderColor: "rgba(15, 23, 42, 1)",
                    borderWidth: 2,
                },
            ],
        };
    }, [stats]);

    const progressTrendChart = useMemo(() => {
        const labels = (activeTasks ?? []).map((task, index) => `Task ${index + 1}`);

        return {
            labels,
            datasets: [
                {
                    label: "Progress %",
                    data: (activeTasks ?? []).map((task) => Number(task.progress_percentage ?? 0)),
                    borderColor: "rgba(16, 185, 129, 1)",
                    backgroundColor: "rgba(16, 185, 129, 0.2)",
                    fill: true,
                    tension: 0.35,
                    pointRadius: 3,
                },
            ],
        };
    }, [activeTasks]);

    return (
        <>
            <Head title="Worker Dashboard" />
            <AppShell>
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

                <section className="mt-4 grid gap-3 md:grid-cols-3">
                    <Link
                        href="/worker/progress"
                        className="rounded-xl border border-border/70 bg-card/90 px-4 py-3 text-sm transition hover:border-mc-diamond/50 hover:bg-card"
                    >
                        <p className="font-semibold">Progress Hub</p>
                        <p className="text-xs text-muted-foreground">Analisis performa pribadi dan deadline.</p>
                    </Link>
                    <Link
                        href="/worker/resources"
                        className="rounded-xl border border-border/70 bg-card/90 px-4 py-3 text-sm transition hover:border-mc-diamond/50 hover:bg-card"
                    >
                        <p className="font-semibold">Resource Logs</p>
                        <p className="text-xs text-muted-foreground">Riwayat resource usage yang Anda catat.</p>
                    </Link>
                    <Link
                        href="/worker/notifications"
                        className="rounded-xl border border-border/70 bg-card/90 px-4 py-3 text-sm transition hover:border-mc-diamond/50 hover:bg-card"
                    >
                        <p className="font-semibold">Notification Center</p>
                        <p className="text-xs text-muted-foreground">Lihat semua update sistem dan task.</p>
                    </Link>
                </section>

                <section className="mt-6 grid gap-4 lg:grid-cols-2">
                    <Card>
                        <CardTitle>Active Task Queue</CardTitle>
                        <div className="mt-4 space-y-2">
                            {activeTasks.map((task) => (
                                <Link
                                    key={task.id}
                                    href={`/worker/tasks/${task.id}`}
                                    className="block rounded-md border border-border p-3"
                                >
                                    <div className="flex items-center justify-between">
                                        <p className="text-sm font-semibold">{task.title}</p>
                                        <span className="text-xs text-muted-foreground">{task.status}</span>
                                    </div>
                                    <p className="text-xs text-muted-foreground">{task.project.name}</p>
                                    <Progress value={task.progress_percentage} className="mt-2" />
                                </Link>
                            ))}
                        </div>
                    </Card>

                    <Card>
                        <CardTitle>Latest Notifications</CardTitle>
                        <div className="mt-4 space-y-2">
                            {(notifications ?? []).length === 0 && (
                                <p className="text-sm text-muted-foreground">No new notifications.</p>
                            )}
                            {(notifications ?? []).map((item) => (
                                <div key={item.id} className="rounded-md border border-border px-3 py-2">
                                    <p className="text-sm font-medium">{item.data?.title ?? item.type}</p>
                                    <p className="text-xs text-muted-foreground">
                                        {item.data?.task_title ?? "System notification"}
                                    </p>
                                </div>
                            ))}
                        </div>
                    </Card>
                </section>

                <section className="mt-4 grid gap-4 lg:grid-cols-2">
                    <Card>
                        <CardTitle>Task Completion Ratio</CardTitle>
                        <CardDescription>Proporsi task aktif vs selesai.</CardDescription>
                        <div className="mt-4 h-72">
                            <Doughnut data={taskStatusChart} options={{ ...baseChartOptions, scales: undefined }} />
                        </div>
                    </Card>

                    <Card>
                        <CardTitle>Active Task Progress Trend</CardTitle>
                        <CardDescription>Snapshot progres task aktif Anda.</CardDescription>
                        <div className="mt-4 h-72">
                            <Line
                                data={progressTrendChart}
                                options={{
                                    ...baseChartOptions,
                                    plugins: {
                                        ...baseChartOptions.plugins,
                                        legend: { display: false },
                                    },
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
            </AppShell>
        </>
    );
}


