document.addEventListener("DOMContentLoaded", () => {
    const searchInput = document.getElementById("search-input");
    const postsContainer = document.getElementById("posts-container");
    let searchTimeout;

    const updateFeed = async (url) => {
        if (!postsContainer) return;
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

    if (searchInput) {
        searchInput.addEventListener("input", () => {
            clearTimeout(searchTimeout);

            searchTimeout = setTimeout(() => {
                const url = new URL(window.location.href);
                const params = url.searchParams;
                const searchTerm = searchInput.value.trim();
                const tag = params.get("tag");

                if (searchTerm) params.set("search", searchTerm);
                else params.delete("search");

                if (tag) params.set("tag", tag);
                else params.delete("tag");

                params.delete("page");

                updateFeed(url.toString());
            }, 800);
        });
    }

    document.addEventListener("click", async function (e) {
        const editToggle =
            e.target.closest && e.target.closest(".btn-edit-toggle");
        if (editToggle) {
            const id = editToggle.dataset.id;
            const form = document.getElementById("comment-edit-form-" + id);
            const display = document.getElementById("comment-text-" + id);
            if (!form || !display) return;

            if (form.classList.contains("d-none")) {
                try {
                    const response = await fetch(`/comment/${id}/text`);
                    if (!response.ok) {
                        console.error("Failed to fetch comment text");
                        return;
                    }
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
            return;
        }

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
});

//when tag is selected I set the variables of search
document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("search-input");
    const tagLinks = document.querySelectorAll('.d-flex.gap-2 a[href*="tag="]');

    tagLinks.forEach((link) => {
        link.addEventListener("click", function (e) {
            e.preventDefault();
            console.log("Tag link clicked(Before):", this.href);
            const url = new URL(this.href);
            const currentSearchValue = searchInput.value.trim();

            if (currentSearchValue) {
                url.searchParams.set("search", currentSearchValue);
            } else {
                url.searchParams.delete("search");
            }
            console.log("Tag link clicked(After):", this.href);
            window.location.href = url.toString();
        });
    });
});
