import { cn } from "@/lib/utils";

export function Card({ className, ...props }) {
    return (
        <div
            className={cn("rounded-xl border border-border bg-card/90 p-5 shadow-lg shadow-black/20 backdrop-blur", className)}
            {...props}
        />
    );
}

export function CardTitle({ className, ...props }) {
    return <h3 className={cn("font-display text-lg text-foreground", className)} {...props} />;
}

export function CardDescription({ className, ...props }) {
    return <p className={cn("text-sm text-muted-foreground", className)} {...props} />;
}


