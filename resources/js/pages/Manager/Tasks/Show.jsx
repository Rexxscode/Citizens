import { Head, router, useForm } from "@inertiajs/react";
import { useCallback } from "react";
import { AppShell } from "@/components/layout/AppShell";
import { Card, CardDescription, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Progress } from "@/components/ui/progress";
import { Textarea } from "@/components/ui/textarea";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { useProjectTaskProgressListener } from "@/features/realtime/useProjectTaskProgressListener";

export default function ManagerTaskShow({ task }) {
    const { data, setData, post, processing } = useForm({
        comment: "",
        proof_image: null,
        attachments: [],
    });

    const submit = (event) => {
        event.preventDefault();
        post(`/manager/tasks/${task.id}/comments`, {
            forceFormData: true,
            preserveScroll: true,
        });
    };

    const handleRealtimeProgress = useCallback(() => {
        router.reload({
            only: ["task", "notifications"],
            preserveScroll: true,
        });
    }, []);

    useProjectTaskProgressListener([task?.project_id ?? task?.project?.id], handleRealtimeProgress);

    return (
        <>
            <Head title={`Task ${task.title}`} />
            <AppShell>
                <div className="grid gap-4 lg:grid-cols-2">
                    <Card>
                        <div className="flex items-center justify-between">
                            <CardTitle>{task.title}</CardTitle>
                            <Badge>{task.status}</Badge>
                        </div>
                        <CardDescription className="mt-1">{task.project.name}</CardDescription>
                        <p className="mt-3 text-sm text-muted-foreground">{task.description ?? "No description"}</p>
                        <Progress value={task.progress_percentage} className="mt-4" />
                        <div className="mt-2 text-xs text-muted-foreground">Priority: {task.priority}</div>
                        {(task.screenshot_url || task.report_file_url) && (
                            <div className="mt-3 grid gap-2 text-xs text-muted-foreground">
                                {task.screenshot_url && (
                                    <a href={task.screenshot_url} target="_blank" rel="noreferrer" className="underline">
                                        Foto bukti terbaru
                                    </a>
                                )}
                                {task.report_file_url && (
                                    <a href={task.report_file_url} target="_blank" rel="noreferrer" className="underline">
                                        File laporan terbaru
                                    </a>
                                )}
                            </div>
                        )}
                    </Card>

                    <Card>
                        <CardTitle>Comments</CardTitle>
                        <div className="mt-3 space-y-2 text-sm">
                            {task.comments.map((comment) => (
                                <div key={comment.id} className="rounded-md bg-muted/40 px-3 py-2">
                                    <p>{comment.comment}</p>
                                    <p className="text-xs text-muted-foreground">by {comment.user?.name ?? "Unknown"}</p>
                                    {comment.screenshot_url && (
                                        <a
                                            href={comment.screenshot_url}
                                            target="_blank"
                                            rel="noreferrer"
                                            className="mt-1 block text-xs underline"
                                        >
                                            Foto bukti komentar
                                        </a>
                                    )}
                                    {(comment.attachment_urls ?? []).length > 0 && (
                                        <div className="mt-1 space-y-1">
                                            {(comment.attachment_urls ?? []).map((attachmentUrl, index) => (
                                                <a
                                                    key={attachmentUrl}
                                                    href={attachmentUrl}
                                                    target="_blank"
                                                    rel="noreferrer"
                                                    className="block text-xs underline"
                                                >
                                                    Lampiran {index + 1}
                                                </a>
                                            ))}
                                        </div>
                                    )}
                                </div>
                            ))}
                        </div>
                        <form className="mt-3 grid gap-2" onSubmit={submit}>
                            <Textarea
                                value={data.comment}
                                onChange={(event) => setData("comment", event.target.value)}
                                placeholder="Tambahkan komentar..."
                            />
                            <Input
                                type="file"
                                accept="image/png,image/jpeg,image/webp"
                                onChange={(event) => setData("proof_image", event.target.files?.[0] ?? null)}
                            />
                            <Input
                                type="file"
                                multiple
                                accept="image/png,image/jpeg,image/webp,.pdf,.doc,.docx,.txt"
                                onChange={(event) => setData("attachments", Array.from(event.target.files ?? []))}
                            />
                            <Button type="submit" disabled={processing}>
                                Post Comment
                            </Button>
                        </form>
                    </Card>
                </div>
            </AppShell>
        </>
    );
}


