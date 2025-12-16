<?php

require_once 'includes/config_session.inc.php';



// ----------- HANDLE AJAX REQUESTS (fetch next question) ----------------
if (isset($_GET['ajax']) && $_GET['ajax'] == "1") {

    $pdo = new PDO("mysql:host=localhost;dbname=discord_db;charset=utf8mb4", "root", "");
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // 1. Get ONE random quote + real author
    $stmt = $pdo->query("
        SELECT content, detected_author
        FROM messages
        WHERE content IS NOT NULL AND content <> ''
        ORDER BY RAND()
        LIMIT 1
    ");

    $quoteRow = $stmt->fetch(PDO::FETCH_ASSOC);
    $quote = $quoteRow['content'];
    $author = $quoteRow['detected_author'];

    // 2. Get 3 random fake authors
    $stmt = $pdo->prepare("
        SELECT DISTINCT detected_author
        FROM messages
        WHERE detected_author <> :realAuthor
          AND detected_author IS NOT NULL
          AND detected_author <> ''
        ORDER BY RAND()
        LIMIT 3
    ");
    $stmt->execute(['realAuthor' => $author]);
    $fakeAuthors = $stmt->fetchAll(PDO::FETCH_COLUMN);

    // 3. Mix real + fake
    $authors = array_merge([$author], $fakeAuthors);
    shuffle($authors);

    echo json_encode([
        'quote' => $quote,
        'authors' => $authors,
        'real' => $author
    ]);
    exit;
}

// ----------- NORMAL PAGE LOAD ----------------
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>Quote Quiz</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>
    <div class="user-bar">
        <?php if (isset($_SESSION["user_id"])): ?>
            Logged in as <strong><?= htmlspecialchars($_SESSION["user_username"]) ?></strong>
            | <form action="includes/logout.inc.php" method="post">
                <button type="submit">Logout</button>
            </form>
        <?php else: ?>
            <a href="login.php">Login</a>
        <?php endif; ?>
    </div>





    <h2>Your Score: <span id="score">0</span></h2>

    <div class="quote-wrapper">
        <blockquote>
            <span class="quote-icon">❝</span>
            <p id="quote-text">Loading...</p>
        </blockquote>

        <div id="buttons" class="quote-buttons"></div>
    </div>

    <!-- Correct overlay (start hidden) -->
    <div id="correctOverlay" class="overlay correct" style="display:none" aria-hidden="true" role="alert"
        aria-live="assertive">
        <svg class="checkmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
            <circle class="checkmark__circle" cx="26" cy="26" r="25" fill="none" />
            <path class="checkmark__check" fill="none" d="M14 27l7 7 16-16" />
        </svg>
    </div>

    <!-- Wrong overlay (start hidden) -->
    <div id="wrongOverlay" class="overlay wrong" style="display:none" aria-hidden="true" role="alert"
        aria-live="assertive">
        <svg class="crossmark" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 52 52">
            <circle class="crossmark__circle" cx="26" cy="26" r="25" fill="none" />
            <line class="crossmark__cross1" x1="16" y1="16" x2="36" y2="36" stroke-linecap="round" />
            <line class="crossmark__cross2" x1="36" y1="16" x2="16" y2="36" stroke-linecap="round" />
        </svg>
    </div>



    <script>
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
    </script>



</body>

</html>