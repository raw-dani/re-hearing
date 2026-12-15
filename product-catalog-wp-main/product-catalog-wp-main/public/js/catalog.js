/**
 * Frontend JavaScript for Rejaton Product Catalog
 */
(function($) {
	'use strict';

	$(document).ready(function() {

		// 1. Mobile Filter Drawer Toggle
		$('#rj-open-mobile-filter').on('click', function() {
			$('#rj-catalog-sidebar').addClass('rj-drawer-open');
			$('body').css('overflow', 'hidden');
		});

		$('#rj-close-mobile-filter').on('click', function() {
			$('#rj-catalog-sidebar').removeClass('rj-drawer-open');
			$('body').css('overflow', '');
		});

		// 2. Single Product Gallery Thumbnail Click
		$(document).on('click', '.rj-thumb-item', function(e) {
			e.preventDefault();
			var $thumb = $(this);
			var largeUrl = $thumb.data('large') || $thumb.attr('data-large');
			var largeSrcset = $thumb.data('srcset') || $thumb.attr('data-srcset') || '';

			if (!largeUrl) {
				return;
			}

			$('.rj-thumb-item').removeClass('active');
			$thumb.addClass('active');

			var $mainPhoto = $('#rj-main-photo');
			if ($mainPhoto.length) {
				$mainPhoto.fadeOut(120, function() {
					if (largeSrcset) {
						$mainPhoto.attr('srcset', largeSrcset);
					} else {
						$mainPhoto.removeAttr('srcset');
					}
					$mainPhoto.attr('src', largeUrl).fadeIn(120);
				});
			}
		});

		// 3. AJAX Filter & Sorting Handling
		function executeFilter(page) {
			page = page || 1;
			var formData = $('#rj-filter-form').length ? $('#rj-filter-form').serializeArray() : [];

			// If per_page is specified on wrapper (from shortcode attributes), preserve it
			var wrapperPerPage = $('#rj-pagination-wrapper').data('per-page') || $('#rj-pagination-wrapper').attr('data-per-page');
			if (wrapperPerPage) {
				formData.push({ name: 'per_page', value: wrapperPerPage });
			}

			formData.push({ name: 'action', value: 'rejaton_filter_products' });
			formData.push({ name: 'nonce', value: (typeof rejaton_ajax_vars !== 'undefined') ? rejaton_ajax_vars.nonce : '' });
			formData.push({ name: 'sort', value: $('#rj-sort-select').val() });
			formData.push({ name: 'paged', value: page });

			$('#rj-loading-spinner').fadeIn(150);
			if ($.trim($('#rj_search_input').val()).length >= 3) {
				$('#rj-search-spinner').show();
			} else {
				$('#rj-search-spinner').hide();
			}
			$('#rj-products-grid').css('opacity', '0.4');

			$.ajax({
				url: (typeof rejaton_ajax_vars !== 'undefined') ? rejaton_ajax_vars.ajax_url : '/wp-admin/admin-ajax.php',
				type: 'POST',
				data: formData,
				dataType: 'json',
				success: function(res) {
					$('#rj-loading-spinner').fadeOut(150);
					$('#rj-search-spinner').hide();
					$('#rj-products-grid').css('opacity', '1');
					if (res.success && res.data) {
						$('#rj-products-grid').html(res.data.grid_html);
						$('#rj-pagination-wrapper').html(res.data.pagination_html);
						$('#rj-result-count').text(res.data.total_found);
						$('.rj-count-num').text(res.data.total_found);

						// Update active filter badge on mobile button
						var activeCount = 0;
						$('#rj-filter-form input[type="checkbox"]:checked').each(function() {
							activeCount++;
						});
						if ($('#rj_search_input').val() && $('#rj_search_input').val().trim() !== '') {
							activeCount++;
						}
						var $badge = $('#rj-mobile-filter-badge');
						if (activeCount > 0) {
							$badge.text(activeCount).show();
						} else {
							$badge.hide();
						}

						// Close mobile drawer if open
						$('#rj-catalog-sidebar').removeClass('rj-drawer-open');
						$('body').css('overflow', '');

						// Smooth scroll to top of grid
						$('html, body').animate({
							scrollTop: $('#rj-catalog-root').offset().top - 80
						}, 300);
					}
				},
				error: function() {
					$('#rj-loading-spinner').hide();
					$('#rj-search-spinner').hide();
					$('#rj-products-grid').css('opacity', '1');
					// Fallback to normal form submit if AJAX fails
					$('#rj-filter-form').off('submit').submit();
				}
			});
		}

		// Trigger filter on form submit
		$(document).on('submit', '#rj-filter-form', function(e) {
			e.preventDefault();
			executeFilter(1);
		});

		// Trigger filter on checklist changes (checkbox category, debit, etc.)
		$(document).on('change', '.rj-filter-checklist input[type="checkbox"]', function() {
			executeFilter(1);
		});

		// Live Search input handling (auto search >= 3 chars, reset to all if emptied)
		var searchTimer = null;
		var lastSearchVal = $('#rj_search_input').val() || '';

		$(document).on('input', '#rj_search_input', function() {
			var currentVal = $.trim($(this).val());

			// Jika nilai tidak berubah (misal tombol panah / modifier)
			if (currentVal === lastSearchVal) {
				return;
			}

			clearTimeout(searchTimer);

			// Jika dihapus semua -> langsung tampilkan semua data (pencarian kosong)
			if (currentVal.length === 0) {
				lastSearchVal = '';
				searchTimer = setTimeout(function() {
					executeFilter(1);
				}, 250);
			} else if (currentVal.length >= 3) {
				// Tampilkan animasi spinner di input box saat user mengetik
				$('#rj-search-spinner').show();

				// Jika sudah memasukkan minimal 3 huruf -> otomatis mencari dengan debounce 400ms
				lastSearchVal = currentVal;
				searchTimer = setTimeout(function() {
					executeFilter(1);
				}, 400);
			} else {
				// Kurang dari 3 karakter
				$('#rj-search-spinner').hide();
			}
		});

		// Trigger on sorting change
		$(document).on('change', '#rj-sort-select', function() {
			executeFilter(1);
		});

		// Pagination click
		$(document).on('click', '.rj-page-btn', function(e) {
			e.preventDefault();
			var pageNum = $(this).data('page');
			executeFilter(pageNum);
		});

		// Reset filter
		$('#rj-reset-filter').on('click', function(e) {
			e.preventDefault();
			$('#rj-filter-form')[0].reset();
			$('#rj-search-spinner').hide();
			lastSearchVal = '';
			executeFilter(1);
		});

	});
})(jQuery);

/* ==========================================================================
   PRODUCT COMPARISON (RE HEARING SOLUTIONS)
   ========================================================================== */
(function () {
	document.addEventListener('DOMContentLoaded', function () {
		if (document.getElementById('rj-compare-bar')) return;
		var maxItems = 3;

		var bar = document.createElement('div');
		bar.id = 'rj-compare-bar';
		bar.innerHTML = '<span id="rj-compare-count">0 produk dipilih</span>' +
			'<button type="button" id="rj-compare-open">Bandingkan Sekarang</button>' +
			'<button type="button" class="rj-compare-clear" id="rj-compare-clear">Reset</button>';
		document.body.appendChild(bar);

		var modal = document.createElement('div');
		modal.id = 'rj-compare-modal';
		modal.innerHTML = '<div class="rj-compare-dialog">' +
			'<div class="rj-compare-header"><h3>Perbandingan Produk Alat Bantu Dengar</h3>' +
			'<button type="button" class="rj-compare-close" aria-label="Tutup">&times;</button></div>' +
			'<div id="rj-compare-body"></div></div>';
		document.body.appendChild(modal);

		function getSelectedItems() {
			var items = [];
			document.querySelectorAll('.rj-btn-compare.active').forEach(function (btn) {
				var specs = {};
				try { specs = JSON.parse(btn.getAttribute('data-compare-specs') || '{}'); } catch (err) {}
				items.push({
					id: btn.getAttribute('data-compare-id'),
					title: btn.getAttribute('data-compare-title'),
					url: btn.getAttribute('data-compare-url'),
					specs: specs
				});
			});
			return items;
		}

		function updateBar() {
			var countEl = document.getElementById('rj-compare-count');
			var count = document.querySelectorAll('.rj-btn-compare.active').length;
			if (count > 0) {
				bar.style.display = 'flex';
				countEl.textContent = count + ' produk dipilih (maks. ' + maxItems + ')';
			} else {
				bar.style.display = 'none';
			}
		}

		document.addEventListener('click', function (e) {
			var btn = e.target.closest('.rj-btn-compare');
			if (!btn) return;
			if (btn.classList.contains('active')) {
				btn.classList.remove('active');
				btn.textContent = '+ Bandingkan Produk';
			} else {
				if (document.querySelectorAll('.rj-btn-compare.active').length >= maxItems) {
					alert('Maksimal ' + maxItems + ' produk yang dapat dibandingkan sekaligus.');
					return;
				}
				btn.classList.add('active');
				btn.textContent = '✓ Dipilih';
			}
			updateBar();
		});

		document.getElementById('rj-compare-clear').addEventListener('click', function () {
			document.querySelectorAll('.rj-btn-compare.active').forEach(function (b) {
				b.classList.remove('active');
				b.textContent = '+ Bandingkan Produk';
			});
			updateBar();
		});

		document.getElementById('rj-compare-open').addEventListener('click', function () {
			var selected = getSelectedItems();
			if (selected.length < 2) {
				alert('Pilih minimal 2 produk untuk dibandingkan.');
				return;
			}
			var keys = ['Merek', 'Jenis Model', 'Kebutuhan', 'Fitur', 'Baterai', 'Bluetooth', 'Garansi'];
			var html = '<table class="rj-compare-table"><thead><tr><th>Spesifikasi</th>';
			selected.forEach(function (p) {
				html += '<th><a href="' + p.url + '">' + p.title + '</a></th>';
			});
			html += '</tr></thead><tbody>';
			keys.forEach(function (k) {
				html += '<tr><th>' + k + '</th>';
				selected.forEach(function (p) {
					html += '<td>' + (p.specs[k] ? p.specs[k] : '-') + '</td>';
				});
				html += '</tr>';
			});
			html += '</tbody></table>';
			document.getElementById('rj-compare-body').innerHTML = html;
			modal.style.display = 'flex';
		});

		modal.querySelector('.rj-compare-close').addEventListener('click', function () {
			modal.style.display = 'none';
		});
		modal.addEventListener('click', function (e) {
			if (e.target === modal) modal.style.display = 'none';
		});
	});
})();
