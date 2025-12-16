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

        // Send the updated score to the server to save in the database
        fetch("update_score.php", {
            method: "POST",
            body: new URLSearchParams({
                score: score
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.status === 'success') {
                console.log('Score updated successfully!');
            } else {
                console.error('Error updating score:', data.message);
            }
        })
        .catch(error => {
            console.error('Error sending score:', error);
        });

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
