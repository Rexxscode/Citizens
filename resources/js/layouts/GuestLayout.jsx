import { Link } from "@inertiajs/react";

export default function GuestLayout({ children }) {
    return (
        <div className="relative flex min-h-screen items-center justify-center overflow-hidden bg-background px-4 py-10 text-foreground">
            <div className="pointer-events-none absolute inset-0">
                <div className="absolute -left-16 top-0 h-72 w-72 rounded-full bg-mc-emerald/20 blur-3xl" />
                <div className="absolute right-0 top-10 h-80 w-80 rounded-full bg-mc-diamond/20 blur-3xl" />
            </div>

            <div className="relative w-full max-w-md">
                <div className="mb-6 text-center">
                    <Link href="/" className="inline-block">
                        <p className="font-display text-3xl tracking-wider text-mc-diamond">CITIZENS</p>
                        <p className="text-xs uppercase tracking-[0.2em] text-muted-foreground">Project Command</p>
                    </Link>
                </div>

                <div className="overflow-hidden rounded-2xl border border-border bg-card/90 px-6 py-6 shadow-2xl shadow-black/30 backdrop-blur-xl">
                    {children}
                </div>
            </div>
        </div>
    );
}


