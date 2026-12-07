const usersPage = document.querySelector('[data-users-page]');

if (usersPage) {
    const editDialog = usersPage.querySelector('#user-edit-dialog');
    const editForm = editDialog.querySelector('[data-users-edit-form]');
    const statusDialog = usersPage.querySelector('#user-status-dialog');
    const statusForm = statusDialog.querySelector('[data-users-status-form]');
    const statusTitle = statusDialog.querySelector('#user-status-title');
    const statusDescription = statusDialog.querySelector('#user-status-description');
    const statusSubmit = statusForm.querySelector('[type="submit"]');
    const editButtons = Array.from(usersPage.querySelectorAll('[data-users-edit]'));
    const editName = editForm.elements.namedItem('name');
    const pendingEditKey = `bakery-user-edit:${usersPage.dataset.usersOperator}`;

    function openEdit(button, restore = false) {
        const { userAction, userId, userName, userEmail, userRole } = button.dataset;

        if (!restore) {
            editName.value = userName;
            editForm.elements.namedItem('email').value = userEmail;
            editForm.elements.namedItem('role').value = userRole;
            editForm.querySelectorAll('[data-users-field-error]').forEach((error) => { error.hidden = true; });
            editForm.querySelectorAll('[aria-invalid]').forEach((field) => {
                field.removeAttribute('aria-invalid');
                field.removeAttribute('aria-describedby');
            });
        }

        editForm.elements.namedItem('password').value = '';
        editForm.action = userAction;
        editForm.dataset.userId = userId;
        editForm.querySelector('[type="submit"]').disabled = false;
        editDialog.querySelector('[data-users-edit-name]').textContent = userName;

        editDialog.showModal();
        (editForm.querySelector('[aria-invalid="true"]') ?? editName).focus();
    }

    editButtons.forEach((button) => button.addEventListener('click', () => openEdit(button)));

    usersPage.querySelectorAll('[data-users-status]').forEach((button) => {
        button.addEventListener('click', () => {
            const { userAction, userActive, userName } = button.dataset;
            const isActive = userActive === 'true';
            const action = isActive ? 'Desativar' : 'Ativar';

            statusForm.action = userAction;
            statusTitle.textContent = action + ' usuário?';
            statusDescription.textContent = isActive
                ? `Novos logins de ${userName} serão bloqueados.`
                : `${userName} poderá entrar na conta novamente.`;
            statusSubmit.textContent = action + ' usuário';
            statusSubmit.disabled = false;
            statusDialog.showModal();
        });
    });

    statusForm.addEventListener('submit', (event) => {
        if (statusSubmit.disabled) {
            event.preventDefault();
            return;
        }

        statusSubmit.disabled = true;
    });

    editForm.addEventListener('submit', () => {
        try {
            sessionStorage.setItem(pendingEditKey, editForm.dataset.userId);
        } catch {
            // The page still shows validation errors when storage is unavailable.
        }
    });

    let previousEdit = null;
    try {
        previousEdit = sessionStorage.getItem(pendingEditKey);
        sessionStorage.removeItem(pendingEditKey);
    } catch {
        // Reopening the dialog is optional when storage is unavailable.
    }

    if (usersPage.dataset.usersHasErrors === 'true' && previousEdit) {
        const button = editButtons.find((candidate) => candidate.dataset.userId === previousEdit);
        if (button) openEdit(button, true);
    }
}
