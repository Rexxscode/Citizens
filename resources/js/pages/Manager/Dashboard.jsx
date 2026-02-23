import { Head, Link, router, usePage } from "@inertiajs/react";
import { useCallback, useMemo } from "react";
import { Bar, Doughnut } from "react-chartjs-2";
import { AppShell } from "@/components/layout/AppShell";
import { Card, CardDescription, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Progress } from "@/components/ui/progress";
import { useProjectTaskProgressListener } from "@/features/realtime/useProjectTaskProgressListener";
import { useUserNotificationListener } from "@/features/realtime/useUserNotificationListener";
import { baseChartOptions } from "@/features/charts/chart-config";

export default function ManagerDashboard({ stats, projectIds, nearestDeadlines, kanbanSnapshot }) {
    const { props } = usePage();
    const userId = props?.auth?.user?.id;

    const handleProjectProgressEvent = useCallback(() => {
        router.reload({
            only: ["stats", "projectIds", "nearestDeadlines", "kanbanSnapshot", "notifications"],
            preserveScroll: true,
        });
    }, []);

    const handleUserNotification = useCallback(() => {
        router.reload({
            only: ["notifications"],
            preserveScroll: true,
        });
    }, []);

    useProjectTaskProgressListener(projectIds, handleProjectProgressEvent);
    useUserNotificationListener(userId, handleUserNotification);

    const kanbanChartData = useMemo(() => {
        const labels = Object.keys(kanbanSnapshot ?? {}).map((status) => status.replaceAll("_", " "));
        const values = Object.values(kanbanSnapshot ?? {}).map((value) => Number(value));

        return {
            labels,
            datasets: [
                {
                    label: "Tasks",
                    data: values,
                    backgroundColor: [
                        "rgba(56, 189, 248, 0.75)",
                        "rgba(16, 185, 129, 0.75)",
                        "rgba(244, 63, 94, 0.75)",
                        "rgba(251, 191, 36, 0.75)",
                        "rgba(168, 85, 247, 0.75)",
                    ],
                    borderColor: "rgba(15, 23, 42, 1)",
                    borderWidth: 2,
                },
            ],
        };
    }, [kanbanSnapshot]);

    const deadlineChartData = useMemo(() => {
        const labels = (nearestDeadlines ?? []).map((task) => {
            const title = task?.title ?? "Task";
            return title.length > 16 ? `${title.slice(0, 16)}...` : title;
        });

        return {
            labels,
            datasets: [
                {
                    label: "Progress %",
                    data: (nearestDeadlines ?? []).map((task) => Number(task.progress_percentage ?? 0)),
                    backgroundColor: "rgba(16, 185, 129, 0.65)",
                    borderColor: "rgba(16, 185, 129, 1)",
                    borderWidth: 1,
                    borderRadius: 8,
                },
            ],
        };
    }, [nearestDeadlines]);

    return (
        <>
            <Head title="Manager Dashboard" />
            <AppShell>
                <section className="grid gap-4 md:grid-cols-4">
                    <Card>
                        <CardDescription>Active Projects</CardDescription>
                        <CardTitle>{stats.active_projects}</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>Completed Projects</CardDescription>
                        <CardTitle>{stats.completed_projects}</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>Team Size</CardDescription>
                        <CardTitle>{stats.team_size}</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>Task Completion Rate</CardDescription>
                        <CardTitle>{stats.task_completion_rate}%</CardTitle>
                        <Progress value={stats.task_completion_rate} className="mt-3" />
                    </Card>
                </section>

                <section className="mt-4 grid gap-3 md:grid-cols-3">
                    <Link
                        href="/manager/team"
                        className="rounded-xl border border-border/70 bg-card/90 px-4 py-3 text-sm transition hover:border-mc-diamond/50 hover:bg-card"
                    >
                        <p className="font-semibold">Team Command</p>
                        <p className="text-xs text-muted-foreground">Pantau performa worker dan produktivitas tim.</p>
                    </Link>
                    <Link
                        href="/manager/resources"
                        className="rounded-xl border border-border/70 bg-card/90 px-4 py-3 text-sm transition hover:border-mc-diamond/50 hover:bg-card"
                    >
                        <p className="font-semibold">Resource Command</p>
                        <p className="text-xs text-muted-foreground">Lihat alokasi dan burn-rate resource proyek.</p>
                    </Link>
                    <Link
                        href="/manager/reports"
                        className="rounded-xl border border-border/70 bg-card/90 px-4 py-3 text-sm transition hover:border-mc-diamond/50 hover:bg-card"
                    >
                        <p className="font-semibold">Reports Center</p>
                        <p className="text-xs text-muted-foreground">Ekspor PDF/HTML laporan proyek kapan saja.</p>
                    </Link>
                </section>

                <section className="mt-6 grid gap-4 lg:grid-cols-3">
                    <Card className="lg:col-span-2">
                        <CardTitle>Nearest Deadlines</CardTitle>
                        <div className="mt-4 space-y-3">
                            {nearestDeadlines.length === 0 && (
                                <p className="text-sm text-muted-foreground">No upcoming tasks.</p>
                            )}
                            {nearestDeadlines.map((task) => (
                                <div key={task.id} className="rounded-lg border border-border/70 p-3">
                                    <div className="flex items-center justify-between gap-3">
                                        <div>
                                            <p className="text-sm font-semibold">{task.title}</p>
                                            <p className="text-xs text-muted-foreground">{task.project.name}</p>
                                        </div>
                                        <Badge variant={task.status === "completed" ? "success" : "warning"}>
                                            {task.status}
                                        </Badge>
                                    </div>
                                    <Progress value={task.progress_percentage} className="mt-2" />
                                </div>
                            ))}
                        </div>
                    </Card>

                    <Card>
                        <CardTitle>Kanban Snapshot</CardTitle>
                        <div className="mt-4 space-y-2">
                            {Object.entries(kanbanSnapshot).map(([status, total]) => (
                                <div
                                    key={status}
                                    className="flex items-center justify-between rounded-md bg-muted/40 px-3 py-2 text-sm"
                                >
                                    <span className="capitalize">{status.replaceAll("_", " ")}</span>
                                    <span className="font-semibold text-mc-diamond">{total}</span>
                                </div>
                            ))}
                        </div>
                    </Card>
                </section>

                <section className="mt-4 grid gap-4 lg:grid-cols-2">
                    <Card>
                        <CardTitle>Task Status Distribution</CardTitle>
                        <CardDescription>Komposisi task dari board saat ini.</CardDescription>
                        <div className="mt-4 h-72">
                            <Doughnut data={kanbanChartData} options={{ ...baseChartOptions, scales: undefined }} />
                        </div>
                    </Card>

                    <Card>
                        <CardTitle>Upcoming Deadline Progress</CardTitle>
                        <CardDescription>Progres task yang paling dekat deadline.</CardDescription>
                        <div className="mt-4 h-72">
                            <Bar
                                data={deadlineChartData}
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


