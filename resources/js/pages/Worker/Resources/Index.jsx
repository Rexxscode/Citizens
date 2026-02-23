import { Head, Link } from "@inertiajs/react";
import { Doughnut } from "react-chartjs-2";
import { AppShell } from "@/components/layout/AppShell";
import { Card, CardDescription, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { baseChartOptions } from "@/features/charts/chart-config";

export default function WorkerResourcesIndex({ usageLogs, resourceSummary, summary }) {
    const summaryChartData = {
        labels: resourceSummary.map((item) => item.name),
        datasets: [
            {
                data: resourceSummary.map((item) => Number(item.total_used ?? 0)),
                backgroundColor: [
                    "rgba(16, 185, 129, 0.8)",
                    "rgba(56, 189, 248, 0.8)",
                    "rgba(251, 191, 36, 0.8)",
                    "rgba(244, 63, 94, 0.8)",
                    "rgba(168, 85, 247, 0.8)",
                    "rgba(34, 211, 238, 0.8)",
                ],
                borderColor: "rgba(15, 23, 42, 1)",
                borderWidth: 2,
            },
        ],
    };

    return (
        <>
            <Head title="Resource Logs" />
            <AppShell>
                <section className="mb-4">
                    <h1 className="font-display text-2xl">Resource Logs</h1>
                    <p className="text-sm text-muted-foreground">
                        Riwayat resource yang Anda gunakan pada task-task yang ditugaskan.
                    </p>
                </section>

                <section className="grid gap-4 md:grid-cols-3">
                    <Card>
                        <CardDescription>Resource Types</CardDescription>
                        <CardTitle>{summary.resource_types}</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>Total Records</CardDescription>
                        <CardTitle>{summary.total_records}</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>Total Used</CardDescription>
                        <CardTitle>{summary.total_used}</CardTitle>
                    </Card>
                </section>

                <section className="mt-4 grid gap-4 lg:grid-cols-[1.15fr_1fr]">
                    <Card>
                        <CardTitle>Usage History</CardTitle>
                        <CardDescription>Daftar log penggunaan resource Anda.</CardDescription>
                        <div className="mt-4 space-y-2">
                            {usageLogs.data.length === 0 && (
                                <p className="text-sm text-muted-foreground">Belum ada resource usage yang tercatat.</p>
                            )}
                            {usageLogs.data.map((log) => (
                                <div key={log.id} className="rounded-lg border border-border/70 p-3">
                                    <div className="flex flex-wrap items-center justify-between gap-2">
                                        <p className="text-sm font-semibold">
                                            {log.resource?.name} ({log.quantity_used} {log.resource?.unit})
                                        </p>
                                        <Badge>{new Date(log.created_at).toLocaleDateString()}</Badge>
                                    </div>
                                    <p className="text-xs text-muted-foreground">
                                        Task:{" "}
                                        {log.task?.id ? (
                                            <Link href={`/worker/tasks/${log.task.id}`} className="underline">
                                                {log.task.title}
                                            </Link>
                                        ) : (
                                            "-"
                                        )}
                                    </p>
                                    <p className="text-xs text-muted-foreground">Project: {log.task?.project_name ?? "-"}</p>
                                    {log.notes && <p className="mt-1 text-xs text-muted-foreground">Notes: {log.notes}</p>}
                                </div>
                            ))}
                        </div>
                    </Card>

                    <Card>
                        <CardTitle>Usage Distribution</CardTitle>
                        <CardDescription>Komposisi pemakaian resource Anda.</CardDescription>
                        <div className="mt-4 h-72">
                            <Doughnut data={summaryChartData} options={{ ...baseChartOptions, scales: undefined }} />
                        </div>
                    </Card>
                </section>
            </AppShell>
        </>
    );
}
