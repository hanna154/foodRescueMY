// Dynamic Surplus Pricing Calculator for Merchant Add-Food Page
function updateDynamicDiscount() {
    const origInput = document.getElementById('original_price');
    const discInput = document.getElementById('discounted_price');
    const preview = document.getElementById('discount_preview');

    if (origInput && discInput && preview) {
        const orig = parseFloat(origInput.value) || 0;
        const disc = parseFloat(discInput.value) || 0;
        if (orig > 0 && disc > 0 && disc < orig) {
            const pct = Math.round(((orig - disc) / orig) * 100);
            preview.innerHTML = `<span class="badge-discount">Dynamic Markdown: ${pct}% OFF (Saves RM ${(orig - disc).toFixed(2)})</span>`;
        } else {
            preview.innerHTML = `<span style="color:#64748b;font-size:0.85rem;">Recommended markdown: 40% – 60% off original price</span>`;
        }
    }
}
