import { Head, useForm } from "@inertiajs/react";
import { AppShell } from "@/components/layout/AppShell";
import { Card, CardTitle } from "@/components/ui/card";
import { Input } from "@/components/ui/input";
import { Textarea } from "@/components/ui/textarea";
import { Button } from "@/components/ui/button";

export default function EditProject({ project, workers }) {
    const { data, setData, put, processing } = useForm({
        name: project.name,
        description: project.description ?? "",
        server_name: project.server_name,
        world_x: project.world_x ?? 0,
        world_y: project.world_y ?? 64,
        world_z: project.world_z ?? 0,
        estimated_completion: project.estimated_completion ?? "",
        status: project.status,
        difficulty_level: project.difficulty_level,
        risk_indicator: project.risk_indicator,
        infrastructure_tier: project.infrastructure_tier,
        difficulty_rating: project.difficulty_rating,
        resource_requirements: [],
        worker_ids: project.workers.map((worker) => worker.id),
    });

    const submit = (event) => {
        event.preventDefault();
        put(`/manager/projects/${project.id}`);
    };

    const toggleWorker = (workerId) => {
        const exists = data.worker_ids.includes(workerId);
        setData(
            "worker_ids",
            exists ? data.worker_ids.filter((id) => id !== workerId) : [...data.worker_ids, workerId],
        );
    };

    return (
        <>
            <Head title={`Edit ${project.name}`} />
            <AppShell>
                <Card>
                    <CardTitle>Edit Project</CardTitle>
                    <form className="mt-4 grid gap-4" onSubmit={submit}>
                        <Input
                            placeholder="Project name"
                            value={data.name}
                            onChange={(event) => setData("name", event.target.value)}
                        />
                        <Input
                            placeholder="Server name"
                            value={data.server_name}
                            onChange={(event) => setData("server_name", event.target.value)}
                        />
                        <Textarea
                            placeholder="Deskripsi proyek"
                            value={data.description}
                            onChange={(event) => setData("description", event.target.value)}
                        />
                        <div className="grid gap-3 sm:grid-cols-3">
                            <Input
                                type="number"
                                value={data.world_x}
                                onChange={(event) => setData("world_x", Number(event.target.value))}
                                placeholder="X"
                            />
                            <Input
                                type="number"
                                value={data.world_y}
                                onChange={(event) => setData("world_y", Number(event.target.value))}
                                placeholder="Y"
                            />
                            <Input
                                type="number"
                                value={data.world_z}
                                onChange={(event) => setData("world_z", Number(event.target.value))}
                                placeholder="Z"
                            />
                        </div>
                        <div className="grid gap-3 sm:grid-cols-2">
                            <Input
                                type="date"
                                value={data.estimated_completion}
                                onChange={(event) => setData("estimated_completion", event.target.value)}
                            />
                            <select
                                value={data.status}
                                onChange={(event) => setData("status", event.target.value)}
                                className="h-10 rounded-md border border-input bg-card px-3 text-sm"
                            >
                                <option value="planning">Planning</option>
                                <option value="in_progress">In Progress</option>
                                <option value="completed">Completed</option>
                                <option value="delayed">Delayed</option>
                            </select>
                        </div>

                        <div className="grid gap-3 sm:grid-cols-3">
                            <select
                                value={data.difficulty_level}
                                onChange={(event) => setData("difficulty_level", Number(event.target.value))}
                                className="h-10 rounded-md border border-input bg-card px-3 text-sm"
                            >
                                {[1, 2, 3, 4, 5].map((value) => (
                                    <option key={value} value={value}>
                                        Difficulty {value}
                                    </option>
                                ))}
                            </select>
                            <select
                                value={data.risk_indicator}
                                onChange={(event) => setData("risk_indicator", event.target.value)}
                                className="h-10 rounded-md border border-input bg-card px-3 text-sm"
                            >
                                <option value="low">Risk Low</option>
                                <option value="medium">Risk Medium</option>
                                <option value="high">Risk High</option>
                                <option value="critical">Risk Critical</option>
                            </select>
                            <select
                                value={data.infrastructure_tier}
                                onChange={(event) => setData("infrastructure_tier", event.target.value)}
                                className="h-10 rounded-md border border-input bg-card px-3 text-sm"
                            >
                                <option value="basic">Tier Basic</option>
                                <option value="advanced">Tier Advanced</option>
                                <option value="legendary">Tier Legendary</option>
                            </select>
                        </div>

                        <div>
                            <p className="mb-2 text-sm text-muted-foreground">Assigned workers</p>
                            <div className="grid gap-2 sm:grid-cols-2">
                                {workers.map((worker) => (
                                    <label
                                        key={worker.id}
                                        className="flex items-center gap-2 rounded-md border border-border px-3 py-2 text-sm"
                                    >
                                        <input
                                            type="checkbox"
                                            checked={data.worker_ids.includes(worker.id)}
                                            onChange={() => toggleWorker(worker.id)}
                                        />
                                        <span>
                                            {worker.name} ({worker.minecraft_username ?? "-"})
                                        </span>
                                    </label>
                                ))}
                            </div>
                        </div>

                        <Button disabled={processing} type="submit">
                            Save Changes
                        </Button>
                    </form>
                </Card>
            </AppShell>
        </>
    );
}


