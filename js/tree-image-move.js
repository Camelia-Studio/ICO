function moveSelected() {
    const checkboxes = document.querySelectorAll('.image-checkbox:checked');
    if (checkboxes.length === 0) return;

    const container = document.getElementById('selected-images-container');
    container.innerHTML = '';

    checkboxes.forEach(checkbox => {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = 'images[]';
        input.value = checkbox.value;
        container.appendChild(input);
    });

    document.getElementById('moveFolderModal').showModal();
}
