        </div> <!-- /admin-container -->
    </div> <!-- /admin-main -->

    <script>
    // Confirmation helper for delete operations
    function confirmDelete(message) {
        return confirm(message || 'Are you sure you want to delete this item? This action cannot be undone.');
    }

    // Auto preview uploaded images
    document.querySelectorAll('input[type="file"]').forEach(input => {
        input.addEventListener('change', function() {
            const previewContainer = this.closest('.form-group')?.querySelector('.file-preview');
            if (previewContainer && this.files && this.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    let img = previewContainer.querySelector('img');
                    if (!img) {
                        img = document.createElement('img');
                        img.className = 'preview-thumb';
                        previewContainer.prepend(img);
                    }
                    img.src = e.target.result;
                }
                reader.readAsDataURL(this.files[0]);
            }
        });
    });
    </script>
</body>
</html>

