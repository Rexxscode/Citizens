import { Head, Link } from "@inertiajs/react";

export default function Welcome({ auth }) {
    return (
        <>
            <Head title="Citizens Command Center" />
            <div className="relative min-h-screen overflow-hidden bg-background text-foreground">
                <div className="pointer-events-none absolute inset-0 opacity-70">
                    <div className="absolute -top-24 left-[-10%] h-72 w-72 rounded-full bg-mc-emerald/20 blur-3xl" />
                    <div className="absolute right-[-6%] top-16 h-80 w-80 rounded-full bg-mc-diamond/20 blur-3xl" />
                    <div className="absolute bottom-[-20%] left-1/3 h-96 w-96 rounded-full bg-cyan-500/10 blur-3xl" />
                </div>

                <div className="relative mx-auto flex min-h-screen w-full max-w-7xl flex-col px-6 py-8">
                    <header className="flex items-center justify-between">
                        <div>
                            <p className="font-display text-2xl tracking-wider text-mc-diamond">CITIZENS</p>
                            <p className="text-xs text-muted-foreground">Minecraft Infrastructure Management System</p>
                        </div>
                        <nav className="flex items-center gap-2">
                            {auth.user ? (
                                <Link
                                    href={route("dashboard")}
                                    className="rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground"
                                >
                                    Dashboard
                                </Link>
                            ) : (
                                <>
                                    <Link href={route("login")} className="rounded-md px-4 py-2 text-sm text-muted-foreground hover:text-foreground">
                                        Log in
                                    </Link>
                                    <Link
                                        href={route("register")}
                                        className="rounded-md bg-primary px-4 py-2 text-sm font-medium text-primary-foreground"
                                    >
                                        Register
                                    </Link>
                                </>
                            )}
                        </nav>
                    </header>

                    <main className="my-auto py-16">
                        <div className="grid items-center gap-8 lg:grid-cols-2">
                            <section>
                                <p className="inline-flex rounded-full border border-mc-emerald/30 bg-mc-emerald/10 px-3 py-1 text-xs uppercase tracking-wide text-mc-emerald">
                                    Digital Civilization Control
                                </p>
                                <h1 className="mt-5 font-display text-4xl leading-tight md:text-6xl">
                                    Build, Track, and Scale
                                    <span className="block bg-gradient-to-r from-mc-emerald to-mc-diamond bg-clip-text text-transparent">
                                        Your Minecraft World
                                    </span>
                                </h1>
                                <p className="mt-5 max-w-2xl text-sm leading-relaxed text-muted-foreground md:text-base">
                                    Citizens menyatukan manajemen proyek SMP, city build, redstone automation, railway system,
                                    hingga trading hall dalam satu command center profesional dengan workflow role-based,
                                    monitoring resource, dan progres tim real-time.
                                </p>

                                <div className="mt-7 flex flex-wrap gap-3 text-sm">
                                    <div className="rounded-lg border border-border bg-card/80 px-4 py-3">
                                        <p className="text-mc-emerald">RBAC</p>
                                        <p className="text-xs text-muted-foreground">Admin, Project Manager, Worker</p>
                                    </div>
                                    <div className="rounded-lg border border-border bg-card/80 px-4 py-3">
                                        <p className="text-mc-diamond">Gamification</p>
                                        <p className="text-xs text-muted-foreground">XP, skill level, achievement badge</p>
                                    </div>
                                    <div className="rounded-lg border border-border bg-card/80 px-4 py-3">
                                        <p className="text-cyan-300">Resource Ops</p>
                                        <p className="text-xs text-muted-foreground">Allocation, usage, remaining stock</p>
                                    </div>
                                </div>
                            </section>

                            <section className="grid gap-4 sm:grid-cols-2">
                                {[
                                    ["Project Hub", "Kanban, timeline, progress analytics"],
                                    ["Task Flow", "Assignment, priority, deadline, comments"],
                                    ["Infrastructure", "Tiered modules from basic to legendary"],
                                    ["API & Reports", "Sanctum endpoint and PDF export"],
                                ].map(([title, desc]) => (
                                    <article key={title} className="rounded-xl border border-border bg-card/80 p-5 shadow-lg shadow-black/20">
                                        <p className="font-display text-lg text-foreground">{title}</p>
                                        <p className="mt-2 text-sm text-muted-foreground">{desc}</p>
                                    </article>
                                ))}
                            </section>
                        </div>
                    </main>
                </div>
            </div>
        </>
    );
}


