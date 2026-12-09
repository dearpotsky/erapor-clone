document.getElementById('togglePassBtn')?.addEventListener('click', function () {
    const input = document.getElementById('loginPassword');
    const icon = document.getElementById('togglePassIcon');
    if (!input || !icon) return;
    if (input.type === 'password') {
        input.type = 'text';
        icon.className = 'bx bx-show';
    } else {
        input.type = 'password';
        icon.className = 'bx bx-hide';
    }
});
