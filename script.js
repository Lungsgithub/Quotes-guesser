let score = 0;
let realAuthor = "";
let overlayTimeout = null;

// Make sure overlays are hidden immediately (extra safety)
const correctOverlayEl = document.getElementById("correctOverlay");
const wrongOverlayEl = document.getElementById("wrongOverlay");
if (correctOverlayEl) correctOverlayEl.style.display = "none";
if (wrongOverlayEl) wrongOverlayEl.style.display = "none";

// Load the first question once the page is ready
window.addEventListener("DOMContentLoaded", loadNextQuestion);

function loadNextQuestion() {
    // ALWAYS clear any overlay timeout and hide overlays before loading new content
    if (overlayTimeout) {
        clearTimeout(overlayTimeout);
        overlayTimeout = null;
    }
    if (correctOverlayEl) correctOverlayEl.style.display = "none";
    if (wrongOverlayEl) wrongOverlayEl.style.display = "none";

    fetch("index.php?ajax=1")
        .then(res => res.json())
        .then(data => {
            realAuthor = data.real || "";

            document.getElementById("quote-text").textContent = data.quote || "";

            const btnContainer = document.getElementById("buttons");
            btnContainer.innerHTML = "";

            (data.authors || []).forEach(author => {
                const btn = document.createElement("button");
                btn.classList.add("author-btn");
                btn.textContent = author;
                btn.dataset.correct = author === realAuthor ? "1" : "0";

                btn.addEventListener("click", () => handleAnswer(btn));

                btnContainer.appendChild(btn);
            });
        })
        .catch(err => {
            console.error("Failed to load question:", err);
        });
}

function handleAnswer(button) {
    const isCorrect = button.dataset.correct === "1";

    disableAllButtons();

    // hide any currently visible overlay and clear timeout
    if (overlayTimeout) {
        clearTimeout(overlayTimeout);
        overlayTimeout = null;
    }
    if (correctOverlayEl) correctOverlayEl.style.display = "none";
    if (wrongOverlayEl) wrongOverlayEl.style.display = "none";

    if (isCorrect) {
        score++;
        document.getElementById("score").textContent = score;
        // show correct overlay
        if (correctOverlayEl) correctOverlayEl.style.display = "flex";
    } else {
        // show wrong overlay
        if (wrongOverlayEl) wrongOverlayEl.style.display = "flex";
    }

    // after animation duration hide overlays and load next question
    overlayTimeout = setTimeout(() => {
        if (correctOverlayEl) correctOverlayEl.style.display = "none";
        if (wrongOverlayEl) wrongOverlayEl.style.display = "none";
        overlayTimeout = null;
        loadNextQuestion();
    }, 1400);
}

function disableAllButtons() {
    document.querySelectorAll(".author-btn").forEach(btn => {
        btn.disabled = true;
    });
}