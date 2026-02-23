import { cn } from "@/lib/utils";

const variants = {
    default: "bg-muted text-muted-foreground",
    success: "bg-emerald-500/20 text-emerald-300",
    warning: "bg-amber-400/20 text-amber-300",
    danger: "bg-rose-500/20 text-rose-300",
};

export function Badge({ className, variant = "default", ...props }) {
    return (
        <span
            className={cn("inline-flex rounded-full px-2.5 py-1 text-xs font-medium", variants[variant] ?? variants.default, className)}
            {...props}
        />
    );
}


