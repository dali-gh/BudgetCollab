export function openModal(id) {
    const modal = document.getElementById(id);

    if (modal) {
        modal.classList.remove('hidden');
        modal.classList.add('flex');
    }
}

export function closeModal(id) {
    const modal = document.getElementById(id);

    if (modal) {
        modal.classList.add('hidden');
        modal.classList.remove('flex');
    }
}
