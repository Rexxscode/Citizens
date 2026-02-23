import { Link, usePage } from "@inertiajs/react";
import { useEffect, useMemo, useState } from "react";
import {
    ArrowRightOnRectangleIcon,
    BellAlertIcon,
    ClipboardDocumentListIcon,
    FolderOpenIcon,
    HomeIcon,
    ShieldCheckIcon,
    SignalIcon,
    UserGroupIcon,
    UserCircleIcon,
    ChartBarSquareIcon,
    DocumentTextIcon,
    CubeTransparentIcon,
    SparklesIcon,
} from "@heroicons/react/24/outline";
import { cn } from "@/lib/utils";

const navByRole = {
    admin: [
        {
            title: "Administration",
            items: [{ href: "/admin", label: "Admin Panel", icon: ShieldCheckIcon }],
        },
    ],
    project_manager: [
        {
            title: "Command",
            items: [
                { href: "/manager/dashboard", label: "Dashboard", icon: HomeIcon },
                { href: "/manager/projects", label: "Projects", icon: FolderOpenIcon },
                { href: "/manager/tasks", label: "Tasks", icon: ClipboardDocumentListIcon },
            ],
        },
        {
            title: "Operations",
            items: [
                { href: "/manager/team", label: "Team", icon: UserGroupIcon },
                { href: "/manager/resources", label: "Resources", icon: CubeTransparentIcon },
            ],
        },
        {
            title: "Insights",
            items: [
                { href: "/manager/reports", label: "Reports", icon: DocumentTextIcon },
                { href: "/manager/notifications", label: "Notifications", icon: BellAlertIcon, badge: "notifications" },
            ],
        },
    ],
    worker: [
        {
            title: "Command",
            items: [
                { href: "/worker/dashboard", label: "Dashboard", icon: HomeIcon },
                { href: "/worker/tasks", label: "My Tasks", icon: ClipboardDocumentListIcon },
                { href: "/worker/progress", label: "Progress", icon: ChartBarSquareIcon },
            ],
        },
        {
            title: "Operations",
            items: [{ href: "/worker/resources", label: "Resource Logs", icon: CubeTransparentIcon }],
        },
        {
            title: "Inbox",
            items: [{ href: "/worker/notifications", label: "Notifications", icon: BellAlertIcon, badge: "notifications" }],
        },
    ],
};

const roleLabel = {
    admin: "Admin",
    project_manager: "Project Manager",
    worker: "Worker",
};

const stateColor = {
    online: "text-emerald-300",
    connecting: "text-amber-300",
    offline: "text-rose-300",
};

export function AppShell({ children }) {
    const { props, url } = usePage();
    const role = props?.auth?.roles?.[0] ?? "worker";
    const user = props?.auth?.user;
    const unreadCount = (props?.notifications ?? []).length;
    const flashSuccess = props?.flash?.success;
    const flashError = props?.flash?.error;
    const [connectionState, setConnectionState] = useState("offline");

    const roleText = useMemo(() => roleLabel[role] ?? role, [role]);

    const navSections = useMemo(() => {
        return (navByRole[role] ?? []).map((section) => ({
            ...section,
            items: section.items.map((item) => ({
                ...item,
                badgeValue: item.badge === "notifications" ? unreadCount : null,
            })),
        }));
    }, [role, unreadCount]);

    const mobileNavItems = useMemo(() => {
        return navSections.flatMap((section) => section.items);
    }, [navSections]);

    useEffect(() => {
        const pusher = window?.Echo?.connector?.pusher;

        if (!pusher?.connection) {
            setConnectionState("offline");
            return;
        }

        const syncState = () => {
            const state = pusher.connection.state;

            if (state === "connected") {
                setConnectionState("online");
                return;
            }

            if (state === "connecting") {
                setConnectionState("connecting");
                return;
            }

            setConnectionState("offline");
        };

        syncState();
        pusher.connection.bind("state_change", syncState);

        return () => {
            pusher.connection.unbind("state_change", syncState);
        };
    }, []);

    const isActiveRoute = (href) => {
        if (href === "/") {
            return url === href;
        }

        return url.startsWith(href);
    };

    return (
        <div className="relative min-h-screen bg-background text-foreground">
            <div className="pointer-events-none absolute inset-0">
                <div className="absolute -left-20 top-0 h-72 w-72 rounded-full bg-mc-emerald/10 blur-3xl" />
                <div className="absolute right-0 top-10 h-80 w-80 rounded-full bg-mc-diamond/10 blur-3xl" />
            </div>

            <div className="relative mx-auto flex min-h-screen max-w-[1600px]">
                <aside className="hidden w-80 border-r border-border/70 bg-card/75 p-5 backdrop-blur-xl lg:flex lg:flex-col">
                    <div>
                        <p className="font-display text-2xl tracking-wide text-mc-diamond">CITIZENS</p>
                        <p className="mt-1 text-xs uppercase tracking-wide text-muted-foreground">Digital Civilization Command</p>
                    </div>

                    <div className="mt-5 rounded-xl border border-border bg-background/60 p-4">
                        <p className="text-xs text-muted-foreground">Signed in as</p>
                        <p className="mt-1 text-sm font-semibold">{user?.name ?? "User"}</p>
                        <p className="text-xs text-mc-emerald">{roleText}</p>
                        <div className="mt-3 grid grid-cols-2 gap-2 text-xs">
                            <div className="rounded-md border border-border/70 bg-card/70 p-2">
                                <p className="text-muted-foreground">Unread</p>
                                <p className="mt-0.5 font-semibold">{unreadCount}</p>
                            </div>
                            <div className="rounded-md border border-border/70 bg-card/70 p-2">
                                <p className="text-muted-foreground">Realtime</p>
                                <p className={cn("mt-0.5 font-semibold capitalize", stateColor[connectionState])}>{connectionState}</p>
                            </div>
                        </div>
                    </div>

                    <nav className="mt-5 space-y-5 overflow-y-auto pr-1">
                        {navSections.map((section) => (
                            <div key={section.title}>
                                <p className="mb-2 px-3 text-[11px] uppercase tracking-wide text-muted-foreground/80">{section.title}</p>
                                <div className="space-y-1">
                                    {section.items.map((item) => {
                                        const Icon = item.icon;
                                        const active = isActiveRoute(item.href);

                                        return (
                                            <Link
                                                key={item.href}
                                                href={item.href}
                                                className={cn(
                                                    "flex items-center justify-between gap-2 rounded-lg px-3 py-2 text-sm transition",
                                                    active
                                                        ? "bg-mc-emerald/20 text-emerald-200"
                                                        : "text-muted-foreground hover:bg-muted hover:text-foreground",
                                                )}
                                            >
                                                <span className="flex items-center gap-2">
                                                    <Icon className="h-4 w-4" />
                                                    <span>{item.label}</span>
                                                </span>
                                                {item.badgeValue > 0 && (
                                                    <span className="rounded-full bg-mc-diamond/20 px-2 py-0.5 text-[10px] font-semibold text-mc-diamond">
                                                        {item.badgeValue}
                                                    </span>
                                                )}
                                            </Link>
                                        );
                                    })}
                                </div>
                            </div>
                        ))}
                    </nav>

                    <div className="mt-5 space-y-2">
                        <Link
                            href="/profile"
                            className="flex w-full items-center justify-center gap-2 rounded-lg border border-border bg-card/70 px-3 py-2 text-sm text-foreground transition hover:bg-muted"
                        >
                            <UserCircleIcon className="h-4 w-4" />
                            <span>Profile</span>
                        </Link>

                        <Link
                            method="post"
                            href="/logout"
                            as="button"
                            className="flex w-full items-center justify-center gap-2 rounded-lg bg-muted px-3 py-2 text-sm text-foreground transition hover:bg-muted/80"
                        >
                            <ArrowRightOnRectangleIcon className="h-4 w-4" />
                            <span>Logout</span>
                        </Link>
                    </div>
                </aside>

                <div className="flex min-w-0 flex-1 flex-col">
                    <header className="sticky top-0 z-20 border-b border-border/70 bg-background/80 px-4 py-3 backdrop-blur-xl sm:px-6">
                        <div className="flex items-center justify-between gap-3">
                            <div className="lg:hidden">
                                <p className="font-display text-lg tracking-wide text-mc-diamond">CITIZENS</p>
                                <p className="text-[10px] uppercase tracking-wide text-muted-foreground">{roleText}</p>
                            </div>

                            <div className="hidden items-center gap-2 lg:flex">
                                <SignalIcon className="h-4 w-4 text-mc-diamond" />
                                <span className="text-xs text-muted-foreground">
                                    Realtime: <span className={cn("font-semibold capitalize", stateColor[connectionState])}>{connectionState}</span>
                                </span>
                            </div>

                            <div className="flex items-center gap-2">
                                <div className="flex items-center gap-2 rounded-lg border border-border bg-card px-3 py-1.5 text-xs">
                                    <BellAlertIcon className="h-4 w-4 text-mc-diamond" />
                                    <span>{unreadCount} notif</span>
                                </div>
                            </div>
                        </div>

                        <nav className="mt-3 flex gap-2 overflow-x-auto pb-1 lg:hidden">
                            {mobileNavItems.map((item) => {
                                const Icon = item.icon;
                                const active = isActiveRoute(item.href);

                                return (
                                    <Link
                                        key={item.href}
                                        href={item.href}
                                        className={cn(
                                            "inline-flex items-center gap-1.5 whitespace-nowrap rounded-md px-3 py-1.5 text-xs",
                                            active
                                                ? "bg-mc-emerald/20 text-emerald-200"
                                                : "bg-muted text-muted-foreground",
                                        )}
                                    >
                                        <Icon className="h-3.5 w-3.5" />
                                        <span>{item.label}</span>
                                        {item.badgeValue > 0 && (
                                            <span className="rounded-full bg-mc-diamond/25 px-1.5 py-0.5 text-[10px] text-mc-diamond">
                                                {item.badgeValue}
                                            </span>
                                        )}
                                    </Link>
                                );
                            })}
                        </nav>
                    </header>

                    <main className="w-full flex-1 px-4 py-6 sm:px-6">
                        {(flashSuccess || flashError) && (
                            <div className="mb-4 space-y-2">
                                {flashSuccess && (
                                    <div className="rounded-lg border border-emerald-500/40 bg-emerald-500/10 px-4 py-2 text-sm text-emerald-200">
                                        <div className="flex items-center gap-2">
                                            <SparklesIcon className="h-4 w-4" />
                                            <span>{flashSuccess}</span>
                                        </div>
                                    </div>
                                )}
                                {flashError && (
                                    <div className="rounded-lg border border-rose-500/40 bg-rose-500/10 px-4 py-2 text-sm text-rose-200">
                                        {flashError}
                                    </div>
                                )}
                            </div>
                        )}
                        {children}
                    </main>
                </div>
            </div>
        </div>
    );
}
