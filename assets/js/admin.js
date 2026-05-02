document.addEventListener('DOMContentLoaded', () => {
    const addBudgetRowButton = document.getElementById('addBudgetRow');
    const budgetTable = document.querySelector('#budgetTable tbody');
    const budgetTemplate = document.getElementById('budgetRowTemplate');

    if (addBudgetRowButton && budgetTable && budgetTemplate) {
        addBudgetRowButton.addEventListener('click', () => {
            const clone = budgetTemplate.content.cloneNode(true);
            const sortInput = clone.querySelector('input[name="budget_sort[]"]');
            if (sortInput) {
                sortInput.value = String(budgetTable.querySelectorAll('tr').length + 1);
            }
            budgetTable.appendChild(clone);
        });

        budgetTable.addEventListener('click', (event) => {
            const target = event.target;
            if (target instanceof HTMLElement && target.classList.contains('remove-row')) {
                const row = target.closest('tr');
                if (row) {
                    row.remove();
                }
            }
        });
    }
});
