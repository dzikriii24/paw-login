// Animasi untuk card saat halaman dimuat
document.addEventListener('DOMContentLoaded', function() {
    // Animasi untuk card
    const cards = document.querySelectorAll('.card, .crypto-card');
    cards.forEach((card, index) => {
        card.style.opacity = '0';
        card.style.transform = 'translateY(20px)';
        
        setTimeout(() => {
            card.style.transition = 'opacity 0.5s ease, transform 0.5s ease';
            card.style.opacity = '1';
            card.style.transform = 'translateY(0)';
        }, index * 100);
    });
    
    // Validasi form
    const forms = document.querySelectorAll('form');
    forms.forEach(form => {
        form.addEventListener('submit', function(e) {
            const inputs = this.querySelectorAll('input[required]');
            let valid = true;
            
            inputs.forEach(input => {
                if (!input.value.trim()) {
                    valid = false;
                    input.style.borderColor = 'red';
                } else {
                    input.style.borderColor = '';
                }
            });
            
            if (!valid) {
                e.preventDefault();
                alert('Harap isi semua field yang wajib diisi!');
            }
        });
    });
    
    // Simulasi data crypto (dalam implementasi nyata, ini akan diambil dari API)
    if (document.querySelector('.crypto-card')) {
        updateCryptoPrices();
    }
});

// Fungsi untuk memperbarui harga crypto (simulasi)
function updateCryptoPrices() {
    const cryptoCards = document.querySelectorAll('.crypto-card');
    
    cryptoCards.forEach(card => {
        const priceElement = card.querySelector('.crypto-price');
        const changeElement = card.querySelector('.crypto-change');
        
        if (priceElement && changeElement) {
            // Simulasi perubahan harga
            const currentPrice = parseFloat(priceElement.textContent.replace('$', '').replace(',', ''));
            const changePercent = (Math.random() * 10 - 5).toFixed(2); // -5% sampai +5%
            const newPrice = currentPrice * (1 + changePercent / 100);
            
            // Update tampilan
            priceElement.textContent = '$' + newPrice.toLocaleString(undefined, {
                minimumFractionDigits: 2,
                maximumFractionDigits: 2
            });
            
            changeElement.textContent = (changePercent > 0 ? '+' : '') + changePercent + '%';
            changeElement.className = 'crypto-change ' + (changePercent >= 0 ? 'positive' : 'negative');
        }
    });
    
    // Update setiap 10 detik
    setTimeout(updateCryptoPrices, 10000);
}