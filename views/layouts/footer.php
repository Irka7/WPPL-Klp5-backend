<script>
    function openModal(modalId) {
        document.getElementById(modalId).classList.add('show');
    }

    function closeModal(modalId) {
        document.getElementById(modalId).classList.remove('show');
    }

    function openEditModal(btnElement) {
        // Mengambil data dari attribut data-* pada tombol yang diklik
        document.getElementById('edit_id').value = btnElement.getAttribute('data-id');
        document.getElementById('edit_nim').value = btnElement.getAttribute('data-nim');
        document.getElementById('edit_nama').value = btnElement.getAttribute('data-nama');
        document.getElementById('edit_prodi').value = btnElement.getAttribute('data-prodi');
        document.getElementById('edit_email').value = btnElement.getAttribute('data-email');
        
        // Buka modal edit
        openModal('modalEdit');
    }

    // Menutup modal jika user mengklik area gelap di luar modal box
    window.onclick = function(event) {
        if (event.target.classList.contains('modal-overlay')) {
            event.target.classList.remove('show');
        }
    }
</script>

</body>
</html>