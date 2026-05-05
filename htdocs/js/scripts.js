/*!
 * Start Bootstrap - SB Admin v7.0.7
 * Licensed under MIT
 */

document.addEventListener('DOMContentLoaded', function() {

    const btn = document.getElementById('sidebarToggle');
    
    function isMobile() {
        return window.innerWidth <= 768;
    }
    
    if (isMobile()) {
        document.body.classList.add('sb-sidenav-toggled');
    }
    
    if (btn) {
        btn.addEventListener('click', function(e) {
            e.preventDefault();
            document.body.classList.toggle('sb-sidenav-toggled');
        });
    }
    
    window.addEventListener('resize', function() {
        if (isMobile()) {
            document.body.classList.add('sb-sidenav-toggled');
        } else {
            document.body.classList.remove('sb-sidenav-toggled');
        }
    });
    
});