import { Head, Link, router } from "@inertiajs/react";
import { useCallback, useMemo } from "react";
import { AppShell } from "@/components/layout/AppShell";
import { Card, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Progress } from "@/components/ui/progress";
import { useProjectTaskProgressListener } from "@/features/realtime/useProjectTaskProgressListener";

export default function WorkerTasksIndex({ tasks }) {
    const projectIds = useMemo(() => {
        return [...new Set((tasks?.data ?? []).map((task) => task?.project?.id).filter(Boolean))];
    }, [tasks]);

    const handleRealtimeProgress = useCallback(() => {
        router.reload({
            only: ["tasks", "filters", "notifications"],
            preserveScroll: true,
        });
    }, []);

    useProjectTaskProgressListener(projectIds, handleRealtimeProgress);

    return (
        <>
            <Head title="My Tasks" />
            <AppShell>
                <Card>
                    <CardTitle>Assigned Tasks</CardTitle>
                    <div className="mt-4 space-y-2">
                        {tasks.data.map((task) => (
                            <Link
                                key={task.id}
                                href={`/worker/tasks/${task.id}`}
                                className="block rounded-md border border-border p-3"
                            >
                                <div className="flex items-center justify-between">
                                    <p className="text-sm font-semibold">{task.title}</p>
                                    <Badge>{task.priority}</Badge>
                                </div>
                                <p className="text-xs text-muted-foreground">{task.project.name}</p>
                                <Progress value={task.progress_percentage} className="mt-2" />
                                <p className="mt-1 text-xs text-muted-foreground">Status: {task.status}</p>
                            </Link>
                        ))}
                    </div>
                </Card>
            </AppShell>
        </>
    );
}


