/**
 * Ntara Theme frontend JavaScript.
 *
 * @package Ntara_Theme
 */

(function () {
	'use strict';

	/**
	 * Mobile Navigation Handler
	 */
	const MobileNav = {
		hamburger: null,
		mobileNav: null,
		overlay: null,
		closeBtn: null,

		init() {
			this.hamburger = document.querySelector('.hamburger');
			this.mobileNav = document.getElementById('mobile-nav');
			this.overlay = document.querySelector('.mobile-nav-overlay');
			this.closeBtn = document.querySelector('.mobile-nav-close');

			if (!this.hamburger || !this.mobileNav) {
				return;
			}

			this.bindEvents();
		},

		bindEvents() {
			// Hamburger click
			this.hamburger.addEventListener('click', () => this.toggle());

			// Close button click
			if (this.closeBtn) {
				this.closeBtn.addEventListener('click', () => this.close());
			}

			// Overlay click
			if (this.overlay) {
				this.overlay.addEventListener('click', () => this.close());
			}

			// Escape key
			document.addEventListener('keydown', (e) => {
				if (e.key === 'Escape' && this.isOpen()) {
					this.close();
				}
			});

			// Close on resize to desktop
			window.addEventListener('resize', () => {
				if (window.innerWidth >= 768 && this.isOpen()) {
					this.close();
				}
			});
		},

		isOpen() {
			return !this.mobileNav.hidden;
		},

		toggle() {
			if (this.isOpen()) {
				this.close();
			} else {
				this.open();
			}
		},

		open() {
			this.mobileNav.hidden = false;
			this.hamburger.setAttribute('aria-expanded', 'true');

			if (this.overlay) {
				this.overlay.hidden = false;
			}

			// Prevent body scroll
			document.body.classList.add('mobile-nav-open');

			// Focus first link in menu
			const firstLink = this.mobileNav.querySelector('a');
			if (firstLink) {
				firstLink.focus();
			}
		},

		close() {
			this.mobileNav.hidden = true;
			this.hamburger.setAttribute('aria-expanded', 'false');

			if (this.overlay) {
				this.overlay.hidden = true;
			}

			// Restore body scroll
			document.body.classList.remove('mobile-nav-open');

			// Return focus to hamburger
			this.hamburger.focus();
		},
	};

	/**
	 * Live Search Handler
	 */
	const LiveSearch = {
		searchInput: null,
		resultsContainer: null,
		debounceTimer: null,
		minChars: 2,
		debounceMs: 300,

		init() {
			this.searchInput = document.querySelector('.header-search .wp-block-search__input');
			if (!this.searchInput) {
				return;
			}

			this.createResultsContainer();
			this.bindEvents();
		},

		createResultsContainer() {
			this.resultsContainer = document.createElement('div');
			this.resultsContainer.className = 'live-search-results';
			this.resultsContainer.hidden = true;
			this.searchInput.parentElement.appendChild(this.resultsContainer);
		},

		bindEvents() {
			this.searchInput.addEventListener('input', (e) => this.handleInput(e));
			this.searchInput.addEventListener('focus', () => this.showResults());
			document.addEventListener('click', (e) => this.handleClickOutside(e));
		},

		handleInput(e) {
			clearTimeout(this.debounceTimer);
			const query = e.target.value.trim();

			if (query.length < this.minChars) {
				this.hideResults();
				return;
			}

			this.debounceTimer = setTimeout(() => this.fetchResults(query), this.debounceMs);
		},

		async fetchResults(query) {
			try {
				const response = await fetch(
					`${ntaraTheme.restUrl}products/search?q=${encodeURIComponent(query)}`
				);
				const products = await response.json();
				this.renderResults(products);
			} catch (error) {
				console.error('Search error:', error);
			}
		},

		renderResults(products) {
			if (!products.length) {
				this.resultsContainer.innerHTML = '<div class="live-search-empty">No products found</div>';
			} else {
				this.resultsContainer.innerHTML = products.map(p => `
					<a href="${p.url}" class="live-search-item">
						${p.image ? `<img src="${p.image}" alt="" class="live-search-item__image">` : ''}
						<div class="live-search-item__content">
							<span class="live-search-item__title">${this.escapeHtml(p.title)}</span>
							${p.price ? `<span class="live-search-item__price">${p.price}</span>` : ''}
						</div>
					</a>
				`).join('');
			}
			this.showResults();
		},

		escapeHtml(text) {
			const div = document.createElement('div');
			div.textContent = text;
			return div.innerHTML;
		},

		showResults() {
			if (this.resultsContainer.innerHTML) {
				this.resultsContainer.hidden = false;
			}
		},

		hideResults() {
			this.resultsContainer.hidden = true;
		},

		handleClickOutside(e) {
			if (!this.searchInput.contains(e.target) && !this.resultsContainer.contains(e.target)) {
				this.hideResults();
			}
		},
	};

	/**
	 * Product Sort Handler
	 */
	const ProductSort = {
		sortSelect: null,
		productGrid: null,
		currentSort: 'price-asc',
		category: '',
		search: '',

		init() {
			this.sortSelect = document.querySelector('.sort-filter select');
			this.productGrid = document.querySelector('.wp-block-post-template');

			if (!this.sortSelect || !this.productGrid) {
				return;
			}

			this.parseUrlParams();
			this.bindEvents();
		},

		parseUrlParams() {
			const url = new URL(window.location.href);
			const pathParts = url.pathname.split('/').filter(Boolean);

			// Check for category in URL path (e.g., /product-category/shoes/)
			const categoryIndex = pathParts.indexOf('product-category');
			if (categoryIndex !== -1 && pathParts[categoryIndex + 1]) {
				this.category = pathParts[categoryIndex + 1];
			}

			// Check for search parameter
			if (url.searchParams.has('s')) {
				this.search = url.searchParams.get('s');
			}
		},

		bindEvents() {
			this.sortSelect.addEventListener('change', (e) => this.handleSortChange(e));
		},

		async handleSortChange(e) {
			this.currentSort = e.target.value;
			this.productGrid.classList.add('is-loading');

			try {
				const params = new URLSearchParams({
					sort: this.currentSort,
					per_page: 9,
				});

				if (this.category) {
					params.append('category', this.category);
				}

				if (this.search) {
					params.append('search', this.search);
				}

				const response = await fetch(`${ntaraTheme.restUrl}products?${params}`);
				const data = await response.json();
				this.renderProducts(data.products);
			} catch (error) {
				console.error('Sort error:', error);
			} finally {
				this.productGrid.classList.remove('is-loading');
			}
		},

		renderProducts(products) {
			if (!products.length) {
				this.productGrid.innerHTML = '<p>No products found.</p>';
				return;
			}

			this.productGrid.innerHTML = products.map(p => `
				<li class="wp-block-post">
					<div class="wp-block-ntara-product-card">
						<div class="product-card">
							<a href="${p.url}" class="product-card__image-link">
								${p.image
									? `<img src="${p.image}" alt="${this.escapeHtml(p.title)}" class="product-card__image" loading="lazy">`
									: '<div class="product-card__placeholder"></div>'
								}
							</a>
							<div class="product-card__content">
								${p.price ? `<span class="product-card__price">${p.price}</span>` : ''}
								<h4 class="product-card__title">
									<a href="${p.url}">${this.escapeHtml(p.title)}</a>
								</h4>
								<a href="${p.url}" class="product-card__button">View More Info</a>
							</div>
						</div>
					</div>
				</li>
			`).join('');
		},

		escapeHtml(text) {
			const div = document.createElement('div');
			div.textContent = text;
			return div.innerHTML;
		},
	};

	/**
	 * Mobile Search Handler
	 */
	const MobileSearch = {
		toggle: null,
		searchBar: null,

		init() {
			this.toggle = document.querySelector('.search-toggle');
			this.searchBar = document.querySelector('.mobile-search-bar');

			if (!this.toggle || !this.searchBar) {
				return;
			}

			this.bindEvents();
		},

		bindEvents() {
			this.toggle.addEventListener('click', () => this.toggleSearch());

			// Escape key to close
			document.addEventListener('keydown', (e) => {
				if (e.key === 'Escape' && this.isOpen()) {
					this.close();
				}
			});
		},

		isOpen() {
			return !this.searchBar.hidden;
		},

		toggleSearch() {
			if (this.isOpen()) {
				this.close();
			} else {
				this.open();
			}
		},

		open() {
			this.searchBar.hidden = false;
			this.toggle.setAttribute('aria-expanded', 'true');

			// Focus the input
			const input = this.searchBar.querySelector('input[type="search"]');
			if (input) {
				input.focus();
			}
		},

		close() {
			this.searchBar.hidden = true;
			this.toggle.setAttribute('aria-expanded', 'false');
		},
	};

	// Initialize on DOM ready
	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', () => {
			MobileNav.init();
			MobileSearch.init();
			LiveSearch.init();
			ProductSort.init();
		});
	} else {
		MobileNav.init();
		MobileSearch.init();
		LiveSearch.init();
		ProductSort.init();
	}
})();
