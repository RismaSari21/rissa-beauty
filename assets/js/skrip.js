// Toggle sidebar khusus tampilan mobile.
// Sekali diklik sidebar muncul, diklik lagi sidebar sembunyi kembali.
document.addEventListener('DOMContentLoaded', function () {
    var tombolMenu   = document.getElementById('tombolMenu');
    var tombolTutup  = document.getElementById('tombolTutup');
    var sidebar      = document.getElementById('sidebarMobile');
    var overlay      = document.getElementById('overlayMenu');

    function bukaSidebar() {
        sidebar.classList.remove('-translate-x-full');
        overlay.classList.remove('hidden');
    }

    function tutupSidebar() {
        sidebar.classList.add('-translate-x-full');
        overlay.classList.add('hidden');
    }

    if (tombolMenu) {
        tombolMenu.addEventListener('click', function () {
            var sedangTertutup = sidebar.classList.contains('-translate-x-full');
            if (sedangTertutup) {
                bukaSidebar();
            } else {
                tutupSidebar();
            }
        });
    }

    if (tombolTutup) {
        tombolTutup.addEventListener('click', tutupSidebar);
    }

    if (overlay) {
        overlay.addEventListener('click', tutupSidebar);
    }
});

// Konfirmasi sebelum menghapus data
function konfirmasiHapus(pesan) {
    return confirm(pesan || 'Yakin ingin menghapus data ini?');
}
