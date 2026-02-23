import { cn } from "@/lib/utils";

export function Progress({ value, className }) {
    const safeValue = Math.max(0, Math.min(100, Number(value) || 0));

    return (
        <div className={cn("h-2 w-full rounded-full bg-muted", className)}>
            <div
                className="h-full rounded-full bg-gradient-to-r from-mc-emerald to-mc-diamond transition-all"
                style={{ width: `${safeValue}%` }}
            />
        </div>
    );
}


