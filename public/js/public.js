const menuButton = document.querySelector('.public-menu');
const publicNav = document.querySelector('.public-nav');

menuButton?.addEventListener('click', () => {
    const isOpen = publicNav.classList.toggle('show');
    menuButton.setAttribute('aria-expanded', String(isOpen));
});

document.querySelectorAll('form').forEach((form) => {
    const arrival = form.querySelector('[name="entrada"], [name="fecha_entrada"]');
    const departure = form.querySelector('[name="salida"], [name="fecha_salida"]');

    if (!arrival || !departure) return;

    const updateDepartureDate = () => {
        if (!arrival.value) return;

        const [year, month, day] = arrival.value.split('-').map(Number);
        const nextDay = new Date(Date.UTC(year, month - 1, day + 1));
        const minimum = [nextDay.getUTCFullYear(), String(nextDay.getUTCMonth() + 1).padStart(2, '0'), String(nextDay.getUTCDate()).padStart(2, '0')].join('-');

        departure.min = minimum;
        if (departure.value && departure.value < minimum) departure.value = '';
    };

    arrival.addEventListener('change', updateDepartureDate);
    updateDepartureDate();
});
