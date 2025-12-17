document.addEventListener('DOMContentLoaded', function() {
    console.log('TravelEase loaded!');

    const flashMessages = document.querySelectorAll('.flash-message');
    flashMessages.forEach(function(msg) {
        setTimeout(function() {
            msg.style.display = 'none';
        }, 5000);
    });
});