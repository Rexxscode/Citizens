import { Head, Link } from "@inertiajs/react";
import { Doughnut } from "react-chartjs-2";
import { AppShell } from "@/components/layout/AppShell";
import { Card, CardDescription, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { baseChartOptions } from "@/features/charts/chart-config";

export default function ManagerReportsIndex({ projects, summary }) {
    const statusSnapshot = projects.data.reduce((carry, project) => {
        const status = project.status ?? "unknown";
        carry[status] = (carry[status] ?? 0) + 1;
        return carry;
    }, {});

    const statusChartData = {
        labels: Object.keys(statusSnapshot).map((status) => status.replaceAll("_", " ")),
        datasets: [
            {
                data: Object.values(statusSnapshot),
                backgroundColor: [
                    "rgba(16, 185, 129, 0.8)",
                    "rgba(56, 189, 248, 0.8)",
                    "rgba(244, 63, 94, 0.8)",
                    "rgba(251, 191, 36, 0.8)",
                ],
                borderColor: "rgba(15, 23, 42, 1)",
                borderWidth: 2,
            },
        ],
    };

    return (
        <>
            <Head title="Reports Center" />
            <AppShell>
                <section className="mb-4">
                    <h1 className="font-display text-2xl">Reports Center</h1>
                    <p className="text-sm text-muted-foreground">
                        Ekspor laporan proyek ke PDF/HTML dan pantau status dokumen secara cepat.
                    </p>
                </section>

                <section className="grid gap-4 md:grid-cols-4">
                    <Card>
                        <CardDescription>Total Projects</CardDescription>
                        <CardTitle>{summary.total_projects}</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>Completed</CardDescription>
                        <CardTitle>{summary.completed_projects}</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>Average Progress</CardDescription>
                        <CardTitle>{summary.average_progress}%</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>Current Page</CardDescription>
                        <CardTitle>
                            {projects.current_page}/{projects.last_page}
                        </CardTitle>
                    </Card>
                </section>

                <section className="mt-4 grid gap-4 lg:grid-cols-[1.3fr_1fr]">
                    <Card>
                        <CardTitle>Project Report Queue</CardTitle>
                        <CardDescription>Unduh report per proyek.</CardDescription>
                        <div className="mt-4 space-y-3">
                            {projects.data.length === 0 && (
                                <p className="text-sm text-muted-foreground">Belum ada proyek untuk diekspor.</p>
                            )}
                            {projects.data.map((project) => (
                                <div key={project.id} className="rounded-lg border border-border/70 p-3">
                                    <div className="flex flex-wrap items-center justify-between gap-3">
                                        <div>
                                            <p className="text-sm font-semibold">{project.name}</p>
                                            <p className="text-xs text-muted-foreground">
                                                {project.server_name} | {project.tasks_count} tasks
                                            </p>
                                        </div>
                                        <Badge
                                            variant={
                                                project.status === "completed"
                                                    ? "success"
                                                    : project.status === "delayed"
                                                      ? "danger"
                                                      : "warning"
                                            }
                                        >
                                            {project.status}
                                        </Badge>
                                    </div>
                                    <div className="mt-3 flex flex-wrap gap-2">
                                        <Link
                                            className="rounded-md bg-primary px-3 py-1.5 text-xs font-medium text-primary-foreground"
                                            href={`/manager/reports/projects/${project.id}/pdf`}
                                        >
                                            Export PDF/HTML
                                        </Link>
                                        <Link
                                            className="rounded-md bg-muted px-3 py-1.5 text-xs"
                                            href={`/manager/projects/${project.id}`}
                                        >
                                            Open Project
                                        </Link>
                                    </div>
                                </div>
                            ))}
                        </div>
                    </Card>

                    <Card>
                        <CardTitle>Status Distribution</CardTitle>
                        <CardDescription>Snapshot status proyek pada halaman ini.</CardDescription>
                        <div className="mt-4 h-72">
                            <Doughnut data={statusChartData} options={{ ...baseChartOptions, scales: undefined }} />
                        </div>
                    </Card>
                </section>
            </AppShell>
        </>
    );
}
