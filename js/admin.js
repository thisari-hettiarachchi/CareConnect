document.addEventListener("DOMContentLoaded", () => {
    const profile = document.querySelector('.profile-detail');
    const searchform = document.querySelector('.search-form'); 
    const navbar = document.querySelector('.navbar'); 

    document.querySelector('#user-btn').onclick = () => {
        if (profile) {
            profile.classList.toggle('active');
        }
        if (searchform) {
            searchform.classList.remove('active');
        }
        if (navbar) {
            navbar.classList.remove('active');
        }
    };
});
