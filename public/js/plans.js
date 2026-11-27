
const searchInput = document.getElementById('planSearch');
const plansContainer = document.getElementById('plansContainer');
const searchMessage = document.getElementById('searchMessage');

if (searchInput && plansContainer && searchMessage) {

    searchInput.addEventListener('input', function () {

        const searchValue = searchInput.value.trim();

        fetch('/CarWashSubscription/api/search.php?q=' + encodeURIComponent(searchValue))
            .then(response => {
                if (!response.ok) {
                    throw new Error('Server error');
                }
                return response.json();
            })
            .then(result => {

                if (!result.success) {
                    throw new Error('Search failed');
                }

                plansContainer.replaceChildren();

                if (result.data.length === 0) {
                    searchMessage.textContent = 'No matching plans found.';
                    return;
                }

                searchMessage.textContent = '';

                result.data.forEach(plan => {

                    const card = document.createElement('div');
                    card.className = 'message';

                    const heading = document.createElement('h3');
                    heading.textContent = plan.name;

                    const price = document.createElement('p');
                    price.textContent =
                        'Price: ' + Number(plan.price).toLocaleString() + ' RWF';

                    const washes = document.createElement('p');
                    washes.textContent =
                        'Washes per month: ' + plan.washes_per_month;

                    const linkParagraph = document.createElement('p');
                    const link = document.createElement('a');

                    link.href = 'subscribe.php?plan_id=' +
                        encodeURIComponent(plan.plan_id);

                    link.textContent = 'Choose This Plan';

                    linkParagraph.appendChild(link);

                    card.appendChild(heading);
                    card.appendChild(price);
                    card.appendChild(washes);
                    card.appendChild(linkParagraph);

                    plansContainer.appendChild(card);
                });
            })
            .catch(error => {
                plansContainer.replaceChildren();
                searchMessage.textContent =
                    'Unable to search plans. Please try again.';
            });
    });
}
