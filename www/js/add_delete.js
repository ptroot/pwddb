console.log("add_delete.js loaded");
document.addEventListener("DOMContentLoaded", function () {
	const button = document.getElementById("Selector");
	const dropdown = document.getElementById("myDropdown");
	const detailPanel = document.getElementById("detailPanel");

	// Toggle dropdown on button click
	button.addEventListener("click", function (e) {
		e.stopPropagation();
		dropdown.classList.toggle("show");
	});

	// Close dropdown if clicking outside
	window.addEventListener("click", function () {
		dropdown.classList.remove("show");
	});

	// Helpers
	//      For a POST method
	function post(url, data) {
		return fetch(url, {
			method: "POST",
			body: data
		}).then(r => r.text());
	}

	//	For a GET method
	function get(url, data) {
		return fetch(url, {
			method: "GET",
			body: data
		}).then(r => r.text());
	}

	//      For loading into the inner HTML panel
	function loadPanel(page) {
		const panel = document.getElementById("detailPanel");

		fetch("panel_loader.php?page=" + page)
			.then(r => r.text())
			.then(html => panel.innerHTML = html);
	}

	function reloadPanel() {
		const params = new URLSearchParams(window.location.search);
		const page  = params.get("panel") || "amc_box";

		loadPanel(page);
	}

	// Handle menu item clicks
	document.querySelectorAll("#myDropdown a").forEach(item => {
		item.addEventListener("click", function (e) {
			e.preventDefault();

			const page = this.getAttribute("data-page");

			fetch("panel_loader.php?page=" + page)
				.then(response => response.text())
				.then(data => {
					detailPanel.innerHTML = data;
				});

			dropdown.classList.remove("show");
		});
	});

	// Handle submit calls in forms
	document.addEventListener("submit", function(e) {
		console.log("Submit handler");
		const form = e.target.closest(".ajax-form");
		if (!form) return;
 
		e.preventDefault();
 
		fetch(form.action, {
			method: "POST",
			body: new FormData(form)
		})
		.then(res => res.text())
		.then(html => {
			document.getElementById("detailPanel").innerHTML = html;
		});
	});

	// Handle update/delete buttons in box table
	document.addEventListener("click", function(e) {
		console.log("click functions");
		// Update group
		const updateGroup = e.target.closest(".update-group");
		if (updateGroup) {
			console.log("updateGroup");
			e.preventDefault();
			const id = e.target.dataset.id;
			const input = document.querySelector(`input.group-name-input[data-id='${id}']`);
			const name = input.value;
			const input2 = document.querySelector(`input.group-note-input[data-id='${id}']`);
			const note = input2.value;

			if (!name.trim()) {
				alert("Name cannot be empty");
				return;
			}

			const formData = new FormData();
			formData.append("id", id);
			formData.append("name", name);
			formData.append("note", note);
			formData.append("action", "update");

			post("api/process_group.php", formData)
				.then(html => {
					document.getElementById("detailPanel").innerHTML = html;
				});
		}

		// Delete group
		const deleteGroup = e.target.closest(".delete-group");
		if (deleteGroup) {
			console.log("deleteGroup");
			e.preventDefault();
			const id = e.target.dataset.id;
			const input = document.querySelector(`input.group-name-input[data-id='${id}']`);
			const name = input.value;
			const input2 = document.querySelector(`input.group-note-input[data-id='${id}']`);
			const note = input2.value;

			if (!name.trim()) {
				alert("Name cannot be empty");
				return;
			}

			const formData = new FormData();
			formData.append("id", id);
			formData.append("name", name);
			formData.append("note", note);
			formData.append("action", "delete");

			post("api/process_group.php", formData)
			.then(html => {
				document.getElementById("detailPanel").innerHTML = html;
			});
		}

		const confirmGroup = e.target.closest(".confirm-group-delete");
		if (confirmGroup) {
			console.log("confirmGroup");
			e.preventDefault();
			const id = e.target.dataset.id;

			if (!id.trim()) {
				alert("Group not provided");
				return;
			}

			const formData = new FormData();
			formData.append("id", id);

			post("api/process_delete_group.php", formData)
			.then(html => {
				document.getElementById("detailPanel").innerHTML = html;
			});
		}
		
		// Add Account
		const addAccount= e.target.closest(".add-account");
		if (addAccount) {
			console.log("addAccount");
			e.preventDefault();

			const id = e.target.dataset.id;
			const agrp = document.querySelector(`.group-input[data-id='acct1']`);
			const Group = agrp ? agrp.value : null;
			const acct = document.querySelector(`input.aacct-input[data-id='acct1']`);
			const aAcct = acct ? acct.value : null;
			const aurl = document.querySelector(`input.aurl-input[data-id='acct1']`);
			const Url = aurl ? aurl.value : null;
			const anote = document.querySelector(`input.anote-input[data-id='acct1']`);
			const note = anote ? anote.value : null;
			const acctno = document.querySelector(`input.acctno-input[data-id='acct1']`);
			const acctnum = acctno ? acctno.value : null;
			const arteno = document.querySelector(`input.arteno-input[data-id='acct1']`);
			const routingnum = arteno ? arteno.value : null;

			if (!Group.trim()) {
				alert("Group cannot be empty");
				return;
			}

			if (!aAcct) {
				alert("Account cannot be empty");
				return;
			}

			const formData = new FormData();
			formData.append("Group", Group);
			formData.append("aAcct", aAcct);
			formData.append("Url", Url);
			formData.append("note", note);
			formData.append("acctnum", acctnum);
			formData.append("routingnum", routingnum);

			post("api/process_account.php", formData)
				.then(html => {
					document.getElementById("detailPanel").innerHTML = html;
				});
		}

		// Delete account
		const deleteAccount = e.target.closest(".delete-acct");
		if (deleteAccount) {
			console.log("deleteAccount");
			e.preventDefault();
			const id = e.target.dataset.id;

			if (!id.trim()) {
				alert("Account not provided");
				return;
			}

			if (!confirm ("Delete this Account? This includes all logins and passwords.")) return;		

			const formData = new FormData();
			formData.append("id", id);
			formData.append("action", "delete");

			post("api/deleteAcct.php", formData)
				.then(html => {
					document.getElementById("detailPanel").innerHTML = html;
				});
		}

		// Account Details
		const modifyAccount = e.target.closest(".modify-account");
		if (modifyAccount) {
			console.log("modifyAccount");
			e.preventDefault();
			const id = e.target.dataset.id;
			const input = document.querySelector(`input.group-name-input[data-id='${id}']`);

			// Load account details via AJAX
			fetch(`views/account_detail.php?id=${id}`)
			.then(response => response.text())
			.then(html => { detailPanel.innerHTML = html; })
			.catch(err => {
				detailPanel.innerHTML = '<p>Error loading account details.</p>';
				console.error(err);
			});
		}

		// Add Login 
		const addLogin = e.target.closest(".add-login");
		if (addLogin) {
			console.log("addLogin");
			e.preventDefault();
			const id = e.target.dataset.id;

			if (!id.trim()) {
				alert("No login identified");
				return;
			}

			const formData = new FormData();
			formData.append("id", id);

			post("views/add_login.php", formData)
				.then(html => {
					document.getElementById("detailPanel").innerHTML = html;
				});
		}

		// Process Login 
		const procLogin = e.target.closest(".proc-login");
		if (procLogin) {
			console.log("procLogin");
			e.preventDefault();
			const id = e.target.dataset.id;
			const acct = document.querySelector(`.group-input[data-id='login1']`);
			const Account = acct ? acct.value : null;
			const ilogin = document.querySelector(`input.login-input[data-id='login1']`);
			const login = ilogin ? ilogin.value : null;
			const ipwd = document.querySelector(`input.pwd-input[data-id='login1']`);
			const pwd = ipwd ? ipwd.value : null;
			const iconfirm = document.querySelector(`input.conf-input[data-id='login1']`);
			const confirm = iconfirm ? iconfirm.value : null;
			const ihint = document.querySelector(`input.hint-input[data-id='login1']`);
			const hint = ihint ? ihint.value : null;

			if (!id.trim()) {
				alert("No login identified");
				return;
			}

			const formData = new FormData();
			formData.append("id", id);
			formData.append ("Account", Account);
			formData.append ("login", login);
			formData.append ("pwd", pwd);
			formData.append ("confirm", confirm);
			formData.append ("hint", hint);

			post("api/process_login.php", formData)
				.then(html => {
					document.getElementById("detailPanel").innerHTML = html;
				});
		}

		// Delete Login 
		const deleteLogin = e.target.closest(".delete-login");
		if (deleteLogin) {
			console.log("deleteLogin");
			e.preventDefault();
			const id = e.target.dataset.id;

			if (!id.trim()) {
				alert("No login identified");
				return;
			}

			const formData = new FormData();
			formData.append("id", id);

			if (!confirm("Delete this Login? This includes all passwords.")) return;		

			post("api/deleteLogin.php", formData)
				.then(html => {
					document.getElementById("detailPanel").innerHTML = html;
				});
		}

		// Add Password
		const newPasswd = e.target.closest(".new-passwd");
		if (newPasswd) {
			console.log("newPasswd");
			e.preventDefault();
			const id = e.target.dataset.id;

			if (!id.trim()) {
				alert("No login identified");
				return;
			}

			const formData = new FormData();
			formData.append("id", id);

			post("views/new_passwd.php", formData)
				.then(html => {
					document.getElementById("detailPanel").innerHTML = html;
				});
		}
		const addPasswd = e.target.closest(".add-passwd");
		if (addPasswd) {
			console.log("addPasswd");
			e.preventDefault();
			const id = e.target.dataset.id;

			if (!id.trim()) {
				alert("No login identified");
				return;
			}

			const formData = new FormData();
			formData.append("id", id);

			post("views/new_passwd.php", formData)
				.then(html => {
					document.getElementById("detailPanel").innerHTML = html;
				});
		}
	});
});

