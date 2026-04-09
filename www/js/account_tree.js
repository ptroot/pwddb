console.log ("account-tree.js loaded");

let currentAcctId = null;

	// -------------------- Load Account Details --------------------
	function loadAccountDetails(acctId) {
		const detailPanel = document.getElementById('detailPanel');
		console.log("load Account Details");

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

// -------------------- Collapsible Tree --------------------
document.addEventListener("DOMContentLoaded", function() {
	const toggleButton = document.getElementById("toggleButton");

	let expanded = false;

	if (toggleButton) {
		toggleButton.addEventListener("click", function() {
			expanded = !expanded;

			const groups = document.querySelectorAll("#treePanel li");

			groups.forEach(group => {
				group.classList.toggle("open", expanded);
				group.classList.toggle("collapsed", !expanded);
			});

			toggleButton.textContent = expanded ? "Collapse All" : "Expand All";
		});
	}

	// -------------------- Live Search --------------------
	const searchInput = document.getElementById('searchInput');
	const detailPanelDiv= document.getElementById('detailPanel');
	let searchTimeout = null;

	if (searchInput) {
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
						const a = document.createElement("a");
						a.textContent = acct.name;
						return `<br><a href="#" class="acct-link" data-id="${acct.id}">${a}</a>`;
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
			});
		}, 300); // debounce
	}

	// -------------------- Load initial account if ?acct_id=... --------------------
	const params = new URLSearchParams(window.location.search);
	const acctId = params.get('acct_id');
	if (acctId) {
		loadAccountDetails(acctId);
	}
});

// -------------------- Tree Account Click --------------------
document.addEventListener('click', function(e) {
	const link = e.target.closest('.tree-acct-link');
	if (!link) return;

	e.preventDefault();
	const acctId = link.dataset.id;
	loadAccountDetails(link.dataset.id);
});

document.addEventListener("click", function(e) {
	const groupLabel = e.target.closest(".group");
	if (!groupLabel) return;

	const li = groupLabel.closest("li");
	if (!li) return;

	li.classList.toggle("open");
	li.classList.toggle("collapsed");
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

