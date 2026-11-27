
const searchInput = document.getElementById('customerSearch');
const tableBody = document.getElementById('customerTableBody');
const searchMessage = document.getElementById('searchMessage');
const clearButton = document.getElementById('clearSearch');
const customerPage = document.getElementById('customerPage');

if (searchInput && tableBody && searchMessage && customerPage) {

    const csrfToken = customerPage.dataset.csrfToken;

    function createHidden(name, value) {
        const input = document.createElement('input');
        input.type = 'hidden';
        input.name = name;
        input.value = value;
        return input;
    }

    function displayCustomers(customers) {

        tableBody.replaceChildren();

        if (customers.length === 0) {
            const row = document.createElement('tr');
            const cell = document.createElement('td');

            cell.colSpan = 5;
            cell.textContent = 'No customers found.';

            row.appendChild(cell);
            tableBody.appendChild(row);
            return;
        }

        customers.forEach(customer => {

            const row = document.createElement('tr');

            const idCell = document.createElement('td');
            const usernameCell = document.createElement('td');
            const emailCell = document.createElement('td');
            const dateCell = document.createElement('td');
            const actionsCell = document.createElement('td');

            idCell.textContent = customer.user_id;

            // Username input
            const usernameInput = document.createElement('input');
            usernameInput.type = 'text';
            usernameInput.name = 'username';
            usernameInput.value = customer.username;
            usernameInput.required = true;
            usernameInput.setAttribute(
                'form', 'update-user-' + customer.user_id
            );

            usernameCell.appendChild(usernameInput);

            // Email input
            const emailInput = document.createElement('input');
            emailInput.type = 'email';
            emailInput.name = 'email';
            emailInput.value = customer.email;
            emailInput.required = true;
            emailInput.setAttribute(
                'form', 'update-user-' + customer.user_id
            );

            emailCell.appendChild(emailInput);

            dateCell.textContent = customer.created_at;

            // Update form
            const updateForm = document.createElement('form');
            updateForm.method = 'POST';
            updateForm.id = 'update-user-' + customer.user_id;

            updateForm.appendChild(createHidden('csrf_token', csrfToken));
            updateForm.appendChild(createHidden('user_id', customer.user_id));
            updateForm.appendChild(createHidden('action', 'update'));

            const saveButton = document.createElement('button');
            saveButton.type = 'submit';
            saveButton.className = 'update-btn';
            saveButton.textContent = 'Save';

            updateForm.appendChild(saveButton);
            actionsCell.appendChild(updateForm);

            // Delete form
            const deleteForm = document.createElement('form');
            deleteForm.method = 'POST';

            deleteForm.appendChild(createHidden('csrf_token', csrfToken));
            deleteForm.appendChild(createHidden('user_id', customer.user_id));
            deleteForm.appendChild(createHidden('action', 'delete'));

            deleteForm.addEventListener('submit', function(event) {
                if (!confirm(
                    'Delete this customer and their related records?'
                )) {
                    event.preventDefault();
                }
            });

            const deleteButton = document.createElement('button');
            deleteButton.type = 'submit';
            deleteButton.className = 'delete-btn';
            deleteButton.textContent = 'Delete';

            deleteForm.appendChild(deleteButton);
            actionsCell.appendChild(deleteForm);

            row.appendChild(idCell);
            row.appendChild(usernameCell);
            row.appendChild(emailCell);
            row.appendChild(dateCell);
            row.appendChild(actionsCell);

            tableBody.appendChild(row);
        });
    }

    async function searchCustomers() {

        const query = searchInput.value.trim();

        searchMessage.textContent = 'Searching...';

        try {
            const response = await fetch(
                '/CarWashSubscription/api/search.php?type=customers&q='
                + encodeURIComponent(query)
            );

            const result = await response.json();

            if (!response.ok || !result.success) {
                throw new Error('Search failed');
            }

            displayCustomers(result.data);

            searchMessage.textContent =
                result.data.length + ' customer(s) found.';

        } catch (error) {

            searchMessage.textContent =
                'Unable to search customers. Please try again.';
        }
    }

    searchInput.addEventListener('input', searchCustomers);

    clearButton.addEventListener('click', function() {
        searchInput.value = '';
        searchCustomers();
    });
}
