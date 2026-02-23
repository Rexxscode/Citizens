import { Head, router, usePage } from "@inertiajs/react";
import { useCallback } from "react";
import { AppShell } from "@/components/layout/AppShell";
import { Card, CardDescription, CardTitle } from "@/components/ui/card";
import { Badge } from "@/components/ui/badge";
import { Button } from "@/components/ui/button";
import { useUserNotificationListener } from "@/features/realtime/useUserNotificationListener";

export default function ManagerNotificationsIndex({ notifications, unreadCount }) {
    const { props } = usePage();
    const userId = props?.auth?.user?.id;

    const reloadNotifications = useCallback(() => {
        router.reload({
            only: ["notifications", "unreadCount"],
            preserveScroll: true,
        });
    }, []);

    useUserNotificationListener(userId, reloadNotifications);

    const onMarkAllRead = () => {
        router.post("/manager/notifications/read-all", {}, { preserveScroll: true });
    };

    return (
        <>
            <Head title="Manager Notifications" />
            <AppShell>
                <section className="mb-4 flex flex-wrap items-start justify-between gap-3">
                    <div>
                        <h1 className="font-display text-2xl">Notification Center</h1>
                        <p className="text-sm text-muted-foreground">
                            Inbox notifikasi proyek manager, update task, dan aktivitas tim.
                        </p>
                    </div>
                    <Button onClick={onMarkAllRead} variant="secondary">
                        Mark All Read
                    </Button>
                </section>

                <section className="grid gap-4 md:grid-cols-3">
                    <Card>
                        <CardDescription>Total Notifications</CardDescription>
                        <CardTitle>{notifications.total}</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>Unread</CardDescription>
                        <CardTitle>{unreadCount}</CardTitle>
                    </Card>
                    <Card>
                        <CardDescription>Page</CardDescription>
                        <CardTitle>
                            {notifications.current_page}/{notifications.last_page}
                        </CardTitle>
                    </Card>
                </section>

                <section className="mt-4">
                    <Card>
                        <CardTitle>Latest Activity Notifications</CardTitle>
                        <div className="mt-4 space-y-2">
                            {notifications.data.length === 0 && (
                                <p className="text-sm text-muted-foreground">Belum ada notifikasi manager.</p>
                            )}
                            {notifications.data.map((item) => (
                                <div key={item.id} className="rounded-lg border border-border/70 p-3">
                                    <div className="flex flex-wrap items-center justify-between gap-2">
                                        <p className="text-sm font-semibold">{item.data?.title ?? item.type}</p>
                                        <Badge variant={item.read_at ? "default" : "warning"}>
                                            {item.read_at ? "Read" : "Unread"}
                                        </Badge>
                                    </div>
                                    <p className="mt-1 text-sm text-muted-foreground">
                                        {item.data?.message ?? item.data?.task_title ?? "System notification"}
                                    </p>
                                    <p className="mt-1 text-xs text-muted-foreground">
                                        {new Date(item.created_at).toLocaleString()}
                                    </p>
                                </div>
                            ))}
                        </div>
                    </Card>
                </section>
            </AppShell>
        </>
    );
}
