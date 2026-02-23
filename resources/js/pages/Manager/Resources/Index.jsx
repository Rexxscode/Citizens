import { Head } from "@inertiajs/react";
import { Bar, Doughnut } from "react-chartjs-2";
import { AppShell } from "@/components/layout/AppShell";
import { Card, CardDescription, CardTitle } from "@/components/ui/card";
import { Progress } from "@/components/ui/progress";
import { baseChartOptions } from "@/features/charts/chart-config";

export default function ManagerResourcesIndex({ resources, projects, summary }) {
    const topResources = resources.slice(0, 8);

    const usageChartData = {
        labels: topResources.map((resource) => resource.name),
        datasets: [
            {
                label: "Used",
                data: topResources.map((resource) => Number(resource.used_total ?? 0)),
                backgroundColor: "rgba(16, 185, 129, 0.75)",
                borderRadius: 8,
            },
            {
                label: "Allocated",
                data: topResources.map((resource) => Number(resource.allocated_total ?? 0)),
                backgroundColor: "rgba(56, 189, 248, 0.55)",
                borderRadius: 8,
            },
        ],
    };

    const resourceRatioData = {
        labels: topResources.map((resource) => resource.name),
        datasets: [
            {
                label: "Usage Share",
                data: topResources.map((resource) => Number(resource.used_total ?? 0)),
                backgroundColor: [
                    "rgba(16, 185, 129, 0.8)",
                    "rgba(56, 189, 248, 0.8)",
                    "rgba(251, 191, 36, 0.8)",
                    "rgba(244, 63, 94, 0.8)",
                    "rgba(168, 85, 247, 0.8)",
                    "rgba(34, 211, 238, 0.8)",
                    "rgba(22, 163, 74, 0.8)",
                    "rgba(15, 118, 110, 0.8)",
                ],
                borderColor: "rgba(15, 23, 42, 1)",
                borderWidth: 2,
            },
        ],
    };

    return (
        <>
            <Head title="Resource Command" />
            <AppShell>
                <section className="mb-4">
                    <h1 className="font-display text-2xl">Resource Command</h1>
                    <p className="text-sm text-muted-foreground">
                        Monitor alokasi resource lintas proyek, penggunaan aktual, dan stok tersisa.
                    </p>
                </section>

                <section className="grid gap-4 md:grid-cols-4">
                    <Card>
                        <CardDescription>Resource Types</CardDescription>
                        <CardTitle>{summary.resource_types}</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>Total Allocated</CardDescription>
                        <CardTitle>{summary.total_allocated}</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>Total Used</CardDescription>
                        <CardTitle>{summary.total_used}</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>Total Remaining</CardDescription>
                        <CardTitle>{summary.total_remaining}</CardTitle>
                    </Card>
                </section>

                <section className="mt-4 grid gap-4 lg:grid-cols-2">
                    <Card>
                        <CardTitle>Allocation vs Usage</CardTitle>
                        <CardDescription>Perbandingan resource dialokasikan dan dipakai.</CardDescription>
                        <div className="mt-4 h-72">
                            <Bar data={usageChartData} options={baseChartOptions} />
                        </div>
                    </Card>

                    <Card>
                        <CardTitle>Usage Share</CardTitle>
                        <CardDescription>Distribusi kontribusi pemakaian resource.</CardDescription>
                        <div className="mt-4 h-72">
                            <Doughnut data={resourceRatioData} options={{ ...baseChartOptions, scales: undefined }} />
                        </div>
                    </Card>
                </section>

                <section className="mt-4 grid gap-4 xl:grid-cols-2">
                    {resources.map((resource) => {
                        const usageRate = resource.allocated_total > 0
                            ? Math.round((resource.used_total / resource.allocated_total) * 100)
                            : 0;

                        return (
                            <Card key={resource.resource_id}>
                                <div className="flex items-center justify-between">
                                    <CardTitle>{resource.name}</CardTitle>
                                    <span className="text-xs text-muted-foreground">{resource.unit}</span>
                                </div>
                                <CardDescription>
                                    Global {resource.global_stock} | Reserved {resource.reserved_stock}
                                </CardDescription>
                                <Progress value={usageRate} className="mt-4" />
                                <div className="mt-2 flex items-center justify-between text-xs text-muted-foreground">
                                    <span>Usage {usageRate}%</span>
                                    <span>
                                        {resource.used_total} / {resource.allocated_total}
                                    </span>
                                </div>
                            </Card>
                        );
                    })}
                </section>

                <section className="mt-4">
                    <Card>
                        <CardTitle>Project Resource Burn</CardTitle>
                        <CardDescription>Pemakaian resource per proyek.</CardDescription>
                        <div className="mt-4 space-y-2">
                            {projects.map((project) => (
                                <div key={project.id} className="rounded-lg border border-border/70 p-3">
                                    <div className="flex items-center justify-between text-sm">
                                        <p className="font-semibold">{project.name}</p>
                                        <p className="text-muted-foreground">
                                            Used {project.used_resources ?? 0} / {project.allocated_resources ?? 0}
                                        </p>
                                    </div>
                                    <Progress
                                        className="mt-2"
                                        value={
                                            Number(project.allocated_resources ?? 0) > 0
                                                ? Math.round((Number(project.used_resources ?? 0) / Number(project.allocated_resources ?? 1)) * 100)
                                                : 0
                                        }
                                    />
                                </div>
                            ))}
                        </div>
                    </Card>
                </section>
            </AppShell>
        </>
    );
}
