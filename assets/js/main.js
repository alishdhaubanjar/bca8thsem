document.addEventListener('DOMContentLoaded', function(){
	console.log('LibraryMS assets loaded');

	var searchInputs = document.querySelectorAll('.search input');
	searchInputs.forEach(function(input){
		input.addEventListener('input', function(e){
			var q = e.target.value.trim().toLowerCase();
			var containerSelector = e.target.dataset.target;
			if (!containerSelector) return;
			var items = document.querySelectorAll(containerSelector + ' .book-card, ' + containerSelector + ' tr');
			items.forEach(function(it){
				var text = it.innerText.toLowerCase();
				it.style.display = q === '' || text.indexOf(q) !== -1 ? '' : 'none';
			});
		});
	});

	// Sidebar toggle for mobile and collapsed state
	var navToggle = document.getElementById('nav-toggle');
	var sidebar = document.querySelector('.sidebar');
	// support internal collapse buttons too
	var collapseBtns = document.querySelectorAll('.sidebar-collapse');
	function toggleSidebar(e){
		e && e.stopPropagation();
		if (!sidebar) return;
		if (window.innerWidth <= 900) {
			sidebar.classList.toggle('hidden');
		} else {
			sidebar.classList.toggle('collapsed');
		}
		try { localStorage.setItem('sidebar-collapsed', sidebar.classList.contains('collapsed')); } catch(e){}
	}
	// backdrop element for mobile overlay
	var backdrop = document.querySelector('.sidebar-backdrop');
	if (!backdrop) {
		backdrop = document.createElement('div');
		backdrop.className = 'sidebar-backdrop';
		document.body.appendChild(backdrop);
	}

	if (navToggle && sidebar) {
		navToggle.addEventListener('click', toggleSidebar);
		collapseBtns.forEach(function(b){ b.addEventListener('click', toggleSidebar); });
		try{
			var saved = localStorage.getItem('sidebar-collapsed');
			if (saved === 'true') sidebar.classList.add('collapsed');
		}catch(e){}
		document.addEventListener('click', function(e){
			if (window.innerWidth <= 900 && sidebar && !sidebar.classList.contains('hidden')) {
				var inside = sidebar.contains(e.target) || (navToggle && navToggle.contains(e.target));
				if (!inside) toggleSidebar();
			}
		});

		// when toggling, show/hide backdrop and lock body scroll on mobile
		var origBodyOverflow = document.body.style.overflow || '';
		function showMobile(){
			backdrop.classList.add('show');
			sidebar.classList.remove('hidden');
			document.body.style.overflow = 'hidden';
		}
		function hideMobile(){
			backdrop.classList.remove('show');
			sidebar.classList.add('hidden');
			document.body.style.overflow = origBodyOverflow;
		}

		// enhance toggleSidebar to control backdrop when on mobile
		var _toggleSidebar = toggleSidebar;
		toggleSidebar = function(e){
			_toggleSidebar(e);
			if (window.innerWidth <= 900) {
				// mobile: if sidebar visible, show backdrop; otherwise hide
				var visible = !sidebar.classList.contains('hidden');
				if (visible) showMobile(); else hideMobile();
			}
			// update aria-expanded for accessibility
			try{ sidebar.setAttribute('aria-expanded', sidebar.classList.contains('collapsed') ? 'false' : 'true'); }catch(e){}
		};

		// clicking on backdrop closes
		backdrop.addEventListener('click', function(){ if (window.innerWidth <= 900) toggleSidebar(); });

		// ESC to close when open on mobile
		document.addEventListener('keydown', function(e){ if (e.key === 'Escape') { if (window.innerWidth <= 900 && backdrop.classList.contains('show')) toggleSidebar(); }});
	}

	// Approve modal logic
	var approveModal = document.getElementById('approve-modal');
	var approveForm = document.getElementById('approve-form');
	var approveId = document.getElementById('approve-id');
	var approveBorrow = document.getElementById('approve-borrow');
	var approveDue = document.getElementById('approve-due');
	var approveCancel = document.getElementById('approve-cancel');

	function hideModal(){ if (approveModal) approveModal.style.display = 'none'; }
	function showModal(){ if (approveModal) approveModal.style.display = 'flex'; }

	// wire approve buttons
	var approveBtns = document.querySelectorAll('.approve-btn');
	approveBtns.forEach(function(btn){
		btn.addEventListener('click', function(e){
			var id = btn.dataset.id;
			approveId.value = id;
			var today = new Date();
			var yyyy = today.getFullYear();
			var mm = String(today.getMonth()+1).padStart(2,'0');
			var dd = String(today.getDate()).padStart(2,'0');
			var todayStr = yyyy + '-' + mm + '-' + dd;
			if (approveBorrow) approveBorrow.value = todayStr;
			var due = new Date(); due.setDate(due.getDate()+14);
			var dyyyy = due.getFullYear();
			var dmm = String(due.getMonth()+1).padStart(2,'0');
			var ddd = String(due.getDate()).padStart(2,'0');
			var dueStr = dyyyy + '-' + dmm + '-' + ddd;
			if (approveDue) approveDue.value = dueStr;
			showModal();
		});
	});

	if (approveCancel) approveCancel.addEventListener('click', hideModal);
	if (approveModal) {
		approveModal.addEventListener('click', function(e){
			if (e.target === approveModal || e.target === approveModal.firstElementChild) hideModal();
		});
	}

		// Toast utilities
		function createToast(message, type){
			if (!message) return;
			var container = document.querySelector('.toast-container');
			if (!container) {
				container = document.createElement('div');
				container.className = 'toast-container';
				document.body.appendChild(container);
			}
			var t = document.createElement('div');
			t.className = 'toast ' + (type || 'success');
			t.textContent = message;
			container.appendChild(t);
			// show
			setTimeout(function(){ t.classList.add('show'); }, 10);
			// auto remove
			setTimeout(function(){ t.classList.remove('show'); setTimeout(function(){ container.removeChild(t); }, 220); }, 4500);
		}

		// show PHP-provided flash if present
		var phpFlash = document.getElementById('php-flash');
		if (phpFlash && phpFlash.textContent.trim() !== '') {
			createToast(phpFlash.textContent.trim(), 'success');
		}

});
