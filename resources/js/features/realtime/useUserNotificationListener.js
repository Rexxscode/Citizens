import { useEffect } from "react";

export function useUserNotificationListener(userId, onNotification) {
    useEffect(() => {
        const echo = window.Echo;
        const resolvedId = Number(userId);

        if (!echo || !resolvedId || typeof onNotification !== "function") {
            return;
        }

        echo.private(`App.Models.User.${resolvedId}`).notification(onNotification);

        return () => {
            echo.leave(`private-App.Models.User.${resolvedId}`);
        };
    }, [userId, onNotification]);
}

