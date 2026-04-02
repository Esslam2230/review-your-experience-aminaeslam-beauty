console.log('het is js')
    function togglePopup() {
    document.getElementById('profilePopup').classList.toggle('active');
}

    window.onclick = function(event) {
    const popup = document.getElementById('profilePopup');
    if (!event.target.closest('.profile-icon') && !event.target.closest('.popup')) {
    popup.classList.remove('active');
}
}
