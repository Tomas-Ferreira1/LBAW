import "./bootstrap";
import Echo from "laravel-echo";
import Pusher from "pusher-js";

window.Pusher = Pusher;
Pusher.logToConsole = true;

window.Echo = new Echo({
    broadcaster: "pusher",
    key: import.meta.env.VITE_PUSHER_APP_KEY,
    cluster: import.meta.env.VITE_PUSHER_APP_CLUSTER,
    forceTLS: true,
});

function showNotification(message, type = "success") {
    const notification = document.getElementById("notification");
    const notificationText = document.getElementById("notificationText");

    if (!notification || !notificationText) {
        console.error("Notification elements not found");
        return;
    }

    notification.classList.remove(
        "show",
        "success",
        "info",
        "warning",
        "error"
    );

    notificationText.textContent = message;
    notification.classList.add("show", type);

    setTimeout(() => {
        notification.classList.remove("show");
    }, 5000);
}

document.addEventListener("DOMContentLoaded", () => {
    const closeButton = document.getElementById("closeButton");
    if (closeButton) {
        closeButton.addEventListener("click", () => {
            const notification = document.getElementById("notification");
            if (notification) {
                notification.classList.remove("show");
            }
        });
    }
});

const userId = window.authUserId;

if (userId) {
    window.Echo.private(`user.${userId}`)
        .listen(".follow.user", (e) => {
            console.log("Follow notification:", e);
            showNotification(e.message, "success");
        })
        .listen(".like.post", (e) => {
            console.log("Post like notification:", e);
            showNotification(e.message, "info");
        })
        .listen(".like.comment", (e) => {
            console.log("Comment like notification:", e);
            showNotification(e.message, "info");
        })
        .listen(".new.comment", (e) => {
            console.log("New comment notification:", e);
            showNotification(e.message, "info");
        })
        .listen(".new.post", (e) => {
            console.log("New post notification:", e);
            showNotification(e.message, "info");
        })
        .listen(".new.report", (e) => {
            console.log("New report notification:", e);
            showNotification(e.message, "warning");
        });

    console.log("User authenticated" + userId);
} else {
    console.warn("Not authenticated");
}
