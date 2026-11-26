const modal = document.getElementById('optModal');
const optForm = document.getElementById('optForm');
const saveBtn = document.getElementById('agreeBtn');
const closeBtn = document.getElementById('closeBtn');
const openButtons = document.querySelectorAll('.open-btn');

const STORAGE_KEY = 'STORAGE_KEY';

const sanitize = (text) => {
    if (typeof text !== 'string') return '';
    return text.replace(/<[^>]*>?/gm, '').trim();
};

const loadData = () => {
    const rawData = localStorage.getItem(STORAGE_KEY);
    if (!rawData) return;

    try {
        const data = JSON.parse(rawData);

        Object.keys(data).forEach((key) => {
            const field = optForm.elements[key];
            if (field) field.value = data[key];
        });
    } catch (e) {
        console.error('Ошибка парсинга данных из localStorage', e);
    }
};

openButtons.forEach((button) => {
    button.addEventListener('click', () => {
        optForm.reset();
        loadData();
        modal.showModal();
    });
});

closeBtn.addEventListener('click', () => {
    modal.close();
});

modal.addEventListener('click', (e) => {
    if (e.target === modal) {
        modal.close();
    }
});

optForm.addEventListener('submit', (e) => {
    e.preventDefault();

    const formData = new FormData(optForm);
    const cleanedData = {};

    formData.forEach((value, key) => {
        cleanedData[key] = sanitize(value);
    });

    localStorage.setItem(STORAGE_KEY, JSON.stringify(cleanedData));

    console.log('Данные успешно отфильтрованы и сохранены:', cleanedData);

    optForm.reset();
    modal.close();
});

const slides = document.querySelectorAll('.slide');
const dots = document.querySelectorAll('.dot');
const prevBtn = document.querySelector('.prev-btn');
const nextBtn = document.querySelector('.next-btn');
let currentSlide = 0;

function showSlide(index) {
    slides.forEach(s => s.classList.remove('active'));
    dots.forEach(d => d.classList.remove('active'));
    slides[index].classList.add('active');
    dots[index].classList.add('active');
}

nextBtn.addEventListener('click', () => {
    currentSlide = (currentSlide + 1) % slides.length;
    showSlide(currentSlide);
});

prevBtn.addEventListener('click', () => {
    currentSlide = (currentSlide - 1 + slides.length) % slides.length;
    showSlide(currentSlide);
});

dots.forEach((dot, index) => {
    dot.addEventListener('click', () => {
        currentSlide = index;
        showSlide(currentSlide);
    });
});
