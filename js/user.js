document.addEventListener("DOMContentLoaded", function () {

    // --------- User Button Toggle ----------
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

    // --------- Marquee ----------
    const marqueeTrack = document.getElementById('marquee');
    if (marqueeTrack) {
        marqueeTrack.innerHTML += marqueeTrack.innerHTML;

        document.querySelectorAll('.marquee-item').forEach(item => {
            item.addEventListener('mouseenter', () => {
                marqueeTrack.style.animationPlayState = 'paused';
            });
            item.addEventListener('mouseleave', () => {
                marqueeTrack.style.animationPlayState = 'running';
            });
        });
    }

    // --------- Testimonial Slider ----------
    const slideRow = document.getElementById("slide");
    const indicators = document.querySelectorAll(".indicator .btn1");
    const test_slides = document.querySelectorAll(".slide-col");
    let testimonialIndex = 0;

    if (slideRow && test_slides.length > 0) {
        function showTestimonialSlide(index) {
            const slideWidth = test_slides[0].offsetWidth;
            slideRow.style.transform = `translateX(-${index * slideWidth}px)`;

            indicators.forEach((btn, i) => {
                btn.classList.toggle("active", i === index);
            });
        }

        function nextTestimonial() {
            testimonialIndex = (testimonialIndex + 1) % indicators.length;
            showTestimonialSlide(testimonialIndex);
        }

        let testimonialInterval = setInterval(nextTestimonial, 4000);

        indicators.forEach((btn, i) => {
            btn.addEventListener("click", () => {
                testimonialIndex = i;
                showTestimonialSlide(i);
                clearInterval(testimonialInterval);
                testimonialInterval = setInterval(nextTestimonial, 4000);
            });
        });

        showTestimonialSlide(testimonialIndex);
    }

});



function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-image').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
}


// --------- Feedback Popup ----------
const popup = document.getElementById('popupForm');
const openFormBtn = document.getElementById('openForm');
const closeFormBtn = document.getElementById('closeForm');
if (openFormBtn && popup) {
    openFormBtn.onclick = () => { popup.style.display = 'flex'; };
}
if (closeFormBtn && popup) {
    closeFormBtn.onclick = () => { popup.style.display = 'none'; };
}
window.addEventListener('click', function(e) {
    if (popup && e.target == popup) popup.style.display = 'none';
});






