console.log("Dashboard loaded");

// contoh kecil interaksi
document.addEventListener("DOMContentLoaded", function() {
    console.log("Siap digunakan");
    
    // Disable scroll untuk input number
    const numberInputs = document.querySelectorAll('input[type="number"]');
    numberInputs.forEach(input => {
        input.addEventListener('wheel', function(e) {
            e.preventDefault();
        }, { passive: false });
    });
});