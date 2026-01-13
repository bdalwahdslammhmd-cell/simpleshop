document.addEventListener('DOMContentLoaded', function() {
    // Confirm delete action
    const deleteLinks = document.querySelectorAll('.delete-confirm');
    deleteLinks.forEach(link => {
        link.addEventListener('click', function(e) {
            if (!confirm('هل أنت متأكد من الحذف؟')) {
                e.preventDefault();
            }
        });
    });

    // Update cart quantity (Simple implementation: reload page on change or use AJAX if requested later)
    // For simplicity in this university project, we might just use a form submission for updates.
});
