import { Head, Link, router, useForm } from "@inertiajs/react";
import { useCallback, useMemo } from "react";
import { AppShell } from "@/components/layout/AppShell";
import { Card, CardDescription, CardTitle } from "@/components/ui/card";
import { Input } from "@/components/ui/input";
import { Textarea } from "@/components/ui/textarea";
import { Button } from "@/components/ui/button";
import { Badge } from "@/components/ui/badge";
import { Progress } from "@/components/ui/progress";
import { useProjectTaskProgressListener } from "@/features/realtime/useProjectTaskProgressListener";

export default function ManagerTasksIndex({ tasks, projects, workers, filters }) {
    const { data, setData, post, processing } = useForm({
        project_id: projects[0]?.id ?? 0,
        assigned_worker_id: workers[0]?.id ?? "",
        title: "",
        description: "",
        priority: "medium",
        status: "backlog",
        deadline: "",
        progress_percentage: 0,
        estimated_hours: 0,
        actual_hours: 0,
        blueprint_path: "",
        screenshot_path: "",
        resource_usage: [],
    });

    const submit = (event) => {
        event.preventDefault();
        post("/manager/tasks");
    };

    const applyFilter = (key, value) => {
        router.get(
            "/manager/tasks",
            {
                ...filters,
                [key]: value || undefined,
            },
            { preserveState: true, replace: true },
        );
    };

    const projectIds = useMemo(() => {
        return [...new Set((tasks?.data ?? []).map((task) => task?.project?.id).filter(Boolean))];
    }, [tasks]);

    const handleRealtimeProgress = useCallback(() => {
        router.reload({
            only: ["tasks", "filters", "projects", "workers", "notifications"],
            preserveScroll: true,
        });
    }, []);

    useProjectTaskProgressListener(projectIds, handleRealtimeProgress);

    return (
        <>
            <Head title="Task Manager" />
            <AppShell>
                <Card className="mb-4">
                    <div className="flex flex-wrap gap-3">
                        <select
                            value={filters.status ?? ""}
                            onChange={(event) => applyFilter("status", event.target.value)}
                            className="h-10 rounded-md border border-input bg-card px-3 text-sm"
                        >
                            <option value="">All Status</option>
                            <option value="backlog">Backlog</option>
                            <option value="in_progress">In Progress</option>
                            <option value="review">Review</option>
                            <option value="completed">Completed</option>
                            <option value="blocked">Blocked</option>
                        </select>
                        <select
                            value={filters.priority ?? ""}
                            onChange={(event) => applyFilter("priority", event.target.value)}
                            className="h-10 rounded-md border border-input bg-card px-3 text-sm"
                        >
                            <option value="">All Priority</option>
                            <option value="low">Low</option>
                            <option value="medium">Medium</option>
                            <option value="high">High</option>
                            <option value="critical">Critical</option>
                        </select>
                        <Button variant="ghost" onClick={() => router.get("/manager/tasks")}>
                            Reset
                        </Button>
                    </div>
                </Card>

                <div className="grid gap-4 lg:grid-cols-2">
                    <Card>
                        <CardTitle>Create Task</CardTitle>
                        <CardDescription>Assign work untuk worker Anda.</CardDescription>
                        <form className="mt-3 grid gap-3" onSubmit={submit}>
                            <select
                                value={data.project_id}
                                onChange={(event) => setData("project_id", Number(event.target.value))}
                                className="h-10 rounded-md border border-input bg-card px-3 text-sm"
                            >
                                {projects.map((project) => (
                                    <option key={project.id} value={project.id}>
                                        {project.name}
                                    </option>
                                ))}
                            </select>
                            <select
                                value={data.assigned_worker_id}
                                onChange={(event) =>
                                    setData(
                                        "assigned_worker_id",
                                        event.target.value ? Number(event.target.value) : "",
                                    )
                                }
                                className="h-10 rounded-md border border-input bg-card px-3 text-sm"
                            >
                                <option value="">Unassigned</option>
                                {workers.map((worker) => (
                                    <option key={worker.id} value={worker.id}>
                                        {worker.name}
                                    </option>
                                ))}
                            </select>
                            <Input
                                placeholder="Task title"
                                value={data.title}
                                onChange={(event) => setData("title", event.target.value)}
                            />
                            <Textarea
                                placeholder="Task description"
                                value={data.description}
                                onChange={(event) => setData("description", event.target.value)}
                            />
                            <div className="grid gap-3 sm:grid-cols-2">
                                <select
                                    value={data.priority}
                                    onChange={(event) => setData("priority", event.target.value)}
                                    className="h-10 rounded-md border border-input bg-card px-3 text-sm"
                                >
                                    <option value="low">Low</option>
                                    <option value="medium">Medium</option>
                                    <option value="high">High</option>
                                    <option value="critical">Critical</option>
                                </select>
                                <select
                                    value={data.status}
                                    onChange={(event) => setData("status", event.target.value)}
                                    className="h-10 rounded-md border border-input bg-card px-3 text-sm"
                                >
                                    <option value="backlog">Backlog</option>
                                    <option value="in_progress">In Progress</option>
                                    <option value="review">Review</option>
                                    <option value="completed">Completed</option>
                                    <option value="blocked">Blocked</option>
                                </select>
                            </div>
                            <Input
                                type="datetime-local"
                                value={data.deadline}
                                onChange={(event) => setData("deadline", event.target.value)}
                            />
                            <Button type="submit" disabled={processing}>
                                Create Task
                            </Button>
                        </form>
                    </Card>

                    <Card>
                        <CardTitle>Task Feed</CardTitle>
                        <div className="mt-3 space-y-2">
                            {tasks.data.map((task) => (
                                <Link
                                    key={task.id}
                                    href={`/manager/tasks/${task.id}`}
                                    className="block rounded-md border border-border p-3"
                                >
                                    <div className="flex items-center justify-between gap-2">
                                        <p className="text-sm font-semibold">{task.title}</p>
                                        <Badge>{task.priority}</Badge>
                                    </div>
                                    <p className="text-xs text-muted-foreground">{task.project.name}</p>
                                    <Progress value={task.progress_percentage} className="mt-2" />
                                    <div className="mt-2 flex items-center justify-between text-xs text-muted-foreground">
                                        <span>{task.status}</span>
                                        <span>{task.progress_percentage}%</span>
                                    </div>
                                </Link>
                            ))}
                        </div>
                    </Card>
                </div>
            </AppShell>
        </>
    );
}


