document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("search-input");
    const postsContainer = document.getElementById("posts-container");
    let searchTimeout;

    const updateFeed = async (url) => {
        postsContainer.style.opacity = "0.5";

        try {
            const response = await fetch(url, {
                headers: { "X-Requested-With": "XMLHttpRequest" },
            });

            if (!response.ok) {
                console.error("Error getting posts:", response.statusText);
                return;
            }
            postsContainer.innerHTML = await response.text();
            /*
            pushstate("state", "title", "url")
            The new URL can be any URL in the same origin as the current URL. In contrast, setting window.location keeps you at the same document only if you modify only the hash.
            */
            window.history.pushState(null, "", url);
        } catch (error) {
            console.error("Network error:", error);
        } finally {
            postsContainer.style.opacity = "1";
        }
    };

    searchInput.addEventListener("input", () => {
        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {
            const params = new URLSearchParams(window.location.search);
            const searchTerm = searchInput.value.trim();

            if (searchTerm) params.set("search", searchTerm);
            else params.delete("search");

            params.delete("page");

            const newUrl = `${window.location.pathname}?${params.toString()}`;
            updateFeed(newUrl);
        }, 300);
    });
});
