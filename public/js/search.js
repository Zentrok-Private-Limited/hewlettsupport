/**
 * Global Search & Autocomplete
 */
(function () {
  let printersData = [];

  // Fetch printers data once or use embedded
  if (window.__PRINTERS_DATA && Array.isArray(window.__PRINTERS_DATA)) {
    printersData = window.__PRINTERS_DATA;
  } else {
    fetch('/api/search')
      .then(res => res.json())
      .then(data => {
        printersData = data;
        window.__PRINTERS_DATA = data;
      })
      .catch(() => {});
  }

  function initSearchComponent(container) {
    const input = container.querySelector('input[type="text"]');
    const dropdown = container.querySelector('.search-dropdown');
    const searchBtn = container.querySelector('.search-btn');
    const askBtn = container.querySelector('.ask-btn');
    if (!input || !dropdown) return;

    let activeIndex = -1;
    let suggestions = [];

    function renderDropdown(items) {
      if (!items.length) {
        dropdown.classList.add('hidden');
        dropdown.innerHTML = '';
        return;
      }

      dropdown.innerHTML = `
        <ul class="py-1.5 max-h-80 overflow-y-auto">
          ${items.map((item, idx) => `
            <li data-index="${idx}" class="px-5 py-3 text-[15px] cursor-pointer flex items-center justify-between transition-colors ${idx === activeIndex ? 'bg-gray-100 text-blue-600 font-medium' : 'text-gray-700 hover:bg-gray-50'}">
              <span>${escapeHtml(item)}</span>
              <span class="text-[12px] opacity-40 font-mono text-blue-600">→</span>
            </li>
          `).join('')}
        </ul>
      `;
      dropdown.classList.remove('hidden');

      dropdown.querySelectorAll('li').forEach(li => {
        li.addEventListener('click', () => {
          const idx = parseInt(li.getAttribute('data-index'), 10);
          handleSelect(items[idx]);
        });
        li.addEventListener('mouseenter', () => {
          activeIndex = parseInt(li.getAttribute('data-index'), 10);
          updateHighlight();
        });
      });
    }

    function updateHighlight() {
      dropdown.querySelectorAll('li').forEach((li, idx) => {
        if (idx === activeIndex) {
          li.classList.add('bg-gray-100', 'text-blue-600', 'font-medium');
          li.classList.remove('text-gray-700');
        } else {
          li.classList.remove('bg-gray-100', 'text-blue-600', 'font-medium');
          li.classList.add('text-gray-700');
        }
      });
    }

    function handleSelect(productName) {
      if (!productName || !productName.trim()) return;
      dropdown.classList.add('hidden');
      input.value = productName;
      const urlSafe = encodeURIComponent(productName.trim().replace(/\s+/g, '-'));
      window.location.href = `/hp/download/${urlSafe}`;
    }

    input.addEventListener('input', (e) => {
      const val = e.target.value.trim().toLowerCase();
      activeIndex = -1;
      if (val.length > 0) {
        suggestions = printersData.filter(item => item.toLowerCase().includes(val)).slice(0, 8);
        renderDropdown(suggestions);
      } else {
        suggestions = [];
        renderDropdown([]);
      }
    });

    input.addEventListener('focus', () => {
      const val = input.value.trim().toLowerCase();
      if (val.length > 0) {
        suggestions = printersData.filter(item => item.toLowerCase().includes(val)).slice(0, 8);
        renderDropdown(suggestions);
      }
    });

    input.addEventListener('keydown', (e) => {
      if (dropdown.classList.contains('hidden') || !suggestions.length) {
        if (e.key === 'Enter' && input.value.trim()) {
          e.preventDefault();
          handleSelect(input.value);
        }
        return;
      }

      if (e.key === 'ArrowDown') {
        e.preventDefault();
        if (activeIndex < suggestions.length - 1) activeIndex++;
        updateHighlight();
      } else if (e.key === 'ArrowUp') {
        e.preventDefault();
        if (activeIndex > 0) activeIndex--;
        updateHighlight();
      } else if (e.key === 'Enter') {
        e.preventDefault();
        if (activeIndex >= 0 && activeIndex < suggestions.length) {
          handleSelect(suggestions[activeIndex]);
        } else if (input.value.trim()) {
          handleSelect(input.value);
        }
      } else if (e.key === 'Escape') {
        dropdown.classList.add('hidden');
      }
    });

    if (searchBtn) {
      searchBtn.addEventListener('click', () => {
        if (input.value.trim()) handleSelect(input.value);
      });
    }

    if (askBtn) {
      askBtn.addEventListener('click', () => {
        if (window.jivo_api) {
          window.jivo_api.open();
        }
        if (input.value.trim()) {
          handleSelect(input.value);
        }
      });
    }

    document.addEventListener('click', (e) => {
      if (!container.contains(e.target)) {
        dropdown.classList.add('hidden');
      }
    });
  }

  function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str;
    return div.innerHTML;
  }

  document.addEventListener('DOMContentLoaded', () => {
    document.querySelectorAll('.search-container').forEach(initSearchComponent);
  });
})();
