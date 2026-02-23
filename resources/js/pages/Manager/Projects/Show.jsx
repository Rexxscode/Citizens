import { Head, Link } from "@inertiajs/react";
import { AppShell } from "@/components/layout/AppShell";
import { Card, CardDescription, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Progress } from "@/components/ui/progress";

export default function ShowProject({ project, kanban, timeline }) {
    return (
        <>
            <Head title={project.name} />
            <AppShell>
                <Card>
                    <div className="flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <CardTitle>{project.name}</CardTitle>
                            <CardDescription>{project.description ?? "No description"}</CardDescription>
                        </div>
                        <div className="flex gap-2">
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
                            <Badge>{project.infrastructure_tier}</Badge>
                        </div>
                    </div>
                    <Progress value={project.progress_percentage} className="mt-4" />
                    <div className="mt-2 grid gap-1 text-xs text-muted-foreground md:grid-cols-3">
                        <span>Server: {project.server_name}</span>
                        <span>
                            Coordinates: {project.world_x ?? "-"}, {project.world_y ?? "-"}, {project.world_z ?? "-"}
                        </span>
                        <span>{project.progress_percentage}%</span>
                    </div>
                    <div className="mt-4 flex gap-2">
                        <Link
                            href={`/manager/projects/${project.id}/edit`}
                            className="rounded-md bg-secondary px-3 py-2 text-xs text-secondary-foreground"
                        >
                            Edit
                        </Link>
                        <a
                            href={`/manager/reports/projects/${project.id}/pdf`}
                            className="rounded-md bg-primary px-3 py-2 text-xs text-primary-foreground"
                        >
                            Export PDF
                        </a>
                    </div>
                </Card>

                <section className="mt-4 grid gap-4 lg:grid-cols-3">
                    <Card>
                        <CardTitle>Workers</CardTitle>
                        <div className="mt-3 space-y-2 text-sm">
                            {project.workers.map((worker) => (
                                <div key={worker.id} className="rounded-md bg-muted/40 px-3 py-2">
                                    {worker.name} ({worker.minecraft_username ?? "-"})
                                </div>
                            ))}
                        </div>
                    </Card>
                    <Card className="lg:col-span-2">
                        <CardTitle>Resource Allocation</CardTitle>
                        <div className="mt-3 space-y-2 text-sm">
                            {(project.project_resources ?? []).map((allocation) => (
                                <div key={allocation.id} className="rounded-md bg-muted/40 px-3 py-2">
                                    <div className="flex items-center justify-between">
                                        <span>{allocation.resource?.name}</span>
                                        <span>
                                            {allocation.used_quantity} / {allocation.allocated_quantity}
                                        </span>
                                    </div>
                                    <Progress
                                        value={
                                            allocation.allocated_quantity > 0
                                                ? (allocation.used_quantity / allocation.allocated_quantity) * 100
                                                : 0
                                        }
                                        className="mt-2"
                                    />
                                </div>
                            ))}
                        </div>
                    </Card>
                </section>

                <section className="mt-4 grid gap-4 lg:grid-cols-2">
                    <Card>
                        <CardTitle>Kanban Board</CardTitle>
                        <div className="mt-3 grid gap-3 sm:grid-cols-2">
                            {Object.entries(kanban).map(([status, tasks]) => (
                                <div key={status} className="rounded-md border border-border p-3">
                                    <p className="mb-2 text-xs font-semibold uppercase text-muted-foreground">
                                        {status.replaceAll("_", " ")}
                                    </p>
                                    <div className="space-y-2 text-sm">
                                        {tasks.map((task) => (
                                            <div key={task.id} className="rounded bg-muted/40 px-2 py-1">
                                                {task.title}
                                            </div>
                                        ))}
                                    </div>
                                </div>
                            ))}
                        </div>
                    </Card>

                    <Card>
                        <CardTitle>Timeline</CardTitle>
                        <div className="mt-3 space-y-2 text-sm">
                            {timeline.map((item) => (
                                <div key={item.id} className="rounded-md border border-border px-3 py-2">
                                    <div className="flex items-center justify-between gap-2">
                                        <span>{item.title}</span>
                                        <Badge>{item.status}</Badge>
                                    </div>
                                    <p className="text-xs text-muted-foreground">Deadline: {item.deadline ?? "-"}</p>
                                </div>
                            ))}
                        </div>
                    </Card>
                </section>
            </AppShell>
        </>
    );
}


