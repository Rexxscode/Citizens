import { Head, router, useForm } from "@inertiajs/react";
import { useCallback } from "react";
import { AppShell } from "@/components/layout/AppShell";
import { Card, CardDescription, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Progress } from "@/components/ui/progress";
import { Button } from "@/components/ui/button";
import { Input } from "@/components/ui/input";
import { Textarea } from "@/components/ui/textarea";
import { useProjectTaskProgressListener } from "@/features/realtime/useProjectTaskProgressListener";

export default function WorkerTaskShow({ task, availableResources = [] }) {
    const progressForm = useForm({
        status: task.status,
        progress_percentage: task.progress_percentage,
        actual_hours: task.actual_hours ?? 0,
        proof_image: null,
        report_file: null,
    });

    const commentForm = useForm({
        comment: "",
        proof_image: null,
        attachments: [],
    });

    const usageForm = useForm({
        resource_id: availableResources[0]?.id ?? "",
        quantity_used: 1,
        notes: "",
    });

    const submitProgress = (event) => {
        event.preventDefault();
        progressForm.put(`/worker/tasks/${task.id}/progress`, {
            forceFormData: true,
            preserveScroll: true,
        });
    };

    const submitComment = (event) => {
        event.preventDefault();
        commentForm.post(`/worker/tasks/${task.id}/comments`, {
            forceFormData: true,
            preserveScroll: true,
        });
    };

    const submitUsage = (event) => {
        event.preventDefault();
        usageForm.post(`/worker/tasks/${task.id}/resource-usage`);
    };

    const handleRealtimeProgress = useCallback(() => {
        router.reload({
            only: ["task", "availableResources", "notifications"],
            preserveScroll: true,
        });
    }, []);

    useProjectTaskProgressListener([task?.project_id ?? task?.project?.id], handleRealtimeProgress);

    return (
        <>
            <Head title={task.title} />
            <AppShell>
                <div className="grid gap-4 lg:grid-cols-2">
                    <Card>
                        <div className="flex items-center justify-between">
                            <CardTitle>{task.title}</CardTitle>
                            <Badge>{task.status}</Badge>
                        </div>
                        <CardDescription>{task.project.name}</CardDescription>
                        <p className="mt-3 text-sm text-muted-foreground">{task.description ?? "No description"}</p>
                        <Progress value={task.progress_percentage} className="mt-4" />
                        {(task.screenshot_url || task.report_file_url) && (
                            <div className="mt-3 grid gap-2 text-xs text-muted-foreground">
                                {task.screenshot_url && (
                                    <a href={task.screenshot_url} target="_blank" rel="noreferrer" className="underline">
                                        Lihat foto bukti terakhir
                                    </a>
                                )}
                                {task.report_file_url && (
                                    <a href={task.report_file_url} target="_blank" rel="noreferrer" className="underline">
                                        Download file laporan terakhir
                                    </a>
                                )}
                            </div>
                        )}

                        <form className="mt-4 grid gap-3" onSubmit={submitProgress}>
                            <select
                                value={progressForm.data.status}
                                onChange={(event) => progressForm.setData("status", event.target.value)}
                                className="h-10 rounded-md border border-input bg-card px-3 text-sm"
                            >
                                <option value="backlog">Backlog</option>
                                <option value="in_progress">In Progress</option>
                                <option value="review">Review</option>
                                <option value="completed">Completed</option>
                                <option value="blocked">Blocked</option>
                            </select>
                            <Input
                                type="number"
                                min={0}
                                max={100}
                                value={progressForm.data.progress_percentage}
                                onChange={(event) =>
                                    progressForm.setData("progress_percentage", Number(event.target.value))
                                }
                            />
                            <Input
                                type="number"
                                min={0}
                                value={progressForm.data.actual_hours}
                                onChange={(event) => progressForm.setData("actual_hours", Number(event.target.value))}
                                placeholder="Actual hours"
                            />
                            <div className="grid gap-2">
                                <label className="text-xs text-muted-foreground">Upload foto bukti kerja</label>
                                <Input
                                    type="file"
                                    accept="image/png,image/jpeg,image/webp"
                                    onChange={(event) =>
                                        progressForm.setData("proof_image", event.target.files?.[0] ?? null)
                                    }
                                />
                            </div>
                            <div className="grid gap-2">
                                <label className="text-xs text-muted-foreground">Upload laporan kerja (pdf/doc/txt)</label>
                                <Input
                                    type="file"
                                    accept=".pdf,.doc,.docx,.txt"
                                    onChange={(event) =>
                                        progressForm.setData("report_file", event.target.files?.[0] ?? null)
                                    }
                                />
                            </div>
                            <Button type="submit" disabled={progressForm.processing}>
                                Update Progress
                            </Button>
                        </form>
                    </Card>

                    <div className="space-y-4">
                        <Card>
                            <CardTitle>Comments</CardTitle>
                            <div className="mt-2 space-y-2 text-sm">
                                {task.comments.map((comment) => (
                                    <div key={comment.id} className="rounded-md bg-muted/40 px-3 py-2">
                                        <p>{comment.comment}</p>
                                        <p className="text-xs text-muted-foreground">{comment.user?.name ?? "Unknown"}</p>
                                        {comment.screenshot_url && (
                                            <a
                                                href={comment.screenshot_url}
                                                target="_blank"
                                                rel="noreferrer"
                                                className="mt-1 block text-xs underline"
                                            >
                                                Lihat foto bukti komentar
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
                                                        Attachment {index + 1}
                                                    </a>
                                                ))}
                                            </div>
                                        )}
                                    </div>
                                ))}
                            </div>
                            <form className="mt-3 grid gap-2" onSubmit={submitComment}>
                                <Textarea
                                    value={commentForm.data.comment}
                                    onChange={(event) => commentForm.setData("comment", event.target.value)}
                                    placeholder="Tambah komentar"
                                />
                                <div className="grid gap-2">
                                    <label className="text-xs text-muted-foreground">Foto bukti komentar</label>
                                    <Input
                                        type="file"
                                        accept="image/png,image/jpeg,image/webp"
                                        onChange={(event) =>
                                            commentForm.setData("proof_image", event.target.files?.[0] ?? null)
                                        }
                                    />
                                </div>
                                <div className="grid gap-2">
                                    <label className="text-xs text-muted-foreground">Lampiran laporan (multi file)</label>
                                    <Input
                                        type="file"
                                        multiple
                                        accept="image/png,image/jpeg,image/webp,.pdf,.doc,.docx,.txt"
                                        onChange={(event) =>
                                            commentForm.setData("attachments", Array.from(event.target.files ?? []))
                                        }
                                    />
                                </div>
                                <Button type="submit" disabled={commentForm.processing}>
                                    Post Comment
                                </Button>
                            </form>
                        </Card>

                        <Card>
                            <CardTitle>Record Resource Usage</CardTitle>
                            <form className="mt-3 grid gap-2" onSubmit={submitUsage}>
                                <select
                                    value={usageForm.data.resource_id}
                                    onChange={(event) => usageForm.setData("resource_id", Number(event.target.value))}
                                    className="h-10 rounded-md border border-input bg-card px-3 text-sm"
                                >
                                    <option value="">Select resource</option>
                                    {availableResources.map((item) => (
                                        <option key={item.id} value={item.id}>
                                            {item.name} ({item.remaining_quantity} remaining)
                                        </option>
                                    ))}
                                </select>
                                <Input
                                    type="number"
                                    min={1}
                                    value={usageForm.data.quantity_used}
                                    onChange={(event) => usageForm.setData("quantity_used", Number(event.target.value))}
                                />
                                <Textarea
                                    placeholder="Notes"
                                    value={usageForm.data.notes}
                                    onChange={(event) => usageForm.setData("notes", event.target.value)}
                                />
                                <Button type="submit" disabled={usageForm.processing}>
                                    Save Usage
                                </Button>
                            </form>
                        </Card>
                    </div>
                </div>
            </AppShell>
        </>
    );
}


