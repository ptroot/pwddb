console.log ("account-tree.js");
// -------------------- Collapsible Tree --------------------
document.addEventListener("DOMContentLoaded", function() {

	// group selector
	document.querySelectorAll('.group').forEach(group => {
		group.addEventListener('click', function() {
			this.closest('li').classList.toggle('collapsed');
		});
	});

	// Expand / Collapse All
	const toggleButton = document.getElementById('toggleButton');
	toggleButton.addEventListener('click', () => {
		const collapsedItems = document.querySelectorAll('li.collapsed');
		if (collapsedItems.length > 0) {
			document.querySelectorAll('li.collapsed').forEach(li => li.classList.remove('collapsed'));
			toggleButton.textContent = 'Collapse All';
		} else {
			document.querySelectorAll('ul > li').forEach(li => li.classList.add('collapsed'));
			toggleButton.textContent = 'Expand All';
		}
	});

	// -------------------- Load Account Details --------------------
	function loadAccountDetails(acctId) {
		const detailPanel = document.getElementById('detailPanel');
		console.log("load Account Details");
		// Highlight selected account in tree
		document.querySelectorAll('.tree-acct-link').forEach(link => {
			if (link.dataset.id === acctId) {
				link.classList.add('selected-acct');

				// Expand parent group so it is visible
				let parentLi = link.closest('li').parentElement.closest('li');
				if (parentLi && parentLi.classList.contains('collapsed')) {
					parentLi.classList.remove('collapsed');
				}
			} else {
				link.classList.remove('selected-acct');
			}
		});

		// Load account details via AJAX
		fetch(`views/account_detail.php?id=${acctId}`)
		.then(response => response.text())
		.then(html => {
			detailPanel.innerHTML = html;
		})
		.catch(err => {
			detailPanel.innerHTML = '<p>Error loading account details.</p>';
			console.error(err);
		});
	}

	// -------------------- Tree Account Click --------------------
	document.querySelectorAll('.tree-acct-link').forEach(link => {
		link.addEventListener('click', function(e) {
			e.preventDefault();
			const acctId = this.dataset.id;
			loadAccountDetails(acctId);
		});
	});

	// -------------------- Live Search --------------------
	const searchInput = document.getElementById('searchInput');
	const detailPanelDiv= document.getElementById('detailPanel');
	let searchTimeout = null;

	searchInput.addEventListener('input', function() {
		const query = this.value.trim();
		clearTimeout(searchTimeout);

		if (query === '') {
			detailPanelDiv.innerHTML = '<p>Select an account from the tree or search above.</p>';
			return;
		}

		searchTimeout = setTimeout(() => {
			fetch(`search_accounts.php?q=${encodeURIComponent(query)}`)
			.then(res => res.json())
			.then(data => {
				if (data.length === 0) {
						detailPanelDiv.innerHTML = `<p>No accounts found for "<strong>${query}</strong>".</p>`;
						return;
				}

				// Build clickable search results
				const listItems = data.map(acct => {
					return `<br><a href="#" class="acct-link" data-id="${acct.id}">${acct.name}</a>`;
				}).join('');

				detailPanelDiv.innerHTML = listItems;

				// Attach click listeners
				detailPanelDiv.querySelectorAll('.acct-link').forEach(link => {
					link.addEventListener('click', function(e) {
						e.preventDefault();
						const acctId = this.dataset.id;
						loadAccountDetails(acctId);
					});
				});
			})
			.catch(err => {
				detailPanelDiv.innerHTML = '<p>Error fetching results.</p>';
				console.error(err);
			});
		}, 300); // debounce
	});

	// -------------------- Load initial account if ?acct_id=... --------------------
	const params = new URLSearchParams(window.location.search);
	const acctId = params.get('acct_id');
	if (acctId) {
		loadAccountDetails(acctId);
	}

});

document.addEventListener("click", function(e) {
    if (e.target.classList.contains("hint")) {
        const password = e.target.dataset.password;

        navigator.clipboard.writeText(password).then(function() {
            e.target.style.color = "green";
            e.target.innerText = "Copied!";
            
            setTimeout(() => {
                e.target.style.color = "blue";
            }, 1000);
        }).catch(function(err) {
            alert("Clipboard failed: " + err);
        });
    }
});

