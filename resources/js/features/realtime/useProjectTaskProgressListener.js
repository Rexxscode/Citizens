import { useEffect, useMemo } from "react";

export function useProjectTaskProgressListener(projectIds, onProgressUpdated) {
    const normalizedIds = useMemo(() => {
        return [...new Set((projectIds ?? []).map((id) => Number(id)).filter(Boolean))];
    }, [projectIds]);

    useEffect(() => {
        const echo = window.Echo;

        if (!echo || normalizedIds.length === 0 || typeof onProgressUpdated !== "function") {
            return;
        }

        normalizedIds.forEach((projectId) => {
            echo.private(`projects.${projectId}`).listen(".task.progress.updated", onProgressUpdated);
        });

        return () => {
            normalizedIds.forEach((projectId) => {
                echo.leave(`private-projects.${projectId}`);
            });
        };
    }, [normalizedIds, onProgressUpdated]);
}

