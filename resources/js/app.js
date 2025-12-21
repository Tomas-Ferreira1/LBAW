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

window.Echo.channel("notifications").listen(".follow.user", (e) => {
    const notification = document.getElementById("notification");
    const closeButton = document.getElementById("closeButton");
    const notificationText = document.getElementById("notificationText");

    if (notification && notificationText) {
        notificationText.textContent = e.message;
        notification.classList.add("show");

        closeButton.addEventListener("click", function () {
            notification.classList.remove("show");
        });

        setTimeout(function () {
            notification.classList.remove("show");
        }, 5000);
    }
});
