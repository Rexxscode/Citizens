export default function Checkbox({ className = "", ...props }) {
    return (
        <input
            {...props}
            type="checkbox"
            className={
                "rounded border-border bg-background text-mc-emerald shadow-sm focus:ring-mc-diamond/40 " +
                className
            }
        />
    );
}


