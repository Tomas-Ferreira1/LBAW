document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("search-input");
    const searchForm = document.getElementById("search-form");
    const reportsContainer = document.getElementById("reports-container");
    let searchTimeout;

    // Asynchronously fetches and updates the reports list
    const updateReports = async (url) => {
        if (!reportsContainer) return;
        reportsContainer.style.opacity = "0.5";

        try {
            const response = await fetch(url, {
                headers: { "X-Requested-With": "XMLHttpRequest" },
            });

            if (!response.ok) throw new Error(response.statusText);

            reportsContainer.innerHTML = await response.text();
            window.history.pushState(null, "", url);
        } catch (error) {
            console.error("Error fetching reports:", error);
        } finally {
            reportsContainer.style.opacity = "1";
        }
    };

    if (searchInput) {
        // Update reports after a short delay to avoid excessive requests
        searchInput.addEventListener("input", () => {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                const params = new URLSearchParams(window.location.search);
                const searchTerm = searchInput.value.trim();

                if (searchTerm) params.set("search", searchTerm);
                else params.delete("search");

                params.delete("page");

                const newUrl = `${window.location.pathname}?${params.toString()}`;
                updateReports(newUrl);
            }, 500);
        });
    }

    if (searchForm) {
        // Handle form submission for searching reports
        searchForm.addEventListener("submit", (e) => {
            e.preventDefault();

            const params = new URLSearchParams(window.location.search);
            const searchTerm = searchInput.value.trim();

            if (searchTerm) params.set("search", searchTerm);
            else params.delete("search");

            params.delete("page");

            const newUrl = `${window.location.pathname}?${params.toString()}`;
            updateReports(newUrl);
        });
    }

    // Handle clicks on pagination links to update reports
    document.addEventListener("click", (e) => {
        const link = e.target.closest("#reports-container .pagination a");
        if (link) {
            e.preventDefault();
            updateReports(link.href);
        }
    });
});
