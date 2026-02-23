import { forwardRef } from "react";
import { cn } from "@/lib/utils";

const variantClass = {
    default: "bg-primary text-primary-foreground hover:bg-primary/90",
    secondary: "bg-secondary text-secondary-foreground hover:bg-secondary/90",
    ghost: "bg-transparent text-foreground hover:bg-muted",
    danger: "bg-red-500 text-white hover:bg-red-500/90",
};

const sizeClass = {
    sm: "h-8 px-3 text-xs",
    md: "h-10 px-4 text-sm",
    lg: "h-11 px-6 text-base",
};

export const Button = forwardRef(function Button(
    { className, variant = "default", size = "md", ...props },
    ref,
) {
    return (
        <button
            ref={ref}
            className={cn(
                "inline-flex items-center justify-center rounded-md font-medium transition focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring disabled:pointer-events-none disabled:opacity-50",
                variantClass[variant] ?? variantClass.default,
                sizeClass[size] ?? sizeClass.md,
                className,
            )}
            {...props}
        />
    );
});


