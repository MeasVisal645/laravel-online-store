// AJAX add-to-cart: posts the form with fetch(), expects JSON, updates the cart badge (no page reload).
document.addEventListener('submit', async (event) => {
    const form = event.target.closest('.js-add-to-cart');
    if (!form) return;

    event.preventDefault();
    const button = form.querySelector('button');
    button.disabled = true;

    try {
        const response = await fetch(form.action, {
            method: 'POST',
            headers: {
                'Accept': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: new FormData(form),
        });
        const data = await response.json();

        if (typeof data.count === 'number') {
            document.getElementById('cart-count').textContent = data.count;
        }
        flash(data.message || 'Something went wrong.', response.ok);
    } catch (error) {
        flash('Network error. Please try again.', false);
    } finally {
        button.disabled = false;
    }
});

function flash(message, ok) {
    const box = document.createElement('div');
    box.className = 'alert alert-' + (ok ? 'success' : 'danger') + ' shadow-sm mb-2';
    box.textContent = message; // textContent => no HTML injection
    document.getElementById('flash').appendChild(box);
    setTimeout(() => box.remove(), 2500);
}
