const slides = document.querySelectorAll('.ppdb-left .slide');
let index = 0;

document.getElementById('ppdbLeft').addEventListener('click', () => {
    slides[index].classList.remove('aktif');

    index = (index + 1) % slides.length;

    slides[index].classList.add('aktif');
});
