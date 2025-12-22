document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("search-input");
    const searchForm = document.getElementById("search-form");
    const tagsContainer = document.getElementById("tags-container");
    let searchTimeout;

    // Asynchronously fetches and updates the tags list
    const updateTags = async (url) => {
        if (!tagsContainer) return;
        tagsContainer.style.opacity = "0.5";

        try {
            const response = await fetch(url, {
                headers: { "X-Requested-With": "XMLHttpRequest" },
            });

            if (!response.ok) throw new Error(response.statusText);

            tagsContainer.innerHTML = await response.text();
            window.history.pushState(null, "", url);
        } catch (error) {
            console.error("Error fetching tags:", error);
        } finally {
            tagsContainer.style.opacity = "1";
        }
    };

    if (searchInput) {
        // Update tags after a short delay to avoid excessive requests
        searchInput.addEventListener("input", () => {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                const params = new URLSearchParams(window.location.search);
                const searchTerm = searchInput.value.trim();

                if (searchTerm) params.set("search", searchTerm);
                else params.delete("search");

                params.delete("page");
                const newUrl = `${window.location.pathname}?${params.toString()}`;
                updateTags(newUrl);
            }, 500);
        });
    }

    if (searchForm) {
        // Handle form submission for searching tags
        searchForm.addEventListener("submit", (e) => {
            e.preventDefault();

            const params = new URLSearchParams(window.location.search);
            const searchTerm = searchInput.value.trim();

            if (searchTerm) params.set("search", searchTerm);
            else params.delete("search");

            params.delete("page");
            const newUrl = `${window.location.pathname}?${params.toString()}`;
            updateTags(newUrl);
        });
    }

    // Handle clicks on pagination links to update tags
    document.addEventListener("click", (e) => {
        const link = e.target.closest("#tags-container .pagination a");
        if (link) {
            e.preventDefault();
            updateTags(link.href);
        }
    });
});
