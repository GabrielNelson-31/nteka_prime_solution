// Confirmação antes de submeter formulários sensíveis (ex.: desactivar conta).
// Uso: <form method="post" data-confirm="Desactivar esta conta?">
document.addEventListener('submit', function (event) {
    const form = event.target;
    const message = form.getAttribute('data-confirm');
    if (message && !window.confirm(message)) {
        event.preventDefault();
    }
});
