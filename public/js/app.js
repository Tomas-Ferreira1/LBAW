document.addEventListener("DOMContentLoaded", () => {
    // Initialize Choices.js for the tags multi-select input
    const tagsElement = document.getElementById("tags-select");
    let tagsChoices = null;

    if (tagsElement) {
        tagsChoices = new Choices(tagsElement, {
            removeItemButton: true,
            placeholder: true,
            placeholderValue: "Select tags...",
            shouldSort: false,
        });

        // Update the feed when tags change
        tagsElement.addEventListener("change", () => {
            const url = new URL(window.location.href);

            url.searchParams.delete("tag");
            url.searchParams.delete("tags[]");

            const selectedTags = tagsChoices.getValue(true).map(String);

            selectedTags.forEach((tagId) => {
                url.searchParams.append("tags[]", tagId);
            });

            url.searchParams.delete("page");

            updateFeed(url.toString());
        });
    }

    const searchInput = document.getElementById("search-input");
    const postsContainer = document.getElementById("posts-container");
    const badge = document.getElementById("notification-badge");
    window.initializeVotes();
    let searchTimeout;

    // Fetches and updates the posts feed asynchronously
    const updateFeed = async (url) => {
        if (!postsContainer) return;
        postsContainer.style.opacity = "0.5";

        try {
            const response = await fetch(url, {
                headers: { "X-Requested-With": "XMLHttpRequest" },
            });

            if (!response.ok) throw new Error(response.statusText);

            postsContainer.innerHTML = await response.text();
            window.history.pushState(null, "", url);
        } catch (error) {
            console.error("Network error:", error);
        } finally {
            postsContainer.style.opacity = "1";
        }
    };

    if (searchInput) {
        // Trigger search after a delay to avoid excessive requests
        searchInput.addEventListener("input", () => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => {
                const url = new URL(window.location.href);
                const searchTerm = searchInput.value.trim();

                if (searchTerm) url.searchParams.set("search", searchTerm);
                else url.searchParams.delete("search");

                url.searchParams.delete("page");
                updateFeed(url.toString());
            }, 800);
        });
    }

    // Handle clicks on single tag links to filter feed
    const tagLinks = document.querySelectorAll('.d-flex.gap-2 a[href*="tag="]');
    tagLinks.forEach((link) => {
        link.addEventListener("click", function (e) {
            e.preventDefault();
            const url = new URL(this.href);
            const currentSearchValue = searchInput?.value.trim();

            url.searchParams.delete("tags[]");

            if (currentSearchValue)
                url.searchParams.set("search", currentSearchValue);
            else url.searchParams.delete("search");

            url.searchParams.delete("page");

            window.location.href = url.toString();
        });
    });

    document.addEventListener("click", async function (e) {
        // Toggle comment edit form
        const editToggle =
            e.target.closest && e.target.closest(".btn-edit-toggle");
        if (editToggle) {
            const id = editToggle.dataset.id;
            const form = document.getElementById("comment-edit-form-" + id);
            const display = document.getElementById("comment-text-" + id);
            if (!form || !display) return;

            if (form.classList.contains("d-none")) {
                try {
                    // Fetch original comment text before showing the edit form
                    const response = await fetch(`/comment/${id}/text`);
                    const data = await response.json();
                    const textarea = form.querySelector("textarea");
                    if (textarea) {
                        textarea.value = data.text;
                    }
                } catch (error) {
                    console.error("Error fetching comment text:", error);
                }
            }
            form.classList.toggle("d-none");
            display.style.display = form.classList.contains("d-none")
                ? ""
                : "none";
        }

        // Cancel comment editing
        const cancelBtn =
            e.target.closest && e.target.closest(".btn-cancel-edit");
        if (cancelBtn) {
            const id = cancelBtn.dataset.id;
            const form = document.getElementById("comment-edit-form-" + id);
            const display = document.getElementById("comment-text-" + id);
            if (!form || !display) return;
            form.classList.add("d-none");
            display.style.display = "";
        }
    });

    // Close notification list when clicking outside
    document.addEventListener("click", function (event) {
        const list = document.getElementById("notification-list");
        const button = document.getElementById("notificationButton");
        if (
            list &&
            button &&
            !button.contains(event.target) &&
            !list.contains(event.target)
        ) {
            list.classList.remove("show");
        }
    });

    //Removing the bug where fater login/register the notifications would load before home page
    const isAuthPage =
        window.location.pathname.includes("login") ||
        window.location.pathname.includes("register");
    if (badge && !isAuthPage) {
        loadNotifications();
    }
});

// Fetches and renders the notification list
function loadNotifications() {
    const list = document.getElementById("notification-items-container");
    const badge = document.getElementById("notification-badge");
    if (!badge) return;

    fetch("/notifications")
        .then((response) => response.json())
        .then((data) => {
            list.innerHTML = "";
            const unreadCount = data.filter((n) => !n.notificationRead).length;

            if (unreadCount > 0) {
                badge.innerText = unreadCount > 9 ? "9+" : unreadCount;
                badge.classList.remove("d-none");
            } else {
                badge.classList.add("d-none");
            }

            if (data.length === 0) {
                list.innerHTML =
                    '<div class="p-4 text-center text-muted small">No notifications</div>';
                return;
            }

            data.forEach((notif) => {
                const item = document.createElement("div");

                item.className = `notification-item d-flex flex-column p-2 border-bottom ${
                    notif.notificationRead
                        ? "opacity-75"
                        : "unread-bold bg-light"
                }`;
                item.style.cursor = "pointer";
                item.id = `notif-${notif.id}`;

                item.onclick = () => markAsReadOnly(notif.id);

                const text = getNotificationText(notif);
                const linkUrl = getNotificationLink(notif);

                item.innerHTML = `
                    <div class="mb-1 small">
                        <a href="${linkUrl}" class="text-dark text-decoration-none fw-bold notification-link">
                            ${text}
                        </a>
                    </div>
                    <span class="text-muted" style="font-size: 0.75rem;">${notif.date}</span>
                `;

                const linkElement = item.querySelector(".notification-link");
                linkElement.onclick = (e) => {
                    e.preventDefault();
                    e.stopPropagation();
                    markReadAndRedirect(notif.id, linkUrl);
                };

                list.appendChild(item);
            });
        })
        .catch((error) => console.error("Error loading notifications:", error));
}

// Generates notification text based on its type
function getNotificationText(notif) {
    const actorName = notif.actor ? notif.actor.name : "Someone";

    switch (notif.notificationType) {
        case "post":
            return `<strong>${actorName}</strong> created a new post.`;
        case "comment":
            return `<strong>${actorName}</strong> commented on your post.`;
        case "rate":
            return `<strong>${actorName}</strong> liked your content.`;
        case "follow":
            return `<strong>${actorName}</strong> started following you.`;
        case "report":
            return `<strong>${actorName}</strong> submitted a report.`;
        default:
            return notif.title;
    }
}

// Generates the correct redirect link for a notification
function getNotificationLink(notif) {
    console.log("NOTIIFFFFFFF", notif);
    if (notif.post_notify_id) return `/post/${notif.post_notify_id}`;
    if (notif.comment_notify_id)
        return `/post/${notif.post_notify_id}#comment-${notif.comment_notify_id}`;
    if (notif.actor_id && notif.notificationType === "follow")
        return `/users/${notif.actor_id}`;
    if (notif.report_notify_id) return `/admin/reports`;
    return "#";
}

// Marks a single notification as read via an API call
function markAsReadOnly(id) {
    const item = document.getElementById(`notif-${id}`);

    if (item) {
        item.classList.remove("unread-bold", "bg-light");
        item.classList.add("opacity-75");
        updateBadgeCount(-1);
    }

    const token = document.querySelector('meta[name="csrf-token"]')?.content;
    fetch(`/notifications/${id}/read`, {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": token,
            "Content-Type": "application/json",
        },
    }).catch((err) => console.error(err));
}

// Marks a notification as read and then redirects the user
function markReadAndRedirect(id, link) {
    const token = document.querySelector('meta[name="csrf-token"]')?.content;

    fetch(`/notifications/${id}/read`, {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": token,
            "Content-Type": "application/json",
        },
    }).finally(() => {
        window.location.href = link;
    });
}

// Updates the unread notification count in the badge
function updateBadgeCount(change) {
    const badge = document.getElementById("notification-badge");
    if (!badge) return;

    let current = parseInt(badge.innerText) || 0;
    if (isNaN(current)) return;

    let newValue = Math.max(0, current + change);

    if (newValue === 0) {
        badge.classList.add("d-none");
    } else {
        badge.innerText = newValue > 9 ? "9+" : newValue;
    }
}

// Toggles the visibility of the notification dropdown
function toggleNotifications() {
    const list = document.getElementById("notification-list");
    if (!list) return;

    const isOpening = !list.classList.contains("show");
    list.classList.toggle("show");

    if (isOpening) {
        loadNotifications();
    }
}

// Marks all notifications as read
function clearAllNotifications(event) {
    event.stopPropagation();

    fetch("/notifications/read-all", {
        method: "POST",
        headers: {
            "X-CSRF-TOKEN": document.querySelector('meta[name="csrf-token"]')
                .content,
            "Content-Type": "application/json",
        },
    })
        .then((response) => response.json())
        .then((data) => {
            if (data.success) {
                const badge = document.getElementById("notification-badge");
                badge.classList.add("d-none");

                const items = document.querySelectorAll(".notification-item");
                items.forEach((item) => {
                    item.classList.remove("unread-bold", "bg-light");
                    item.classList.add("opacity-75");
                });
            }
        })
        .catch((error) =>
            console.error("Error clearing notifications:", error)
        );
}

// Initializes vote button handlers for posts
window.initializeVotes = function () {
    document.addEventListener("click", async function (event) {
        const btn = event.target.closest(".btn-vote");
        if (!btn) return;

        const container = btn.closest(".vote-container");
        if (!container) return;

        const postId = container.dataset.postId;
        const voteValue = btn.dataset.vote;
        const ratingDisplay = container.querySelector(".rating-display");
        const allButtons = container.querySelectorAll(".btn-vote");
        const token = document.querySelector(
            'meta[name="csrf-token"]'
        )?.content;

        allButtons.forEach((b) => (b.disabled = true));

        try {
            const response = await fetch(`/post/${postId}/vote`, {
                method: "POST",
                headers: {
                    "Content-Type": "application/json",
                    Accept: "application/json",
                    "X-CSRF-TOKEN": token,
                },
                body: JSON.stringify({ vote: voteValue }),
            });

            if (response.status === 401) {
                alert("Precisa de estar logado para votar.");
                return;
            }

            if (!response.ok) {
                throw new Error(`HTTP error! status: ${response.status}`);
            }

            const data = await response.json();

            if (ratingDisplay) {
                ratingDisplay.textContent = data.rating;
            }

            allButtons.forEach((b) => {
                b.classList.remove("btn-primary");
                b.classList.add("btn-outline-primary");
            });

            if (data.status !== "removed") {
                btn.classList.remove("btn-outline-primary");
                btn.classList.add("btn-primary");
            }
        } catch (error) {
            console.error("Erro no voto:", error);
            alert("Ocorreu um erro ao processar o voto. Tente novamente.");
        } finally {
            allButtons.forEach((b) => (b.disabled = false));
        }
    });
};
