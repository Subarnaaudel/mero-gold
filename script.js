// Login Modal
document.addEventListener('DOMContentLoaded', function() {
    const loginBtn = document.getElementById('loginBtn');
    const loginModal = document.getElementById('loginModal');
    const closeBtn = document.querySelector('.close');
    
    if (loginBtn && loginModal) {
        loginBtn.addEventListener('click', function() {
            loginModal.style.display = 'block';
        });
        
        if (closeBtn) {
            closeBtn.addEventListener('click', function() {
                loginModal.style.display = 'none';
            });
        }
        
        window.addEventListener('click', function(event) {
            if (event.target === loginModal) {
                loginModal.style.display = 'none';
            }
        });
    }
});

// Confirm logout
function confirmLogout() {
    if (confirm('Are you sure you want to logout?')) {
        window.location.href = 'logout.php';
    }
}
// Simple free API - No API key required
async function fetchLiveRates() {
    const container = document.getElementById('goldRatesContainer');
    
    try {
        // Nepal Gold Rate from free API
        const response = await fetch('https://api.exchangerate.host/latest?base=XAU&symbols=NPR');
        const data = await response.json();
        
        if (data.rates && data.rates.NPR) {
            // Convert per troy ounce to per gram
            const goldRate = data.rates.NPR / 31.1035;
            
            const rates = {
                '24K': Math.round(goldRate),
                '22K': Math.round(goldRate * 0.9167),
                '18K': Math.round(goldRate * 0.75)
            };
            
            displayGoldRates(rates);
            document.getElementById('dataSource').innerHTML = 'ExchangeRate.host';
        }
    } catch (error) {
        // Fallback to Nepal standard rates
        const nepalRates = {
            '24K': 8950,
            '22K': 8200,
            '18K': 6720
        };
        displayGoldRates(nepalRates);
        document.getElementById('dataSource').innerHTML = 'Nepal Standard (FENGOSA)';
    }
    
    document.getElementById('lastUpdate').innerHTML = new Date().toLocaleTimeString();
}