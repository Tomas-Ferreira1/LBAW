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

// Listen for the PostLike event on the notifications channel
window.Echo.channel("notifications").listen(".follow.user", (e) => {
    // Notice the dot before post.like, since we defined a custom event name
    console.log("Notification received:", e);

    // Get the notification elements
    const notification = document.getElementById("notification");
    const closeButton = document.getElementById("closeButton");
    const notificationText = document.getElementById("notificationText");

    // Display the notification message
    notificationText.textContent = e.message;
    notification.classList.add("show");

    // Add event listener to close button
    closeButton.addEventListener("click", function () {
        notification.classList.remove("show");
    });

    // Automatically hide the notification after 5 seconds
    setTimeout(function () {
        notification.classList.remove("show");
    }, 5000);
});
