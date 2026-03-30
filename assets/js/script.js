 // === Konfirmasi Hapus  ===
document.addEventListener('DOMContentLoaded', function () {
    const deleteLinks = document.querySelectorAll('.btn-delete');
    deleteLinks.forEach(function (link) {
        link.addEventListener('click', function (e) {
            if (!confirm("Apakah Anda yakin ingin menghapus data ini?")) {
                e.preventDefault();
            }
        });
    });

    // === Preview gambar cover sebelum upload ===
    const coverInput = document.querySelector('input[type="file"][name="cover"]');
    if (coverInput) {
        const previewImg = document.createElement('img');
        previewImg.style.marginTop = '1rem';
        previewImg.style.maxWidth = '200px';
        previewImg.style.borderRadius = '6px';
        coverInput.parentNode.appendChild(previewImg);

        coverInput.addEventListener('change', function () {
            const file = this.files[0];
            if (file && file.type.startsWith('image/')) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewImg.src = e.target.result;
                };
                reader.readAsDataURL(file);
            } else {
                previewImg.src = '';
            }
        });
    }

    // === Rating dinamis ===
    const ratingSelect = document.querySelector('select[name="rating"]');
    if (ratingSelect) {
        ratingSelect.addEventListener('change', function () {
            alert("Anda memberi rating " + this.value + " bintang.");
        });
    }
});

