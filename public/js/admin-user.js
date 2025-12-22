document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("search-input");
    const searchForm = document.getElementById("search-form");
    const usersContainer = document.getElementById("users-container");
    let searchTimeout;

    // Asynchronously fetches and updates the users list
    const updateUsers = async (url) => {
        if (!usersContainer) return;
        usersContainer.style.opacity = "0.5";

        try {
            const response = await fetch(url, {
                headers: { "X-Requested-With": "XMLHttpRequest" },
            });

            if (!response.ok) throw new Error(response.statusText);

            usersContainer.innerHTML = await response.text();
            window.history.pushState(null, "", url);
        } catch (error) {
            console.error("Error fetching users:", error);
        } finally {
            usersContainer.style.opacity = "1";
        }
    };

    if (searchInput) {
        // Update users after a short delay to avoid excessive requests
        searchInput.addEventListener("input", () => {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                const params = new URLSearchParams(window.location.search);
                const searchTerm = searchInput.value.trim();

                if (searchTerm) params.set("search", searchTerm);
                else params.delete("search");

                params.delete("page");
                const newUrl = `${window.location.pathname}?${params.toString()}`;
                updateUsers(newUrl);
            }, 500); 
        });
    }

    if (searchForm) {
        // Handle form submission for searching users
        searchForm.addEventListener("submit", (e) => {
            e.preventDefault(); 
            const params = new URLSearchParams(window.location.search);
            const searchTerm = searchInput.value.trim();

            if (searchTerm) params.set("search", searchTerm);
            else params.delete("search");

            params.delete("page");
            const newUrl = `${window.location.pathname}?${params.toString()}`;
            updateUsers(newUrl);
        });
    }

    // Handle clicks on pagination links to update users
    document.addEventListener("click", (e) => {
        const link = e.target.closest("#users-container .pagination a");
        if (link) {
            e.preventDefault();
            updateUsers(link.href);
        }
    });
});
