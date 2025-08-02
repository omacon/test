document.addEventListener('DOMContentLoaded', function() {
    const guestbookForm = document.getElementById('guestbook-form');
    const entriesContainer = document.getElementById('guestbook-entries');

    // Fetch and display entries on page load
    fetchEntries();

    guestbookForm.addEventListener('submit', function(event) {
        event.preventDefault();

        const formData = new FormData(guestbookForm);

        fetch('add_entry.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                guestbookForm.reset();
                fetchEntries(); // Refresh the entries
            } else {
                alert(data.message); // Show error message
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('An error occurred while submitting the form.');
        });
    });

    function fetchEntries() {
        fetch('get_entries.php')
            .then(response => response.json())
            .then(data => {
                if (data.error) {
                    entriesContainer.innerHTML = `<p>Error: ${data.error}</p>`;
                    return;
                }

                let entriesHtml = '';
                if (data.length > 0) {
                    data.forEach(entry => {
                        entriesHtml += `
                            <div class="entry">
                                <p class="message">${escapeHtml(entry.message)}</p>
                                <p class="name">By: ${escapeHtml(entry.name)}</p>
                                <p class="timestamp">${entry.timestamp}</p>
                            </div>
                        `;
                    });
                } else {
                    entriesHtml = '<p>No entries yet. Be the first to sign!</p>';
                }
                entriesContainer.innerHTML = entriesHtml;
            })
            .catch(error => {
                console.error('Error:', error);
                entriesContainer.innerHTML = '<p>An error occurred while fetching entries.</p>';
            });
    }

    function escapeHtml(unsafe) {
        return unsafe
             .replace(/&/g, "&amp;")
             .replace(/</g, "&lt;")
             .replace(/>/g, "&gt;")
             .replace(/"/g, "&quot;")
             .replace(/'/g, "&#039;");
    }
});
