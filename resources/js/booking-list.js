document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.querySelector('input[name="search"]');
    const tableBody = document.querySelector("table tbody");
    let typingTimer;
    const delay = 400;

    if (searchInput) {
        searchInput.addEventListener("keyup", function () {
            clearTimeout(typingTimer);
            typingTimer = setTimeout(function () {
                const search = searchInput.value;
                const url = new URL(window.location.href);
                url.searchParams.set("search", search);
                url.searchParams.set("page", 1);
                fetch(url)
                    .then((response) => response.text())
                    .then((html) => {
                        // Extract tbody from response
                        const parser = new DOMParser();
                        const doc = parser.parseFromString(html, "text/html");
                        const newTbody = doc.querySelector("table tbody");
                        const newPagination = doc.querySelector(".pagination");
                        if (newTbody && tableBody) {
                            tableBody.innerHTML = newTbody.innerHTML;
                        }
                        if (newPagination) {
                            const pagNav =
                                document.querySelector(".pagination");
                            if (pagNav)
                                pagNav.parentElement.innerHTML =
                                    newPagination.parentElement.innerHTML;
                        }
                    });
            }, delay);
        });
    }
});
