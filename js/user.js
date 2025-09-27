document.addEventListener("DOMContentLoaded", function () {

    let userBtn = document.getElementById("user-btn");
    let profileDetail = document.getElementById("profile-detail");

    if (userBtn && profileDetail) {
        userBtn.addEventListener("click", function () {
            profileDetail.classList.toggle("active");
        });

        document.addEventListener("click", function (event) {
            if (!userBtn.contains(event.target) && !profileDetail.contains(event.target)) {
                profileDetail.classList.remove("active");
            }
        });
    }

    const marqueeTrack = document.getElementById('marquee');
    
    marqueeTrack.innerHTML += marqueeTrack.innerHTML;

    let isPaused = false;

    document.querySelectorAll('.marquee-item').forEach(item => {
        item.addEventListener('mouseenter', () => {
            isPaused = true;
            marqueeTrack.style.animationPlayState = 'paused';
        });
        item.addEventListener('mouseleave', () => {
            isPaused = false;
            marqueeTrack.style.animationPlayState = 'running';
        });
    });
});

