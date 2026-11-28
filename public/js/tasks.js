const list = document.querySelector('#task-list');
const status = document.querySelector('#order-status');
let dragged = null;
let saving = false;
let previousOrder = [];

// Read task rows in their current visual order.
function rows() {
    return [...list.querySelectorAll('.task')];
}

// Display consecutive numbers and disable moves beyond either end of the list.
function updatePriorities() {
    const taskRows = rows();
    taskRows.forEach((row, index) => {
        row.querySelector('.priority').textContent = `#${index + 1}`;
        row.querySelector('[data-move="up"]').disabled = saving || index === 0;
        row.querySelector('[data-move="down"]').disabled = saving || index === taskRows.length - 1;
        row.draggable = !saving;
    });
}

// Both dragging and the Move buttons use the same endpoint to save all task IDs.
async function saveOrder() {
    saving = true;
    updatePriorities();
    status.textContent = 'Saving priorities…';
    try {
        const response = await fetch(list.dataset.reorderUrl, {
            method: 'PATCH',
            headers: {
                'Content-Type': 'application/json',
                'Accept': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
            },
            body: JSON.stringify({ ids: rows().map(row => Number(row.dataset.id)) }),
        });
        if (!response.ok) throw new Error('Unable to save');
        status.textContent = 'Priority order saved.';
    } catch {
        // A failed request must not leave an unsaved order displayed as successful.
        previousOrder.forEach(row => list.append(row));
        status.textContent = 'Order could not be saved. Previous order restored. Refresh and try again.';
    } finally {
        saving = false;
        updatePriorities();
    }
}

if (list) {
    updatePriorities();
    list.addEventListener('dragstart', event => {
        const row = event.target.closest('.task');
        if (!row || saving || event.target.closest('input, button, summary')) {
            event.preventDefault();
            return;
        }
        previousOrder = rows();
        dragged = row;
        row.classList.add('dragging');
        event.dataTransfer.effectAllowed = 'move';
        event.dataTransfer.setData('text/plain', row.dataset.id);
    });
    list.addEventListener('dragover', event => {
        if (!dragged || saving) return;
        event.preventDefault();
        const target = event.target.closest('.task');
        if (!target || target === dragged) return;
        const middle = target.getBoundingClientRect().top + target.offsetHeight / 2;
        list.insertBefore(dragged, event.clientY < middle ? target : target.nextSibling);
    });
    list.addEventListener('drop', event => {
        if (!dragged) return;
        event.preventDefault();
        dragged.classList.remove('dragging');
        dragged = null;
        saveOrder();
    });
    list.addEventListener('dragend', () => {
        if (dragged) {
            // Dropping outside the list cancels the move.
            dragged.classList.remove('dragging');
            previousOrder.forEach(row => list.append(row));
            dragged = null;
            updatePriorities();
        }
    });
    list.addEventListener('click', event => {
        const button = event.target.closest('[data-move]');
        if (!button || saving) return;
        const row = button.closest('.task');
        const sibling = button.dataset.move === 'up' ? row.previousElementSibling : row.nextElementSibling;
        if (!sibling) return;
        previousOrder = rows();
        list.insertBefore(row, button.dataset.move === 'up' ? sibling : sibling.nextSibling);
        saveOrder();
    });
}

document.querySelectorAll('[data-delete]').forEach(form => {
    form.addEventListener('submit', event => {
        if (!window.confirm('Delete this task? This cannot be undone.')) event.preventDefault();
    });
});
