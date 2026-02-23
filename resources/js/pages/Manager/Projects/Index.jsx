import { Head, Link, router } from "@inertiajs/react";
import { AppShell } from "@/components/layout/AppShell";
import { Card, CardDescription, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Progress } from "@/components/ui/progress";
import { Input } from "@/components/ui/input";
import { Button } from "@/components/ui/button";

export default function ManagerProjectsIndex({ projects, filters }) {
    const onSearch = (value) => {
        router.get(
            "/manager/projects",
            { ...filters, search: value || undefined },
            { preserveState: true, replace: true },
        );
    };

    const onStatusChange = (status) => {
        router.get(
            "/manager/projects",
            { ...filters, status: status || undefined },
            { preserveState: true, replace: true },
        );
    };

    return (
        <>
            <Head title="Projects" />
            <AppShell>
                <div className="mb-4 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h1 className="font-display text-2xl">Project Command</h1>
                        <p className="text-sm text-muted-foreground">Kelola proyek infrastruktur Minecraft Anda.</p>
                    </div>
                    <Link
                        href="/manager/projects/create"
                        className="inline-flex h-10 items-center rounded-md bg-primary px-4 text-sm font-medium text-primary-foreground"
                    >
                        New Project
                    </Link>
                </div>

                <Card>
                    <div className="flex flex-wrap gap-3">
                        <Input
                            defaultValue={filters.search}
                            placeholder="Search project/server..."
                            onChange={(event) => onSearch(event.target.value)}
                            className="max-w-sm"
                        />
                        <select
                            value={filters.status ?? ""}
                            onChange={(event) => onStatusChange(event.target.value)}
                            className="h-10 rounded-md border border-input bg-card px-3 text-sm"
                        >
                            <option value="">All Status</option>
                            <option value="planning">Planning</option>
                            <option value="in_progress">In Progress</option>
                            <option value="completed">Completed</option>
                            <option value="delayed">Delayed</option>
                        </select>
                        <Button variant="ghost" onClick={() => router.get("/manager/projects")}>
                            Reset
                        </Button>
                    </div>
                </Card>

                <div className="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
                    {projects.data.map((project) => (
                        <Card key={project.id}>
                            <div className="flex items-center justify-between gap-2">
                                <CardTitle>{project.name}</CardTitle>
                                <Badge
                                    variant={
                                        project.status === "completed"
                                            ? "success"
                                            : project.status === "delayed"
                                              ? "danger"
                                              : "default"
                                    }
                                >
                                    {project.status}
                                </Badge>
                            </div>
                            <CardDescription className="mt-1">Server {project.server_name}</CardDescription>
                            <Progress value={project.progress_percentage} className="mt-4" />
                            <div className="mt-2 flex items-center justify-between text-xs text-muted-foreground">
                                <span>Risk: {project.risk_indicator}</span>
                                <span>{project.progress_percentage}%</span>
                            </div>
                            <div className="mt-4 flex gap-2">
                                <Link
                                    className="rounded-md bg-muted px-3 py-1.5 text-xs"
                                    href={`/manager/projects/${project.id}`}
                                >
                                    Details
                                </Link>
                                <Link
                                    className="rounded-md bg-secondary px-3 py-1.5 text-xs text-secondary-foreground"
                                    href={`/manager/projects/${project.id}/edit`}
                                >
                                    Edit
                                </Link>
                            </div>
                        </Card>
                    ))}
                </div>

                <div className="mt-5 flex items-center justify-between text-sm text-muted-foreground">
                    <span>
                        Page {projects.current_page} / {projects.last_page}
                    </span>
                </div>
            </AppShell>
        </>
    );
}


